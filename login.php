<?php
session_start();
require_once "includes/config.php";
require_once "includes/functions.php";

if (isset($_SESSION['login'])) {
    redirect($_SESSION['role'] == 'admin' ? "admin/dashboard.php" : "user/dashboard.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = e($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['role'] = $user['role'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['id_user'] = $user['id_user'];

        redirect($user['role'] == "admin" ? "admin/dashboard.php" : "user/dashboard.php");
    } else {
        set_error("Username atau password salah!");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login BookingLab</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f6ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-card {
            width: 360px;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .login-card h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            background: #007bff;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .link {
            text-align: center;
            margin-top: 10px;
        }
        .alert-danger {
            background: #ffdddd;
            border-left: 4px solid red;
            padding: 8px;
            margin-bottom: 10px;
        }
        .alert-success {
            background: #ddffdd;
            border-left: 4px solid green;
            padding: 8px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h2>Login BookingLab</h2>

    <?php show_flash(); ?>

    <form method="POST">

        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>

        <div class="link">
            Belum punya akun? <a href="register.php">Daftar</a>
        </div>
    </form>
</div>

</body>
</html>
