<?php
declare(strict_types=1);

namespace MediBook\Panel;

use MediBook\Core\Db;
use MediBook\Core\ReglaNegocio;

/** Validación genérica de los campos de un módulo y escritura simple en su tabla. */
final class Crud
{
    /**
     * Filtra y valida los datos recibidos según los campos que el rol puede escribir.
     * @return array<string,mixed>
     */
    public static function validar(array $mod, array $post, string $rol, bool $nuevo): array
    {
        $datos = [];
        foreach ($mod['campos'] as $c) {
            $quien = $nuevo ? ($c['crean'] ?? null) : ($c['editan'] ?? null);
            if ($quien !== null && !in_array($rol, $quien, true)) {
                continue;
            }
            $v = $post[$c['n']] ?? '';
            $v = is_string($v) ? trim($v) : '';
            if ($v === '' && !empty($c['req']) && !($c['t'] === 'password' && !$nuevo)) {
                throw new ReglaNegocio('Completa el campo «' . $c['l'] . '».');
            }
            if ($v !== '') {
                self::tipo($c, $v);
            }
            $datos[$c['n']] = $v === '' ? null : $v;
        }
        return $datos;
    }

    private static function tipo(array $c, string $v): void
    {
        $bad = match ($c['t']) {
            'email' => !filter_var($v, FILTER_VALIDATE_EMAIL),
            'number' => !is_numeric($v) || (float) $v < 0,
            'date' => !preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) || !strtotime($v),
            'time' => !preg_match('/^\d{2}:\d{2}$/', $v),
            'select' => isset($c['opciones']) && !array_key_exists($v, (array) (is_callable($c['opciones']) ? $c['opciones']() : $c['opciones'])),
            default => mb_strlen($v) > ($c['max'] ?? 200),
        };
        if ($bad) {
            throw new ReglaNegocio('Revisa el campo «' . $c['l'] . '».');
        }
    }

    public static function insertar(string $tabla, array $datos): int
    {
        $cols = array_keys($datos);
        return Db::insertar("INSERT INTO $tabla (" . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')', array_values($datos));
    }

    public static function actualizar(string $tabla, int $id, array $datos): void
    {
        if ($datos) {
            Db::ejecutar("UPDATE $tabla SET " . implode(',', array_map(fn ($c) => "$c = ?", array_keys($datos))) . ' WHERE id = ?', array_merge(array_values($datos), [$id]));
        }
    }
}
