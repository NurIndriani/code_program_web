<?php
if (!isset($_SESSION)) session_start();
?>

<div class="sidebar">

    <h2 class="logo">BookingLab</h2>

    <ul class="menu">

        <?php if(isset($_SESSION['role']) && $_SESSION['role']=='admin'): ?>

            <li><a href="/bookinglab/admin/dashboard.php">🏠 Dashboard</a></li>
            <li><a href="/bookinglab/admin/alat.php">🛠️ Data Alat</a></li>
            <li><a href="/bookinglab/admin/ruangan.php">🏢 Data Ruangan</a></li>
            <li><a href="/bookinglab/admin/peminjaman.php">📄 Data Peminjaman</a></li>

        <?php endif; ?>

        <?php if(isset($_SESSION['role']) && $_SESSION['role']=='mahasiswa'): ?>

            <li><a href="/bookinglab/user/dashboard.php">🏠 Dashboard</a></li>
            <li><a href="/bookinglab/user/peminjaman_tambah.php">📝 Ajukan Peminjaman</a></li>
            <li><a href="/bookinglab/user/peminjaman_saya.php">📄 Peminjaman Saya</a></li>

        <?php endif; ?>

        <li><a href="/bookinglab/logout.php" class="logout">🚪 Logout</a></li>

    </ul>
</div>

<style>
.sidebar {
    width: 240px;
    height: 100vh;
    background: #0f1a34;
    color: white;
    position: fixed;
    left: 0;
    top: 0;
    padding: 20px 0 0 20px;
    font-family: Arial, sans-serif;
}

.logo {
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 30px;
}

.menu {
    list-style: none;
    padding: 0;
}

.menu li {
    margin-bottom: 15px;
}

.menu a {
    color: #dce3f1;
    text-decoration: none;
    display: block;
    padding: 10px;
    border-radius: 6px;
}

.menu a:hover {
    background: #1c2b4a;
}

.logout {
    color: #ff6b6b !important;
}
</style>
