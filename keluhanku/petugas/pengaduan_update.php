<?php
require_once '../includes/auth.php';
wajib_role('petugas');

// File ini hanya untuk memproses form (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('petugas/pengaduan.php');
}
cek_csrf();

$id          = (int)($_POST['id_complaint'] ?? 0);
$status_baru = $_POST['status'] ?? '';
$tanggapan   = trim($_POST['tanggapan'] ?? '');

// Ambil status pengaduan saat ini
$stmt = mysqli_prepare($koneksi, "SELECT status FROM complaints WHERE id_complaint = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    set_flash('danger', 'Pengaduan tidak ditemukan.');
    redirect('petugas/pengaduan.php');
}

$kembali      = 'petugas/pengaduan_detail.php?id=' . $id;
$status_lama  = $data['status'];
$urutan       = ['Baru' => 1, 'Diproses' => 2, 'Selesai' => 3];

// 1. Pengaduan yang sudah selesai terkunci
if ($status_lama === 'Selesai') {
    set_flash('danger', 'Pengaduan yang sudah selesai tidak dapat diubah.');
    redirect($kembali);
}

// 2. Status baru harus sama dengan status lama atau maju satu langkah
$boleh = [$urutan[$status_lama], $urutan[$status_lama] + 1];
if (!isset($urutan[$status_baru]) || !in_array($urutan[$status_baru], $boleh, true)) {
    set_flash('danger', 'Perubahan status tidak valid. Status hanya boleh maju satu langkah.');
    redirect($kembali);
}

// 3. Tanggapan wajib diisi
if (mb_strlen($tanggapan) < 5 || mb_strlen($tanggapan) > 2000) {
    set_flash('danger', 'Tanggapan harus 5 sampai 2000 karakter.');
    redirect($kembali);
}

// Simpan. "AND status = ?" memastikan data belum diubah petugas lain sejak halaman dibuka.
$stmt = mysqli_prepare($koneksi, "UPDATE complaints SET status = ?, tanggapan = ? WHERE id_complaint = ? AND status = ?");
mysqli_stmt_bind_param($stmt, 'ssis', $status_baru, $tanggapan, $id, $status_lama);

if (!mysqli_stmt_execute($stmt)) {
    set_flash('danger', 'Gagal menyimpan perubahan, silakan coba lagi.');
} elseif (mysqli_stmt_affected_rows($stmt) === 0) {
    set_flash('danger', 'Tidak ada perubahan yang disimpan (data sama atau sudah diubah petugas lain).');
} else {
    set_flash('success', 'Pengaduan berhasil diperbarui. Status sekarang: ' . $status_baru . '.');
}

redirect($kembali);