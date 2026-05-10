<?php
// ============================================================
// logout.php
// Cierra la sesion activa y redirige al login
// Se puede llamar directamente con: <a href="/logout.php">Salir</a>
// ============================================================

require_once __DIR__ . '/controllers/AuthController.php';

AuthController::logout();
