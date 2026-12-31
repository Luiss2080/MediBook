<?php
use MediBook\Core\Ui;

/** @var array $usuario @var array $especialidades @var int $esp @var array $pacientes @var int $paciente @var array $pre */
$staff = $usuario['rol'] !== 'paciente';
echo Ui::cabecera('Reservar cita', 'calendar-plus', [['Atención', '/panel']], '', 'Elige especialidad, doctor y un boleto de horario libre. Sin llamadas.', 'Atención · nueva cita');
?>
<?php if ($staff): ?>
  <section class="mb-5 rounded-2xl border border-ciruela-100 bg-white p-4 shadow-sm">
    <label class="mx-auto block max-w-xl text-center"><span class="etiqueta">Paciente de la cita</span>
      <select id="sel-paciente" class="campo"><option value="">Elige un paciente…</option><?php foreach ($pacientes as $id => $t): ?><option value="<?= (int) $id ?>"<?= (int) $id === $paciente ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select></label>
  </section>
<?php endif; ?>
<nav class="mb-5 flex flex-wrap justify-center gap-2" aria-label="Especialidades">
  <a href="/panel/reservar<?= $paciente ? '?paciente=' . $paciente : '' ?>" class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-sm font-bold <?= !$esp ? 'bg-ciruela-600 text-white' : 'bg-white text-ciruela-800 hover:bg-ciruela-50 border border-ciruela-100' ?>"><?= icono('layers', 'h-4 w-4') ?>Todas</a>
  <?php foreach ($especialidades as $e): ?>
    <a href="/panel/reservar?esp=<?= (int) $e['id'] ?><?= $paciente ? '&paciente=' . $paciente : '' ?>" class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-sm font-bold <?= $esp === (int) $e['id'] ? 'bg-ciruela-600 text-white' : 'bg-white text-ciruela-800 hover:bg-ciruela-50 border border-ciruela-100' ?>"><?= icono($e['icono'], 'h-4 w-4') ?><?= e($e['nombre']) ?></a>
  <?php endforeach; ?>
</nav>
<div id="lista-doctores" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3" aria-live="polite"><p class="col-span-full py-10 text-center text-slate-600">Buscando horarios libres…</p></div>

<div id="m-reserva" data-ventana hidden class="fixed inset-0 z-50 hidden items-center justify-center bg-ciruela-950/65 p-3 backdrop-blur-sm [&:not([hidden])]:flex" role="dialog" aria-modal="true" aria-labelledby="reserva-titulo">
  <form method="post" action="/panel/reservar" class="grid w-full max-w-3xl overflow-hidden rounded-3xl bg-white shadow-2xl md:grid-cols-5">
    <?= csrf() ?><input type="hidden" name="doctor_id"><input type="hidden" name="fecha"><input type="hidden" name="hora"><input type="hidden" name="paciente_id" id="campo-paciente" value="<?= (int) $paciente ?>">
    <aside class="relative flex flex-col items-center justify-center gap-3 bg-gradient-to-br from-mostaza-300 to-mostaza-500 p-6 text-center text-ciruela-950 md:col-span-2">
      <span class="boleto grid h-20 w-24 place-items-center bg-white/90 text-ciruela-700"><?= icono('ticket', 'h-9 w-9') ?></span>
      <h2 id="reserva-titulo" class="font-display text-2xl font-extrabold">Tu boleto de turno</h2>
      <p data-resumen class="text-sm font-semibold"></p>
      <p class="rounded-xl bg-white/50 px-3 py-2 text-xs font-bold">Cobro simulado: se paga en recepción, no en línea.</p>
    </aside>
    <div class="flex flex-col gap-4 p-6 md:col-span-3">
      <h3 class="flex items-center gap-2 font-display text-lg font-extrabold"><?= icono('clipboard-pen', 'h-5 w-5 text-ciruela-500') ?>Confirma tu reserva</h3>
      <?= Ui::campo('motivo', 'Motivo de la consulta', 'text', '', 'required maxlength="200" placeholder="Ej.: dolor de garganta"', 'clipboard-pen') ?>
      <div class="mt-auto flex justify-center gap-2"><button type="button" data-cerrar class="btn-borde">Volver</button><button class="btn-primario"><?= icono('calendar-check', 'h-4 w-4') ?>Reservar</button></div>
    </div>
  </form>
</div>
<script type="application/json" id="cfg-reserva"><?= json_encode(['esp' => $esp, 'doctor' => $pre['doctor'], 'fecha' => $pre['fecha'], 'hora' => $pre['hora']]) ?></script>
<?php if ($staff): ?>
<script src="/assets/js/reservar-paciente.js" defer></script>
<?php endif; ?>
