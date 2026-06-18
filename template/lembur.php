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
    <link rel="stylesheet" href="style/lembur-style.css">
</head>

<body>
    <?php
    include "navbar.php";
    ?>
    <div class="ck-content">
        <div class="container mt-4">
            <h1 class="text-center"><strong>Data Lembur</strong></h1>
            <form method="GET" class="p-3 mb-3 row">
                <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama karyawan atau atasan" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit" class="btn btn-primary mt-2">Cari</button>
            </form>
            <?php
            include "utils/rss-lembur.php";
            ?>
        </div>
    </div>
</body>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>

</html>