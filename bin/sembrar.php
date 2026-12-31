<?php
declare(strict_types=1);
require dirname(__DIR__) . '/src/autoload.php';

use MediBook\Core\Db;
use MediBook\Core\Env;
use MediBook\Seed\Demo;

if (!Env::esDesarrollo()) {
    fwrite(STDERR, "La siembra de datos de ejemplo solo corre con APP_ENV=local.\n");
    exit(1);
}
if ((int) Db::valor('SELECT COUNT(*) FROM usuarios') > 0 && !in_array('--fresco', $argv, true)) {
    fwrite(STDERR, "Ya hay datos. Usa --fresco para vaciar y volver a sembrar.\n");
    exit(1);
}
if (in_array('--fresco', $argv, true)) {
    \MediBook\Core\Migrador::vaciarBase();
    \MediBook\Core\Migrador::migrar();
}
Demo::sembrar();
echo 'Listo: ' . Db::valor('SELECT COUNT(*) FROM citas') . ' citas, ' . Db::valor('SELECT COUNT(*) FROM pacientes') . " pacientes de ejemplo.\n";
