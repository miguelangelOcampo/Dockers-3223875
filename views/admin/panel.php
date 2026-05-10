<?php
// ============================================================
// views/admin/panel.php
// Panel principal del administrador
// Muestra: estadisticas, lista instructores, fichas, formularios
// ============================================================

require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../models/Usuario.php';
require_once __DIR__ . '/../../models/Ficha.php';

requerirRol('ADMIN');

$usuario     = obtenerUsuarioSesion();
$instructores = Usuario::listarInstructores();
$fichas      = Ficha::listarTodas();
$aprendices  = Usuario::listarAprendices();

$ok    = $_GET['ok']    ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador</title>
    <link rel="stylesheet" href="/proyecto/css/estilos.css">
</head>
<body>

<?php require __DIR__ . '/../navbar.php'; ?>

<div class="main">
<div class="contenedor">

    <?php if ($ok):    ?><div class="alerta alerta-exito"><?= htmlspecialchars($ok) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alerta alerta-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <!-- Estadisticas rapidas -->
    <div class="stats">
        <div class="stat-item">
            <div class="numero"><?= count($instructores) ?></div>
            <div class="etiqueta">Instructores</div>
        </div>
        <div class="stat-item">
            <div class="numero"><?= count($fichas) ?></div>
            <div class="etiqueta">Fichas</div>
        </div>
        <div class="stat-item">
            <div class="numero"><?= count($aprendices) ?></div>
            <div class="etiqueta">Aprendices</div>
        </div>
    </div>

    <div class="grid-2">

        <!-- Formulario crear usuario -->
        <div class="card">
            <div class="card-titulo">Crear nuevo usuario</div>
            <form method="POST" action="/proyecto/index.php?accion=crear_usuario">
                <div class="form-grupo">
                    <label>Nombre completo</label>
                    <input type="text" name="nombre" required maxlength="100">
                </div>
                <div class="form-grupo">
                    <label>Correo electronico</label>
                    <input type="email" name="correo" required maxlength="150">
                </div>
                <div class="form-grupo">
                    <label>Contrasena</label>
                    <input type="password" name="contrasena" required minlength="6">
                </div>
                <div class="form-grupo">
                    <label>Rol</label>
                    <select name="rol" id="sel-rol" onchange="toggleFicha(this.value)">
                        <option value="INSTRUCTOR">Instructor</option>
                        <option value="APRENDIZ">Aprendiz</option>
                    </select>
                </div>
                <div class="form-grupo" id="grupo-ficha" style="display:none;">
                    <label>Ficha asignada (solo aprendices)</label>
                    <select name="id_ficha">
                        <option value="">-- Sin ficha --</option>
                        <?php foreach ($fichas as $f): ?>
                            <option value="<?= $f['id'] ?>">
                                <?= htmlspecialchars($f['numero_ficha'] . ' - ' . $f['programa']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primario">Crear usuario</button>
            </form>
        </div>

        <!-- Formulario crear ficha -->
        <div class="card">
            <div class="card-titulo">Crear nueva ficha</div>
            <form method="POST" action="/proyecto/index.php?accion=crear_ficha">
                <div class="form-grupo">
                    <label>Numero de ficha</label>
                    <input type="text" name="numero_ficha" required maxlength="20">
                </div>
                <div class="form-grupo">
                    <label>Programa</label>
                    <input type="text" name="programa" required maxlength="150">
                </div>
                <div class="form-grupo">
                    <label>Descripcion</label>
                    <textarea name="descripcion" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-exito">Crear ficha</button>
            </form>
        </div>

        <!-- Formulario asignar ficha a instructor -->
        <div class="card">
            <div class="card-titulo">Asignar ficha a instructor</div>
            <form method="POST" action="/proyecto/index.php?accion=asignar_ficha">
                <div class="form-grupo">
                    <label>Instructor</label>
                    <select name="id_instructor" required>
                        <option value="">-- Seleccionar --</option>
                        <?php foreach ($instructores as $ins): ?>
                            <option value="<?= $ins['id'] ?>">
                                <?= htmlspecialchars($ins['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-grupo">
                    <label>Ficha</label>
                    <select name="id_ficha" required>
                        <option value="">-- Seleccionar --</option>
                        <?php foreach ($fichas as $f): ?>
                            <option value="<?= $f['id'] ?>">
                                <?= htmlspecialchars($f['numero_ficha'] . ' - ' . $f['programa']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primario">Asignar</button>
            </form>
        </div>

    </div><!-- /grid-2 -->

    <!-- Tabla de instructores -->
    <div class="card">
        <div class="card-titulo">Instructores registrados</div>
        <?php if (empty($instructores)): ?>
            <p style="color:var(--texto-suave);">No hay instructores registrados aun.</p>
        <?php else: ?>
        <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Fichas asignadas</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($instructores as $ins): ?>
                <tr>
                    <td><?= htmlspecialchars($ins['nombre']) ?></td>
                    <td><?= htmlspecialchars($ins['correo']) ?></td>
                    <td><?= (int)$ins['total_fichas'] ?></td>
                    <td>
                        <form method="POST" action="/proyecto/index.php?accion=eliminar_usuario"
                              onsubmit="return confirm('Eliminar este instructor?');" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $ins['id'] ?>">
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

    <!-- Tabla de fichas con aprendices -->
    <div class="card">
        <div class="card-titulo">Fichas y aprendices</div>
        <?php if (empty($fichas)): ?>
            <p style="color:var(--texto-suave);">No hay fichas registradas aun.</p>
        <?php else: ?>
        <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Numero</th>
                    <th>Programa</th>
                    <th>Total aprendices</th>
                    <th>Descripcion</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($fichas as $f): ?>
                <tr>
                    <td><?= htmlspecialchars($f['numero_ficha']) ?></td>
                    <td><?= htmlspecialchars($f['programa']) ?></td>
                    <td><?= (int)$f['total_aprendices'] ?></td>
                    <td><?= htmlspecialchars($f['descripcion'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>

    <!-- Tabla de aprendices -->
    <div class="card">
        <div class="card-titulo">Aprendices registrados</div>
        <?php if (empty($aprendices)): ?>
            <p style="color:var(--texto-suave);">No hay aprendices registrados aun.</p>
        <?php else: ?>
        <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Ficha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($aprendices as $ap): ?>
                <?php
                // Buscar el numero de ficha del aprendiz
                $fichaAprendiz = '-';
                if ($ap['id_ficha']) {
                    foreach ($fichas as $f) {
                        if ($f['id'] == $ap['id_ficha']) {
                            $fichaAprendiz = $f['numero_ficha'];
                            break;
                        }
                    }
                }
                ?>
                <tr>
                    <td><?= htmlspecialchars($ap['nombre']) ?></td>
                    <td><?= htmlspecialchars($ap['correo']) ?></td>
                    <td><?= htmlspecialchars($fichaAprendiz) ?></td>
                    <td>
                        <form method="POST" action="/proyecto/index.php?accion=eliminar_usuario"
                              onsubmit="return confirm('Eliminar este aprendiz?');" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $ap['id'] ?>">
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

</div><!-- /contenedor -->
</div><!-- /main -->

<script>
// Muestra u oculta el selector de ficha segun el rol elegido
function toggleFicha(rol) {
    document.getElementById('grupo-ficha').style.display =
        rol === 'APRENDIZ' ? 'block' : 'none';
}
</script>

</body>
</html>
