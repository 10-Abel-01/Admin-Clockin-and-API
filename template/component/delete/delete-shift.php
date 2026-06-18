<?php
require_once __DIR__ . "/../auth-check.php";
require_once __DIR__ . "/../../../clockin-api/config/connect.php";

$id_shift = $_GET['id_shift'] ?? null;

if ($id_shift) {
    $check_absensi = $conn->prepare("SELECT id_absensi FROM absensi WHERE shift_id = ? LIMIT 1");
    $check_absensi->bind_param("i", $id_shift);
    $check_absensi->execute();
    $res_absensi = $check_absensi->get_result();

    if ($res_absensi->num_rows > 0) {
        header("Location: ../../shift.php?status=used_by_employee");
        exit();
    }

    $check_name = $conn->prepare("SELECT jadwal_shift FROM shift WHERE id_shift = ?");
    $check_name->bind_param("i", $id_shift);
    $check_name->execute();
    $nama_jadwal = $check_name->get_result()->fetch_assoc()['jadwal_shift'] ?? '';

    $check_relasi = $conn->prepare("SELECT id_jadwal_shift_bulanan FROM jadwal_shift_bulanan WHERE jadwal_bulanan = ?");
    $check_relasi->bind_param("s", $nama_jadwal);
    $check_relasi->execute();
    
    if ($check_relasi->get_result()->num_rows > 0) {
        header("Location: ../../shift.php?status=used_in_monthly");
        exit();
    }

    $stmt = $conn->prepare("DELETE FROM shift WHERE id_shift = ?");
    $stmt->bind_param("i", $id_shift);

    if ($stmt->execute()) {
        header("Location: ../../shift.php?status=deleted");
    } else {
        header("Location: ../../shift.php?status=error");
    }
}
$conn->close();