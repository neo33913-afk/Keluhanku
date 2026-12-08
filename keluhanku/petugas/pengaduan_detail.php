<?php
require_once '../includes/auth.php';
wajib_role('petugas');

$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT c.*, k.nama_kategori, u.nama AS nama_pelapor
    FROM complaints c
    JOIN categories k ON k.id_category = c.id_category
    JOIN users u ON u.id_user = c.id_user
    WHERE c.id_complaint = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$p = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$p) {
    http_response_code(404);
    die('Pengaduan tidak ditemukan. <a href="pengaduan.php">Kembali</a>');
}

// Pilihan status: status sekarang dan satu langkah ke depan
$urutan_status = ['Baru', 'Diproses', 'Selesai'];
$posisi  = array_search($p['status'], $urutan_status, true);
$pilihan = array_slice($urutan_status, $posisi, 2);

$judul_halaman    = 'Detail Pengaduan';
$subjudul_halaman = $p['nomor_pengaduan'];
$halaman_aktif    = 'pengaduan';
require '../includes/header.php';
?>
<?php tampil_flash(); ?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel">
            <div class="panel-head">
                <h2 class="panel-title"><?= e($p['judul']) ?></h2>
                <?= badge_status($p['status']) ?>
            </div>
            <div class="panel-body">
                <dl class="detail-grid">
                    <dt>Nomor</dt>
                    <dd><span class="nomor"><?= e($p['nomor_pengaduan']) ?></span></dd>

                    <dt>Pelapor</dt>
                    <dd><?= e($p['nama_pelapor']) ?></dd>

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

    <div class="col-lg-5">
        <div class="panel">
            <div class="panel-head"><h2 class="panel-title">Penanganan</h2></div>
            <div class="panel-body">
                <?php if ($p['status'] === 'Selesai'): ?>
                    <div class="lock-note">
                        <i class="bi bi-lock-fill"></i>
                        <div>Pengaduan ini sudah selesai dan tidak dapat diubah lagi.</div>
                    </div>
                    <div class="form-label">Tanggapan petugas</div>
                    <div class="tanggapan-box"><?= nl2br(e($p['tanggapan'])) ?></div>
                <?php else: ?>
                    <form method="post" action="pengaduan_update.php" id="formPenanganan">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_complaint" value="<?= $p['id_complaint'] ?>">

                        <div class="mb-3">
                            <label for="status" class="form-label">Ubah status</label>
                            <select class="form-select" id="status" name="status">
                                <?php foreach ($pilihan as $s): ?>
                                    <option value="<?= $s ?>" <?= $s === $p['status'] ? 'selected' : '' ?>>
                                        <?= $s ?><?= $s === $p['status'] ? ' (saat ini)' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Status hanya bisa maju satu langkah dan tidak bisa mundur.</div>
                        </div>

                        <div class="mb-3">
                            <label for="tanggapan" class="form-label">Tanggapan / catatan penanganan</label>
                            <textarea class="form-control" id="tanggapan" name="tanggapan" rows="6" maxlength="2000"
                                      placeholder="Tulis tindakan yang sudah atau akan dilakukan" required><?= e($p['tanggapan'] ?? '') ?></textarea>
                            <div class="form-text">Minimal 5 karakter. Pelapor dapat membaca tanggapan ini.</div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100" id="btnSimpan">
                            <i class="bi bi-check2 me-1"></i>Simpan
                        </button>
                    </form>

                    <script>
                    // Minta konfirmasi hanya saat status dipilih "Selesai", karena pengaduan akan terkunci
                    document.addEventListener('DOMContentLoaded', function () {
                        var form = document.getElementById('formPenanganan');
                        var pilihan = document.getElementById('status');
                        form.addEventListener('submit', function () {
                            if (pilihan.value === 'Selesai') {
                                form.setAttribute('data-confirm', 'Status akan diubah menjadi Selesai dan pengaduan terkunci, tidak bisa diubah lagi. Lanjutkan?');
                            } else {
                                form.removeAttribute('data-confirm');
                            }
                        }, true);
                    });
                    </script>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<p class="mt-4"><a href="pengaduan.php" class="btn btn-outline-forest"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar</a></p>
<?php require '../includes/footer.php'; ?>