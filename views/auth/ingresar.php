<?php
use MediBook\Core\Env;
use MediBook\Panel\Presentar;

/** @var ?string $error @var string $email */
$rapidos = [];
if (Env::esDesarrollo() && Env::get('DEMO_CLAVE') !== '') {
    foreach (['admin' => ['DEMO_ADMIN', 'shield-check'], 'recepcion' => ['DEMO_RECEPCION', 'armchair'], 'doctor' => ['DEMO_DOCTOR', 'stethoscope'], 'paciente' => ['DEMO_PACIENTE', 'user-round']] as $rol => [$var, $ic]) {
        if (Env::get($var) !== '') {
            $rapidos[$rol] = [Env::get($var), $ic];
        }
    }
}
?>
<div class="text-center">
  <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-ciruela-600 text-white shadow-lg"><?= icono('log-in', 'h-7 w-7') ?></span>
  <h1 class="mt-3 font-display text-3xl font-extrabold text-ciruela-900">Abre tu <span class="text-mostaza-600">cuaderno</span></h1>
  <p class="mt-1 text-sm text-slate-600">Ingresa para ver tus citas, turnos y recetas.</p>
</div>
<?php if ($rapidos): ?>
  <div class="mt-5 rounded-2xl border-2 border-dashed border-mostaza-300 bg-mostaza-50 p-3" data-rapido="<?= e(\MediBook\Core\Env::get('DEMO_CLAVE')) ?>">
    <p class="mb-2 flex items-center justify-center gap-1.5 text-center text-xs font-extrabold uppercase tracking-wide text-mostaza-700"><?= icono('zap', 'h-4 w-4') ?>Acceso rápido · solo desarrollo</p>
    <div class="grid grid-cols-2 gap-2">
      <?php foreach ($rapidos as $rol => [$mail, $ic]): ?>
        <button type="button" data-correo="<?= e($mail) ?>" class="flex items-center justify-center gap-2 rounded-xl border border-mostaza-200 bg-white px-2 py-2.5 text-sm font-bold text-ciruela-900 transition hover:-translate-y-0.5 hover:border-ciruela-400 hover:shadow"><?= icono($ic, 'h-4 w-4 text-ciruela-600') ?><?= e(Presentar::roles()[$rol]) ?></button>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>
<?php if (!empty($error)): ?><p role="alert" class="mt-4 flex items-center justify-center gap-2 rounded-xl bg-red-50 px-3 py-2 text-center text-sm font-bold text-red-700"><?= icono('triangle-alert', 'h-4 w-4') ?><?= e($error) ?></p><?php endif; ?>
<form method="post" action="/ingresar" class="mt-5 space-y-4" data-form-ingreso>
  <?= csrf() ?>
  <label class="block text-center"><span class="etiqueta">Correo</span><span class="relative block"><span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ciruela-400"><?= icono('mail', 'h-4 w-4') ?></span><input class="campo !pl-9 text-center" type="email" name="email" value="<?= e($email ?? '') ?>" required autocomplete="username" placeholder="tu@correo.com"></span></label>
  <label class="block text-center"><span class="etiqueta">Contraseña</span><span class="relative block"><span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ciruela-400"><?= icono('lock', 'h-4 w-4') ?></span><input class="campo !pl-9 text-center" type="password" name="clave" required autocomplete="current-password" placeholder="••••••••••"></span></label>
  <button class="btn-primario w-full !py-3"><?= icono('log-in', 'h-4 w-4') ?>Ingresar</button>
</form>
<p class="mt-5 text-center text-sm text-slate-600">¿Primera vez? <a href="/registro" class="font-bold text-ciruela-700 underline">Crea tu cuenta de paciente</a></p>
