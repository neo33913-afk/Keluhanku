<?php
// Kerangka atas halaman (head, sidebar, topbar). Pasangannya: footer.php
// Isi variabel ini di halaman SEBELUM memanggil file ini:
//   $judul_halaman     judul halaman (wajib)
//   $subjudul_halaman  keterangan singkat di bawah judul (opsional)
//   $halaman_aktif     menu yang disorot: dashboard | pengaduan | kategori | user | pengaduan_baru | riwayat
//   $layout            'app' (sidebar + topbar, bawaan) atau 'auth' (login dan register)
$layout           = $layout ?? 'app';
$judul_halaman    = $judul_halaman ?? 'KELUHANKU';
$subjudul_halaman = $subjudul_halaman ?? '';
$halaman_aktif    = $halaman_aktif ?? '';

if ($layout === 'app') {
    $role = $_SESSION['role'];

    // Menu tiap role: kunci => [label, ikon, alamat]
    $daftar_menu = [
                'admin' => [
            'dashboard' => ['Dashboard', 'bi-grid-1x2', 'admin/dashboard.php'],
            'pengaduan' => ['Pengaduan', 'bi-inboxes', 'admin/pengaduan.php'],
            'laporan'   => ['Laporan', 'bi-file-earmark-text', 'admin/laporan.php'],
            'kategori'  => ['Kategori', 'bi-tags', 'admin/kategori.php'],
            'user'      => ['Pengguna', 'bi-people', 'admin/user.php'],
        ],
        'petugas' => [
            'dashboard' => ['Dashboard', 'bi-grid-1x2', 'petugas/dashboard.php'],
            'pengaduan' => ['Semua Pengaduan', 'bi-inboxes', 'petugas/pengaduan.php'],
        ],
        'pelapor' => [
            'dashboard'      => ['Dashboard', 'bi-grid-1x2', 'pelapor/dashboard.php'],
            'pengaduan_baru' => ['Buat Pengaduan', 'bi-plus-circle', 'pelapor/pengaduan_baru.php'],
            'riwayat'        => ['Riwayat', 'bi-clock-history', 'pelapor/riwayat.php'],
        ],
    ];
    $menu       = $daftar_menu[$role];
    $label_role = ['admin' => 'Administrator', 'petugas' => 'Petugas', 'pelapor' => 'Pelapor'][$role];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul_halaman) ?> - KELUHANKU</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="layout-<?= e($layout) ?>">
<?php if ($layout === 'app'): ?>
<div class="app-shell">

    <aside class="sidebar" id="sidebar">
        <a class="brand" href="<?= BASE_URL ?>/<?= dashboard_url($role) ?>">
            <span class="brand-mark"><i class="bi bi-chat-square-text"></i></span>
            <span>
                <span class="brand-name">KELUHANKU</span>
                <span class="brand-sub"><?= e(NAMA_SEKOLAH) ?></span>
            </span>
        </a>

        <div class="menu-label">Menu</div>
        <nav class="menu">
            <?php foreach ($menu as $kunci => [$label, $ikon, $url]): ?>
                <a class="menu-item <?= $kunci === $halaman_aktif ? 'active' : '' ?>" href="<?= BASE_URL ?>/<?= $url ?>">
                    <i class="bi <?= $ikon ?>"></i><span><?= e($label) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-foot">
            <a class="menu-item" href="<?= BASE_URL ?>/logout.php">
                <i class="bi bi-box-arrow-right"></i><span>Keluar</span>
            </a>
        </div>
    </aside>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="app-main">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <button class="btn-menu" id="btnMenu" type="button" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>
                <span class="topbar-school">Sistem Pengaduan Layanan Sekolah</span>
            </div>

            <div class="dropdown">
                <button class="user-chip dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar"><?= e(inisial($_SESSION['nama'])) ?></span>
                    <span class="user-meta d-none d-sm-block">
                        <span class="user-name"><?= e($_SESSION['nama']) ?></span>
                        <span class="user-role"><?= e($label_role) ?></span>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text small text-muted">Masuk sebagai <b><?= e($_SESSION['nama']) ?></b></span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="<?= BASE_URL ?>/logout.php"><i class="bi bi-box-arrow-right"></i>Keluar</a></li>
                </ul>
            </div>
        </header>

        <main class="content">
            <div class="page-header">
                <h1 class="page-title"><?= e($judul_halaman) ?></h1>
                <?php if ($subjudul_halaman !== ''): ?>
                    <p class="page-sub"><?= e($subjudul_halaman) ?></p>
                <?php endif; ?>
            </div>
<?php endif; ?>