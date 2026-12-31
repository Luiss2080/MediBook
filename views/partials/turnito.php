<?php /** Mascota Turnito: un boleto con carita. @var string $clase */ ?>
<svg viewBox="0 0 64 64" class="<?= e($clase ?? 'h-10 w-10') ?>" aria-hidden="true" focusable="false">
  <path d="M10 14h44a4 4 0 0 1 4 4v8a6 6 0 0 0 0 12v8a4 4 0 0 1-4 4H10a4 4 0 0 1-4-4v-8a6 6 0 0 0 0-12v-8a4 4 0 0 1 4-4z" fill="#f7b928"/>
  <path d="M42 17v30" stroke="#3d2054" stroke-opacity=".25" stroke-width="2" stroke-dasharray="3 3"/>
  <circle cx="22" cy="30" r="3.2" fill="#3d2054"/><circle cx="34" cy="30" r="3.2" fill="#3d2054"/>
  <circle cx="23" cy="29" r="1" fill="#fff"/><circle cx="35" cy="29" r="1" fill="#fff"/>
  <path d="M21 38c3 4 11 4 14 0" stroke="#3d2054" stroke-width="2.6" fill="none" stroke-linecap="round"/>
  <path d="M28 14V8m0 0h-3m3 0h3" stroke="#3d2054" stroke-width="2.4" stroke-linecap="round"/><circle cx="28" cy="6.5" r="2.4" fill="#1f9d6b"/>
  <text x="48" y="36" font-size="9" font-weight="800" fill="#3d2054" text-anchor="middle" font-family="Fraunces,serif">№</text>
</svg>
