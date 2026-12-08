<?php
require_once '../includes/auth.php';
wajib_role('pelapor');

// Hitung pengaduan milik sendiri per status
$jumlah = ['Baru' => 0, 'Diproses' => 0, 'Selesai' => 0];
$stmt = mysqli_prepare($koneksi, "SELECT status, COUNT(*) AS total FROM complaints WHERE id_user = ? GROUP BY status");
mysqli_stmt_bind_param($stmt, 'i', $_SESSION['id_user']);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
while ($baris = mysqli_fetch_assoc($hasil)) {
    $jumlah[$baris['status']] = $baris['total'];
}

// 5 pengaduan terbaru
$stmt = mysqli_prepare($koneksi, "SELECT id_complaint, nomor_pengaduan, judul, status, tanggal_pengaduan
    FROM complaints WHERE id_user = ?
    ORDER BY tanggal_pengaduan DESC, id_complaint DESC LIMIT 5");
mysqli_stmt_bind_param($stmt, 'i', $_SESSION['id_user']);
mysqli_stmt_execute($stmt);
$terbaru = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$judul_halaman    = 'Dashboard';
$subjudul_halaman = 'Halo, ' . $_SESSION['nama'] . '. Berikut ringkasan pengaduan Anda.';
$halaman_aktif    = 'dashboard';
require '../includes/header.php';
?>
<?php tampil_flash(); ?>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-4">
        <div class="stat stat-baru">
            <div class="stat-label">Baru</div>
            <div class="stat-value"><?= $jumlah['Baru'] ?></div>
        </div>
    </div>
    <div class="col-12 col-sm-4">
        <div class="stat stat-diproses">
            <div class="stat-label">Diproses</div>
            <div class="stat-value"><?= $jumlah['Diproses'] ?></div>
        </div>
    </div>
    <div class="col-12 col-sm-4">
        <div class="stat stat-selesai">
            <div class="stat-label">Selesai</div>
            <div class="stat-value"><?= $jumlah['Selesai'] ?></div>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <h2 class="panel-title">Pengaduan Terbaru</h2>
        <a href="pengaduan_baru.php" class="btn btn-accent btn-sm"><i class="bi bi-plus-lg me-1"></i>Buat Pengaduan</a>
    </div>

    <?php if (!$terbaru): ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p class="mb-2">Anda belum pernah mengirim pengaduan.</p>
            <a href="pengaduan_baru.php" class="btn btn-primary btn-sm">Buat pengaduan pertama</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-keluhanku">
                <thead>
                    <tr><th>Nomor</th><th>Judul</th><th>Status</th><th>Tanggal</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($terbaru as $t): ?>
                        <tr>
                            <td class="nomor"><?= e($t['nomor_pengaduan']) ?></td>
                            <td><?= e($t['judul']) ?></td>
                            <td><?= badge_status($t['status']) ?></td>
                            <td class="text-nowrap"><?= e(format_tanggal($t['tanggal_pengaduan'])) ?></td>
                            <td class="text-end">
                                <a href="pengaduan_detail.php?id=<?= $t['id_complaint'] ?>" class="btn btn-outline-forest btn-sm">Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require '../includes/footer.php'; ?>