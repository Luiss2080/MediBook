<?php
declare(strict_types=1);

namespace MediBook\Http;

use MediBook\Core\Peticion;
use MediBook\Core\Respuesta;
use MediBook\Services\Agenda;
use MediBook\Services\Chequeo;

/** Datos públicos de agenda: solo horarios y doctores visibles en la web. */
final class ApiController extends Base
{
    public static function horarios(Peticion $p): Respuesta
    {
        return Respuesta::json(['horarios' => Agenda::horarios($p->entero('doctor'), $p->texto('fecha'))]);
    }

    public static function chequeo(Peticion $p): Respuesta
    {
        return Respuesta::json(Chequeo::cotizar(array_slice(explode(',', $p->texto('ids')), 0, 20)));
    }

    public static function buscar(Peticion $p): Respuesta
    {
        $esp = $p->entero('esp') ?: null;
        $desde = $p->texto('fecha');
        $desde = preg_match('/^\d{4}-\d{2}-\d{2}$/', $desde) && $desde >= date('Y-m-d') ? $desde : null;
        $docs = array_map(fn ($d) => [
            'id' => (int) $d['id'], 'nombre' => $d['nombre'], 'especialidad' => $d['especialidad'], 'icono' => $d['icono'], 'consultorio' => $d['consultorio'], 'sede' => $d['sede'],
            'anios' => (int) $d['anios'], 'precio' => (float) $d['precio'], 'duracion' => (int) $d['duracion_min'], 'libres' => $d['libres'],
        ], Agenda::proximos($esp, $desde, 14));
        return Respuesta::json(['doctores' => $docs]);
    }
}
