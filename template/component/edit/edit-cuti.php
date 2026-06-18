<?php
require_once "../auth-check.php";
require_once __DIR__ . "/../../../clockin-api/config/connect.php";
if (!isset($_GET['id_karyawan'])) {
    die("ID Karyawan tidak ditemukan.");
}

$id_karyawan = (int)$_GET['id_karyawan'];
$tahun_aktif = date('Y');

$query = "SELECT * FROM kuota_cuti WHERE karyawan_id = ? AND tahun = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $id_karyawan, $tahun_aktif);
$stmt->execute();
$result = $stmt->get_result();
$cutiData = $result->fetch_assoc();

if (!$cutiData) {
    $cutiData = ['total_kuota' => 0, 'sisa_kuota' => 0, 'terpakai' => 0, 'tahun' => $tahun_aktif];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $total_kuota = (int)$_POST['total_kuota'];
    $tahun = (int)$_POST['tahun'];
    $sisa_kuota = (int)$_POST['sisa_kuota'];
    $terpakai = (int)$_POST['terpakai'];
    $sisa_kuota = $total_kuota - $terpakai;
    $updateQuery = "UPDATE kuota_cuti SET total_kuota = ?, tahun = ?, sisa_kuota = ?, terpakai = ? WHERE karyawan_id = ?";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bind_param("iiiii", $total_kuota, $tahun, $sisa_kuota, $terpakai, $id_karyawan);
    if ($updateStmt->execute()) {
        header("Location: /clockin/template/cuti.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Kuota Cuti</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="style/cuti.css">
</head>

<body>
    <div class="main-edit-cuti">
        <div class="container mt-4 justify-content-center">
            <h2>Edit Kuota Cuti Karyawan</h2>
            <form method="post">
                <input type="hidden" name="id_karyawan" value="<?php echo htmlspecialchars($id_karyawan); ?>">
                <div class="box mb-3">
                    <label for="total_kuota" class="form-label">Kuota Cuti Tahunan (hari)</label>
                    <input type="number" class="form-control" id="total_kuota" name="total_kuota" value="<?php echo htmlspecialchars($cutiData['total_kuota'] ?? ''); ?>" required>
                </div>
                <div class="box mb-3">
                    <label for="tahun" class="form-label">Tahun</label>
                    <input type="number" class="form-control" id="tahun" name="tahun" value="<?php echo htmlspecialchars($cutiData['tahun'] ?? ''); ?>" required>
                </div>
                <div class="box mb-3">
                    <label for="sisa_kuota">Sisa Kuota</label>
                    <input type="number" class="form-control" id="sisa_kuota" name="sisa_kuota" value="<?php echo htmlspecialchars($cutiData['sisa_kuota'] ?? ''); ?>" required>
                </div>
                <div class="box mb-3">
                    <label for="terpakai">Terpakai</label>
                    <input type="number" class="form-control" id="terpakai" name="terpakai" value="<?php echo htmlspecialchars($cutiData['terpakai'] ?? ''); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>