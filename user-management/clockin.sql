-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 21 Bulan Mei 2026 pada 16.00
-- Versi server: 8.0.30
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `clockin`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensi`
--

CREATE TABLE `absensi` (
  `id_absensi` int NOT NULL,
  `tanggal_hadir` date DEFAULT NULL,
  `jam_absen_masuk` time DEFAULT NULL,
  `jam_absen_keluar` time DEFAULT NULL,
  `koordinat` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `foto_absensi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tipe_absensi` enum('Office','Visit') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `karyawan_id` int DEFAULT NULL,
  `shift_id` int DEFAULT NULL,
  `visit_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `email`, `nama_lengkap`) VALUES
(1, 'admin', '$2y$10$iqoTt3BHFhN/0mMwgFWSruV4r6c7ySwRK7FQvm2JjvbXym4HKSIYW', 'prayuda@official.com', 'Prayuda Bowono');

-- --------------------------------------------------------

--
-- Struktur dari tabel `izin`
--

CREATE TABLE `izin` (
  `id_izin` int NOT NULL,
  `jenis_izin` enum('Cuti Tahunan','Sakit') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lama_izin` enum('Sehari Penuh','Setengah Hari') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tanggal_izin` date DEFAULT NULL,
  `deskripsi_izin` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pelengkap_izin` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status_izin` enum('Pending','Disetujui','Ditolak') COLLATE utf8mb4_general_ci DEFAULT 'Pending',
  `karyawan_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jabatan`
--

CREATE TABLE `jabatan` (
  `id_jabatan` int NOT NULL,
  `nama_jabatan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jabatan`
--

INSERT INTO `jabatan` (`id_jabatan`, `nama_jabatan`) VALUES
(1, 'Magang'),
(2, 'Karyawan Kontrak'),
(3, 'Technical'),
(4, 'Warehouse'),
(5, 'Office Boy'),
(6, 'Sales'),
(7, 'Manager'),
(8, 'Finance'),
(9, 'Purchasing');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_shift_bulanan`
--

CREATE TABLE `jadwal_shift_bulanan` (
  `id_jadwal_shift_bulanan` int NOT NULL,
  `bulan` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `tahun` int NOT NULL,
  `jadwal_bulanan` varchar(20) COLLATE utf8mb4_general_ci DEFAULT 'Pagi'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `karyawan`
--

CREATE TABLE `karyawan` (
  `id_karyawan` int NOT NULL,
  `nama_karyawan` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `no_telp` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `foto_profil` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `rekening` char(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `bank` varchar(20) COLLATE utf8mb4_general_ci DEFAULT 'BCA',
  `kata_sandi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `jabatan_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kuota_cuti`
--

CREATE TABLE `kuota_cuti` (
  `id_kuota` int NOT NULL,
  `tahun` year NOT NULL,
  `total_kuota` int DEFAULT '12',
  `terpakai` float DEFAULT '0',
  `sisa_kuota` float DEFAULT '12',
  `karyawan_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `lembur`
--

CREATE TABLE `lembur` (
  `id_lembur` int NOT NULL,
  `tanggal_lembur` date DEFAULT NULL,
  `deskripsi_lembur` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `atasan` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lampiran` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `karyawan_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `reimburse`
--

CREATE TABLE `reimburse` (
  `id_reimburse` int NOT NULL,
  `tanggal_reimburse` date DEFAULT NULL,
  `deskripsi_reimburse` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nominal_reimburse` int DEFAULT NULL,
  `bukti_transaksi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `karyawan_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `shift`
--

CREATE TABLE `shift` (
  `id_shift` int NOT NULL,
  `jadwal_shift` varchar(20) COLLATE utf8mb4_general_ci DEFAULT 'Pagi',
  `jam_masuk_shift` time DEFAULT NULL,
  `jam_pulang_shift` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `shift`
--

INSERT INTO `shift` (`id_shift`, `jadwal_shift`, `jam_masuk_shift`, `jam_pulang_shift`) VALUES
(1, 'Pagi', '08:00:00', '17:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `visit`
--

CREATE TABLE `visit` (
  `id_visit` int NOT NULL,
  `tanggal_visit` date DEFAULT NULL,
  `jam_visit` time DEFAULT NULL,
  `koordinat_visit` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `deskripsi_visit` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `foto_visit` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `karyawan_id` int DEFAULT NULL,
  `shift_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id_absensi`),
  ADD KEY `karyawan_id` (`karyawan_id`),
  ADD KEY `shift_id` (`shift_id`),
  ADD KEY `absensi_ibfk_3` (`visit_id`);

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `izin`
--
ALTER TABLE `izin`
  ADD PRIMARY KEY (`id_izin`),
  ADD KEY `karyawan_id` (`karyawan_id`);

--
-- Indeks untuk tabel `jabatan`
--
ALTER TABLE `jabatan`
  ADD PRIMARY KEY (`id_jabatan`);

--
-- Indeks untuk tabel `jadwal_shift_bulanan`
--
ALTER TABLE `jadwal_shift_bulanan`
  ADD PRIMARY KEY (`id_jadwal_shift_bulanan`);

--
-- Indeks untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id_karyawan`),
  ADD KEY `karyawan_ibfk_jabatan` (`jabatan_id`);

--
-- Indeks untuk tabel `kuota_cuti`
--
ALTER TABLE `kuota_cuti`
  ADD PRIMARY KEY (`id_kuota`),
  ADD KEY `karyawan_id` (`karyawan_id`);

--
-- Indeks untuk tabel `lembur`
--
ALTER TABLE `lembur`
  ADD PRIMARY KEY (`id_lembur`),
  ADD KEY `karyawan_id` (`karyawan_id`);

--
-- Indeks untuk tabel `reimburse`
--
ALTER TABLE `reimburse`
  ADD PRIMARY KEY (`id_reimburse`),
  ADD KEY `karyawan_id` (`karyawan_id`);

--
-- Indeks untuk tabel `shift`
--
ALTER TABLE `shift`
  ADD PRIMARY KEY (`id_shift`);

--
-- Indeks untuk tabel `visit`
--
ALTER TABLE `visit`
  ADD PRIMARY KEY (`id_visit`),
  ADD KEY `karyawan_id` (`karyawan_id`),
  ADD KEY `shift_id` (`shift_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id_absensi` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `izin`
--
ALTER TABLE `izin`
  MODIFY `id_izin` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jabatan`
--
ALTER TABLE `jabatan`
  MODIFY `id_jabatan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `jadwal_shift_bulanan`
--
ALTER TABLE `jadwal_shift_bulanan`
  MODIFY `id_jadwal_shift_bulanan` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id_karyawan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17230001;

--
-- AUTO_INCREMENT untuk tabel `kuota_cuti`
--
ALTER TABLE `kuota_cuti`
  MODIFY `id_kuota` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `lembur`
--
ALTER TABLE `lembur`
  MODIFY `id_lembur` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `reimburse`
--
ALTER TABLE `reimburse`
  MODIFY `id_reimburse` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `shift`
--
ALTER TABLE `shift`
  MODIFY `id_shift` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `visit`
--
ALTER TABLE `visit`
  MODIFY `id_visit` int NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `absensi_ibfk_1` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id_karyawan`),
  ADD CONSTRAINT `absensi_ibfk_2` FOREIGN KEY (`shift_id`) REFERENCES `shift` (`id_shift`),
  ADD CONSTRAINT `absensi_ibfk_3` FOREIGN KEY (`visit_id`) REFERENCES `visit` (`id_visit`);

--
-- Ketidakleluasaan untuk tabel `izin`
--
ALTER TABLE `izin`
  ADD CONSTRAINT `izin_ibfk_1` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id_karyawan`);

--
-- Ketidakleluasaan untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `karyawan_ibfk_jabatan` FOREIGN KEY (`jabatan_id`) REFERENCES `jabatan` (`id_jabatan`);

--
-- Ketidakleluasaan untuk tabel `kuota_cuti`
--
ALTER TABLE `kuota_cuti`
  ADD CONSTRAINT `kuota_cuti_ibfk_1` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id_karyawan`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ketidakleluasaan untuk tabel `lembur`
--
ALTER TABLE `lembur`
  ADD CONSTRAINT `lembur_ibfk_1` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id_karyawan`);

--
-- Ketidakleluasaan untuk tabel `reimburse`
--
ALTER TABLE `reimburse`
  ADD CONSTRAINT `reimburse_ibfk_1` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id_karyawan`);

--
-- Ketidakleluasaan untuk tabel `visit`
--
ALTER TABLE `visit`
  ADD CONSTRAINT `visit_ibfk_1` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id_karyawan`),
  ADD CONSTRAINT `visit_ibfk_2` FOREIGN KEY (`shift_id`) REFERENCES `shift` (`id_shift`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
