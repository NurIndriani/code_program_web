<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/config.php";

$id = $_POST['id'];
$status = $_POST['status'];

$query = $conn->prepare("UPDATE peminjaman SET status = ? WHERE id = ?");
$query->bind_param("si", $status, $id);

if ($query->execute()) {
    header("Location: peminjaman.php?success=1");
} else {
    echo "Gagal update status!";
}
