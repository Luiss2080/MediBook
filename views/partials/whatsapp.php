<?php
/** Ventana de WhatsApp: consultas del rubro, borrador editable y vista «Así llega». @var string $wa */
$consultas = [
    ['calendar-plus', 'Reservar una cita', 'Hola, quiero reservar una cita en MediBook.'],
    ['calendar-clock', 'Cambiar o cancelar mi cita', 'Hola, quiero cambiar la hora de mi cita. Mi código es '],
    ['list-checks', 'Armar un chequeo', 'Hola, quiero información de un chequeo combinado.'],
    ['ticket', 'Saber cómo va mi turno', 'Hola, quiero saber cómo va mi turno de hoy.'],
];
?>
<div id="wa" data-numero="<?= e($wa) ?>">
  <section id="wa-ventana" hidden role="dialog" aria-label="Escribir a recepción por WhatsApp" class="fixed bottom-24 right-3 z-[70] flex max-h-[calc(100vh-7rem)] w-[min(23rem,calc(100vw-1.5rem))] animate-subir flex-col overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-jade-200 sm:right-4">
    <header class="flex items-center gap-3 bg-gradient-to-r from-jade-800 to-jade-600 px-4 py-3 text-white">
      <span class="grid h-11 w-11 place-items-center rounded-full bg-[#25D366]"><?= icono('red-whatsapp', 'h-6 w-6') ?></span>
      <div class="min-w-0 flex-1"><p class="font-display text-lg font-extrabold leading-tight">Recepción MediBook</p><p class="text-xs text-jade-50">Número de ejemplo</p></div>
      <button type="button" data-wa-cerrar class="grid h-9 w-9 place-items-center rounded-full hover:bg-white/15" aria-label="Cerrar WhatsApp"><?= icono('x', 'h-5 w-5') ?></button>
    </header>
    <div class="min-h-0 flex-1 space-y-2 overflow-y-auto bg-jade-50 p-3 fondo-cruces">
      <p class="w-fit max-w-[90%] rounded-2xl rounded-bl-sm bg-white px-3.5 py-2.5 text-sm shadow-sm">Hola, ¿en qué te ayudamos? Elige una consulta o escribe la tuya.</p>
      <?php foreach ($consultas as $i => [$ic, $t, $m]): ?>
        <button type="button" data-wa-consulta="<?= e($m) ?>" aria-pressed="false" style="animation-delay:<?= 100 + $i * 70 ?>ms" class="group flex w-full animate-subir items-center gap-3 rounded-2xl border border-jade-200 bg-white px-3 py-2 text-left text-sm font-bold text-ciruela-900 transition hover:border-jade-500 aria-pressed:border-jade-600 aria-pressed:bg-jade-100">
          <span class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-jade-100 text-jade-700 transition group-hover:scale-110"><?= icono($ic, 'h-4 w-4') ?></span><span class="flex-1"><?= e($t) ?></span><?= icono('arrow-right', 'h-4 w-4 text-jade-500 transition group-hover:translate-x-1') ?></button>
      <?php endforeach; ?>
      <div id="wa-previa" hidden class="ml-auto w-fit max-w-[90%] break-words rounded-2xl rounded-br-sm bg-[#d9fdd3] px-3.5 py-2 text-sm shadow-sm"><span data-wa-texto></span><span class="block text-right text-[10px] font-bold text-slate-500">Así llega</span></div>
    </div>
    <form class="flex items-center gap-2 border-t border-jade-100 p-3">
      <label for="wa-mensaje" class="sr-only">Tu mensaje</label>
      <input id="wa-mensaje" maxlength="300" autocomplete="off" placeholder="Escribe tu mensaje…" class="campo !rounded-full">
      <button type="submit" disabled class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-[#25D366] text-ciruela-950 transition hover:scale-105 disabled:opacity-40" aria-label="Abrir WhatsApp con este mensaje"><?= icono('send', 'h-4 w-4') ?></button>
    </form>
  </section>
  <button type="button" id="wa-boton" aria-expanded="false" aria-controls="wa-ventana" data-flotante class="fixed bottom-4 right-4 z-[65] grid h-16 w-16 place-items-center rounded-full bg-[#25D366] text-white shadow-xl ring-4 ring-white transition hover:-translate-y-1 sm:h-[68px] sm:w-[68px]" aria-label="Escribir por WhatsApp (número de ejemplo)" title="WhatsApp (número de ejemplo)"><?= icono('red-whatsapp', 'h-7 w-7') ?></button>
</div>
