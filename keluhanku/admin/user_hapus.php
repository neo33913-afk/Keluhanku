<?php
require_once '../includes/auth.php';
wajib_role('admin');

// Hanya menerima POST (tombol Hapus di user.php)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/user.php');
}
cek_csrf();

$id = (int)($_POST['id_user'] ?? 0);

// 1. Tidak boleh menghapus akun sendiri
if ($id === (int)$_SESSION['id_user']) {
    set_flash('danger', 'Anda tidak dapat menghapus akun Anda sendiri.');
    redirect('admin/user.php');
}

// 2. Pastikan pengguna ada
$stmt = mysqli_prepare($koneksi, "SELECT nama FROM users WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$user) {
    set_flash('danger', 'Pengguna tidak ditemukan.');
    redirect('admin/user.php');
}

// 3. Pengguna yang masih punya pengaduan tidak boleh dihapus
$stmt = mysqli_prepare($koneksi, "SELECT COUNT(*) AS total FROM complaints WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$jumlah = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];

if ($jumlah > 0) {
    set_flash('danger', 'Pengguna "' . $user['nama'] . '" tidak dapat dihapus karena memiliki ' . $jumlah . ' pengaduan.');
    redirect('admin/user.php');
}

$stmt = mysqli_prepare($koneksi, "DELETE FROM users WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    set_flash('success', 'Pengguna berhasil dihapus.');
} else {
    set_flash('danger', 'Gagal menghapus pengguna.');
}
redirect('admin/user.php');