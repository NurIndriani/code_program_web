<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/config.php";
require_once "../includes/functions.php";

/*
  Robust ruangan_edit:
  - baca kolom nyata dari tabel ruangan
  - siapkan form sesuai kolom yang ada
  - update hanya kolom yang ada
  - aman hapus foto lama hanya jika file ada
*/

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    set_error("ID ruangan tidak valid.");
    redirect("ruangan.php");
    exit;
}

$id = (int) $_GET['id'];

/* Ambil definisi kolom tabel ruangan */
$cols_res = $conn->query("SHOW COLUMNS FROM ruangan");
$columns = [];
while ($c = $cols_res->fetch_assoc()) {
    $columns[] = $c['Field'];
}

/* Ambil data ruangan (jika ada) */
$rq = $conn->prepare("SELECT * FROM ruangan WHERE id_ruangan = ?");
$rq->bind_param("i", $id);
$rq->execute();
$r = $rq->get_result()->fetch_assoc();

if (!$r) {
    set_error("Data ruangan tidak ditemukan!");
    redirect("ruangan.php");
    exit;
}

/* Mapping nama field yang mungkin berbeda antara project */
$possible_text_fields = [
    'nama_ruangan', 'nama',            // nama bisa bernama nama_ruangan atau nama
    'deskripsi', 'keterangan', 'lokasi'// deskripsi bisa bernama deskripsi / keterangan / lokasi
];

// Kita tentukan field yang akan ditampilkan & diproses jika ada di DB
$fields_to_show = [];
// Nama (prioritas)
if (in_array('nama_ruangan', $columns)) {
    $fields_to_show['nama'] = 'nama_ruangan';
} elseif (in_array('nama', $columns)) {
    $fields_to_show['nama'] = 'nama';
}

// Deskripsi / lokasi
$desc_col = null;
foreach (['deskripsi','keterangan','lokasi'] as $c) {
    if (in_array($c, $columns)) {
        $desc_col = $c;
        $fields_to_show['deskripsi'] = $c;
        break;
    }
}

// Kapasitas
if (in_array('kapasitas', $columns)) {
    $fields_to_show['kapasitas'] = 'kapasitas';
}

// Foto
$has_foto = in_array('foto', $columns);

/* Proses POST (simpan perubahan) */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Siapkan array update
    $updates = [];     // kolom => nilai
    $types = "";       // tipe untuk bind_param
    $params = [];      // nilai untuk bind_param

    // Nama
    if (isset($fields_to_show['nama']) && isset($_POST['nama_ruangan'])) {
        $col = $fields_to_show['nama'];
        $val = e($_POST['nama_ruangan']);
        $updates[$col] = $val;
        $types .= "s";
        $params[] = $updates[$col];
    }

    // Deskripsi (atau lokasi/keterangan)
    if (isset($fields_to_show['deskripsi']) && isset($_POST['deskripsi'])) {
        $col = $fields_to_show['deskripsi'];
        $val = e($_POST['deskripsi']);
        $updates[$col] = $val;
        $types .= "s";
        $params[] = $updates[$col];
    }

    // Kapasitas (integer)
    if (isset($fields_to_show['kapasitas']) && isset($_POST['kapasitas'])) {
        $col = $fields_to_show['kapasitas'];
        $val = (int) $_POST['kapasitas'];
        $updates[$col] = $val;
        $types .= "i";
        $params[] = $updates[$col];
    }

    // FOTO: proses upload jika ada dan kolom foto tersedia
    $foto_baru_filename = null;
    if ($has_foto && !empty($_FILES['foto']['name'])) {
        $error_upload = "";
        // gunakan fungsi upload_image yang ada di functions.php
        // upload ke folder uploads/ruangan
        $uploaded = upload_image($_FILES['foto'], "ruangan", $error_upload);
        if ($error_upload) {
            set_error($error_upload);
            redirect("ruangan_edit.php?id=$id");
            exit;
        }
        $foto_baru_filename = $uploaded;

        // set foto baru dalam updates
        $updates['foto'] = $foto_baru_filename;
        $types .= "s";
        $params[] = $updates['foto'];
    }

    // Jika tidak ada field yang akan diupdate
    if (count($updates) === 0) {
        set_error("Tidak ada perubahan yang dikirim.");
        redirect("ruangan_edit.php?id=$id");
        exit;
    }

    // Bangun query dinamis: UPDATE ruangan SET col1=?, col2=? WHERE id_ruangan=?
    $set_parts = [];
    foreach (array_keys($updates) as $colName) {
        $set_parts[] = "`$colName` = ?";
    }
    $sql = "UPDATE ruangan SET " . implode(", ", $set_parts) . " WHERE id_ruangan = ?";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        // debug: tampilkan pesan DB
        die("SQL Error: " . $conn->error . " -- Query: " . $sql);
    }

    // bind_param memerlukan reference; siapkan param final (tipe + semua nilai + id)
    $types_final = $types . "i";
    $params[] = $id;

    // bind_param dengan dynamic args
    $bind_names[] = $types_final;
    for ($i = 0; $i < count($params); $i++) {
        // buat referensi
        $bind_name = 'bind' . $i;
        $$bind_name = $params[$i];
        $bind_names[] = &$$bind_name;
    }
    // panggil bind_param dengan call_user_func_array
    call_user_func_array([$stmt, 'bind_param'], $bind_names);

    // execute
    if ($stmt->execute()) {

        // jika foto diganti, hapus file lama jika ada dan ada foto lama
        if ($foto_baru_filename && isset($r['foto']) && $r['foto']) {
            $path_old = __DIR__ . "/../uploads/ruangan/" . $r['foto'];
            if (file_exists($path_old)) {
                @unlink($path_old);
            }
        }

        set_success("Data ruangan berhasil diperbarui!");
        redirect("ruangan.php");
        exit;
    } else {
        // jika upload foto baru sudah dilakukan tapi update gagal, hapus foto baru agar tidak tertinggal
        if (isset($foto_baru_filename) && $foto_baru_filename) {
            $newpath = __DIR__ . "/../uploads/ruangan/" . $foto_baru_filename;
            if (file_exists($newpath)) @unlink($newpath);
        }
        set_error("Gagal update ruangan: " . $stmt->error);
        redirect("ruangan_edit.php?id=$id");
        exit;
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Ruangan</title>
    <style>
        body { font-family: Arial, sans-serif; padding:20px; background:#f4f7ff; }
        .card { background:#fff; padding:18px; border-radius:10px; max-width:700px; box-shadow:0 4px 12px rgba(0,0,0,0.06); }
        label { display:block; margin-top:12px; font-weight:600; }
        input[type="text"], textarea, input[type="number"] { width:100%; padding:10px; margin-top:6px; border-radius:6px; border:1px solid #ccc; }
        .btn { margin-top:14px; padding:10px 14px; background:#0f1a34; color:#fff; border:none; border-radius:8px; cursor:pointer; }
        .preview { margin-top:10px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Edit Ruangan</h2>

    <?php show_flash(); ?>

    <form method="POST" enctype="multipart/form-data">

        <?php if (isset($fields_to_show['nama'])): ?>
            <label>Nama Ruangan</label>
            <input type="text" name="nama_ruangan" value="<?= isset($r[$fields_to_show['nama']]) ? e($r[$fields_to_show['nama']]) : '' ?>" required>
        <?php endif; ?>

        <?php if (isset($fields_to_show['deskripsi'])): ?>
            <label>Deskripsi / Lokasi</label>
            <textarea name="deskripsi" required><?= isset($r[$fields_to_show['deskripsi']]) ? e($r[$fields_to_show['deskripsi']]) : '' ?></textarea>
        <?php endif; ?>

        <?php if (isset($fields_to_show['kapasitas'])): ?>
            <label>Kapasitas</label>
            <input type="number" name="kapasitas" value="<?= isset($r['kapasitas']) ? (int)$r['kapasitas'] : 0 ?>" required>
        <?php endif; ?>

        <?php if ($has_foto): ?>
            <label>Foto Ruangan (opsional)</label>
            <input type="file" name="foto">
            <?php if (!empty($r['foto'])): ?>
                <div class="preview">
                    <p>Foto saat ini:</p>
                    <img src="../uploads/ruangan/<?= e($r['foto']) ?>" width="220" alt="foto">
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <button class="btn" type="submit">Simpan Perubahan</button>
    </form>
</div>

</body>
</html>
