<?php
require_once '../includes/auth.php';
wajib_role('admin');

// Daftar pengguna beserta jumlah pengaduan miliknya
$daftar = mysqli_fetch_all(mysqli_query($koneksi, "SELECT u.id_user, u.nama, u.username, u.role, u.created_at, COUNT(c.id_complaint) AS jumlah
    FROM users u
    LEFT JOIN complaints c ON c.id_user = u.id_user
    GROUP BY u.id_user, u.nama, u.username, u.role, u.created_at
    ORDER BY FIELD(u.role, 'admin', 'petugas', 'pelapor'), u.nama"), MYSQLI_ASSOC);

$judul_halaman    = 'Kelola Pengguna';
$subjudul_halaman = 'Ubah role pelapor menjadi petugas lewat tombol Edit.';
$halaman_aktif    = 'user';
require '../includes/header.php';
?>
<?php tampil_flash(); ?>

<div class="panel">
    <div class="panel-head">
        <h2 class="panel-title">Daftar Pengguna (<?= count($daftar) ?>)</h2>
        <a href="user_form.php" class="btn btn-accent btn-sm"><i class="bi bi-person-plus me-1"></i>Tambah Pengguna</a>
    </div>

    <div class="table-responsive">
        <table class="table table-keluhanku">
            <thead>
                <tr><th style="width:60px">No</th><th>Nama</th><th>Username</th><th>Role</th><th class="text-center">Pengaduan</th><th>Terdaftar</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($daftar as $no => $u): ?>
                    <?php $akun_sendiri = ((int)$u['id_user'] === (int)$_SESSION['id_user']); ?>
                    <tr>
                        <td><?= $no + 1 ?></td>
                        <td class="fw-semibold">
                            <?= e($u['nama']) ?><?= $akun_sendiri ? '<span class="badge-you">Anda</span>' : '' ?>
                        </td>
                        <td class="text-muted"><?= e($u['username']) ?></td>
                        <td><span class="badge-role role-<?= e($u['role']) ?>"><?= e($u['role']) ?></span></td>
                        <td class="text-center"><span class="badge-count"><?= $u['jumlah'] ?></span></td>
                        <td class="text-nowrap"><?= e(format_tanggal($u['created_at'])) ?></td>
                        <td class="text-end">
                            <div class="aksi-group">
                                <a href="user_form.php?id=<?= $u['id_user'] ?>" class="btn btn-outline-forest btn-sm">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </a>
                                <?php if (!$akun_sendiri): ?>
                                    <form method="post" action="user_hapus.php"
                                          data-confirm="Hapus pengguna &quot;<?= e($u['nama']) ?>&quot;? Tindakan ini tidak dapat dibatalkan.">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id_user" value="<?= $u['id_user'] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Hapus pengguna">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require '../includes/footer.php'; ?>