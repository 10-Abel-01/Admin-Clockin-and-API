<?php
session_start();
ob_start();

ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/private_error_log_xyz123.log');
date_default_timezone_set('Asia/Jakarta');

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include "../config/connect.php";

$method = $_SERVER['REQUEST_METHOD'];
$response = ['success' => false, 'message' => '', 'data' => null];

$input = json_decode(file_get_contents('php://input'), true) ?? [];

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// handel error global
set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr in $errfile on line $errline");
    if (!headers_sent()) http_response_code(500);
    echo json_encode(["success" => false, "message" => "Terjadi gangguan pada server."]);
    exit;
});

// base url untuk akses file pelengkap izin
$baseUrl = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . $_SERVER['HTTP_HOST'] . str_replace("/public/api-izin.php", "/", $_SERVER['PHP_SELF']);

switch ($method) {
    // post
    case 'POST':
        $jenis_izin     = $_POST['jenis_izin'] ?? ($input['jenis_izin'] ?? null);
        $lama_izin      = $_POST['lama_izin'] ?? ($input['lama_izin'] ?? null);
        $tanggal_izin   = $_POST['tanggal_izin'] ?? ($input['tanggal_izin'] ?? null);
        $deskripsi_izin = $_POST['deskripsi_izin'] ?? ($input['deskripsi_izin'] ?? null);
        $karyawan_id    = $_POST['karyawan_id'] ?? ($input['karyawan_id'] ?? null);

        if (!$jenis_izin || !$lama_izin || !$tanggal_izin || !$karyawan_id) {
            $response['message'] = 'Data utama wajib diisi.';
            break;
        }

        $stmtCheck = $conn->prepare("SELECT id_izin FROM izin WHERE karyawan_id = ? AND tanggal_izin = ?");
        $stmtCheck->bind_param('is', $karyawan_id, $tanggal_izin);
        $stmtCheck->execute();
        if ($stmtCheck->get_result()->num_rows > 0) {
            $response['message'] = 'Anda sudah mengajukan izin untuk tanggal ini.';
            break;
        }

        $pelengkap_izin = null;
        if (isset($_FILES['pelengkap_izin']) && $_FILES['pelengkap_izin']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../storage/izin/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            $fileExtension = strtolower(pathinfo($_FILES['pelengkap_izin']['name'], PATHINFO_EXTENSION));
            $allowedExt = ['pdf', 'jpg', 'jpeg', 'png'];

            if (!in_array($fileExtension, $allowedExt)) {
                $response['message'] = 'Tipe file tidak didukung (Hanya PDF/JPG/PNG).';
                break;
            }

            $newFileName = "izin_" . date('Ymd_His') . "_" . substr(md5(uniqid()), 0, 8) . "." . $fileExtension;
            
            if (move_uploaded_file($_FILES['pelengkap_izin']['tmp_name'], $uploadDir . $newFileName)) {
                $pelengkap_izin = $newFileName;
            }
        }

        $query = "INSERT INTO izin (jenis_izin, lama_izin, tanggal_izin, deskripsi_izin, pelengkap_izin, karyawan_id) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('sssssi', $jenis_izin, $lama_izin, $tanggal_izin, $deskripsi_izin, $pelengkap_izin, $karyawan_id);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Permohonan izin berhasil dikirim.';
        } else {
            error_log("DB Error: " . $stmt->error);
            $response['message'] = 'Gagal menyimpan data ke server.';
        }
        break;
    // ambil data
    case 'GET':
        $karyawan_id = $_GET['karyawan_id'] ?? null;
        if (!$karyawan_id) {
            $response['message'] = 'ID karyawan wajib diisi.';
            break;
        }

        $query = "SELECT * FROM izin WHERE karyawan_id = ? ORDER BY tanggal_izin DESC";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $karyawan_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $row['status'] = $row['status_izin'];
            if ($row['pelengkap_izin']) {
                $row['url_pelengkap'] = $baseUrl . "storage/izin/" . $row['pelengkap_izin'];
            }
            $data[] = $row;
        }
        $response['success'] = true;
        $response['data'] = $data;
        break;

    // delete
    case 'DELETE':
        $id = $input['id_izin'] ?? ($_GET['id_izin'] ?? null);
        if (!$id) {
            $response['message'] = 'ID izin wajib diisi.';
            break;
        }

        $query = "DELETE FROM izin WHERE id_izin = ? AND status_izin = 'Pending'";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $response['success'] = true;
            $response['message'] = 'Data izin berhasil dibatalkan.';
        } else {
            $response['message'] = 'Hanya izin berstatus Pending yang dapat dibatalkan.';
        }
        break;

    default:
        http_response_code(405);
        $response['message'] = 'Metode tidak didukung.';
        break;
}

echo json_encode($response);
$conn->close();
ob_end_flush();