<?php /** @var ?string $error @var array $v */ $v = $v ?? []; ?>
<div class="text-center">
  <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-jade-600 text-white shadow-lg"><?= icono('user-round-plus', 'h-7 w-7') ?></span>
  <h1 class="mt-3 font-display text-3xl font-extrabold text-ciruela-900">Crea tu <span class="text-jade-600">ficha</span></h1>
  <p class="mt-1 text-sm text-slate-600">Con tu cuenta reservas, reprogramas y ves tus recetas.</p>
</div>
<?php if (!empty($error)): ?><p role="alert" class="mt-4 flex items-center justify-center gap-2 rounded-xl bg-red-50 px-3 py-2 text-center text-sm font-bold text-red-700"><?= icono('triangle-alert', 'h-4 w-4') ?><?= e($error) ?></p><?php endif; ?>
<form method="post" action="/registro" class="mt-5 grid gap-3 sm:grid-cols-2">
  <?= csrf() ?>
  <?= \MediBook\Core\Ui::campo('nombres', 'Nombres', 'text', $v['nombres'] ?? '', 'required maxlength="80" autocomplete="given-name"', 'user') ?>
  <?= \MediBook\Core\Ui::campo('apellidos', 'Apellidos', 'text', $v['apellidos'] ?? '', 'required maxlength="80" autocomplete="family-name"', 'user') ?>
  <?= \MediBook\Core\Ui::campo('ci', 'Cédula de identidad', 'text', $v['ci'] ?? '', 'required maxlength="20"', 'id-card') ?>
  <?= \MediBook\Core\Ui::campo('nacimiento', 'Nacimiento', 'date', $v['nacimiento'] ?? '', 'required max="' . date('Y-m-d') . '"', 'calendar') ?>
  <?= \MediBook\Core\Ui::seleccion('sexo', 'Sexo', ['f' => 'Femenino', 'm' => 'Masculino'], $v['sexo'] ?? 'f') ?>
  <?= \MediBook\Core\Ui::campo('telefono', 'Teléfono', 'tel', $v['telefono'] ?? '', 'required maxlength="30" placeholder="+591 70000000"', 'phone') ?>
  <div class="sm:col-span-2"><?= \MediBook\Core\Ui::campo('email', 'Correo', 'email', $v['email'] ?? '', 'required maxlength="160" autocomplete="email"', 'mail') ?></div>
  <div class="sm:col-span-2"><?= \MediBook\Core\Ui::campo('clave', 'Contraseña (10 o más, con letras y números)', 'password', '', 'required minlength="10" autocomplete="new-password"', 'lock') ?></div>
  <button class="btn-jade sm:col-span-2 !py-3"><?= icono('check', 'h-4 w-4') ?>Crear mi cuenta</button>
</form>
<p class="mt-5 text-center text-sm text-slate-600">¿Ya tienes cuenta? <a href="/ingresar" class="font-bold text-ciruela-700 underline">Ingresa aquí</a></p>
