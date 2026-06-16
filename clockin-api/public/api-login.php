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

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr in $errfile on line $errline");
    if (!headers_sent()) http_response_code(500);
    echo json_encode(["status" => false, "message" => "Terjadi gangguan pada layanan login."]);
    exit;
});

$id = isset($_POST['id_karyawan']) ? trim($_POST['id_karyawan']) : '';
$kata_sandi = isset($_POST['kata_sandi']) ? trim($_POST['kata_sandi']) : '';

if (empty($id) || empty($kata_sandi)) {
    $input = json_decode(file_get_contents('php://input'), true);
    $id = $input['id_karyawan'] ?? $id;
    $kata_sandi = $input['kata_sandi'] ?? $kata_sandi;
}

if ($id == '' || $kata_sandi == '') {
    echo json_encode([
        'status' => false,
        'message' => 'ID dan kata sandi wajib diisi.'
    ]);
    exit;
}

$baseUrl = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . $_SERVER['HTTP_HOST'] . str_replace("/public/api-login.php", "/", $_SERVER['PHP_SELF']);

try {
    // 4. Query Database
    $stmt = $conn->prepare("SELECT id_karyawan, nama_karyawan, email, foto_profil, kata_sandi FROM karyawan WHERE id_karyawan = ? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($kata_sandi, $user['kata_sandi'])) {
            
            $fotoUrl = "";
            if (!empty($user['foto_profil'])) {
                $fotoUrl = $baseUrl . "storage/profil/" . $user['foto_profil'];
            }

            $response = [
                'status' => true,
                'message' => 'Login berhasil',
                'user' => [
                    'id_karyawan' => (string)$user['id_karyawan'],
                    'nama_karyawan' => $user['nama_karyawan'] ?? '',
                    'email' => $user['email'] ?? '',
                    'foto_profil' => $fotoUrl
                ]
            ];
            
            echo json_encode($response);
        } else {
            error_log("Gagal Login: Kata sandi salah untuk ID $id");
            echo json_encode([
                'status' => false,
                'message' => 'ID atau kata sandi tidak sesuai.'
            ]);
        }
    } else {
        echo json_encode([
            'status' => false,
            'message' => 'ID tidak ditemukan.'
        ]);
    }

    $stmt->close();
} catch (Exception $e) {
    error_log("Exception Login API: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'status' => false,
        'message' => 'Terjadi kesalahan internal server.'
    ]);
}

$conn->close();
ob_end_flush();