<?php
require_once '../includes/auth.php';
wajib_role('admin');

$id        = (int)($_GET['id'] ?? 0); // 0 = tambah baru, lebih dari 0 = edit
$nama      = '';
$deskripsi = '';

// Mode edit: ambil data lama
if ($id > 0) {
    $stmt = mysqli_prepare($koneksi, "SELECT nama_kategori, deskripsi FROM categories WHERE id_category = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$lama) {
        set_flash('danger', 'Kategori tidak ditemukan.');
        redirect('admin/kategori.php');
    }
    $nama      = $lama['nama_kategori'];
    $deskripsi = $lama['deskripsi'] ?? '';
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $nama      = trim($_POST['nama_kategori'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    // Validasi di sisi server
    if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) {
        $errors[] = 'Nama kategori harus 3 sampai 100 karakter.';
    }
    if (mb_strlen($deskripsi) > 255) {
        $errors[] = 'Deskripsi maksimal 255 karakter.';
    }

    // Nama tidak boleh sama dengan kategori lain
    if (!$errors) {
        $stmt = mysqli_prepare($koneksi, "SELECT id_category FROM categories WHERE nama_kategori = ? AND id_category <> ?");
        mysqli_stmt_bind_param($stmt, 'si', $nama, $id);
        mysqli_stmt_execute($stmt);
        if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
            $errors[] = 'Nama kategori sudah ada.';
        }
    }

    if (!$errors) {
        $desk_db = ($deskripsi === '') ? null : $deskripsi;

        if ($id > 0) {
            $stmt = mysqli_prepare($koneksi, "UPDATE categories SET nama_kategori = ?, deskripsi = ? WHERE id_category = ?");
            mysqli_stmt_bind_param($stmt, 'ssi', $nama, $desk_db, $id);
            $pesan = 'Kategori berhasil diperbarui.';
        } else {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO categories (nama_kategori, deskripsi) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, 'ss', $nama, $desk_db);
            $pesan = 'Kategori berhasil ditambahkan.';
        }

        if (mysqli_stmt_execute($stmt)) {
            set_flash('success', $pesan);
            redirect('admin/kategori.php');
        }
        $errors[] = (mysqli_errno($koneksi) === 1062) ? 'Nama kategori sudah ada.' : 'Gagal menyimpan kategori, coba lagi.';
    }
}

$judul_halaman    = ($id > 0 ? 'Edit' : 'Tambah') . ' Kategori';
$subjudul_halaman = 'Kategori tampil sebagai pilihan di form pengaduan pelapor.';
$halaman_aktif    = 'kategori';
require '../includes/header.php';
?>
<?php tampil_errors($errors); ?>

<div class="row">
    <div class="col-lg-7 col-xl-6">
        <div class="panel">
            <div class="panel-body">
                <form method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label">Nama kategori</label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori"
                               maxlength="100" value="<?= e($nama) ?>" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi" class="form-label">Deskripsi <span class="text-muted fw-normal">(opsional)</span></label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" maxlength="255"><?= e($deskripsi) ?></textarea>
                        <div class="form-text">Maksimal 255 karakter.</div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2 me-1"></i>Simpan</button>
                        <a href="kategori.php" class="btn btn-outline-forest">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require '../includes/footer.php'; ?>