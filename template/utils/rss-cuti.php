<?php
require_once __DIR__ . "/../../clockin-api/config/connect.php";
$tahun_sekarang = date('Y');
$query = "
    SELECT k.`id_karyawan`, k.`nama_karyawan`, j.`nama_jabatan`, 
           c.`total_kuota`, c.`tahun`, c.`terpakai`, c.`sisa_kuota`
    FROM karyawan k
    LEFT JOIN jabatan j ON k.jabatan_id = j.id_jabatan
    LEFT JOIN kuota_cuti c ON k.id_karyawan = c.karyawan_id 
    AND c.tahun = $tahun_sekarang
";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['id_karyawan']) . '</td>';
        echo '<td>' . htmlspecialchars($row['nama_karyawan']) . '</td>';
        echo '<td>' . htmlspecialchars($row['nama_jabatan']) . '</td>';
        echo '<td>' . htmlspecialchars($row['terpakai'] ?? '0') . '</td>';
        echo '<td>' . htmlspecialchars($row['sisa_kuota'] ?? '0') . '</td>';
        echo '<td>' . htmlspecialchars($row['total_kuota'] ?? '0') . '</td>';
        echo '<td>' . htmlspecialchars($row['tahun'] ?? date('Y')) . '</td>';
        echo '<td><a href="component/edit/edit-cuti.php?id_karyawan=' . urlencode($row['id_karyawan']) . '" class="btn btn-primary btn-sm">Edit</a></td>';
        echo '</tr>';
    }
} else {
    echo '<tr><td colspan="8">Tidak ada data kuota cuti.</td></tr>';
}
