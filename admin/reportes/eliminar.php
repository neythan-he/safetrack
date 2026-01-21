<?php
include("../verificar_admin.php");
include("../../config/conexion.php");

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = $conexion->prepare("DELETE FROM reportes WHERE id_reporte = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: listar.php");
exit();
