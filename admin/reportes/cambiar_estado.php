<?php
include("../verificar_admin.php");
include("../../config/conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = intval($_POST['id_reporte']);
    $estado = $_POST['estado'];

    // Validar estados permitidos
    if (!in_array($estado, ['Pendiente', 'Verificado'])) {
        header("Location: listar.php");
        exit();
    }

    $stmt = $conexion->prepare(
        "UPDATE reportes SET estado = ? WHERE id_reporte = ?"
    );
    $stmt->bind_param("si", $estado, $id);
    $stmt->execute();
}

header("Location: listar.php");
exit();
