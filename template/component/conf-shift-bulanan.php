<?php
require_once "auth-check.php";
require_once __DIR__ . "/../../clockin-api/config/connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bulan = $_POST['bulan'] ?? '';
    $tahun = intval($_POST['tahun'] ?? 0);
    $jadwal_bulanan = $_POST['jadwal'] ?? '';

    if (empty($bulan) || empty($tahun) || empty($jadwal_bulanan)) {
        header("Location: ../shift.php?status=invalid");
        exit();
    }

    $sql_check = "SELECT id_jadwal_shift_bulanan FROM jadwal_shift_bulanan WHERE bulan = ? AND tahun = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("si", $bulan, $tahun);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        $sql_update = "UPDATE jadwal_shift_bulanan SET jadwal_bulanan = ? WHERE bulan = ? AND tahun = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("ssi", $jadwal_bulanan, $bulan, $tahun);
        $success = $stmt_update->execute();
    } else {
        $sql_insert = "INSERT INTO jadwal_shift_bulanan (bulan, tahun, jadwal_bulanan) VALUES (?, ?, ?)";
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->bind_param("sis", $bulan, $tahun, $jadwal_bulanan);
        $success = $stmt_insert->execute();
    }

    if ($success) {
        header("Location: ../shift.php?status=saved");
    } else {
        header("Location: ../shift.php?status=error");
    }
    exit();
}

$conn->close();
