<?php
session_start();
include("../config/conexion.php");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../auth/login.php");
    exit();
}

/* ===== SECTOR SELECCIONADO (FILTRO) ===== */
$sector_filtro = isset($_GET['sector']) ? $_GET['sector'] : "";

/* ===== LISTA DE SECTORES ===== */
$sectores = mysqli_query($conexion, "SELECT id_sector, nombre_sector FROM sectores");

/* ===== CONSULTA PARA COMENTARIOS ===== */
$sql_reportes = "
    SELECT 
        r.tipo_incidente,
        r.descripcion,
        r.fecha_incidente,
        r.hora_incidente,
        r.calles,
        s.nombre_sector
    FROM reportes r
    INNER JOIN sectores s ON r.id_sector = s.id_sector
";

if (!empty($sector_filtro)) {
    $sql_reportes .= " WHERE r.id_sector = '$sector_filtro'";
}

$sql_reportes .= " ORDER BY r.fecha_incidente DESC, r.hora_incidente DESC LIMIT 20";

$reportes = mysqli_query($conexion, $sql_reportes);

/* ===== CONSULTA PARA GRAFICO ===== */
$grafico = mysqli_query($conexion, "
    SELECT s.nombre_sector, COUNT(r.id_reporte) AS total
    FROM sectores s
    LEFT JOIN reportes r ON s.id_sector = r.id_sector
    GROUP BY s.id_sector
");

$labels = [];
$data = [];

while ($g = mysqli_fetch_assoc($grafico)) {
    $labels[] = $g['nombre_sector'];
    $data[] = $g['total'];
}

/* ===== CONSULTA PARA RUTAS INSEGURAS ===== */
$rutas = mysqli_query($conexion, "
    SELECT calles, COUNT(*) AS total
    FROM reportes
    GROUP BY calles
    HAVING total >= 2
    ORDER BY total DESC
    LIMIT 10
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes y Estadísticas | SafeTrack</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../assets/css/estilos.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<!-- ===== HEADER ===== -->
<div class="header">
    <a href="panel.php" class="logo">
        <img src="../assets/images/logo_safetrackl.png" alt="Safetrack Logo">
    </a>
    <span>Hola, <strong><?php echo $_SESSION['nombre']; ?></strong></span>
</div>

<div class="app-layout">

    <!-- ===== SIDEBAR ===== -->
    <div class="sidebar">
        <h3>Menú Principal</h3>
        <a href="panel.php">Inicio</a>
        <a href="../reportes/crear.php">Reportar incidente</a>
        <a href="../emergencias/activar.php" class="emergencia-btn">Emergencia</a>

        <h3 style="margin-top: 2rem;">Cuenta</h3>
        <a href="../perfil/perfil.php">Mi perfil</a>
        <a href="../dashboard/reportes_dashboard.php" class="active">Reportes y estadísticas</a>
        <a href="../auth/logout.php" class="logout-btn">Cerrar sesión</a>
    </div>

    <!-- ===== MAIN ===== -->
    <div class="main-content">

        <!-- ===== GRAFICO ===== -->
        <div class="panel">
            <h3>📊 Distribución de reportes por sector</h3>
            <canvas id="graficoSectores" style="max-width: 500px; margin: auto;"></canvas>
        </div>

        <!-- ===== FILTRO ===== -->
        <div class="panel">
            <h3>🔎 Filtrar reportes por sector</h3>

            <form method="GET" style="max-width: 300px;">
                <select name="sector" onchange="this.form.submit()">
                    <option value="">Todos los sectores</option>
                    <?php while ($s = mysqli_fetch_assoc($sectores)) { ?>
                        <option value="<?php echo $s['id_sector']; ?>"
                            <?php if ($sector_filtro == $s['id_sector']) echo "selected"; ?>>
                            <?php echo $s['nombre_sector']; ?>
                        </option>
                    <?php } ?>
                </select>
            </form>
        </div>

        <!-- ===== COMENTARIOS ===== -->
        <div class="panel">
            <h3>💬 Reportes recientes</h3>

            <?php if (mysqli_num_rows($reportes) == 0) { ?>
                <p style="color: var(--text-muted);">No hay reportes para este sector.</p>
            <?php } ?>

            <?php while ($r = mysqli_fetch_assoc($reportes)) { ?>
                <div style="
                    background: #f8fafc;
                    border: 1px solid var(--border);
                    border-radius: 10px;
                    padding: 1rem;
                    margin-bottom: 1rem;
                ">
                    <div style="font-size: 0.85rem; color: var(--text-muted);">
                        📍 <strong>Sector:</strong> <?php echo $r['nombre_sector']; ?>
                    </div>

                    <div style="font-size: 0.85rem; color: var(--text-muted);">
                        🗓 <?php echo $r['fecha_incidente']; ?> | ⏰ <?php echo $r['hora_incidente']; ?>
                    </div>

                    <div style="margin-top: 0.5rem; font-weight: 600; color: var(--primary);">
                        <?php echo $r['tipo_incidente']; ?>
                    </div>

                    <div style="font-size: 0.85rem;">
                        📌 <?php echo $r['calles']; ?>
                    </div>

                    <p style="margin-top: 0.5rem; font-size: 0.9rem;">
                        <?php echo nl2br($r['descripcion']); ?>
                    </p>
                </div>
            <?php } ?>
        </div>

        <!-- ===== RUTAS INSEGURAS ===== -->
        <div class="panel">
            <h3>🚧 Rutas o calles menos seguras</h3>

            <table class="tabla-reportes">
                <thead>
                    <tr>
                        <th>Calle / Ruta</th>
                        <th>Reportes</th>
                        <th>Nivel de riesgo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($ruta = mysqli_fetch_assoc($rutas)) {
                        $riesgo = ($ruta['total'] >= 4) ? "Alto" : "Medio";
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($ruta['calles']); ?></td>
                        <td><?php echo $ruta['total']; ?></td>
                        <td>
                            <span class="badge <?php echo strtolower($riesgo); ?>">
                                <?php echo $riesgo; ?>
                            </span>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
new Chart(document.getElementById('graficoSectores'), {
    type: 'pie',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            data: <?php echo json_encode($data); ?>,
            backgroundColor: [
                '#3b82f6','#22c55e','#f97316','#ef4444','#a855f7','#14b8a6'
            ]
        }]
    }
});
</script>

</body>
</html>
