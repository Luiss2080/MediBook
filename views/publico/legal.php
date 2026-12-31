<?php /** @var string $titulo @var string $intro @var array $bloques @var string $actualizado */ ?>
<section class="relative overflow-hidden bg-gradient-to-b from-papel to-white py-14">
  <div class="pointer-events-none absolute inset-0 fondo-cruces opacity-60"></div>
  <div class="relative mx-auto max-w-3xl px-6 text-center">
    <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-ciruela-700 text-mostaza-300"><?= icono('scroll-text', 'h-7 w-7') ?></span>
    <h1 class="mt-4 font-display text-4xl font-extrabold text-ciruela-900"><?= e($titulo) ?></h1>
    <p class="mx-auto mt-3 max-w-xl text-slate-700"><?= e($intro) ?></p>
    <p class="mt-2 text-xs font-bold uppercase tracking-wide text-ciruela-600">Actualizado: <?= e($actualizado) ?> · texto de ejemplo para una demostración</p>
    <div class="mt-8 space-y-4 text-left">
      <?php foreach ($bloques as $i => [$h, $t]): ?>
        <article class="boleto-simple rounded-2xl border border-ciruela-100 bg-white p-5 shadow-sm"><h2 class="flex items-center gap-2 font-display text-xl font-extrabold text-ciruela-900"><span class="grid h-7 w-7 place-items-center rounded-full bg-mostaza-300 text-sm"><?= $i + 1 ?></span><?= e($h) ?></h2><p class="mt-2 text-slate-700"><?= e($t) ?></p></article>
      <?php endforeach; ?>
    </div>
    <a href="/" class="btn-borde mt-8"><?= icono('arrow-left', 'h-4 w-4') ?>Volver al inicio</a>
  </div>
</section>
