<?php
use MediBook\Core\Vista;

/** @var string $titulo @var string $contenido */
$ventajas = [
    ['ticket', 'Boleto de horario libre', 'Eliges doctor y hora sin llamar a nadie.'],
    ['hourglass', 'Turno en vivo', 'Sabes cuántos faltan antes que tú.'],
    ['bell-ring', 'Aviso de hueco', 'Si se libera un horario antes, te enteras.'],
];
?>
<!DOCTYPE html>
<html lang="es-BO">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> · MediBook</title>
  <meta name="theme-color" content="#2b1640">
  <link rel="icon" href="/assets/img/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="min-h-screen bg-ciruela-950">
  <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute inset-0 bg-gradient-to-br from-ciruela-950 via-ciruela-800 to-ciruela-900"></div>
    <div class="absolute inset-0 fondo-cuadricula-claro opacity-50"></div>
    <div class="absolute -left-24 top-10 h-72 w-72 rounded-full bg-mostaza-400/25 blur-3xl"></div>
    <div class="absolute -right-24 bottom-0 h-80 w-80 rounded-full bg-jade-500/30 blur-3xl"></div>
  </div>
  <main class="relative z-10 mx-auto grid min-h-screen max-w-6xl items-center gap-10 px-4 py-8 lg:grid-cols-2">
    <section class="flex flex-col items-center gap-5 text-center text-white" aria-label="MediBook">
      <a href="/" class="flex items-center gap-3"><img src="/assets/img/logo.svg" alt="" class="h-12 w-12" width="48" height="48"><span class="font-display text-3xl font-extrabold">MediBook</span></a>
      <h2 class="hidden font-display text-4xl font-extrabold leading-tight lg:block">Tu salud, <span class="text-mostaza-300">anotada</span> y sin filas</h2>
      <div class="hidden w-full max-w-sm animate-flota lg:block"><?= Vista::parcial('partials/ilustracion_hero') ?></div>
      <ul class="hidden w-full grid-cols-3 gap-3 lg:grid">
        <?php foreach ($ventajas as $i => [$ic, $t, $d]): ?>
          <li class="animate-subir rounded-2xl bg-white/10 p-3 ring-1 ring-white/15 transition hover:-translate-y-1 hover:bg-white/15" style="animation-delay:<?= $i * 120 ?>ms"><span class="mx-auto grid h-10 w-10 place-items-center rounded-xl <?= ['bg-mostaza-400 text-ciruela-950', 'bg-jade-500', 'bg-ciruela-500'][$i] ?>"><?= icono($ic, 'h-5 w-5') ?></span><h3 class="mt-2 text-sm font-extrabold"><?= e($t) ?></h3><p class="text-xs text-ciruela-100"><?= e($d) ?></p></li>
        <?php endforeach; ?>
      </ul>
    </section>
    <div class="flex flex-col items-center gap-5">
      <div class="w-full max-w-md animate-subir overflow-hidden rounded-3xl bg-white shadow-2xl">
        <div class="flex h-2" aria-hidden="true"><span class="flex-1 bg-ciruela-600"></span><span class="flex-1 bg-mostaza-400"></span><span class="flex-1 bg-jade-500"></span></div>
        <div class="p-6 sm:p-8"><?= $contenido ?></div>
      </div>
      <?= Vista::parcial('partials/redes', ['clase' => 'flex justify-center gap-2', 'tam' => 'h-10 w-10']) ?>
      <p class="max-w-md text-center text-xs text-ciruela-200">Datos de ejemplo y pagos simulados. Los perfiles de redes son de ejemplo. <a href="/" class="font-bold text-mostaza-300 underline">Volver a la web</a></p>
    </div>
  </main>
  <script src="/assets/js/login.js" defer></script>
</body>
</html>
