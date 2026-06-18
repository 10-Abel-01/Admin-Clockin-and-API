<?php
include "component/auth-check.php";
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrator - Data Absen</title>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300..700&family=Open+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="style/absen-style.css">
</head>

<body>
    <?php
    include "navbar.php";
    ?>
    <div class="ck-content">
        <div class="detail-absen">
            <h1><strong>Data Absensi Karyawan</strong></h1>
            <?php
            require_once __DIR__ . "/../clockin-api/config/connect.php";

            $kary_stmt = $conn->prepare("SELECT id_karyawan, nama_karyawan FROM karyawan ORDER BY nama_karyawan");
            $kary_stmt->execute();
            $kary_res = $kary_stmt->get_result();
            $kary_list = [];
            while ($r = $kary_res->fetch_assoc()) {
                $kary_list[] = $r;
            }
            $kary_stmt->close();

            $jab_stmt = $conn->prepare("SELECT id_jabatan, nama_jabatan FROM jabatan ORDER BY nama_jabatan");
            $jab_stmt->execute();
            $jab_res = $jab_stmt->get_result();
            $jab_list = [];
            while ($r = $jab_res->fetch_assoc()) {
                $jab_list[] = $r;
            }
            $jab_stmt->close();
            ?>

            <form method="GET" class="mb-3 p-3">
                <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama atau tanggal" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">

                <div class="row mt-2">
                    <div class="col-12">
                        <label class="form-label">Filter berdasarkan (Karyawan | Tipe)</label>
                        <select name="filter" class="form-select">
                            <option value="" <?php echo (isset($_GET['filter']) && $_GET['filter'] === '') || !isset($_GET['filter']) ? 'selected' : ''; ?>>Semua</option>
                            <optgroup label="Tipe Absen">
                                <?php $t_off = 't_office';
                                $t_vi = 't_visit'; ?>
                                <option value="<?php echo $t_off; ?>" <?php echo (isset($_GET['filter']) && $_GET['filter'] === $t_off) ? 'selected' : ''; ?>>Office</option>
                                <option value="<?php echo $t_vi; ?>" <?php echo (isset($_GET['filter']) && $_GET['filter'] === $t_vi) ? 'selected' : ''; ?>>Visit</option>
                            </optgroup>
                            <optgroup label="Karyawan">
                                <?php foreach ($kary_list as $k) {
                                    $val = 'k_' . $k['id_karyawan'];
                                    $sel = (isset($_GET['filter']) && $_GET['filter'] === $val) ? 'selected' : '';
                                    echo "<option value='" . $val . "' $sel>" . htmlspecialchars($k['nama_karyawan']) . "</option>";
                                } ?>
                            </optgroup>
                        </select>
                    </div>
                </div>

                <button type="submit" class="cari btn btn-primary mt-3">Cari</button>
            </form>
            <?php
            include "utils/rss-absen.php";
            ?>
        </div>
    </div>
</body>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>

<script>
    function exportToExcel(tableID, filename) {
        var table = document.getElementById(tableID);
        if (!table) return;

        var tableClone = table.cloneNode(true);
        var rows = tableClone.rows;

        for (var i = 0; i < rows.length; i++) {
            rows[i].deleteCell(-1);
        }

        var wb = XLSX.utils.table_to_book(tableClone, {
            sheet: "Absensi"
        });
        try {
            var ws = wb.Sheets[wb.SheetNames[0]];
            ws['!cols'] = [{
                    wch: 6
                },
                {
                    wch: 30
                },
                {
                    wch: 20
                },
                {
                    wch: 14
                },
                {
                    wch: 12
                },
                {
                    wch: 12
                },
                {
                    wch: 10
                },
                {
                    wch: 40
                },
                {
                    wch: 12
                }
            ];
        } catch (e) {
            console.warn('Could not set column widths', e);
        }

        XLSX.writeFile(wb, "Rekap_" + filename.replace(/ /g, "_") + ".xlsx");
    }
</script>

</html>