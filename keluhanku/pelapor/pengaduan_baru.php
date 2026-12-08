<?php
require_once '../includes/auth.php';
wajib_role('pelapor');

// Daftar kategori untuk pilihan
$kategori = mysqli_fetch_all(mysqli_query($koneksi, "SELECT id_category, nama_kategori FROM categories ORDER BY nama_kategori"), MYSQLI_ASSOC);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // File lebih besar dari post_max_size membuat seluruh $_POST kosong
    if (empty($_POST) && !empty($_SERVER['CONTENT_LENGTH'])) {
        $errors[] = 'Ukuran data yang dikirim terlalu besar. Foto maksimal 2 MB.';
    } else {
        cek_csrf();

        $id_category = (int)($_POST['id_category'] ?? 0);
        $judul       = trim($_POST['judul'] ?? '');
        $deskripsi   = trim($_POST['deskripsi'] ?? '');

        // Validasi di sisi server
        $stmt = mysqli_prepare($koneksi, "SELECT id_category FROM categories WHERE id_category = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id_category);
        mysqli_stmt_execute($stmt);
        if (!mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
            $errors[] = 'Pilih kategori yang valid.';
        }
        if (mb_strlen($judul) < 5 || mb_strlen($judul) > 150) {
            $errors[] = 'Judul harus 5 sampai 150 karakter.';
        }
        if (mb_strlen($deskripsi) < 10) {
            $errors[] = 'Deskripsi minimal 10 karakter.';
        }

        // Upload foto (opsional)
        $bukti_foto = null;
        if (!$errors) {
            $error_upload = '';
            $bukti_foto = upload_foto($_FILES['bukti_foto'] ?? null, $error_upload);
            if ($bukti_foto === false) {
                $errors[] = $error_upload;
            }
        }

        // Simpan pengaduan (ulangi jika nomor kebetulan bentrok)
        if (!$errors) {
            $id_user = $_SESSION['id_user'];
            $nomor   = '';
            $stmt = mysqli_prepare($koneksi, "INSERT INTO complaints (nomor_pengaduan, id_user, id_category, judul, deskripsi, bukti_foto) VALUES (?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'siisss', $nomor, $id_user, $id_category, $judul, $deskripsi, $bukti_foto);

            $berhasil = false;
            for ($i = 0; $i < 3; $i++) {
                $nomor = buat_nomor_pengaduan($koneksi);
                if (mysqli_stmt_execute($stmt)) {
                    $berhasil = true;
                    $id_baru  = mysqli_insert_id($koneksi);
                    break;
                }
                if (mysqli_errno($koneksi) !== 1062) { // 1062 = nomor duplikat
                    break;
                }
            }

            if ($berhasil) {
                set_flash('success', 'Pengaduan berhasil dikirim dengan nomor ' . $nomor . '.');
                redirect('pelapor/pengaduan_detail.php?id=' . $id_baru);
            }

            // Gagal simpan: hapus foto yang sudah terlanjur diupload
            if ($bukti_foto) {
                unlink(__DIR__ . '/../uploads/complaints/' . $bukti_foto);
            }
            $errors[] = 'Pengaduan gagal disimpan, silakan coba lagi.';
        }
    }
}

$judul_halaman    = 'Buat Pengaduan';
$subjudul_halaman = 'Ceritakan masalah yang Anda alami dengan jelas agar mudah ditindaklanjuti.';
$halaman_aktif    = 'pengaduan_baru';
require '../includes/header.php';
?>
<?php tampil_errors($errors); ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-body">
                <form method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="id_category" class="form-label">Kategori</label>
                        <select class="form-select" id="id_category" name="id_category" required>
                            <option value="">Pilih kategori</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= $k['id_category'] ?>" <?= ((int)($_POST['id_category'] ?? 0) === (int)$k['id_category']) ? 'selected' : '' ?>>
                                    <?= e($k['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul pengaduan</label>
                        <input type="text" class="form-control" id="judul" name="judul" maxlength="150"
                               value="<?= e($_POST['judul'] ?? '') ?>" placeholder="Contoh: Proyektor di Lab 1 tidak menyala" required>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="6"
                                  placeholder="Jelaskan kejadian, lokasi, dan sejak kapan masalah terjadi" required><?= e($_POST['deskripsi'] ?? '') ?></textarea>
                        <div class="form-text">Minimal 10 karakter.</div>
                    </div>

                    <div class="mb-4">
                        <label for="bukti_foto" class="form-label">Foto bukti <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="file" class="form-control" id="bukti_foto" name="bukti_foto"
                               accept=".jpg,.jpeg,.png,.webp" data-preview="#kotakPratinjau">
                        <div class="form-text">Format JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.</div>
                        <div id="kotakPratinjau" class="preview-box d-none"></div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-send me-1"></i>Kirim Pengaduan</button>
                        <a href="riwayat.php" class="btn btn-outline-forest">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-head"><h2 class="panel-title">Tips pengaduan</h2></div>
            <div class="panel-body">
                <ul class="tips-list">
                    <li>Tulis judul yang singkat dan menggambarkan masalahnya.</li>
                    <li>Sebutkan lokasi dengan jelas, misalnya nama ruang atau lantai.</li>
                    <li>Lampirkan foto bila ada, agar petugas lebih mudah memahami keadaannya.</li>
                    <li>Gunakan bahasa yang sopan dan hindari menyebut nama orang secara tidak perlu.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php require '../includes/footer.php'; ?>