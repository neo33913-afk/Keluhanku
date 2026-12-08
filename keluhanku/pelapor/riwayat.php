<?php
require_once '../includes/auth.php';
wajib_role('pelapor');

// Hanya pengaduan milik pelapor yang sedang login
$stmt = mysqli_prepare($koneksi, "SELECT c.id_complaint, c.nomor_pengaduan, c.judul, c.status, c.tanggal_pengaduan, k.nama_kategori
    FROM complaints c
    JOIN categories k ON k.id_category = c.id_category
    WHERE c.id_user = ?
    ORDER BY c.tanggal_pengaduan DESC, c.id_complaint DESC");
mysqli_stmt_bind_param($stmt, 'i', $_SESSION['id_user']);
mysqli_stmt_execute($stmt);
$daftar = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$judul_halaman    = 'Riwayat Pengaduan';
$subjudul_halaman = 'Semua pengaduan yang pernah Anda kirim.';
$halaman_aktif    = 'riwayat';
require '../includes/header.php';
?>
<?php tampil_flash(); ?>

<div class="panel">
    <div class="panel-head">
        <h2 class="panel-title">Daftar Pengaduan (<?= count($daftar) ?>)</h2>
        <a href="pengaduan_baru.php" class="btn btn-accent btn-sm"><i class="bi bi-plus-lg me-1"></i>Buat Pengaduan</a>
    </div>

    <?php if (!$daftar): ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p class="mb-2">Belum ada pengaduan.</p>
            <a href="pengaduan_baru.php" class="btn btn-primary btn-sm">Buat pengaduan pertama</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-keluhanku">
                <thead>
                    <tr><th>Nomor</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $d): ?>
                        <tr>
                            <td class="nomor"><?= e($d['nomor_pengaduan']) ?></td>
                            <td><?= e($d['judul']) ?></td>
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