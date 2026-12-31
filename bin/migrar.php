<?php
declare(strict_types=1);
require dirname(__DIR__) . '/src/autoload.php';

use MediBook\Core\Migrador;

if (in_array('--fresco', $argv, true)) {
    Migrador::vaciarBase();
    echo "Base vaciada.\n";
}
$nuevas = Migrador::migrar();
echo $nuevas ? 'Migraciones aplicadas: ' . implode(', ', $nuevas) . "\n" : "Nada que migrar.\n";
