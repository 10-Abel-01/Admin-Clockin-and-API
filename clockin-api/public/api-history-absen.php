<?php
ob_start();
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/private_error_log_xyz123.log');
date_default_timezone_set('Asia/Jakarta');
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include "../config/connect.php";

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr in $errfile on line $errline");
    if (!headers_sent()) http_response_code(500);
    echo json_encode(["success" => false, "message" => "Terjadi kesalahan saat memuat histori."]);
    exit;
});

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$karyawan_id = $_GET['karyawan_id'] ?? null;
if (!$karyawan_id) {
    echo json_encode(['success' => false, 'message' => 'ID karyawan wajib disertakan']);
    exit;
}
$karyawan_id = (int)$karyawan_id;

$data = [];
$baseUrl = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . $_SERVER['HTTP_HOST'] . str_replace("/public/api-history-absen.php", "/", $_SERVER['PHP_SELF']);

// 3. Fetch Data Absensi
$stmt = $conn->prepare("SELECT id_absensi, tanggal_hadir, jam_absen_masuk, jam_absen_keluar, koordinat, foto_absensi, tipe_absensi FROM absensi WHERE karyawan_id = ?");
$stmt->bind_param('i', $karyawan_id);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $row['tipe_log'] = 'Absensi';
    $row['tipe_absensi'] = $row['tipe_absensi'] ?? 'Office';
    if (!empty($row['foto_absensi'])) {
        $row['foto_absensi_full'] = $baseUrl . str_replace("../", "", $row['foto_absensi']);
    }
    $data[] = $row;
}
$stmt->close();

$stmt2 = $conn->prepare("SELECT id_visit, tanggal_visit, jam_visit, koordinat_visit, deskripsi_visit, foto_visit FROM visit WHERE karyawan_id = ?");
$stmt2->bind_param('i', $karyawan_id);
$stmt2->execute();
$res2 = $stmt2->get_result();
while ($row = $res2->fetch_assoc()) {
    $visitRow = [
        'id' => $row['id_visit'],
        'tanggal' => $row['tanggal_visit'],
        'jam' => $row['jam_visit'],
        'koordinat' => $row['koordinat_visit'],
        'deskripsi' => $row['deskripsi_visit'],
        'foto' => $row['foto_visit'],
        'tipe_log' => 'Visit',
        'tipe_absensi' => 'Visit'
    ];
    if (!empty($row['foto_visit'])) {
        $visitRow['foto_full'] = $baseUrl . str_replace("../", "", $row['foto_visit']);
    }
    $data[] = $visitRow;
}
$stmt2->close();

usort($data, function($a, $b) {
    $dateA = $a['tanggal_hadir'] ?? $a['tanggal'] ?? '1970-01-01';
    $timeA = $a['jam_absen_masuk'] ?? $a['jam'] ?? '00:00:00';
    $dateB = $b['tanggal_hadir'] ?? $b['tanggal'] ?? '1970-01-01';
    $timeB = $b['jam_absen_masuk'] ?? $b['jam'] ?? '00:00:00';
    
    return strtotime("$dateB $timeB") <=> strtotime("$dateA $timeA");
});

echo json_encode(['success' => true, 'data' => $data]);

$conn->close();
ob_end_flush();