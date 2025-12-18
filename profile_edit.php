<?php
require_once "../includes/auth.php";
require_user();
require_once "../includes/header.php";
require_once "../includes/navbar_user.php";
require_once "../includes/config.php";
require_once "../includes/functions.php";

$id = $_SESSION['id_user'];
$r = $conn->query("SELECT * FROM users WHERE id_user=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD']=="POST"){
    
    $nama = e($_POST['nama']);
    $email = e($_POST['email']);
    $username = e($_POST['username']);

    $s = $conn->prepare("UPDATE users SET nama=?,email=?,username=? WHERE id_user=?");
    $s->bind_param("sssi",$nama,$email,$username,$id);

    if ($s->execute()){
        set_success("Profil berhasil diperbarui!");
        redirect("profil.php");
    } else {
        set_error("Gagal memperbarui profil.");
    }
}
?>

<div class="content">
    <h2>Edit Profil</h2>

    <div class="form-card">
        <?php show_flash(); ?>

        <form method="POST">

            <label>Nama</label>
            <input type="text" name="nama" value="<?= e($r['nama']) ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= e($r['email']) ?>" required>

            <label>Username</label>
            <input type="text" name="username" value="<?= e($r['username']) ?>" required>

            <button class="btn-submit">Simpan Perubahan</button>

        </form>
    </div>
</div>

<style>
.form-card {
    background: var(--card);
    padding: 25px;
    max-width: 550px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgb(0 0 0 / .1);
}
form label { font-weight: 600; display: block; margin-top: 12px; }
form input {
    width: 100%; padding: 10px;
    border-radius: 8px; border: 1px solid #bbb;
    margin-top: 5px;
}
.btn-submit {
    margin-top: 18px;
    width: 100%;
    padding: 12px;
    border: none;
    background: #0f1a34;
    color: white;
    border-radius: 8px;
}
</style>
