<?php
use MediBook\Core\Vista;

/** @var string $wa @var string $tel @var string $dir @var string $clinica */
?>
<footer class="relative overflow-hidden bg-ciruela-950 text-ciruela-100">
  <div class="pointer-events-none absolute inset-0 fondo-puntos-claro opacity-40"></div>
  <div class="relative mx-auto grid max-w-7xl gap-10 px-6 py-14 sm:grid-cols-2 lg:grid-cols-4">
    <div class="text-center sm:text-left"><a href="/" class="inline-flex items-center gap-2.5"><img src="/assets/img/logo.svg" alt="" class="h-11 w-11" width="44" height="44"><span class="font-display text-2xl font-extrabold text-white">MediBook</span></a>
      <p class="mt-3 text-sm">El cuaderno de turnos de tu consultorio: reserva, reprograma y sigue tu turno sin llamadas ni filas.</p>
      <?= Vista::parcial('partials/redes', ['clase' => 'mt-4 flex justify-center gap-2 sm:justify-start', 'tam' => 'h-10 w-10']) ?><p class="mt-2 text-[11px] text-ciruela-300">Perfiles de redes de ejemplo.</p></div>
    <div class="text-center sm:text-left"><h3 class="mb-3 flex items-center justify-center gap-2 font-display text-lg font-extrabold text-white sm:justify-start"><?= icono('layers', 'h-5 w-5 text-mostaza-300') ?>Servicios</h3>
      <ul class="space-y-2 text-sm"><li><a class="hover:text-mostaza-300" href="/#especialidades">Especialidades</a></li><li><a class="hover:text-mostaza-300" href="/#buscar">Buscar horario libre</a></li><li><a class="hover:text-mostaza-300" href="/#doctores">Equipo médico</a></li><li><a class="hover:text-mostaza-300" href="/turno">Seguir mi turno</a></li></ul></div>
    <div class="text-center sm:text-left"><h3 class="mb-3 flex items-center justify-center gap-2 font-display text-lg font-extrabold text-white sm:justify-start"><?= icono('user-round', 'h-5 w-5 text-mostaza-300') ?>Tu cuenta</h3>
      <ul class="space-y-2 text-sm"><li><a class="hover:text-mostaza-300" href="/ingresar">Ingresar</a></li><li><a class="hover:text-mostaza-300" href="/registro">Crear cuenta de paciente</a></li><li><a class="hover:text-mostaza-300" href="/#preguntas">Preguntas frecuentes</a></li></ul></div>
    <div class="text-center sm:text-left"><h3 class="mb-3 flex items-center justify-center gap-2 font-display text-lg font-extrabold text-white sm:justify-start"><?= icono('map-pin', 'h-5 w-5 text-mostaza-300') ?>Contacto</h3>
      <ul class="space-y-2 text-sm"><li class="flex items-start justify-center gap-2 sm:justify-start"><?= icono('phone', 'mt-0.5 h-4 w-4 text-mostaza-300') ?><?= e($tel) ?></li><li class="flex items-start justify-center gap-2 sm:justify-start"><?= icono('map-pin', 'mt-0.5 h-4 w-4 shrink-0 text-mostaza-300') ?><?= e($dir) ?></li><li class="flex items-start justify-center gap-2 sm:justify-start"><?= icono('clock', 'mt-0.5 h-4 w-4 shrink-0 text-mostaza-300') ?>Lun a vie 8:00–18:00 · Sáb 9:00–12:00</li></ul></div>
  </div>
  <div class="relative border-t border-white/10 px-6 py-4 text-center text-xs text-ciruela-300">© <?= date('Y') ?> <?= e($clinica) ?> · Datos de médicos, pacientes y precios de ejemplo; pagos simulados. MediBook no reemplaza una consulta médica ni atiende urgencias.</div>
</footer>
