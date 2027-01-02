<?php
use MediBook\Core\Vista;

/** @var string $titulo @var string $contenido */
$d = get_defined_vars() + ['wa' => \MediBook\Services\Ajustes::get('whatsapp'), 'tel' => \MediBook\Services\Ajustes::get('telefono'), 'dir' => \MediBook\Services\Ajustes::get('direccion'), 'clinica' => \MediBook\Services\Ajustes::get('clinica')];
?>
<!DOCTYPE html>
<html lang="es-BO">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> · MediBook</title>
  <meta name="description" content="Busca doctor y horario libre, reserva tu cita médica en Santa Cruz de la Sierra y sigue tu turno en vivo. Datos de ejemplo.">
  <meta name="theme-color" content="#3d2054">
  <link rel="icon" href="/assets/img/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="bg-papel">
<?= Vista::parcial('partials/cabecera', $d) ?>
<?php if (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) !== '/'): ?><?= Vista::parcial('partials/migas', $d) ?><?php endif; ?>
<?= $contenido ?>
<?= Vista::parcial('partials/pie', $d) ?>
<?= Vista::parcial('partials/mascota', $d) ?>
<?= Vista::parcial('partials/buscador') ?>
<?= Vista::parcial('partials/cookies') ?>
<script src="/assets/js/app.js" defer></script>
<script src="/assets/js/movimiento.js" defer></script>
<script src="/assets/js/turnos.js" defer></script>
<script src="/assets/js/inicio.js" defer></script>
<script src="/assets/js/cabecera.js" defer></script>
<script src="/assets/js/buscador.js" defer></script>
<script src="/assets/js/pie.js" defer></script>
<script src="/assets/js/chat-flujo.js" defer></script>
<script src="/assets/js/chat.js" defer></script>
<script src="/assets/js/whatsapp.js" defer></script>
<script src="/assets/js/chequeo.js" defer></script>
</body>
</html>
