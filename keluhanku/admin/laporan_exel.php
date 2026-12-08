<?php
require_once '../includes/auth.php';
require_once '../includes/laporan_helper.php';
wajib_role('admin');

if (!class_exists('ZipArchive')) {
    tampil_error(500, 'Ekstensi PHP zip belum aktif. Aktifkan extension=zip di php.ini lalu restart Apache.', 'admin/laporan.php', 'Kembali');
}

$f    = filter_laporan();
$data = ambil_laporan($koneksi, $f);

$baris = [];
$baris[] = [['v' => 'LAPORAN PENGADUAN LAYANAN SEKOLAH - ' . NAMA_SEKOLAH, 's' => 2]];
$baris[] = [teks_filter($koneksi, $f)];
$baris[] = ['Dicetak: ' . date('d-m-Y H:i') . ' oleh ' . $_SESSION['nama']];
$baris[] = [''];

$judul_kolom = ['No', 'Nomor Pengaduan', 'Tanggal', 'Pelapor', 'Kategori', 'Judul', 'Deskripsi', 'Status', 'Tanggapan Petugas'];
$baris[] = array_map(function ($j) { return ['v' => $j, 's' => 1]; }, $judul_kolom);

foreach ($data as $no => $d) {
    $baris[] = [
        ['v' => $no + 1, 's' => 3],
        ['v' => $d['nomor_pengaduan'], 's' => 3],
        ['v' => format_tanggal($d['tanggal_pengaduan']), 's' => 3],
        ['v' => $d['nama_pelapor'], 's' => 3],
        ['v' => $d['nama_kategori'], 's' => 3],
        ['v' => $d['judul'], 's' => 3],
        ['v' => $d['deskripsi'], 's' => 3],
        ['v' => $d['status'], 's' => 3],
        ['v' => $d['tanggapan'] ?? '-', 's' => 3],
    ];
}

$hitung  = hitung_status($data);
$baris[] = [''];
$baris[] = ['Total: ' . count($data) . ' | Baru: ' . $hitung['Baru'] . ' | Diproses: ' . $hitung['Diproses'] . ' | Selesai: ' . $hitung['Selesai']];

$lebar = [6, 22, 17, 22, 24, 34, 50, 12, 45];
$file  = buat_xlsx($baris, $lebar, 'Laporan');

$nama_file = 'laporan_pengaduan_' . date('Ymd_His') . '.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $nama_file . '"');
header('Content-Length: ' . filesize($file));
readfile($file);
unlink($file);
exit;