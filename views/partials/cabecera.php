<?php
use MediBook\Core\Auth;
use MediBook\Core\Ilustracion;
use MediBook\Core\Vista;
use MediBook\Http\Menu;

/** @var string $tel @var string $dir */
$grupos = Menu::grupos();
$usuario = Auth::usuario();
?>
<div class="hidden bg-ciruela-950 text-xs text-ciruela-100 md:block">
  <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-6 py-2">
    <p class="flex items-center gap-4"><span class="inline-flex items-center gap-1.5"><?= icono('phone', 'h-3.5 w-3.5 text-mostaza-300') ?><?= e($tel) ?></span><span class="inline-flex items-center gap-1.5"><?= icono('map-pin', 'h-3.5 w-3.5 text-mostaza-300') ?><?= e($dir) ?></span><span class="inline-flex items-center gap-1.5"><?= icono('clock', 'h-3.5 w-3.5 text-mostaza-300') ?>Lun a vie 8:00–18:00 · Sáb 9:00–12:00</span></p>
    <?= Vista::parcial('partials/redes', ['clase' => 'flex gap-1.5', 'tam' => 'h-7 w-7']) ?>
  </div>
</div>
<header class="sticky top-0 z-40 border-b border-ciruela-100 bg-white/95 shadow-sm backdrop-blur" id="cabecera">
  <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-2.5 sm:px-6">
    <a href="/" class="flex items-center gap-2.5 rounded-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-mostaza-500"><img src="/assets/img/logo.svg" alt="" class="h-10 w-10" width="40" height="40"><span class="font-display text-2xl font-extrabold text-ciruela-900">Medi<span class="text-mostaza-600">Book</span></span></a>
    <nav class="hidden items-center gap-0.5 lg:flex" aria-label="Principal">
      <?php foreach ($grupos as $g): ?>
        <button type="button" data-grupo="<?= e($g['id']) ?>" aria-expanded="false" aria-controls="panel-<?= e($g['id']) ?>" class="group inline-flex items-center gap-1.5 rounded-full px-3.5 py-2 text-sm font-bold text-ciruela-800 transition hover:bg-mostaza-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-mostaza-500 aria-expanded:bg-ciruela-700 aria-expanded:text-white">
          <?= e($g['titulo']) ?><?= icono('chevron-down', 'h-4 w-4 transition-transform duration-200 group-aria-expanded:rotate-180') ?></button>
      <?php endforeach; ?>
    </nav>
    <div class="flex items-center gap-2">
      <button type="button" data-abrir-buscador class="inline-flex h-10 items-center gap-2 rounded-full border-2 border-ciruela-200 px-3 text-sm text-slate-600 transition hover:border-ciruela-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-mostaza-500" aria-label="Buscar en la web" title="Buscar (Ctrl K)"><?= icono('search', 'h-4 w-4 text-ciruela-700') ?><kbd class="hidden rounded bg-ciruela-100 px-1.5 text-[10px] font-bold text-ciruela-800 xl:inline">Ctrl K</kbd></button>
      <details id="cuenta" class="relative hidden sm:block">
        <summary class="grid h-10 w-10 cursor-pointer list-none place-items-center rounded-full border-2 border-ciruela-200 text-ciruela-800 transition hover:border-ciruela-600 hover:bg-ciruela-50 [&::-webkit-details-marker]:hidden" aria-label="Menú de mi cuenta" title="Mi cuenta"><?= icono('user-round', 'h-5 w-5') ?></summary>
        <div class="absolute right-0 top-12 z-50 w-72 animate-subir rounded-2xl border-b-4 border-mostaza-400 bg-white p-2 shadow-2xl"><?= Vista::parcial('partials/menu_cuenta', ['usuario' => $usuario]) ?></div>
      </details>
      <a href="/#buscar" class="btn-primario hidden !py-2.5 shadow-lg shadow-ciruela-700/30 sm:inline-flex"><?= icono('calendar-plus', 'h-4 w-4') ?>Reservar cita</a>
      <button type="button" data-menu-publico aria-expanded="false" aria-controls="cajon" class="grid h-10 w-10 place-items-center rounded-full bg-ciruela-700 text-white lg:hidden focus-visible:outline focus-visible:outline-2 focus-visible:outline-mostaza-500" aria-label="Abrir el menú"><?= icono('menu', 'h-5 w-5') ?></button>
    </div>
  </div>
  <div class="relative hidden lg:block">
    <?php foreach ($grupos as $g): $n = count($g['items']); ?>
      <div id="panel-<?= e($g['id']) ?>" role="region" aria-label="Menú <?= e($g['titulo']) ?>" hidden class="absolute inset-x-0 top-0 z-50 animate-subir border-b-4 border-mostaza-400 bg-white shadow-2xl">
        <span data-flecha aria-hidden="true" class="absolute -top-2 z-10 h-4 w-4 -translate-x-1/2 rotate-45 rounded-sm bg-mostaza-400"></span>
        <div class="relative mx-auto max-w-7xl overflow-hidden px-6 py-6">
          <div class="pointer-events-none absolute inset-0 renglones opacity-40"></div>
          <p class="relative mb-3 flex items-center gap-2 text-xs font-extrabold uppercase tracking-widest text-ciruela-600"><?= icono($g['icono'], 'h-4 w-4') ?><?= e($g['titulo']) ?><span class="rounded-full bg-mostaza-200 px-2 py-0.5 text-ciruela-900"><?= $n ?></span></p>
          <div class="relative grid grid-cols-[1fr_19rem] gap-5">
          <div class="grid content-start gap-2 <?= $n >= 4 ? 'grid-cols-2' : 'grid-cols-1' ?>">
            <?php foreach ($g['items'] as $it): ?>
              <a href="<?= e($it['u']) ?>" data-prev-t="<?= e($it['t']) ?>" data-prev-d="<?= e($it['d']) ?>" data-prev-x="<?= e($it['x'] ?? '') ?>" class="group flex items-center gap-3 rounded-2xl border border-transparent p-3 transition hover:border-mostaza-300 hover:bg-mostaza-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-mostaza-500">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-ciruela-100 text-ciruela-700 transition group-hover:bg-ciruela-700 group-hover:text-mostaza-300"><?= icono($it['i'], 'h-5 w-5') ?></span>
                <span class="min-w-0"><span class="block text-sm font-extrabold text-ciruela-900"><?= e($it['t']) ?></span><span class="line-clamp-2 text-xs text-slate-600"><?= e($it['d']) ?></span></span></a>
            <?php endforeach; ?>
          </div>
          <?php $p = $g['items'][0]; ?>
          <aside data-previa class="boleto flex flex-col items-center rounded-2xl bg-gradient-to-br from-ciruela-700 to-ciruela-950 p-4 text-center text-white" aria-live="polite">
            <span class="rounded-2xl bg-papel px-2"><?= Ilustracion::de($p['i']) ?></span>
            <p data-previa-t class="mt-3 font-display text-lg font-extrabold"><?= e($p['t']) ?></p>
            <p data-previa-d class="mt-1 text-xs text-ciruela-100"><?= e($p['d']) ?></p>
            <p data-previa-x class="mt-2 rounded-full bg-mostaza-400 px-3 py-1 text-xs font-extrabold text-ciruela-950 empty:hidden"><?= e($p['x'] ?? '') ?></p>
            <a data-previa-a href="<?= e($p['u']) ?>" class="mt-3 inline-flex items-center gap-1.5 text-xs font-extrabold text-mostaza-300 hover:underline">Abrir<?= icono('arrow-right', 'h-3.5 w-3.5') ?></a>
          </aside>
          </div>
          <div class="relative mt-4 flex items-center justify-between gap-4 rounded-2xl bg-ciruela-900 px-5 py-3 text-sm text-ciruela-100"><p class="flex items-center gap-2"><?= icono('ticket', 'h-4 w-4 text-mostaza-300') ?>Toma tu boleto de horario libre: sin filas ni llamadas.</p><a href="/#buscar" class="btn-primario !py-2 !text-xs">Reservar cita<?= icono('arrow-right', 'h-3.5 w-3.5') ?></a></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</header>
<div id="cajon" hidden class="fixed inset-0 z-[80] lg:hidden" role="dialog" aria-modal="true" aria-label="Menú principal">
  <div data-cajon-cerrar class="absolute inset-0 bg-ciruela-950/70 backdrop-blur-sm"></div>
  <aside class="absolute inset-0 flex flex-col bg-white shadow-2xl sm:left-auto sm:w-[24rem]">
    <div class="flex items-center justify-between border-b border-ciruela-100 px-4 py-3"><span class="font-display text-xl font-extrabold text-ciruela-900">Medi<span class="text-mostaza-600">Book</span></span><button type="button" data-cajon-cerrar class="grid h-10 w-10 place-items-center rounded-full bg-ciruela-50 text-ciruela-800" aria-label="Cerrar el menú"><?= icono('x', 'h-5 w-5') ?></button></div>
    <nav class="flex-1 space-y-1 overflow-y-auto p-3" aria-label="Menú móvil">
      <button type="button" data-abrir-buscador class="campo mb-2 flex items-center gap-2 !text-slate-500"><?= icono('search', 'h-4 w-4') ?>Buscar en MediBook…</button>
      <?php foreach ($grupos as $g): ?>
        <div class="rounded-2xl border border-ciruela-100">
          <button type="button" data-acordeon="m-<?= e($g['id']) ?>" aria-expanded="false" class="group flex w-full items-center gap-3 px-3 py-3 text-left font-extrabold text-ciruela-900"><span class="grid h-9 w-9 place-items-center rounded-xl bg-mostaza-200 text-ciruela-800"><?= icono($g['icono'], 'h-5 w-5') ?></span><span class="flex-1"><?= e($g['titulo']) ?></span><?= icono('chevron-down', 'h-4 w-4 transition-transform group-aria-expanded:rotate-180') ?></button>
          <ul id="m-<?= e($g['id']) ?>" hidden class="space-y-0.5 px-2 pb-2">
            <?php foreach ($g['items'] as $it): ?><li><a href="<?= e($it['u']) ?>" class="flex items-center gap-3 rounded-xl px-2 py-2 hover:bg-mostaza-50"><span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-ciruela-100 text-ciruela-700"><?= icono($it['i'], 'h-4 w-4') ?></span><span class="min-w-0"><span class="block text-sm font-bold text-ciruela-900"><?= e($it['t']) ?></span><span class="block text-xs text-slate-600"><?= e($it['d']) ?></span></span></a></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </nav>
    <div class="space-y-2 border-t border-ciruela-100 p-3"><a href="/#buscar" class="btn-primario w-full"><?= icono('calendar-plus', 'h-4 w-4') ?>Reservar cita</a><a href="<?= $usuario ? e(Auth::inicio($usuario['rol'])) : '/ingresar' ?>" class="btn-borde w-full"><?= icono($usuario ? 'layout-dashboard' : 'log-in', 'h-4 w-4') ?><?= $usuario ? 'Ir a mi panel' : 'Ingresar' ?></a></div>
  </aside>
</div>
