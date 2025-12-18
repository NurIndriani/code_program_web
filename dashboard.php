<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/header.php";
require_once "../includes/navbar.php";
require_once "../includes/config.php";

// Statistik
$alat = $conn->query("SELECT COUNT(*) AS jml FROM alat")->fetch_assoc()['jml'];
$ruangan = $conn->query("SELECT COUNT(*) AS jml FROM ruangan")->fetch_assoc()['jml'];
$peminjaman = $conn->query("SELECT COUNT(*) AS jml FROM peminjaman")->fetch_assoc()['jml'];
?>

<div class="content">
    <h2>Dashboard Admin</h2>
    <p>Selamat Datang, Admin!</p>

    <div class="cards">

        <div class="card">
            <h3>Total Alat</h3>
            <p><?= $alat ?></p>
        </div>

        <div class="card">
            <h3>Total Ruangan</h3>
            <p><?= $ruangan ?></p>
        </div>

        <div class="card">
            <h3>Total Peminjaman</h3>
            <p><?= $peminjaman ?></p>
        </div>

    </div>
</div>

<style>
.content { margin-left: 260px; padding: 25px; min-height: 100vh; }
.cards { display: flex; gap: 25px; margin-top: 25px; }
.card {
    background: #fff; padding: 25px; border-radius: 12px;
    width: 260px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.card h3 { margin: 0; font-size: 18px; }
.card p { font-size: 30px; margin: 10px 0 0; font-weight: bold; }
</style>

<?php require_once "../includes/footer.php"; ?>
