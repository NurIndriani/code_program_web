<?php
require_once "../includes/auth.php";
require_user();

// Header HTML khusus user
require_once "../includes/header_user.php";

// Sidebar user
require_once "../includes/navbar_user.php";

require_once "../includes/config.php";
require_once "../includes/functions.php";

// Ambil data ruangan
$ruangan = $conn->query("SELECT * FROM ruangan ORDER BY nama_ruangan ASC");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_user = $_SESSION['id_user'];
    $id_ruangan = $_POST['id_ruangan'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    // ===========================================
    // CEK JADWAL BENTROK DENGAN YANG SUDAH DISETUJUI
    // ===========================================
    $cek = $conn->query("
        SELECT * FROM peminjaman 
        WHERE id_ruangan = $id_ruangan
        AND tanggal_pinjam = '$tanggal_pinjam'
        AND status = 'disetujui'
        AND (
            ('$jam_mulai' BETWEEN jam_mulai AND jam_selesai)
            OR ('$jam_selesai' BETWEEN jam_mulai AND jam_selesai)
            OR (jam_mulai BETWEEN '$jam_mulai' AND '$jam_selesai')
        )
    ");

    if ($cek->num_rows > 0) {
        // LANGSUNG DITOLAK, TIDAK PENDING
        $stmt = $conn->prepare("
            INSERT INTO peminjaman (id_user, id_ruangan, tanggal_pinjam, jam_mulai, jam_selesai, status)
            VALUES (?,?,?,?,?, 'ditolak')
        ");
        $stmt->bind_param("iisss", $id_user, $id_ruangan, $tanggal_pinjam, $jam_mulai, $jam_selesai);
        $stmt->execute();

        set_error("❌ Jadwal bentrok dengan peminjaman yang sudah disetujui! Pengajuan otomatis ditolak.");
        redirect("peminjaman_saya.php");
        exit;
    }

    // ===========================================
    // JIKA TIDAK BENTROK → MASUK SEBAGAI PENDING
    // ===========================================
    $stmt = $conn->prepare("
        INSERT INTO peminjaman (id_user, id_ruangan, tanggal_pinjam, jam_mulai, jam_selesai, status)
        VALUES (?,?,?,?,?, 'pending')
    ");
    $stmt->bind_param("iisss", $id_user, $id_ruangan, $tanggal_pinjam, $jam_mulai, $jam_selesai);

    if ($stmt->execute()) {
        set_success("Peminjaman berhasil dikirim! Tunggu persetujuan admin.");
        redirect("peminjaman_saya.php");
    } else {
        set_error("Gagal mengirim peminjaman.");
    }
}
?>

<div class="content">
    <h2>Peminjaman Ruangan</h2>

    <div class="form-card">

        <?php show_flash(); ?>

        <form method="POST">

            <label>Pilih Ruangan</label>
            <select name="id_ruangan" required>
                <option value="">-- pilih ruangan --</option>
                <?php while ($r = $ruangan->fetch_assoc()): ?>
                    <option value="<?= $r['id_ruangan'] ?>">
                        <?= e($r['nama_ruangan']) ?> (kapasitas: <?= $r['kapasitas'] ?>)
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Tanggal</label>
            <input type="date" name="tanggal_pinjam" required>

            <label>Jam Mulai</label>
            <input type="time" name="jam_mulai" required>

            <label>Jam Selesai</label>
            <input type="time" name="jam_selesai" required>

            <button class="btn-submit">Kirim Peminjaman</button>

        </form>
    </div>
</div>

<style>
.content {
    margin-left: 240px;
    padding: 25px;
}

.form-card {
    background: #fff;
    padding: 25px;
    max-width: 550px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

form label {
    margin-top: 12px;
    font-weight: 600;
    display: block;
}

form input, form select {
    width: 100%;
    padding: 10px;
    margin-top: 4px;
    border-radius: 8px;
    border: 1px solid #bbb;
}

.btn-submit {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    border: none;
    border-radius: 8px;
    background: #0f1a34;
    color: white;
    cursor: pointer;
}
</style>
