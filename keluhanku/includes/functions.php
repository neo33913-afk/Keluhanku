<?php
// Fungsi bantu umum. Nama folder proyek di htdocs:
define('BASE_URL', '/keluhanku');
// Ganti dengan nama sekolahmu (tampil di sidebar, login, dan footer)
define('NAMA_SEKOLAH', 'Nama Sekolah');
date_default_timezone_set('Asia/Jakarta');

// Tampilkan teks dengan aman (mencegah XSS)
function e($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// Pindah halaman. Contoh: redirect('login.php')
function redirect($path)
{
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}

// Pesan sekali tampil (berhasil / gagal) yang tersimpan di session
function set_flash($tipe, $pesan)
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function get_flash()
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

// Cetak notifikasi flash (jika ada). Yang berhasil hilang sendiri setelah 5 detik.
function tampil_flash()
{
    $flash = get_flash();
    if (!$flash) {
        return;
    }
    $sukses = ($flash['tipe'] === 'success');
    $kelas  = $sukses ? 'alert-sukses' : 'alert-gagal';
    $ikon   = $sukses ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';

    echo '<div class="alert alert-keluhanku ' . $kelas . ' alert-dismissible fade show" role="alert"'
        . ($sukses ? ' data-auto-dismiss="5000"' : '') . '>';
    echo '<i class="bi ' . $ikon . '"></i><div>' . e($flash['pesan']) . '</div>';
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>';
    echo '</div>';
}

// Cetak daftar pesan error validasi (array of string)
function tampil_errors($errors)
{
    if (!$errors) {
        return;
    }
    echo '<div class="alert alert-keluhanku alert-gagal" role="alert">';
    echo '<i class="bi bi-exclamation-triangle-fill"></i><div>';
    if (count($errors) === 1) {
        echo e($errors[0]);
    } else {
        echo '<ul class="mb-0 ps-3">';
        foreach ($errors as $err) {
            echo '<li>' . e($err) . '</li>';
        }
        echo '</ul>';
    }
    echo '</div></div>';
}

// Lencana status pengaduan (Baru = amber, Diproses = terracotta, Selesai = hijau)
function badge_status($status)
{
    $kelas = ['Baru' => 'status-baru', 'Diproses' => 'status-diproses', 'Selesai' => 'status-selesai'];
    return '<span class="badge-status ' . ($kelas[$status] ?? '') . '">' . e($status) . '</span>';
}

// Huruf awal nama untuk avatar. Contoh: "Budi Santoso" menjadi "BS"
function inisial($nama)
{
    $kata = preg_split('/\s+/', trim($nama));
    $hasil = mb_strtoupper(mb_substr($kata[0], 0, 1));
    if (count($kata) > 1) {
        $hasil .= mb_strtoupper(mb_substr(end($kata), 0, 1));
    }
    return $hasil;
}

// Nama role sama dengan nama foldernya: admin/, petugas/, pelapor/
function dashboard_url($role)
{
    return $role . '/dashboard.php';
}

// Contoh hasil: 08-12-2026 14:30
function format_tanggal($waktu)
{
    return date('d-m-Y H:i', strtotime($waktu));
}

// Nomor pengaduan: KLH-TanggalHariIni-NomorUrut, contoh KLH-20261208-0005
function buat_nomor_pengaduan($koneksi)
{
    $hasil = mysqli_query($koneksi, "SELECT COALESCE(MAX(CAST(SUBSTRING_INDEX(nomor_pengaduan, '-', -1) AS UNSIGNED)), 0) + 1 AS urut FROM complaints");
    $urut = (int) mysqli_fetch_assoc($hasil)['urut'];
    return 'KLH-' . date('Ymd') . '-' . str_pad($urut, 4, '0', STR_PAD_LEFT);
}

// Proses upload foto bukti.
// Hasil: nama file (berhasil) | null (tidak ada file, boleh) | false (tidak valid, pesan ada di $error)
function upload_foto($file, &$error)
{
    $ukuran_maks   = 2 * 1024 * 1024; // 2 MB
    $mime_diizinkan = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $ekstensi_diizinkan = ['jpg', 'jpeg', 'png', 'webp'];

    // Foto opsional
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE || $file['size'] > $ukuran_maks) {
        $error = 'Ukuran foto maksimal 2 MB.';
        return false;
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        $error = 'Upload foto gagal, silakan coba lagi.';
        return false;
    }

    // Cek ekstensi
    $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ekstensi, $ekstensi_diizinkan, true)) {
        $error = 'Format foto harus JPG, JPEG, PNG, atau WEBP.';
        return false;
    }

    // Cek MIME type asli dari isi file (bukan dari kiriman browser)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!isset($mime_diizinkan[$mime])) {
        $error = 'File bukan gambar yang valid.';
        return false;
    }

    // Ekstensi harus cocok dengan isi file, dan harus benar-benar bisa dibaca sebagai gambar
    if ($ekstensi === 'jpeg') {
        $ekstensi = 'jpg';
    }
    if ($ekstensi !== $mime_diizinkan[$mime] || getimagesize($file['tmp_name']) === false) {
        $error = 'Isi file tidak sesuai dengan format foto.';
        return false;
    }

    // Nama acak, ekstensi diambil dari hasil deteksi
    $nama_file = bin2hex(random_bytes(16)) . '.' . $mime_diizinkan[$mime];
    $tujuan    = __DIR__ . '/../uploads/complaints/' . $nama_file;

    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        $error = 'Foto gagal disimpan di server.';
        return false;
    }

    return $nama_file;
}

// Tampilkan halaman error bergaya aplikasi lalu hentikan skrip.
// Contoh: tampil_error(404, 'Pengaduan tidak ditemukan.', 'riwayat.php', 'Kembali ke riwayat');
function tampil_error($kode, $pesan, $tujuan = 'index.php', $label_tombol = 'Kembali')
{
    http_response_code($kode);
    $judul_error = [403 => 'Akses Ditolak', 404 => 'Tidak Ditemukan'][$kode] ?? 'Terjadi Kesalahan';
    require __DIR__ . '/error_page.php';
    exit;
}