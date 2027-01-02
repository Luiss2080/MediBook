<?php
declare(strict_types=1);

namespace MediBook\Http;

use MediBook\Core\Peticion;
use MediBook\Core\ReglaNegocio;
use MediBook\Core\Respuesta;
use MediBook\Panel\Registro;
use MediBook\Services\ListaEspera;

/** El paciente pide (o quita) el aviso de horario liberado para una de sus citas. */
final class EsperaController extends Base
{
    public static function alternar(Peticion $p): Respuesta
    {
        $pid = (int) Registro::perfil(self::usuario())['paciente_id'];
        try {
            $si = ListaEspera::alternar((int) $p->param('id'), $pid);
        } catch (ReglaNegocio $e) {
            return self::volver('/panel', 'error', $e->getMessage());
        }
        return self::volver('/panel', 'ok', $si ? 'Listo: te avisaremos si se libera un horario antes.' : 'Quitamos el aviso de esa cita.');
    }
}
