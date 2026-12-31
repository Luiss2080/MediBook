<?php /** @var int $codigo @var string $titulo @var string $texto */ ?>
<main class="relative grid min-h-screen place-items-center overflow-hidden bg-papel p-6 text-center">
  <div class="pointer-events-none absolute inset-0 renglones opacity-70"></div>
  <div class="relative max-w-md rounded-3xl border-2 border-dashed border-ciruela-300 bg-white p-10 shadow-xl">
    <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-mostaza-400 text-ciruela-950"><?= icono('ticket', 'h-8 w-8') ?></span>
    <p class="mt-4 font-display text-6xl font-extrabold text-ciruela-700"><?= (int) $codigo ?></p>
    <h1 class="mt-2 font-display text-2xl font-extrabold"><?= e($titulo) ?></h1>
    <p class="mt-2 text-slate-600"><?= e($texto) ?></p>
    <a href="/" class="btn-primario mt-6"><?= icono('house', 'h-4 w-4') ?>Volver al inicio</a>
  </div>
</main>
