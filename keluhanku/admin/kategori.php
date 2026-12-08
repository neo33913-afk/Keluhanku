<?php
require_once '../includes/auth.php';
wajib_role('admin');

// Daftar kategori beserta jumlah pengaduan yang memakainya
$daftar = mysqli_fetch_all(mysqli_query($koneksi, "SELECT k.id_category, k.nama_kategori, k.deskripsi, COUNT(c.id_complaint) AS jumlah
    FROM categories k
    LEFT JOIN complaints c ON c.id_category = k.id_category
    GROUP BY k.id_category, k.nama_kategori, k.deskripsi
    ORDER BY k.nama_kategori"), MYSQLI_ASSOC);

$judul_halaman    = 'Kelola Kategori';
$subjudul_halaman = 'Kategori yang masih dipakai pengaduan tidak dapat dihapus.';
$halaman_aktif    = 'kategori';
require '../includes/header.php';
?>
<?php tampil_flash(); ?>

<div class="panel">
    <div class="panel-head">
        <h2 class="panel-title">Daftar Kategori (<?= count($daftar) ?>)</h2>
        <a href="kategori_form.php" class="btn btn-accent btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah Kategori</a>
    </div>

    <?php if (!$daftar): ?>
        <div class="empty-state"><i class="bi bi-tags"></i><p class="mb-0">Belum ada kategori.</p></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-keluhanku">
                <thead>
                    <tr><th style="width:60px">No</th><th>Nama Kategori</th><th>Deskripsi</th><th class="text-center">Pengaduan</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $no => $k): ?>
                        <tr>
                            <td><?= $no + 1 ?></td>
                            <td class="fw-semibold"><?= e($k['nama_kategori']) ?></td>
                            <td class="text-muted"><?= e($k['deskripsi']) ?></td>
                            <td class="text-center"><span class="badge-count"><?= $k['jumlah'] ?></span></td>
                            <td class="text-end">
                                <div class="aksi-group">
                                    <a href="kategori_form.php?id=<?= $k['id_category'] ?>" class="btn btn-outline-forest btn-sm">
                                        <i class="bi bi-pencil me-1"></i>Edit
                                    </a>
                                    <form method="post" action="kategori_hapus.php"
                                          data-confirm="Hapus kategori &quot;<?= e($k['nama_kategori']) ?>&quot;? Tindakan ini tidak dapat dibatalkan.">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id_category" value="<?= $k['id_category'] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Hapus kategori">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require '../includes/footer.php'; ?>