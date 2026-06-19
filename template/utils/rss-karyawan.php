<?php
require_once __DIR__ . "/../../clockin-api/config/connect.php";
$karyawanQuery = "SELECT id_karyawan, nama_karyawan FROM karyawan";
$karyawanResult = $conn->query($karyawanQuery);

if ($karyawanResult && $karyawanResult->num_rows > 0) {
    while ($karyawanRow = $karyawanResult->fetch_assoc()) {
        echo '<option value="' . htmlspecialchars($karyawanRow['id_karyawan']) . '">' . htmlspecialchars($karyawanRow['nama_karyawan']) . '</option>';
    }
}
?>