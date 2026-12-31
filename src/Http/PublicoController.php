<?php
declare(strict_types=1);

namespace MediBook\Http;

use MediBook\Core\Db;
use MediBook\Core\Peticion;
use MediBook\Core\Respuesta;
use MediBook\Core\Vista;
use MediBook\Services\Ajustes;

/** Web pública: inicio con buscador de citas y seguimiento de turno. */
final class PublicoController extends Base
{
    public static function inicio(Peticion $p): Respuesta
    {
        $esp = Db::filas('SELECT e.*, (SELECT COUNT(*) FROM doctores d WHERE d.especialidad_id = e.id AND d.activo = 1) doctores FROM especialidades e WHERE e.activa = 1 ORDER BY e.nombre');
        $docs = Db::filas('SELECT d.id, u.nombre, d.consultorio, d.sede, d.anios, e.nombre especialidad, e.icono FROM doctores d JOIN usuarios u ON u.id = d.usuario_id JOIN especialidades e ON e.id = d.especialidad_id WHERE d.activo = 1 AND e.activa = 1 ORDER BY e.nombre, u.nombre');
        $cifras = [
            'doctores' => count($docs), 'especialidades' => count($esp),
            'atendidas' => (int) Db::valor("SELECT COUNT(*) FROM citas WHERE estado = 'atendida'"),
            'pacientes' => (int) Db::valor('SELECT COUNT(*) FROM pacientes'),
        ];
        return Vista::render('publico/inicio', ['titulo' => 'Citas médicas en Santa Cruz', 'esp' => $esp, 'docs' => $docs, 'cifras' => $cifras, 'wa' => Ajustes::get('whatsapp'), 'clinica' => Ajustes::get('clinica'), 'tel' => Ajustes::get('telefono'), 'dir' => Ajustes::get('direccion')]);
    }

    /** Seguimiento de turno: exige el código de la cita y la cédula, y muestra solo lo mínimo. */
    public static function turno(Peticion $p): Respuesta
    {
        $cod = strtoupper($p->texto('codigo'));
        $ci = $p->texto('ci');
        $c = null;
        $error = null;
        if ($cod !== '' || $ci !== '') {
            $c = Db::fila("SELECT c.id, c.codigo, c.inicio, c.estado, c.turno, c.doctor_id, p.nombres, ud.nombre doctor, e.nombre especialidad, e.duracion_min, d.consultorio
                FROM citas c JOIN pacientes p ON p.id = c.paciente_id JOIN doctores d ON d.id = c.doctor_id JOIN usuarios ud ON ud.id = d.usuario_id JOIN especialidades e ON e.id = c.especialidad_id
                WHERE c.codigo = ? AND p.ci = ?", [$cod, $ci]);
            if (!$c) {
                $error = 'No encontramos una cita con ese código y esa cédula. Revísalos e inténtalo de nuevo.';
            } elseif ($c['estado'] === 'en_sala') {
                $c['delante'] = (int) Db::valor("SELECT COUNT(*) FROM citas WHERE doctor_id = ? AND DATE(inicio) = DATE(?) AND estado = 'en_sala' AND turno < ?", [$c['doctor_id'], $c['inicio'], $c['turno']]);
            }
        }
        return Vista::render('publico/turno', ['titulo' => 'Sigue tu turno', 'c' => $c, 'error' => $error, 'codigo' => $cod, 'ci' => $ci, 'wa' => Ajustes::get('whatsapp'), 'clinica' => Ajustes::get('clinica'), 'tel' => Ajustes::get('telefono'), 'dir' => Ajustes::get('direccion')]);
    }
}
