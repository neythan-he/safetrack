<?php
session_start();
include("../config/conexion.php");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../auth/login.php");
    exit();
}

/* ===== OBTENER SECTORES ===== */
$sectores = [];
$consultaSectores = mysqli_query($conexion, "SELECT id_sector, nombre_sector FROM sectores");
while ($row = mysqli_fetch_assoc($consultaSectores)) {
    $sectores[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportar Incidente | Safetrack</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../assets/css/estilos.css">

    <!-- Leaflet -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    />

    <!-- 🔴 ESTILO CLAVE PARA QUE EL MAPA APAREZCA -->
    <style>
        #map-report {
            height: 320px;
            width: 100%;
            border-radius: 10px;
            border: 1px solid var(--border);
            margin-top: 0.75rem;
        }
    </style>
</head>
<body>

<!-- ===== HEADER ===== -->
<div class="header">
    <a href="../dashboard/panel.php" class="logo">
        <img src="../assets/images/logo_safetrackl.png" alt="Safetrack" style="height: 36px;">
    </a>
    <span>Hola, <strong><?php echo $_SESSION['nombre']; ?></strong></span>
</div>

<div class="app-layout">

    <!-- ===== SIDEBAR ===== -->
    <div class="sidebar">
        <h3>Menú Principal</h3>
        <a href="../dashboard/panel.php">Inicio</a>
        <a href="crear.php" class="active">Reportar incidente</a>
        <a href="../emergencias/activar.php" class="emergencia-btn">Emergencia</a>

        <h3 style="margin-top: 2rem;">Cuenta</h3>
        <a href="../perfil/perfil.php">Mi perfil</a>
        <a href="../dashboard/reportes_dashboard.php">Reportes y estadísticas</a>
        <a href="../auth/logout.php">Cerrar sesión</a>
    </div>

    <!-- ===== CONTENIDO ===== -->
    <div class="main-content">
        <div class="panel">

            <h2>Reportar Incidente</h2>
            <p class="subtitle">
                Registra un evento para contribuir a la seguridad de tu sector.
            </p>

            <form action="guardar.php" method="POST">

                <!-- USUARIO -->
                <input type="hidden" name="id_usuario" value="<?php echo $_SESSION['id_usuario']; ?>">

                <!-- FECHA / HORA -->
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div class="form-group">
                        <label>Fecha</label>
                        <input type="date" name="fecha_incidente" required>
                    </div>
                    <div class="form-group">
                        <label>Hora</label>
                        <input type="time" name="hora_incidente" required>
                    </div>
                </div>

                <!-- SECTOR -->
                <div class="form-group">
                    <label>Sector</label>
                    <select name="id_sector" required>
                        <option value="">Seleccione un sector</option>
                        <?php foreach ($sectores as $sector): ?>
                            <option value="<?= $sector['id_sector'] ?>">
                                <?= $sector['nombre_sector'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- UBICACIÓN -->
                <div class="form-group">
                    <label>Calles o intersección</label>

                    <div style="display:flex;gap:.5rem;">
                        <input
                            type="text"
                            id="calles"
                            name="calles"
                            placeholder="Ej: 9 de Octubre y García Moreno"
                            autocomplete="off"
                            style="flex:1"
                        >
                        <button type="button" id="btn-buscar" class="btn-primary">🔍</button>
                    </div>

                    <!-- MAPA -->
                    <div id="map-report"></div>

                    <small style="color:var(--text-muted);">
                        Puedes buscar una dirección o marcar directamente en el mapa.
                    </small>
                </div>

                <!-- TIPO -->
                <div class="form-group">
                    <label>Tipo de incidente</label>
                    <input type="text" name="tipo_incidente" required>
                </div>

                <!-- DESCRIPCIÓN -->
                <div class="form-group">
                    <label>Descripción</label>
                    <textarea name="descripcion"></textarea>
                </div>

                <!-- COORDENADAS -->
                <input type="hidden" name="latitud" id="latitud">
                <input type="hidden" name="longitud" id="longitud">

                <button class="btn-primary" style="width:100%">Enviar Reporte</button>
            </form>

        </div>
    </div>
</div>

<!-- ===== LEAFLET JS ===== -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const map = L.map('map-report').setView([-2.1894, -79.8891], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19
    }).addTo(map);

    let marker = L.marker([-2.1894, -79.8891], { draggable: true }).addTo(map);

    function saveCoords(latlng) {
        document.getElementById('latitud').value = latlng.lat;
        document.getElementById('longitud').value = latlng.lng;
    }

    saveCoords(marker.getLatLng());

    marker.on('dragend', () => saveCoords(marker.getLatLng()));

    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        saveCoords(e.latlng);
    });

    /* 🔑 FIX CRÍTICO: recalcula tamaño */
    setTimeout(() => {
        map.invalidateSize();
    }, 300);
});
</script>

</body>
</html>
