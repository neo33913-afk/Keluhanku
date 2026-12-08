<?php
// Dipanggil oleh tampil_error(). Variabel: $kode, $judul_error, $pesan, $tujuan, $label_tombol
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul_error) ?> - KELUHANKU</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
    <div class="error-page">
        <div class="error-card">
            <div class="error-code"><?= (int)$kode ?></div>
            <h1 class="error-title"><?= e($judul_error) ?></h1>
            <p class="error-text"><?= e($pesan) ?></p>
            <a href="<?= BASE_URL ?>/<?= e(ltrim($tujuan, '/')) ?>" class="btn btn-primary">
                <i class="bi bi-arrow-left me-1"></i><?= e($label_tombol) ?>
            </a>
        </div>
    </div>
</body>
</html>