<?php
session_start();
ob_start();

ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/private_error_log_xyz123.log');
date_default_timezone_set('Asia/Jakarta');

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include "../config/connect.php";

$method = $_SERVER['REQUEST_METHOD'];
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr in $errfile on line $errline");
    if (!headers_sent()) http_response_code(500);
    echo json_encode(["success" => false, "message" => "Terjadi kesalahan pada sistem visit."]);
    exit;
});

if ($method !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Metode tidak diizinkan."]);
    exit;
}

$input = [];
if (strpos($contentType, 'application/json') !== false) {
    $input = json_decode(file_get_contents('php://input'), true) ?? [];
}

$tanggal_visit   = $_POST['tanggal_visit'] ?? ($input['tanggal_visit'] ?? null);
$jam_visit       = $_POST['jam_visit'] ?? ($input['jam_visit'] ?? null);
$koordinat_visit = $_POST['koordinat_visit'] ?? ($input['koordinat_visit'] ?? null);
$deskripsi_visit = $_POST['deskripsi_visit'] ?? ($input['deskripsi_visit'] ?? null);
$karyawan_id     = $_POST['karyawan_id'] ?? ($input['karyawan_id'] ?? null);
$shift_id        = $_POST['shift_id'] ?? ($input['shift_id'] ?? null);

if (!$tanggal_visit || !$jam_visit || !$koordinat_visit || !$karyawan_id || !$shift_id) {
    echo json_encode(["success" => false, "message" => "Data visit tidak lengkap."]);
    exit;
}

$foto_name_db = "";
if (isset($_FILES['foto_visit']) && $_FILES['foto_visit']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../storage/visit/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $fileExt = strtolower(pathinfo($_FILES['foto_visit']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png'];

    if (in_array($fileExt, $allowed)) {
        $foto_name_db = "visit_" . date('Ymd_His') . "_" . substr(md5(uniqid()), 0, 8) . "." . $fileExt;
        move_uploaded_file($_FILES['foto_visit']['tmp_name'], $uploadDir . $foto_name_db);
    }
}


try {
    $stmt = $conn->prepare("INSERT INTO visit (tanggal_visit, jam_visit, koordinat_visit, deskripsi_visit, foto_visit,  karyawan_id, shift_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssi", $tanggal_visit, $jam_visit, $koordinat_visit, $deskripsi_visit, $foto_name_db, $karyawan_id, $shift_id);

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Visit berhasil disimpan.",
            "id_visit" => $conn->insert_id
        ]);
    } else {
        throw new Exception($stmt->error);
    }
    $stmt->close();
} catch (Exception $e) {
    error_log("DB Visit Error: " . $e->getMessage());
    echo json_encode(["success" => false, "message" => "Gagal menyimpan data ke database."]);
}

$conn->close();
ob_end_flush();
