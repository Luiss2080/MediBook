<?php
declare(strict_types=1);

require dirname(__DIR__) . '/src/autoload.php';

use MediBook\Core\Env;
use MediBook\Core\Peticion;
use MediBook\Core\Router;
use MediBook\Core\Sesion;

// Cabeceras de seguridad: scripts solo propios; la sesión no se incrusta en otros sitios.
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}
ini_set('display_errors', Env::esDesarrollo() ? '1' : '0');

Sesion::iniciar();
$router = new Router();
require dirname(__DIR__) . '/src/Http/rutas.php';
try {
    $router->despachar(Peticion::actual())->enviar();
} catch (Throwable $e) {
    error_log($e::class . ': ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    echo Env::esDesarrollo() ? '<pre>' . htmlspecialchars((string) $e) . '</pre>' : 'Ocurrió un error inesperado. Inténtalo de nuevo en un momento.';
}
