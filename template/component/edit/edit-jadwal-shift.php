<?php
require_once "../auth-check.php";
require_once __DIR__ . "/../../../clockin-api/config/connect.php";

if (isset($_GET['id_jadwal'])) {
    $id_jadwal = $_GET['id_jadwal'];

    $sql = "SELECT * FROM jadwal_shift_bulanan WHERE id_jadwal_shift_bulanan = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_jadwal);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "<script>alert('Data tidak ditemukan!'); window.location='../../../template/shift.php';</script>";
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bulan = $_POST['bulan'];
    $tahun = $_POST['tahun'];
    $jadwal_bulanan = $_POST['jadwal_bulanan'];

    $sql_update = "UPDATE jadwal_shift_bulanan SET bulan = ?, tahun = ?, jadwal_bulanan = ? WHERE id_jadwal_shift_bulanan = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("sisi", $bulan, $tahun, $jadwal_bulanan, $id_jadwal);

    if ($stmt_update->execute()) {
        echo "<script>alert('Jadwal shift bulanan berhasil diperbarui!'); window.location='../../shift.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui jadwal shift bulanan.'); window.location='../../shift.php';</script>";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Jadwal Shift Bulanan</title>
</head>

<body>
    <form method="POST">
        <label>Bulan</label><br>
        <input type="text" name="bulan" value="<?php echo $row['bulan']; ?>" required><br>
        <label>Tahun</label><br>
        <input type="number" name="tahun" value="<?php echo $row['tahun']; ?>" required><br>
        <label>Jadwal</label><br>
        <input type="radio" name="jadwal_bulanan" value="Pagi" <?php echo $row['jadwal_bulanan'] === 'Pagi' ? 'checked' : ''; ?>> Pagi<br>
        <button type="submit">Simpan</button>
        <a href="../../../template/shift.php" class="btn btn-secondary">Batal</a>
    </form>
</body>

</html>