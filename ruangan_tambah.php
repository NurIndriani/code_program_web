<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/config.php";
require_once "../includes/functions.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = e($_POST['nama_ruangan']);
    $lokasi = e($_POST['lokasi']);
    $kapasitas = (int) $_POST['kapasitas'];

    $error = '';
    $foto = '';

    // Upload foto
    if (!empty($_FILES['foto']['name'])) {
        $foto = upload_image($_FILES['foto'], "ruangan", $error);
    }

    if (!$error) {
        // ✔ PERBAIKAN UTAMA: kolom sesuai tabel
        $stmt = $conn->prepare("INSERT INTO ruangan (nama_ruangan, lokasi, kapasitas, foto)
                                VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $nama, $lokasi, $kapasitas, $foto);

        if ($stmt->execute()) {
            set_success("Ruangan berhasil ditambahkan!");
            redirect("ruangan.php");
        } else {
            set_error("Gagal tambah ruangan: " . $stmt->error);
        }
    } else {
        set_error($error);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Ruangan</title>

    <style>
        body { font-family: Arial; margin:0; background:#f4f7ff; }
        .container { margin-left:230px; padding:25px; }
        .card {
            background:white; padding:20px; width:450px;
            border-radius:10px; box-shadow:0 3px 10px rgba(0,0,0,0.1);
        }
        input, textarea, select {
            width:100%; padding:10px; margin-bottom:15px;
            border:1px solid #ccc; border-radius:5px;
        }
        .btn {
            padding:10px 15px; border:none;
            color:white; background:#4CAF50;
            border-radius:5px; cursor:pointer;
        }
    </style>

</head>
<body>

<?php require "sidebar.php"; ?>
<div class="container">

    <h2>Tambah Ruangan</h2>

    <div class="card">
        <form method="POST" enctype="multipart/form-data">

            <label>Nama Ruangan</label>
            <input type="text" name="nama_ruangan" required>

            <label>Lokasi Ruangan</label> 
            <input type="text" name="lokasi" required>

            <label>Kapasitas (Orang)</label>
            <input type="number" name="kapasitas" min="1" required>

            <label>Foto Ruangan</label>
            <input type="file" name="foto">

            <button class="btn">Simpan</button>
        </form>
    </div>

</div>
</body>
</html>
