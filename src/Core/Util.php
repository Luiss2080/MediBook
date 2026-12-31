<?php
declare(strict_types=1);

namespace MediBook\Core;

/** Utilidades de plantilla: escape, URL, fechas legibles y etiquetas. */
final class Util
{
    public static function e(mixed $v): string
    {
        return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function fecha(?string $f, bool $hora = false): string
    {
        if (!$f) {
            return '—';
        }
        $meses = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
        $t = strtotime($f);
        $s = (int) date('j', $t) . ' ' . $meses[(int) date('n', $t) - 1] . ' ' . date('Y', $t);
        return $hora ? $s . ' · ' . date('H:i', $t) : $s;
    }

    public static function referencia(): string
    {
        return strtoupper(substr(bin2hex(random_bytes(6)), 0, 12));
    }

    /** @return list<string> */
    public static function apellidoNombre(array $c): array
    {
        return [$c['nombres'] ?? '', $c['apellidos'] ?? ''];
    }

    public static function iniciales(string $nombre): string
    {
        $p = preg_split('/\s+/', trim($nombre)) ?: [];
        return mb_strtoupper(mb_substr($p[0] ?? '', 0, 1) . mb_substr($p[1] ?? '', 0, 1));
    }
}
