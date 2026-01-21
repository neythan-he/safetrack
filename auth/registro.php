<?php include("../config/conexion.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Safetrack</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body class="login-body">

    <div class="login-wrapper">
        <!-- Lado Izquierdo: Branding -->
        <div class="login-side-image">
            <img src="../assets/images/logo_safetrackl.png" alt="Logo Safetrack" class="login-logo">
            <p>Forma parte de la comunidad que hace de Guayaquil un lugar más seguro.</p>
        </div>

        <!-- Lado Derecho: Formulario -->
        <div class="login-form-container">
            <h2>Crear Cuenta</h2>
            <p class="subtitle">Completa tus datos para registrarte</p>

            <form action="guardar_usuario.php" method="POST">
                <div class="form-group">
                    <label for="nombre">Nombre Completo</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Juan Pérez" required>
                </div>

                <div class="form-group">
                    <label for="correo">Correo Electrónico</label>
                    <input type="email" id="correo" name="correo" placeholder="ejm@correo.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <div class="form-group">
                    <label for="id_sector">Sector de Residencia</label>
                    <select name="id_sector" id="id_sector" required>
                        <option value="">Selecciona tu sector</option>
                        <?php
                        $sectores = mysqli_query($conexion, "SELECT * FROM sectores");
                        while ($sector = mysqli_fetch_assoc($sectores)) {
                            echo "<option value='{$sector['id_sector']}'>{$sector['nombre_sector']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <button type="submit" class="login-btn">Crear Cuenta</button>
            </form>

            <div class="register-link">
                ¿Ya tienes una cuenta? <a href="login.php">Inicia sesión</a>
            </div>
        </div>
    </div>

</body>
</html>

