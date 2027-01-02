<?php
use MediBook\Core\Auth;

/** @var ?array $usuario */
$fila = 'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold text-ciruela-900 transition hover:bg-mostaza-50';
$caja = 'grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-ciruela-100 text-ciruela-700';
?>
<?php if ($usuario): ?>
  <p class="px-3 pb-2 text-left text-xs text-slate-600">Sesión de <strong class="block truncate text-sm text-ciruela-900"><?= e($usuario['nombre']) ?></strong></p>
  <a href="<?= e(Auth::inicio($usuario['rol'])) ?>" class="<?= $fila ?>"><span class="<?= $caja ?>"><?= icono('layout-dashboard', 'h-4 w-4') ?></span>Ir a mi panel</a>
  <form method="post" action="/salir"><?= csrf() ?><button class="<?= $fila ?> w-full"><span class="<?= $caja ?>"><?= icono('log-out', 'h-4 w-4') ?></span>Cerrar sesión</button></form>
<?php else: ?>
  <a href="/ingresar" class="<?= $fila ?>"><span class="<?= $caja ?>"><?= icono('log-in', 'h-4 w-4') ?></span>Ingresar</a>
  <a href="/registro" class="<?= $fila ?>"><span class="<?= $caja ?>"><?= icono('user-round-plus', 'h-4 w-4') ?></span>Crear cuenta de paciente</a>
<?php endif; ?>
<a href="/turno" class="mt-2 block rounded-xl bg-ciruela-900 px-3 py-3 text-left text-xs text-ciruela-100 hover:bg-ciruela-800"><strong class="flex items-center gap-2 text-sm text-mostaza-300"><?= icono('ticket', 'h-4 w-4') ?>¿Solo quieres ver tu turno?</strong>No necesitas cuenta: basta tu código y tu cédula.</a>
