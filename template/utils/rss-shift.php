<div class="form-bulanan col-md-5 mb-4" style="margin: 0 auto;">
    <div class="card shadow-sm h-100">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">Atur Shift Bulanan</h5>
        </div>
        <div class="card-body">
            <form action="component/conf-shift-bulanan.php" method="post">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Bulan</label>
                        <select name="bulan" class="form-select" required>
                            <?php
                            $bulan_list = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
                            $bulan_sekarang = date('n') - 1;
                            foreach ($bulan_list as $index => $b) {
                                $selected = ($index == $bulan_sekarang) ? "selected" : "";
                                echo "<option value='$b' $selected>$b</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tahun</label>
                        <input type="number" name="tahun" value="<?= date('Y'); ?>" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pilih Jadwal Shift</label>
                    <select name="jadwal" class="form-select" required>
                        <option value="" disabled selected>-- Pilih Jadwal --</option>
                        <?php
                        // Memastikan koneksi tersedia untuk mengambil opsi
                        require_once __DIR__ . "/../../clockin-api/config/connect.php";
                        $opt_shift = $conn->query("SELECT jadwal_shift FROM shift");
                        while ($s = $opt_shift->fetch_assoc()): ?>
                            <option value="<?= $s['jadwal_shift']; ?>"><?= $s['jadwal_shift']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-success w-100">Simpan Jadwal Bulanan</button>
            </form>
        </div>
    </div>
</div>

<div class="col-md-12" style="margin-top: 100px;">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Data Master Shift</h5>
        </div>
        <div class="card-body table-responsive">
            <?php
            $sql = "SELECT id_shift, jadwal_shift, jam_masuk_shift, jam_pulang_shift FROM shift";
            $result = $conn->query($sql);
            if ($result && $result->num_rows > 0) {
                echo "<table class='table table-hover table-bordered'>";
                echo "<thead class='table-light'><tr><th>Jadwal</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Aksi</th></tr></thead><tbody>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                      <td>{$row['jadwal_shift']}</td>
                      <td>{$row['jam_masuk_shift']}</td>
                      <td>{$row['jam_pulang_shift']}</td>
                      <td>
                        <a href='component/edit/edit-shift.php?id_shift={$row['id_shift']}' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='component/delete/delete-shift.php?id_shift={$row['id_shift']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin hapus data ini?')\">Hapus</a>
                      </td>
                      </tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "<p class='text-muted'>Belum ada data master shift.</p>";
            }
            ?>
        </div>
    </div>
</div>

<div class="col-md-12" style="margin-top: 20px;">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Data Jadwal Shift Bulanan Terdaftar</h5>
        </div>
        <div class="card-body table-responsive">
            <?php
            $sql_bulanan = "SELECT id_jadwal_shift_bulanan, bulan, tahun, jadwal_bulanan FROM jadwal_shift_bulanan ORDER BY tahun DESC, bulan DESC";
            $result_bulanan = $conn->query($sql_bulanan);
            if ($result_bulanan && $result_bulanan->num_rows > 0) {
                echo "<table class='table table-hover table-bordered'>";
                echo "<thead class='table-light'><tr><th>Bulan</th><th>Tahun</th><th>Jadwal</th><th>Aksi</th></tr></thead><tbody>";
                while ($row = $result_bulanan->fetch_assoc()) {
                    echo "<tr>
                      <td>{$row['bulan']}</td>
                      <td>{$row['tahun']}</td>
                      <td><span class='badge bg-primary'>{$row['jadwal_bulanan']}</span></td>
                      <td>
                        <a href='component/edit/edit-jadwal-shift.php?id_jadwal={$row['id_jadwal_shift_bulanan']}' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='component/delete/delete-jadwal-shift.php?id_jadwal={$row['id_jadwal_shift_bulanan']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin hapus data ini?')\">Hapus</a>
                      </td>
                    </tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "<p class='text-muted'>Belum ada jadwal bulanan yang diatur.</p>";
            }
            ?>
        </div>
    </div>
</div>