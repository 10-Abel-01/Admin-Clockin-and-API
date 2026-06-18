<?php
require "component/auth-check.php";
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Administrator</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <link rel="icon" type="image/png" sizes="16x16" href="../assets/img/anime.png">
  <link rel="stylesheet" href="style/dashboard-style.css">
</head>

<body>
  <?php
  include "navbar.php";
  ?>
  <div class="ck-content">
    <h1 class="text-center">Buat akun untuk karyawan</h1>
    <!-- form akun karyawan -->
    <div class="main-form">
      <form action="component/conf.php" method="post" enctype="multipart/form-data">
        <div class="line">
          <label>ID Karyawan</label><br>
          <input type="text" name="id_karyawan" placeholder="Masukkan ID Karyawan" required><br>
        </div>
        <div class="line">
          <label>Nama Karyawan</label><br>
          <input type="text" name="nama_karyawan" placeholder="Masukkan Nama Karyawan" required><br>
        </div>
        <div class="line">
          <label>Tanggal Lahir</label><br>
          <input type="date" name="tanggal_lahir" placeholder="Masukkan Tanggal Lahir" required><br>
        </div>
        <div class="line">
          <label>Jabatan Karyawan</label><br>
          <select name="jabatan_id" required>
            <option value="Magang">Magang</option>
            <option value="Karyawan Kontrak">Karyawan Kontrak</option>
            <option value="Technical">Technical</option>
            <option value="Warehouse">Warehouse</option>
            <option value="Office Boy">Office Boy</option>
            <option value="Sales">Sales</option>
            <option value="Manager">Manager</option>
            <option value="Finance">Finance</option>
            <option value="Purchasing">Purchasing</option>
          </select><br>
        </div>
        <div class="line">
          <label>Jenis Kelamin</label><br>
          <input type="radio" name="jenis_kelamin" value="L" required> Laki-laki
          <input type="radio" name="jenis_kelamin" value="P" required> Perempuan<br>
        </div>
        <div class="line">
          <label>Email</label><br>
          <input type="email" name="email" placeholder="Masukkan Email" required><br>
        </div>
        <div class="line">
          <label>No. Telepon</label><br>
          <input type="number" name="no_telp" placeholder="Masukkan No. Telepon" required><br>
        </div>
        <div class="line">
          <label>No. Rekening</label><br>
          <input type="number" name="rekening" placeholder="Masukkan No. Rekening" required><br>
        </div>
        <div class="line">
          <label>Bank</label><br>
          <input type="radio" name="bank" value="BCA" required> BCA <br>
        </div>
        <div class="line">
          <label>Kata Sandi Akun CLockin</label><br>
          <input type="password" id="password" name="kata_sandi" placeholder="Masukkan kata sandi" required><br>
          <input type="checkbox" id="show-password" onclick="togglePassword()"> Show Password
        </div>
        <div class="line">
          <label>Foto Profil</label><br>
          <input type="file" name="foto_profil" placeholder="Masukkan Foto" required><br>
        </div>
        <div class="line">
          <button type="submit">Submit</button>
        </div>
      </form>
    </div>
  </div>


</body>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="core/conf.js"></script>

</html>