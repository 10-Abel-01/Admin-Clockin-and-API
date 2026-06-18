<?php
require_once __DIR__ . "/../../clockin-api/config/connect.php";

$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';
$search_param = "%$search%";

// filter 
$filter_type = '';
$filter_value = '';
if ($filter !== '') {
    if (strpos($filter, 'k_') === 0) {
        $filter_type = 'k';
        $filter_value = substr($filter, 2);
    } elseif (strpos($filter, 'j_') === 0) {
        $filter_type = 'j';
        $filter_value = substr($filter, 2);
    } elseif (strpos($filter, 't_') === 0) {
        $filter_type = 't';
        $filter_value = substr($filter, 2); // 'office' atau 'visit'
    }
}

// kondisi untuk query office dan visit
$office_conds = ["(k.nama_karyawan LIKE ? OR a.tanggal_hadir LIKE ?)"];
$office_params = [$search_param, $search_param];
if ($filter_type === 'k') {
    $office_conds[] = "k.id_karyawan = ?";
    $office_params[] = $filter_value;
} elseif ($filter_type === 'j') {
    $office_conds[] = "j.id_jabatan = ?";
    $office_params[] = $filter_value;
} elseif ($filter_type === 't') {
    $office_conds[] = "'office' = ?";
    $office_params[] = $filter_value;
}
// visit
$visit_conds = ["(k.nama_karyawan LIKE ? OR v.tanggal_visit LIKE ?)"];
$visit_params = [$search_param, $search_param];
if ($filter_type === 'k') {
    $visit_conds[] = "k.id_karyawan = ?";
    $visit_params[] = $filter_value;
} elseif ($filter_type === 'j') {
    $visit_conds[] = "j.id_jabatan = ?";
    $visit_params[] = $filter_value;
} elseif ($filter_type === 't') {
    $visit_conds[] = "'visit' = ?";
    $visit_params[] = $filter_value;
}

$sql_office = "SELECT 
            'office' AS sumber_data,
            k.id_karyawan AS karyawan_id, 
            a.id_absensi, 
            a.tanggal_hadir, 
            a.jam_absen_masuk, 
            a.jam_absen_keluar, 
            a.koordinat, 
            a.foto_absensi, 
            a.tipe_absensi, 
            k.nama_karyawan, 
            j.nama_jabatan AS jabatan 
        FROM absensi a
        INNER JOIN karyawan k ON a.karyawan_id = k.id_karyawan
        INNER JOIN jabatan j ON k.jabatan_id = j.id_jabatan
        WHERE " . implode(' AND ', $office_conds);

$sql_visit = "SELECT 
            'visit' AS sumber_data,
            k.id_karyawan AS karyawan_id, 
            v.id_visit AS id_absensi,
            v.tanggal_visit AS tanggal_hadir, 
            v.jam_visit AS jam_absen_masuk, 
            NULL AS jam_absen_keluar, 
            v.koordinat_visit AS koordinat, 
            v.foto_visit AS foto_absensi, 
            'Visit' AS tipe_absensi,
            k.nama_karyawan, 
            j.nama_jabatan AS jabatan 
        FROM visit v
        INNER JOIN karyawan k ON v.karyawan_id = k.id_karyawan
        INNER JOIN jabatan j ON k.jabatan_id = j.id_jabatan
        WHERE " . implode(' AND ', $visit_conds);

$sql = $sql_office . "\nUNION ALL\n" . $sql_visit . "\nORDER BY tanggal_hadir DESC, jam_absen_masuk DESC";

$stmt = $conn->prepare($sql);
// Gabungkan parameter secara berurutan untuk pengikatan
$all_params = array_merge($office_params, $visit_params);
$types = str_repeat('s', count($all_params));
if (count($all_params) > 0) {
    // bind_param perlu referensi
    $bind_names[] = $types;
    for ($i = 0; $i < count($all_params); $i++) {
        $bind_name = 'bind' . $i;
        $$bind_name = $all_params[$i];
        $bind_names[] = &$$bind_name;
    }
    call_user_func_array([$stmt, 'bind_param'], $bind_names);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $current_month = "";

    while ($row = $result->fetch_assoc()) {
        $month_year = date("F Y", strtotime($row['tanggal_hadir']));

        if ($current_month != $month_year) {
            if ($current_month != "") {
                echo "</tbody></table></div></div>";
            }

            $current_month = $month_year;
            $id_bersih = preg_replace("/[^a-zA-Z0-9]/", "", $current_month);

            echo "<div id='area-$id_bersih' class='mb-5 p-3 border rounded shadow-sm bg-white'>";
            echo "<h3 class='text-primary border-bottom pb-2'>Periode: $current_month</h3>";
            echo "<button style='margin: 20px;' onclick=\"exportToExcel('table-$id_bersih', '$current_month')\" class='btn btn-success mb-3'>Ekspor Excel</button>";

            echo "<div class='table-responsive'>";
            echo "<table id='table-$id_bersih' class='table table-hover table-bordered align-middle'>";
            echo "<thead class='table-dark'>
                    <tr>
                        <th>ID</th>
                        <th>Karyawan</th>
                        <th>Jabatan</th>
                        <th>Tanggal</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Lokasi</th>
                        <th>Foto</th>
                        <th>Tipe</th>
                        <th>Aksi</th> 
                    </tr>
                  </thead><tbody>";
        }

        echo "<tr>";
        echo "<td>" . $row['karyawan_id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['nama_karyawan']) . "</td>";
        echo "<td>" . htmlspecialchars($row['jabatan']) . "</td>";
        echo "<td>" . $row['tanggal_hadir'] . "</td>";
        echo "<td>" . ($row['jam_absen_masuk'] ?: '-') . "</td>";
        echo "<td>" . ($row['jam_absen_keluar'] ?: '-') . "</td>";
        echo "<td><a href='https://www.google.com/maps?q=" . $row['koordinat'] . "' target='_blank' class='btn btn-sm btn-outline-info'>Peta</a></td>";

        // Foto
        echo "<td>";
        if (!empty($row['foto_absensi'])) {
            $folder = ($row['sumber_data'] === 'visit') ? "visit/" : "absensi/";
            $foto_name = basename($row['foto_absensi']);
            $url_img = "/clockin/clockin-api/storage/" . $folder . $foto_name;
            echo "<img src='$url_img' width='50' class='img-thumbnail' onclick='window.open(this.src)'>";
        } else {
            echo "-";
        }
        echo "</td>";

        echo "<td>" . ($row['sumber_data'] == 'visit' ? 'Visit' : 'Office') . "</td>";

        echo "<td>
                <a style='color: black;' href='component/delete/delete-absen.php?id=" . $row['id_absensi'] . "&type=" . $row['sumber_data'] . "' 
                   class='btn btn-danger btn-sm' 
                   onclick=\"return confirm('Hapus data ini?')\">
                   Hapus
                </a>
              </td>";
        echo "</tr>";
    }
    echo "</tbody></table></div></div>";
} else {
    echo "<div class='alert alert-warning'>Data absensi tidak ditemukan.</div>";
}
$stmt->close();
