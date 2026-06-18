<?php
include "component/auth-check.php";
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Administrator</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="style/shift-style.css">
</head>

<body>
  <!-- navbar -->
  <?php
  include "navbar.php";
  ?>
  <div class="ck-content">
    <?php if (isset($_GET['status'])): ?>
        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'used_by_employee'): ?>
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Gagal Hapus!</strong> Seorang karyawan sedang menggunakan Shift ini pada data Absensinya. Data ini tidak boleh dihapus demi integritas laporan.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php elseif ($_GET['status'] == 'used_in_monthly'): ?>
              <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Gagal Hapus!</strong> Shift ini masih terdaftar di jadwal bulanan. Hapus jadwal bulanan terlebih dahulu.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php elseif ($_GET['status'] == 'deleted'): ?>
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                Data shift berhasil dihapus!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php endif; ?>
        <?php endif; ?>
    <?php endif; ?>
    <div class="container mt-4">
      <h1 style="text-align: center;">Buat shift karyawan</h1><br>
      <div class="row">
        <div class="shift-karyawan col-md-5 mb-4" style="margin: 0 auto;">
          <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
              <h1><strong>Buat Shift Karyawan</strong></h1>
            </div>
            <div class="card-body">
              <form action="component/conf-shift.php" method="post">
                <div class="mb-3">
                  <label class="form-label">Jadwal</label><br>
                  <div class="form-check form-check-inline">
                    <input type="radio" name="jadwal_shift" value="Pagi" class="form-check-input" required>
                    <label class="form-check-label">Pagi</label>
                  </div>
                  <div class="form-check form-check-inline">
                    <input type="radio" name="jadwal_shift" value="Malam" class="form-check-input" required>
                    <label class="form-check-label">Malam</label>
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label">Jam Masuk</label>
                  <input type="time" name="jam_masuk_shift" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Jam Pulang</label>
                  <input type="time" name="jam_pulang_shift" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success">Submit</button>
              </form>
            </div>
          </div>
        </div>
        <?php
        include "utils/rss-shift.php";
        ?>
      </div>
    </div>

</body>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>

</html>