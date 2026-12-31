<?php
/** Redes de ejemplo: perfiles ficticios, rotulados como tales. @var string $clase @var string $tam */
$clase = $clase ?? 'flex gap-2';
$tam = $tam ?? 'h-9 w-9';
$fondo = $fondo ?? 'bg-white/10 text-white hover:bg-mostaza-400 hover:text-ciruela-950';
$redes = [['tiktok', 'TikTok', 'https://www.tiktok.com/@medibook.ejemplo'], ['whatsapp', 'WhatsApp', 'https://wa.me/' . \MediBook\Services\Ajustes::get('whatsapp')], ['instagram', 'Instagram', 'https://www.instagram.com/medibook.ejemplo'], ['facebook', 'Facebook', 'https://www.facebook.com/medibook.ejemplo'], ['x', 'X', 'https://x.com/medibook_ejemplo']];
?>
<ul class="<?= e($clase) ?>" aria-label="Redes sociales de ejemplo">
  <?php foreach ($redes as [$k, $n, $url]): ?>
    <li><a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer" title="<?= e($n) ?> (perfil de ejemplo)" aria-label="<?= e($n) ?> (perfil de ejemplo)" class="grid <?= e($tam) ?> place-items-center rounded-full transition hover:-translate-y-0.5 <?= e($fondo) ?>"><?= icono('red-' . $k, 'h-1/2 w-1/2') ?></a></li>
  <?php endforeach; ?>
</ul>
