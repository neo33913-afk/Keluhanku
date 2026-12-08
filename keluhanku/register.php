<?php
require_once 'includes/auth.php';

if (!empty($_SESSION['id_user']) && !empty($_SESSION['role'])) {
    redirect(dashboard_url($_SESSION['role']));
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $nama       = trim($_POST['nama'] ?? '');
    $username   = trim($_POST['username'] ?? '');
    $password   = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    // Validasi di sisi server
    if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) {
        $errors[] = 'Nama harus 3 sampai 100 karakter.';
    }
    if (!preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) {
        $errors[] = 'Username 4 sampai 30 karakter, hanya huruf, angka, dan garis bawah (_).';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }
    if ($password !== $konfirmasi) {
        $errors[] = 'Konfirmasi password tidak sama.';
    }

    // Cek username sudah dipakai atau belum
    if (!$errors) {
        $stmt = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
            $errors[] = 'Username sudah dipakai, pilih yang lain.';
        }
    }

    // Simpan. Role SELALU 'pelapor' (tidak diambil dari form).
    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'pelapor';
        $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'ssss', $nama, $username, $hash, $role);

        if (mysqli_stmt_execute($stmt)) {
            set_flash('success', 'Pendaftaran berhasil. Silakan login.');
            redirect('login.php');
        }
        $errors[] = 'Pendaftaran gagal, coba lagi.';
    }
}

$layout        = 'auth';
$judul_halaman = 'Daftar';
require 'includes/header.php';
?>
<div class="auth-page">
    <?php require 'includes/auth_side.php'; ?>

    <main class="auth-main">
        <div class="auth-card">
            <h1 class="auth-title">Buat akun pelapor</h1>
            <p class="auth-lead">Daftar untuk mulai menyampaikan keluhan Anda.</p>

            <?php tampil_errors($errors); ?>

            <form method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" maxlength="100"
                           value="<?= e($_POST['nama'] ?? '') ?>" autocomplete="name" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" maxlength="30"
                           value="<?= e($_POST['username'] ?? '') ?>" autocomplete="username" required>
                    <div class="form-text">4 sampai 30 karakter: huruf, angka, dan garis bawah (_).</div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password"
                               autocomplete="new-password" required>
                        <button class="btn btn-toggle-pass" type="button" data-toggle-password="#password" aria-label="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="form-text">Minimal 6 karakter.</div>
                </div>

                <div class="mb-4">
                    <label for="konfirmasi" class="form-label">Konfirmasi password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="konfirmasi" name="konfirmasi"
                               autocomplete="new-password" required>
                        <button class="btn btn-toggle-pass" type="button" data-toggle-password="#konfirmasi" aria-label="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">Daftar</button>
            </form>

            <p class="auth-switch">Sudah punya akun? <a href="login.php">Masuk</a></p>
        </div>
    </main>
</div>
<?php require 'includes/footer.php'; ?>