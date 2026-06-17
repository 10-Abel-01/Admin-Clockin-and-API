# Clockin — Admin Panel (PHP Native)

Dashboard admin berbasis web untuk manajemen karyawan, absensi, izin, lembur, shift, dan rekap laporan.

---

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | PHP Native |
| Database | MySQL |
| Frontend | HTML, CSS (custom), JavaScript |
| Server | Apache / Laragon |
| Auth | Session PHP |

---

## Struktur Proyek admin

```
template/
├── component/
│   ├── delete/                 # Handler hapus data (absen, izin, shift, dll)
│   ├── edit/                   # Handler edit data + stylesheet komponen
│   └── insert/                 # Handler tambah data baru
│   ├── conf.php                # Konfigurasi koneksi utama
│   ├── auth-check.php          # Middleware cek session admin
│   ├── logout.php              # Handler logout
│   ├── conf-shift.php          # Konfigurasi shift
│   ├── conf-shift-bulanan.php  # Konfigurasi jadwal bulanan
│   └── rekap-tahunan.php       # Generate rekap tahunan
│
├── core/
│   ├── conf.js                 # Konfigurasi JS global
│   └── form-rekap.js           # Logic form rekap absensi
│
├── style/                      # CSS per halaman
├── utils/                      # RSS / data fetcher per modul
│
├── index.php                   # Halaman login admin
├── dashboard.php               # Dashboard utama
├── absen.php                   # Manajemen data absensi
├── cuti.php                    # Manajemen kuota cuti
├── izin.php                    # Manajemen pengajuan izin
├── jabatan.php                 # Manajemen jabatan
├── lembur.php                  # Manajemen lembur
├── rekap-absen.php             # Rekap & laporan absensi
├── shift.php                   # Manajemen shift
├── user.php                    # Manajemen data karyawan
└── navbar.php                  # Komponen navigasi
```

---

## Persyaratan

- PHP `>= 8.0`
- MySQL `>= 8.0`
- Apache dengan `mod_rewrite` aktif
- XAMPP / Laragon (lokal) atau cPanel (hosting)

---

## Instalasi

```bash
# 1. Clone / copy folder ke htdocs
cp -r clockin/ /xampp/htdocs/
cp -r clockin/ /laragon/www/

# 2. Import database
# Buka phpMyAdmin → Create database 'clockin' → Import clockin_rev.sql

# 3. Konfigurasi koneksi database
# Edit: template/component/conf.php
```

```php
// template/component/conf.php
$host     = "localhost";
$user     = "root";
$password = "";
$database = "clockin";
```

```bash
# 4. Konfigurasi API (untuk koneksi ke mobile)
# Edit: clockin-api/config/connect.php

# 5. Buka di browser
# http://localhost/clockin/
```

---

## Akun Default Admin

| Username | Password |
|---|---|
| `admin` | `admin123` *(ganti setelah login pertama)* |

> Password di database tersimpan dalam format bcrypt (`$2y$10$...`). Gunakan `password_hash()` PHP untuk generate password baru.

---

## Fitur Admin

| Halaman | Fungsi |
|---|---|
| Dashboard | Statistik ringkasan: total karyawan, absensi hari ini, izin pending |
| Data Karyawan | CRUD karyawan, atur jabatan, reset password |
| Absensi | Lihat semua data absensi, filter per tanggal/karyawan, hapus |
| Izin | Review pengajuan izin, setujui / tolak, update status |
| Lembur | Lihat pengajuan lembur per karyawan |
| Cuti | Kelola kuota cuti tahunan per karyawan |
| Shift | Atur jam masuk/pulang per shift |
| Jadwal Bulanan | Assign shift ke bulan tertentu |
| Jabatan | CRUD jabatan karyawan |
| Rekap Absensi | Laporan absensi bulanan / tahunan, export data |

---

## Struktur API (untuk Mobile)

```
clockin-api/
├── config/connect.php      # Koneksi database
├── core/auth.php           # Middleware token autentikasi
├── logs/                   # Error log (tidak boleh diakses publik)
├── storage/                # Upload file (foto absensi, dokumen izin, dll)
│   ├── absensi/
│   ├── visit/
│   ├── lembur/
│   ├── izin/
│   └── profil/
└── public/                 # Endpoint API yang bisa diakses
```

| Endpoint | Method | Fungsi |
|---|---|---|
| `api-login.php` | POST | Autentikasi karyawan |
| `api-absensi.php` | POST | Clock in + upload foto |
| `api-absensi-keluar.php` | POST | Clock out |
| `api-visit.php` | POST | Absensi visit + koordinat |
| `api-izin.php` | POST | Pengajuan izin + dokumen |
| `api-lembur.php` | POST | Pengajuan lembur + lampiran |
| `api-profile.php` | GET/POST | Data profil karyawan |
| `api-kuota-cuti.php` | GET | Sisa kuota cuti |
| `api-history-absen.php` | GET | Riwayat absensi |
| `api-shift.php` | GET | Data shift aktif |
| `api-jadwal-bulanan.php` | GET | Jadwal shift bulan ini |
| `api-jabatan.php` | GET | Daftar jabatan |
| `api-logout.php` | POST | Logout & invalidate token |

---

## Black Box Testing

### Cara Kerja
Black box testing menguji fungsionalitas dari sisi pengguna (admin) tanpa melihat kode. Fokus pada **input → proses → output** di setiap fitur.

### Format Tabel Test Case

| ID | Modul | Skenario | Input | Expected Output | Actual Output | Status |
|---|---|---|---|---|---|---|
| TC-A01 | Login Admin | Login valid | Username & password benar | Masuk ke dashboard | - | - |
| TC-A02 | Login Admin | Login invalid | Password salah | Pesan error, tetap di login | - | - |
| TC-A03 | Login Admin | Field kosong | Username kosong | Validasi field | - | - |
| TC-A04 | Data Karyawan | Tambah karyawan | Semua field valid | Karyawan tersimpan | - | - |
| TC-A05 | Data Karyawan | Tambah duplikat | ID karyawan sama | Pesan error duplikat | - | - |
| TC-A06 | Data Karyawan | Edit karyawan | Ubah nama/jabatan | Data terupdate | - | - |
| TC-A07 | Data Karyawan | Hapus karyawan | Konfirmasi hapus | Data terhapus | - | - |
| TC-A08 | Izin | Setujui izin | Klik "Disetujui" | Status berubah, kuota berkurang | - | - |
| TC-A09 | Izin | Tolak izin | Klik "Ditolak" | Status berubah, kuota tidak berubah | - | - |
| TC-A10 | Shift | Tambah shift | Jam masuk & pulang valid | Shift tersimpan | - | - |
| TC-A11 | Shift | Input jam invalid | Format jam salah | Validasi format | - | - |
| TC-A12 | Jadwal Bulanan | Assign shift | Pilih bulan + shift | Jadwal tersimpan | - | - |
| TC-A13 | Absensi | Filter per tanggal | Pilih range tanggal | Data terfilter | - | - |
| TC-A14 | Absensi | Hapus absensi | Konfirmasi hapus | Data terhapus | - | - |
| TC-A15 | Kuota Cuti | Edit kuota | Ubah total kuota | Kuota terupdate | - | - |
| TC-A16 | Rekap | Export rekap | Pilih bulan/tahun | File rekap terdownload | - | - |
| TC-A17 | Auth | Akses tanpa login | Langsung buka URL | Redirect ke login | - | - |
| TC-A18 | Logout | Logout normal | Klik logout | Session dihapus, ke halaman login | - | - |

---

## Keamanan

- Semua halaman dilindungi `auth-check.php` — redirect ke login jika tidak ada session
- Password tersimpan dalam format **bcrypt** (`password_hash` PHP)
- Folder `logs/` dan `storage/` dilindungi `.htaccess` — tidak bisa diakses langsung via browser
- Token API divalidasi di setiap request melalui `core/auth.php`

---

## Catatan

- Pastikan `mod_rewrite` aktif di Apache untuk `.htaccess` berfungsi
- Folder `storage/` harus memiliki permission **write** (`chmod 755` atau `775`)
- Untuk production, ganti kredensial database default dan nonaktifkan error display PHP

---

## Kontributor

| Nama | Role |
|---|---|       
| Abel Saferyan | Kuli pemrograman (Mobile + Admin + API) |
| Hamad Syahid | Technical Writer |
| Hidayat Chandra | Software Tester / QA |
| Muhammad Riski Kurniawan | UI/UX Design |
| Raihan Lundy Arista| Database Administrator (Database Management + Database Visual Modeling) |