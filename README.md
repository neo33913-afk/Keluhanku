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

## ✨ Tentang Proyek

**KELUHANKU** adalah aplikasi web untuk menyampaikan dan menangani pengaduan di lingkungan sekolah, seperti fasilitas rusak, kebersihan, atau layanan administrasi. Dibuat dengan **PHP Native (prosedural)**, **MySQL**, **Bootstrap 5**, dan **JavaScript murni**, tanpa framework, sehingga alur kodenya mudah dipelajari.

Semua aset Bootstrap dan ikon disimpan **lokal**, jadi aplikasi tetap tampil utuh **tanpa koneksi internet**.

## 📸 Tampilan

> GANTI: taruh screenshot di folder `docs/` lalu ubah path di bawah.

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

4. Unduh aset Bootstrap (sekali saja). Di terminal PowerShell:
   ```powershell
   cd C:\xampp\htdocs\keluhanku
   New-Item -ItemType Directory -Force -Path assets\css\fonts, assets\js, assets\images | Out-Null
   $cdn = "https://cdn.jsdelivr.net/npm"
   Invoke-WebRequest "$cdn/bootstrap@5.3.3/dist/css/bootstrap.min.css" -OutFile assets\css\bootstrap.min.css
   Invoke-WebRequest "$cdn/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" -OutFile assets\js\bootstrap.bundle.min.js
   Invoke-WebRequest "$cdn/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" -OutFile
