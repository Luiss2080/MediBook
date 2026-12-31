<?php
declare(strict_types=1);

namespace MediBook\Core;

/** Formato de bolivianos: «Bs 150,00» con espacio sin corte, para que nunca se parta en dos líneas. */
final class Dinero
{
    public static function fmt(float|string|int $monto): string
    {
        return 'Bs' . "\u{00A0}" . number_format((float) $monto, 2, ',', '.');
    }
}
