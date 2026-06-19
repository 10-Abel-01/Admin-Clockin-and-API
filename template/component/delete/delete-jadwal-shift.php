<?php
require_once __DIR__ . "/../auth-check.php";
require_once __DIR__ . "/../../../clockin-api/config/connect.php";

if (isset($_GET['id_jadwal'])) {
    $id_jadwal = $_GET['id_jadwal'];

    $sql = "DELETE FROM jadwal_shift_bulanan WHERE id_jadwal_shift_bulanan = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_jadwal);

    if ($stmt->execute()) {
        echo "<script>alert('Jadwal shift bulanan berhasil dihapus!'); window.location='../../../template/shift.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus jadwal shift bulanan.'); window.location='../../../template/shift.php';</script>";
    }
    $stmt->close();
}
$conn->close();
?>