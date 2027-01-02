<?php
use MediBook\Core\Ui;

/** @var array $col @var bool $puede */
echo Ui::cabecera('Sala de turnos', 'armchair', [['Atención', '/panel']], '<span class="chip bg-jade-100 text-jade-800">' . icono('refresh-cw', 'h-3.5 w-3.5') . 'Se actualiza cada minuto</span>', 'Cada paciente que llega recibe un número de turno. La espera es una estimación según la duración de cada consulta.', 'Atención · hoy');
$cols = [
    'llegar' => ['Por llegar', 'clock', 'mostaza', 'Citas de hoy que aún no llegaron'],
    'sala' => ['En sala de espera', 'armchair', 'ciruela', 'Ya tienen su turno'],
    'hecho' => ['Atendidos', 'circle-check', 'jade', 'Consulta realizada hoy'],
];
$sig = ['pendiente' => ['confirmada', 'Confirmar', 'calendar-check'], 'confirmada' => ['en_sala', 'Llegó', 'armchair'], 'en_sala' => ['atendida', 'Atendido', 'circle-check']];
?>
<div class="grid items-start gap-5 lg:grid-cols-3">
  <?php foreach ($cols as $k => [$t, $ic, $tono, $sub]): ?>
    <section class="rounded-2xl border border-ciruela-100 bg-white p-4 shadow-sm">
      <div class="mb-3 flex flex-col items-center gap-1 text-center"><span class="grid h-11 w-11 place-items-center rounded-xl <?= Ui::TONOS[$tono] ?>"><?= icono($ic, 'h-6 w-6') ?></span>
        <h2 class="font-display text-lg font-extrabold"><?= e($t) ?> <span class="ml-1 rounded-full bg-ciruela-100 px-2 text-sm text-ciruela-800"><?= count($col[$k]) ?></span></h2><p class="text-xs text-slate-600"><?= e($sub) ?></p></div>
      <?php if (!$col[$k]): ?><div class="flex flex-col items-center gap-2 rounded-xl border-2 border-dashed border-ciruela-100 px-3 py-5 text-center text-sm text-slate-600"><?= \MediBook\Core\Ilustracion::de(['llegar' => 'calendar-days', 'sala' => 'armchair', 'hecho' => 'clipboard-list'][$k]) ?><p>Nadie por aquí en este momento.</p></div><?php endif; ?>
      <ul class="space-y-3">
        <?php foreach ($col[$k] as $c): ?>
          <li class="boleto flex items-stretch overflow-hidden bg-papel shadow-sm">
            <div class="flex w-20 shrink-0 flex-col items-center justify-center <?= $tono === 'mostaza' ? 'bg-mostaza-400 text-ciruela-950' : ($tono === 'jade' ? 'bg-jade-600 text-white' : 'bg-ciruela-600 text-white') ?> px-2 py-2 text-center"><span class="text-[10px] font-bold uppercase tracking-widest"><?= $c['turno'] ? 'Turno' : 'Hora' ?></span><span class="font-display text-2xl font-extrabold"><?= $c['turno'] ? (int) $c['turno'] : e(substr($c['inicio'], 11, 5)) ?></span></div>
            <div class="perforado min-w-0 flex-1 px-3 py-2 text-left">
              <p class="truncate font-bold"><?= e($c['paciente']) ?></p>
              <p class="truncate text-xs text-slate-600"><?= e(substr($c['inicio'], 11, 5)) ?> · <?= e($c['doctor']) ?> · <?= e($c['consultorio']) ?></p>
              <?php if (isset($c['espera'])): ?><p class="mt-1 inline-flex items-center gap-1 text-xs font-bold text-ciruela-700"><?= icono('hourglass', 'h-3.5 w-3.5') ?><?= $c['espera'] === 0 ? 'Sigue su turno' : 'Espera estimada: ' . (int) $c['espera'] . ' min' ?></p><?php endif; ?>
              <?php if ($puede && isset($sig[$c['estado']])): [$nuevo, $txt, $i2] = $sig[$c['estado']]; ?>
                <form method="post" action="/panel/citas/<?= (int) $c['id'] ?>/estado" class="mt-1.5"><?= csrf() ?><input type="hidden" name="estado" value="<?= e($nuevo) ?>"><button class="inline-flex items-center gap-1 rounded-lg bg-ciruela-100 px-2 py-1 text-xs font-bold text-ciruela-800 hover:bg-ciruela-200"><?= icono($i2, 'h-3.5 w-3.5') ?><?= e($txt) ?></button></form>
              <?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  <?php endforeach; ?>
</div>
