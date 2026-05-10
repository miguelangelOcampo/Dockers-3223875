<?php
// controllers/AdminController.php
// Operaciones disponibles solo para el rol ADMIN

require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Ficha.php';

class AdminController {

    // ------------------------------------------------------------
    // Procesa la creacion de un nuevo usuario (instructor o aprendiz)
    // ------------------------------------------------------------
    public static function crearUsuario(): void {
        requerirRol('ADMIN');

        $nombre    = trim($_POST['nombre']     ?? '');
        $correo    = trim($_POST['correo']     ?? '');
        $contrasena = $_POST['contrasena']    ?? '';
        $rol       = strtoupper(trim($_POST['rol'] ?? ''));
        $idFicha   = !empty($_POST['id_ficha']) ? (int)$_POST['id_ficha'] : null;

        // Validaciones
        if (empty($nombre) || empty($correo) || empty($contrasena) || empty($rol)) {
            self::redirigir('panel.php', 'error', 'Todos los campos son obligatorios.');
            return;
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            self::redirigir('panel.php', 'error', 'Correo invalido.');
            return;
        }

        if (!in_array($rol, ['INSTRUCTOR', 'APRENDIZ'], true)) {
            self::redirigir('panel.php', 'error', 'Rol no permitido.');
            return;
        }

        try {
            $resultado = Usuario::crear($nombre, $correo, $contrasena, $rol, $idFicha);

            if ($resultado) {
                self::redirigir('panel.php', 'ok', 'Usuario creado correctamente.');
            } else {
                self::redirigir('panel.php', 'error', 'No se pudo crear el usuario.');
            }
        } catch (Exception $e) {
            self::redirigir('panel.php', 'error', 'Error: ' . $e->getMessage());
        }
    }

    // ------------------------------------------------------------
    // Procesa la creacion de una nueva ficha
    // ------------------------------------------------------------
    public static function crearFicha(): void {
        requerirRol('ADMIN');

        $numero      = trim($_POST['numero_ficha'] ?? '');
        $programa    = trim($_POST['programa']     ?? '');
        $descripcion = trim($_POST['descripcion']  ?? '');

        if (empty($numero) || empty($programa)) {
            self::redirigir('panel.php', 'error', 'Numero y programa son obligatorios.');
            return;
        }

        $resultado = Ficha::crear($numero, $programa, $descripcion);

        if ($resultado) {
            self::redirigir('panel.php', 'ok', 'Ficha creada correctamente.');
        } else {
            self::redirigir('panel.php', 'error', 'No se pudo crear la ficha (puede que el numero ya exista).');
        }
    }

    // ------------------------------------------------------------
    // Asigna una ficha a un instructor
    // ------------------------------------------------------------
    public static function asignarFicha(): void {
        requerirRol('ADMIN');

        $idInstructor = (int)($_POST['id_instructor'] ?? 0);
        $idFicha      = (int)($_POST['id_ficha']      ?? 0);

        if ($idInstructor <= 0 || $idFicha <= 0) {
            self::redirigir('panel.php', 'error', 'Datos incompletos.');
            return;
        }

        $resultado = Ficha::asignarInstructor($idInstructor, $idFicha);

        if ($resultado) {
            self::redirigir('panel.php', 'ok', 'Ficha asignada al instructor.');
        } else {
            self::redirigir('panel.php', 'error', 'No se pudo asignar la ficha.');
        }
    }

    // ------------------------------------------------------------
    // Elimina un usuario del sistema
    // ------------------------------------------------------------
    public static function eliminarUsuario(): void {
        requerirRol('ADMIN');

        $id           = (int)($_POST['id'] ?? 0);
        $usuarioActual = obtenerUsuarioSesion();

        if ($id <= 0) {
            self::redirigir('panel.php', 'error', 'ID invalido.');
            return;
        }

        if ($id === (int)$usuarioActual['id']) {
            self::redirigir('panel.php', 'error', 'No puedes eliminarte a ti mismo.');
            return;
        }

        $resultado = Usuario::eliminar($id);

        if ($resultado) {
            self::redirigir('panel.php', 'ok', 'Usuario eliminado.');
        } else {
            self::redirigir('panel.php', 'error', 'No se pudo eliminar el usuario.');
        }
    }

    // ------------------------------------------------------------
    // Redirige al panel de administrador con un mensaje
    // ------------------------------------------------------------
    private static function redirigir(string $pagina, string $tipo, string $msg): void {
        header('Location: /proyecto/views/admin/' . $pagina . '?' . $tipo . '=' . urlencode($msg));
        exit;
    }
}
