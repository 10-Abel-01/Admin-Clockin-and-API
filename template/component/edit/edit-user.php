<?php
require_once "../auth-check.php";
require_once __DIR__ . "/../../../clockin-api/config/connect.php";

if (isset($_GET['id_karyawan'])) {
    $id_karyawan = $_GET['id_karyawan'];
    $sql = "SELECT k.`id_karyawan`, k.`nama_karyawan`, k.`jenis_kelamin`, k.`tanggal_lahir`, k.`email`, k.`no_telp`, j.`nama_jabatan` AS `jabatan`, k.`foto_profil`, k.`rekening`, k.`bank`, k.`kata_sandi`, k.`jabatan_id`
              FROM `karyawan` k
              LEFT JOIN `jabatan` j ON k.`jabatan_id` = j.`id_jabatan`
              WHERE k.`id_karyawan` = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_karyawan);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "Data tidak ditemukan.";
        exit;
    }
} else {
    echo "ID karyawan tidak ditemukan.";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_karyawan = $_POST['nama_karyawan'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $email = $_POST['email'];
    $no_telp = $_POST['no_telp'];
    $id_jabatan = (int)$_POST['id_jabatan'];
    $rekening = $_POST['rekening'];
    $bank = isset($_POST['bank']) ? $_POST['bank'] : $row['bank'];
    $new_password = isset($_POST['kata_sandi']) ? trim($_POST['kata_sandi']) : '';

    $fields = "nama_karyawan = ?, jenis_kelamin = ?, tanggal_lahir = ?, email = ?, no_telp = ?, jabatan_id = ?, rekening = ?, bank = ?";
    $types = "sssssiss";
    $params = [$nama_karyawan, $jenis_kelamin, $tanggal_lahir, $email, $no_telp, $id_jabatan, $rekening, $bank];

    if (!empty($new_password)) {
        $hashed = password_hash($new_password, PASSWORD_BCRYPT);
        $fields .= ", kata_sandi = ?";
        $types .= "s";
        $params[] = $hashed;
    }

    $sql_update = "UPDATE karyawan SET $fields WHERE id_karyawan = ?";
    $types .= "i";
    $params[] = $id_karyawan;

    $stmt_update = $conn->prepare($sql_update);
    if ($stmt_update === false) {
        echo "Gagal menyiapkan statement: " . $conn->error;
        exit;
    }
    $bind_names[] = $types;
    for ($i = 0; $i < count($params); $i++) {
        $bind_names[] = &$params[$i];
    }
    call_user_func_array([$stmt_update, 'bind_param'], $bind_names);

    if ($stmt_update->execute()) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='../../user.php';</script>";
    } else {
        echo "Gagal memperbarui data: " . $stmt_update->error;
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Karyawan</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="style/user.css">
</head>

<body>
    <div class="main-edit-user">
        <div class="container mt-5 justify-content-center">
            <h1>Edit Data Karyawan</h1>
            <form method="POST">
                <div class="box mb-3">
                    <label for="nama_karyawan" class="form-label">Nama Karyawan</label>
                    <input type="text" class="form-control" id="nama_karyawan" name="nama_karyawan" value="<?php echo $row['nama_karyawan']; ?>" required>
                </div>
                <div class="box mb-3">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                    <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="L" <?php echo $row['jenis_kelamin'] === 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                        <option value="P" <?php echo $row['jenis_kelamin'] === 'P' ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </div>
                <div class="box mb-3">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo $row['tanggal_lahir']; ?>" required>
                </div>
                <div class="box mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo $row['email']; ?>" required>
                </div>
                <div class="box mb-3">
                    <label for="no_telp" class="form-label">Telepon</label>
                    <input type="text" class="form-control" id="no_telp" name="no_telp" value="<?php echo $row['no_telp']; ?>" required>
                </div>
                <div class="box mb-3">
                    <label for="jabatan" class="form-label">Jabatan</label>
                    <select class="form-control" id="id_jabatan" name="id_jabatan" required>
                        <?php
                        $jabatan_sql = "SELECT id_jabatan, nama_jabatan FROM jabatan ORDER BY nama_jabatan";
                        $jabatan_result = $conn->query($jabatan_sql);
                        if ($jabatan_result && $jabatan_result->num_rows > 0) {
                            while ($jab = $jabatan_result->fetch_assoc()) {
                                $sel = ($jab['id_jabatan'] == $row['jabatan_id']) ? 'selected' : '';
                                echo "<option value=\"" . $jab['id_jabatan'] . "\" $sel>" . htmlspecialchars($jab['nama_jabatan']) . "</option>";
                            }
                        } else {
                            echo "<option value=\"\">(Tidak ada jabatan)</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="box mb-3">
                    <label for="rekening" class="form-label">Rekening</label>
                    <input type="text" class="form-control" id="rekening" name="rekening" value="<?php echo $row['rekening']; ?>" required>
                </div>
                <div class="box mb-3">
                    <label for="bank" class="form-label">Bank</label>
                    <input type="text" class="form-control" id="bank" name="bank" value="<?php echo $row['bank']; ?>" required disabled>
                </div>
                <div class="box mb-3">
                    <label for="kata_sandi" class="form-label">Kata Sandi</label>
                    <input type="password" class="form-control" id="kata_sandi" name="kata_sandi" value="" placeholder="Kosongkan jika tidak ingin mengubah kata sandi">
                </div>
                <div class="box mb-3">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="../../user.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>