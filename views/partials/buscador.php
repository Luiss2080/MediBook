<?php
use MediBook\Http\Faq;
use MediBook\Http\Menu;

$entradas = [];
foreach (Menu::grupos() as $g) {
    foreach ($g['items'] as $it) {
        $entradas[] = [$g['titulo'], $it['t'], trim($it['d'] . ' ' . ($it['x'] ?? '')), $it['i'], $it['u']];
    }
}
foreach (Faq::lista() as $q) {
    $entradas[] = ['Preguntas', $q['q'], $q['r'], $q['i'], $q['u'] && $q['u'] !== 'wa' ? $q['u'] : '/#preguntas'];
}
?>
<div id="paleta-web" hidden class="fixed inset-0 z-[90] items-start justify-center bg-ciruela-950/70 p-3 pt-[10vh] backdrop-blur-sm [&:not([hidden])]:flex" role="dialog" aria-modal="true" aria-label="Buscar en MediBook">
  <div class="flex max-h-[75vh] w-full max-w-xl animate-subir flex-col overflow-hidden rounded-3xl bg-white shadow-2xl">
    <div class="flex items-center gap-3 border-b-4 border-mostaza-400 px-4 py-3"><?= icono('search', 'h-5 w-5 text-ciruela-700') ?><input type="search" autocomplete="off" placeholder="Especialidad, turno, precios…" aria-label="Escribe para buscar" class="min-w-0 flex-1 bg-transparent py-1 focus:outline-none"><button type="button" data-buscador-cerrar class="rounded-lg bg-ciruela-100 px-2 py-1 text-xs font-bold text-ciruela-800">Esc</button></div>
    <ul class="overflow-y-auto p-2">
      <?php foreach ($entradas as [$grupo, $t, $d, $i, $u]): ?>
        <li data-buscar="<?= e(mb_strtolower("$grupo $t $d")) ?>"><a href="<?= e($u) ?>" class="flex items-center gap-3 rounded-xl px-3 py-2 hover:bg-mostaza-50 focus:bg-mostaza-100 focus:outline-none"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-ciruela-100 text-ciruela-700"><?= icono($i, 'h-4 w-4') ?></span><span class="min-w-0 flex-1 text-left"><span class="block text-sm font-extrabold text-ciruela-900"><?= e($t) ?></span><span class="block truncate text-xs text-slate-600"><?= e($d) ?></span></span><span class="text-[10px] font-bold uppercase text-ciruela-500"><?= e($grupo) ?></span></a></li>
      <?php endforeach; ?>
    </ul>
    <p data-buscador-vacio hidden class="p-6 text-center text-sm text-slate-600">Nada con ese texto. Prueba con «turno» o «pediatría».</p>
  </div>
</div>
