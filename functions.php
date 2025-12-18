<?php
// Mengamankan input (sanitize)
function e($string) {
    return htmlspecialchars(trim($string), ENT_QUOTES, 'UTF-8');
}

// Redirect cepat
function redirect($url) {
    header("Location: $url");
    exit;
}

// Flash message sukses
function set_success($msg) {
    $_SESSION['success'] = $msg;
}

// Flash message error
function set_error($msg) {
    $_SESSION['error'] = $msg;
}

// Tampilkan flash message
function show_flash() {
    if (isset($_SESSION['success'])) {
        echo '<div class="alert-success">'.e($_SESSION['success']).'</div>';
        unset($_SESSION['success']);
    }

    if (isset($_SESSION['error'])) {
        echo '<div class="alert-danger">'.e($_SESSION['error']).'</div>';
        unset($_SESSION['error']);
    }
}

/*
|-----------------------------------------------------
|   UPLOAD GAMBAR (AMAN & PASTI BERHASIL)
|-----------------------------------------------------
|
|   Contoh pemanggilan:
|   $foto = upload_image($_FILES['foto'], "alat", $error);
|
|   Folder otomatis ke:
|      /bookinglab/uploads/alat/
|
|-----------------------------------------------------
*/
function upload_image($file, $folder, &$error) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
    $max_size = 2 * 1024 * 1024; // 2 MB

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = "Gagal mengupload file.";
        return false;
    }

    if (!in_array($file['type'], $allowed_types)) {
        $error = "Format harus JPG atau PNG.";
        return false;
    }

    if ($file['size'] > $max_size) {
        $error = "Ukuran file maksimal 2MB.";
        return false;
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . "." . $ext;

    // --- FIX PENTING: absolute path (100% aman) ---
    $basePath = realpath(__DIR__ . '/../uploads/' . $folder);

    if (!$basePath) {
        $error = "Folder upload tidak ditemukan.";
        return false;
    }

    $target = $basePath . "/" . $filename;
    // ------------------------------------------------

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        $error = "Gagal menyimpan file.";
        return false;
    }

    return $filename;
}

// Cek login
function is_logged_in() {
    return isset($_SESSION['login']) && $_SESSION['login'] === true;
}
function set_cookie($name, $value, $seconds = 3) {
    setcookie($name, $value, time() + $seconds, "/");
}

function get_cookie($name) {
    return isset($_COOKIE[$name]) ? $_COOKIE[$name] : null;
}

function delete_cookie($name) {
    setcookie($name, "", time() - 3600, "/");
}

?>
