<?php
require_once '../includes/auth.php';
require_once '../includes/laporan_helper.php';
wajib_role('admin');

$f      = filter_laporan();
$data   = ambil_laporan($koneksi, $f);
$hitung = hitung_status($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Pengaduan - KELUHANKU</title>
    <style>
        @page { size: A4 landscape; margin: 14mm; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 20px; font-family: "Segoe UI", Arial, sans-serif; font-size: 12px; color: #222; }
        .toolbar { margin-bottom: 16px; }
        .toolbar button, .toolbar a { padding: 8px 16px; margin-right: 6px; border: 0; border-radius: 6px; background: #243B32; color: #fff; font-size: 13px; text-decoration: none; cursor: pointer; }
        .toolbar a { background: #888; }
        .kop { text-align: center; border-bottom: 3px double #243B32; padding-bottom: 10px; margin-bottom: 14px; }
        .kop h1 { margin: 0; font-size: 20px; letter-spacing: 1px; }
        .kop h2 { margin: 4px 0 0; font-size: 14px; font-weight: 600; }
        .kop p { margin: 4px 0 0; color: #555; }
        .ringkas { margin: 0 0 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #555; padding: 5px 7px; vertical-align: top; text-align: left; }
        th { background: #E8ECE4; }
        tr { page-break-inside: avoid; }
        thead { display: table-header-group; }
        .ttd { margin-top: 28px; width: 100%; }
        .ttd td { border: 0; text-align: center; }
        @media print { .toolbar { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
        <a href="laporan.php?<?= e(query_filter($f)) ?>">Kembali</a>
    </div>

    <div class="kop">
        <h1><?= e(strtoupper(NAMA_SEKOLAH)) ?></h1>
        <h2>LAPORAN PENGADUAN LAYANAN SEKOLAH (KELUHANKU)</h2>
        <p><?= e(teks_filter($koneksi, $f)) ?></p>
    </div>

    <p class="ringkas">
        Total: <b><?= count($data) ?></b> |
        Baru: <b><?= $hitung['Baru'] ?></b> |
        Diproses: <b><?= $hitung['Diproses'] ?></b> |
        Selesai: <b><?= $hitung['Selesai'] ?></b>
    </p>

    <table>
        <thead>
            <tr>
                <th style="width:30px">No</th><th>Nomor</th><th>Tanggal</th><th>Pelapor</th>
                <th>Kategori</th><th>Judul</th><th>Status</th><th>Tanggapan Petugas</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$data): ?>
                <tr><td colspan="8" style="text-align:center">Tidak ada data.</td></tr>
            <?php endif; ?>
            <?php foreach ($data as $no => $d): ?>
                <tr>
                    <td><?= $no + 1 ?></td>
                    <td><?= e($d['nomor_pengaduan']) ?></td>
                    <td><?= e(format_tanggal($d['tanggal_pengaduan'])) ?></td>
                    <td><?= e($d['nama_pelapor']) ?></td>
                    <td><?= e($d['nama_kategori']) ?></td>
                    <td><?= e($d['judul']) ?></td>
                    <td><?= e($d['status']) ?></td>
                    <td><?= $d['tanggapan'] ? nl2br(e($d['tanggapan'])) : '-' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <table class="ttd">
        <tr>
            <td style="width:65%"></td>
            <td>
                Dicetak: <?= e(date('d-m-Y H:i')) ?><br>
                Administrator<br><br><br><br>
                <b><?= e($_SESSION['nama']) ?></b>
            </td>
        </tr>
    </table>

    <script>window.addEventListener('load', function () { window.print(); });</script>
</body>
</html>