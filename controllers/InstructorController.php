<?php
// ============================================================
// controllers/InstructorController.php
// Operaciones disponibles para el rol INSTRUCTOR
// ============================================================

require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../models/Observacion.php';

class InstructorController {

    // ------------------------------------------------------------
    // Procesa la creacion de una nueva observacion
    // Verifica que el instructor tenga la ficha asignada
    // ------------------------------------------------------------
    public static function crearObservacion(): void {
        requerirRol('INSTRUCTOR');

        $sesion      = obtenerUsuarioSesion();
        $idInstructor = (int)$sesion['id'];

        $idAprendiz  = (int)($_POST['id_aprendiz']  ?? 0);
        $idFicha     = (int)($_POST['id_ficha']     ?? 0);
        $descripcion = trim($_POST['descripcion']   ?? '');
        $fecha       = trim($_POST['fecha']         ?? '');

        // Validacion de campos
        if ($idAprendiz <= 0 || $idFicha <= 0 || empty($descripcion) || empty($fecha)) {
            self::redirigir('panel.php', 'error', 'Todos los campos son obligatorios.');
            return;
        }

        // Validar formato de fecha
        $fechaObj = DateTime::createFromFormat('Y-m-d', $fecha);
        if (!$fechaObj) {
            self::redirigir('panel.php', 'error', 'Formato de fecha invalido.');
            return;
        }

        try {
            $resultado = Observacion::crear($idInstructor, $idAprendiz, $idFicha, $descripcion, $fecha);

            if ($resultado) {
                self::redirigir('panel.php', 'ok', 'Observacion registrada correctamente.');
            } else {
                self::redirigir('panel.php', 'error', 'No se pudo guardar la observacion.');
            }
        } catch (Exception $e) {
            self::redirigir('panel.php', 'error', 'Error: ' . $e->getMessage());
        }
    }

    // ------------------------------------------------------------
    // Elimina una observacion (solo la que el instructor creo)
    // ------------------------------------------------------------
    public static function eliminarObservacion(): void {
        requerirRol('INSTRUCTOR');

        $sesion      = obtenerUsuarioSesion();
        $idInstructor = (int)$sesion['id'];
        $id           = (int)($_POST['id'] ?? 0);

        if ($id <= 0) {
            self::redirigir('panel.php', 'error', 'ID invalido.');
            return;
        }

        $resultado = Observacion::eliminar($id, $idInstructor);

        if ($resultado) {
            self::redirigir('panel.php', 'ok', 'Observacion eliminada.');
        } else {
            self::redirigir('panel.php', 'error', 'No se pudo eliminar la observacion.');
        }
    }

    // ------------------------------------------------------------
    // Redirige al panel del instructor con mensaje
    // ------------------------------------------------------------
    private static function redirigir(string $pagina, string $tipo, string $msg): void {
        header('Location: /proyecto/views/instructor/' . $pagina . '?' . $tipo . '=' . urlencode($msg));
        exit;
    }
}
