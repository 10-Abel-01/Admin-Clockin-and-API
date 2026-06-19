<?php
require_once __DIR__ . "/../../clockin-api/config/connect.php";

$search = isset($_GET['search']) ? $_GET['search'] : '';
$search_param = "%$search%";

$sql = "SELECT j.`nama_jabatan`, k.`id_karyawan`, k.`nama_karyawan`, k.`jenis_kelamin`, 
               k.`tanggal_lahir`, k.`email`, k.`no_telp`, k.`foto_profil`, k.`rekening`, k.`bank` 
        FROM `jabatan` j
        INNER JOIN `karyawan` k ON j.`id_jabatan` = k.`jabatan_id`
        WHERE k.`nama_karyawan` LIKE ?
        ORDER BY j.`nama_jabatan` ASC, k.`nama_karyawan` ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $search_param);
$stmt->execute();
$result = $stmt->get_result();

$current_jabatan = "";

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    if ($current_jabatan != $row['nama_jabatan']) {
      if ($current_jabatan != "") {
        echo "</tbody></table></div></div>";
      }

      $current_jabatan = $row['nama_jabatan'];
      $id_bersih = preg_replace("/[^a-zA-Z0-9]/", "", $current_jabatan);

      echo "<div class='detail-jabatan border p-3 mb-4 bg-light rounded shadow-sm'>";
      
      echo "<h2 style='text-align: center;' class='mb-3'>Jabatan: " . htmlspecialchars($current_jabatan) . "</h2>";
      echo "<button style='margin: 20px;' onclick=\"exportToExcel('table-$id_bersih', '$current_jabatan')\" 
                          class='btn btn-success btn-sm mb-3 m-3'>
                    <i class='bi bi-file-earmark-excel'></i> Rekap Via Excel
                  </button>";

      echo "<div class='table-responsive'>";
      echo "<table id='table-$id_bersih' class='table table-bordered bg-white'>";
      echo "<thead class='table-dark'>
                    <tr>
                        <th>ID Karyawan</th>
                        <th>Nama</th>
                        <th>L/P</th>
                        <th>Email</th>
                        <th>Foto Profil</th>
                        <th>Jabatan</th>
                    </tr>
                  </thead><tbody>";
    }

    $foto_clean = basename($row['foto_profil']);
    $url_img = "../clockin-api/storage/profil/" . $foto_clean;
    $path_internal = realpath(__DIR__ . "/../../clockin-api/storage/profil/" . $foto_clean);

    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['id_karyawan']) . "</td>";
    echo "<td>" . htmlspecialchars($row['nama_karyawan']) . "</td>";
    echo "<td>" . $row['jenis_kelamin'] . "</td>";
    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
    echo "<td>";
    if ($foto_clean && $path_internal && file_exists($path_internal)) {
      echo "<img src='$url_img' width='60' height='60' class='rounded-circle' style='object-fit:cover;'>";
    } else {
      echo "<img src='https://placehold.co/60x60?text=No+User' class='rounded-circle'>";
    }
    echo "</td>";
    echo "<td>" . htmlspecialchars($row['nama_jabatan']) . "</td>";
    echo "</tr>";
  }
  echo "</tbody></table></div></div>";
} else {
  echo "<div class='alert alert-info'>Tidak ada data ditemukan.</div>";
}
$stmt->close();
$conn->close();
