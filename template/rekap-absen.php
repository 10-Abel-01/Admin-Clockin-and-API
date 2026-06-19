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
  <link rel="stylesheet" href="style/rekap-absen-style.css">
</head>

<body>
  <?php
  include "navbar.php";
  require_once __DIR__ . "/../clockin-api/config/connect.php";
  ?>
  <div class="ck-content">
    <div class="container mt-5">
      <div class="card shadow">
        <div class="card-header bg-primary text-white">
          <h1 class="h4 mb-0 text-center"><strong>Rekap Absensi Tahunan</strong></h1>
        </div>
        <div class="card-body">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Tahun</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="yearTable">
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="rekapModal" data-bs-backdrop="true" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="rekapModalLabel">Detail Absensi Tahun <span id="modalYear"></span></h5>
          <button id="exportRekapBtn" type="button" class="btn btn-success btn-sm ms-2">Ekspor Excel</button>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div id="searchContainer" class="mb-3"></div>
          <div class="table-responsive">
            <table class="table table-sm table-bordered">
              <thead class="table-light">
                <tr>
                  <th>ID</th>
                  <th>Nama</th>
                  <th>Jabatan</th>
                  <th>Tanggal</th>
                  <th>Masuk</th>
                  <th>Keluar</th>
                  <th>Tipe Absensi</th>
                  <th>Foto</th>
                </tr>
              </thead>
              <tbody id="modalData"></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>
  <script src="core/form-rekap.js"></script>
</body>

</html>