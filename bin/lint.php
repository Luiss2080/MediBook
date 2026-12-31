<?php
declare(strict_types=1);
// Revisa la sintaxis de todos los .php del proyecto. Uso: php bin/lint.php
$raiz = dirname(__DIR__);
$fallos = 0;
$n = 0;
foreach (['src', 'views', 'public', 'bin', 'tests'] as $d) {
    if (!is_dir("$raiz/$d")) {
        continue;
    }
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$raiz/$d", FilesystemIterator::SKIP_DOTS)) as $f) {
        if ($f->getExtension() !== 'php') {
            continue;
        }
        $n++;
        exec(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($f->getPathname()) . ' 2>&1', $out, $c);
        if ($c !== 0) {
            $fallos++;
            echo implode("\n", $out) . "\n";
        }
        $out = [];
    }
}
echo "$n archivos revisados, $fallos con errores.\n";
exit($fallos ? 1 : 0);
