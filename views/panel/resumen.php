<?php
use MediBook\Core\Ui;

/** @var array $usuario @var array $cifras @var array $semana @var array $citas */
$rol = $usuario['rol'];
$primero = explode(' ', preg_replace('/^(Dra?\.)\s+/', '', $usuario['nombre']))[0];
$titulos = ['admin' => 'Panel de control', 'recepcion' => 'Recepción de hoy', 'doctor' => 'Mi consulta de hoy', 'paciente' => 'Mi cuaderno de turnos'];
$subs = ['admin' => 'Citas, caja y equipo de toda la clínica en una vista.', 'recepcion' => 'Quién llega, quién espera y qué cobrar, al instante.', 'doctor' => 'Tu agenda, tus pacientes en sala y tus recetas.', 'paciente' => 'Tus próximas citas, tus pagos y tu historial.'];
$acciones = '<a href="/panel/reservar" class="btn-mostaza">' . icono('calendar-plus', 'h-4 w-4') . ($rol === 'paciente' ? 'Reservar cita' : 'Nueva cita') . '</a>'
    . ($rol !== 'paciente' ? '<a href="/panel/sala" class="btn-borde !border-white/40 !bg-white/10 !text-white hover:!bg-white/20">' . icono('armchair', 'h-4 w-4') . 'Sala de turnos</a>' : '');
echo Ui::cabecera($titulos[$rol], 'notebook-tabs', [], $acciones, 'Hola, ' . $primero . '. ' . $subs[$rol], 'Hoy · ' . fecha(date('Y-m-d')));
echo Ui::cifras($cifras);
$max = max(1, ...array_column($semana, 'n'));
?>
<div class="grid items-stretch gap-5 lg:grid-cols-5">
  <section class="rounded-2xl border border-ciruela-100 bg-white p-5 shadow-sm lg:col-span-3">
    <h2 class="flex items-center justify-center gap-2 text-center font-display text-xl font-extrabold"><?= icono('ticket', 'h-5 w-5 text-mostaza-600') ?><?= $rol === 'paciente' ? 'Tus próximas citas' : 'Agenda de hoy' ?></h2>
    <?php if (!$citas): ?>
      <?= Ui::vacio($rol === 'paciente' ? 'Aún no tienes citas próximas' : 'Hoy no hay citas en tu agenda', $rol === 'paciente' ? 'Reserva con el buscador de horarios libres.' : 'Cuando se reserve una cita aparecerá aquí.', '<a href="/panel/reservar" class="btn-primario mt-2">' . icono('calendar-plus', 'h-4 w-4') . 'Reservar cita</a>') ?>
    <?php else: ?>
      <ul class="mt-4 space-y-3">
        <?php foreach ($citas as $c): ?>
          <li class="boleto flex items-stretch overflow-hidden bg-papel shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex w-24 shrink-0 flex-col items-center justify-center bg-ciruela-600 px-2 py-3 text-center text-white"><span class="text-[10px] font-bold uppercase tracking-widest text-mostaza-300"><?= $c['turno'] ? 'Turno' : e(substr(fecha($c['inicio']), 0, -5)) ?></span><span class="font-display text-2xl font-extrabold"><?= $c['turno'] ? (int) $c['turno'] : e(substr($c['inicio'], 11, 5)) ?></span></div>
            <div class="perforado flex min-w-0 flex-1 flex-wrap items-center justify-between gap-2 px-4 py-3 text-left">
              <div class="min-w-0"><p class="truncate font-bold"><?= e($rol === 'paciente' ? $c['doctor'] : $c['paciente']) ?></p><p class="truncate text-xs text-slate-600"><?= e(substr($c['inicio'], 11, 5)) ?> · <?= e($c['especialidad']) ?> · <?= e($c['consultorio']) ?></p></div>
              <?= Ui::estado($c['estado']) ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
      <p class="mt-4 text-center"><a href="/panel/citas" class="inline-flex items-center gap-1 text-sm font-bold text-ciruela-700 underline"><?= icono('arrow-right', 'h-4 w-4') ?>Ver todas las citas</a></p>
    <?php endif; ?>
  </section>
  <section class="flex flex-col rounded-2xl border border-ciruela-100 bg-white p-5 shadow-sm lg:col-span-2">
    <h2 class="flex items-center justify-center gap-2 text-center font-display text-xl font-extrabold"><?= icono('chart-column', 'h-5 w-5 text-jade-600') ?>Los próximos 7 días</h2>
    <p class="text-center text-sm text-slate-600">Citas vigentes por día<?= $rol === 'paciente' ? ' (las tuyas)' : '' ?>.</p>
    <div class="mt-4 flex flex-1 items-end justify-between gap-2 rounded-xl bg-papel p-4 renglones" style="min-height:13rem" role="img" aria-label="Citas por día en la próxima semana">
      <?php foreach ($semana as $i => $d): ?>
        <div class="flex h-full flex-1 flex-col items-center justify-end gap-1.5">
          <span class="text-xs font-extrabold text-ciruela-800"><?= (int) $d['n'] ?></span>
          <span class="w-full max-w-[2.5rem] rounded-t-lg <?= $i === 0 ? 'bg-mostaza-400' : 'bg-ciruela-500' ?> transition-all duration-700" style="height:<?= max(4, (int) round($d['n'] * 100 / $max)) ?>%"></span>
          <span class="whitespace-nowrap text-[11px] font-bold text-slate-600"><?= e($d['dia']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</div>
