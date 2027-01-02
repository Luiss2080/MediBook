<?php
use MediBook\Core\Vista;
use MediBook\Http\Faq;
use MediBook\Http\Menu;

/** @var string $wa */
$faq = Faq::lista();
$esp = array_map(fn ($e) => ['n' => $e['t'], 'x' => $e['x']], Menu::grupos()[0]['items']);
$temas = ['Todo' => '', 'Citas' => 'reservar turno cancelar llevar historial', 'Pagos' => 'precios pagos', 'Clínica' => 'especialidades horarios urgencia humano'];
$wapp = 'https://wa.me/' . $wa . '?text=' . rawurlencode('Hola, quiero reservar una cita en MediBook.');
?>
<div id="chat" data-faq="<?= e(json_encode($faq, JSON_UNESCAPED_UNICODE)) ?>" data-wa="<?= e($wapp) ?>" data-numero="<?= e($wa) ?>" data-esp="<?= e(json_encode($esp, JSON_UNESCAPED_UNICODE)) ?>">
  <section id="chat-ventana" hidden role="dialog" aria-modal="false" aria-label="Chat con Turnito, el asistente de MediBook" class="fixed inset-0 z-[70] flex flex-col overflow-hidden bg-papel shadow-2xl ring-1 ring-ciruela-200 sm:inset-auto sm:bottom-24 sm:left-4 sm:h-[min(38rem,calc(100vh-7rem))] sm:w-[min(54rem,calc(100vw-2rem))] sm:rounded-3xl">
    <header class="relative flex items-center gap-3 bg-gradient-to-r from-ciruela-800 to-ciruela-600 px-4 py-3 text-white">
      <span class="relative grid h-11 w-11 place-items-center rounded-full bg-mostaza-400"><?= Vista::parcial('partials/turnito', ['clase' => 'h-8 w-8']) ?><span class="absolute -bottom-0.5 -right-0.5 h-3.5 w-3.5 rounded-full bg-jade-400 ring-2 ring-ciruela-700"></span></span>
      <div class="min-w-0 flex-1"><p class="font-display text-xl font-extrabold leading-tight">Turnito</p><p class="flex items-center gap-1.5 text-xs text-ciruela-100"><span class="h-1.5 w-1.5 rounded-full bg-jade-300"></span>En línea · respuestas guiadas, sin diagnósticos</p></div>
      <button type="button" data-chat-reiniciar class="grid h-9 w-9 place-items-center rounded-full hover:bg-white/15" aria-label="Reiniciar la conversación" title="Reiniciar"><?= icono('rotate-ccw', 'h-4 w-4') ?></button>
      <button type="button" data-chat-cerrar class="grid h-9 w-9 place-items-center rounded-full hover:bg-white/15" aria-label="Cerrar el chat"><?= icono('x', 'h-5 w-5') ?></button>
    </header>
    <div class="flex min-h-0 flex-1 flex-col lg:flex-row">
      <aside class="shrink-0 border-b border-ciruela-100 bg-white lg:w-[18.5rem] lg:border-b-0 lg:border-r" aria-label="Preguntas frecuentes">
        <div class="px-2 pt-2"><button type="button" data-chat-pedido class="flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-mostaza-300 to-mostaza-400 px-3 py-2.5 text-sm font-extrabold text-ciruela-950 shadow hover:brightness-105"><?= icono('clipboard-list', 'h-4 w-4') ?>Armar mi pedido de cita</button>
          <div class="mt-2 flex justify-center gap-1" role="group" aria-label="Temas"><?php foreach ($temas as $t => $ids): ?><button type="button" data-tema="<?= e($ids) ?>" aria-pressed="<?= $ids === '' ? 'true' : 'false' ?>" class="rounded-full border border-ciruela-200 px-2.5 py-1 text-xs font-bold text-ciruela-800 aria-pressed:border-ciruela-700 aria-pressed:bg-ciruela-700 aria-pressed:text-white"><?= e($t) ?></button><?php endforeach; ?></div></div>
        <p class="hidden px-4 pb-1 pt-3 text-[11px] font-extrabold uppercase tracking-wide text-ciruela-600 lg:block">Preguntas frecuentes</p>
        <ul id="chat-faq" class="flex gap-2 overflow-x-auto p-2 [scrollbar-width:none] lg:[scrollbar-width:thin] lg:max-h-[calc(100%-7.5rem)] lg:flex-col lg:overflow-y-auto lg:overflow-x-hidden lg:pb-3">
          <?php foreach ($faq as $f): ?><li class="shrink-0"><button type="button" data-faq-id="<?= e($f['id']) ?>" class="group flex w-full items-center gap-2.5 rounded-2xl border border-ciruela-100 bg-papel px-2.5 py-2 text-left text-sm font-bold text-ciruela-900 transition hover:border-mostaza-400 hover:bg-mostaza-50 aria-current:border-ciruela-600 aria-current:bg-ciruela-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-mostaza-500"><span class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-ciruela-100 text-ciruela-700 group-hover:bg-ciruela-700 group-hover:text-mostaza-300"><?= icono($f['i'], 'h-4 w-4') ?></span><span class="whitespace-nowrap lg:whitespace-normal lg:flex-1"><?= e($f['q']) ?></span><?= icono('chevron-right', 'hidden h-4 w-4 text-ciruela-400 lg:block') ?></button></li><?php endforeach; ?>
        </ul>
      </aside>
      <div class="flex min-h-0 min-w-0 flex-1 flex-col">
        <div id="chat-mensajes" class="min-h-0 flex-1 space-y-3 overflow-y-auto bg-[radial-gradient(circle_at_1px_1px,rgba(81,42,111,.07)_1px,transparent_0)] bg-[length:18px_18px] p-4 text-sm" aria-live="polite"></div>
        <div id="chat-acciones" hidden class="flex flex-wrap items-center justify-center gap-2 border-t border-ciruela-100 bg-white px-3 py-2.5">
          <button type="button" data-chat-sig class="inline-flex items-center gap-1.5 rounded-full border-2 border-ciruela-200 px-3.5 py-2 text-xs font-extrabold text-ciruela-800 hover:bg-ciruela-50">Siguiente pregunta<?= icono('arrow-right', 'h-3.5 w-3.5') ?></button>
          <a data-chat-wa href="<?= e($wapp) ?>" target="_blank" rel="noopener noreferrer" class="grid h-9 w-9 place-items-center rounded-full bg-[#25D366] text-white" aria-label="Escribir por WhatsApp" title="WhatsApp (número de ejemplo)"><?= icono('red-whatsapp', 'h-4.5 w-4.5') ?></a>
          <a data-chat-llamado href="/#buscar" class="btn-primario !px-4 !py-2 !text-xs"><?= icono('calendar-plus', 'h-3.5 w-3.5') ?><span>Reservar cita</span></a>
        </div>
        <form id="chat-form" class="border-t border-ciruela-100 bg-white p-3">
          <div id="chat-rapidas" class="mb-2 hidden sm:flex flex-wrap justify-center gap-1.5"></div>
          <div class="flex items-center gap-2 rounded-full border-2 border-ciruela-200 bg-papel py-1 pl-4 pr-1 focus-within:border-ciruela-600"><label for="chat-texto" class="sr-only">Escribe tu consulta</label><input id="chat-texto" maxlength="160" autocomplete="off" placeholder="Escribe tu consulta…" class="min-w-0 flex-1 bg-transparent py-2 text-sm focus:outline-none"><button type="submit" class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-ciruela-700 text-white hover:bg-ciruela-800" aria-label="Enviar mensaje"><?= icono('send', 'h-4 w-4') ?></button></div>
          <p class="mt-1.5 text-center text-[10px] text-slate-500">Respuestas guiadas, no es una persona ni da diagnósticos. Datos de ejemplo.</p>
        </form>
      </div>
    </div>
  </section>
  <div data-flotante class="fixed bottom-4 left-4 z-[65] flex items-end gap-2">
    <button type="button" id="chat-boton" aria-expanded="false" aria-controls="chat-ventana" aria-label="Abrir el chat con Turnito" class="group relative grid h-16 w-16 shrink-0 place-items-center rounded-full bg-gradient-to-br from-mostaza-300 to-mostaza-500 shadow-xl ring-4 ring-white transition hover:scale-105 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ciruela-700 sm:h-[68px] sm:w-[68px]">
      <span class="absolute inset-0 animate-ping rounded-full bg-mostaza-400/50 motion-reduce:hidden"></span>
      <?= Vista::parcial('partials/turnito', ['clase' => 'relative h-10 w-10 animate-flota sm:h-11 sm:w-11']) ?>
      <span class="absolute right-0 top-0 h-4 w-4 rounded-full bg-jade-500 ring-2 ring-white" title="En línea"></span>
    </button>
    <div id="chat-saludo" hidden class="mb-2 flex max-w-[15rem] items-center gap-1 rounded-2xl rounded-bl-sm bg-white py-1.5 pl-3 pr-1 text-xs font-bold text-ciruela-900 shadow-xl ring-1 ring-ciruela-100 animate-subir">
      <button type="button" data-chat-abrir class="text-left">¡Hola! ¿Buscas horario? Te ayudo con tu turno.</button>
      <button type="button" data-saludo-cerrar class="grid h-6 w-6 shrink-0 place-items-center rounded-full text-slate-500 hover:bg-slate-100" aria-label="Cerrar saludo"><?= icono('x', 'h-3.5 w-3.5') ?></button>
    </div>
  </div>
</div>
<?= Vista::parcial('partials/whatsapp', ['wa' => $wa]) ?>
