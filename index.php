<?php
session_start();
require_once "includes/header.php";
require_once "includes/navbar.php";
?>

<div class="container">

    <h1 style="text-align:center;">BookingLab</h1>
    <p style="text-align:center; font-size:18px;">
        Sistem Peminjaman Ruangan & Peralatan Praktikum Kampus
    </p>

    <div class="card" style="text-align:center; padding:30px;">

        <?php if (!isset($_SESSION['login'])): ?>

            <h3>Selamat datang!</h3>
            <p>Silakan login atau daftar untuk melanjutkan.</p>

            <a href="login.php" class="btn btn-primary">Login</a>
            <a href="register.php" class="btn btn-success">Register</a>

        <?php else: ?>

            <h3>Hai, <?= e($_SESSION['username']); ?>!</h3>
            <p>Kamu sudah login sebagai <b><?= $_SESSION['role']; ?></b>.</p>

            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="admin/dashboard.php" class="btn btn-primary">Dashboard Admin</a>
            <?php else: ?>
                <a href="user/dashboard.php" class="btn btn-primary">Dashboard Mahasiswa</a>
            <?php endif; ?>

        <?php endif; ?>

    </div>

</div>

<?php require_once "includes/footer.php"; ?>
