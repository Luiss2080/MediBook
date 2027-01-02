<?php
use MediBook\Core\Ui;

/** @var ?array $c @var ?string $error @var string $codigo @var string $ci */
?>
<main class="relative overflow-hidden px-6 py-16">
  <div class="pointer-events-none absolute inset-0 renglones opacity-70"></div>
  <div class="relative mx-auto max-w-xl">
    <div class="titulo-seccion !mb-8"><span class="chip bg-mostaza-100 text-mostaza-700"><?= icono('hourglass', 'h-3.5 w-3.5') ?>Turno en vivo</span><h1 class="mt-3 font-display text-4xl font-extrabold text-ciruela-900">Sigue tu <span class="text-mostaza-600">turno</span></h1><p class="mt-2 text-slate-700">Escribe el código de tu cita y tu cédula.</p></div>
    <form method="get" action="/turno" class="mb-6 grid gap-3 rounded-2xl bg-white p-5 shadow-xl sm:grid-cols-2">
      <?= Ui::campo('codigo', 'Código de la cita', 'text', $codigo, 'required maxlength="8" autocomplete="off"', 'qr-code') ?>
      <?= Ui::campo('ci', 'Cédula de identidad', 'text', $ci, 'required maxlength="20" autocomplete="off"', 'id-card') ?>
      <button class="btn-primario sm:col-span-2"><?= icono('search', 'h-4 w-4') ?>Ver mi turno</button></form>
    <?php if ($error): ?><p role="alert" class="rounded-xl bg-red-50 px-4 py-3 text-center text-sm font-bold text-red-700"><?= e($error) ?></p><?php endif; ?>
    <?php if (!$c): ?>
      <ol class="mt-6 grid gap-3 sm:grid-cols-3">
        <?php foreach ([['qr-code', 'Tu código', 'Lo recibes al reservar y también está en tu panel.', 'bg-ciruela-100 text-ciruela-700'], ['armchair', 'Llegas', 'Recepción te da tu número de turno.', 'bg-mostaza-100 text-mostaza-700'], ['bell-ring', 'Sigues la fila', 'Ves cuántos faltan y la espera estimada.', 'bg-jade-100 text-jade-700']] as $i => [$ic, $t, $d, $col]): ?>
          <li class="boleto animate-subir bg-white p-4 text-center shadow-md" style="animation-delay:<?= $i * 120 ?>ms"><span class="icono-vivo mx-auto grid h-12 w-12 place-items-center rounded-2xl <?= $col ?>"><?= icono($ic, 'h-6 w-6') ?></span><p class="mt-2 font-display text-lg font-extrabold text-ciruela-900"><?= e($t) ?></p><p class="mt-1 text-xs text-slate-600"><?= e($d) ?></p></li>
        <?php endforeach; ?>
      </ol>
    <?php endif; ?>
    <?php if ($c): $espera = isset($c['delante']) ? $c['delante'] * (int) $c['duracion_min'] : null; ?>
      <article class="boleto overflow-hidden bg-white shadow-2xl">
        <div class="bg-gradient-to-r from-ciruela-600 to-ciruela-800 px-6 py-5 text-center text-white"><p class="text-xs font-bold uppercase tracking-widest text-mostaza-300">Hola, <?= e($c['nombres']) ?></p>
          <p class="font-display text-5xl font-extrabold"><?= $c['turno'] ? 'Turno ' . (int) $c['turno'] : e(substr($c['inicio'], 11, 5)) ?></p><p class="mt-1 text-sm text-ciruela-100"><?= e(fecha($c['inicio'], true)) ?></p></div>
        <div class="space-y-3 p-6 text-center">
          <p><?= Ui::estado($c['estado']) ?></p>
          <p class="text-sm"><strong><?= e($c['doctor']) ?></strong> · <?= e($c['especialidad']) ?> · <?= e($c['consultorio']) ?></p>
          <?php if ($c['estado'] === 'en_sala'): ?>
            <p class="rounded-xl bg-mostaza-100 px-4 py-3 font-bold text-mostaza-700"><?= $c['delante'] === 0 ? 'Sigues tú: acércate al consultorio.' : 'Hay ' . (int) $c['delante'] . ' persona(s) antes que tú · espera estimada ' . (int) $espera . ' min' ?></p>
          <?php elseif (in_array($c['estado'], ['pendiente', 'confirmada'], true)): ?>
            <p class="text-sm text-slate-700">Cuando llegues, recepción te dará tu número de turno y aquí verás cuántos faltan.</p>
          <?php endif; ?>
        </div>
      </article>
    <?php endif; ?>
  </div>
</main>
