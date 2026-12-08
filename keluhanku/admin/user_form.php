<?php
require_once '../includes/auth.php';
wajib_role('admin');

$role_valid = ['admin', 'petugas', 'pelapor'];
$id         = (int)($_GET['id'] ?? 0); // 0 = tambah baru, lebih dari 0 = edit
$edit       = ($id > 0);
$nama       = '';
$username   = '';
$role       = 'pelapor';

// Mode edit: ambil data lama
if ($edit) {
    $stmt = mysqli_prepare($koneksi, "SELECT nama, username, role FROM users WHERE id_user = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$lama) {
        set_flash('danger', 'Pengguna tidak ditemukan.');
        redirect('admin/user.php');
    }
    $nama     = $lama['nama'];
    $username = $lama['username'];
    $role     = $lama['role'];
}

// Admin tidak boleh mengubah role akunnya sendiri
$akun_sendiri = ($edit && $id === (int)$_SESSION['id_user']);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Akun sendiri: role tetap seperti di database, kiriman form diabaikan
    if (!$akun_sendiri) {
        $role = $_POST['role'] ?? '';
    }

    // Validasi di sisi server
    if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) {
        $errors[] = 'Nama harus 3 sampai 100 karakter.';
    }
    if (!preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) {
        $errors[] = 'Username 4 sampai 30 karakter, hanya huruf, angka, dan garis bawah (_).';
    }
    if (!in_array($role, $role_valid, true)) {
        $errors[] = 'Role tidak valid.';
    }
    // Tambah baru: password wajib. Edit: boleh kosong (tidak diganti).
    if (!$edit && strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }
    if ($edit && $password !== '' && strlen($password) < 6) {
        $errors[] = 'Password baru minimal 6 karakter (kosongkan jika tidak ingin mengganti).';
    }

    // Username tidak boleh sama dengan pengguna lain
    if (!$errors) {
        $stmt = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE username = ? AND id_user <> ?");
        mysqli_stmt_bind_param($stmt, 'si', $username, $id);
        mysqli_stmt_execute($stmt);
        if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
            $errors[] = 'Username sudah dipakai, pilih yang lain.';
        }
    }

    if (!$errors) {
        if (!$edit) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'ssss', $nama, $username, $hash, $role);
            $pesan = 'Pengguna berhasil ditambahkan.';
        } elseif ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($koneksi, "UPDATE users SET nama = ?, username = ?, password = ?, role = ? WHERE id_user = ?");
            mysqli_stmt_bind_param($stmt, 'ssssi', $nama, $username, $hash, $role, $id);
            $pesan = 'Pengguna berhasil diperbarui (password diganti).';
        } else {
            $stmt = mysqli_prepare($koneksi, "UPDATE users SET nama = ?, username = ?, role = ? WHERE id_user = ?");
            mysqli_stmt_bind_param($stmt, 'sssi', $nama, $username, $role, $id);
            $pesan = 'Pengguna berhasil diperbarui.';
        }

        if (mysqli_stmt_execute($stmt)) {
            set_flash('success', $pesan);
            redirect('admin/user.php');
        }
        $errors[] = (mysqli_errno($koneksi) === 1062) ? 'Username sudah dipakai, pilih yang lain.' : 'Gagal menyimpan pengguna, coba lagi.';
    }
}

$judul_halaman    = ($edit ? 'Edit' : 'Tambah') . ' Pengguna';
$subjudul_halaman = $edit ? 'Perubahan role langsung berlaku tanpa pengguna perlu login ulang.' : 'Buat akun baru dengan role yang dipilih.';
$halaman_aktif    = 'user';
require '../includes/header.php';
?>
<?php tampil_errors($errors); ?>

<div class="row">
    <div class="col-lg-7 col-xl-6">
        <div class="panel">
            <div class="panel-body">
                <form method="post" autocomplete="off">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" maxlength="100"
                               value="<?= e($nama) ?>" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" maxlength="30"
                               value="<?= e($username) ?>" required>
                        <div class="form-text">4 sampai 30 karakter: huruf, angka, dan garis bawah (_).</div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Password <?= $edit ? '<span class="text-muted fw-normal">(kosongkan jika tidak ingin mengganti)</span>' : '' ?>
                        </label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password"
                                   autocomplete="new-password" <?= $edit ? '' : 'required' ?>>
                            <button class="btn btn-toggle-pass" type="button" data-toggle-password="#password" aria-label="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-text">Minimal 6 karakter.</div>
                    </div>

                    <div class="mb-4">
                        <label for="role" class="form-label">Role</label>
                        <?php if ($akun_sendiri): ?>
                            <div class="role-fixed">
                                <i class="bi bi-lock"></i>
                                <span class="badge-role role-<?= e($role) ?>"><?= e($role) ?></span>
                                <span class="text-muted small">Role akun sendiri tidak dapat diubah.</span>
                            </div>
                        <?php else: ?>
                            <select class="form-select" id="role" name="role" required>
                                <?php foreach ($role_valid as $r): ?>
                                    <option value="<?= $r ?>" <?= $role === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2 me-1"></i>Simpan</button>
                        <a href="user.php" class="btn btn-outline-forest">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require '../includes/footer.php'; ?>