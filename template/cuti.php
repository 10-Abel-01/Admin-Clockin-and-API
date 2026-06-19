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
  <link rel="stylesheet" href="style/cuti-style.css">
</head>

<body>
  <!-- navbar -->
  <?php
  include "navbar.php";
  ?>
  <div class="ck-content mt-6">
    <div class="container">
      <h2><strong>Tambahkan Kuota Cuti Karyawan</strong></h2>
      <form action="component/insert/insert-cuti.php" method="POST" class="mb-4">
        <div class="mb-3">
          <label for="karyawan_id" class="form-label">Pilih Karyawan</label>
          <select class="form-select" id="karyawan_id" name="karyawan_id" required>
            <option value="" disabled selected>-- Pilih Karyawan --</option>
            <option value="all">Semua Karyawan</option>
            <?php
            include "utils/rss-karyawan.php";
            ?>
          </select>
        </div>
        <div class="mb-3">
          <label for="total_kuota" class="form-label">Total Kuota Cuti Tahunan (hari)</label>
          <input type="number" class="form-control" id="total_kuota" name="total_kuota" min="0" required>
        </div>
        <div class="mb-3">
          <label for="tahun" class="form-label">Tahun</label>
          <input type="number" class="form-control" id="tahun" name="tahun" min="2000" max="2100" required>
        </div>
        <button type="submit" class="btn btn-success">Tambahkan Kuota Cuti</button>
      </form>
      <h2>Data Kuota Cuti Karyawan</h2>
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>ID Karyawan</th>
            <th>Nama Karyawan</th>
            <th>Terpakai</th>
            <th>Sisa Kuota</th>
            <th>Kuota Cuti Tahunan (hari)</th>
            <th>Tahun</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          include "utils/rss-cuti.php";
          ?>
        </tbody>
      </table>
    </div>

</body>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>

</html>