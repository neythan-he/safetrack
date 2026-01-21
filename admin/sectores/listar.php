<?php
include("../verificar_admin.php");
include("../../config/conexion.php");

$sectores = mysqli_query(
    $conexion,
    "SELECT * FROM sectores ORDER BY id_sector DESC"
);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Sectores | Admin SafeTrack</title>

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
    background:rgba(37,99,235,.15);
    color:white;
}

.admin-sidebar nav a.active{
    background:#2563eb;
    color:white;
}

.admin-sidebar nav a.logout{
    color:#fecaca;
}

.admin-sidebar nav a.logout:hover{
    background:rgba(239,68,68,.15);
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

/* ===== FORM ===== */
.form-inline{
    display:flex;
    gap:1rem;
    margin-bottom:1.5rem;
}

input, select{
    padding:.6rem .8rem;
    border-radius:10px;
    border:1px solid #cbd5e1;
}

.btn{
    background:#2563eb;
    color:white;
    border:none;
    border-radius:10px;
    padding:.6rem 1.2rem;
    font-weight:600;
    cursor:pointer;
}

.btn:hover{
    background:#1d4ed8;
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#f1f5f9;
    padding:.9rem;
    font-size:.85rem;
    text-align:left;
}

td{
    padding:.85rem;
    border-bottom:1px solid #e5e7eb;
}

tr:hover{
    background:#f8fafc;
}

/* ===== DELETE ===== */
.btn-delete{
    background:rgba(220,38,38,.12);
    color:#b91c1c;
    padding:.4rem .8rem;
    border-radius:8px;
    font-size:.8rem;
    font-weight:600;
    text-decoration:none;
}

.btn-delete:hover{
    background:rgba(220,38,38,.25);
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
            <a href="listar.php" class="active">📍 Sectores</a>
            <a href="../reportes/listar.php">📝 Reportes</a>
            <a href="../emergencias/listar.php">🚨 Emergencias</a>
            <a href="../../auth/logout.php" class="logout">🚪 Cerrar sesión</a>
        </nav>
    </aside>

    <!-- CONTENT -->
    <main class="admin-content">

        <div class="admin-header">
            <h1>Gestión de Sectores</h1>
            <p>Administra los sectores y su nivel de peligro</p>
        </div>

        <div class="panel">

            <!-- AGREGAR SECTOR -->
            <form action="guardar.php" method="POST" class="form-inline">
                <input type="text" name="nombre_sector" placeholder="Nombre del sector" required>
                <select name="nivel_peligro">
                    <option value="0">Bajo</option>
                    <option value="1">Medio</option>
                    <option value="2">Alto</option>
                </select>
                <button class="btn">Agregar</button>
            </form>

            <!-- TABLA -->
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sector</th>
                        <th>Nivel de peligro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>

                <?php while($s = mysqli_fetch_assoc($sectores)){ ?>
                    <tr>
                        <td><?= $s['id_sector'] ?></td>
                        <td><?= htmlspecialchars($s['nombre_sector']) ?></td>
                        <td>
                            <form action="guardar.php" method="POST">
                                <input type="hidden" name="id_sector" value="<?= $s['id_sector'] ?>">
                                <select name="nivel_peligro" onchange="this.form.submit()">
                                    <option value="0" <?= $s['nivel_peligro']==0?'selected':'' ?>>Bajo</option>
                                    <option value="1" <?= $s['nivel_peligro']==1?'selected':'' ?>>Medio</option>
                                    <option value="2" <?= $s['nivel_peligro']==2?'selected':'' ?>>Alto</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <a href="eliminar.php?id=<?= $s['id_sector'] ?>"
                               class="btn-delete"
                               onclick="return confirm('¿Eliminar este sector?')">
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
