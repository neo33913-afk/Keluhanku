<?php
require_once '../includes/auth.php';
wajib_role('admin');

// Statistik pengaduan per status
$jumlah = ['Baru' => 0, 'Diproses' => 0, 'Selesai' => 0];
$hasil = mysqli_query($koneksi, "SELECT status, COUNT(*) AS total FROM complaints GROUP BY status");
while ($baris = mysqli_fetch_assoc($hasil)) {
    $jumlah[$baris['status']] = $baris['total'];
}
$total_pengaduan = array_sum($jumlah);

// Statistik pengguna per role
$user_role = ['admin' => 0, 'petugas' => 0, 'pelapor' => 0];
$hasil = mysqli_query($koneksi, "SELECT role, COUNT(*) AS total FROM users GROUP BY role");
while ($baris = mysqli_fetch_assoc($hasil)) {
    $user_role[$baris['role']] = $baris['total'];
}
$total_user = array_sum($user_role);

$total_kategori = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM categories"))['total'];

// Aktivitas terbaru
$pengaduan_terbaru = mysqli_fetch_all(mysqli_query($koneksi, "SELECT c.id_complaint, c.nomor_pengaduan, c.judul, c.status, c.tanggal_pengaduan, u.nama AS nama_pelapor
    FROM complaints c
    JOIN users u ON u.id_user = c.id_user
    ORDER BY c.tanggal_pengaduan DESC, c.id_complaint DESC LIMIT 5"), MYSQLI_ASSOC);

$user_terbaru = mysqli_fetch_all(mysqli_query($koneksi, "SELECT nama, username, role, created_at
    FROM users ORDER BY created_at DESC, id_user DESC LIMIT 5"), MYSQLI_ASSOC);

$judul_halaman    = 'Dashboard';
$subjudul_halaman = 'Halo, ' . $_SESSION['nama'] . '. Ringkasan seluruh sistem pengaduan.';
$halaman_aktif    = 'dashboard';
require '../includes/header.php';
?>
<?php tampil_flash(); ?>

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <a href="pengaduan.php" class="stat-link">
            <div class="stat stat-neutral">
                <div class="stat-label">Total Pengaduan</div>
                <div class="stat-value"><?= $total_pengaduan ?></div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="pengaduan.php?status=Baru" class="stat-link">
            <div class="stat stat-baru">
                <div class="stat-label">Baru</div>
                <div class="stat-value"><?= $jumlah['Baru'] ?></div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="pengaduan.php?status=Diproses" class="stat-link">
            <div class="stat stat-diproses">
                <div class="stat-label">Diproses</div>
                <div class="stat-value"><?= $jumlah['Diproses'] ?></div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="pengaduan.php?status=Selesai" class="stat-link">
            <div class="stat stat-selesai">
                <div class="stat-label">Selesai</div>
                <div class="stat-value"><?= $jumlah['Selesai'] ?></div>
            </div>
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <a href="user.php" class="stat-link">
            <div class="stat stat-neutral">
                <div class="stat-label">Pengguna</div>
                <div class="stat-value"><?= $total_user ?></div>
                <div class="stat-hint"><?= $user_role['pelapor'] ?> pelapor, <?= $user_role['petugas'] ?> petugas</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="user.php" class="stat-link">
            <div class="stat stat-neutral">
                <div class="stat-label">Admin</div>
                <div class="stat-value"><?= $user_role['admin'] ?></div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="kategori.php" class="stat-link">
            <div class="stat stat-neutral">
                <div class="stat-label">Kategori</div>
                <div class="stat-value"><?= $total_kategori ?></div>
            </div>
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="panel">
            <div class="panel-head">
                <h2 class="panel-title">Pengaduan Terbaru</h2>
                <a href="pengaduan.php" class="btn btn-outline-forest btn-sm">Lihat semua</a>
            </div>
            <?php if (!$pengaduan_terbaru): ?>
                <div class="empty-state"><i class="bi bi-inbox"></i><p class="mb-0">Belum ada pengaduan.</p></div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-keluhanku">
                        <thead><tr><th>Nomor</th><th>Judul</th><th>Pelapor</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                            <?php foreach ($pengaduan_terbaru as $p): ?>
                                <tr>
                                    <td class="nomor"><?= e($p['nomor_pengaduan']) ?></td>
                                    <td><?= e($p['judul']) ?></td>
                                    <td><?= e($p['nama_pelapor']) ?></td>
                                    <td><?= badge_status($p['status']) ?></td>
                                    <td class="text-end">
                                        <a href="pengaduan_detail.php?id=<?= $p['id_complaint'] ?>" class="btn btn-outline-forest btn-sm">Detail</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="panel">
            <div class="panel-head">
                <h2 class="panel-title">Pengguna Terbaru</h2>
                <a href="user.php" class="btn btn-outline-forest btn-sm">Kelola</a>
            </div>
            <ul class="mini-list">
                <?php foreach ($user_terbaru as $u): ?>
                    <li>
                        <div>
                            <?= e($u['nama']) ?>
                            <span class="sub">@<?= e($u['username']) ?> &middot; <?= e(format_tanggal($u['created_at'])) ?></span>
                        </div>
                        <span class="badge-role role-<?= e($u['role']) ?>"><?= e($u['role']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php require '../includes/footer.php'; ?>