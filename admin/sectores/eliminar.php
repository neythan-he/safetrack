<?php
include("../verificar_admin.php");
include("../../config/conexion.php");

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit();
}

$id = intval($_GET['id']);

// ⚠️ Recomendación: verificar si hay usuarios o reportes ligados
$stmt = $conexion->prepare("DELETE FROM sectores WHERE id_sector = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: listar.php");
exit();
