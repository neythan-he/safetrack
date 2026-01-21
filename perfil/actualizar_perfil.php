<?php
session_start();
include("../config/conexion.php");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$password = $_POST['password'];
$password_confirm = $_POST['password_confirm'];

/* VALIDACIÓN DE CONTRASEÑA */
if (!empty($password) || !empty($password_confirm)) {

    if ($password !== $password_confirm) {
        echo "<h2>Error al actualizar</h2>";
        echo "<p>Las contraseñas no coinciden.</p>";
        echo "<a href='perfil.php'>Volver</a>";
        exit();
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($conexion, "
        UPDATE usuarios
        SET nombre = '$nombre',
            correo = '$correo',
            password = '$password_hash'
        WHERE id_usuario = '$id_usuario'
    ");

} else {

    mysqli_query($conexion, "
        UPDATE usuarios
        SET nombre = '$nombre',
            correo = '$correo'
        WHERE id_usuario = '$id_usuario'
    ");
}

/* ACTUALIZAR NOMBRE EN SESIÓN */
$_SESSION['nombre'] = $nombre;

header("Location: ../dashboard/panel.php");
exit();
