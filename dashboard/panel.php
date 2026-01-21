<?php
session_start();
include("../config/conexion.php");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id_sector = $_SESSION['id_sector'];

/* ===============================
   SECTOR DEL USUARIO
   =============================== */
$consulta_sector = mysqli_query(
    $conexion,
    "SELECT nombre_sector FROM sectores WHERE id_sector = '$id_sector'"
);

$sector = mysqli_fetch_assoc($consulta_sector);
$nombre_sector = $sector['nombre_sector'];

/* ===============================
   DATOS PARA EL GRÁFICO
   =============================== */
$sectores = [];
$totales = [];

$consulta_grafico = mysqli_query($conexion, "
    SELECT s.nombre_sector, COUNT(r.id_reporte) AS total
    FROM sectores s
    LEFT JOIN reportes r ON s.id_sector = r.id_sector
    GROUP BY s.id_sector
");

while ($row = mysqli_fetch_assoc($consulta_grafico)) {
    $sectores[] = $row['nombre_sector'];
    $totales[] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel | SafeTrack</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../assets/css/estilos.css">

    <!-- Leaflet CSS -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        crossorigin=""
    />

    <!-- Chart.js -->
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
        <a href="panel.php" class="active">Inicio</a>
        <a href="../reportes/crear.php">Reportar incidente</a>
        <a href="../emergencias/activar.php" class="emergencia-btn">Emergencia</a>

        <h3 style="margin-top: 2rem;">Cuenta</h3>
        <a href="../perfil/perfil.php">Mi perfil</a>
        <a href="../dashboard/reportes_dashboard.php">Reportes y estadísticas</a>
        <a href="../auth/logout.php">Cerrar sesión</a>
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="main-content">

        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="alert <?= $_SESSION['tipo_mensaje']; ?>">
                <?= $_SESSION['mensaje']; ?>
            </div>
            <?php
                unset($_SESSION['mensaje']);
                unset($_SESSION['tipo_mensaje']);
            ?>
        <?php endif; ?>


        <!-- INFO -->
        <div class="panel">
            <h2>Panel Principal</h2>
            <p>
                Bienvenido a SafeTrack. Desde aquí puedes gestionar reportes,
                emergencias y visualizar información clave de tu sector.
            </p>

            <div style="
                margin-top: 1rem;
                padding: 1rem;
                background: #f1f5f9;
                border-radius: 8px;
                border-left: 4px solid var(--primary);
                color: #1f2937;
            ">
                <strong>Sector asignado:</strong> <?php echo $nombre_sector; ?>
            </div>
        </div>

        <!-- MAPA -->
        <div class="panel">
            <h3>Mapa de seguridad - Guayaquil</h3>
            <p class="subtitle" style="color: var(--text-muted); margin-bottom: 1.5rem;">
                Visualiza rutas seguras y eventos reportados en tiempo real.
            </p>

            <div id="map" class="map-container"></div>
        </div>

        <!-- DASHBOARD -->
        <div class="panel">
            <h3>Reportes por sector</h3>
            <p class="subtitle" style="color: var(--text-muted); margin-bottom: 1.5rem;">
                Cantidad total de incidentes registrados en cada sector.
            </p>

            <canvas id="graficoSectores" height="120"></canvas>
        </div>

    </div>
</div>

<!-- ===== LEAFLET JS ===== -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    const map = L.map('map').setView([-2.1894, -79.8891], 13);
    let userMarker;
    let accuracyCircle;

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19
    }).addTo(map);

    function onLocationFound(e) {
        const radius = e.accuracy / 2;

        if (userMarker) map.removeLayer(userMarker);
        if (accuracyCircle) map.removeLayer(accuracyCircle);

        userMarker = L.marker(e.latlng, { draggable: true })
            .addTo(map)
            .bindPopup("<b>Tu ubicación</b>")
            .openPopup();

        accuracyCircle = L.circle(e.latlng, radius).addTo(map);
        map.setView(e.latlng, 17);
    }

    function onLocationError() {
        L.marker([-2.1894, -79.8891])
            .addTo(map)
            .bindPopup("<b>Guayaquil</b>")
            .openPopup();
    }

    map.on('locationfound', onLocationFound);
    map.on('locationerror', onLocationError);

    map.locate({ enableHighAccuracy: true });
</script>

<!-- ===== CHART ===== -->
<script>
    const ctx = document.getElementById('graficoSectores').getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($sectores); ?>,
            datasets: [{
                label: 'Reportes',
                data: <?php echo json_encode($totales); ?>,
                backgroundColor: [
                    '#3b82f6', // azul
                    '#22c55e', // verde
                    '#f97316', // naranja
                    '#ef4444', // rojo
                    '#a855f7', // morado
                    '#14b8a6', // turquesa
                    '#64748b', // gris
                    '#eab308'  // amarillo
                ],
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
</script>

</body>
</html>
