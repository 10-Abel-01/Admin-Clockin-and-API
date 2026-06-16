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
    echo json_encode(["success" => false, "message" => "Gagal memuat data shift."]);
    exit;
});

try {
    $sql = "SELECT id_shift, jadwal_shift AS jadwal, jam_masuk_shift, jam_pulang_shift FROM shift ORDER BY id_shift ASC";
    $result = $conn->query($sql);

    $shifts = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $shifts[] = [
                "id_shift"         => (int)($row['id_shift'] ?? 0),
                "jadwal"           => (string)($row['jadwal'] ?? "Tidak Diketahui"),
                "jam_masuk_shift"  => (string)($row['jam_masuk_shift'] ?? "00:00:00"),
                "jam_pulang_shift" => (string)($row['jam_pulang_shift'] ?? "00:00:00")
            ];
        }
    }

    echo json_encode([
        "success" => true,
        "data"    => $shifts
    ]);

} catch (Exception $e) {
    error_log("Exception in api-shift.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Terjadi kesalahan internal server."
    ]);
}

$conn->close();
ob_end_flush();