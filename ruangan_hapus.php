<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/config.php";
require_once "../includes/functions.php";

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM ruangan WHERE id_ruangan=?");
$stmt->bind_param("i", $id);
$stmt->execute();

set_cookie("delete_success", "Ruangan berhasil dihapus!", 5);

redirect("ruangan.php");
?>
