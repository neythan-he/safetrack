<?php
include("../verificar_admin.php");
include("../../config/conexion.php");

$nombre = $_POST['nombre_sector'] ?? null;
$nivel  = $_POST['nivel_peligro'];
$id     = $_POST['id_sector'] ?? null;

if ($id) {
    // Actualizar nivel
    $stmt = $conexion->prepare("UPDATE sectores SET nivel_peligro=? WHERE id_sector=?");
    $stmt->bind_param("ii", $nivel, $id);
    $stmt->execute();
} else {
    // Crear sector
    $stmt = $conexion->prepare("INSERT INTO sectores (nombre_sector, nivel_peligro) VALUES (?,?)");
    $stmt->bind_param("si", $nombre, $nivel);
    $stmt->execute();
}

header("Location: listar.php");
exit();
