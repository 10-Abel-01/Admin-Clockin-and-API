<?php
require_once __DIR__ . "/../auth-check.php";
require_once __DIR__ . "/../../../clockin-api/config/connect.php";

$id_karyawan = mysqli_real_escape_string($conn, $_GET['id_karyawan']);

$check_sql = "SELECT 
                (SELECT COUNT(*) FROM izin WHERE karyawan_id = '$id_karyawan') as total_izin,
                (SELECT COUNT(*) FROM lembur WHERE karyawan_id = '$id_karyawan') as total_lembur,
                (SELECT COUNT(*) FROM absensi WHERE karyawan_id = '$id_karyawan') as total_absen,
                (SELECT COUNT(*) FROM visit WHERE karyawan_id = '$id_karyawan') as total_visit";
$result_check = $conn->query($check_sql);
$data_relasi = $result_check->fetch_assoc();

$bisa_dihapus = ($data_relasi['total_izin'] == 0 && $data_relasi['total_lembur'] == 0 && $data_relasi['total_absen'] == 0 && $data_relasi['total_visit'] == 0);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Status Penghapusan</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7f6;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 400px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #0056B5;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <div class="card">
        <?php if (!$bisa_dihapus): ?>
            <div style="color: #e74c3c; font-size: 50px;">⚠️</div>
            <h2 style="color: #333;">Aksi Ditolak!</h2>
            <p style="color: #666; line-height: 1.5;">
                Karyawan dengan ID <b><?= $id_karyawan ?></b> tidak bisa dihapus karena memiliki:<br>
                <span style="color: #e74c3c;">
                    - <?= $data_relasi['total_izin'] ?> Data Izin<br>
                    - <?= $data_relasi['total_absen'] ?> Data Absensi<br>
                    - <?= $data_relasi['total_lembur'] ?> Data Lembur<br>
                    - <?= $data_relasi['total_visit'] ?> Data Visit
                </span>
            </p>
            <p style="font-size: 13px; color: #999;">Saran: Nonaktifkan akun saja daripada menghapusnya untuk menjaga histori data.</p>
        <?php else: ?>
            <?php
            $sql_delete = "DELETE FROM karyawan WHERE id_karyawan='$id_karyawan'";
            if ($conn->query($sql_delete) === TRUE) {
                echo "<div style='color: #2ecc71; font-size: 50px;'>✅</div>";
                echo "<h2>Berhasil!</h2>";
                echo "<p>Data karyawan telah dihapus dari sistem.</p>";
            } else {
                echo "<h2>Oops!</h2><p>Terjadi kesalahan: " . $conn->error . "</p>";
            }
            ?>
        <?php endif; ?>

        <a href="../../user.php" class="btn">Kembali ke Daftar User</a>
    </div>

</body>

</html>
<?php $conn->close(); ?>