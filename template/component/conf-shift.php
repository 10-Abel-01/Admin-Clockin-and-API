<?php
require_once "auth-check.php";
require_once __DIR__ . "/../../clockin-api/config/connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jadwal = $_POST['jadwal_shift'];
    $jam_masuk_shift = $_POST['jam_masuk_shift'];
    $jam_pulang_shift = $_POST['jam_pulang_shift'];

    $stmt = $conn->prepare("INSERT INTO shift (jadwal_shift, jam_masuk_shift, jam_pulang_shift) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $jadwal, $jam_masuk_shift, $jam_pulang_shift);

    if ($stmt->execute()) {
        header("Location: ../shift.php?status=success");
        exit();
    } else {
        header("Location: ../shift.php?status=error");
        exit();
    }
    
    $stmt->close();
}
$conn->close();
?>