<?php
declare(strict_types=1);

namespace MediBook\Services;

use DateTimeImmutable;
use MediBook\Core\Db;

/** Horarios libres de cada doctor: su disponibilidad semanal menos lo ya reservado y lo ya pasado. */
final class Agenda
{
    /** Feriados nacionales de fecha fija (Año Nuevo, Estado Plurinacional, Trabajo, Independencia y Navidad). */
    public const FERIADOS = ['01-01', '01-22', '05-01', '08-06', '12-25'];

    /** @return list<array{hora:string,libre:bool}> */
    public static function horarios(int $doctorId, string $fecha): array
    {
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
        if (!$d || $d->format('Y-m-d') !== $fecha) {
            return [];
        }
        if (in_array($d->format('m-d'), self::FERIADOS, true)) {
            return [];
        }
        $hoy = new DateTimeImmutable('today');
        if ($d < $hoy || $d > $hoy->modify('+' . (int) Ajustes::get('dias_reserva') . ' days')) {
            return [];
        }
        $doc = Db::fila('SELECT d.id, e.duracion_min FROM doctores d JOIN especialidades e ON e.id = d.especialidad_id WHERE d.id = ? AND d.activo = 1 AND e.activa = 1', [$doctorId]);
        if (!$doc) {
            return [];
        }
        $dur = (int) $doc['duracion_min'] * 60;
        $ocupadas = array_column(Db::filas("SELECT TIME_FORMAT(inicio, '%H:%i') h FROM citas WHERE doctor_id = ? AND DATE(inicio) = ? AND estado NOT IN ('cancelada','no_asistio')", [$doctorId, $fecha]), 'h');
        $limite = time() + (int) Ajustes::get('anticipacion_min') * 60;
        $res = [];
        foreach (Db::filas('SELECT desde, hasta FROM disponibilidad WHERE doctor_id = ? AND dia = ? ORDER BY desde', [$doctorId, (int) $d->format('N')]) as $b) {
            $t = strtotime($fecha . ' ' . $b['desde']);
            $fin = strtotime($fecha . ' ' . $b['hasta']);
            for (; $t + $dur <= $fin; $t += $dur) {
                $h = date('H:i', $t);
                $res[] = ['hora' => $h, 'libre' => !in_array($h, $ocupadas, true) && $t >= $limite];
            }
        }
        return $res;
    }

    public static function esLibre(int $doctorId, string $inicio): bool
    {
        [$f, $h] = [substr($inicio, 0, 10), substr($inicio, 11, 5)];
        foreach (self::horarios($doctorId, $f) as $x) {
            if ($x['hora'] === $h) {
                return $x['libre'];
            }
        }
        return false;
    }

    /**
     * Doctores con su primer horario libre en los próximos días (buscador público y de reserva).
     * @return list<array<string,mixed>>
     */
    public static function proximos(?int $especialidadId = null, ?string $desde = null, int $dias = 14): array
    {
        $sql = 'SELECT d.id, u.nombre, d.consultorio, d.sede, d.anios, d.bio, e.id esp_id, e.nombre especialidad, e.icono, e.precio, e.duracion_min
                FROM doctores d JOIN usuarios u ON u.id = d.usuario_id JOIN especialidades e ON e.id = d.especialidad_id
                WHERE d.activo = 1 AND e.activa = 1' . ($especialidadId ? ' AND e.id = ?' : '') . ' ORDER BY u.nombre';
        $docs = Db::filas($sql, $especialidadId ? [$especialidadId] : []);
        $inicio = new DateTimeImmutable($desde ?: 'today');
        foreach ($docs as &$doc) {
            $doc['libres'] = [];
            for ($i = 0; $i < $dias && count($doc['libres']) < 4; $i++) {
                $f = $inicio->modify("+$i days")->format('Y-m-d');
                foreach (self::horarios((int) $doc['id'], $f) as $h) {
                    if ($h['libre'] && count($doc['libres']) < 4) {
                        $doc['libres'][] = ['fecha' => $f, 'hora' => $h['hora']];
                    }
                }
            }
        }
        return $docs;
    }
}
