<?php
require_once "auth-check.php";
require_once __DIR__ . "/../../clockin-api/config/connect.php";

header('Content-Type: application/json');

if (isset($_GET['year'])) {
    $year = intval($_GET['year']);

    $sql = "SELECT 
                'office' AS sumber,
                k.id_karyawan AS karyawan_id, k.nama_karyawan, j.nama_jabatan AS jabatan,
                a.tanggal_hadir, a.jam_absen_masuk, a.jam_absen_keluar, a.koordinat, a.foto_absensi
            FROM absensi a
            JOIN karyawan k ON a.karyawan_id = k.id_karyawan
            JOIN jabatan j ON k.jabatan_id = j.id_jabatan
            WHERE YEAR(a.tanggal_hadir) = ?

            UNION ALL

            SELECT 
                'visit' AS sumber,
                k.id_karyawan AS karyawan_id, k.nama_karyawan, j.nama_jabatan AS jabatan,
                v.tanggal_visit AS tanggal_hadir, v.jam_visit AS jam_absen_masuk, NULL AS jam_absen_keluar, v.koordinat_visit, v.foto_visit
            FROM visit v
            JOIN karyawan k ON v.karyawan_id = k.id_karyawan
            JOIN jabatan j ON k.jabatan_id = j.id_jabatan
            WHERE YEAR(v.tanggal_visit) = ?
            
            ORDER BY tanggal_hadir DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $year, $year);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
    $stmt->close();
} else {
    $query = "SELECT YEAR(tanggal_hadir) as year FROM absensi 
              UNION 
              SELECT YEAR(tanggal_visit) as year FROM visit 
              ORDER BY year DESC";

    $result = $conn->query($query);

    $years = [];
    while ($row = $result->fetch_assoc()) {
        if ($row['year']) {
            $years[] = $row['year'];
        }
    }

    echo json_encode($years);
}

$conn->close();
