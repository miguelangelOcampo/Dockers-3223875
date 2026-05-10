<?php
// ============================================================
// login.php
// Pagina de inicio de sesion del sistema
// Si el usuario ya tiene sesion activa, redirige a su panel
// ============================================================

require_once __DIR__ . '/config/session.php';

// Redirigir si ya esta autenticado
if (estaAutenticado()) {
    $destinos = [
        'ADMIN'      => '/views/admin/panel.php',
        'INSTRUCTOR' => '/views/instructor/panel.php',
        'APRENDIZ'   => '/views/aprendiz/panel.php',
    ];
    $rol = $_SESSION['rol'] ?? '';
    header('Location: ' . ($destinos[$rol] ?? '/login.php'));
    exit;
}

// Mensajes de estado provenientes de redireccion
$error = $_GET['error'] ?? '';
$msg   = $_GET['msg']   ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesion - Sistema de Observaciones</title>
    <link rel="stylesheet" href="/proyecto/css/estilos.css">
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">

        <h1>Observaciones</h1>
        <p class="subtitulo">Sistema de Gestion Academica</p>

        <?php if ($error): ?>
            <div class="alerta alerta-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($msg === 'sesion_cerrada'): ?>
            <div class="alerta alerta-info">Sesion cerrada correctamente.</div>
        <?php endif; ?>

        <!-- Formulario de login -->
        <form method="POST" action="/proyecto/index.php?accion=login" novalidate>

            <div class="form-grupo">
                <label for="correo">Correo electronico</label>
                <input
                    type="email"
                    id="correo"
                    name="correo"
                    placeholder="ejemplo@correo.com"
                    required
                    autocomplete="email"
                    value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>"
                >
            </div>

            <div class="form-grupo">
                <label for="contrasena">Contrasena</label>
                <input
                    type="password"
                    id="contrasena"
                    name="contrasena"
                    placeholder="Tu contrasena"
                    required
                    autocomplete="current-password"
                >
            </div>

            <button type="submit" class="btn btn-primario" style="width:100%; margin-top:8px;">
                Ingresar al sistema
            </button>

        </form>

    </div>
</div>

</body>
</html>
