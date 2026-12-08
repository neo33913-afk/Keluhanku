<?php
// Penyaji foto bukti dengan pemeriksaan hak akses.
// Pemakaian: foto.php?id=ID_PENGADUAN
require_once 'includes/auth.php';
wajib_login();

$id = (int)($_GET['id'] ?? 0);

if ($_SESSION['role'] === 'pelapor') {
    // Pelapor hanya boleh melihat foto pengaduannya sendiri
    $stmt = mysqli_prepare($koneksi, "SELECT bukti_foto FROM complaints WHERE id_complaint = ? AND id_user = ?");
    mysqli_stmt_bind_param($stmt, 'ii', $id, $_SESSION['id_user']);
} else {
    // Petugas dan admin boleh melihat semua
    $stmt = mysqli_prepare($koneksi, "SELECT bukti_foto FROM complaints WHERE id_complaint = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
}
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data || empty($data['bukti_foto'])) {
    http_response_code(404);
    exit('Foto tidak ditemukan.');
}

$path = __DIR__ . '/uploads/complaints/' . basename($data['bukti_foto']);
if (!is_file($path)) {
    http_response_code(404);
    exit('File foto tidak ada di server.');
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime  = finfo_file($finfo, $path);
finfo_close($finfo);

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
session_write_close(); // lepas kunci session agar halaman lain tidak menunggu
readfile($path);