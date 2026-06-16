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
    echo json_encode(["success" => false, "message" => "Gagal memuat profil."]);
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

$baseUrl = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . $_SERVER['HTTP_HOST'] . str_replace("/public/api-profile.php", "/", $_SERVER['PHP_SELF']);

try {
    $stmt = $conn->prepare("
        SELECT 
            id_karyawan, nama_karyawan, jenis_kelamin, tanggal_lahir, 
            email, no_telp, foto_profil, rekening, bank 
        FROM karyawan 
        WHERE id_karyawan = ? 
        LIMIT 1
    ");

    $stmt->bind_param("s", $id_karyawan);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if ($data) {
        $fotoUrl = "";
        if (!empty($data['foto_profil'])) {
            $fotoUrl = $baseUrl . "storage/profil/" . $data['foto_profil'];
        }

        $response['success'] = true;
        $response['data'] = [
            'id_karyawan'   => (string) ($data['id_karyawan'] ?? ''),
            'nama_karyawan' => (string) ($data['nama_karyawan'] ?? ''),
            'jenis_kelamin' => (string) ($data['jenis_kelamin'] ?? ''),
            'tanggal_lahir' => (string) ($data['tanggal_lahir'] ?? ''),
            'email'         => (string) ($data['email'] ?? ''),
            'no_telp'       => (string) ($data['no_telp'] ?? ''),
            'foto_profil'   => $fotoUrl,
            'rekening'      => (string) ($data['rekening'] ?? ''),
            'bank'          => (string) ($data['bank'] ?? ''),
        ];
    } else {
        http_response_code(404);
        $response['message'] = 'Profil tidak ditemukan';
    }

    $stmt->close();
} catch (Exception $e) {
    error_log("Exception in api-profile.php: " . $e->getMessage());
    http_response_code(500);
    $response['message'] = 'Terjadi kesalahan pada server';
}

$conn->close();
echo json_encode($response);
ob_end_flush();