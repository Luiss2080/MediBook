<?php
// Enrutador para `php -S`: sirve archivos estáticos tal cual y el resto pasa por index.php.
$ruta = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($ruta !== '/' && is_file(__DIR__ . $ruta)) {
    return false;
}
require __DIR__ . '/index.php';
