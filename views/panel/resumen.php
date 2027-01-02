<?php
use MediBook\Core\Graficos;
use MediBook\Core\Ui;
use MediBook\Core\Vista;

/** @var array $usuario @var array $cifras @var array $semana @var array $citas @var array $reparto @var ?string $proximo */
$rol = $usuario['rol'];
$primero = explode(' ', preg_replace('/^(Dra?\.)\s+/', '', $usuario['nombre']))[0];
$titulos = ['admin' => 'Panel de control', 'recepcion' => 'Recepción de hoy', 'doctor' => 'Mi consulta de hoy', 'paciente' => 'Mi cuaderno de turnos'];
$subs = ['admin' => 'Citas, caja y equipo de toda la clínica en una vista.', 'recepcion' => 'Quién llega, quién espera y qué cobrar, al instante.', 'doctor' => 'Tu agenda, tus pacientes en sala y tus recetas.', 'paciente' => 'Tus próximas citas, tus pagos y tu historial.'];
$acciones = '<a href="/panel/reservar" class="btn-mostaza">' . icono('calendar-plus', 'h-4 w-4') . ($rol === 'paciente' ? 'Reservar cita' : 'Nueva cita') . '</a>'
    . ($rol !== 'paciente' ? '<a href="/panel/sala" class="btn-borde">' . icono('armchair', 'h-4 w-4') . 'Sala de turnos</a>' : '');
echo Ui::cabecera($titulos[$rol], 'notebook-tabs', [], $acciones, 'Hola, ' . $primero . '. ' . $subs[$rol], 'Hoy · ' . fecha(date('Y-m-d')));
echo Ui::cifras($cifras);
if (in_array($rol, ['admin', 'recepcion'], true) && ($n = \MediBook\Services\ListaEspera::esperando())) {
    echo '<p class="mb-5 flex items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-jade-300 bg-jade-50 px-4 py-3 text-center text-sm font-bold text-jade-800">' . icono('bell-ring', 'h-5 w-5') . $n . ($n === 1 ? ' paciente espera' : ' pacientes esperan') . ' un horario antes: al cancelar una cita se les avisa solo.</p>';
}
$max = max(1, ...array_column($semana, 'n'));
$tarjeta = 'rounded-3xl border border-ciruela-100 bg-white p-5 shadow-sm';
$titulo = fn (string $ante, string $t, string $ic) => '<div class="flex items-center justify-between gap-3 border-b-2 border-dashed border-ciruela-100 pb-3"><div><p class="text-xs font-extrabold uppercase tracking-widest text-jade-700">' . e($ante) . '</p><h2 class="font-display text-xl font-extrabold text-ciruela-900">' . e($t) . '</h2></div><span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-ciruela-500 to-ciruela-800 text-mostaza-300 shadow">' . icono($ic, 'h-5 w-5') . '</span></div>';
$agendaTitulo = $rol === 'paciente' ? 'Tus próximas citas' : ($proximo ? 'Lo que viene' : 'Agenda de hoy');
?>
<div class="grid items-stretch gap-5 lg:grid-cols-3">
  <section class="<?= $tarjeta ?> flex flex-col lg:col-span-2">
    <?= $titulo($proximo ? 'Hoy no hay citas · próximo día: ' . fecha($proximo) : 'Agenda', $agendaTitulo, 'ticket') ?>
    <?php if (!$citas): ?>
      <?= Ui::vacio($rol === 'paciente' ? 'Aún no tienes citas próximas' : 'No hay citas por venir', $rol === 'paciente' ? 'Reserva con el buscador de horarios libres.' : 'Cuando se reserve una cita aparecerá aquí.', '<a href="/panel/reservar" class="btn-primario mt-2">' . icono('calendar-plus', 'h-4 w-4') . 'Reservar cita</a>') ?>
    <?php else: ?>
      <ul class="mt-4 grid content-start gap-3 xl:grid-cols-2">
        <?php foreach ($citas as $i => $c): ?>
          <li style="animation-delay:<?= $i * 60 ?>ms" class="boleto animate-subir flex items-stretch overflow-hidden bg-papel shadow-sm hover:shadow-md">
            <div class="flex w-24 shrink-0 flex-col items-center justify-center bg-ciruela-600 px-2 py-3 text-center text-white"><span class="text-[10px] font-bold uppercase tracking-widest text-mostaza-300"><?= $c['turno'] ? 'Turno' : e(substr(fecha($c['inicio']), 0, -5)) ?></span><span class="font-display text-2xl font-extrabold"><?= $c['turno'] ? (int) $c['turno'] : e(substr($c['inicio'], 11, 5)) ?></span></div>
            <div class="perforado flex min-w-0 flex-1 flex-col items-start gap-1 px-4 py-3">
              <p class="w-full truncate font-bold"><?= e($rol === 'paciente' ? $c['doctor'] : $c['paciente']) ?></p><p class="w-full truncate text-xs text-slate-600"><?= e(substr($c['inicio'], 11, 5)) ?> · <?= e($c['especialidad']) ?> · <?= e($c['consultorio']) ?></p>
              <?= Ui::estado($c['estado']) ?>
              <?= $rol === 'paciente' ? Vista::parcial('partials/aviso_hueco', ['c' => $c]) : '' ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
      <p class="mt-auto pt-4 text-center"><a href="/panel/citas" class="inline-flex items-center gap-1 text-sm font-bold text-ciruela-700 underline"><?= icono('arrow-right', 'h-4 w-4') ?>Ver todas las citas</a></p>
    <?php endif; ?>
  </section>
  <section class="<?= $tarjeta ?> flex flex-col">
    <?= $titulo('Últimos y próximos 30 días', $rol === 'paciente' ? 'Tus consultas' : 'Qué se atiende', 'layers') ?>
    <div class="mt-4 flex-1"><?= $reparto ? Graficos::anillo($reparto, 'citas') : Ui::vacio('Sin citas en este periodo', 'El reparto aparecerá con la primera reserva.') ?></div>
  </section>
  <section class="<?= $tarjeta ?> flex flex-col lg:col-span-3">
    <?= $titulo('Movimiento', 'Los próximos 7 días' . ($rol === 'paciente' ? ' (tus citas)' : ''), 'chart-column') ?>
    <?php if (!array_sum(array_column($semana, 'n'))): ?>
      <?= Ui::vacio('Semana libre', 'No hay citas en los próximos 7 días.', '', 'calendar-days') ?>
    <?php else: ?>
    <div class="renglones mt-4 flex h-52 items-end justify-between gap-2 rounded-2xl bg-papel p-4" role="img" aria-label="Citas por día en la próxima semana">
      <?php foreach ($semana as $i => $d): ?>
        <div class="flex h-full flex-1 flex-col items-center justify-end gap-1.5">
          <span class="text-xs font-extrabold text-ciruela-800"><?= (int) $d['n'] ?></span>
          <span class="barra-sube w-full max-w-[3.5rem] rounded-t-xl <?= ['bg-ciruela-500', 'bg-mostaza-400', 'bg-jade-500'][$i % 3] ?>" style="height:<?= max(4, (int) round($d['n'] * 100 / $max)) ?>%;animation-delay:<?= $i * 80 ?>ms"></span>
          <span class="whitespace-nowrap text-[11px] font-bold text-slate-600"><?= e($d['dia']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </section>
</div>
