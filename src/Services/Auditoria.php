<?php
declare(strict_types=1);

namespace MediBook\Services;

use MediBook\Core\Db;

/** Registro de quién hizo qué: ingresos, altas, cambios y bajas. */
final class Auditoria
{
    public static function registrar(string $accion, string $entidad, ?string $entidadId, string $detalle = '', ?int $usuarioId = null, ?string $ip = null): void
    {
        $usuarioId ??= (int) ($_SESSION['uid'] ?? 0) ?: null;
        $ip ??= $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        Db::ejecutar('INSERT INTO auditoria (usuario_id, accion, entidad, entidad_id, detalle, ip) VALUES (?,?,?,?,?,?)', [$usuarioId, $accion, $entidad, $entidadId, mb_substr($detalle, 0, 250), $ip]);
    }
}
