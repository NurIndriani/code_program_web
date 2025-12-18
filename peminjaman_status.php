<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/config.php";

$id = $_GET['id'];
$status = $_GET['s'];

$conn->query("UPDATE peminjaman SET status='$status' WHERE id_peminjaman=$id");

set_success("Status berhasil diperbarui.");
redirect("peminjaman.php");
