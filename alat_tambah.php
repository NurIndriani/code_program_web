<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/header.php";
require_once "../includes/navbar.php";
require_once "../includes/config.php";
require_once "../includes/functions.php";

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $nama = e($_POST['nama_alat']);
    $desk = e($_POST['deskripsi']);
    $stok = intval($_POST['stok']);

    $error="";
    $foto = upload_image($_FILES['foto'], "alat", $error);

    if (!$error) {
        $q = $conn->prepare("INSERT INTO alat(nama_alat, deskripsi, foto, stok) VALUES (?,?,?,?)");
        $q->bind_param("sssi", $nama, $desk, $foto, $stok);
        $q->execute();
        redirect("alat.php");
    }
}
?>

<div class="content">

    <h2>Tambah Alat</h2>

    <div class="form-card">
        <form method="POST" enctype="multipart/form-data">
            <label>Nama Alat</label>
            <input type="text" name="nama_alat" required>

            <label>Deskripsi</label>
            <textarea name="deskripsi"></textarea>

            <label>Stok</label>
            <input type="number" name="stok" required>

            <label>Foto</label>
            <input type="file" name="foto">

            <button class="btn-submit">Simpan</button>
        </form>
    </div>

</div>

<style>
.content { margin-left:240px; padding:25px; }
.form-card { background:#fff; padding:25px; border-radius:12px;
    width:500px; box-shadow:0 4px 15px rgba(70, 238, 121, 0.1); }
.form-card input, .form-card textarea {
    width:100%; padding:10px; margin-bottom:15px;
}
.btn-submit {
    background:#0f1a34; color:white;
    padding:10px 15px; border-radius:6px; border:none;
}
</style>

<?php require_once "../includes/footer.php"; ?>
