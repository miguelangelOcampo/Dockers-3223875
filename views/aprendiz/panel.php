<?php
// ============================================================
// views/aprendiz/panel.php
// Panel del aprendiz: solo puede ver sus propias observaciones
// ============================================================

require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../models/Observacion.php';
require_once __DIR__ . '/../../models/Usuario.php';
require_once __DIR__ . '/../../models/Ficha.php';

requerirRol('APRENDIZ');

$usuario    = obtenerUsuarioSesion();
$idAprendiz = (int)$usuario['id'];

// Datos completos del aprendiz para mostrar su ficha
$datosAprendiz = Usuario::buscarPorId($idAprendiz);
$ficha         = $datosAprendiz['id_ficha']
                    ? Ficha::buscarPorId((int)$datosAprendiz['id_ficha'])
                    : null;

// Obtener todas las observaciones del aprendiz
$observaciones = Observacion::listarPorAprendiz($idAprendiz);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Observaciones</title>
    <link rel="stylesheet" href="/proyecto/css/estilos.css">
</head>
<body>

<?php require __DIR__ . '/../navbar.php'; ?>

<div class="main">
<div class="contenedor">

    <!-- Informacion del aprendiz -->
    <div class="card">
        <div class="card-titulo">Mi informacion</div>
        <p><strong>Nombre:</strong> <?= htmlspecialchars($datosAprendiz['nombre']) ?></p>
        <p><strong>Correo:</strong> <?= htmlspecialchars($datosAprendiz['correo']) ?></p>
        <?php if ($ficha): ?>
            <p style="margin-top:8px;">
                <strong>Ficha:</strong>
                <?= htmlspecialchars($ficha['numero_ficha']) ?> &mdash;
                <?= htmlspecialchars($ficha['programa']) ?>
            </p>
        <?php else: ?>
            <p style="margin-top:8px; color:var(--texto-suave);">
                Aun no estas asignado a una ficha.
            </p>
        <?php endif; ?>
    </div>

    <!-- Observaciones academicas -->
    <div class="card">
        <div class="card-titulo">
            Mis observaciones academicas
            <span style="font-weight:400; color:var(--texto-suave); font-size:.9rem;">
                (<?= count($observaciones) ?> registros)
            </span>
        </div>

        <?php if (empty($observaciones)): ?>
            <div class="alerta alerta-info">
                No tienes observaciones registradas hasta el momento.
            </div>
        <?php else: ?>
        <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Instructor</th>
                    <th>Ficha / Programa</th>
                    <th>Observacion</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($observaciones as $obs): ?>
                <tr>
                    <td style="white-space:nowrap;">
                        <?php
                        // Formatear fecha a dd/mm/aaaa
                        $dt = DateTime::createFromFormat('Y-m-d', $obs['fecha']);
                        echo $dt ? $dt->format('d/m/Y') : htmlspecialchars($obs['fecha']);
                        ?>
                    </td>
                    <td><?= htmlspecialchars($obs['nombre_instructor']) ?></td>
                    <td>
                        <?= htmlspecialchars($obs['numero_ficha']) ?><br>
                        <small style="color:var(--texto-suave);">
                            <?= htmlspecialchars($obs['programa']) ?>
                        </small>
                    </td>
                    <td><?= nl2br(htmlspecialchars($obs['descripcion'])) ?></td>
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
