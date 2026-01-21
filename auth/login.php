<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - Safetrack</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body class="login-body">

    <div class="login-wrapper">
        <!-- Lado Izquierdo: Imagen/Branding -->
        <div class="login-side-image">
            <img src="../assets/images/logo_safetrackl.png" alt="Logo Safetrack" class="login-logo">
            <p>Monitoreo y rutas seguras para tu tranquilidad en Guayaquil.</p>
        </div>

        <!-- Lado Derecho: Formulario -->
        <div class="login-form-container">
            <h2>Bienvenido</h2>
            <p class="subtitle">Ingresa tus credenciales para continuar</p>

            <form action="validar_login.php" method="POST">
                <div class="form-group">
                    <label for="correo">Correo Electrónico</label>
                    <input type="email" id="correo" name="correo" placeholder="ejm@correo.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="login-btn">Iniciar Sesión</button>
            </form>

            <div class="register-link">
                ¿No tienes una cuenta? <a href="registro.php">Regístrate aquí</a>
            </div>
        </div>
    </div>

</body>
</html>

