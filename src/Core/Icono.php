<?php
declare(strict_types=1);

namespace MediBook\Core;

/** Iconos vectoriales en línea (Lucide para la interfaz, Simple Icons para redes). Nunca emojis. */
final class Icono
{
    /** @var array<string,string> */
    private static array $cache = [];

    public static function svg(string $nombre, string $clases = 'h-5 w-5'): string
    {
        $archivo = dirname(__DIR__, 2) . '/public/assets/icons/' . preg_replace('/[^a-z0-9-]/', '', $nombre) . '.svg';
        $crudo = self::$cache[$nombre] ??= is_file($archivo) ? (string) file_get_contents($archivo) : '';
        if ($crudo === '') {
            return '';
        }
        $crudo = (string) preg_replace('/<!--.*?-->/s', '', $crudo);
        $crudo = (string) preg_replace_callback('/<svg[^>]*>/', static fn (array $m) => (string) preg_replace('/\s(width|height|class)="[^"]*"/', '', $m[0]), $crudo, 1);
        $relleno = str_starts_with($nombre, 'red-') ? ' fill="currentColor"' : '';
        return (string) preg_replace('/<svg/', '<svg class="' . Util::e($clases) . ' shrink-0" aria-hidden="true" focusable="false"' . $relleno, trim($crudo), 1);
    }
}
