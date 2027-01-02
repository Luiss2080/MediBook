<?php
declare(strict_types=1);

namespace MediBook\Services;

use MediBook\Core\Db;
use MediBook\Panel\Registro;

/** Series y repartos del panel de inicio, siempre dentro del alcance de cada rol. */
final class Tendencias
{
    private static function alcance(array $u): string
    {
        $pf = Registro::perfil($u);
        return match ($u['rol']) {
            'doctor' => ' AND c.doctor_id = ' . (int) $pf['doctor_id'],
            'paciente' => ' AND c.paciente_id = ' . (int) $pf['paciente_id'],
            default => '',
        };
    }

    /** Citas vigentes de cada uno de los últimos $dias días (incluye hoy). @return list<int> */
    public static function ultimos(array $u, int $dias = 14): array
    {
        $w = self::alcance($u);
        $cuenta = array_column(Db::filas("SELECT DATE(c.inicio) d, COUNT(*) n FROM citas c WHERE c.inicio >= DATE_SUB(CURDATE(), INTERVAL ? DAY) AND c.inicio < DATE_ADD(CURDATE(), INTERVAL 1 DAY) AND c.estado NOT IN ('cancelada','no_asistio')$w GROUP BY DATE(c.inicio)", [$dias - 1]), 'n', 'd');
        $r = [];
        for ($i = $dias - 1; $i >= 0; $i--) {
            $r[] = (int) ($cuenta[date('Y-m-d', strtotime("-$i days"))] ?? 0);
        }
        return $r;
    }

    /** Citas por especialidad entre hace 30 días y dentro de 30 días. @return list<array{etq:string,n:int}> */
    public static function porEspecialidad(array $u): array
    {
        $w = self::alcance($u);
        $filas = Db::filas("SELECT e.nombre etq, COUNT(*) n FROM citas c JOIN especialidades e ON e.id = c.especialidad_id WHERE c.inicio >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) AND c.inicio < DATE_ADD(CURDATE(), INTERVAL 31 DAY) AND c.estado NOT IN ('cancelada','no_asistio')$w GROUP BY e.id, e.nombre ORDER BY n DESC, e.nombre");
        return array_map(fn ($f) => ['etq' => (string) $f['etq'], 'n' => (int) $f['n']], $filas);
    }

    /** Primer día posterior a hoy con citas vigentes, para no dejar la agenda vacía. */
    public static function proximoDia(array $u): ?string
    {
        $w = self::alcance($u);
        $d = Db::valor("SELECT MIN(DATE(c.inicio)) FROM citas c WHERE c.inicio >= DATE_ADD(CURDATE(), INTERVAL 1 DAY) AND c.estado IN ('pendiente','confirmada')$w");
        return $d ? (string) $d : null;
    }
}
