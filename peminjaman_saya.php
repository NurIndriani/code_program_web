<?php
require_once "../includes/auth.php";
require_user();
require_once "../includes/header_user.php";
require_once "../includes/navbar_user.php";
require_once "../includes/config.php";

// Ambil data peminjaman user
$q = $conn->query("
    SELECT 
        p.*,
        r.nama_ruangan,
        a.nama_alat
    FROM peminjaman p
    LEFT JOIN ruangan r ON r.id_ruangan = p.id_ruangan
    LEFT JOIN alat a ON a.id_alat = p.id_alat
    WHERE p.id_user = ".$_SESSION['id_user']."
    ORDER BY p.id_peminjaman DESC
");
?>

<div class='content'>
    <h2>Peminjaman Saya</h2>

    <table class='modern-table'>
        <thead>
            <tr>
                <th>No</th>
                <th>Jenis</th>
                <th>Item</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
        <?php 
        $no = 1;
        while ($row = $q->fetch_assoc()): 
        ?>
            <tr>
                <td><?= $no++ ?></td>

                <td>
                    <?= $row['id_ruangan'] ? "Ruangan" : "Alat"; ?>
                </td>

                <td>
                    <?= $row['id_ruangan'] ? $row['nama_ruangan'] : $row['nama_alat']; ?>
                </td>

                <td>
                    <?= $row['tanggal_pinjam']; ?>
                    <?php if ($row['tanggal_kembali']): ?>
                        → <?= $row['tanggal_kembali']; ?>
                    <?php endif; ?>
                </td>

                <td>
                    <?php if ($row['jam_mulai']): ?>
                        <?= $row['jam_mulai']; ?> - <?= $row['jam_selesai']; ?>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>

                <td>
                    <?php
                        $status = $row['status'];
                        $warna = [
                            "pending"   => "badge-warning",
                            "disetujui" => "badge-success",
                            "dipinjam"  => "badge-info",
                            "selesai"   => "badge-primary",
                            "ditolak"   => "badge-danger"
                        ];
                    ?>
                    <span class="badge <?= $warna[$status] ?? 'badge-dark'; ?>">
                        <?= strtoupper($status); ?>
                    </span>
                </td>

            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<style>
.content {
    margin-left: 240px;
    padding: 25px;
}

.modern-table {
    width: 100%;
    border-collapse: collapse;
}
.modern-table th {
    background: #0f1a34;
    color: white;
    padding: 12px;
}
.modern-table td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}
.badge {
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: bold;
    color: white;
}
.badge-warning { background: #ffc107; color:black; }
.badge-success { background: #28a745; }
.badge-info { background: #17a2b8; }
.badge-primary { background: #007bff; }
.badge-danger { background: #dc3545; }
</style>