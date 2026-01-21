<?php
session_start();
include("../config/conexion.php");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

$consulta = mysqli_query(
    $conexion,
    "SELECT nombre, correo FROM usuarios WHERE id_usuario = '$id_usuario'"
);

$usuario = mysqli_fetch_assoc($consulta);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil | SafeTrack</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<!-- ===== HEADER ===== -->
<div class="header">
    <a href="../dashboard/panel.php" class="logo">
        <img src="../assets/images/logo_safetrackl.png" alt="Safetrack Logo">
    </a>
    <span>Hola, <strong><?php echo $_SESSION['nombre']; ?></strong></span>
</div>

<div class="app-layout">

    <!-- ===== SIDEBAR ===== -->
    <div class="sidebar">
        <h3>Menú Principal</h3>
        <a href="../dashboard/panel.php">Inicio</a>
        <a href="../reportes/crear.php">Reportar incidente</a>
        <a href="../emergencias/activar.php" class="emergencia-btn">Emergencia</a>

        <h3 style="margin-top: 2rem;">Cuenta</h3>
        <a href="perfil.php" class="active">Mi perfil</a>
        <a href="../dashboard/reportes_dashboard.php">Reportes y estadísticas</a>
        <a href="../auth/logout.php">Cerrar sesión</a>
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="main-content">
        <div class="panel">
            <h2>Mi Perfil</h2>
            <p class="subtitle" style="color: var(--text-muted); margin-bottom: 2rem;">
                Actualiza tu información personal o cambia tu contraseña.
            </p>

            <form action="actualizar_perfil.php" method="POST">

                <div class="form-group">
                    <label>Nombre</label>
                    <input
                        type="text"
                        name="nombre"
                        value="<?php echo $usuario['nombre']; ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Correo electrónico</label>
                    <input
                        type="email"
                        name="correo"
                        value="<?php echo $usuario['correo']; ?>"
                        required
                    >
                </div>

                <hr style="margin: 2rem 0; border-color: var(--border);">

                <div class="form-group">
                    <label>Nueva contraseña</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Nueva contraseña"
                    >
                </div>

                <div class="form-group">
                    <label>Confirmar nueva contraseña</label>
                    <input
                        type="password"
                        name="password_confirm"
                        placeholder="Repite la nueva contraseña"
                    >
                </div>

                <button type="submit" class="btn-primary" style="width: 100%;">
                    Guardar cambios
                </button>
            </form>
        </div>
    </div>

</div>

</body>
</html>
