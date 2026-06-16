<?php
session_start();
ob_start();

ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/private_error_log_xyz123.log');
date_default_timezone_set('Asia/Jakarta');

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include "../config/connect.php";

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr in $errfile on line $errline");
    if (!headers_sent()) http_response_code(500);
    echo json_encode(["success" => false, "message" => "Terjadi gangguan pada sistem kuota."]);
    exit;
});

if ($method === 'POST' && isset($_POST['id_izin']) && isset($_POST['status'])) {
    
    $id_izin = $_POST['id_izin'];
    $status  = $_POST['status'];

    $conn->begin_transaction();

    try {
        $stmt = $conn->prepare("SELECT jenis_izin, lama_izin, tanggal_izin, karyawan_id, status_izin FROM izin WHERE id_izin = ? FOR UPDATE");
        $stmt->bind_param("i", $id_izin);
        $stmt->execute();
        $izin = $stmt->get_result()->fetch_assoc();

        if (!$izin) throw new Exception("Data izin tidak ditemukan");
        if ($izin['status_izin'] === 'Disetujui') throw new Exception("Izin sudah disetujui sebelumnya");

        $updIzin = $conn->prepare("UPDATE izin SET status_izin = ? WHERE id_izin = ?");
        $updIzin->bind_param("si", $status, $id_izin);
        $updIzin->execute();

        if ($status === 'Disetujui' && $izin['jenis_izin'] === 'Cuti Tahunan') {
            $pengurang = ($izin['lama_izin'] === 'Sehari Penuh') ? 1 : 0.5;
            $tahun     = date('Y', strtotime($izin['tanggal_izin']));

            $updKuota = $conn->prepare("
                UPDATE kuota_cuti 
                SET terpakai = terpakai + ?, sisa_kuota = sisa_kuota - ? 
                WHERE karyawan_id = ? AND tahun = ? AND sisa_kuota >= ?
            ");
            $updKuota->bind_param("ddiid", $pengurang, $pengurang, $izin['karyawan_id'], $tahun, $pengurang);
            $updKuota->execute();

            if ($conn->affected_rows === 0) {
                throw new Exception("Kuota cuti tidak mencukupi atau record kuota belum dibuat.");
            }
        }

        $conn->commit();
        ob_end_clean();
        echo json_encode(['success' => true, 'message' => 'Izin berhasil diproses']);
        exit;

    } catch (Exception $e) {
        $conn->rollback();
        error_log("Approval Error: " . $e->getMessage());
        ob_end_clean();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

$karyawan_id = $_GET['karyawan_id'] ?? $_POST['karyawan_id'] ?? null;

if ($karyawan_id) {
    try {
        $tahun = date('Y');
        $stmt = $conn->prepare("SELECT total_kuota, sisa_kuota FROM kuota_cuti WHERE karyawan_id = ? AND tahun = ?");
        $stmt->bind_param("ii", $karyawan_id, $tahun);
        $stmt->execute();
        $kuota = $stmt->get_result()->fetch_assoc();

        if (!$kuota) throw new Exception("Data kuota cuti tahun $tahun belum tersedia.");

        ob_end_clean();
        echo json_encode([
            'success' => true,
            'total_kuota' => (float)$kuota['total_kuota'],
            'sisa_kuota' => (float)$kuota['sisa_kuota']
        ]);
        exit;

    } catch (Exception $e) {
        error_log("Quota Check Error: " . $e->getMessage());
        ob_end_clean();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Parameter tidak lengkap.']);
$conn->close();
ob_end_flush();