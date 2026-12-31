<?php /** @var string $wa @var array $esp */ ?>
<div class="fixed bottom-4 left-4 z-50" id="chat">
  <section id="chat-ventana" hidden class="mb-3 flex h-[28rem] max-h-[70vh] w-[min(22rem,calc(100vw-2rem))] flex-col overflow-hidden rounded-3xl border border-ciruela-200 bg-white shadow-2xl" role="dialog" aria-label="Chat con Turnito, el asistente de MediBook">
    <header class="flex items-center gap-3 bg-gradient-to-r from-ciruela-600 to-ciruela-800 px-4 py-3 text-white"><span class="grid h-10 w-10 place-items-center rounded-full bg-mostaza-400"><?= icono('ticket', 'h-5 w-5 text-ciruela-950') ?></span>
      <div class="min-w-0 flex-1"><p class="font-display text-lg font-extrabold leading-tight">Turnito</p><p class="text-[11px] text-ciruela-100">Asistente con respuestas guiadas</p></div>
      <button type="button" data-chat-cerrar class="rounded-lg p-1.5 hover:bg-white/15" aria-label="Cerrar el chat"><?= icono('x', 'h-5 w-5') ?></button></header>
    <div id="chat-mensajes" class="flex-1 space-y-2 overflow-y-auto bg-papel p-3 text-sm" aria-live="polite"></div>
    <div id="chat-opciones" class="flex flex-wrap justify-center gap-1.5 border-t border-ciruela-100 bg-white p-2"></div>
    <p class="bg-white px-3 pb-2 text-center text-[10px] text-slate-500">No da diagnósticos ni atiende urgencias. Datos de ejemplo.</p>
  </section>
  <button type="button" id="chat-boton" class="group flex items-center gap-2 rounded-full bg-ciruela-700 py-2 pl-2 pr-4 text-sm font-extrabold text-white shadow-xl transition hover:-translate-y-0.5 hover:bg-ciruela-800" aria-expanded="false" aria-controls="chat-ventana">
    <span class="relative grid h-11 w-11 animate-flota place-items-center rounded-full bg-mostaza-400 text-ciruela-950"><?= icono('ticket', 'h-6 w-6') ?><span class="absolute -right-0.5 -top-0.5 h-3 w-3 rounded-full bg-jade-500 ring-2 ring-white"></span></span>Habla con Turnito</button>
</div>
<a href="https://wa.me/<?= e($wa) ?>?text=<?= rawurlencode('Hola, quiero reservar una cita en MediBook.') ?>" target="_blank" rel="noopener noreferrer" class="fixed bottom-4 right-4 z-50 grid h-14 w-14 place-items-center rounded-full bg-[#25D366] text-white shadow-xl transition hover:-translate-y-1 hover:scale-105" aria-label="Escribir por WhatsApp (número de ejemplo)" title="WhatsApp (número de ejemplo)"><?= icono('red-whatsapp', 'h-7 w-7') ?></a>
