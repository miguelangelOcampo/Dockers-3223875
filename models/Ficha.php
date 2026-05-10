<?php
// ============================================================
// models/Ficha.php
// Modelo de fichas: CRUD sobre la tabla fichas e instructor_ficha
// ============================================================

require_once __DIR__ . '/../config/database.php';

class Ficha {

    // ------------------------------------------------------------
    // Lista todas las fichas registradas
    // ------------------------------------------------------------
    public static function listarTodas(): array {
        $pdo  = obtenerConexion();
        $stmt = $pdo->query(
            'SELECT f.*, COUNT(u.id) AS total_aprendices
             FROM fichas f
             LEFT JOIN usuarios u ON u.id_ficha = f.id AND u.rol = "APRENDIZ"
             GROUP BY f.id
             ORDER BY f.numero_ficha ASC'
        );
        return $stmt->fetchAll();
    }

    // ------------------------------------------------------------
    // Busca una ficha por ID
    // ------------------------------------------------------------
    public static function buscarPorId(int $id): ?array {
        $pdo  = obtenerConexion();
        $stmt = $pdo->prepare('SELECT * FROM fichas WHERE id = ?');
        $stmt->execute([$id]);
        $fila = $stmt->fetch();
        return $fila ?: null;
    }

    // ------------------------------------------------------------
    // Crea una nueva ficha
    // ------------------------------------------------------------
    public static function crear(string $numero, string $programa, string $descripcion): bool {
        $pdo  = obtenerConexion();
        $stmt = $pdo->prepare(
            'INSERT INTO fichas (numero_ficha, programa, descripcion) VALUES (?, ?, ?)'
        );
        return $stmt->execute([$numero, $programa, $descripcion]);
    }

    // ------------------------------------------------------------
    // Lista las fichas asignadas a un instructor especifico
    // ------------------------------------------------------------
    public static function listarPorInstructor(int $idInstructor): array {
        $pdo  = obtenerConexion();
        $stmt = $pdo->prepare(
            'SELECT f.*
             FROM fichas f
             INNER JOIN instructor_ficha if2 ON if2.id_ficha = f.id
             WHERE if2.id_instructor = ?
             ORDER BY f.numero_ficha ASC'
        );
        $stmt->execute([$idInstructor]);
        return $stmt->fetchAll();
    }

    // ------------------------------------------------------------
    // Asigna una ficha a un instructor (evita duplicados)
    // ------------------------------------------------------------
    public static function asignarInstructor(int $idInstructor, int $idFicha): bool {
        $pdo  = obtenerConexion();
        $stmt = $pdo->prepare(
            'INSERT IGNORE INTO instructor_ficha (id_instructor, id_ficha) VALUES (?, ?)'
        );
        return $stmt->execute([$idInstructor, $idFicha]);
    }

    // ------------------------------------------------------------
    // Elimina la asignacion de una ficha a un instructor
    // ------------------------------------------------------------
    public static function desasignarInstructor(int $idInstructor, int $idFicha): bool {
        $pdo  = obtenerConexion();
        $stmt = $pdo->prepare(
            'DELETE FROM instructor_ficha WHERE id_instructor = ? AND id_ficha = ?'
        );
        return $stmt->execute([$idInstructor, $idFicha]);
    }

    // ------------------------------------------------------------
    // Elimina una ficha por ID
    // ------------------------------------------------------------
    public static function eliminar(int $id): bool {
        $pdo  = obtenerConexion();
        $stmt = $pdo->prepare('DELETE FROM fichas WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
