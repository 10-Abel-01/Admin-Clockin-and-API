<?php
require_once __DIR__ . "/../../../clockin-api/config/connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $karyawan_id = $_POST['karyawan_id'];
    $total_kuota = $_POST['total_kuota'];
    $tahun = $_POST['tahun'];

    if ($karyawan_id === 'all') {
        $query = "INSERT INTO kuota_cuti (karyawan_id, total_kuota, sisa_kuota, tahun, terpakai) 
          SELECT id_karyawan, ?, ?, ?, 0 FROM karyawan
          ON DUPLICATE KEY UPDATE total_kuota = VALUES(total_kuota), sisa_kuota = VALUES(sisa_kuota), terpakai = 0";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('iii', $total_kuota, $total_kuota, $tahun);
    } else {
        $query = "INSERT INTO kuota_cuti (karyawan_id, total_kuota, tahun) 
                  VALUES (?, ?, ?)
                  ON DUPLICATE KEY UPDATE total_kuota = VALUES(total_kuota), tahun = VALUES(tahun)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('iii', $karyawan_id, $total_kuota, $tahun);
    }

    if ($stmt->execute()) {
        header('Location: ../../cuti.php?status=success');
    } else {
        header('Location: ../../cuti.php?status=error');
    }

    $stmt->close();
    $conn->close();
} else {
    header('Location: ../../cuti.php');
    exit;
}
