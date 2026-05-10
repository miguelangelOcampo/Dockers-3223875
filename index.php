<?php
// ============================================================
// index.php
// Enrutador principal del sistema
// Recibe la accion por GET (?accion=login) y delega al controlador
// ============================================================

require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/controllers/InstructorController.php';

$accion = $_GET['accion'] ?? '';

// Solo se aceptan solicitudes POST para acciones que modifican datos
switch ($accion) {

    // Autenticacion
    case 'login':
        AuthController::login();
        break;

    // Administrador
    case 'crear_usuario':
        AdminController::crearUsuario();
        break;

    case 'crear_ficha':
        AdminController::crearFicha();
        break;

    case 'asignar_ficha':
        AdminController::asignarFicha();
        break;

    case 'eliminar_usuario':
        AdminController::eliminarUsuario();
        break;

    // Instructor
    case 'crear_observacion':
        InstructorController::crearObservacion();
        break;

    case 'eliminar_observacion':
        InstructorController::eliminarObservacion();
        break;

    // Accion no reconocida: redirigir al login
    default:
        header('Location: /proyecto/login.php');
        exit;
}
