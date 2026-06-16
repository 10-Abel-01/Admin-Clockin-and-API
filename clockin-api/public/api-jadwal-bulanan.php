<?php
session_start();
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

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr in $errfile on line $errline");
    if (!headers_sent()) http_response_code(500);
    echo json_encode(["success" => false, "message" => "Terjadi gangguan saat memuat jadwal."]);
    exit;
});

try {
    $sql = "SELECT bulan, tahun, jadwal_bulanan 
            FROM jadwal_shift_bulanan 
            ORDER BY tahun DESC, 
            FIELD(bulan, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember') DESC";
    
    $result = $conn->query($sql);

    $data = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $jadwal_raw = $row['jadwal_bulanan'];
            $jadwal_decoded = json_decode($jadwal_raw);

            $data[] = [
                "bulan" => $row['bulan'] ?? "Tidak Diketahui",
                "tahun" => (int)($row['tahun'] ?? 0),
                "jadwal_bulanan" => (json_last_error() === JSON_ERROR_NONE) ? $jadwal_decoded : $jadwal_raw
            ];
        }
    }

    echo json_encode([
        "success" => true,
        "data" => $data
    ]);

} catch (Exception $e) {
    error_log("Exception in api-jadwal-bulanan.php: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Gagal mengambil data jadwal dari server."
    ]);
}

$conn->close();
ob_end_flush();