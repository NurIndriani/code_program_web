<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/header.php";
require_once "../includes/navbar.php";
require_once "../includes/config.php";
require_once "../includes/functions.php";

$id = $_GET['id'];
$alat = $conn->query("SELECT * FROM alat WHERE id_alat = $id")->fetch_assoc();

if (!$alat) {
    set_error("Data tidak ditemukan.");
    redirect("alat.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_alat = e($_POST['nama_alat']);
    $deskripsi = e($_POST['deskripsi']);
    $stok = (int) $_POST['stok'];

    $foto = $alat['foto'];
    $error = '';

    if (!empty($_FILES['foto']['name'])) {
        $fotoBaru = upload_image($_FILES['foto'], "../uploads/alat", $error);
        if ($fotoBaru) {
            if ($foto && file_exists("../uploads/alat/" . $foto)) {
                unlink("../uploads/alat/" . $foto);
            }
            $foto = $fotoBaru;
        }
    }

    if (!$error) {
        $stmt = $conn->prepare("UPDATE alat SET nama_alat=?, deskripsi=?, foto=?, stok=? WHERE id_alat=?");
        $stmt->bind_param("sssii", $nama_alat, $deskripsi, $foto, $stok, $id);

        $stmt->execute();
        set_success("Data alat berhasil diupdate.");
        redirect("alat.php");
    } else {
        set_error($error);
    }
}

?>

<div class="container">
    <h2>Edit Alat</h2>

    <div class="card">
        <form action="" method="post" enctype="multipart/form-data">

            <label>Nama Alat</label>
            <input type="text" name="nama_alat" value="<?= e($alat['nama_alat']); ?>" required>

            <label>Deskripsi</label>
            <textarea name="deskripsi"><?= e($alat['deskripsi']); ?></textarea>

            <label>Stok</label>
            <input type="number" name="stok" min="1" value="<?= $alat['stok']; ?>" required>

            <label>Foto Alat</label><br>
            <?php if ($alat['foto']): ?>
                <img src="../uploads/alat/<?= $alat['foto']; ?>" width="80">
            <?php endif; ?>

            <input type="file" name="foto">

            <button type="submit" class="btn btn-success">Update</button>
        </form>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>
