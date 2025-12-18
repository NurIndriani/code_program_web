<?php
// Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Konfigurasi database
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "db_bookinglab";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_errno) {
    die("Gagal terhubung ke database: " . $conn->connect_error);
}

// charset
$conn->set_charset("utf8mb4");

// ====================================
// AUTO UPDATE STATUS (dipanggil otomatis)
// ====================================
require_once __DIR__ . "/auto_update_status.php";
