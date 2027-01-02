<?php
use MediBook\Core\Vista;

/** @var array $esp @var array $docs @var array $cifras @var string $wa */
$faq = [
    ['¿Cómo reservo una cita?', 'Busca un doctor y un boleto de horario libre en el buscador de esta página, elige el que prefieras y crea tu cuenta de paciente (o ingresa). La cita queda reservada al instante.'],
    ['¿Puedo cambiar o cancelar mi cita?', 'Sí. Desde tu panel puedes reprogramar o cancelar con al menos 4 horas de anticipación. Si falta menos tiempo, llama a recepción.'],
    ['¿Cómo pago la consulta?', 'En esta demostración los pagos son simulados: no se mueve dinero real. En una clínica real, el cobro se registra en recepción o en el panel.'],
    ['¿Qué es el turno y cómo lo sigo?', 'Cuando llegas a la clínica, recepción te asigna un número de turno. Con el código de tu cita y tu cédula puedes ver cuántas personas esperan antes que tú.'],
    ['¿Atienden urgencias?', 'No. MediBook es para citas programadas. Ante una urgencia, acude de inmediato al servicio de emergencias más cercano.'],
    ['¿Los datos de esta web son reales?', 'No. Los doctores, pacientes, precios y perfiles de redes son de ejemplo, creados para mostrar el sistema.'],
];
?>
<main>
<section class="relative overflow-hidden bg-gradient-to-br from-ciruela-950 via-ciruela-800 to-ciruela-900 text-white">
  <div class="pointer-events-none absolute inset-0 fondo-cuadricula-claro opacity-60"></div>
  <div class="pointer-events-none absolute -left-20 top-0 h-80 w-80 rounded-full bg-mostaza-400/25 blur-3xl"></div>
  <div class="pointer-events-none absolute -right-20 bottom-0 h-96 w-96 rounded-full bg-jade-500/25 blur-3xl"></div>
  <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-6 py-16 lg:grid-cols-2 lg:py-24">
    <div class="text-center lg:text-left">
      <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-extrabold uppercase tracking-widest text-mostaza-300"><?= icono('map-pin', 'h-4 w-4') ?>Santa Cruz de la Sierra</p>
      <h1 class="mt-5 font-display text-4xl font-extrabold leading-[1.05] sm:text-6xl">Tu cita médica, <span class="relative whitespace-nowrap text-mostaza-300">sin filas<svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 200 12" fill="none" aria-hidden="true"><path d="M2 8c40-8 90-8 196-2" stroke="#f4b81f" stroke-width="4" stroke-linecap="round"/></svg></span> ni llamadas</h1>
      <p class="mx-auto mt-6 max-w-xl text-lg text-ciruela-100 lg:mx-0">Elige doctor, toma tu boleto de horario libre y sigue tu turno en vivo. Todo en un cuaderno que no se pierde.</p>
      <div class="mt-8 flex flex-wrap justify-center gap-3 lg:justify-start"><a href="#buscar" class="btn-mostaza !px-6 !py-3.5 text-base"><?= icono('search', 'h-5 w-5') ?>Buscar horario libre</a><a href="/ingresar" class="btn-borde !border-white/40 !bg-white/10 !px-6 !py-3.5 text-base !text-white hover:!bg-white/20"><?= icono('log-in', 'h-5 w-5') ?>Ingresar</a></div>
      <dl class="mt-10 grid grid-cols-3 gap-3 text-center">
        <?php foreach ([[$cifras['doctores'], 'doctores', 'stethoscope'], [$cifras['especialidades'], 'especialidades', 'layers'], [number_format($cifras['atendidas'], 0, ',', '.'), 'consultas atendidas', 'circle-check']] as [$n, $t, $ic]): ?>
          <div class="rounded-2xl bg-white/10 p-3 backdrop-blur"><?= icono($ic, 'mx-auto h-5 w-5 text-mostaza-300') ?><dd class="mt-1 font-display text-2xl font-extrabold" data-conteo><?= e($n) ?></dd><dt class="text-xs text-ciruela-100"><?= e($t) ?></dt></div>
        <?php endforeach; ?>
      </dl>
    </div>
    <div class="flex w-full justify-center"><div class="flex w-full justify-center animate-flota"><?= Vista::parcial('partials/ilustracion_hero') ?></div></div>
  </div>
  <svg class="relative -mb-px block h-12 w-full" viewBox="0 0 1440 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0 24c240 30 480 30 720 6s480-30 720 0v18H0Z" fill="#1faa81"/><path d="M0 36c240-20 480-6 720 4s480-6 720-18v26H0Z" fill="#ffe18a"/></svg>
</section>

<div class="overflow-hidden border-y-4 border-mostaza-400 bg-mostaza-300 py-3 text-ciruela-950" aria-label="Especialidades disponibles">
  <div class="flex w-max animate-cinta gap-10 whitespace-nowrap font-display text-xl font-extrabold">
    <?php for ($i = 0; $i < 2; $i++): foreach ($esp as $e): ?><span class="inline-flex items-center gap-2"><?= icono($e['icono'], 'h-6 w-6') ?><?= e($e['nombre']) ?><?= icono('sparkles', 'h-4 w-4 text-ciruela-600') ?></span><?php endforeach; endfor; ?>
  </div>
</div>

<section id="especialidades" class="relative overflow-hidden bg-papel px-6 py-20">
  <div class="pointer-events-none absolute inset-0 renglones opacity-80"></div><div class="pointer-events-none absolute -right-10 top-10 h-64 w-64 rounded-full bg-jade-300/30 blur-3xl"></div>
  <div class="relative mx-auto max-w-7xl">
    <div class="titulo-seccion"><span class="chip bg-ciruela-100 text-ciruela-700"><?= icono('layers', 'h-3.5 w-3.5') ?>Especialidades</span><h2 class="mt-3 font-display text-4xl font-extrabold text-ciruela-900">Un cuaderno para <span class="text-mostaza-600">cada consulta</span></h2><p class="mt-3 text-slate-700">Precios y tiempos claros desde el principio. Los valores son de ejemplo.</p></div>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ($esp as $i => $e): ?>
        <article data-rev style="transition-delay:<?= ($i % 4) * 80 ?>ms" class="tarjeta tarjeta-centro group gap-2">
          <span class="grid h-16 w-16 place-items-center rounded-2xl bg-gradient-to-br from-ciruela-500 to-ciruela-800 icono-vivo text-white shadow-lg transition group-hover:rotate-6 group-hover:from-mostaza-400 group-hover:to-mostaza-500 group-hover:text-ciruela-950"><?= icono($e['icono'], 'h-8 w-8') ?></span>
          <h3 class="font-display text-xl font-extrabold"><?= e($e['nombre']) ?></h3><p class="text-sm text-slate-700"><?= e($e['descripcion']) ?></p>
          <p class="mt-auto flex flex-wrap justify-center gap-2 pt-2"><span class="chip bg-jade-100 text-jade-800"><?= bs($e['precio']) ?></span><span class="chip bg-ciruela-100 text-ciruela-800"><?= icono('timer', 'h-3.5 w-3.5') ?><?= (int) $e['duracion_min'] ?> min</span></p>
          <a href="#buscar" data-esp="<?= (int) $e['id'] ?>" class="mt-1 inline-flex items-center gap-1 text-sm font-bold text-ciruela-700 underline"><?= icono('calendar-plus', 'h-4 w-4') ?>Ver horarios</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="buscar" class="relative overflow-hidden bg-gradient-to-br from-ciruela-800 to-ciruela-950 px-6 py-20 text-white">
  <div class="pointer-events-none absolute inset-0 fondo-puntos-claro"></div>
  <div class="relative mx-auto max-w-7xl">
    <div class="titulo-seccion"><span class="chip bg-mostaza-400 text-ciruela-950"><?= icono('ticket', 'h-3.5 w-3.5') ?>Buscador de citas</span><h2 class="mt-3 font-display text-4xl font-extrabold">Toma tu <span class="text-mostaza-300">boleto de horario</span></h2><p class="mt-3 text-ciruela-100">Mira quién atiende y cuándo. Para reservar necesitas ingresar o crear tu cuenta.</p></div>
    <form id="buscador" class="mx-auto mb-8 grid max-w-3xl gap-3 rounded-2xl bg-white/10 p-4 backdrop-blur sm:grid-cols-3">
      <label class="block text-left"><span class="mb-1 block text-xs font-bold uppercase tracking-wide text-mostaza-300">Especialidad</span><select id="b-esp" class="campo"><option value="">Todas</option><?php foreach ($esp as $e): ?><option value="<?= (int) $e['id'] ?>"><?= e($e['nombre']) ?></option><?php endforeach; ?></select></label>
      <label class="block text-left"><span class="mb-1 block text-xs font-bold uppercase tracking-wide text-mostaza-300">Desde el día</span><input id="b-fecha" type="date" class="campo" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>"></label>
      <button id="b-ir" class="btn-mostaza self-end !py-3"><?= icono('search', 'h-4 w-4') ?>Buscar</button>
    </form>
    <div id="resultados-caja"><div id="resultados" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3 [&_article]:text-tinta" aria-live="polite"><p class="col-span-full py-8 text-center text-ciruela-100">Buscando horarios libres…</p></div>
    <p class="mt-8 text-center"><button type="button" id="ver-mas" hidden class="btn-mostaza !px-6 !py-3"></button></p></div>
  </div>
</section>

<?= Vista::parcial('partials/chequeo', ['esp' => $esp, 'wa' => $wa]) ?>

<section class="relative overflow-hidden bg-jade-50 px-6 py-20">
  <div class="pointer-events-none absolute inset-0 fondo-cruces"></div>
  <div class="relative mx-auto max-w-5xl"><div class="titulo-seccion"><span class="chip bg-jade-100 text-jade-800"><?= icono('list-checks', 'h-3.5 w-3.5') ?>Así funciona</span><h2 class="mt-3 font-display text-4xl font-extrabold text-ciruela-900">Tres pasos y <span class="text-jade-600">listo</span></h2></div>
    <ol class="grid gap-6 md:grid-cols-3">
      <?php foreach ([['search', 'Elige', 'Busca la especialidad, el doctor y un horario libre.'], ['ticket', 'Reserva', 'Toma tu boleto con tu cuenta de paciente. Recibes un aviso.'], ['armchair', 'Llega y espera', 'Al llegar recibes tu turno y ves cuántos faltan en vivo.']] as $i => [$ic, $t, $d]): ?>
        <li data-rev class="boleto relative bg-white px-6 py-8 text-center shadow-lg transition hover:-translate-y-1.5"><span class="absolute left-1/2 top-3 -translate-x-1/2 font-display text-5xl font-extrabold text-ciruela-100"><?= $i + 1 ?></span>
          <span class="relative mx-auto mt-6 grid h-14 w-14 place-items-center rounded-2xl bg-mostaza-400 text-ciruela-950"><?= icono($ic, 'h-7 w-7') ?></span><h3 class="relative mt-3 font-display text-xl font-extrabold"><?= e($t) ?></h3><p class="relative mt-1 text-sm text-slate-700"><?= e($d) ?></p></li>
      <?php endforeach; ?></ol>
  </div>
</section>

<section id="doctores" class="relative overflow-hidden bg-papel-2 px-6 py-20">
  <div class="pointer-events-none absolute inset-0 fondo-diagonal"></div>
  <div class="relative mx-auto max-w-7xl"><div class="titulo-seccion"><span class="chip bg-ciruela-100 text-ciruela-700"><?= icono('stethoscope', 'h-3.5 w-3.5') ?>Equipo médico</span><h2 class="mt-3 font-display text-4xl font-extrabold text-ciruela-900">Doctores que <span class="text-mostaza-600">te esperan</span></h2><p class="mt-3 text-slate-700">Perfiles de ejemplo: nombres y matrículas ficticios.</p></div>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
      <?php foreach ($docs as $i => $d): ?>
        <article data-rev style="transition-delay:<?= ($i % 5) * 70 ?>ms" class="tarjeta tarjeta-centro gap-1.5">
          <span class="grid h-16 w-16 place-items-center rounded-full bg-gradient-to-br from-jade-500 to-ciruela-600 font-display text-xl font-extrabold text-white ring-4 ring-mostaza-200"><?= e(\MediBook\Core\Util::iniciales(preg_replace('/^Dra?\.\s+/', '', $d['nombre']))) ?></span>
          <h3 class="font-display text-base font-extrabold leading-tight"><?= e($d['nombre']) ?></h3><span class="chip bg-jade-100 text-jade-800"><?= icono($d['icono'], 'h-3.5 w-3.5') ?><?= e($d['especialidad']) ?></span>
          <p class="text-xs text-slate-600"><?= e($d['consultorio']) ?> · <?= e($d['sede']) ?></p><p class="text-xs font-bold text-ciruela-700"><?= (int) $d['anios'] ?> años de experiencia</p></article>
      <?php endforeach; ?>
    </div></div>
</section>

<section class="relative overflow-hidden bg-mostaza-100 px-6 py-16">
  <div class="pointer-events-none absolute inset-0 fondo-diagonal"></div>
  <div class="relative mx-auto grid max-w-5xl items-center gap-8 md:grid-cols-2">
    <div class="text-center"><span class="chip bg-ciruela-700 text-white"><?= icono('hourglass', 'h-3.5 w-3.5') ?>Turno en vivo</span><h2 class="mt-3 font-display text-3xl font-extrabold text-ciruela-900">¿Ya llegaste? <span class="text-ciruela-600">Sigue tu turno</span></h2><p class="mt-2 text-sm text-slate-700">Con el código de tu cita y tu cédula ves cuántas personas esperan antes que tú y una espera estimada.</p></div>
    <form action="/turno" method="get" class="mx-auto grid w-full max-w-md gap-3 rounded-2xl bg-white p-5 shadow-xl">
      <?= \MediBook\Core\Ui::campo('codigo', 'Código de la cita', 'text', '', 'required maxlength="8" placeholder="Ej.: 3WDMM454" autocomplete="off"', 'qr-code') ?>
      <?= \MediBook\Core\Ui::campo('ci', 'Cédula de identidad', 'text', '', 'required maxlength="20" autocomplete="off"', 'id-card') ?>
      <button class="btn-primario"><?= icono('search', 'h-4 w-4') ?>Ver mi turno</button></form>
  </div>
</section>

<section id="preguntas" class="relative overflow-hidden bg-papel px-6 py-20">
  <div class="pointer-events-none absolute inset-0 renglones opacity-70"></div>
  <div class="relative mx-auto max-w-3xl"><div class="titulo-seccion"><span class="chip bg-ciruela-100 text-ciruela-700"><?= icono('circle-help', 'h-3.5 w-3.5') ?>Preguntas</span><h2 class="mt-3 font-display text-4xl font-extrabold text-ciruela-900">Lo que más <span class="text-mostaza-600">nos preguntan</span></h2></div>
    <div class="space-y-3"><?php foreach ($faq as [$q, $r]): ?>
      <details class="group rounded-2xl border border-ciruela-100 bg-white shadow-sm open:shadow-lg"><summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-5 py-4 text-left font-bold"><span class="flex items-center gap-3"><?= icono('circle-help', 'h-5 w-5 shrink-0 text-mostaza-600') ?><?= e($q) ?></span><?= icono('chevron-down', 'h-5 w-5 shrink-0 text-ciruela-500 transition group-open:rotate-180') ?></summary><p class="px-5 pb-5 text-left text-sm text-slate-700"><?= e($r) ?></p></details>
    <?php endforeach; ?></div></div>
</section>

<section class="relative overflow-hidden bg-gradient-to-r from-jade-700 to-jade-600 px-6 py-16 text-center text-white">
  <div class="pointer-events-none absolute inset-0 fondo-puntos-claro"></div>
  <div class="relative mx-auto max-w-2xl"><?= icono('red-whatsapp', 'mx-auto h-12 w-12') ?><h2 class="mt-3 font-display text-3xl font-extrabold sm:text-4xl">¿Prefieres que te ayudemos por <span class="text-mostaza-300">WhatsApp</span>?</h2><p class="mt-3 text-jade-50">Escríbenos y recepción te ayuda a elegir doctor y horario. (Número de ejemplo.)</p>
    <a href="https://wa.me/<?= e($wa) ?>?text=<?= rawurlencode('Hola, quiero reservar una cita en MediBook.') ?>" target="_blank" rel="noopener noreferrer" class="btn-mostaza mt-6 !px-7 !py-3.5 text-base"><?= icono('red-whatsapp', 'h-5 w-5') ?>Escribir por WhatsApp</a></div>
</section>
</main>
