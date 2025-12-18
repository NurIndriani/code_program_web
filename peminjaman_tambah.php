<?php
require_once "../includes/auth.php";
require_user();
require_once "../includes/config.php";
require_once "../includes/functions.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

$alatList = $conn->query("SELECT * FROM alat ORDER BY nama_alat");
$ruangList = $conn->query("SELECT * FROM ruangan ORDER BY nama_ruangan");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user = $_SESSION['id_user'];
    $jenis = $_POST['jenis']; // alat / ruangan

    $tanggal = $_POST['tanggal_pinjam'] ?? null;
    $jam_mulai = $_POST['jam_mulai'] ?? null; // format HH:MM
    $jam_selesai = $_POST['jam_selesai'] ?? null;
    $tanggal_kembali = $_POST['tanggal_kembali'] ?? null; // for alat (optional)

    $id_alat = null;
    $id_ruangan = null;

    if ($jenis === 'alat') {
        $id_alat = (int) ($_POST['id_alat'] ?? 0);
        // minimal validasi: cek stok >0
        $stmt = $conn->prepare("SELECT stok FROM alat WHERE id_alat = ? LIMIT 1");
        $stmt->bind_param("i", $id_alat);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        if (!$r) { set_error("Alat tidak ditemukan."); goto end_post; }
        if ($r['stok'] <= 0) { set_error("Stok alat tidak mencukupi."); goto end_post; }
    } else { // ruangan
        $id_ruangan = (int) ($_POST['id_ruangan'] ?? 0);
        if (!$tanggal || !$jam_mulai || !$jam_selesai) {
            set_error("Lengkapi tanggal dan jam peminjaman.");
            goto end_post;
        }
        if ($jam_mulai >= $jam_selesai) {
            set_error("Jam mulai harus lebih awal dari jam selesai.");
            goto end_post;
        }

        // CEK KONFLIK: cari peminjaman dengan id_ruangan, tanggal sama, dan waktu SALING overlap
        $sql = "SELECT COUNT(*) AS jml FROM peminjaman WHERE id_ruangan = ? AND tanggal_pinjam = ? 
                AND NOT ( (jam_selesai <= ?) OR (jam_mulai >= ?) )
                AND status != 'reject'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isss", $id_ruangan, $tanggal, $jam_mulai, $jam_selesai);
        $stmt->execute();
        $conf = $stmt->get_result()->fetch_assoc()['jml'];
        if ($conf > 0) {
            set_error("Maaf, ruangan sudah dipesan pada rentang waktu tersebut.");
            goto end_post;
        }
    }

    // jika lolos validasi → simpan
    $stmt2 = $conn->prepare("INSERT INTO peminjaman (id_user, id_alat, id_ruangan, tanggal_pinjam, tanggal_kembali, jam_mulai, jam_selesai, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt2->bind_param("iiissss", $id_user, $id_alat, $id_ruangan, $tanggal, $tanggal_kembali, $jam_mulai, $jam_selesai);

    if ($stmt2->execute()) {
        set_success("Peminjaman berhasil diajukan. Menunggu persetujuan admin.");
        redirect("peminjaman_saya.php");
    } else {
        set_error("Gagal mengajukan peminjaman. Error: " . $stmt2->error);
    }

    end_post: ;
}
?>

<div class="container">
    <h2>Ajukan Peminjaman</h2>

    <div class="card">
        <form action="" method="post" id="formPinjam">
            <label>Jenis</label>
            <select name="jenis" id="jenis" required onchange="toggleJenis()">
                <option value="">-- Pilih --</option>
                <option value="alat">Alat</option>
                <option value="ruangan">Ruangan</option>
            </select>

            <div id="pilih_alat" style="display:none; margin-top:12px;">
                <label>Pilih Alat</label>
                <select name="id_alat">
                    <option value="">-- Pilih Alat --</option>
                    <?php while($a = $alatList->fetch_assoc()): ?>
                        <option value="<?= $a['id_alat']; ?>"><?= e($a['nama_alat']); ?> (Stok: <?= $a['stok']; ?>)</option>
                    <?php endwhile; ?>
                </select>

                <label>Tanggal Kembali (opsional)</label>
                <input type="date" name="tanggal_kembali">
            </div>

            <div id="pilih_ruangan" style="display:none; margin-top:12px;">
                <label>Pilih Ruangan</label>
                <select name="id_ruangan">
                    <option value="">-- Pilih Ruangan --</option>
                    <?php while($r = $ruangList->fetch_assoc()): ?>
                        <option value="<?= $r['id_ruangan']; ?>"><?= e($r['nama_ruangan']); ?> (Kapasitas: <?= $r['kapasitas']; ?>)</option>
                    <?php endwhile; ?>
                </select>

                <label>Tanggal</label>
                <input type="date" name="tanggal_pinjam">

                <div style="display:flex;gap:10px">
                    <div style="flex:1">
                        <label>Jam Mulai</label>
                        <input type="time" name="jam_mulai">
                    </div>
                    <div style="flex:1">
                        <label>Jam Selesai</label>
                        <input type="time" name="jam_selesai">
                    </div>
                </div>
            </div>

            <button class="btn btn-success" type="submit" style="margin-top:12px;">Ajukan</button>
        </form>
    </div>
</div>

<script>
function toggleJenis() {
    const jenis = document.getElementById('jenis').value;
    document.getElementById('pilih_alat').style.display = jenis === 'alat' ? 'block' : 'none';
    document.getElementById('pilih_ruangan').style.display = jenis === 'ruangan' ? 'block' : 'none';
}
</script>

