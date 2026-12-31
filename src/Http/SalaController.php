<?php
declare(strict_types=1);

namespace MediBook\Http;

use MediBook\Core\Db;
use MediBook\Core\Peticion;
use MediBook\Core\Respuesta;
use MediBook\Panel\Listado;
use MediBook\Panel\Registro;

/** Sala de turnos del día: quién llega, quién espera y cuánto falta (turno numerado con espera estimada). */
final class SalaController extends Base
{
    public static function tablero(Peticion $p): Respuesta
    {
        $u = self::usuario();
        $mod = Registro::obtener('citas');
        [$w, $params] = Listado::alcance($mod, $u);
        $filas = Db::filas("SELECT {$mod['select']}, e.duracion_min FROM {$mod['from']} WHERE $w AND DATE(c.inicio) = CURDATE() AND c.estado IN ('pendiente','confirmada','en_sala','atendida') ORDER BY c.inicio", $params);
        $col = ['llegar' => [], 'sala' => [], 'hecho' => []];
        $cola = [];
        usort($filas, fn ($a, $b) => [(int) ($a['turno'] ?? 0), $a['inicio']] <=> [(int) ($b['turno'] ?? 0), $b['inicio']]);
        foreach ($filas as $f) {
            if ($f['estado'] === 'en_sala') {
                $i = $cola[$f['doctor_id']] = ($cola[$f['doctor_id']] ?? -1) + 1;
                $f['espera'] = $i * (int) $f['duracion_min'];
                $col['sala'][] = $f;
            } elseif ($f['estado'] === 'atendida') {
                $col['hecho'][] = $f;
            } else {
                $col['llegar'][] = $f;
            }
        }
        usort($col['llegar'], fn ($a, $b) => $a['inicio'] <=> $b['inicio']);
        usort($col['hecho'], fn ($a, $b) => $b['inicio'] <=> $a['inicio']);
        return self::panel('panel/sala', 'Sala de turnos', '/panel/sala', ['col' => $col, 'puede' => in_array($u['rol'], $mod['siguiente']['roles'], true)], ['/assets/js/sala.js']);
    }
}
