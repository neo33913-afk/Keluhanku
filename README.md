<div align="center">

# 📣 KELUHANKU

**Sistem Pengaduan Layanan Sekolah**

Sampaikan keluhan, pantau penanganannya, dan bantu sekolah jadi lebih baik.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-ready-FB7A24?logo=xampp&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)

</div>

---

## 📑 Daftar Isi

- [Tentang Proyek](#-tentang-proyek)
- [Coba Cepat (Akun Demo)](#-coba-cepat-akun-demo)
- [Tampilan](#-tampilan)
- [Fitur](#-fitur)
- [Alur Status](#-alur-status)
- [Keamanan](#-keamanan)
- [Teknologi](#-teknologi)
- [Instalasi](#️-instalasi-windows--xampp)
- [Struktur Folder](#-struktur-folder)
- [Struktur Database](#️-struktur-database)
- [Rencana Pengembangan](#️-rencana-pengembangan)
- [Kontribusi](#-kontribusi)
- [Lisensi](#-lisensi)

---

## ✨ Tentang Proyek

**KELUHANKU** adalah aplikasi web untuk menyampaikan dan menangani pengaduan di lingkungan sekolah, seperti fasilitas rusak, kebersihan, atau layanan administrasi. Dibuat dengan **PHP Native (prosedural)**, **MySQL**, **Bootstrap 5**, dan **JavaScript murni**, tanpa framework, sehingga alur kodenya mudah dipelajari.

Semua aset Bootstrap dan ikon disimpan **lokal**, jadi aplikasi tetap tampil utuh **tanpa koneksi internet**.

## 🎮 Coba Cepat (Akun Demo)

Setelah instalasi selesai, buka **http://localhost/keluhanku/** dan login dengan salah satu akun di bawah:

| Role | Username | Password | Yang bisa dicoba |
|---|---|---|---|
| 🔑 Admin | `admin` | `admin123` | Dashboard statistik, kelola kategori dan pengguna, ubah role |
| 🛠️ Petugas | `petugas` | `petugas123` | Lihat semua pengaduan, ubah status, beri tanggapan |
| 👤 Pelapor | `budi` | `pelapor123` | Kirim pengaduan, lihat riwayat dan status |
| 👤 Pelapor | `siti` | `pelapor123` | Akun pelapor kedua (untuk uji pengaduan milik orang lain) |

Pendaftaran akun baru lewat halaman **Daftar** otomatis berperan **pelapor**. Admin bisa mengubahnya menjadi petugas lewat menu **Pengguna**.

**Skenario uji cepat (5 menit):**

1. Login sebagai **siti**, buat pengaduan baru dengan foto.
2. Logout, login sebagai **petugas**, buka pengaduan itu, ubah status ke *Diproses* dan beri tanggapan.
3. Ubah lagi ke *Selesai* (muncul modal konfirmasi, lalu pengaduan terkunci).
4. Login lagi sebagai **siti**, lihat status dan tanggapan di halaman detail.
5. Login sebagai **admin**, lihat statistik di dashboard, lalu ubah role sebuah akun dari pelapor ke petugas.

> ⚠️ Akun ini hanya untuk demo lokal. Ganti password atau hapus akun demo sebelum aplikasi dipakai sungguhan.

Untuk membuat hash password baru (misalnya mengganti password admin):

```powershell
C:\xampp\php\php.exe -r "echo password_hash('PasswordBaru', PASSWORD_DEFAULT);"
```

Salin hasilnya ke kolom `password` tabel `users` lewat phpMyAdmin.

## 📸 Tampilan

> GANTI: taruh screenshot di folder `docs/` lalu sesuaikan nama file di bawah.

| Login | Dashboard Pelapor |
|---|---|
| ![Login](docs/login.png) | ![Dashboard Pelapor](docs/dashboard-pelapor.png) |

| Penanganan Petugas | Dashboard Admin |
|---|---|
| ![Petugas](docs/petugas-detail.png) | ![Admin](docs/dashboard-admin.png) |

## 🚀 Fitur

### 👤 Pelapor
- Daftar akun mandiri (otomatis berperan pelapor)
- Kirim pengaduan dengan kategori, judul, deskripsi, dan **foto bukti** (opsional, ada pratinjau)
- Nomor pengaduan otomatis, contoh `KLH-20261208-0001`
- Pelacak status visual: **Baru → Diproses → Selesai**
- Lihat riwayat dan tanggapan petugas

### 🛠️ Petugas
- Lihat semua pengaduan dengan filter status
- Ubah status **satu langkah maju** dan tulis tanggapan
- Pengaduan **Selesai** otomatis terkunci (dengan modal konfirmasi)

### 🔑 Admin
- Dashboard statistik pengaduan, pengguna, dan kategori
- CRUD kategori dan pengguna
- Ubah role pelapor menjadi petugas (langsung berlaku tanpa login ulang)
- Memantau seluruh pengaduan

### 🎨 Antarmuka
- Responsif: sidebar berubah menjadi menu ☰ di layar HP
- Tema forest green, cream, sage, dan terracotta
- Notifikasi otomatis hilang, tombol lihat password, modal konfirmasi hapus
- Halaman error 403/404 bergaya aplikasi

## 🔄 Alur Status

```
Pelapor kirim → [Baru] → Petugas tangani → [Diproses] → Petugas tuntaskan → [Selesai]
```

Status hanya bisa maju satu langkah dan dicek di server, jadi mengakali dropdown lewat DevTools tidak akan berhasil.

## 🔐 Keamanan

| Ancaman | Perlindungan |
|---|---|
| SQL Injection | Prepared statement di semua query berinput |
| XSS | Semua output lewat `htmlspecialchars()` |
| CSRF | Token di setiap form POST, aksi hapus memakai POST |
| Password bocor | `password_hash()` (bcrypt) dan `password_verify()` |
| Akses tanpa hak | Role dicek di server tiap halaman dan dibaca ulang dari database |
| Pelapor intip data orang lain | Query memakai `WHERE id_user = ?` |
| Upload berbahaya | Validasi ukuran, ekstensi, MIME asli, `getimagesize()`, nama acak, akses langsung diblokir |
| Session | `session_regenerate_id()`, cookie `httponly`, logout menghancurkan session |
| Clickjacking / sniffing / cache | Header `X-Frame-Options`, `nosniff`, `no-store` |
| File sensitif | `.htaccess` menutup `config/`, `includes/`, `database/`, `uploads/` |

## 🧰 Teknologi

- PHP 8.x (native, prosedural, `mysqli`)
- MySQL / MariaDB (InnoDB, utf8mb4)
- Bootstrap 5.3 dan Bootstrap Icons (lokal)
- JavaScript murni (tanpa jQuery)

## ⚙️ Instalasi (Windows + XAMPP)

1. **Clone** repo ke folder `htdocs`:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/USERNAME/keluhanku.git
   ```
   > GANTI `USERNAME` dengan username GitHub kamu. Nama folder harus `keluhanku`.

2. Buka **XAMPP Control Panel**, lalu **Start** Apache dan MySQL.

3. Buka `http://localhost/phpmyadmin`, tab **Import**, pilih `database/pengaduan_sekolah.sql`, lalu klik **Import**.

4. Buat folder upload (jika belum ada): `uploads/complaints/`.

5. Unduh aset Bootstrap (sekali saja). Di terminal PowerShell:
   ```powershell
   cd C:\xampp\htdocs\keluhanku
   New-Item -ItemType Directory -Force -Path assets\css\fonts, assets\js, assets\images | Out-Null
   $cdn = "https://cdn.jsdelivr.net/npm"
   Invoke-WebRequest "$cdn/bootstrap@5.3.3/dist/css/bootstrap.min.css" -OutFile assets\css\bootstrap.min.css
   Invoke-WebRequest "$cdn/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" -OutFile assets\js\bootstrap.bundle.min.js
   Invoke-WebRequest "$cdn/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" -OutFile assets\css\bootstrap-icons.min.css
   Invoke-WebRequest "$cdn/bootstrap-icons@1.11.3/font/fonts/bootstrap-icons.woff2" -OutFile assets\css\fonts\bootstrap-icons.woff2
   Invoke-WebRequest "$cdn/bootstrap-icons@1.11.3/font/fonts/bootstrap-icons.woff" -OutFile assets\css\fonts\bootstrap-icons.woff
   ```

6. Buka **http://localhost/keluhanku/** dan login memakai [akun demo](#-coba-cepat-akun-demo).

**Konfigurasi:**
- Database: `config/database.php` (default XAMPP: user `root`, password kosong)
- Nama sekolah: konstanta `NAMA_SEKOLAH` di `includes/functions.php`
- Nama folder proyek: konstanta `BASE_URL` di `includes/functions.php` (default `/keluhanku`)

**Jika bermasalah:**
- *Koneksi database gagal*: pastikan MySQL sudah Start dan file SQL sudah diimpor.
- *Ikon tampil kotak kosong*: file font harus ada di `assets/css/fonts/`.
- *Error 500 di semua halaman*: hapus `.htaccess` di root proyek (berisi `Options -Indexes`).
- *Upload foto gagal*: pastikan `extension=fileinfo` aktif di `C:\xampp\php\php.ini`, lalu restart Apache.

## 📁 Struktur Folder

```
keluhanku/
├── admin/          # dashboard, pengaduan, kategori, pengguna
├── petugas/        # dashboard, daftar, detail, update status
├── pelapor/        # dashboard, buat pengaduan, riwayat, detail
├── assets/         # CSS, JS, ikon (Bootstrap lokal)
├── config/         # koneksi database
├── includes/       # auth, fungsi bantu, header, footer, halaman error
├── database/       # pengaduan_sekolah.sql
├── uploads/        # foto bukti (diblokir dari akses langsung)
├── foto.php        # penyaji foto dengan cek hak akses
├── login.php
├── register.php
├── logout.php
└── index.php
```

## 🗄️ Struktur Database

Database `pengaduan_sekolah` terdiri dari 3 tabel (InnoDB, utf8mb4):

| Tabel | Kolom utama |
|---|---|
| `users` | `id_user`, `nama`, `username`, `password` (hash), `role` (admin/petugas/pelapor), `created_at` |
| `categories` | `id_category`, `nama_kategori`, `deskripsi` |
| `complaints` | `id_complaint`, `nomor_pengaduan`, `id_user`, `id_category`, `judul`, `deskripsi`, `bukti_foto`, `status`, `tanggapan`, `tanggal_pengaduan`, `updated_at` |

**Relasi:** `users` 1 → N `complaints` dan `categories` 1 → N `complaints`, keduanya `ON DELETE RESTRICT`. Pengguna atau kategori yang masih punya pengaduan tidak bisa dihapus.

## 🗺️ Rencana Pengembangan

- [ ] Pembatasan percobaan login (anti brute force)
- [ ] CAPTCHA pada pendaftaran
- [ ] Batas waktu sesi (idle timeout)
- [ ] Cookie `secure` untuk HTTPS
- [ ] Tabel log aktivitas
- [ ] Notifikasi email saat status berubah
- [ ] Ekspor laporan ke PDF/Excel

## 🤝 Kontribusi

Pull request sangat diterima. Untuk perubahan besar, buka *issue* dulu agar kita bisa diskusi.

1. Fork repo ini
2. Buat branch: `git checkout -b fitur/nama-fitur`
3. Commit: `git commit -m "Tambah fitur ..."`
4. Push: `git push origin fitur/nama-fitur`
5. Buka Pull Request

## 📄 Lisensi

Dirilis dengan lisensi [MIT](LICENSE).

## 👨‍💻 Pembuat

GANTI dengan nama kamu: [@USERNAME](https://github.com/USERNAME)

Kalau proyek ini membantu, kasih ⭐ ya!
