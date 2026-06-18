<?php
include "component/auth-check.php";
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Administrator - Data Karyawan</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300..700&family=Open+Sans&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="style/user-style.css">
</head>

<body>
  <?php 
  include "navbar.php";
  ?>

  <div class="ck-content">
    <div class="detail-user">
      <h1>Data Karyawan</h1>
      <form method="GET" class="mb-3 p-3 row">
        <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama atau email" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        <button type="submit" class="btn btn-primary mt-2">Cari</button>
      </form>
      <?php
      include "utils/rss-user.php";
      ?>
    </div>
  </div>

</body>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
  function exportToExcel(tableID, filename) {
    var table = document.getElementById(tableID);
    if (!table) {
      alert("Tabel tidak ditemukan: " + tableID);
      return;
    }
    var tableClone = table.cloneNode(true);
    var rows = tableClone.rows;
    for (var i = 0; i < rows.length; i++) {
      rows[i].deleteCell(-1);
    }
    var wb = XLSX.utils.table_to_book(tableClone, {
      sheet: "Data Karyawan"
    });
    XLSX.writeFile(wb, "Karyawan_" + filename.replace(/ /g, "_") + ".xlsx");
  }
</script>

</html>