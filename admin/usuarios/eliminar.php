<?php
include("../verificar_admin.php");
include("../../config/conexion.php");

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit();
}

$id_usuario = intval($_GET['id']);

// No permitir eliminarse a sí mismo
if ($id_usuario == $_SESSION['id_usuario']) {
    header("Location: listar.php");
    exit();
}

// Verificar que el usuario NO sea admin
$stmt = $conexion->prepare("SELECT rol FROM usuarios WHERE id_usuario = ?");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($usuario = $resultado->fetch_assoc()) {

    if ($usuario['rol'] === 'admin') {
        header("Location: listar.php");
        exit();
    }

    // Eliminar usuario
    $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
}

header("Location: listar.php");
exit();
