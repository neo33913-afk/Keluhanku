<?php
require_once '../includes/auth.php';
wajib_role('admin');

// Hanya menerima POST (tombol Hapus di kategori.php)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/kategori.php');
}
cek_csrf();

$id = (int)($_POST['id_category'] ?? 0);

// Pastikan kategori ada
$stmt = mysqli_prepare($koneksi, "SELECT nama_kategori FROM categories WHERE id_category = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$kategori = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$kategori) {
    set_flash('danger', 'Kategori tidak ditemukan.');
    redirect('admin/kategori.php');
}

// Kategori yang masih dipakai pengaduan tidak boleh dihapus
$stmt = mysqli_prepare($koneksi, "SELECT COUNT(*) AS total FROM complaints WHERE id_category = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$dipakai = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];

if ($dipakai > 0) {
    set_flash('danger', 'Kategori "' . $kategori['nama_kategori'] . '" tidak dapat dihapus karena dipakai ' . $dipakai . ' pengaduan.');
    redirect('admin/kategori.php');
}

$stmt = mysqli_prepare($koneksi, "DELETE FROM categories WHERE id_category = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    set_flash('success', 'Kategori berhasil dihapus.');
} else {
    set_flash('danger', 'Gagal menghapus kategori.');
}
redirect('admin/kategori.php');