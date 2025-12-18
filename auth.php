<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

// Wajib login
function require_login() {
    if (!is_logged_in()) {
        set_error("Silakan login terlebih dahulu.");
        redirect("/bookinglab/login.php");
    }
}

// Hanya admin
function require_admin() {
    require_login();
    if ($_SESSION['role'] !== 'admin') {
        set_error("Akses ditolak. Halaman khusus admin.");
        redirect("/bookinglab/index.php");
    }
}

// Hanya mahasiswa
function require_user() {
    require_login();
    if ($_SESSION['role'] !== 'mahasiswa') {
        set_error("Akses ditolak. Halaman khusus mahasiswa.");
        redirect("/bookinglab/index.php");
    }
}

?>
