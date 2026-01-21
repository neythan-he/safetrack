<?php
include("../config/conexion.php");

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$id_sector = $_POST['id_sector'];

mysqli_query($conexion, "
INSERT INTO usuarios (nombre, correo, password, id_sector)
VALUES ('$nombre', '$correo', '$password', '$id_sector')
");

header("Location: ../dashboard/panel.php");
?>
