<?php
include("../verificar_admin.php");
include("../../config/conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = intval($_POST['id_emergencia']);
    $estado = $_POST['estado'];

    if (!in_array($estado, ['Activa','Atendida'])) {
        header("Location: listar.php");
        exit();
    }

    $stmt = $conexion->prepare(
        "UPDATE emergencias SET estado = ? WHERE id_emergencia = ?"
    );
    $stmt->bind_param("si", $estado, $id);
    $stmt->execute();
}

header("Location: listar.php");
exit();
