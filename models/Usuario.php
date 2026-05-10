<?php
// ============================================================
// models/Usuario.php
// Modelo de usuarios: consultas y operaciones sobre la tabla usuarios
// ============================================================

require_once __DIR__ . '/../config/database.php';

class Usuario {

    // Longitud minima de contrasena
    private const MIN_PASS = 6;

    // ------------------------------------------------------------
    // Busca un usuario por correo electronico
    // Retorna array con los datos o null si no existe
    // ------------------------------------------------------------
    public static function buscarPorCorreo(string $correo): ?array {
        $pdo  = obtenerConexion();
        $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE correo = ? LIMIT 1');
        $stmt->execute([$correo]);
        $fila = $stmt->fetch();
        return $fila ?: null;
    }

    // ------------------------------------------------------------
    // Busca un usuario por su ID
    // ------------------------------------------------------------
    public static function buscarPorId(int $id): ?array {
        $pdo  = obtenerConexion();
        $stmt = $pdo->prepare('SELECT id, nombre, correo, rol, id_ficha FROM usuarios WHERE id = ?');
        $stmt->execute([$id]);
        $fila = $stmt->fetch();
        return $fila ?: null;
    }

    // ------------------------------------------------------------
    // Lista todos los instructores con cantidad de fichas asignadas
    // ------------------------------------------------------------
    public static function listarInstructores(): array {
        $pdo  = obtenerConexion();
        $stmt = $pdo->query(
            'SELECT u.id, u.nombre, u.correo,
                    COUNT(if2.id_ficha) AS total_fichas
             FROM usuarios u
             LEFT JOIN instructor_ficha if2 ON if2.id_instructor = u.id
             WHERE u.rol = "INSTRUCTOR"
             GROUP BY u.id, u.nombre, u.correo
             ORDER BY u.nombre ASC'
        );
        return $stmt->fetchAll();
    }

    // ------------------------------------------------------------
    // Lista todos los aprendices, opcionalmente filtrados por ficha
    // ------------------------------------------------------------
    public static function listarAprendices(?int $idFicha = null): array {
        $pdo = obtenerConexion();

        if ($idFicha !== null) {
            $stmt = $pdo->prepare(
                'SELECT id, nombre, correo, id_ficha
                 FROM usuarios
                 WHERE rol = "APRENDIZ" AND id_ficha = ?
                 ORDER BY nombre ASC'
            );
            $stmt->execute([$idFicha]);
        } else {
            $stmt = $pdo->query(
                'SELECT id, nombre, correo, id_ficha
                 FROM usuarios
                 WHERE rol = "APRENDIZ"
                 ORDER BY nombre ASC'
            );
        }

        return $stmt->fetchAll();
    }

    // ------------------------------------------------------------
    // Crea un nuevo usuario en la base de datos
    // Retorna true si se inserto correctamente
    // ------------------------------------------------------------
    public static function crear(string $nombre, string $correo, string $contrasena, string $rol, ?int $idFicha = null): bool {
        // Validaciones basicas
        if (strlen($contrasena) < self::MIN_PASS) {
            throw new InvalidArgumentException('La contrasena debe tener al menos ' . self::MIN_PASS . ' caracteres.');
        }

        $hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $pdo  = obtenerConexion();

        $stmt = $pdo->prepare(
            'INSERT INTO usuarios (nombre, correo, contrasena, rol, id_ficha)
             VALUES (?, ?, ?, ?, ?)'
        );

        return $stmt->execute([$nombre, $correo, $hash, $rol, $idFicha]);
    }

    // ------------------------------------------------------------
    // Verifica credenciales de login
    // Retorna el usuario si son correctas, null si no
    // ------------------------------------------------------------
    public static function verificarCredenciales(string $correo, string $contrasena): ?array {
        $usuario = self::buscarPorCorreo($correo);

        if ($usuario === null) {
            return null;
        }

        if (!password_verify($contrasena, $usuario['contrasena'])) {
            return null;
        }

        return $usuario;
    }

    // ------------------------------------------------------------
    // Elimina un usuario por ID (no se puede eliminar a si mismo)
    // ------------------------------------------------------------
    public static function eliminar(int $id): bool {
        $pdo  = obtenerConexion();
        $stmt = $pdo->prepare('DELETE FROM usuarios WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
