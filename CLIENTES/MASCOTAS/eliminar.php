<?php
include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/conexion.php');
$id = $_GET['id'];
$conn->query("DELETE FROM mascotas WHERE id_mascota=$id");
header("Location: listar.php");
exit;
?>
