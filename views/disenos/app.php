<?php
use MediBook\Core\Ui;
use MediBook\Core\Util;
use MediBook\Core\Vista;
use MediBook\Panel\Presentar;

/** @var array $usuario @var array $menu @var string $titulo @var string $contenido @var string $ruta */
$roles = Presentar::roles();
$principal = $usuario['rol'] === 'paciente' ? ['Reservar cita', '/panel/reservar', 'calendar-plus'] : ($usuario['rol'] === 'doctor' ? ['Sala de turnos', '/panel/sala', 'armchair'] : ['Nueva cita', '/panel/reservar', 'calendar-plus']);
$rapidos = $usuario['rol'] === 'paciente' ? [['Mis citas', '/panel/citas', 'calendar-days']] : [['Citas', '/panel/citas', 'calendar-days'], ['Pacientes', '/panel/pacientes', 'users-round']];
if ($usuario['rol'] === 'doctor') {
    $rapidos = [['Mi agenda', '/panel/citas', 'calendar-days'], ['Historial', '/panel/consultas', 'clipboard-list']];
}
$sinLeer = \MediBook\Services\Notificaciones::sinLeer((int) $usuario['id']);
?>
<!DOCTYPE html>
<html lang="es-BO" class="bg-papel">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title><?= e($titulo) ?> · MediBook</title>
  <meta name="theme-color" content="#3d2054">
  <link rel="icon" href="/assets/img/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="min-h-screen">
<a href="#principal" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[70] focus:rounded-xl focus:bg-white focus:p-3">Saltar al contenido</a>
<div id="velo" class="fixed inset-0 z-30 hidden bg-ciruela-950/60 lg:hidden"></div>
<aside id="lateral" class="no-print fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col gap-3 bg-ciruela-950 p-3 text-ciruela-100 shadow-2xl transition-transform duration-300 lg:translate-x-0" aria-label="Menú principal">
  <div class="flex items-center gap-3 rounded-2xl bg-gradient-to-br from-ciruela-500 via-ciruela-700 to-ciruela-900 p-3 shadow-lg ring-1 ring-white/10">
    <a href="/panel" class="flex min-w-0 flex-1 items-center gap-3"><img src="/assets/img/logo.svg" alt="" class="h-11 w-11 rounded-xl bg-white/15 p-1" width="44" height="44">
      <span class="min-w-0"><span class="block font-display text-xl font-extrabold leading-none text-white">MediBook</span><span class="text-[11px] font-semibold text-mostaza-300">Cuaderno de turnos</span></span></a>
    <button type="button" data-plegar class="grid h-9 w-9 place-items-center rounded-xl bg-white/15 text-white transition hover:bg-white/25" aria-label="Plegar el menú"><?= icono('panel-left') ?></button>
  </div>
  <nav class="-mr-1 flex-1 space-y-3 overflow-y-auto pr-1">
    <?php foreach ($menu as $g): ?>
      <details data-grupo="<?= e($g['titulo']) ?>" class="group rounded-2xl bg-white/[.06] ring-1 ring-white/10" open>
        <summary class="flex cursor-pointer list-none items-center gap-3 rounded-2xl px-3 py-2.5 transition hover:bg-white/5">
          <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-mostaza-300 to-mostaza-500 text-ciruela-950 shadow-md"><?= icono($g['icono'], 'h-5 w-5') ?></span>
          <span class="min-w-0 flex-1"><span class="block text-sm font-extrabold uppercase tracking-wide text-white"><?= e($g['titulo']) ?></span><span class="block truncate text-xs text-ciruela-300"><?= e($g['sub']) ?></span></span>
          <?= icono('chevron-down', 'h-4 w-4 text-ciruela-300 transition group-open:rotate-180') ?>
        </summary>
        <ul class="mb-3 ml-[1.35rem] mr-3 space-y-1 border-l-2 border-dotted border-white/20 pl-3">
          <?php foreach ($g['items'] as [$et, $url, $ic, $n]):
            $activo = $url === $ruta; ?>
            <li class="relative"><?php if ($activo): ?><span class="absolute -left-[1.05rem] top-1/2 h-2.5 w-2.5 -translate-y-1/2 rounded-full bg-mostaza-400 ring-4 ring-ciruela-950"></span><?php endif; ?>
              <a href="<?= e($url) ?>" <?= $activo ? 'aria-current="page"' : '' ?> class="flex items-center gap-2.5 rounded-xl border px-2 py-1.5 text-sm font-semibold transition <?= $activo ? 'border-mostaza-400 bg-ciruela-600/40 text-white' : 'border-transparent text-ciruela-100 hover:bg-white/5 hover:text-white' ?>">
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg <?= $activo ? 'bg-mostaza-400 text-ciruela-950' : 'bg-white/10 text-mostaza-200' ?>"><?= icono($ic, 'h-4 w-4') ?></span><span class="flex-1"><?= e($et) ?></span>
                <?php if ($n !== null): ?><span class="rounded-full <?= $activo ? 'bg-white/25' : 'bg-white/10' ?> px-2 py-0.5 text-xs font-bold"><?= (int) $n ?></span><?php endif; ?>
              </a></li>
          <?php endforeach; ?>
        </ul>
      </details>
    <?php endforeach; ?>
  </nav>
  <?= Vista::parcial('partials/redes', ['clase' => 'flex justify-center gap-1.5', 'tam' => 'h-8 w-8']) ?>
  <div class="rounded-2xl bg-white/[.06] p-3 ring-1 ring-white/10">
    <div class="flex items-center gap-3"><span class="relative grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-jade-500 to-ciruela-500 text-sm font-extrabold text-white"><?= e(Util::iniciales($usuario['nombre'])) ?><span class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full bg-emerald-400 ring-2 ring-ciruela-950" title="En línea"></span></span>
      <span class="min-w-0"><span class="block truncate text-sm font-bold text-white"><?= e($usuario['nombre']) ?></span><span class="block text-xs text-ciruela-300"><?= e($roles[$usuario['rol']]) ?></span></span></div>
    <form method="post" action="/salir" class="mt-3"><?= csrf() ?><button class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-ciruela-600 to-ciruela-800 px-3 py-2.5 text-sm font-bold text-white transition hover:from-ciruela-500 hover:to-ciruela-700"><?= icono('log-out', 'h-4 w-4') ?>Cerrar sesión<?= icono('chevron-right', 'ml-auto h-4 w-4') ?></button></form>
  </div>
</aside>

<div class="con-lateral flex min-h-screen flex-col transition-[padding] duration-300 lg:pl-72">
  <header class="no-print sticky top-0 z-20 border-b border-ciruela-100 border-t-4 border-t-mostaza-400 bg-white/90 backdrop-blur">
    <div class="flex flex-nowrap items-center gap-2 px-3 py-3 sm:gap-3 sm:px-6">
      <button type="button" data-menu class="rounded-xl p-2 text-ciruela-700 hover:bg-ciruela-50 lg:hidden" aria-label="Abrir el menú"><?= icono('menu') ?></button>
      <button type="button" data-plegar-abrir class="hidden rounded-xl p-2 text-ciruela-700 hover:bg-ciruela-50" aria-label="Mostrar el menú"><?= icono('panel-left') ?></button>
      <span class="hidden h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-ciruela-500 to-ciruela-800 text-white shadow-md sm:grid"><?= icono('notebook-tabs', 'h-6 w-6') ?></span>
      <p class="hidden min-w-0 items-center gap-2 text-base font-bold leading-tight md:flex">Panel de control<span class="rounded-full bg-mostaza-100 px-2.5 py-0.5 text-[11px] font-extrabold uppercase tracking-wide text-mostaza-700"><?= e($titulo) ?></span></p>
      <button type="button" data-paleta class="flex min-w-0 flex-1 basis-40 items-center gap-3 rounded-full border border-ciruela-100 bg-white px-4 py-2 text-left text-sm text-slate-500 shadow-sm transition hover:border-ciruela-300 lg:max-w-[15rem]">
        <?= icono('search', 'h-4 w-4 text-ciruela-500') ?><span class="min-w-0 flex-1 truncate whitespace-nowrap">Buscar módulo…</span><kbd class="hidden shrink-0 whitespace-nowrap rounded-md border border-ciruela-200 bg-ciruela-50 px-1.5 text-xs font-bold text-ciruela-700 sm:block">Ctrl K</kbd>
      </button>
      <div class="ml-auto flex shrink-0 flex-nowrap items-center justify-end gap-2">
        <?php foreach ($rapidos as [$et, $url, $ic]): ?><a href="<?= e($url) ?>" class="hidden items-center gap-1.5 rounded-full border border-ciruela-100 bg-white px-3 py-2 text-sm font-semibold text-ciruela-800 shadow-sm transition hover:border-ciruela-300 xl:flex"><?= icono($ic, 'h-4 w-4 text-ciruela-500') ?><?= e($et) ?></a><?php endforeach; ?>
        <a href="<?= e($principal[1]) ?>" aria-label="<?= e($principal[0]) ?>" class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-mostaza-400 to-mostaza-500 px-3 py-2 text-sm font-extrabold text-ciruela-950 shadow-md transition hover:-translate-y-0.5 sm:px-4"><?= icono($principal[2], 'h-4 w-4') ?><span class="hidden sm:inline"><?= e($principal[0]) ?></span></a>
        <span class="hidden items-center gap-2 whitespace-nowrap rounded-full border border-ciruela-100 bg-white px-3 py-2 text-sm font-semibold text-ciruela-800 shadow-sm lg:flex"><?= icono('calendar', 'h-4 w-4 text-ciruela-500') ?><?= e(substr(fecha(date('Y-m-d H:i:s')), 0, -5)) ?><span class="text-slate-400">·</span><span data-reloj class="font-bold tabular-nums text-jade-700"><?= date('H:i') ?></span></span>
        <a href="/panel/notificaciones" class="relative rounded-xl p-2 text-ciruela-700 hover:bg-ciruela-50" aria-label="Avisos"><?= icono('bell') ?>
          <?php if ($sinLeer): ?><span class="absolute right-1 top-1 grid h-4 min-w-4 place-items-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white"><?= (int) $sinLeer ?></span><?php endif; ?></a>
      </div>
    </div>
  </header>
  <main id="principal" class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6">
    <?= Ui::avisos() ?>
    <?= $contenido ?>
  </main>
  <footer class="no-print border-t border-ciruela-100 px-6 py-5 text-center text-xs text-slate-600">
    <?= Vista::parcial('partials/redes', ['clase' => 'mb-3 flex justify-center gap-2', 'tam' => 'h-8 w-8', 'fondo' => 'bg-ciruela-100 text-ciruela-800 hover:bg-mostaza-400']) ?>
    MediBook: los datos de pacientes, doctores y cobros son de ejemplo y los pagos son simulados. · Hora de Bolivia (UTC-4)</footer>
</div>

<div id="paleta" data-ventana hidden class="fixed inset-0 z-50 hidden items-start justify-center bg-ciruela-950/60 p-4 pt-24 backdrop-blur-sm [&:not([hidden])]:flex" role="dialog" aria-modal="true" aria-label="Buscar una sección">
  <div class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl">
    <div class="flex items-center gap-3 border-b border-ciruela-100 px-4"><?= icono('search', 'h-5 w-5 text-ciruela-500') ?><input class="w-full border-0 py-4 text-sm outline-none focus:ring-0" placeholder="Ir a… (citas, pacientes, cobros)" aria-label="Buscar una sección" autocomplete="off"></div>
    <ul class="max-h-80 overflow-y-auto p-2">
      <?php foreach ($menu as $g): foreach ($g['items'] as [$et, $url, $ic]): ?>
        <li><a data-paleta-item="<?= e($et . ' ' . $g['titulo']) ?>" href="<?= e($url) ?>" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold hover:bg-ciruela-50"><?= icono($ic, 'h-4 w-4 text-ciruela-500') ?><?= e($et) ?><span class="ml-auto text-xs font-normal text-slate-500"><?= e($g['titulo']) ?></span></a></li>
      <?php endforeach; endforeach; ?>
      <li data-paleta-vacio hidden class="px-3 py-6 text-center text-sm text-slate-500">No hay secciones con ese nombre.</li>
    </ul>
  </div>
</div>
<?= Ui::confirmacion() ?>
<script src="/assets/js/app.js" defer></script>
<script src="/assets/js/movimiento.js" defer></script>
<?php foreach ($scripts ?? [] as $s): ?><script src="<?= e($s) ?>" defer></script><?php endforeach; ?>
</body>
</html>
