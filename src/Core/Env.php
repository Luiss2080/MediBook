<?php
declare(strict_types=1);

namespace MediBook\Core;

/** Lee variables de entorno desde el entorno real y, si existe, desde el archivo .env local. */
final class Env
{
    private static bool $cargado = false;
    /** @var array<string,string> */
    private static array $valores = [];

    public static function cargar(?string $ruta = null): void
    {
        if (self::$cargado) {
            return;
        }
        self::$cargado = true;
        $ruta ??= dirname(__DIR__, 2) . '/.env';
        if (!is_file($ruta)) {
            return;
        }
        foreach (file($ruta, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $linea) {
            $linea = trim($linea);
            if ($linea === '' || $linea[0] === '#' || !str_contains($linea, '=')) {
                continue;
            }
            [$k, $v] = explode('=', $linea, 2);
            self::$valores[trim($k)] = trim(trim($v), "\"'");
        }
    }

    public static function get(string $clave, string $porDefecto = ''): string
    {
        self::cargar();
        $real = getenv($clave);
        if ($real !== false && $real !== '') {
            return $real;
        }
        return self::$valores[$clave] ?? $porDefecto;
    }

    public static function esDesarrollo(): bool
    {
        return in_array(self::get('APP_ENV', 'production'), ['local', 'development', 'testing'], true);
    }
}
