<?php
use MediBook\Services\Chequeo;

/** Pieza interactiva «Arma tu chequeo». @var array $esp @var string $wa */
$porNombre = array_column($esp, 'id', 'nombre');
?>
<section id="chequeo" class="relative overflow-hidden bg-jade-700 px-6 py-20 text-white">
  <div class="pointer-events-none absolute inset-0 fondo-puntos-claro"></div>
  <div class="pointer-events-none absolute -left-16 top-1/3 h-72 w-72 rounded-full bg-mostaza-400/30 blur-3xl"></div>
  <div class="pointer-events-none absolute -right-16 bottom-0 h-80 w-80 rounded-full bg-ciruela-600/60 blur-3xl"></div>
  <div class="relative mx-auto max-w-6xl">
    <div class="titulo-seccion"><span class="chip bg-mostaza-400 text-ciruela-950"><?= icono('list-checks', 'h-3.5 w-3.5') ?>Arma tu chequeo</span><h2 class="mt-3 font-display text-4xl font-extrabold">Junta tus consultas y <span class="text-mostaza-300">paga menos</span></h2><p class="mt-3 text-jade-50">Elige un plan o marca las consultas. Precios y descuentos referenciales de ejemplo; no es una indicación médica.</p></div>
    <div id="chequeo-caja" class="grid items-stretch gap-6 lg:grid-cols-[1.4fr_1fr]" data-wa="<?= e($wa) ?>">
      <div class="flex flex-col gap-4 rounded-3xl bg-white/10 p-5 ring-1 ring-white/20">
        <div class="flex flex-wrap justify-center gap-2" role="group" aria-label="Planes sugeridos">
          <?php foreach (Chequeo::PLANES as $plan => $nombres): $ids = array_values(array_filter(array_map(fn ($n) => $porNombre[$n] ?? null, $nombres))); ?>
            <button type="button" data-plan="<?= e(implode(',', $ids)) ?>" class="rounded-full border-2 border-mostaza-300 px-4 py-2 text-sm font-extrabold text-mostaza-200 transition hover:bg-mostaza-400 hover:text-ciruela-950 aria-pressed:bg-mostaza-400 aria-pressed:text-ciruela-950" aria-pressed="false"><?= e($plan) ?></button>
          <?php endforeach; ?>
        </div>
        <div class="grid flex-1 grid-cols-2 gap-3 sm:grid-cols-4">
          <?php foreach ($esp as $e): ?>
            <label class="group cursor-pointer">
              <input type="checkbox" value="<?= (int) $e['id'] ?>" class="peer sr-only">
              <span class="flex h-full flex-col items-center justify-center gap-2 rounded-2xl bg-white px-2 py-4 text-center text-ciruela-900 shadow transition duration-300 group-hover:-translate-y-1 peer-checked:bg-mostaza-300 peer-checked:ring-4 peer-checked:ring-white peer-focus-visible:outline peer-focus-visible:outline-4 peer-focus-visible:outline-mostaza-400">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-ciruela-600 text-white transition group-hover:rotate-6"><?= icono($e['icono'], 'h-6 w-6') ?></span>
                <span class="text-sm font-extrabold leading-tight"><?= e($e['nombre']) ?></span><span class="monto text-xs font-bold text-jade-800"><?= bs($e['precio']) ?></span>
              </span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="boleto flex flex-col bg-papel px-7 py-6 text-tinta shadow-2xl" aria-live="polite">
        <p class="text-center text-xs font-extrabold uppercase tracking-widest text-ciruela-600">Tu boleto de chequeo</p>
        <ul id="chq-items" class="my-4 flex-1 space-y-2 border-y-2 border-dashed border-ciruela-200 py-4 text-sm"><li class="text-center text-slate-600">Marca una consulta para ver el total.</li></ul>
        <dl class="space-y-1 text-sm">
          <div class="flex justify-between"><dt>Subtotal</dt><dd id="chq-sub" class="monto">Bs&nbsp;0,00</dd></div>
          <div class="flex justify-between font-bold text-jade-700"><dt>Descuento <span id="chq-pct">0</span>%</dt><dd id="chq-desc" class="monto">Bs&nbsp;0,00</dd></div>
          <div class="flex items-end justify-between border-t border-ciruela-200 pt-2"><dt class="font-extrabold">Total <span id="chq-min" class="block text-xs font-normal text-slate-600">0 min de consulta</span></dt><dd id="chq-total" class="monto font-display text-3xl font-extrabold text-ciruela-900">Bs&nbsp;0,00</dd></div>
        </dl>
        <a id="chq-wa" target="_blank" rel="noopener noreferrer" aria-disabled="true" class="btn-jade mt-4 w-full !py-3 aria-disabled:pointer-events-none aria-disabled:opacity-40"><?= icono('red-whatsapp', 'h-5 w-5') ?>Pedirlo por WhatsApp</a>
      </div>
    </div>
  </div>
</section>
