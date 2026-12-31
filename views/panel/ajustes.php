<?php
use MediBook\Core\Ui;

/** @var array $v */
echo Ui::cabecera('Ajustes', 'settings-2', [['Control', '/panel']], '', 'Datos de contacto y reglas de reserva de la clínica.', 'Control · clínica');
?>
<form method="post" action="/panel/ajustes" class="mx-auto grid max-w-4xl overflow-hidden rounded-3xl border border-ciruela-100 bg-white shadow-sm md:grid-cols-5">
  <?= csrf() ?>
  <aside class="relative flex flex-col items-center justify-center gap-3 bg-gradient-to-br from-ciruela-600 to-ciruela-900 p-6 text-center text-white md:col-span-2"><div class="pointer-events-none absolute inset-0 fondo-puntos-claro opacity-40"></div>
    <span class="relative grid h-16 w-16 place-items-center rounded-2xl bg-white/20"><?= icono('hospital', 'h-8 w-8') ?></span>
    <h2 class="relative font-display text-2xl font-extrabold"><?= e($v['clinica']) ?></h2>
    <p class="relative text-sm text-ciruela-100">Estos datos salen en la web pública y en el pie del sistema.</p>
    <p class="relative rounded-xl bg-white/15 px-3 py-2 text-xs font-semibold"><?= icono('shield-check', 'mr-1 inline h-4 w-4') ?>Reglas actuales: cancelar con <?= (int) $v['cancelacion_horas'] ?> h de anticipación; reservar hasta <?= (int) $v['dias_reserva'] ?> días adelante.</p></aside>
  <div class="grid gap-3 p-6 sm:grid-cols-2 md:col-span-3">
    <div class="sm:col-span-2"><?= Ui::campo('clinica', 'Nombre de la clínica', 'text', $v['clinica'], 'required maxlength="120"', 'hospital') ?></div>
    <?= Ui::campo('telefono', 'Teléfono', 'tel', $v['telefono'], 'required maxlength="30"', 'phone') ?>
    <?= Ui::campo('whatsapp', 'WhatsApp (solo números)', 'text', $v['whatsapp'], 'required maxlength="15" inputmode="numeric"', 'message-circle') ?>
    <div class="sm:col-span-2"><?= Ui::campo('direccion', 'Dirección', 'text', $v['direccion'], 'required maxlength="160"', 'map-pin') ?></div>
    <?= Ui::campo('cancelacion_horas', 'Horas mínimas para cancelar o reprogramar', 'number', $v['cancelacion_horas'], 'required min="0" max="72" step="1"', 'timer') ?>
    <?= Ui::campo('anticipacion_min', 'Minutos de anticipación para reservar', 'number', $v['anticipacion_min'], 'required min="0" max="1440" step="1"', 'clock') ?>
    <div class="sm:col-span-2"><?= Ui::campo('dias_reserva', 'Días hacia adelante que se puede reservar', 'number', $v['dias_reserva'], 'required min="1" max="365" step="1"', 'calendar-days') ?></div>
    <div class="flex justify-center sm:col-span-2"><button class="btn-primario"><?= icono('save', 'h-4 w-4') ?>Guardar ajustes</button></div>
  </div>
</form>
