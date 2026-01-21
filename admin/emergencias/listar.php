<?php
include("../verificar_admin.php");
include("../../config/conexion.php");

$sql = "
SELECT e.*, u.nombre AS usuario, s.nombre_sector
FROM emergencias e
LEFT JOIN usuarios u ON e.id_usuario = u.id_usuario
LEFT JOIN sectores s ON e.id_sector = s.id_sector
ORDER BY e.fecha DESC
";
$emergencias = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Emergencias | Admin SafeTrack</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',system-ui,sans-serif;
}

body{
    background:#f1f5f9;
}

/* ===== LAYOUT ===== */
.admin-layout{
    display:flex;
    min-height:100vh;
}

/* ===== SIDEBAR ===== */
.admin-sidebar{
    width:260px;
    background:#020617;
    color:#e5e7eb;
    padding:1.5rem 1rem;
}

.admin-sidebar .logo{
    display:flex;
    flex-direction:column;
    align-items:center;
    margin-bottom:1.5rem;
}

.admin-sidebar .logo img{
    width:140px;
    margin-bottom:.5rem;
}

.admin-sidebar .admin-user{
    font-size:.85rem;
    color:#c7d2fe;
}

.admin-sidebar nav a{
    display:flex;
    gap:.6rem;
    align-items:center;
    padding:.75rem 1rem;
    margin-bottom:.35rem;
    border-radius:10px;
    text-decoration:none;
    color:#cbd5f5;
    font-weight:500;
    transition:.2s;
}

.admin-sidebar nav a:hover{
    background:rgba(239,68,68,.15);
    color:white;
}

.admin-sidebar nav a.active{
    background:#dc2626;
    color:white;
}

.admin-sidebar nav a.logout{
    color:#fecaca;
}

.admin-sidebar nav a.logout:hover{
    background:rgba(239,68,68,.25);
}

/* ===== CONTENT ===== */
.admin-content{
    flex:1;
    padding:2.5rem;
}

.admin-header h1{
    margin:0;
    font-size:1.9rem;
    color:#020617;
}

.admin-header p{
    margin-top:.3rem;
    color:#64748b;
}

/* ===== PANEL ===== */
.panel{
    margin-top:1.5rem;
    background:white;
    border-radius:16px;
    padding:1.5rem;
    box-shadow:0 10px 25px rgba(0,0,0,.05);
    border:1px solid #e5e7eb;
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#991b1b;
    color:white;
    padding:.9rem;
    font-size:.85rem;
    text-align:left;
}

td{
    padding:.85rem;
    border-bottom:1px solid #e5e7eb;
}

tr:hover{
    background:#fef2f2;
}

/* ===== SELECT ===== */
select{
    padding:.45rem .6rem;
    border-radius:8px;
    border:1px solid #cbd5e1;
}

/* ===== BUTTONS ===== */
.btn-delete{
    background:rgba(220,38,38,.15);
    color:#b91c1c;
    padding:.45rem .8rem;
    border-radius:8px;
    font-size:.8rem;
    font-weight:600;
    text-decoration:none;
}

.btn-delete:hover{
    background:rgba(220,38,38,.3);
}

/* ===== RESPONSIVE ===== */
@media (max-width:900px){
    .admin-sidebar{
        display:none;
    }
    .admin-content{
        padding:1.5rem;
    }
}
</style>

</head>
<body>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="logo">
            <img src="../../assets/images/logo_safetrackl.png" alt="SafeTrack">
            <span class="admin-user">
                Admin: <?= htmlspecialchars($_SESSION['nombre']) ?>
            </span>
        </div>

        <nav>
            <a href="../index.php">📊 Dashboard</a>
            <a href="../usuarios/listar.php">👥 Usuarios</a>
            <a href="../sectores/listar.php">📍 Sectores</a>
            <a href="../reportes/listar.php">📝 Reportes</a>
            <a href="listar.php" class="active">🚨 Emergencias</a>
            <a href="../../auth/logout.php" class="logout">🚪 Cerrar sesión</a>
        </nav>
    </aside>

    <!-- CONTENT -->
    <main class="admin-content">

        <div class="admin-header">
            <h1>🚨 Emergencias</h1>
            <p>Alertas enviadas por los usuarios</p>
        </div>

        <div class="panel">

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Sector</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>

                <?php while ($e = mysqli_fetch_assoc($emergencias)) { ?>
                    <tr>
                        <td><?= $e['id_emergencia'] ?></td>
                        <td><?= htmlspecialchars($e['usuario'] ?? 'Anónimo') ?></td>
                        <td><?= htmlspecialchars($e['nombre_sector'] ?? '-') ?></td>
                        <td><?= $e['fecha'] ?></td>
                        <td>
                            <form action="cambiar_estado.php" method="POST">
                                <input type="hidden" name="id_emergencia" value="<?= $e['id_emergencia'] ?>">
                                <select name="estado" onchange="this.form.submit()">
                                    <option value="Activa" <?= $e['estado']=='Activa'?'selected':'' ?>>
                                        Activa
                                    </option>
                                    <option value="Atendida" <?= $e['estado']=='Atendida'?'selected':'' ?>>
                                        Atendida
                                    </option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <a href="eliminar.php?id=<?= $e['id_emergencia'] ?>"
                               class="btn-delete"
                               onclick="return confirm('¿Eliminar esta emergencia?')">
                               Eliminar
                            </a>
                        </td>
                    </tr>
                <?php } ?>

                </tbody>
            </table>

        </div>

    </main>
</div>

</body>
</html>
