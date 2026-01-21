<?php
include("verificar_admin.php");
include("../config/conexion.php");

/* =========================
   ESTADÍSTICAS GENERALES
========================= */
$totalUsuarios = mysqli_fetch_assoc(
    mysqli_query($conexion, "SELECT COUNT(*) total FROM usuarios")
)['total'];

$totalReportes = mysqli_fetch_assoc(
    mysqli_query($conexion, "SELECT COUNT(*) total FROM reportes")
)['total'];

$emergenciasActivas = mysqli_fetch_assoc(
    mysqli_query($conexion, "SELECT COUNT(*) total FROM emergencias WHERE estado = 'Activa'")
)['total'];

$reportesEstado = mysqli_query($conexion, "
    SELECT estado, COUNT(*) total
    FROM reportes
    GROUP BY estado
");

$emergenciasEstado = mysqli_query($conexion, "
    SELECT estado, COUNT(*) total
    FROM emergencias
    GROUP BY estado
");

$reportesSector = mysqli_query($conexion, "
    SELECT s.nombre_sector, COUNT(r.id_reporte) total
    FROM sectores s
    LEFT JOIN reportes r ON s.id_sector = r.id_sector
    GROUP BY s.id_sector
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Administrador | SafeTrack</title>

<style>
/* ===============================
   VARIABLES
================================ */
:root {
    --primary: #2563eb;
    --dark: #020617;
    --bg: #f1f5f9;
    --border: #e5e7eb;
    --text-muted: #64748b;
}

/* ===============================
   RESET
================================ */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', system-ui, sans-serif;
}

/* ===============================
   BODY
================================ */
body.admin-panel {
    background: var(--bg);
    display: flex;
    min-height: 100vh;
}

/* ===============================
   SIDEBAR
================================ */
.sidebar {
    width: 260px;
    background: linear-gradient(180deg, #020617, #0f172a);
    color: #e5e7eb;
    padding: 2rem 1.5rem;
}

.sidebar h2 {
    font-size: 1.4rem;
    margin-bottom: .3rem;
}

.sidebar p {
    font-size: .9rem;
    color: #c7d2fe;
}

.sidebar hr {
    margin: 1.2rem 0;
    border: none;
    border-top: 1px solid rgba(255,255,255,.15);
}

.sidebar a {
    display: block;
    padding: .7rem 1rem;
    border-radius: 12px;
    color: #e2e8f0;
    text-decoration: none;
    margin-bottom: .4rem;
    transition: all .2s ease;
    font-weight: 500;
}

.sidebar a:hover {
    background: rgba(255,255,255,.08);
}

.sidebar a.active {
    background: linear-gradient(135deg, #2563eb, #1e40af);
    box-shadow: 0 8px 20px rgba(37,99,235,.35);
}

/* ===============================
   MAIN CONTENT
================================ */
.main-content {
    flex: 1;
    padding: 2.5rem;
}

/* ===============================
   HEADER
================================ */
.header {
    margin-bottom: 2.5rem;
}

.header h1 {
    font-size: 2rem;
    color: #020617;
}

.header span {
    color: var(--text-muted);
    font-size: .95rem;
}

/* ===============================
   KPI CARDS
================================ */
.admin-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.75rem;
    margin-bottom: 2.5rem;
}

.stat-card {
    background: white;
    padding: 1.8rem;
    border-radius: 20px;
    border: 1px solid var(--border);
    box-shadow: 0 12px 30px rgba(0,0,0,.06);
    position: relative;
    overflow: hidden;
}

.stat-card::after {
    content: "";
    position: absolute;
    right: -50px;
    bottom: -50px;
    width: 200px;
    height: 200px;
    background: rgba(37,99,235,.08);
    border-radius: 50%;
}

.stat-card h4 {
    font-size: .8rem;
    text-transform: uppercase;
    letter-spacing: .08em;
    color: var(--text-muted);
    margin-bottom: .6rem;
}

.stat-card span {
    font-size: 2.5rem;
    font-weight: 800;
    color: var(--primary);
}

.stat-card.danger span {
    color: #dc2626;
}

.stat-card.warning span {
    color: #f59e0b;
}

/* ===============================
   PANEL
================================ */
.panel {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    border: 1px solid var(--border);
    box-shadow: 0 10px 35px rgba(0,0,0,.06);
}

.panel h2 {
    margin-bottom: 1.5rem;
}

/* ===============================
   LISTAS
================================ */
.panel ul {
    list-style: none;
}

.panel li {
    padding: .4rem 0;
    color: #334155;
}

/* ===============================
   RESPONSIVE
================================ */
@media (max-width: 900px) {
    .sidebar {
        display: none;
    }
    .main-content {
        padding: 1.5rem;
    }
}

/* ===============================
   LOGO SIDEBAR ADMIN
================================ */
.sidebar-logo {
    display: flex;
    justify-content: center;
    margin-bottom: 1.2rem;
}

.sidebar-logo img {
    max-width: 140px;
    height: auto;
    filter: drop-shadow(0 6px 14px rgba(0,0,0,.45));
}

</style>
</head>

<body class="admin-panel">

<!-- SIDEBAR -->
<aside class="sidebar">

    <!-- LOGO -->
    <div class="sidebar-logo">
        <img src="../assets/images/logo_safetrackl.png" alt="SafeTrack Logo">
    </div>

    <p>Admin: <strong><?= $_SESSION['nombre']; ?></strong></p>
    <hr>

    <a href="index.php" class="active">📊 Dashboard</a>
    <a href="usuarios/listar.php">👥 Usuarios</a>
    <a href="sectores/listar.php">📍 Sectores</a>
    <a href="reportes/listar.php">📝 Reportes</a>
    <a href="emergencias/listar.php">🚨 Emergencias</a>
    <a href="../auth/logout.php">🚪 Cerrar sesión</a>
</aside>

<!-- MAIN -->
<main class="main-content">

<header class="header">
    <h1>Panel de Administración</h1>
    <span>Resumen general del sistema SafeTrack</span>
</header>

<section class="admin-stats">
    <div class="stat-card">
        <h4>Usuarios registrados</h4>
        <span><?= $totalUsuarios; ?></span>
    </div>

    <div class="stat-card">
        <h4>Reportes ciudadanos</h4>
        <span><?= $totalReportes; ?></span>
    </div>

    <div class="stat-card danger">
        <h4>Emergencias activas</h4>
        <span><?= $emergenciasActivas; ?></span>
    </div>
</section>

<section class="panel">
    <h2>📈 Estadísticas del sistema</h2>

    <div class="admin-stats">

        <div class="stat-card">
            <h4>Reportes por estado</h4>
            <ul>
                <?php while ($r = mysqli_fetch_assoc($reportesEstado)) { ?>
                    <li><?= $r['estado']; ?>:
                        <strong><?= $r['total']; ?></strong>
                    </li>
                <?php } ?>
            </ul>
        </div>

        <div class="stat-card warning">
            <h4>Emergencias por estado</h4>
            <ul>
                <?php while ($e = mysqli_fetch_assoc($emergenciasEstado)) { ?>
                    <li><?= $e['estado']; ?>:
                        <strong><?= $e['total']; ?></strong>
                    </li>
                <?php } ?>
            </ul>
        </div>

        <div class="stat-card">
            <h4>Reportes por sector</h4>
            <ul>
                <?php while ($s = mysqli_fetch_assoc($reportesSector)) { ?>
                    <li><?= $s['nombre_sector']; ?>:
                        <strong><?= $s['total']; ?></strong>
                    </li>
                <?php } ?>
            </ul>
        </div>

    </div>
</section>

</main>

</body>
</html>
