<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/header.php";
require_once "../includes/navbar.php";
require_once "../includes/config.php";

$q = $conn->query("SELECT * FROM alat ORDER BY id_alat DESC");
?>

<div class="content">

    <h2>Data Alat</h2>
    <a href="alat_tambah.php" class="btn">+ Tambah Alat</a>

    <div class="table-card">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Alat</th>
                    <th>Stok</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php $no=1; while($row=$q->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nama_alat'] ?></td>
                    <td><?= $row['stok'] ?></td>
                    <td><img src="../uploads/alat/<?= $row['foto'] ?>" width="60"></td>
                    <td>
                        <a href="alat_edit.php?id=<?= $row['id_alat'] ?>">Edit</a> |
                        <a href="alat_hapus.php?id=<?= $row['id_alat'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>

        </table>
    </div>
</div>

<style>
.content { margin-left:260px; padding:25px; min-height:100vh; }
.btn {
    background:#0f1a34; color:white; padding:10px 15px;
    text-decoration:none; border-radius:6px;
}
.table-card { background:#fff; padding:20px; border-radius:12px;
    margin-top:20px; box-shadow:0 4px 15px hsla(135, 79%, 42%, 0.10); }
.modern-table { width:100%; border-collapse:collapse; }
.modern-table th { background:#0f1a34; color:#fff; padding:14px; }
.modern-table td { padding:14px; border-bottom:1px solid #ddd; }
.modern-table tr:hover { background:#f6f9ff; }
</style>

<?php require_once "../includes/footer.php"; ?>
