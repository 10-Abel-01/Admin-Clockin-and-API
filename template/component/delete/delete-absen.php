<?php
require_once __DIR__ . "/../auth-check.php";
require_once __DIR__ . "/../../../clockin-api/config/connect.php";

if (isset($_GET['id']) && isset($_GET['type'])) {
    $id = $_GET['id'];
    $type = $_GET['type'];

    if ($type === 'visit') {
        $sql = "DELETE FROM visit WHERE id_visit = ?";
    } else {
        $sql = "DELETE FROM absensi WHERE id_absensi = ?";
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Data " . ucfirst($type) . " berhasil dihapus!'); 
                window.location='../../absen.php'; 
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . $stmt->error . "'); 
                window.location='../../absen.php'; 
              </script>";
    }

    $stmt->close();
} else {
    echo "<script>
            alert('Parameter tidak lengkap!'); 
            window.location='../../absen.php'; 
          </script>";
}

$conn->close();
?>