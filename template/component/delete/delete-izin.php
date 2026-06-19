<?php
require_once __DIR__ . "/../auth-check.php";
require_once __DIR__ . "/../../../clockin-api/config/connect.php";
$id = isset($_GET['id_izin']) ? intval($_GET['id_izin']) : 0;

if ($id > 0) {
    $res = $conn->query("SELECT pelengkap_izin, status_izin, jenis_izin, lama_izin, karyawan_id, tanggal_izin FROM izin WHERE id_izin = $id");

    if ($res && $row = $res->fetch_assoc()) {
        if ($row['status_izin'] === 'Disetujui' && $row['jenis_izin'] === 'Cuti Tahunan') {
            $pengurang = ($row['lama_izin'] === 'Sehari Penuh') ? 1 : 0.5;
            $tahun = date('Y', strtotime($row['tanggal_izin']));
            $conn->query("UPDATE kuota_cuti SET terpakai = terpakai - $pengurang, sisa_kuota = sisa_kuota + $pengurang 
                          WHERE karyawan_id = {$row['karyawan_id']} AND tahun = '$tahun'");
        }

        if (!empty($row['pelengkap_izin'])) {
            $filePath = __DIR__ . '/../../../../clockin-api/storage/izin/' . $row['pelengkap_izin'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
    }
    $conn->query("DELETE FROM izin WHERE id_izin = $id");
}
header("Location: ../../izin.php");
exit;
