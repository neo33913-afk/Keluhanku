<?php
require_once '../includes/auth.php';
require_once '../includes/laporan_helper.php';
wajib_role('admin');

$f        = filter_laporan();
$data     = ambil_laporan($koneksi, $f);
$hitung   = hitung_status($data);
$qs       = query_filter($f);
$kategori = mysqli_fetch_all(mysqli_query($koneksi, "SELECT id_category, nama_kategori FROM categories ORDER BY nama_kategori"), MYSQLI_ASSOC);

$judul_halaman    = 'Laporan Pengaduan';
$subjudul_halaman = 'Filter data, lalu cetak sebagai PDF atau unduh sebagai Excel.';
$halaman_aktif    = 'laporan';
require '../includes/header.php';
?>
<div class="panel mb-4">
    <div class="panel-body">
        <form method="get" class="row g-3 align-items-end">
            <div class="col-6 col-lg-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua</option>
                    <?php foreach (['Baru', 'Diproses', 'Selesai'] as $s): ?>
                        <option value="<?= $s ?>" <?= $f['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-lg-3">
                <label for="id_category" class="form-label">Kategori</label>
                <select class="form-select" id="id_category" name="id_category">
                    <option value="0">Semua</option>
                    <?php foreach ($kategori as $k): ?>
                        <option value="<?= $k['id_category'] ?>" <?= $f['id_category'] === (int)$k['id_category'] ? 'selected' : '' ?>>
                            <?= e($k['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-lg-2">
                <label for="dari" class="form-label">Dari tanggal</label>
                <input type="date" class="form-control" id="dari" name="dari" value="<?= e($f['dari']) ?>">
            </div>
            <div class="col-6 col-lg-2">
                <label for="sampai" class="form-label">Sampai tanggal</label>
                <input type="date" class="form-control" id="sampai" name="sampai" value="<?= e($f['sampai']) ?>">
            </div>
            <div class="col-12 col-lg-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-funnel me-1"></i>Terapkan</button>
                <a href="laporan.php" class="btn btn-outline-forest">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="stat stat-neutral"><div class="stat-label">Total</div><div class="stat-value"><?= count($data) ?></div></div></div>
    <div class="col-6 col-lg-3"><div class="stat stat-baru"><div class="stat-label">Baru</div><div class="stat-value"><?= $hitung['Baru'] ?></div></div></div>
    <div class="col-6 col-lg-3"><div class="stat stat-diproses"><div class="stat-label">Diproses</div><div class="stat-value"><?= $hitung['Diproses'] ?></div></div></div>
    <div class="col-6 col-lg-3"><div class="stat stat-selesai"><div class="stat-label">Selesai</div><div class="stat-value"><?= $hitung['Selesai'] ?></div></div></div>
</div>

<div class="panel">
    <div class="panel-head">
        <h2 class="panel-title">Pratinjau Data (<?= count($data) ?>)</h2>
        <?php if ($data): ?>
            <div class="aksi-group">
                <a href="laporan_cetak.php?<?= e($qs) ?>" target="_blank" class="btn btn-accent btn-sm">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Cetak PDF
                </a>
                <a href="laporan_excel.php?<?= e($qs) ?>" class="btn btn-primary btn-sm">
                    <i class="bi bi-file-earmark-excel me-1"></i>Unduh Excel
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!$data): ?>
        <div class="empty-state"><i class="bi bi-inbox"></i><p class="mb-0">Tidak ada data untuk filter ini.</p></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-keluhanku">
                <thead>
                    <tr><th>No</th><th>Nomor</th><th>Tanggal</th><th>Pelapor</th><th>Kategori</th><th>Judul</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $no => $d): ?>
                        <tr>
                            <td><?= $no + 1 ?></td>
                            <td class="nomor"><?= e($d['nomor_pengaduan']) ?></td>
                            <td class="text-nowrap"><?= e(format_tanggal($d['tanggal_pengaduan'])) ?></td>
                            <td><?= e($d['nama_pelapor']) ?></td>
                            <td><?= e($d['nama_kategori']) ?></td>
                            <td><?= e($d['judul']) ?></td>
                            <td><?= badge_status($d['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require '../includes/footer.php'; ?>