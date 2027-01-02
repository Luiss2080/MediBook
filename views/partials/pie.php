<?php
use MediBook\Core\Vista;
use MediBook\Http\Menu;

/** @var string $wa @var string $tel @var string $dir @var string $clinica */
$esp = Menu::grupos()[0]['items'];
$clinicaLinks = [['Equipo médico', 'users-round', '/#doctores'], ['Buscar horario', 'search', '/#buscar'], ['Seguir mi turno', 'ticket', '/turno'], ['Preguntas', 'circle-help', '/#preguntas'], ['Ingresar', 'log-in', '/ingresar']];
$col = 'mb-5 flex items-center justify-center gap-2 font-display text-lg font-extrabold text-white';
$ficha = 'grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white/10 text-mostaza-300 transition group-hover:bg-mostaza-400 group-hover:text-ciruela-950';
?>
<footer class="relative overflow-hidden bg-ciruela-950 text-ciruela-100" id="pie">
  <div class="pointer-events-none absolute inset-0 fondo-puntos-claro opacity-40"></div>
  <div class="relative h-1 bg-gradient-to-r from-transparent via-mostaza-400 to-transparent"></div>
  <section class="relative mx-auto grid max-w-7xl items-center gap-8 px-6 pb-8 pt-14 lg:grid-cols-2" aria-labelledby="pie-frase">
    <div class="text-center lg:text-left"><h2 id="pie-frase" class="font-display text-4xl font-extrabold leading-tight text-white lg:text-[2.6rem]">Cuéntanos qué necesitas.<span class="block text-mostaza-300">Te damos tu turno.</span></h2><p class="mt-3 text-ciruela-100">Completa la frase y seguimos la charla por WhatsApp.</p></div>
    <form id="pie-form" class="relative mt-10 lg:mt-6" data-wa="<?= e($wa) ?>">
      <?= Vista::parcial('partials/turnito', ['clase' => 'absolute -top-12 left-8 h-14 w-14 animate-flota drop-shadow-lg']) ?>
      <div class="flex items-center gap-2 rounded-full border-2 border-mostaza-400/60 bg-ciruela-900/80 p-1.5 pl-5 shadow-xl focus-within:border-mostaza-300">
        <label for="pie-necesito" class="shrink-0 font-display font-extrabold text-mostaza-300">Necesito</label>
        <input id="pie-necesito" name="necesito" maxlength="120" autocomplete="off" data-ejemplos="una cita de pediatría|un chequeo de corazón|cambiar mi hora|ver mi turno|una receta" placeholder="una cita médica…" class="min-w-0 flex-1 bg-transparent py-2 text-white placeholder:text-ciruela-300 focus:outline-none">
        <button type="submit" aria-label="Enviar por WhatsApp" class="inline-flex h-12 shrink-0 items-center justify-center gap-2 rounded-full bg-[#25D366] px-4 text-sm font-extrabold text-ciruela-950 transition hover:brightness-110 sm:px-6"><?= icono('red-whatsapp', 'h-5 w-5') ?><span class="hidden sm:inline">Enviar por WhatsApp</span></button>
      </div>
      <p class="mt-2 text-center text-[11px] text-ciruela-300">Número de WhatsApp de ejemplo.</p>
    </form>
  </section>
  <div class="relative mx-auto max-w-7xl px-6"><div class="h-px bg-gradient-to-r from-transparent via-white/25 to-transparent"></div></div>
  <div class="relative mx-auto grid max-w-7xl gap-10 px-6 py-12 lg:grid-cols-[1fr_1.5fr_0.9fr_1.45fr]">
    <div class="text-center"><a href="/" class="inline-flex items-center gap-2.5"><img src="/assets/img/logo.svg" alt="" class="h-12 w-12" width="48" height="48"><span class="font-display text-3xl font-extrabold text-white">MediBook</span></a>
      <p class="mx-auto mt-3 max-w-xs text-sm">El cuaderno de turnos de tu consultorio: reserva, reprograma y sigue tu turno sin llamadas ni filas.</p>
      <?= Vista::parcial('partials/redes', ['clase' => 'mt-5 flex justify-center gap-1.5', 'tam' => 'h-9 w-9']) ?><p class="mt-2 text-[11px] text-ciruela-300">Perfiles de redes de ejemplo.</p></div>
    <div class="lg:border-l lg:border-white/10 lg:pl-8"><h3 class="<?= $col ?>"><span class="h-2 w-2 rounded-full bg-mostaza-400"></span>Especialidades</h3>
      <ul class="grid gap-x-4 gap-y-2.5 sm:grid-cols-2"><?php foreach ($esp as $it): ?><li><a href="<?= e($it['u']) ?>" class="group flex items-center gap-3 text-sm font-semibold text-white"><span class="<?= $ficha ?>"><?= icono($it['i'], 'h-4 w-4') ?></span><?= e($it['t']) ?></a></li><?php endforeach; ?></ul></div>
    <div class="lg:border-l lg:border-white/10 lg:pl-8"><h3 class="<?= $col ?>"><span class="h-2 w-2 rounded-full bg-mostaza-400"></span>MediBook</h3>
      <ul class="space-y-2.5"><?php foreach ($clinicaLinks as [$t, $i, $u]): ?><li><a href="<?= e($u) ?>" class="group flex items-center gap-3 text-sm font-semibold text-white"><span class="<?= $ficha ?>"><?= icono($i, 'h-4 w-4') ?></span><?= e($t) ?></a></li><?php endforeach; ?></ul></div>
    <div id="contacto" class="scroll-mt-24 lg:border-l lg:border-white/10 lg:pl-8"><h3 class="<?= $col ?>"><span class="h-2 w-2 rounded-full bg-mostaza-400"></span>Hablemos</h3>
      <ul class="space-y-3 text-sm">
        <li class="flex items-center gap-3"><span class="<?= $ficha ?>"><?= icono('phone', 'h-4 w-4') ?></span><a href="tel:<?= e(preg_replace('/\s+/', '', $tel)) ?>" class="font-extrabold text-white"><?= e($tel) ?></a></li>
        <li class="flex items-center gap-3"><span class="<?= $ficha ?>"><?= icono('mail', 'h-4 w-4') ?></span><a href="mailto:citas@medibook.example" class="min-w-0 whitespace-nowrap text-white">citas@medibook.example</a><button type="button" data-copiar="citas@medibook.example" class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-mostaza-300 hover:bg-white/10" aria-label="Copiar el correo" title="Copiar"><?= icono('copy', 'h-4 w-4') ?></button></li>
        <li class="flex items-center gap-3"><span class="<?= $ficha ?>"><?= icono('map-pin', 'h-4 w-4') ?></span><span class="text-white"><?= e($dir) ?></span></li>
        <li class="flex items-center gap-3"><span class="<?= $ficha ?>"><?= icono('clock', 'h-4 w-4') ?></span><span class="text-white">Lun a vie 8:00–18:00 · Sáb 9:00–12:00<span id="pie-estado" class="mt-0.5 flex items-center gap-1.5 text-xs font-extrabold text-ciruela-300"><span class="h-2 w-2 rounded-full bg-ciruela-400"></span>Consultando horario…</span></span></li>
      </ul>
      <a href="https://www.google.com/maps/search/?api=1&amp;query=<?= e(rawurlencode('Equipetrol Norte, Santa Cruz de la Sierra')) ?>" target="_blank" rel="noopener noreferrer" class="group relative mt-4 block overflow-hidden rounded-2xl ring-1 ring-white/15" aria-label="Abrir la zona en el mapa">
        <svg viewBox="0 0 240 90" class="block w-full" aria-hidden="true"><rect width="240" height="90" fill="#3d2054"/><path d="M0 28H240M0 66H240M46 0V90M122 0V90M196 0V90" stroke="#fff" stroke-opacity=".14" stroke-width="7"/><path d="M-4 84C60 70 90 20 150 36S220 20 246 8" fill="none" stroke="#1faa81" stroke-width="3" stroke-dasharray="7 5"/><g fill="#f4b81f"><path d="M84 22a11 11 0 0 1 11 11c0 8-11 19-11 19S73 41 73 33a11 11 0 0 1 11-11z"/><circle cx="84" cy="33" r="4" fill="#3d2054"/></g><g fill="#1faa81"><path d="M170 34a9 9 0 0 1 9 9c0 7-9 15-9 15s-9-8-9-15a9 9 0 0 1 9-9z"/><circle cx="170" cy="43" r="3" fill="#3d2054"/></g></svg>
        <span class="absolute inset-x-0 bottom-0 flex items-center justify-center gap-1.5 bg-ciruela-950/85 py-1.5 text-xs font-extrabold text-white group-hover:text-mostaza-300"><?= icono('map', 'h-3.5 w-3.5') ?>Equipetrol y Urbarí · ver en el mapa</span></a></div>
  </div>
  <div class="relative border-t border-white/10"><div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-6 pb-20 pt-4 text-xs sm:px-28 sm:pb-4 text-ciruela-300">
    <p class="min-w-0 flex-1 basis-72">© <?= date('Y') ?> <?= e($clinica) ?> · Datos, precios y perfiles de ejemplo; pagos simulados. No reemplaza una consulta médica ni atiende urgencias.</p>
    <nav class="flex items-center gap-4 font-bold text-ciruela-100" aria-label="Legal"><a class="hover:text-mostaza-300" href="/privacidad">Privacidad</a><a class="hover:text-mostaza-300" href="/terminos">Términos</a><a class="hover:text-mostaza-300" href="/cookies">Cookies</a></nav>
    <button type="button" data-subir class="grid h-10 w-10 place-items-center rounded-full bg-mostaza-400 text-ciruela-950 shadow-lg transition hover:-translate-y-1" aria-label="Volver arriba"><?= icono('arrow-up', 'h-5 w-5') ?></button>
  </div></div>
</footer>
