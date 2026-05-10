<?php
// ============================================================
// config/session.php
// Manejo de sesiones y control de acceso por rol
// Incluir al inicio de cada pagina protegida
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ------------------------------------------------------------
// Funcion: estaAutenticado
// Verifica si hay una sesion activa valida
// ------------------------------------------------------------
function estaAutenticado(): bool {
    return isset($_SESSION['usuario_id']) && isset($_SESSION['rol']);
}

// ------------------------------------------------------------
// Funcion: requerirAutenticacion
// Redirige al login si el usuario no esta autenticado
// ------------------------------------------------------------
function requerirAutenticacion(): void {
    if (!estaAutenticado()) {
        header('Location: /proyecto/login.php');
        exit;
    }
}

// ------------------------------------------------------------
// Funcion: requerirRol
// Verifica que el usuario tenga el rol indicado
// Parametro: string o array de roles permitidos
// ------------------------------------------------------------
function requerirRol(string|array $roles): void {
    requerirAutenticacion();

    $rolesPermitidos = is_array($roles) ? $roles : [$roles];

    if (!in_array($_SESSION['rol'], $rolesPermitidos, true)) {
        http_response_code(403);
        die('Acceso denegado. No tienes permiso para ver esta pagina.');
    }
}

// ------------------------------------------------------------
// Funcion: obtenerUsuarioSesion
// Retorna un array con los datos del usuario en sesion
// ------------------------------------------------------------
function obtenerUsuarioSesion(): array {
    return [
        'id'     => $_SESSION['usuario_id']  ?? null,
        'nombre' => $_SESSION['nombre']      ?? '',
        'rol'    => $_SESSION['rol']          ?? '',
    ];
}

// ------------------------------------------------------------
// Funcion: iniciarSesionUsuario
// Guarda los datos del usuario en la sesion despues del login
// ------------------------------------------------------------
function iniciarSesionUsuario(array $usuario): void {
    session_regenerate_id(true); // Prevenir fixation de sesion
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['nombre']     = $usuario['nombre'];
    $_SESSION['rol']        = $usuario['rol'];
}

// ------------------------------------------------------------
// Funcion: cerrarSesion
// Destruye la sesion actual
// ------------------------------------------------------------
function cerrarSesion(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
