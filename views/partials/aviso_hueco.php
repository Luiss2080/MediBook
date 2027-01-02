<?php
use MediBook\Services\ListaEspera;

/** Botón «Avísame si se libera antes» de una cita del paciente. @var array $c */
if (!in_array($c['estado'], ['pendiente', 'confirmada'], true)) {
    return;
}
$si = ListaEspera::anotado((int) $c['id']);
?>
<form method="post" action="/panel/citas/<?= (int) $c['id'] ?>/espera" class="mt-1">
  <?= csrf() ?>
  <button aria-pressed="<?= $si ? 'true' : 'false' ?>" class="inline-flex items-center gap-1.5 rounded-full border-2 px-3 py-1 text-xs font-extrabold transition <?= $si ? 'border-jade-500 bg-jade-100 text-jade-800' : 'border-mostaza-300 bg-white text-ciruela-800 hover:bg-mostaza-100' ?>">
    <?= icono($si ? 'bell-ring' : 'bell', 'h-3.5 w-3.5') ?><?= $si ? 'Te avisaremos si se libera antes' : 'Avísame si se libera antes' ?>
  </button>
</form>
