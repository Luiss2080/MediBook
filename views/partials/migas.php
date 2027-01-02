<?php
/** @var string $titulo */
?>
<div class="relative z-20 h-0"><nav aria-label="Migas de pan" class="absolute inset-x-0 top-3 flex justify-center px-4">
  <ol class="flex items-center gap-2 rounded-full bg-ciruela-950/90 p-1.5 pr-4 text-[11px] font-extrabold uppercase tracking-wider shadow-lg">
    <li><a href="/" class="flex items-center gap-2 text-ciruela-100 hover:text-mostaza-300"><span class="grid h-7 w-7 place-items-center rounded-full bg-mostaza-400 text-ciruela-950"><?= icono('house', 'h-3.5 w-3.5') ?></span>Inicio</a></li>
    <li aria-hidden="true" class="text-mostaza-400">/</li>
    <li aria-current="page" class="text-white"><?= e($titulo) ?></li>
  </ol></nav></div>
