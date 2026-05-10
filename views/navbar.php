<?php
// ============================================================
// views/navbar.php
// Barra de navegacion superior compartida por todos los paneles
// Incluir con: require __DIR__ . '/../navbar.php';
// Variables requeridas: $usuario (array con id, nombre, rol)
// ============================================================

$badgeClase = [
    'ADMIN'      => 'badge-admin',
    'INSTRUCTOR' => 'badge-instructor',
    'APRENDIZ'   => 'badge-aprendiz',
][$usuario['rol']] ?? '';
?>
<nav class="navbar">
    <div class="contenedor">
        <a class="marca" href="#">Sistema de Observaciones Academicas</a>
        <div class="info-usuario">
            <span><?= htmlspecialchars($usuario['nombre']) ?></span>
            <span class="badge-rol badge <?= $badgeClase ?>">
                <?= htmlspecialchars($usuario['rol']) ?>
            </span>
            <a href="/proyecto/logout.php" class="btn btn-secundario btn-sm">Cerrar sesion</a>
        </div>
    </div>
</nav>
