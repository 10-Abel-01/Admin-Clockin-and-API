<?php
require_once "auth-check.php";
require_once __DIR__ . "/../../clockin-api/config/connect.php";

$nama_karyawan = $_POST['nama_karyawan'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$jabatan_nama  = trim($_POST['jabatan_id']);
$jenis_kelamin = $_POST['jenis_kelamin'];
$email         = $_POST['email'];
$no_telp       = $_POST['no_telp'];
$rekening      = $_POST['rekening'];
$bank          = $_POST['bank'];
$kata_sandi    = password_hash($_POST['kata_sandi'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("SELECT id_jabatan FROM jabatan WHERE nama_jabatan = ?");
$stmt->bind_param("s", $jabatan_nama);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $jabatan_id = $row['id_jabatan'];
} else {
    die("Error: Jabatan '$jabatan_nama' tidak ditemukan di database.");
}

$foto_profil = $_FILES['foto_profil']['name'];
$new_file_name = time() . '_' . basename($foto_profil);
$target_dir = "../../clockin-api/storage/profil/";
$target_file = $target_dir . $new_file_name;

if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $target_file)) {

    $sql = "INSERT INTO `karyawan` (`nama_karyawan`, `jenis_kelamin`, `tanggal_lahir`, `email`, `no_telp`, `jabatan_id`, `foto_profil`, `rekening`, `bank`, `kata_sandi`) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmtIns = $conn->prepare($sql);

    $stmtIns->bind_param(
        "sssssissss",
        $nama_karyawan,
        $jenis_kelamin,
        $tanggal_lahir,
        $email,
        $no_telp,
        $jabatan_id,
        $new_file_name,
        $rekening,
        $bank,
        $kata_sandi
    );

    if ($stmtIns->execute()) {
        header("Location: ../dashboard.php?status=success");
        exit;
    } else {
        echo "Error Database: " . $stmtIns->error;
    }
    $stmtIns->close();
} else {
    echo "Gagal mengunggah foto profil.";
}

$conn->close();
