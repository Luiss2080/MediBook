<?php
use MediBook\Core\Dinero;
use MediBook\Core\Graficos;
use MediBook\Core\Ui;
use MediBook\Panel\Presentar;

/** @var array $r */
$meses = ['01' => 'ene', '02' => 'feb', '03' => 'mar', '04' => 'abr', '05' => 'may', '06' => 'jun', '07' => 'jul', '08' => 'ago', '09' => 'sep', '10' => 'oct', '11' => 'nov', '12' => 'dic'];
$acc = '<a href="/panel/reportes/exportar?dias=' . $r['dias'] . '" class="btn-mostaza">' . icono('file-spreadsheet', 'h-4 w-4') . 'Exportar CSV</a><button type="button" data-imprimir class="btn-borde !border-white/40 !bg-white/10 !text-white hover:!bg-white/20">' . icono('printer', 'h-4 w-4') . 'Imprimir</button>';
echo Ui::cabecera('Reportes', 'chart-column', [['Control', '/panel']], $acc, 'Citas, asistencia y cobros simulados del periodo elegido.', 'Control · cifras reales');
echo Ui::cifras([
    ['etq' => 'Citas del periodo', 'valor' => (string) $r['total'], 'icono' => 'calendar-days', 'tono' => 'ciruela', 'pill' => 'últimos ' . $r['dias'] . ' días', 'txt' => 'citas ya ocurridas'],
    ['etq' => 'Atendidas', 'valor' => (string) $r['atendidas'], 'icono' => 'circle-check', 'tono' => 'jade', 'pill' => Ui::pct($r['atendidas'], $r['total']) . '% del total', 'txt' => 'consultas realizadas', 'pct' => Ui::pct($r['atendidas'], $r['total'])],
    ['etq' => 'Canceladas o faltas', 'valor' => (string) $r['canceladas'], 'icono' => 'calendar-x', 'tono' => 'rojo', 'pill' => Ui::pct($r['canceladas'], $r['total']) . '% del total', 'txt' => 'huecos que se pueden recuperar', 'pct' => Ui::pct($r['canceladas'], $r['total'])],
    ['etq' => 'Cobrado (simulado)', 'valor' => bs($r['cobrado']), 'icono' => 'wallet-cards', 'tono' => 'mostaza', 'pill' => 'pago simulado', 'txt' => 'de consultas atendidas'],
]);
$barra = fn (int $n, int $max, string $color) => '<span class="block h-3 overflow-hidden rounded-full bg-ciruela-50"><span class="block h-full rounded-full ' . $color . '" style="width:' . max(3, (int) round($n * 100 / max(1, $max))) . '%"></span></span>';
?>
<nav class="mb-5 flex justify-center gap-2" aria-label="Periodo">
  <?php foreach ([7 => '7 días', 30 => '30 días', 90 => '90 días'] as $d => $t): ?><a href="/panel/reportes?dias=<?= $d ?>" class="rounded-full px-4 py-2 text-sm font-bold <?= $r['dias'] === $d ? 'bg-ciruela-600 text-white' : 'border border-ciruela-100 bg-white text-ciruela-800 hover:bg-ciruela-50' ?>"><?= e($t) ?></a><?php endforeach; ?>
</nav>
<div class="grid items-stretch gap-5 lg:grid-cols-2">
  <section class="rounded-2xl border border-ciruela-100 bg-white p-5 shadow-sm"><h2 class="mb-4 flex items-center justify-center gap-2 font-display text-xl font-extrabold"><?= icono('badge-check', 'h-5 w-5 text-jade-600') ?>Citas por estado</h2>
    <?php if (!$r['estados']): ?><?= Ui::vacio('Sin citas en el periodo', 'Prueba con un periodo más largo.') ?><?php endif; ?>
    <ul class="space-y-3"><?php foreach ($r['estados'] as $x): ?><li class="grid grid-cols-[8rem_1fr_2.5rem] items-center gap-3 text-sm"><span class="font-bold"><?= e(Presentar::texto('estado', $x['estado'])) ?></span><?= $barra((int) $x['n'], (int) $r['estados'][0]['n'], 'bg-ciruela-500') ?><span class="text-right font-extrabold tabular-nums"><?= (int) $x['n'] ?></span></li><?php endforeach; ?></ul>
    <div class="mt-6 border-t border-dashed border-ciruela-200 pt-5"><?= Graficos::anillo(array_map(fn ($x) => ['etq' => Presentar::texto('estado', $x['estado']), 'n' => (int) $x['n']], $r['estados']), 'citas') ?></div></section>
  <section class="rounded-2xl border border-ciruela-100 bg-white p-5 shadow-sm"><h2 class="mb-4 flex items-center justify-center gap-2 font-display text-xl font-extrabold"><?= icono('layers', 'h-5 w-5 text-mostaza-600') ?>Atenciones por especialidad</h2>
    <ul class="space-y-3"><?php foreach ($r['esp'] as $x): ?><li class="grid grid-cols-[1fr_auto] items-center gap-x-3 gap-y-1 text-sm"><span class="flex items-center gap-2 font-bold"><?= icono($x['icono'], 'h-4 w-4 text-ciruela-500') ?><?= e($x['nombre']) ?></span><span class="text-right font-extrabold tabular-nums"><?= (int) $x['n'] ?> · <span class="monto"><?= e(Dinero::fmt($x['cobrado'])) ?></span></span><span class="col-span-2"><?= $barra((int) $x['n'], (int) $r['esp'][0]['n'], 'bg-mostaza-400') ?></span></li><?php endforeach; ?></ul></section>
  <section class="rounded-2xl border border-ciruela-100 bg-white p-5 shadow-sm"><h2 class="mb-4 flex items-center justify-center gap-2 font-display text-xl font-extrabold"><?= icono('wallet-cards', 'h-5 w-5 text-jade-600') ?>Cobros simulados por mes</h2>
    <div class="flex h-56 items-stretch justify-around gap-3 rounded-xl bg-papel p-4 renglones">
      <?php $mx = max(1, ...array_map(fn ($m) => (float) $m['total'], $r['meses'] ?: [['total' => 1]])); foreach ($r['meses'] as $m): ?>
        <div class="flex flex-1 flex-col items-center gap-1"><span class="monto text-[11px] font-extrabold"><?= e(Dinero::fmt($m['total'])) ?></span><span class="flex w-full flex-1 items-end justify-center"><span class="barra-sube w-full max-w-[3.5rem] rounded-t-lg bg-jade-500" style="height:<?= max(4, (int) round($m['total'] * 100 / $mx)) ?>%"></span></span><span class="text-[11px] font-bold text-slate-600"><?= e($meses[substr($m['m'], 5, 2)]) ?></span></div>
      <?php endforeach; ?></div></section>
  <section class="rounded-2xl border border-ciruela-100 bg-white p-5 shadow-sm"><h2 class="mb-4 flex items-center justify-center gap-2 font-display text-xl font-extrabold"><?= icono('award', 'h-5 w-5 text-ciruela-600') ?>Doctores con más atenciones</h2>
    <ol class="space-y-2"><?php foreach ($r['docs'] as $i => $x): ?><li class="flex items-center gap-3 rounded-xl bg-ciruela-50/60 px-3 py-2 text-sm"><span class="grid h-8 w-8 place-items-center rounded-full bg-ciruela-600 font-display font-extrabold text-white"><?= $i + 1 ?></span><span class="min-w-0 flex-1 text-left"><span class="block truncate font-bold"><?= e($x['nombre']) ?></span><span class="text-xs text-slate-600"><?= e($x['especialidad']) ?></span></span><span class="font-extrabold tabular-nums"><?= (int) $x['n'] ?></span></li><?php endforeach; ?></ol></section>
</div>
