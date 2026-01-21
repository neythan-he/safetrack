<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SafeTrack | Seguridad Local Inteligente</title>

    <link rel="stylesheet" href="assets/css/estilos.css">

    <style>
    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #0f172a;
        color: #e5e7eb;
    }

    /* ===== HEADER ===== */
    header {
        background-color: #111827;
        padding: 20px 60px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 15px rgba(0,0,0,0.4);
    }

    header img {
        height: 65px;
    }

    header a {
        text-decoration: none;
        margin-left: 15px;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn-primary {
        background-color: #3b82f6;
        color: white;
    }

    .btn-primary:hover {
        background-color: #2563eb;
    }

    .btn-secondary {
        border: 2px solid #60a5fa;
        color: #60a5fa;
    }

    .btn-secondary:hover {
        background-color: #60a5fa;
        color: #0f172a;
    }

    /* ===== HERO ===== */
    .hero {
        padding: 120px 20px 90px;
        text-align: center;
        background: linear-gradient(135deg, #0f172a, #1e293b);
    }

    .hero h1 {
        font-size: 3.2rem;
        margin-bottom: 20px;
        color: #f8fafc;
    }

    .hero p {
        max-width: 750px;
        margin: 0 auto;
        font-size: 1.15rem;
        line-height: 1.7;
        color: #cbd5f5;
    }

    /* ===== FEATURES ===== */
    .features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        padding: 90px 70px;
        background-color: #f1f5f9;
    }

    .card {
        background: #ffffff;
        padding: 35px;
        border-radius: 14px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        color: #1f2937;
        transition: transform 0.2s ease;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .card h3 {
        margin-bottom: 12px;
        color: #1e3a8a;
        font-size: 1.15rem;
    }

    .card p {
        font-size: 0.95rem;
        line-height: 1.5;
        color: #374151;
    }

    /* ===== FOOTER ===== */
    footer {
        background-color: #111827;
        color: #9ca3af;
        text-align: center;
        padding: 30px;
        font-size: 0.9rem;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        header {
            padding: 20px 30px;
            flex-direction: column;
            gap: 15px;
        }

        .hero h1 {
            font-size: 2.4rem;
        }

        .features {
            padding: 60px 30px;
        }
    }
    </style>

</head>

<body>

<header>
    <img src="assets/images/logo_safetrackl.png" alt="SafeTrack Logo">

    <div>
        <a href="auth/login.php" class="btn-secondary">Iniciar sesión</a>
        <a href="auth/registro.php" class="btn-primary">Registrarse</a>
    </div>
</header>

<section class="hero">
    <h1>Seguridad local inteligente</h1>
    <p>
        SafeTrack es una plataforma digital diseñada para la gestión de emergencias,
        reportes ciudadanos y análisis de zonas de riesgo en tiempo real.
        Ideal para comunidades, empresas y municipios.
    </p>
</section>

<section class="features">
    <div class="card">
        <h3>🚨 Gestión de Emergencias</h3>
        <p>Activación rápida de alertas para una respuesta inmediata ante situaciones críticas.</p>
    </div>

    <div class="card">
        <h3>📍 Reportes Geolocalizados</h3>
        <p>Registro de incidentes asociados a sectores específicos para un control más efectivo.</p>
    </div>

    <div class="card">
        <h3>🗺️ Análisis por Zonas</h3>
        <p>Identificación de sectores con mayor riesgo para la toma de decisiones estratégicas.</p>
    </div>

    <div class="card">
        <h3>📊 Información Centralizada</h3>
        <p>Datos claros y organizados para autoridades, empresas de seguridad y comunidades.</p>
    </div>
</section>

<footer>
    © 2026 SafeTrack · Seguridad Local
</footer>

</body>
</html>
