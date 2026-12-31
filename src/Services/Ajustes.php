<?php
declare(strict_types=1);

namespace MediBook\Services;

use MediBook\Core\Db;

/** Ajustes de la clínica guardados en la tabla `ajustes` (con valores por defecto). */
final class Ajustes
{
    public const DEFECTO = [
        'clinica' => 'MediBook Consultorios',
        'telefono' => '+591 70000000',
        'whatsapp' => '59170000000',
        'direccion' => 'Av. Equipetrol Norte, Santa Cruz de la Sierra (dirección de ejemplo)',
        'cancelacion_horas' => '4',
        'anticipacion_min' => '60',
        'dias_reserva' => '60',
    ];

    public static function get(string $clave): string
    {
        static $cache = null;
        $cache ??= array_column(Db::filas('SELECT clave, valor FROM ajustes'), 'valor', 'clave');
        return (string) ($cache[$clave] ?? self::DEFECTO[$clave] ?? '');
    }

    public static function guardar(string $clave, string $valor): void
    {
        Db::ejecutar('INSERT INTO ajustes (clave, valor) VALUES (?,?) ON DUPLICATE KEY UPDATE valor = VALUES(valor)', [$clave, $valor]);
    }
}
