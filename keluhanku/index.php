<?php
require_once 'includes/auth.php';

// Halaman pintu masuk: arahkan sesuai status login
if (!empty($_SESSION['id_user']) && !empty($_SESSION['role'])) {
    redirect(dashboard_url($_SESSION['role']));
}
redirect('login.php');