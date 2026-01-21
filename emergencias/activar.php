<?php
session_start();
include("../config/conexion.php");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$id_sector = $_SESSION['id_sector'];

mysqli_query($conexion, "
INSERT INTO emergencias (id_usuario, id_sector)
VALUES ('$id_usuario', '$id_sector')
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergencia Activada - Safetrack</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

    <!-- STICKY HEADER -->
    <div class="header">
        <a href="../dashboard/panel.php" class="logo">
            <img src="../assets/images/logo_safetrackl.png" alt="Safetrack Logo">
        </a>
        <span>Hola, <strong><?php echo $_SESSION['nombre']; ?></strong></span>
    </div>

    <div class="app-layout">
        <!-- SIDEBAR -->
        <div class="sidebar">
            <h3>Menú Principal</h3>
            <a href="../dashboard/panel.php">Inicio</a>
            <a href="../reportes/crear.php">Reportar incidente</a>
            <a href="activar.php" class="active emergencia-btn">Emergencia</a>
            
            <h3 style="margin-top: 2rem;">Cuenta</h3>
            <a href="../perfil/perfil.php">Mi perfil</a>
            <a href="../dashboard/reportes_dashboard.php">Reportes y estadísticas</a>
            <a href="../auth/logout.php">Cerrar sesión</a>
        </div>

        <!-- MAIN CONTENT -->
        <div class="main-content">
            <div class="content-wrapper">
                <div class="panel" style="border-top: 8px solid #ef4444; text-align: center; padding: 3rem;">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">🚨</div>
                    <h2 style="color: #ef4444;">Emergencia Activada</h2>
                    <p class="subtitle" style="font-size: 1.1rem; margin-bottom: 2rem;">
                        Se ha enviado una notificación inmediata a los usuarios cercanos y a las autoridades correspondientes de tu sector.
                    </p>

                    <div style="background: #fef2f2; border: 1px solid #fee2e2; padding: 1.5rem; border-radius: 12px; margin-bottom: 2.5rem;">
                        <p style="color: #991b1b; font-weight: 500;">Mantén la calma y busca un lugar seguro. La ayuda está en camino.</p>
                    </div>

                    <a href="../dashboard/panel.php" class="btn-primary" style="text-decoration: none; display: inline-block;">
                        Volver al Panel Principal
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>

