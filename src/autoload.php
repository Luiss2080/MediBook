<?php
declare(strict_types=1);

// Toda la aplicación (pantallas, auditoría, «hoy») usa la hora de Bolivia.
date_default_timezone_set('America/La_Paz');

// Autocarga PSR-4 mínima para el espacio de nombres MediBook\ (sin depender de Composer).
spl_autoload_register(static function (string $clase): void {
    $prefijo = 'MediBook\\';
    if (strncmp($clase, $prefijo, strlen($prefijo)) !== 0) {
        return;
    }
    $ruta = __DIR__ . '/' . str_replace('\\', '/', substr($clase, strlen($prefijo))) . '.php';
    if (is_file($ruta)) {
        require $ruta;
    }
});

// Funciones auxiliares de plantilla (e, icono, dinero, fecha...).
require_once __DIR__ . '/Core/ayudas.php';
