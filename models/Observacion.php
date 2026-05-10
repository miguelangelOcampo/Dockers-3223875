<?php
// ============================================================
// models/Observacion.php
// Modelo de observaciones academicas: CRUD
// ============================================================

require_once __DIR__ . '/../config/database.php';

class Observacion {

    // ------------------------------------------------------------
    // Lista todas las observaciones de un aprendiz especifico
    // Incluye nombre del instructor y numero de ficha
    // ------------------------------------------------------------
    public static function listarPorAprendiz(int $idAprendiz): array {
        $pdo  = obtenerConexion();
        $stmt = $pdo->prepare(
            'SELECT o.*, 
                    u.nombre AS nombre_instructor,
                    f.numero_ficha,
                    f.programa
             FROM observaciones o
             INNER JOIN usuarios u ON u.id = o.id_instructor
             INNER JOIN fichas f   ON f.id = o.id_ficha
             WHERE o.id_aprendiz = ?
             ORDER BY o.fecha DESC, o.created_at DESC'
        );
        $stmt->execute([$idAprendiz]);
        return $stmt->fetchAll();
    }

    // ------------------------------------------------------------
    // Lista observaciones creadas por un instructor
    // Se puede filtrar por ficha
    // ------------------------------------------------------------
    public static function listarPorInstructor(int $idInstructor, ?int $idFicha = null): array {
        $pdo = obtenerConexion();

        if ($idFicha !== null) {
            $stmt = $pdo->prepare(
                'SELECT o.*,
                        ua.nombre AS nombre_aprendiz,
                        f.numero_ficha
                 FROM observaciones o
                 INNER JOIN usuarios ua ON ua.id = o.id_aprendiz
                 INNER JOIN fichas f    ON f.id  = o.id_ficha
                 WHERE o.id_instructor = ? AND o.id_ficha = ?
                 ORDER BY o.fecha DESC'
            );
            $stmt->execute([$idInstructor, $idFicha]);
        } else {
            $stmt = $pdo->prepare(
                'SELECT o.*,
                        ua.nombre AS nombre_aprendiz,
                        f.numero_ficha
                 FROM observaciones o
                 INNER JOIN usuarios ua ON ua.id = o.id_aprendiz
                 INNER JOIN fichas f    ON f.id  = o.id_ficha
                 WHERE o.id_instructor = ?
                 ORDER BY o.fecha DESC'
            );
            $stmt->execute([$idInstructor]);
        }

        return $stmt->fetchAll();
    }

    // ------------------------------------------------------------
    // Crea una nueva observacion
    // Valida que el aprendiz pertenezca a la ficha indicada
    // ------------------------------------------------------------
    public static function crear(int $idInstructor, int $idAprendiz, int $idFicha, string $descripcion, string $fecha): bool {
        if (empty(trim($descripcion))) {
            throw new InvalidArgumentException('La descripcion no puede estar vacia.');
        }

        $pdo  = obtenerConexion();
        $stmt = $pdo->prepare(
            'INSERT INTO observaciones (id_instructor, id_aprendiz, id_ficha, descripcion, fecha)
             VALUES (?, ?, ?, ?, ?)'
        );
        return $stmt->execute([$idInstructor, $idAprendiz, $idFicha, trim($descripcion), $fecha]);
    }

    // ------------------------------------------------------------
    // Elimina una observacion (solo el instructor que la creo puede borrarla)
    // ------------------------------------------------------------
    public static function eliminar(int $id, int $idInstructor): bool {
        $pdo  = obtenerConexion();
        $stmt = $pdo->prepare(
            'DELETE FROM observaciones WHERE id = ? AND id_instructor = ?'
        );
        return $stmt->execute([$id, $idInstructor]);
    }
}
