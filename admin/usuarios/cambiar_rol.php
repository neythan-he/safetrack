<?php
include("../verificar_admin.php");
include("../../config/conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_usuario = intval($_POST['id_usuario']);
    $rol = $_POST['rol'];

    // No permitir cambiar tu propio rol
    if ($id_usuario == $_SESSION['id_usuario']) {
        header("Location: listar.php");
        exit();
    }

    // Validar rol permitido
    if (!in_array($rol, ['admin', 'usuario'])) {
        header("Location: listar.php");
        exit();
    }

    $stmt = $conexion->prepare("UPDATE usuarios SET rol = ? WHERE id_usuario = ?");
    $stmt->bind_param("si", $rol, $id_usuario);
    $stmt->execute();
}

header("Location: listar.php");
exit();
