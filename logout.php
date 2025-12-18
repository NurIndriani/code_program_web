<?php
session_start();

// Hapus semua session
session_unset();
session_destroy();

// Hapus cookie remember me
setcookie("remember_username", "", time() - 3600, "/");
setcookie("remember_role", "", time() - 3600, "/");
setcookie("remember_id", "", time() - 3600, "/");

// Setelah logout, arahkan ke login
header("Location: login.php");
exit;
