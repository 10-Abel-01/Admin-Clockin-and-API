<?php
session_start();
require_once "../auth-check.php";
require_once __DIR__ . "/../../../clockin-api/config/connect.php";

if (!isset($_POST['id_izin'], $_POST['status_izin'])) {
    header("Location: ../../izin.php");
    exit;
}

$id_izin     = intval($_POST['id_izin']);
$status_baru = $_POST['status_izin'];

$status_valid = ['Pending', 'Disetujui', 'Ditolak'];
if (!in_array($status_baru, $status_valid)) {
    header("Location: ../../izin.php");
    exit;
}

mysqli_begin_transaction($conn);

try {

    $stmt = $conn->prepare("
        SELECT jenis_izin, lama_izin, tanggal_izin, karyawan_id, status_izin
        FROM izin
        WHERE id_izin = ?
        FOR UPDATE
    ");
    $stmt->bind_param("i", $id_izin);
    $stmt->execute();
    $izin = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$izin) {
        throw new Exception("Data izin tidak ditemukan");
    }

    if ($izin['status_izin'] === $status_baru) {
        throw new Exception("Status izin tidak berubah");
    }

    $stmt = $conn->prepare("
        UPDATE izin
        SET status_izin = ?
        WHERE id_izin = ?
    ");
    $stmt->bind_param("si", $status_baru, $id_izin);
    $stmt->execute();
    $stmt->close();


    if (!$izin) {
        throw new Exception("Data izin tidak ditemukan");
    }
    if ($izin['status_izin'] === $status_baru) {
        header("Location: ../../izin.php");
        exit;
    }

    $status_lama = $izin['status_izin'];
    $pengurang = ($izin['lama_izin'] === 'Sehari Penuh') ? 1 : 0.5;
    $tahun = date('Y', strtotime($izin['tanggal_izin']));

    if ($status_baru === 'Disetujui' && $izin['jenis_izin'] === 'Cuti Tahunan') {
        $stmt = $conn->prepare("UPDATE kuota_cuti SET terpakai = terpakai + ?, sisa_kuota = sisa_kuota - ? 
                            WHERE karyawan_id = ? AND tahun = ? AND sisa_kuota >= ?");
        $stmt->bind_param("ddiii", $pengurang, $pengurang, $izin['karyawan_id'], $tahun, $pengurang);
        $stmt->execute();
        if ($stmt->affected_rows === 0) {
            throw new Exception("Kuota tidak cukup");
        }
        $stmt->close();
    }

    if ($status_lama === 'Disetujui' && $status_baru !== 'Disetujui' && $izin['jenis_izin'] === 'Cuti Tahunan') {
        $stmt = $conn->prepare("UPDATE kuota_cuti SET terpakai = terpakai - ?, sisa_kuota = sisa_kuota + ? 
                            WHERE karyawan_id = ? AND tahun = ?");
        $stmt->bind_param("ddii", $pengurang, $pengurang, $izin['karyawan_id'], $tahun);
        $stmt->execute();
        $stmt->close();
    }

    $stmt = $conn->prepare("UPDATE izin SET status_izin = ? WHERE id_izin = ?");
    $stmt->bind_param("si", $status_baru, $id_izin);
    $stmt->execute();
    $stmt->close();

    mysqli_commit($conn);
} catch (Exception $e) {

    mysqli_rollback($conn);
}

$conn->close();

header("Location: ../../izin.php");
exit;
