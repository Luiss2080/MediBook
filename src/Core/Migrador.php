<?php
declare(strict_types=1);

namespace MediBook\Core;

/** Aplica en orden los archivos database/migrations/*.sql una sola vez (tabla `migraciones`). */
final class Migrador
{
    /** @return list<string> migraciones aplicadas en esta ejecución */
    public static function migrar(?string $carpeta = null): array
    {
        $carpeta ??= dirname(__DIR__, 2) . '/database/migrations';
        $pdo = Db::pdo();
        $pdo->exec('CREATE TABLE IF NOT EXISTS migraciones (nombre VARCHAR(120) PRIMARY KEY, aplicada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB');
        $hechas = array_column(Db::filas('SELECT nombre FROM migraciones'), 'nombre');
        $nuevas = [];
        $archivos = glob($carpeta . '/*.sql') ?: [];
        sort($archivos);
        foreach ($archivos as $archivo) {
            $nombre = basename($archivo);
            if (in_array($nombre, $hechas, true)) {
                continue;
            }
            foreach (preg_split('/^-- fin\s*$/m', (string) file_get_contents($archivo)) ?: [] as $sentencia) {
                if (trim($sentencia) !== '') {
                    $pdo->exec($sentencia);
                }
            }
            Db::ejecutar('INSERT INTO migraciones (nombre) VALUES (?)', [$nombre]);
            $nuevas[] = $nombre;
        }
        return $nuevas;
    }

    /** Elimina todas las tablas (solo para la base de pruebas). */
    public static function vaciarBase(): void
    {
        $pdo = Db::pdo();
        $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
        foreach (Db::filas('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"') as $f) {
            $pdo->exec('DROP TABLE IF EXISTS `' . array_values($f)[0] . '`');
        }
        $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
    }
}
