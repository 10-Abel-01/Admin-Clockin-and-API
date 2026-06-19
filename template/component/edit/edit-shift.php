<?php
require_once "../auth-check.php";
require_once __DIR__ . "/../../../clockin-api/config/connect.php";

$id_shift = $_GET['id_shift'] ?? null;

if ($id_shift) {
    $sql = "SELECT * FROM shift WHERE id_shift = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_shift);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        header("Location: ../../shift.php?status=notfound");
        exit;
    }
}

// Proses Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jadwal_shift = $_POST['jadwal_shift'];
    $jam_masuk_shift = $_POST['jam_masuk_shift'];
    $jam_pulang_shift = $_POST['jam_pulang_shift'];

    $sql_update = "UPDATE shift SET jadwal_shift = ?, jam_masuk_shift = ?, jam_pulang_shift = ? WHERE id_shift = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("sssi", $jadwal_shift, $jam_masuk_shift, $jam_pulang_shift, $id_shift);

    if ($stmt_update->execute()) {
        header("Location: ../../shift.php?status=updated");
        exit;
    } else {
        $error_msg = "Gagal memperbarui data.";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Shift</title>
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow border-0">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">Edit Master Shift</h5>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error_msg)): ?>
                            <div class="alert alert-danger"><?= $error_msg ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Nama Jadwal</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jadwal_shift" value="Pagi" <?= $row['jadwal_shift'] === 'Pagi' ? 'checked' : ''; ?> required>
                                    <label class="form-check-label">Pagi</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jam Masuk</label>
                                <input type="time" name="jam_masuk_shift" class="form-control" value="<?= $row['jam_masuk_shift']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jam Pulang</label>
                                <input type="time" name="jam_pulang_shift" class="form-control" value="<?= $row['jam_pulang_shift']; ?>" required>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <a href="../../shift.php" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>