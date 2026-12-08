<?php
require_once 'includes/auth.php';

// Sudah login: langsung ke dashboard
if (!empty($_SESSION['id_user']) && !empty($_SESSION['role'])) {
    redirect(dashboard_url($_SESSION['role']));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT id_user, nama, password, role FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);    // cegah session fixation
            unset($_SESSION['csrf_token']); // token baru dibuat untuk sesi yang sudah login
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['role'];
            redirect(dashboard_url($user['role']));
        } else {
            $error = 'Username atau password salah.'; // pesan umum, tidak membocorkan mana yang salah
        }
    }
}

$layout        = 'auth';
$judul_halaman = 'Masuk';
require 'includes/header.php';
?>
<div class="auth-page">
    <?php require 'includes/auth_side.php'; ?>

    <main class="auth-main">
        <div class="auth-card">
            <h1 class="auth-title">Masuk ke akun</h1>
            <p class="auth-lead">Gunakan username dan password Anda untuk melanjutkan.</p>

            <?php tampil_flash(); ?>
            <?php tampil_errors($error !== '' ? [$error] : []); ?>

            <form method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="username" name="username"
                               value="<?= e($_POST['username'] ?? '') ?>" autocomplete="username" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password"
                               autocomplete="current-password" required>
                        <button class="btn btn-toggle-pass" type="button" data-toggle-password="#password" aria-label="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
            </form>

            <p class="auth-switch">Belum punya akun? <a href="register.php">Daftar sebagai pelapor</a></p>
        </div>
    </main>
</div>
<?php require 'includes/footer.php'; ?>