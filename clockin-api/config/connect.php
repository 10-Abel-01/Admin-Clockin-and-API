<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $host = "localhost";
    $user = "root"; 
    $pass = "";
    $db   = "clockin";
    $conn = mysqli_init();
    $conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5); 
    $conn->real_connect($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");

    date_default_timezone_set('Asia/Jakarta');
    $conn->query("SET time_zone = '+07:00'");

} catch (Exception $e) {
    error_log("Connection Failed [" . date('Y-m-d H:i:s') . "]: " . $e->getMessage());
    if (ob_get_length()) ob_clean();

    header('Content-Type: application/json');
    http_response_code(500);
    
    die(json_encode([
        "success" => false, 
        "message" => "Sistem sedang sibuk, silakan coba beberapa saat lagi."
    ]));
}