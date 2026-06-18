<?php
require_once __DIR__ . "/../../clockin-api/config/connect.php";
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$query = "SELECT * FROM izin IZIN
          JOIN karyawan KARYAWAN ON IZIN.karyawan_id = KARYAWAN.id_karyawan WHERE KARYAWAN.nama_karyawan LIKE '%$search%' OR KARYAWAN.email LIKE '%$search%'
          ORDER BY IZIN.id_izin DESC";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    echo '';
    echo '<table class="table table-bordered">';
    echo '<thead>
                <tr>
                    <th>ID Izin</th>
                    <th>Nama karyawan</th>
                    <th>Jenis Izin</th>
                    <th>Lama Izin</th>
                    <th>Tanggal Izin</th>
                    <th>Deskripsi</th>
                    <th>Pelengkap</th>
                    <th>ID Karyawan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>';
    echo '<tbody>';

    while ($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['id_izin']) . '</td>';
        echo '<td>' . htmlspecialchars($row['nama_karyawan']) . '</td>';
        echo '<td>' . htmlspecialchars($row['jenis_izin']) . '</td>';
        echo '<td>' . htmlspecialchars($row['lama_izin']) . '</td>';
        echo '<td>' . htmlspecialchars($row['tanggal_izin']) . '</td>';
        echo '<td>' . htmlspecialchars($row['deskripsi_izin']) . '</td>';
        echo '<td>';
        if (!empty($row['pelengkap_izin'])) {
            $folderPath = '../clockin-api/storage/izin/';
            $fileName = $row['pelengkap_izin'];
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
                echo '<span class="text-danger">File tidak ditemukan di: ' . $pathCekFile . '</span>';
            }
        }
        echo '</td>';
        echo '<td>' . htmlspecialchars($row['karyawan_id']) . '</td>';
        echo '<td>' . htmlspecialchars($row['status_izin']) . '</td>';
        echo '<td>
                <form class="d-grid gap-2" method="POST" action="component/edit/edit-izin-status.php">
                    <input type="hidden" name="id_izin" value="' . htmlspecialchars($row['id_izin']) . '">
                    <select name="status_izin" class="form-select form-select-sm">
                        <option value="Pending"' . ($row['status_izin'] === 'Pending' ? ' selected' : '') . '>Pending</option>
                        <option value="Disetujui"' . ($row['status_izin'] === 'Disetujui' ? ' selected' : '') . '>Disetujui</option>
                        <option value="Ditolak"' . ($row['status_izin'] === 'Ditolak' ? ' selected' : '') . '>Ditolak</option>
                    </select>
                    <button style="display: block;" type="submit" class="btn btn-sm btn-primary mt-1">Update</button>
                    <a style="display: block;" href="component/delete/delete-izin.php?id_izin=' . htmlspecialchars($row['id_izin']) . '" class="btn btn-sm btn-danger mt-1" onclick="return confirm(\'Hapus data ini?\')">Hapus</a>
                </form>
            </td>';
        echo '</tr>';
    }

    echo '</tbody>';
    echo '</table>';
} else {
    echo '<div class="container mt-4">';
    echo '<p style="text-align: center;">Tidak ada data izin.</p>';
    echo '</div>';
}
$conn->close();
