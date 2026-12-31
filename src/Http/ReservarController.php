<?php
declare(strict_types=1);

namespace MediBook\Http;

use MediBook\Core\Db;
use MediBook\Core\Peticion;
use MediBook\Core\ReglaNegocio;
use MediBook\Core\Respuesta;
use MediBook\Core\Sesion;
use MediBook\Panel\Opciones;
use MediBook\Panel\Registro;
use MediBook\Services\Citas;

/** Reserva con buscador de doctores y horarios libres (paciente, recepción y administración). */
final class ReservarController extends Base
{
    public static function formulario(Peticion $p): Respuesta
    {
        $u = self::usuario();
        $esp = array_column(Db::filas('SELECT id, nombre, icono FROM especialidades WHERE activa = 1 ORDER BY nombre'), null, 'id');
        return self::panel('panel/reservar', 'Reservar cita', '/panel/reservar', [
            'especialidades' => $esp, 'esp' => $p->entero('esp'), 'pacientes' => $u['rol'] === 'paciente' ? [] : Opciones::pacientes(),
            'paciente' => $p->entero('paciente'), 'pre' => ['doctor' => $p->entero('doctor'), 'fecha' => $p->texto('fecha'), 'hora' => $p->texto('hora')],
        ], ['/assets/js/turnos.js', '/assets/js/reservar.js']);
    }

    public static function guardar(Peticion $p): Respuesta
    {
        $u = self::usuario();
        $pid = $u['rol'] === 'paciente' ? Registro::perfil($u)['paciente_id'] : $p->entero('paciente_id');
        try {
            if (!$pid) {
                throw new ReglaNegocio('Elige el paciente para la cita.');
            }
            if (mb_strlen($p->texto('motivo')) < 3) {
                throw new ReglaNegocio('Cuéntanos brevemente el motivo de la consulta.');
            }
            Citas::reservar($pid, $p->entero('doctor_id'), $p->texto('fecha') . ' ' . $p->texto('hora'), $p->texto('motivo'), $u['rol'] === 'paciente' ? 'web' : 'recepcion', (int) $u['id']);
        } catch (ReglaNegocio $e) {
            return self::volver('/panel/reservar', 'error', $e->getMessage());
        }
        Sesion::aviso('ok', 'Cita reservada. Te esperamos.');
        return Respuesta::redirigir('/panel/citas');
    }
}
