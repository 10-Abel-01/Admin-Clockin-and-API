<?php
session_start();
ob_start();

ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/private_error_log_xyz123.log');

date_default_timezone_set('Asia/Jakarta');
header('Content-Type: application/json');

include "../config/connect.php";

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr in $errfile on line $errline");
    if (!headers_sent()) http_response_code(500);
    echo json_encode(["success" => false, "message" => "Terjadi gangguan pada server."]);
    exit;
});

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Metode request tidak valid."]);
    exit;
}

$contentType = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';
if (strpos($contentType, 'application/json') !== false) {
    $input = json_decode(file_get_contents('php://input'), true);
} else {
    $input = $_POST;
}

$tanggal_hadir   = $input['tanggal_hadir'] ?? null;
$jam_absen_masuk = $input['jam_absen_masuk'] ?? null;
$koordinat       = $input['koordinat'] ?? null;
$tipe_absensi    = $input['tipe_absensi'] ?? null;
$karyawan_id     = isset($input['karyawan_id']) ? (int)$input['karyawan_id'] : null;
$shift_id        = isset($input['shift_id']) ? (int)$input['shift_id'] : null;

if (isset($input['check_only']) && $input['check_only'] === 'true') {
    if (!$tanggal_hadir || !$karyawan_id) {
        echo json_encode(["success" => false, "message" => "Data tidak lengkap untuk pengecekan."]);
        exit;
    }

    $stmt = $conn->prepare(
        "SELECT id_absensi FROM absensi WHERE karyawan_id = ? AND tanggal_hadir = ? 
         UNION SELECT id_visit FROM visit WHERE karyawan_id = ? AND tanggal_visit = ?"
    );
    $stmt->bind_param("isis", $karyawan_id, $tanggal_hadir, $karyawan_id, $tanggal_hadir);
    $stmt->execute();
    $result = $stmt->get_result();

    echo json_encode([
        "success" => $result->num_rows === 0,
        "message" => $result->num_rows > 0 ? "Anda sudah absen hari ini." : "Belum absen."
    ]);
    exit;
}

if (!$tanggal_hadir || !$jam_absen_masuk || !$karyawan_id || !$shift_id) {
    echo json_encode(["success" => false, "message" => "Semua data wajib diisi."]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT id_absensi FROM absensi WHERE karyawan_id = ? AND tanggal_hadir = ? 
     UNION SELECT id_visit FROM visit WHERE karyawan_id = ? AND tanggal_visit = ?"
);
$stmt->bind_param("isis", $karyawan_id, $tanggal_hadir, $karyawan_id, $tanggal_hadir);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Anda sudah absen hari ini."]);
    exit;
}

$stmt = $conn->prepare("SELECT id_shift FROM shift WHERE id_shift = ?");
$stmt->bind_param("i", $shift_id);
$stmt->execute();
if ($stmt->get_result()->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "Shift tidak ditemukan."]);
    exit;
}

$foto_path = '';
$foto_absensi = $_FILES['foto_absensi'] ?? null;

if ($foto_absensi && $foto_absensi['error'] === UPLOAD_ERR_OK) {
    $upload_dir = "../storage/absensi/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $ext = strtolower(pathinfo($foto_absensi['name'], PATHINFO_EXTENSION));
    $foto_name = "absen_" . date('Ymd_His') . "_" . substr(md5(uniqid()), 0, 8) . "." . $ext;
    $target_file = $upload_dir . $foto_name;

    if (move_uploaded_file($foto_absensi['tmp_name'], $target_file)) {
        $foto_path = $target_file;
    } else {
        echo json_encode(["success" => false, "message" => "Gagal memproses unggahan foto."]);
        exit;
    }
}

$jam_absen_24 = date("H:i:s", strtotime($jam_absen_masuk));
$stmt = $conn->prepare("INSERT INTO absensi (tanggal_hadir, jam_absen_masuk, koordinat, tipe_absensi, foto_absensi, karyawan_id, shift_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssi", $tanggal_hadir, $jam_absen_24, $koordinat, $tipe_absensi, $foto_path, $karyawan_id, $shift_id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Absen berhasil disimpan."]);
} else {
    // Log error asli ke file logs, kirim pesan umum ke Flutter
    error_log("Database Error: " . $stmt->error);
    echo json_encode(["success" => false, "message" => "Gagal menyimpan data ke server."]);
}

$stmt->close();
$conn->close();
ob_end_flush();