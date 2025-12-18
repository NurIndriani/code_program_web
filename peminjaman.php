<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/header.php";
require_once "../includes/navbar.php";
require_once "../includes/config.php";
require_once "../includes/functions.php";

// =============================================
// AMBIL PEMINJAMAN RUANGAN
// =============================================
$q_ruangan = $conn->query("
    SELECT 
        p.id_peminjaman AS id,
        u.nama AS peminjam,
        'Ruangan' AS jenis,
        r.nama_ruangan AS nama_item,
        '-' AS jumlah,
        CONCAT(p.tanggal_pinjam, ' ', p.jam_mulai) AS mulai,
        CONCAT(p.tanggal_pinjam, ' ', p.jam_selesai) AS selesai,
        p.status AS status,
        'ruangan' AS sumber
    FROM peminjaman p
    JOIN users u ON u.id_user = p.id_user
    JOIN ruangan r ON r.id_ruangan = p.id_ruangan
");

// =============================================
// AMBIL PEMINJAMAN ALAT
// =============================================
$q_alat = $conn->query("
    SELECT 
        pa.id_peminjaman_alat AS id,
        u.nama AS peminjam,
        'Alat' AS jenis,
        a.nama_alat AS nama_item,
        pa.jumlah AS jumlah,
        pa.tanggal_pinjam AS mulai,
        pa.tanggal_kembali AS selesai,
        pa.status AS status,
        'alat' AS sumber
    FROM peminjaman_alat pa
    JOIN users u ON u.id_user = pa.id_user
    JOIN alat a ON a.id_alat = pa.id_alat
");

// =============================================
// GABUNGKAN KEDUA DATA
// =============================================
$data = [];

while ($r = $q_ruangan->fetch_assoc()) $data[] = $r;
while ($r = $q_alat->fetch_assoc()) $data[] = $r;

// Urutkan berdasarkan ID terbaru
usort($data, function($a, $b) {
    return $b['id'] - $a['id'];
});
?>

<div class="content">
    <h2>Semua Peminjaman</h2>

    <div class="table-card">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Jenis</th>
                    <th>Nama</th>
                    <th>Jumlah</th>
                    <th>Mulai</th>
                    <th>Selesai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; foreach ($data as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($row['peminjam']) ?></td>
                    <td><?= $row['jenis'] ?></td>
                    <td><?= e($row['nama_item']) ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td><?= $row['mulai'] ?></td>
                    <td><?= $row['selesai'] ?></td>

                    <td>
                        <?php if ($row['status'] == "pending"): ?>
                            <span class="badge badge-warning">PENDING</span>
                        <?php elseif ($row['status'] == "disetujui"): ?>
                            <span class="badge badge-success">DISETUJUI</span>
                        <?php elseif ($row['status'] == "selesai"): ?>
                            <span class="badge badge-info">SELESAI</span>
                        <?php else: ?>
                            <span class="badge badge-danger">DITOLAK</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php if ($row['sumber'] == "ruangan"): ?>
                            <a href="peminjaman_status.php?id=<?= $row['id'] ?>&s=disetujui" class="btn-success">Setujui</a>
                            <a href="peminjaman_status.php?id=<?= $row['id'] ?>&s=ditolak" class="btn-danger">Tolak</a>
                        <?php else: ?>
                            <a href="peminjaman_alat_status.php?id=<?= $row['id'] ?>&s=disetujui" class="btn-success">Setujui</a>
                            <a href="peminjaman_alat_status.php?id=<?= $row['id'] ?>&s=ditolak" class="btn-danger">Tolak</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.content { margin-left: 240px; padding: 25px; }

.table-card {
    background: #fff; padding: 25px;
    border-radius: 12px; box-shadow: 0 3px 12px rgba(0,0,0,0.1);
}

.modern-table { width: 100%; border-collapse: collapse; }

.modern-table th {
    background: #0f1a34; color: white; padding: 12px;
}

.modern-table td {
    padding: 12px; border-bottom: 1px solid #ddd;
}

.badge { padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: bold; }
.badge-warning { background: #ffc107; color: #000; }
.badge-success { background: #28a745; color: #fff; }
.badge-danger  { background: #dc3545; color: #fff; }
.badge-info    { background: #17a2b8; color: #fff; }

.btn-success, .btn-danger {
    padding: 6px 10px; 
    text-decoration: none;
    border-radius: 6px; 
    color: #fff; 
    font-size: 12px;
}
.btn-success { background: #28a745; }
.btn-danger  { background: #dc3545; }
</style>

<?php require_once "../includes/footer.php"; ?>