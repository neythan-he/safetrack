<?php
include("../verificar_admin.php");
include("../../config/conexion.php");

$sql = "
SELECT r.*, u.nombre AS usuario, s.nombre_sector
FROM reportes r
LEFT JOIN usuarios u ON r.id_usuario = u.id_usuario
LEFT JOIN sectores s ON r.id_sector = s.id_sector
ORDER BY r.fecha DESC
";
$reportes = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reportes | Admin SafeTrack</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, sans-serif;
}

body.admin-panel {
    background: #f4f6f9;
}

/* ===== LAYOUT ===== */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px;
    height: 100vh;
    background: #0f172a;
    color: #fff;
    padding: 20px;
}

.main-content {
    margin-left: 260px;
    padding: 30px;
}

/* ===== SIDEBAR ===== */
.sidebar-logo {
    text-align: center;
    margin-bottom: 15px;
}

.sidebar-logo img {
    width: 140px;
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 5px;
}

.sidebar p {
    text-align: center;
    font-size: 14px;
    color: #cbd5f5;
    margin-bottom: 15px;
}

.sidebar hr {
    border: none;
    border-top: 1px solid rgba(255,255,255,0.15);
    margin: 15px 0;
}

.sidebar a {
    display: block;
    color: #e5e7eb;
    text-decoration: none;
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 8px;
    transition: 0.3s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #1e293b;
}

.sidebar a:last-child {
    background: #b91c1c;
}

.sidebar a:last-child:hover {
    background: #991b1b;
}

/* ===== HEADER ===== */
.header {
    margin-bottom: 20px;
}

.header h1 {
    font-size: 26px;
    color: #1e293b;
}

.header span {
    color: #64748b;
}

/* ===== PANEL ===== */
.panel {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}

/* ===== TABLE ===== */
.table-wrapper {
    overflow-x: auto;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
}

.admin-table thead {
    background: #1e293b;
    color: #fff;
}

.admin-table th,
.admin-table td {
    padding: 12px;
    text-align: left;
    vertical-align: top;
}

.admin-table tbody tr {
    border-bottom: 1px solid #e5e7eb;
}

.admin-table tbody tr:hover {
    background: #f1f5f9;
}

/* ===== FORM ===== */
select {
    padding: 6px;
    border-radius: 6px;
    border: 1px solid #cbd5f5;
}

/* ===== ACTIONS ===== */
.btn-action.delete {
    background: #dc2626;
    color: #fff;
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
}

.btn-action.delete:hover {
    background: #b91c1c;
}

.estado {
    font-weight: bold;
}
</style>

</head>

<body class="admin-panel">

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="sidebar-logo">
        <img src="../../assets/images/logo_safetrackl.png" alt="SafeTrack">
    </div>

    <h2>SafeTrack</h2>
    <p>Admin: <strong><?= $_SESSION['nombre']; ?></strong></p>

    <hr>

    <a href="../index.php">📊 Dashboard</a>
    <a href="../usuarios/listar.php">👥 Usuarios</a>
    <a href="../sectores/listar.php">📍 Sectores</a>
    <a href="listar.php" class="active">📝 Reportes</a>
    <a href="../emergencias/listar.php">🚨 Emergencias</a>
    <a href="../../auth/logout.php">🚪 Cerrar sesión</a>

</div>

<!-- CONTENT -->
<div class="main-content">

    <div class="header">
        <h1>Gestión de Reportes</h1>
        <span>Revisión y control de reportes ciudadanos</span>
    </div>

    <div class="panel">

        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Sector</th>
                        <th>Tipo</th>
                        <th>Descripción</th>
                        <th>Fecha</th>
                        <th>Calles</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>

                <?php while ($r = mysqli_fetch_assoc($reportes)) { ?>
                    <tr>
                        <td><?= $r['id_reporte'] ?></td>
                        <td><?= htmlspecialchars($r['usuario'] ?? 'Anónimo') ?></td>
                        <td><?= htmlspecialchars($r['nombre_sector'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($r['tipo_incidente']) ?></td>
                        <td><?= htmlspecialchars($r['descripcion']) ?></td>
                        <td>
                            <?= $r['fecha_incidente'] ?? '-' ?><br>
                            <?= $r['hora_incidente'] ?? '' ?>
                        </td>
                        <td><?= htmlspecialchars($r['calles'] ?? '-') ?></td>
                        <td>
                            <form action="cambiar_estado.php" method="POST">
                                <input type="hidden" name="id_reporte" value="<?= $r['id_reporte'] ?>">
                                <select name="estado" onchange="this.form.submit()">
                                    <option value="Pendiente" <?= $r['estado']=='Pendiente'?'selected':'' ?>>
                                        Pendiente
                                    </option>
                                    <option value="Verificado" <?= $r['estado']=='Verificado'?'selected':'' ?>>
                                        Verificado
                                    </option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <a href="eliminar.php?id=<?= $r['id_reporte'] ?>"
                               class="btn-action delete"
                               onclick="return confirm('¿Eliminar este reporte?')">
                               Eliminar
                            </a>
                        </td>
                    </tr>
                <?php } ?>

                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>
