<?php
session_start();
require_once "includes/config.php";
require_once "includes/functions.php";

if (isset($_SESSION['login'])) {
    redirect($_SESSION['role'] == 'admin' ? "admin/dashboard.php" : "user/dashboard.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = e($_POST['nama']);
    $email = e($_POST['email']);
    $username = e($_POST['username']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_error("Format email tidak valid!");
    } else if (strlen($password) < 4) {
        set_error("Password minimal 4 karakter!");
    } else {

        $cek = $conn->prepare("SELECT * FROM users WHERE email=? OR username=? LIMIT 1");
        $cek->bind_param("ss", $email, $username);
        $cek->execute();
        $user = $cek->get_result()->fetch_assoc();

        if ($user) {
            set_error("Email atau username sudah digunakan!");
        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (nama, email, username, password, role)
                                    VALUES (?, ?, ?, ?, 'mahasiswa')");
            $stmt->bind_param("ssss", $nama, $email, $username, $password_hash);

            if ($stmt->execute()) {
                set_success("Registrasi berhasil, silakan login.");
                redirect("login.php");
            } else {
                set_error("Gagal mendaftar. Error: " . $stmt->error);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar BookingLab</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f6ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            width: 380px;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        input {
            width: 100%;
            padding: 11px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            background: #007bff;
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .link {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }
        .alert-danger {
            background: #ffdddd;
            padding: 10px;
            border-left: 4px solid red;
            margin-bottom: 12px;
        }
        .alert-success {
            background: #ddffdd;
            padding: 10px;
            border-left: 4px solid green;
            margin-bottom: 12px;
        }
    </style>

</head>
<body>

<div class="card">
    <h2>Daftar Akun</h2>

    <?php show_flash(); ?>

    <form method="POST">

        <input type="text" name="nama" placeholder="Nama lengkap" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Daftar</button>

        <div class="link">
            Sudah punya akun? <a href="login.php">Login</a>
        </div>
    </form>
</div>

</body>
</html>
