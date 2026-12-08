<?php
require_once '../includes/auth.php';
wajib_role('petugas');

// Hitung seluruh pengaduan per status
$jumlah = ['Baru' => 0, 'Diproses' => 0, 'Selesai' => 0];
$hasil = mysqli_query($koneksi, "SELECT status, COUNT(*) AS total FROM complaints GROUP BY status");
while ($baris = mysqli_fetch_assoc($hasil)) {
    $jumlah[$baris['status']] = $baris['total'];
}

// 10 pengaduan belum selesai, yang paling lama menunggu ditampilkan lebih dulu
$belum_selesai = mysqli_fetch_all(mysqli_query($koneksi, "SELECT c.id_complaint, c.nomor_pengaduan, c.judul, c.status, c.tanggal_pengaduan,
        k.nama_kategori, u.nama AS nama_pelapor
    FROM complaints c
    JOIN categories k ON k.id_category = c.id_category
    JOIN users u ON u.id_user = c.id_user
    WHERE c.status <> 'Selesai'
    ORDER BY c.tanggal_pengaduan ASC, c.id_complaint ASC
    LIMIT 10"), MYSQLI_ASSOC);

$judul_halaman    = 'Dashboard';
$subjudul_halaman = 'Halo, ' . $_SESSION['nama'] . '. Berikut pengaduan yang perlu ditangani.';
$halaman_aktif    = 'dashboard';
require '../includes/header.php';
?>
<?php tampil_flash(); ?>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-4">
        <a href="pengaduan.php?status=Baru" class="stat-link">
            <div class="stat stat-baru">
                <div class="stat-label">Baru</div>
                <div class="stat-value"><?= $jumlah['Baru'] ?></div>
                <div class="stat-hint">Menunggu ditangani</div>
            </div>
        </a>
    </div>
    <div class="col-12 col-sm-4">
        <a href="pengaduan.php?status=Diproses" class="stat-link">
            <div class="stat stat-diproses">
                <div class="stat-label">Diproses</div>
                <div class="stat-value"><?= $jumlah['Diproses'] ?></div>
                <div class="stat-hint">Sedang ditangani</div>
            </div>
        </a>
    </div>
    <div class="col-12 col-sm-4">
        <a href="pengaduan.php?status=Selesai" class="stat-link">
            <div class="stat stat-selesai">
                <div class="stat-label">Selesai</div>
                <div class="stat-value"><?= $jumlah['Selesai'] ?></div>
                <div class="stat-hint">Sudah tuntas</div>
            </div>
        </a>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <h2 class="panel-title">Pengaduan Belum Selesai</h2>
        <a href="pengaduan.php" class="btn btn-outline-forest btn-sm">Lihat semua</a>
    </div>

    <?php if (!$belum_selesai): ?>
        <div class="empty-state">
            <i class="bi bi-check2-circle"></i>
            <p class="mb-0">Tidak ada pengaduan yang menunggu. Semua sudah selesai.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-keluhanku">
                <thead>
                    <tr><th>Nomor</th><th>Judul</th><th>Pelapor</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($belum_selesai as $b): ?>
                        <tr>
                            <td class="nomor"><?= e($b['nomor_pengaduan']) ?></td>
                            <td><?= e($b['judul']) ?></td>
                            <td><?= e($b['nama_pelapor']) ?></td>
                            <td><?= e($b['nama_kategori']) ?></td>
                            <td><?= badge_status($b['status']) ?></td>
                            <td class="text-nowrap"><?= e(format_tanggal($b['tanggal_pengaduan'])) ?></td>
                            <td class="text-end">
                                <a href="pengaduan_detail.php?id=<?= $b['id_complaint'] ?>" class="btn btn-accent btn-sm">Tangani</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require '../includes/footer.php'; ?>