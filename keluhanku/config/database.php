<?php
// Konfigurasi koneksi database (default XAMPP)
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'pengaduan_sekolah';

// PHP 8.1+ melempar exception secara default; kita matikan agar error bisa dicek manual
mysqli_report(MYSQLI_REPORT_OFF);

$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$koneksi) {
    die('Koneksi database gagal. Pastikan MySQL di XAMPP sudah Start dan database sudah diimpor.');
}

mysqli_set_charset($koneksi, 'utf8mb4');