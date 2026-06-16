<?php
session_start();
ob_start();

ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/private_error_log_xyz123.log');

date_default_timezone_set('Asia/Jakarta');
header('Content-Type: application/json');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include "../config/connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr in $errfile on line $errline");
    if (!headers_sent()) http_response_code(500);
    echo json_encode(["success" => false, "message" => "Terjadi gangguan pada server."]);
    exit;
});

$response = [
    'success' => false,
    'message' => '',
    'data' => null
];

$id_karyawan = $_GET['id_karyawan'] ?? $_POST['id_karyawan'] ?? null;

if (!$id_karyawan) {
    $input = json_decode(file_get_contents("php://input"), true);
    $id_karyawan = $input['id_karyawan'] ?? null;
}

if (!$id_karyawan) {
    http_response_code(400);
    $response['message'] = 'id_karyawan wajib diisi';
    echo json_encode($response);
    exit;
}

try {
    $stmt = $conn->prepare("
        SELECT 
            j.id_jabatan,
            j.nama_jabatan
        FROM karyawan k
        JOIN jabatan j ON k.jabatan_id = j.id_jabatan
        WHERE k.id_karyawan = ?
        LIMIT 1
    ");
    
    $stmt->bind_param("s", $id_karyawan);
    $stmt->execute();

    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if ($data) {
        $response['success'] = true;
        $response['data'] = [
            'id_jabatan'   => (string) ($data['id_jabatan'] ?? ''),
            'nama_jabatan' => (string) ($data['nama_jabatan'] ?? '')
        ];
    } else {
        http_response_code(404);
        $response['message'] = 'Jabatan tidak ditemukan untuk karyawan ini';
    }

    $stmt->close();

} catch (Exception $e) {
    error_log("Exception in api-jabatan.php: " . $e->getMessage());
    http_response_code(500);
    $response['message'] = 'Terjadi kesalahan pada server';
}

$conn->close();
echo json_encode($response);
ob_end_flush();