<?php
// ============================================================
// views/instructor/observacion.php
// Formulario para crear una nueva observacion academica
// El instructor llega aqui desde el panel al elegir un aprendiz
// ============================================================

require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../models/Usuario.php';
require_once __DIR__ . '/../../models/Ficha.php';

requerirRol('INSTRUCTOR');

$usuario      = obtenerUsuarioSesion();
$idInstructor = (int)$usuario['id'];

// Datos pre-cargados desde la URL
$idAprendiz = isset($_GET['id_aprendiz']) ? (int)$_GET['id_aprendiz'] : 0;
$idFicha    = isset($_GET['id_ficha'])    ? (int)$_GET['id_ficha']    : 0;

// Verificar que los datos existen
$aprendiz = $idAprendiz ? Usuario::buscarPorId($idAprendiz) : null;
$ficha    = $idFicha    ? Ficha::buscarPorId($idFicha)      : null;

// Fichas del instructor para el selector
$fichas     = Ficha::listarPorInstructor($idInstructor);
$aprendices = $idFicha ? Usuario::listarAprendices($idFicha) : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Observacion</title>
    <link rel="stylesheet" href="/proyecto/css/estilos.css">
</head>
<body>

<?php require __DIR__ . '/../navbar.php'; ?>

<div class="main">
<div class="contenedor" style="max-width:620px;">

    <div class="card">
        <div class="card-titulo">Registrar nueva observacion academica</div>

        <form method="POST" action="/proyecto/index.php?accion=crear_observacion" novalidate>

            <!-- Ficha -->
            <div class="form-grupo">
                <label>Ficha</label>
                <select name="id_ficha" id="sel-ficha" required
                        onchange="this.form.submit()">
                    <option value="">-- Selecciona una ficha --</option>
                    <?php foreach ($fichas as $f): ?>
                        <option value="<?= $f['id'] ?>"
                            <?= $idFicha === (int)$f['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($f['numero_ficha'] . ' - ' . $f['programa']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Aprendiz -->
            <div class="form-grupo">
                <label>Aprendiz</label>
                <select name="id_aprendiz" required>
                    <option value="">-- Selecciona un aprendiz --</option>
                    <?php foreach ($aprendices as $ap): ?>
                        <option value="<?= $ap['id'] ?>"
                            <?= $idAprendiz === (int)$ap['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($ap['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($idFicha && empty($aprendices)): ?>
                    <small style="color:var(--advertencia);">
                        Esta ficha no tiene aprendices asignados.
                    </small>
                <?php endif; ?>
            </div>

            <!-- Fecha -->
            <div class="form-grupo">
                <label>Fecha de la observacion</label>
                <input type="date" name="fecha" required
                       value="<?= date('Y-m-d') ?>"
                       max="<?= date('Y-m-d') ?>">
            </div>

            <!-- Descripcion -->
            <div class="form-grupo">
                <label>Descripcion de la observacion</label>
                <textarea name="descripcion" rows="5" required
                          placeholder="Describe el comportamiento, situacion o novedad academica del aprendiz..."></textarea>
            </div>

            <div style="display:flex; gap:12px;">
                <button type="submit" class="btn btn-primario">Guardar observacion</button>
                <a href="panel.php" class="btn btn-secundario">Cancelar</a>
            </div>

        </form>
    </div>

</div>
</div>

<script>
// Al cambiar la ficha en el selector, recargar la pagina para cargar aprendices
document.getElementById('sel-ficha').addEventListener('change', function() {
    const idFicha = this.value;
    if (idFicha) {
        window.location.href = 'observacion.php?id_ficha=' + idFicha;
    }
});
</script>

</body>
</html>
