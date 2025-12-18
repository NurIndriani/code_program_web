<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/header.php";
require_once "../includes/navbar.php";
require_once "../includes/config.php";

$id = $_GET['id'];

// Ambil data peminjaman
$query = $conn->prepare("SELECT * FROM peminjaman WHERE id = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();
$data = $result->fetch_assoc();
?>

<div class="content" style="margin-left:260px; padding:20px;">
    <h2>Ubah Status Peminjaman</h2>

    <form action="peminjaman_update.php" method="POST">
        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <label>Nama Peminjam</label>
        <input type="text" value="<?= $data['nama_peminjam']; ?>" disabled>

        <label>Keperluan</label>
        <input type="text" value="<?= $data['keperluan']; ?>" disabled>

        <label>Status</label>
        <select name="status" required>
            <option value="pending"    <?= $data['status']=='pending'?'selected':''; ?>>Pending</option>
            <option value="disetujui"  <?= $data['status']=='disetujui'?'selected':''; ?>>Disetujui</option>
            <option value="ditolak"    <?= $data['status']=='ditolak'?'selected':''; ?>>Ditolak</option>
        </select>

        <button type="submit">Update Status</button>
    </form>
</div>
