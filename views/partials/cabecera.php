<?php
use MediBook\Core\Vista;

/** @var string $wa @var string $tel @var string $dir */
$nav = [['Especialidades', '#especialidades'], ['Buscar cita', '#buscar'], ['Doctores', '#doctores'], ['Tu turno', '/turno'], ['Preguntas', '#preguntas']];
?>
<div class="hidden bg-ciruela-950 text-xs text-ciruela-100 md:block">
  <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-6 py-2">
    <p class="flex items-center gap-4"><span class="inline-flex items-center gap-1.5"><?= icono('phone', 'h-3.5 w-3.5 text-mostaza-300') ?><?= e($tel) ?></span><span class="inline-flex items-center gap-1.5"><?= icono('map-pin', 'h-3.5 w-3.5 text-mostaza-300') ?><?= e($dir) ?></span><span class="inline-flex items-center gap-1.5"><?= icono('clock', 'h-3.5 w-3.5 text-mostaza-300') ?>Lun a vie 8:00–18:00 · Sáb 9:00–12:00</span></p>
    <?= Vista::parcial('partials/redes', ['clase' => 'flex gap-1.5', 'tam' => 'h-7 w-7']) ?>
  </div>
</div>
<header class="sticky top-0 z-40 border-b border-ciruela-100 bg-white/95 backdrop-blur">
  <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 sm:px-6">
    <a href="/" class="flex items-center gap-2.5"><img src="/assets/img/logo.svg" alt="" class="h-10 w-10" width="40" height="40"><span class="font-display text-2xl font-extrabold text-ciruela-900">Medi<span class="text-mostaza-600">Book</span></span></a>
    <nav class="hidden items-center gap-1 lg:flex" aria-label="Principal"><?php foreach ($nav as [$t, $u]): ?><a href="<?= e(str_starts_with($u, '#') ? '/' . $u : $u) ?>" class="rounded-full px-3.5 py-2 text-sm font-bold text-ciruela-800 transition hover:bg-mostaza-100"><?= e($t) ?></a><?php endforeach; ?></nav>
    <div class="flex items-center gap-2"><a href="/ingresar" class="btn-borde hidden !py-2 sm:inline-flex"><?= icono('log-in', 'h-4 w-4') ?>Ingresar</a><a href="/#buscar" class="btn-primario !py-2"><?= icono('calendar-plus', 'h-4 w-4') ?><span class="hidden xs:inline sm:inline">Reservar</span></a>
      <button type="button" data-menu-publico class="rounded-xl p-2 text-ciruela-800 hover:bg-ciruela-50 lg:hidden" aria-label="Abrir el menú"><?= icono('menu') ?></button></div>
  </div>
  <nav id="menu-publico" class="hidden border-t border-ciruela-100 bg-white px-4 pb-4 lg:hidden" aria-label="Menú móvil">
    <?php foreach ($nav as [$t, $u]): ?><a href="<?= e(str_starts_with($u, '#') ? '/' . $u : $u) ?>" class="block rounded-xl px-3 py-3 text-center font-bold text-ciruela-800 hover:bg-mostaza-100"><?= e($t) ?></a><?php endforeach; ?>
    <a href="/ingresar" class="btn-borde mt-2 w-full"><?= icono('log-in', 'h-4 w-4') ?>Ingresar</a>
  </nav>
</header>
