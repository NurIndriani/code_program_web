<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/header.php";
require_once "../includes/navbar.php";
require_once "../includes/config.php";

$data = $conn->query("
    SELECT p.*, u.nama, a.nama_alat 
    FROM peminjaman_alat p
    JOIN users u ON p.id_user = u.id_user
    JOIN alat a ON p.id_alat = a.id_alat
    ORDER BY id_peminjaman_alat DESC
");
?>

<div class="content">
    <h2>Data Peminjaman Alat</h2>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php $no=1; while($d = $data->fetch_assoc()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['nama'] ?></td>
                <td><?= $d['nama_alat'] ?></td>
                <td><?= $d['jumlah'] ?></td>
                <td><?= $d['tanggal_pinjam']." → ".$d['tanggal_kembali'] ?></td>
                <td><?= strtoupper($d['status']) ?></td>
                <td>
                    <a href="peminjaman_alat_status.php?id=<?= $d['id_peminjaman_alat'] ?>&s=disetujui" class="btn">Setujui</a>
                    <a href="peminjaman_alat_status.php?id=<?= $d['id_peminjaman_alat'] ?>&s=ditolak" class="btn">Tolak</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>

    </table>
</div>