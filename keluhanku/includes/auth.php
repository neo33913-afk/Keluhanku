<?php
// Dipanggil di baris paling atas setiap halaman: session, koneksi, dan pemeriksaan hak akses.
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// Header keamanan untuk semua halaman
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

// ---------- CSRF ----------
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Cetak di dalam setiap <form method="post">
function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

// Panggil di awal proses POST
function cek_csrf()
{
    $token_sesi  = $_SESSION['csrf_token'] ?? '';
    $token_kirim = $_POST['csrf_token'] ?? '';
    if ($token_sesi === '' || !hash_equals($token_sesi, $token_kirim)) {
        tampil_error(403, 'Permintaan tidak valid (token keamanan salah). Kembali dan muat ulang halaman.', 'index.php', 'Kembali');
    }
}

// ---------- Hak akses ----------
function wajib_login()
{
    global $koneksi;

    if (empty($_SESSION['id_user'])) {
        set_flash('danger', 'Silakan login terlebih dahulu.');
        redirect('login.php');
    }

    // Baca ulang dari database: kalau akun dihapus atau role diubah admin, langsung berlaku
    $stmt = mysqli_prepare($koneksi, "SELECT nama, role FROM users WHERE id_user = ?");
    mysqli_stmt_bind_param($stmt, 'i', $_SESSION['id_user']);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$user) {
        $_SESSION = [];
        set_flash('danger', 'Akun tidak ditemukan. Silakan login kembali.');
        redirect('login.php');
    }

    $_SESSION['nama'] = $user['nama'];
    $_SESSION['role'] = $user['role'];
}

// Contoh: wajib_role('admin');
function wajib_role($role)
{
    wajib_login();
    if ($_SESSION['role'] !== $role) {
        tampil_error(403, 'Anda tidak berhak membuka halaman ini.', dashboard_url($_SESSION['role']), 'Ke dashboard saya');
    }
}