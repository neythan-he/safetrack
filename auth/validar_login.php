<?php
session_start();
include("../config/conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo = trim($_POST['correo']);
    $password = $_POST['password'];

    // Consulta segura (prepared statement)
    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($usuario = $resultado->fetch_assoc()) {

        if (password_verify($password, $usuario['password'])) {

            // Guardar datos en sesión
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nombre']     = $usuario['nombre'];
            $_SESSION['id_sector']  = $usuario['id_sector'];
            $_SESSION['rol']        = $usuario['rol']; // 🔑 CLAVE

            // Redirección según rol
            if ($usuario['rol'] === 'admin') {
                header("Location: ../admin/index.php");
            } else {
                header("Location: ../dashboard/panel.php");
            }
            exit();
        }
    }
}

// Si falla
echo "Credenciales incorrectas<br>";
echo "<a href='login.php'>Volver</a>";
?>
