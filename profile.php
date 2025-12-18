<?php
require_once "../includes/auth.php";
require_user();
require_once "../includes/header.php";
require_once "navbar.php";
require_once "../includes/config.php";

$id = $_SESSION['id_user'];

$q = $conn->query("SELECT * FROM users WHERE id_user=$id")->fetch_assoc();
?>

<div class="content">
    <h2>Profil User</h2>

    <div class="profile-card">
        <p><b>Nama:</b> <?= e($q['nama']) ?></p>
        <p><b>Username:</b> <?= e($q['username']) ?></p>
        <p><b>Email:</b> <?= e($q['email']) ?></p>
        <p><b>Role:</b> <?= e($q['role']) ?></p>

        <a href="#" class="btn-edit">Edit Profil (Coming Soon)</a>
        <a href="profil_edit.php" class="btn-edit">Edit Profil</a>

    </div>
</div>

<style>
.profile-card {
    background:white;
    padding:25px;
    max-width:600px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}
.btn-edit {
    display:inline-block;
    margin-top:15px;
    background:#0f1a34;
    color:white;
    padding:10px 14px;
    border-radius:8px;
    text-decoration:none;
}
</style>
