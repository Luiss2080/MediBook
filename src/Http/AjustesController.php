<?php
declare(strict_types=1);

namespace MediBook\Http;

use MediBook\Core\Peticion;
use MediBook\Core\Respuesta;
use MediBook\Services\Ajustes;
use MediBook\Services\Auditoria;

/** Ajustes generales de la clínica (solo administración). */
final class AjustesController extends Base
{
    private const CAMPOS = ['clinica' => 120, 'telefono' => 30, 'whatsapp' => 15, 'direccion' => 160, 'cancelacion_horas' => 3, 'anticipacion_min' => 4, 'dias_reserva' => 3];

    public static function ver(Peticion $p): Respuesta
    {
        return self::panel('panel/ajustes', 'Ajustes', '/panel/ajustes', ['v' => array_combine(array_keys(self::CAMPOS), array_map([Ajustes::class, 'get'], array_keys(self::CAMPOS)))]);
    }

    public static function guardar(Peticion $p): Respuesta
    {
        foreach (self::CAMPOS as $k => $max) {
            $v = mb_substr($p->texto($k), 0, $max);
            if (in_array($k, ['cancelacion_horas', 'anticipacion_min', 'dias_reserva'], true)) {
                $v = (string) max(0, min(365, (int) $v));
            }
            if ($k === 'whatsapp') {
                $v = preg_replace('/\D/', '', $v) ?? '';
            }
            if ($v === '') {
                return self::volver('/panel/ajustes', 'error', 'Completa todos los ajustes.');
            }
            Ajustes::guardar($k, $v);
        }
        Auditoria::registrar('ajustes', 'ajuste', null, 'Ajustes de la clínica actualizados');
        return self::volver('/panel/ajustes', 'ok', 'Ajustes guardados.');
    }
}
