<?php
require_once __DIR__ . "/../../clockin-api/config/connect.php";

$search = isset($_GET['search']) ? $_GET['search'] : '';
$search_param = "%$search%";
$sql = "SELECT k.`id_karyawan`, k.`nama_karyawan`, k.`jenis_kelamin`, k.`tanggal_lahir`, 
               k.`email`, k.`no_telp`, j.`nama_jabatan` AS `jabatan`, k.`foto_profil`, k.`rekening`
        FROM `karyawan` k
        LEFT JOIN `jabatan` j ON k.`jabatan_id` = j.`id_jabatan`
        WHERE k.`nama_karyawan` LIKE ? OR k.`email` LIKE ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $search_param, $search_param);
$stmt->execute();
$result = $stmt->get_result();

$table_id = "userTableKaryawan";

if ($result->num_rows > 0) {
  echo "<div class='mb-3'>
            <button onclick=\"exportToExcel('$table_id', 'Data_Karyawan')\" class='btn btn-success'>
                <i class='bi bi-file-earmark-excel'></i> Rekap Via Excel
            </button>
          </div>";

  echo "<table id='$table_id' class='table table-striped table-bordered'>";
  echo "<thead class='table-dark'>
            <tr>
                <th>ID Karyawan</th>
                <th>Nama</th>
                <th>L/P</th>
                <th>Tgl Lahir</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Jabatan</th>
                <th>Foto Profil</th>
                <th>Rekening</th>
                <th>Aksi</th>
            </tr>
          </thead>";
  echo "<tbody>";

  while ($row = $result->fetch_assoc()) {
    // Path Foto Profil
    $foto_name = basename($row['foto_profil']);
    $path_internal = realpath(__DIR__ . "/../../clockin-api/storage/profil/" . $foto_name);
    $url_img = "../clockin-api/storage/profil/" . $foto_name;

    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['id_karyawan']) . "</td>";
    echo "<td>" . htmlspecialchars($row['nama_karyawan']) . "</td>";
    echo "<td>" . $row['jenis_kelamin'] . "</td>";
    echo "<td>" . $row['tanggal_lahir'] . "</td>";
    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
    echo "<td>" . htmlspecialchars($row['no_telp']) . "</td>";
    echo "<td>" . htmlspecialchars($row['jabatan']) . "</td>";

    echo "<td>";
    if ($foto_name && $path_internal && file_exists($path_internal)) {
      echo "<img src='$url_img' width='60' height='60' class='rounded-circle' style='object-fit:cover;'>";
    } else {
      echo "<img src='https://placehold.co/60x60?text=No+User' class='rounded-circle'>";
    }
    echo "</td>";

    echo "<td>" . htmlspecialchars($row['rekening']) . "</td>";
    echo "<td>
                <div class='d-flex flex-column'>
                    <a href='component/edit/edit-user.php?id_karyawan=" . $row['id_karyawan'] . "' class='btn btn-warning btn-sm mb-1'>Edit</a>
                    <a href='component/delete/delete-user.php?id_karyawan=" . $row['id_karyawan'] . "' class='btn btn-danger btn-sm' 
                       onclick=\"return confirm('Hapus data karyawan " . $row['nama_karyawan'] . "?')\">Hapus</a>
                </div>
              </td>";
    echo "</tr>";
  }
  echo "</tbody></table>";
} else {
  echo "<div class='alert alert-info'>Tidak ada data karyawan ditemukan.</div>";
}
$stmt->close();
