<?php
require_once __DIR__ . "/../../clockin-api/config/connect.php";

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$query = "SELECT * FROM lembur 
          JOIN karyawan KARYAWAN ON lembur.karyawan_id = KARYAWAN.id_karyawan WHERE KARYAWAN.nama_karyawan LIKE '%$search%' OR lembur.atasan LIKE '%$search%'
          ORDER BY lembur.id_lembur DESC";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    echo '';
    echo '<table class="table table-bordered">';
    echo '<thead>
                <tr>
                    <th>ID Lembur</th>
                    <th>Nama Karyawan</th>
                    <th>Tanggal Lembur</th>
                    <th>Deskripsi Lembur</th>
                    <th>Atasan</th>
                    <th>ID Karyawan</th>
                    <th>Lampiran</th>
                    <th>Aksi</th>
                </tr>
            </thead>';
    echo '<tbody>';

    while ($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['id_lembur']) . '</td>';
        echo '<td>' . htmlspecialchars($row['nama_karyawan']) . '</td>';
        echo '<td>' . htmlspecialchars($row['tanggal_lembur']) . '</td>';
        echo '<td>' . htmlspecialchars($row['deskripsi_lembur']) . '</td>';
        echo '<td>' . htmlspecialchars($row['atasan']) . '</td>';
        echo '<td>' . htmlspecialchars($row['karyawan_id']) . '</td>';

        echo '<td>';
        if (!empty($row['lampiran'])) {
            $folderPath = '../clockin-api/storage/lembur/';
            $fileName = $row['lampiran'];
            $pathCekFile = $folderPath . $fileName;
            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            if (file_exists($pathCekFile)) {
                if ($ext === 'pdf') {
                    echo '<embed src="' . $pathCekFile . '" type="application/pdf" width="200px" height="200px">';
                    echo '<br><a href="' . $pathCekFile . '" target="_blank">Buka di Tab Baru</a>';
                } else {
                    echo '<a href="' . $pathCekFile . '" target="_blank">Lihat File</a>';
                }
            } else {
                echo '<span class="text-danger">File tidak ditemukan</span>';
            }
        } else {
            echo 'Tidak ada lampiran';
        }
        echo '</td>';
        echo '<td>
                <a href="component/edit/edit-lembur.php?id=' . urlencode($row['id_lembur']) . '" class="btn btn-sm btn-warning">Edit</a>
                <a href="component/delete/delete-lembur.php?id=' . urlencode($row['id_lembur']) . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin ingin menghapus data ini?\')">Delete</a>
              </td>';

        echo '</tr>';
    }
    echo '</tbody>';
    echo '</table>';
} else {
    echo '<div class="container mt-4">';
    echo '<p style="text-align: center;">Tidak ada data lembur.</p>';
    echo '</div>';
}
$conn->close();
