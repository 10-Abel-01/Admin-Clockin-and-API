<?php
session_start();
ob_start();

ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/private_error_log_xyz123.log');

date_default_timezone_set('Asia/Jakarta');
header('Content-Type: application/json');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include "../config/connect.php";

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true) ?? [];
$response = ['success' => false, 'message' => '', 'data' => null];

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr in $errfile on line $errline");
    if (!headers_sent()) http_response_code(500);
    echo json_encode(["success" => false, "message" => "Terjadi gangguan pada server lembur."]);
    exit;
});

$baseUrl = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . $_SERVER['HTTP_HOST'] . str_replace("/public/api-lembur.php", "/", $_SERVER['PHP_SELF']);

switch ($method) {
    case 'POST':
        if (isset($input['_method']) && $input['_method'] === 'DELETE') {
            handleDelete($conn, $input['id_lembur'] ?? null);
            exit;
        }

        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        if (strpos($contentType, 'application/json') !== false) {
            $karyawan_id = $input['karyawan_id'] ?? null;
            $tanggal_lembur = $input['tanggal_lembur'] ?? null;
            $deskripsi_lembur = $input['deskripsi_lembur'] ?? null;
            $atasan = $input['atasan'] ?? null;
        } else {
            $karyawan_id = $_POST['karyawan_id'] ?? null;
            $tanggal_lembur = $_POST['tanggal_lembur'] ?? null;
            $deskripsi_lembur = $_POST['deskripsi_lembur'] ?? null;
            $atasan = $_POST['atasan'] ?? null;
        }

        if (!$karyawan_id || !$tanggal_lembur || !$deskripsi_lembur || !$atasan) {
            $response['message'] = 'Data tidak lengkap.';
            echo json_encode($response);
            exit;
        }

        $lampiran = null;
        if (isset($_FILES['lampiran']) && $_FILES['lampiran']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../storage/lembur/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            $fileExtension = strtolower(pathinfo($_FILES['lampiran']['name'], PATHINFO_EXTENSION));
            $allowedExt = ['pdf', 'jpg', 'jpeg', 'png'];

            if (!in_array($fileExtension, $allowedExt)) {
                $response['message'] = 'Format file tidak didukung (PDF/JPG/PNG).';
                echo json_encode($response);
                exit;
            }

            if ($_FILES['lampiran']['size'] > 5 * 1024 * 1024) {
                $response['message'] = 'Ukuran file maksimal 5MB.';
                echo json_encode($response);
                exit;
            }

            $newFileName = "lembur_" . date('Ymd_His') . "_" . substr(md5(uniqid()), 0, 8) . "." . $fileExtension;
            if (move_uploaded_file($_FILES['lampiran']['tmp_name'], $uploadDir . $newFileName)) {
                $lampiran = $newFileName;
            }
        }

        $stmt = $conn->prepare("INSERT INTO lembur (karyawan_id, tanggal_lembur, deskripsi_lembur, atasan, lampiran) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('issss', $karyawan_id, $tanggal_lembur, $deskripsi_lembur, $atasan, $lampiran);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Data lembur berhasil disimpan.';
        } else {
            error_log("DB Insert Error: " . $stmt->error);
            $response['message'] = 'Gagal menyimpan data ke server.';
        }
        $stmt->close();
        break;

    case 'GET':
        $karyawan_id = $_GET['karyawan_id'] ?? null;
        if (!$karyawan_id) {
            $response['message'] = 'ID karyawan wajib diisi.';
            break;
        }

        $stmt = $conn->prepare("SELECT * FROM lembur WHERE karyawan_id = ? ORDER BY tanggal_lembur DESC");
        $stmt->bind_param('i', $karyawan_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $data = [];
        while ($row = $result->fetch_assoc()) {
            if ($row['lampiran']) {
                $row['url_lampiran'] = $baseUrl . "storage/lembur/" . $row['lampiran'];
            }
            $data[] = $row;
        }
        $response['success'] = true;
        $response['data'] = $data;
        $stmt->close();
        break;

    case 'PUT':
        $id = $input['id_lembur'] ?? null;
        if (!$id) { $response['message'] = 'ID lembur wajib diisi.'; break; }

        $stmt = $conn->prepare("UPDATE lembur SET tanggal_lembur = ?, durasi_lembur = ?, deskripsi_lembur = ? WHERE id_lembur = ?");
        $stmt->bind_param('sssi', $input['tanggal_lembur'], $input['durasi_lembur'], $input['deskripsi_lembur'], $id);
        
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Data lembur berhasil diperbarui.';
        } else {
            $response['message'] = 'Gagal memperbarui data.';
        }
        $stmt->close();
        break;

    case 'DELETE':
        handleDelete($conn, $input['id_lembur'] ?? null);
        exit;

    default:
        $response['message'] = 'Metode request tidak valid.';
        break;
}

function handleDelete($conn, $id) {
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'ID wajib diisi.']);
        return;
    }
    $stmt = $conn->prepare("DELETE FROM lembur WHERE id_lembur = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Data lembur berhasil dihapus.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus data.']);
    }
    $stmt->close();
}

echo json_encode($response);
$conn->close();
ob_end_flush();