<?php
use MediBook\Core\Vista;

/** @var string $titulo @var string $contenido */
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
<body class="relative min-h-screen overflow-x-hidden bg-ciruela-950">
  <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-ciruela-950 via-ciruela-800 to-ciruela-900"></div>
  <div class="pointer-events-none absolute inset-0 fondo-cuadricula-claro opacity-50"></div>
  <div class="pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-mostaza-400/25 blur-3xl"></div>
  <div class="pointer-events-none absolute -right-24 bottom-0 h-80 w-80 rounded-full bg-jade-500/25 blur-3xl"></div>
  <div class="pointer-events-none absolute right-[8%] top-[12%] hidden rotate-6 animate-flota lg:block" aria-hidden="true">
    <div class="boleto flex w-48 items-center gap-3 bg-mostaza-400 px-5 py-4 text-ciruela-950 shadow-2xl"><?= icono('ticket', 'h-7 w-7') ?><div><p class="text-[10px] font-extrabold uppercase tracking-widest">Turno</p><p class="font-display text-3xl font-extrabold leading-none">A-014</p></div></div>
  </div>
  <div class="pointer-events-none absolute bottom-[10%] left-[7%] hidden -rotate-6 animate-flota lg:block" aria-hidden="true" style="animation-delay:1.5s">
    <div class="rounded-2xl bg-white/90 p-4 text-ciruela-900 shadow-2xl"><?= icono('calendar-check', 'h-8 w-8 text-jade-600') ?><p class="mt-2 text-xs font-bold">Cita confirmada</p><p class="text-[11px] text-slate-600">Hoy · 09:30</p></div>
  </div>
  <main class="relative z-10 flex min-h-screen flex-col items-center justify-center gap-6 px-4 py-10">
    <a href="/" class="flex items-center gap-3 text-white"><img src="/assets/img/logo.svg" alt="" class="h-12 w-12" width="48" height="48"><span class="font-display text-3xl font-extrabold">MediBook</span></a>
    <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl sm:p-8"><?= $contenido ?></div>
    <?= Vista::parcial('partials/redes', ['clase' => 'flex justify-center gap-2', 'tam' => 'h-10 w-10']) ?>
    <p class="max-w-md text-center text-xs text-ciruela-200">Datos de ejemplo y pagos simulados. Los perfiles de redes son de ejemplo. <a href="/" class="font-bold text-mostaza-300 underline">Volver a la web</a></p>
  </main>
  <script src="/assets/js/login.js" defer></script>
</body>
</html>
