<?php
// ============================================================
// config/database.php
// Configuracion de conexion a la base de datos MySQL
//
// INSTRUCCIONES: Modifica las constantes de abajo con los
// datos de tu servidor. En XAMPP por defecto es:
//   host: localhost
//   usuario: root
//   contrasena: (vacia)
// ============================================================

define('DB_HOST',     'localhost');   // Servidor de base de datos
define('DB_USER',     'root');        // Usuario de MySQL
define('DB_PASS',     'miguelanjel131');            // Contrasena de MySQL (vacia en XAMPP por defecto)
define('DB_NAME',     'observaciones_academicas');  // Nombre de la base de datos
define('DB_CHARSET',  'utf8mb4');

// ------------------------------------------------------------
// Funcion: obtenerConexion
// Devuelve una conexion PDO lista para usar con prepared statements
// Lanza una excepcion si no puede conectar
// ------------------------------------------------------------
function obtenerConexion(): PDO {
    static $pdo = null;

    // Reutilizar la conexion si ya existe (patron singleton simple)
    if ($pdo !== null) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_NAME,
        DB_CHARSET
    );

    $opciones = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $opciones);
    } catch (PDOException $e) {
        // En produccion no mostrar el mensaje real del error
        error_log('Error de conexion BD: ' . $e->getMessage());
        die('No se pudo conectar a la base de datos. Revisa config/database.php');
    }

    return $pdo;
}
