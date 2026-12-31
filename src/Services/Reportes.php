<?php
declare(strict_types=1);

namespace MediBook\Services;

use MediBook\Core\Db;

/** Reportes de administración sobre un periodo en días. Todo sale de la base, nada escrito a mano. */
final class Reportes
{
    /** @return array<string,mixed> */
    public static function periodo(int $dias): array
    {
        $dias = in_array($dias, [7, 30, 90], true) ? $dias : 30;
        $desde = date('Y-m-d', strtotime("-$dias days"));
        $w = 'c.inicio >= ? AND c.inicio < NOW()';
        $estados = Db::filas("SELECT c.estado, COUNT(*) n FROM citas c WHERE c.inicio >= ? AND c.inicio < NOW() GROUP BY c.estado ORDER BY n DESC", [$desde]);
        $esp = Db::filas("SELECT e.nombre, e.icono, COUNT(*) n, COALESCE(SUM(CASE WHEN co.estado = 'pagado' THEN co.monto END), 0) cobrado
            FROM citas c JOIN especialidades e ON e.id = c.especialidad_id LEFT JOIN cobros co ON co.cita_id = c.id WHERE $w AND c.estado = 'atendida' GROUP BY e.id ORDER BY n DESC", [$desde]);
        $docs = Db::filas("SELECT u.nombre, e.nombre especialidad, COUNT(*) n FROM citas c JOIN doctores d ON d.id = c.doctor_id JOIN usuarios u ON u.id = d.usuario_id JOIN especialidades e ON e.id = d.especialidad_id
            WHERE $w AND c.estado = 'atendida' GROUP BY d.id ORDER BY n DESC LIMIT 5", [$desde]);
        $meses = Db::filas("SELECT DATE_FORMAT(pagado_en, '%Y-%m') m, SUM(monto) total, COUNT(*) n FROM cobros WHERE estado = 'pagado' AND pagado_en >= DATE_SUB(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 5 MONTH) GROUP BY m ORDER BY m");
        $canales = Db::filas("SELECT c.canal, COUNT(*) n FROM citas c WHERE c.creada >= ? GROUP BY c.canal ORDER BY n DESC", [$desde]);
        $tot = array_sum(array_column($estados, 'n'));
        $porEstado = array_column($estados, 'n', 'estado');
        return [
            'dias' => $dias, 'desde' => $desde, 'estados' => $estados, 'esp' => $esp, 'docs' => $docs, 'meses' => $meses, 'canales' => $canales,
            'total' => (int) $tot, 'atendidas' => (int) ($porEstado['atendida'] ?? 0), 'canceladas' => (int) ($porEstado['cancelada'] ?? 0) + (int) ($porEstado['no_asistio'] ?? 0),
            'cobrado' => (float) array_sum(array_column($esp, 'cobrado')),
        ];
    }
}
