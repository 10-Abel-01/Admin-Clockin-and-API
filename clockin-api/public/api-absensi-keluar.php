<?php
session_start();
ob_start();

ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/private_error_log_xyz123.log');

date_default_timezone_set('Asia/Jakarta');
header('Content-Type: application/json');

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . "/../config/connect.php";

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr in $errfile on line $errline");
    if (!headers_sent()) http_response_code(500);
    echo json_encode(["success" => false, "message" => "Terjadi gangguan pada server."]);
    exit;
});

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? '';

if ($requestMethod === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($requestMethod !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Metode request tidak valid.'
    ]);
    exit;
}

$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
$karyawanId = null;

if (strpos($contentType, 'application/json') !== false) {
    $input = json_decode(file_get_contents('php://input'), true);
    $karyawanId = $input['karyawan_id'] ?? null;
} else {
    $karyawanId = $_POST['karyawan_id'] ?? null;
}

if (!$karyawanId) {
    echo json_encode(['success' => false, 'message' => 'ID karyawan tidak ditemukan']);
    exit;
}

$karyawanId = (int)$karyawanId;
$currentDate = date('Y-m-d');

$stmt = $conn->prepare("SELECT id_absensi, jam_absen_masuk, jam_absen_keluar FROM absensi WHERE karyawan_id = ? AND tanggal_hadir = ?");
$stmt->bind_param("is", $karyawanId, $currentDate);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'Anda belum melakukan absen masuk hari ini'
    ]);
    exit;
}

$absensi = $result->fetch_assoc();

if ($absensi['jam_absen_keluar'] !== null && $absensi['jam_absen_keluar'] !== '00:00:00') {
    echo json_encode([
        'success' => false, 
        'message' => 'Anda sudah melakukan absen keluar hari ini'
    ]);
    exit;
}

$currentTime = date('H:i:s');
$stmt = $conn->prepare("UPDATE absensi SET jam_absen_keluar = ? WHERE karyawan_id = ? AND tanggal_hadir = ?");
$stmt->bind_param("sis", $currentTime, $karyawanId, $currentDate);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true, 
        'message' => 'Clock Out berhasil',
        'data' => [
            'jam_keluar' => $currentTime
        ]
    ]);
} else {
    error_log("Gagal Update Clock Out: " . $stmt->error);
    echo json_encode([
        'success' => false, 
        'message' => 'Gagal melakukan Clock Out. Silakan coba lagi.'
    ]);
}

$stmt->close();
$conn->close();
ob_end_flush();