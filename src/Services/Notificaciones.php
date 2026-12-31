<?php
declare(strict_types=1);

namespace MediBook\Services;

use MediBook\Core\Db;

/** Avisos dentro del sistema (campana del panel). No envía correos ni mensajes reales. */
final class Notificaciones
{
    public static function enviar(int $usuarioId, string $tipo, string $titulo, string $texto, ?string $enlace = null): void
    {
        Db::ejecutar('INSERT INTO notificaciones (usuario_id, tipo, titulo, texto, enlace) VALUES (?,?,?,?,?)', [$usuarioId, $tipo, $titulo, mb_substr($texto, 0, 250), $enlace]);
    }

    public static function sinLeer(int $usuarioId): int
    {
        return (int) Db::valor('SELECT COUNT(*) FROM notificaciones WHERE usuario_id = ? AND leida = 0', [$usuarioId]);
    }

    public static function aRol(string $rol, string $tipo, string $titulo, string $texto, ?string $enlace = null): void
    {
        foreach (Db::filas('SELECT id FROM usuarios WHERE rol = ? AND activo = 1', [$rol]) as $u) {
            self::enviar((int) $u['id'], $tipo, $titulo, $texto, $enlace);
        }
    }
}
