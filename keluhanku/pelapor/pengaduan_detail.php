<?php
require_once '../includes/auth.php';
wajib_role('pelapor');

$id = (int)($_GET['id'] ?? 0);

// Syarat id_user = pelapor yang login: pengaduan orang lain tidak akan ditemukan
$stmt = mysqli_prepare($koneksi, "SELECT c.*, k.nama_kategori
    FROM complaints c
    JOIN categories k ON k.id_category = c.id_category
    WHERE c.id_complaint = ? AND c.id_user = ?");
mysqli_stmt_bind_param($stmt, 'ii', $id, $_SESSION['id_user']);
mysqli_stmt_execute($stmt);
$p = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$p) {
    http_response_code(404);
    die('Pengaduan tidak ditemukan. <a href="riwayat.php">Kembali ke riwayat</a>');
}

// Posisi status untuk pelacak: 0 = Baru, 1 = Diproses, 2 = Selesai
$langkah = ['Baru', 'Diproses', 'Selesai'];
$posisi  = array_search($p['status'], $langkah, true);

$judul_halaman    = 'Detail Pengaduan';
$subjudul_halaman = $p['nomor_pengaduan'];
$halaman_aktif    = 'riwayat';
require '../includes/header.php';
?>
<?php tampil_flash(); ?>

<div class="panel mb-4">
    <div class="panel-body">
        <ol class="tracker">
            <?php foreach ($langkah as $i => $nama): ?>
                <?php
                $kelas = '';
                if ($i <= $posisi) { $kelas = 'done'; }
                if ($i === $posisi && $p['status'] !== 'Selesai') { $kelas .= ' now'; }
                $ikon = ($i < $posisi || $p['status'] === 'Selesai' && $i === $posisi) ? 'bi-check-lg'
                      : (($i === $posisi) ? 'bi-hourglass-split' : (string)($i + 1));
                ?>
                <li class="<?= $kelas ?>">
                    <span class="dot"><?= str_starts_with($ikon, 'bi-') ? '<i class="bi ' . $ikon . '"></i>' : $ikon ?></span>
                    <?= $nama ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-head">
                <h2 class="panel-title"><?= e($p['judul']) ?></h2>
                <?= badge_status($p['status']) ?>
            </div>
            <div class="panel-body">
                <dl class="detail-grid">
                    <dt>Nomor</dt>
                    <dd><span class="nomor"><?= e($p['nomor_pengaduan']) ?></span></dd>

                    <dt>Kategori</dt>
                    <dd><?= e($p['nama_kategori']) ?></dd>

                    <dt>Deskripsi</dt>
                    <dd><?= nl2br(e($p['deskripsi'])) ?></dd>

                    <dt>Dikirim</dt>
                    <dd><?= e(format_tanggal($p['tanggal_pengaduan'])) ?></dd>

                    <dt>Diperbarui</dt>
                    <dd><?= e(format_tanggal($p['updated_at'])) ?></dd>

                    <dt>Foto bukti</dt>
                    <dd>
                        <?php if ($p['bukti_foto']): ?>
                            <span class="photo-frame">
                                <img src="../foto.php?id=<?= $p['id_complaint'] ?>" alt="Foto bukti pengaduan">
                            </span>
                        <?php else: ?>
                            <span class="text-muted">Tidak ada foto.</span>
                        <?php endif; ?>
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-head"><h2 class="panel-title">Tanggapan Petugas</h2></div>
            <div class="panel-body">
                <?php if ($p['tanggapan']): ?>
                    <p class="mb-0"><?= nl2br(e($p['tanggapan'])) ?></p>
                <?php else: ?>
                    <p class="text-muted mb-0">Belum ada tanggapan. Petugas akan segera meninjau pengaduan Anda.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<p class="mt-4"><a href="riwayat.php" class="btn btn-outline-forest"><i class="bi bi-arrow-left me-1"></i>Kembali ke riwayat</a></p>
<?php require '../includes/footer.php'; ?>