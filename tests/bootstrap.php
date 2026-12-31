<?php
declare(strict_types=1);

// Las pruebas usan SIEMPRE una base `_test`: se vacía y se siembra al empezar.
putenv('APP_ENV=testing');
putenv('DB_NAME=' . (getenv('DB_NAME') ?: 'medibook_test'));
if (!str_ends_with((string) getenv('DB_NAME'), '_test')) {
    fwrite(STDERR, "Por seguridad, las pruebas solo corren sobre una base cuyo nombre termina en _test.\n");
    exit(1);
}
putenv('DEMO_CLAVE=Prueba-Clave-2027');
require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/src/autoload.php';

use MediBook\Core\Migrador;
use MediBook\Seed\Demo;

Migrador::vaciarBase();
Migrador::migrar();
Demo::sembrar(24, 30, 14, 99);
