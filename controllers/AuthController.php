<?php
// ============================================================
// controllers/AuthController.php
// Maneja el proceso de login y logout
// ============================================================

require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {

    // ------------------------------------------------------------
    // Procesa el formulario de login (metodo POST)
    // Valida credenciales y redirige segun el rol
    // ------------------------------------------------------------
    public static function login(): void {
        // Iniciar sesion si aun no existe
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $correo    = trim($_POST['correo']    ?? '');
        $contrasena = $_POST['contrasena'] ?? '';

        // Validacion minima de campos vacios
        if (empty($correo) || empty($contrasena)) {
            self::redirigirConError('Debes completar todos los campos.');
            return;
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            self::redirigirConError('El correo no tiene un formato valido.');
            return;
        }

        // Verificar credenciales contra la base de datos
        $usuario = Usuario::verificarCredenciales($correo, $contrasena);

        if ($usuario === null) {
            self::redirigirConError('Correo o contrasena incorrectos.');
            return;
        }

        // Guardar datos en sesion
        iniciarSesionUsuario($usuario);

        // Redirigir al panel segun el rol
        switch ($usuario['rol']) {
            case 'ADMIN':
                header('Location: /proyecto/views/admin/panel.php');
                break;
            case 'INSTRUCTOR':
                header('Location: /proyecto/views/instructor/panel.php');
                break;
            case 'APRENDIZ':
                header('Location: /proyecto/views/aprendiz/panel.php');
                break;
            default:
                header('Location: /proyecto/login.php');
        }
        exit;
    }

    // ------------------------------------------------------------
    // Cierra la sesion y redirige al login
    // ------------------------------------------------------------
    public static function logout(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        cerrarSesion();
        header('Location: /proyecto/login.php?msg=sesion_cerrada');
        exit;
    }

    // ------------------------------------------------------------
    // Redirige al login con un mensaje de error en la URL
    // ------------------------------------------------------------
    private static function redirigirConError(string $mensaje): void {
        header('Location: /proyecto/login.php?error=' . urlencode($mensaje));
        exit;
    }
}
