<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/config.php";
require_once "../includes/functions.php";

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM alat WHERE id_alat=?");
$stmt->bind_param("i", $id);
$stmt->execute();

set_cookie("delete_success", "Alat berhasil dihapus!", 5);

redirect("alat.php");
?>
