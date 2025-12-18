<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/config.php";
require_once "../includes/functions.php";

// Ambil data ruangan
$data = $conn->query("SELECT * FROM ruangan ORDER BY id_ruangan DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Ruangan - BookingLab</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7ff;
        }

        /* SIDEBAR */
        .sidebar {
            width: 230px;
            height: 100vh;
            background: #1f2a40;
            color: white;
            position: fixed;
            padding-top: 20px;
        }

        .sidebar h2 {
            text-align: center;
            font-size: 22px;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #dbe4ff;
            text-decoration: none;
            margin: 5px 0;
            transition: .2s;
        }

        .sidebar a:hover {
            background: #3b4b6b;
            color: #fff;
        }

        /* TOPBAR */
        .topbar {
            margin-left: 10px;
            background: white;
            padding: 15px 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            font-size: 18px;
            font-weight: bold;
        }

        /* CONTENT */
        .content {
            margin-left: 230px;
            padding: 25px;
        }

        h2 {
            margin-bottom: 15px;
        }

        /* BUTTON */
        .btn {
            padding: 8px 15px;
            border-radius: 5px;
            border: none;
            text-decoration: none;
            color: white;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-add {
            background: #4CAF50;
        }

        .btn-edit {
            background: #2196F3;
        }

        .btn-delete {
            background: #f44336;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        th {
            background: #1f2a40;
            color: white;
            padding: 12px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f0f4ff;
        }

        img {
            width: 80px;
            border-radius: 5px;
        }

    </style>
</head>
<body>

<!-- ============ SIDEBAR ============ -->
<div class="sidebar">
    <h2>BookingLab</h2>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="alat.php">🔧 Data Alat</a>
    <a href="ruangan.php" style="background:#3b4b6b;">🏢 Data Ruangan</a>
    <a href="peminjaman.php">📑 Peminjaman</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<!-- ============ TOPBAR ============ -->
<div class="topbar">
    Data Ruangan
</div>

<!-- ============ CONTENT ============ -->
<div class="content">

    <h2>Data Ruangan</h2>

    <a href="ruangan_tambah.php" class="btn btn-add">+ Tambah Ruangan</a>

    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama Ruangan</th>
            <th>Lokasi</th>
            <th>Kapasitas</th>
            <th>Aksi</th>
        </tr>

        <?php 
        $no = 1;
        while ($row = $data->fetch_assoc()):
        ?>
        <tr>
            <td><?= $no++; ?></td>

            <td>
                <?php if ($row['foto']): ?>
                    <img src="../uploads/ruangan/<?= $row['foto'] ?>">
                <?php else: ?>
                    <i>Tidak ada foto</i>
                <?php endif; ?>
            </td>

            <td><?= e($row['nama_ruangan']); ?></td>
            <td><?= e($row['lokasi']); ?></td>
            <td><?= e($row['kapasitas']); ?> orang</td>

            <td>
                <a href="ruangan_edit.php?id=<?= $row['id_ruangan']; ?>" class="btn btn-edit">Edit</a>
                <a href="ruangan_hapus.php?id=<?= $row['id_ruangan']; ?>"
                   class="btn btn-delete"
                   onclick="return confirm('Yakin ingin menghapus ruangan ini?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>

</div>

</body>
</html>
