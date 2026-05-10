<?php
// ============================================================
// views/instructor/panel.php
// Panel del instructor: ver fichas asignadas y sus aprendices
// Ademas muestra el formulario para crear observaciones
// ============================================================

require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../models/Ficha.php';
require_once __DIR__ . '/../../models/Usuario.php';
require_once __DIR__ . '/../../models/Observacion.php';

requerirRol('INSTRUCTOR');

$usuario      = obtenerUsuarioSesion();
$idInstructor = (int)$usuario['id'];

// Fichas asignadas al instructor
$fichas = Ficha::listarPorInstructor($idInstructor);

// Ficha seleccionada para filtrar aprendices (viene por GET)
$idFichaSeleccionada = isset($_GET['ficha']) ? (int)$_GET['ficha'] : null;

// Si hay ficha seleccionada, cargar sus aprendices
$aprendices = [];
if ($idFichaSeleccionada) {
    $aprendices = Usuario::listarAprendices($idFichaSeleccionada);
}

// Observaciones del instructor (filtradas por ficha si se selecciono una)
$observaciones = Observacion::listarPorInstructor($idInstructor, $idFichaSeleccionada);

$ok    = $_GET['ok']    ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Instructor</title>
    <link rel="stylesheet" href="/proyecto/css/estilos.css">
</head>
<body>

<?php require __DIR__ . '/../navbar.php'; ?>

<div class="main">
<div class="contenedor">

    <?php if ($ok):    ?><div class="alerta alerta-exito"><?= htmlspecialchars($ok) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alerta alerta-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <!-- Filtro de fichas -->
    <div class="card">
        <div class="card-titulo">Mis fichas asignadas</div>

        <?php if (empty($fichas)): ?>
            <p style="color:var(--texto-suave);">No tienes fichas asignadas aun. Contacta al administrador.</p>
        <?php else: ?>
            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
                <a href="panel.php" class="btn btn-secundario btn-sm <?= !$idFichaSeleccionada ? 'btn-primario' : '' ?>">
                    Todas
                </a>
                <?php foreach ($fichas as $f): ?>
                    <a href="panel.php?ficha=<?= $f['id'] ?>"
                       class="btn btn-sm <?= $idFichaSeleccionada === (int)$f['id'] ? 'btn-primario' : 'btn-secundario' ?>">
                        Ficha <?= htmlspecialchars($f['numero_ficha']) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if ($idFichaSeleccionada): ?>
                <!-- Lista de aprendices en la ficha seleccionada -->
                <div class="card-titulo" style="margin-top:16px;">
                    Aprendices en la ficha seleccionada
                </div>
                <?php if (empty($aprendices)): ?>
                    <p style="color:var(--texto-suave);">Esta ficha no tiene aprendices asignados.</p>
                <?php else: ?>
                    <div class="tabla-contenedor">
                    <table>
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Accion</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($aprendices as $ap): ?>
                            <tr>
                                <td><?= htmlspecialchars($ap['nombre']) ?></td>
                                <td><?= htmlspecialchars($ap['correo']) ?></td>
                                <td>
                                    <a href="observacion.php?id_aprendiz=<?= $ap['id'] ?>&id_ficha=<?= $idFichaSeleccionada ?>"
                                       class="btn btn-primario btn-sm">
                                        Nueva observacion
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

        <?php endif; ?>
    </div>

    <!-- Observaciones registradas -->
    <div class="card">
        <div class="card-titulo">
            Mis observaciones registradas
            <?= $idFichaSeleccionada ? '(ficha filtrada)' : '(todas las fichas)' ?>
        </div>

        <?php if (empty($observaciones)): ?>
            <p style="color:var(--texto-suave);">No has registrado observaciones aun.</p>
        <?php else: ?>
        <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Aprendiz</th>
                    <th>Ficha</th>
                    <th>Observacion</th>
                    <th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($observaciones as $obs): ?>
                <tr>
                    <td><?= htmlspecialchars($obs['fecha']) ?></td>
                    <td><?= htmlspecialchars($obs['nombre_aprendiz']) ?></td>
                    <td><?= htmlspecialchars($obs['numero_ficha']) ?></td>
                    <td><?= nl2br(htmlspecialchars($obs['descripcion'])) ?></td>
                    <td>
                        <form method="POST" action="/proyecto/index.php?accion=eliminar_observacion"
                              onsubmit="return confirm('Eliminar esta observacion?');">
                            <input type="hidden" name="id" value="<?= $obs['id'] ?>">
                            <button type="submit" class="btn btn-peligro btn-sm">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>

</div>
</div>

</body>
</html>
