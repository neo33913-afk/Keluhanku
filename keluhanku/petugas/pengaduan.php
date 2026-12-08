<?php
require_once '../includes/auth.php';
wajib_role('petugas');

// Filter status dari URL (hanya nilai yang dikenal yang dipakai)
$status_valid = ['Baru', 'Diproses', 'Selesai'];
$filter = $_GET['status'] ?? '';
if (!in_array($filter, $status_valid, true)) {
    $filter = ''; // kosong = tampilkan semua
}

// Belum selesai tampil lebih dulu, yang paling lama menunggu di atas
$stmt = mysqli_prepare($koneksi, "SELECT c.id_complaint, c.nomor_pengaduan, c.judul, c.status, c.tanggal_pengaduan,
        k.nama_kategori, u.nama AS nama_pelapor
    FROM complaints c
    JOIN categories k ON k.id_category = c.id_category
    JOIN users u ON u.id_user = c.id_user
    WHERE (? = '' OR c.status = ?)
    ORDER BY (c.status = 'Selesai'), c.tanggal_pengaduan ASC, c.id_complaint ASC");
mysqli_stmt_bind_param($stmt, 'ss', $filter, $filter);
mysqli_stmt_execute($stmt);
$daftar = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$judul_halaman    = 'Semua Pengaduan';
$subjudul_halaman = 'Pilih pengaduan untuk melihat detail dan memberi tanggapan.';
$halaman_aktif    = 'pengaduan';
require '../includes/header.php';
?>
<?php tampil_flash(); ?>

<div class="panel">
    <div class="panel-head">
        <div class="filter-tabs">
            <a href="pengaduan.php" class="<?= $filter === '' ? 'active' : '' ?>">Semua</a>
            <?php foreach ($status_valid as $s): ?>
                <a href="pengaduan.php?status=<?= $s ?>" class="<?= $filter === $s ? 'active' : '' ?>"><?= $s ?></a>
            <?php endforeach; ?>
        </div>
        <span class="text-muted small"><?= count($daftar) ?> pengaduan</span>
    </div>

    <?php if (!$daftar): ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p class="mb-0">Tidak ada pengaduan untuk filter ini.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-keluhanku">
                <thead>
                    <tr><th>Nomor</th><th>Judul</th><th>Pelapor</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $d): ?>
                        <tr>
                            <td class="nomor"><?= e($d['nomor_pengaduan']) ?></td>
                            <td><?= e($d['judul']) ?></td>
                            <td><?= e($d['nama_pelapor']) ?></td>
                            <td><?= e($d['nama_kategori']) ?></td>
                            <td><?= badge_status($d['status']) ?></td>
                            <td class="text-nowrap"><?= e(format_tanggal($d['tanggal_pengaduan'])) ?></td>
                            <td class="text-end">
                                <a href="pengaduan_detail.php?id=<?= $d['id_complaint'] ?>" class="btn btn-outline-forest btn-sm">Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require '../includes/footer.php'; ?>