<?php
declare(strict_types=1);

namespace MediBook\Services;

use MediBook\Core\Db;
use MediBook\Core\ReglaNegocio;
use MediBook\Core\Util;

/** Reglas de las citas: reservar, reprogramar, cancelar y avanzar el estado. Todo dentro de transacción. */
final class Citas
{
    public const ESTADOS = [
        'pendiente' => ['Pendiente', 'clock', 'mostaza'], 'confirmada' => ['Confirmada', 'calendar-check', 'jade'],
        'en_sala' => ['En sala de espera', 'armchair', 'ciruela'], 'atendida' => ['Atendida', 'circle-check', 'jade'],
        'cancelada' => ['Cancelada', 'calendar-x', 'rojo'], 'no_asistio' => ['No asistió', 'clock-alert', 'gris'],
    ];
    private const SIGUE = [
        'pendiente' => ['confirmada', 'en_sala', 'cancelada', 'no_asistio'], 'confirmada' => ['en_sala', 'cancelada', 'no_asistio'],
        'en_sala' => ['atendida'], 'atendida' => [], 'cancelada' => [], 'no_asistio' => [],
    ];
    private const ALFABETO = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    public static function codigo(): string
    {
        $c = '';
        for ($i = 0; $i < 8; $i++) {
            $c .= self::ALFABETO[random_int(0, 31)];
        }
        return $c;
    }

    /** @return int id de la cita creada */
    public static function reservar(int $pacienteId, int $doctorId, string $inicio, string $motivo, string $canal, ?int $actorId = null): int
    {
        return Db::transaccion(function () use ($pacienteId, $doctorId, $inicio, $motivo, $canal, $actorId): int {
            $doc = Db::fila('SELECT d.id, d.usuario_id, d.especialidad_id, e.duracion_min, e.precio, e.nombre esp FROM doctores d JOIN especialidades e ON e.id = d.especialidad_id WHERE d.id = ? AND d.activo = 1 FOR UPDATE', [$doctorId]);
            $pac = Db::fila('SELECT id, nombres, apellidos, usuario_id FROM pacientes WHERE id = ?', [$pacienteId]);
            if (!$doc || !$pac) {
                throw new ReglaNegocio('No encontramos al doctor o al paciente.');
            }
            $inicio = date('Y-m-d H:i:s', strtotime($inicio));
            if (!Agenda::esLibre($doctorId, $inicio)) {
                throw new ReglaNegocio('Ese horario ya no está libre. Elige otro.');
            }
            $repetida = Db::valor("SELECT COUNT(*) FROM citas WHERE paciente_id = ? AND DATE(inicio) = ? AND especialidad_id = ? AND estado NOT IN ('cancelada','no_asistio')", [$pacienteId, substr($inicio, 0, 10), $doc['especialidad_id']]);
            if ($repetida) {
                throw new ReglaNegocio('Ya tienes una cita de esa especialidad ese día.');
            }
            $fin = date('Y-m-d H:i:s', strtotime($inicio) + (int) $doc['duracion_min'] * 60);
            try {
                $id = Db::insertar('INSERT INTO citas (codigo, paciente_id, doctor_id, especialidad_id, inicio, fin, motivo, canal) VALUES (?,?,?,?,?,?,?,?)',
                    [self::codigo(), $pacienteId, $doctorId, $doc['especialidad_id'], $inicio, $fin, mb_substr($motivo, 0, 200), $canal]);
            } catch (\PDOException $e) {
                throw new ReglaNegocio('Ese horario acaba de ser reservado por otra persona. Elige otro.');
            }
            Db::ejecutar('INSERT INTO cobros (cita_id, paciente_id, concepto, monto) VALUES (?,?,?,?)', [$id, $pacienteId, 'Consulta de ' . mb_strtolower($doc['esp']), $doc['precio']]);
            $quien = $pac['nombres'] . ' ' . $pac['apellidos'];
            Notificaciones::enviar((int) $doc['usuario_id'], 'cita', 'Nueva cita reservada', "$quien · " . Util::fecha($inicio, true), '/panel/citas');
            Notificaciones::aRol('recepcion', 'cita', 'Nueva cita reservada', "$quien · " . Util::fecha($inicio, true), '/panel/citas');
            if ($pac['usuario_id']) {
                Notificaciones::enviar((int) $pac['usuario_id'], 'cita', 'Tu cita quedó reservada', Util::fecha($inicio, true) . ' · ' . $doc['esp'], '/panel/citas');
            }
            Auditoria::registrar('reservar', 'cita', (string) $id, "Cita de $quien el " . Util::fecha($inicio, true), $actorId);
            return $id;
        });
    }

    public static function reprogramar(int $id, string $nuevoInicio, ?int $actorId = null, bool $esPaciente = false): void
    {
        Db::transaccion(function () use ($id, $nuevoInicio, $actorId, $esPaciente): void {
            $c = Db::fila('SELECT c.*, e.duracion_min FROM citas c JOIN especialidades e ON e.id = c.especialidad_id WHERE c.id = ? FOR UPDATE', [$id]);
            if (!$c || !in_array($c['estado'], ['pendiente', 'confirmada'], true)) {
                throw new ReglaNegocio('Solo se pueden reprogramar citas pendientes o confirmadas.');
            }
            self::exigirAnticipacion($c, $esPaciente, 'reprogramar');
            $nuevoInicio = date('Y-m-d H:i:s', strtotime($nuevoInicio));
            if ($nuevoInicio === $c['inicio']) {
                return;
            }
            if (!Agenda::esLibre((int) $c['doctor_id'], $nuevoInicio)) {
                throw new ReglaNegocio('Ese horario no está libre. Elige otro.');
            }
            $fin = date('Y-m-d H:i:s', strtotime($nuevoInicio) + (int) $c['duracion_min'] * 60);
            Db::ejecutar("UPDATE citas SET inicio = ?, fin = ?, estado = 'pendiente' WHERE id = ?", [$nuevoInicio, $fin, $id]);
            Auditoria::registrar('reprogramar', 'cita', (string) $id, 'De ' . Util::fecha($c['inicio'], true) . ' a ' . Util::fecha($nuevoInicio, true), $actorId);
            self::avisarCambio($c, 'Cita reprogramada', Util::fecha($nuevoInicio, true));
            ListaEspera::huecoLibre((int) $c['doctor_id'], $c['inicio']);
        });
    }

    public static function cancelar(int $id, ?int $actorId = null, bool $esPaciente = false): void
    {
        Db::transaccion(function () use ($id, $actorId, $esPaciente): void {
            $c = Db::fila('SELECT * FROM citas WHERE id = ? FOR UPDATE', [$id]);
            if (!$c || !in_array($c['estado'], ['pendiente', 'confirmada'], true)) {
                throw new ReglaNegocio('Esta cita ya no se puede cancelar.');
            }
            self::exigirAnticipacion($c, $esPaciente, 'cancelar');
            Db::ejecutar("UPDATE citas SET estado = 'cancelada' WHERE id = ?", [$id]);
            Db::ejecutar("UPDATE cobros SET estado = 'anulado' WHERE cita_id = ? AND estado = 'pendiente'", [$id]);
            Auditoria::registrar('cancelar', 'cita', (string) $id, 'Cita del ' . Util::fecha($c['inicio'], true), $actorId);
            self::avisarCambio($c, 'Cita cancelada', Util::fecha($c['inicio'], true));
            ListaEspera::huecoLibre((int) $c['doctor_id'], $c['inicio']);
        });
    }

    public static function cambiarEstado(int $id, string $estado, ?int $actorId = null): void
    {
        Db::transaccion(function () use ($id, $estado, $actorId): void {
            $c = Db::fila('SELECT * FROM citas WHERE id = ? FOR UPDATE', [$id]);
            if (!$c || !isset(self::ESTADOS[$estado]) || !in_array($estado, self::SIGUE[$c['estado']], true)) {
                throw new ReglaNegocio('Ese cambio de estado no es válido para esta cita.');
            }
            if ($estado === 'cancelada') {
                self::cancelar($id, $actorId);
                return;
            }
            if (in_array($estado, ['en_sala', 'atendida', 'no_asistio'], true) && substr($c['inicio'], 0, 10) > date('Y-m-d')) {
                throw new ReglaNegocio('Esa acción solo corresponde el día de la cita.');
            }
            $turno = $c['turno'];
            if ($estado === 'en_sala') {
                $turno = 1 + (int) Db::valor('SELECT COALESCE(MAX(turno),0) FROM citas WHERE DATE(inicio) = ?', [substr($c['inicio'], 0, 10)]);
            }
            Db::ejecutar('UPDATE citas SET estado = ?, turno = ? WHERE id = ?', [$estado, $turno, $id]);
            Auditoria::registrar('estado', 'cita', (string) $id, $c['estado'] . ' → ' . $estado, $actorId);
        });
    }

    private static function exigirAnticipacion(array $c, bool $esPaciente, string $verbo): void
    {
        $horas = (int) Ajustes::get('cancelacion_horas');
        if ($esPaciente && strtotime($c['inicio']) - time() < $horas * 3600) {
            throw new ReglaNegocio("Para $verbo la cita se necesitan al menos $horas horas de anticipación. Llama a recepción.");
        }
    }

    private static function avisarCambio(array $c, string $titulo, string $texto): void
    {
        $uids = Db::filas('SELECT (SELECT usuario_id FROM doctores WHERE id = ?) d, (SELECT usuario_id FROM pacientes WHERE id = ?) p', [$c['doctor_id'], $c['paciente_id']])[0];
        foreach ($uids as $uid) {
            if ($uid) {
                Notificaciones::enviar((int) $uid, 'cita', $titulo, $texto, '/panel/citas');
            }
        }
    }
}
