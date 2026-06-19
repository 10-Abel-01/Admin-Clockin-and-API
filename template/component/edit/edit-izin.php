<?php
require_once "../auth-check.php";
require_once __DIR__ . "/../../../clockin-api/config/connect.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$izin = null;
$error = '';
$success = '';

if ($id > 0) {
    $result = $conn->query("SELECT * FROM izin WHERE id_izin = $id");
    if ($result && $result->num_rows > 0) {
        $izin = $result->fetch_assoc();
    } else {
        $error = "Data izin tidak ditemukan.";
    }
} else {
    $error = "ID izin tidak valid.";
}

// update sumbit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenis_izin = $conn->real_escape_string($_POST['jenis_izin']);
    $lama_izin = $conn->real_escape_string($_POST['lama_izin']);
    $tanggal_izin = $conn->real_escape_string($_POST['tanggal_izin']);
    $deskripsi_izin = $conn->real_escape_string($_POST['deskripsi_izin']);
    $karyawan_id = intval($_POST['karyawan_id']);

    $sql = "UPDATE izin SET jenis_izin='$jenis_izin', lama_izin='$lama_izin', tanggal_izin='$tanggal_izin', deskripsi_izin='$deskripsi_izin', karyawan_id=$karyawan_id WHERE id_izin=$id";
    if ($conn->query($sql)) {
        $success = "Data izin berhasil diupdate.";
        // Refresh data
        $result = $conn->query("SELECT * FROM izin WHERE id_izin = $id");
        $izin = $result->fetch_assoc();
    } else {
        $error = "Gagal mengupdate data: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Izin</title>
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">
        <h2>Edit Izin</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($izin): ?>
            <form method="post">
                <div class="mb-3">
                    <label>Jenis Izin</label>
                    <select name="jenis_izin" class="form-control" required>
                        <option value="Cuti Tahunan" <?= $izin['jenis_izin'] == 'Cuti Tahunan' ? 'selected' : '' ?>>Cuti Tahunan</option>
                        <option value="Sakit" <?= $izin['jenis_izin'] == 'Sakit' ? 'selected' : '' ?>>Sakit</option>
                        <option value="Cuti Tak Dibayar" <?= $izin['jenis_izin'] == 'Cuti Tak Dibayar' ? 'selected' : '' ?>>Cuti Tak Dibayar</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Lama Izin</label>
                    <select name="lama_izin" class="form-control" required>
                        <option value="Sehari Penuh" <?= $izin['lama_izin'] == 'Sehari Penuh' ? 'selected' : '' ?>>Sehari Penuh</option>
                        <option value="Setengah Hari" <?= $izin['lama_izin'] == 'Setengah Hari' ? 'selected' : '' ?>>Setengah Hari</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Tanggal Izin</label>
                    <input type="date" name="tanggal_izin" class="form-control" value="<?= htmlspecialchars($izin['tanggal_izin']) ?>" required>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <input type="text" name="deskripsi_izin" class="form-control" value="<?= htmlspecialchars($izin['deskripsi_izin']) ?>">
                </div>
                <div class="mb-3">
                    <label>ID Karyawan</label>
                    <input type="number" name="karyawan_id" class="form-control" value="<?= htmlspecialchars($izin['karyawan_id']) ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="../../izin.php" class="btn btn-secondary">Kembali</a>
            </form>
        <?php endif; ?>
    </div>
</body>

</html>