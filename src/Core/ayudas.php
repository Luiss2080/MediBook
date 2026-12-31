<?php
declare(strict_types=1);

use MediBook\Core\Dinero;
use MediBook\Core\Icono;
use MediBook\Core\Util;

/** Atajos usados desde las vistas. */
function e(mixed $v): string
{
    return Util::e($v);
}

function icono(string $nombre, string $clases = 'h-5 w-5'): string
{
    return Icono::svg($nombre, $clases);
}

function bs(float|string|int $monto, string $moneda = 'BOB'): string
{
    return '<span class="monto">' . Dinero::fmt($monto, $moneda) . '</span>';
}

function fecha(?string $f, bool $hora = false): string
{
    return Util::fecha($f, $hora);
}

function csrf(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(\MediBook\Core\Sesion::token()) . '">';
}
