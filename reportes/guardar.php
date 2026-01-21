<?php
session_start();
include("../config/conexion.php");

/* ===== VALIDAR SESIÓN ===== */
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../auth/login.php");
    exit();
}

/* ===== RECIBIR DATOS ===== */
$id_usuario  = $_SESSION['id_usuario']; // más seguro
$id_sector   = $_POST['id_sector'] ?? '';
$tipo        = $_POST['tipo_incidente'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$fecha       = $_POST['fecha_incidente'] ?? '';
$hora        = $_POST['hora_incidente'] ?? '';
$calles      = $_POST['calles'] ?? '';

/* ===== VALIDACIÓN ===== */
if (
    empty($id_sector) ||
    empty($tipo) ||
    empty($fecha) ||
    empty($hora) ||
    empty($calles)
) {
    $_SESSION['mensaje'] = "❌ Complete todos los campos obligatorios.";
    $_SESSION['tipo_mensaje'] = "error";
    header("Location: crear.php");
    exit();
}

/* ===== INSERTAR REPORTE ===== */
$insert = mysqli_query($conexion, "
    INSERT INTO reportes (
        id_usuario,
        id_sector,
        tipo_incidente,
        descripcion,
        fecha_incidente,
        hora_incidente,
        calles
    ) VALUES (
        '$id_usuario',
        '$id_sector',
        '$tipo',
        '$descripcion',
        '$fecha',
        '$hora',
        '$calles'
    )
");

/* ===== VERIFICAR INSERT ===== */
if (!$insert) {
    $_SESSION['mensaje'] = "❌ Error al registrar el reporte.";
    $_SESSION['tipo_mensaje'] = "error";
    header("Location: crear.php");
    exit();
}

/* ===== AUMENTAR NIVEL DE PELIGRO ===== */
mysqli_query($conexion, "
    UPDATE sectores
    SET nivel_peligro = nivel_peligro + 1
    WHERE id_sector = '$id_sector'
");

/* ===== ÉXITO ===== */
$_SESSION['mensaje'] = "✅ Reporte enviado correctamente.";
$_SESSION['tipo_mensaje'] = "success";
header("Location: ../dashboard/panel.php");
exit();
