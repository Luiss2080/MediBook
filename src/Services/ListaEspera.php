<?php
declare(strict_types=1);

namespace MediBook\Services;

use MediBook\Core\Db;
use MediBook\Core\ReglaNegocio;
use MediBook\Core\Util;

/** «Avísame si se libera antes»: el paciente con cita se anota y recibe un aviso cuando su doctor libera un horario anterior. */
final class ListaEspera
{
    public static function anotado(int $citaId): bool
    {
        return (bool) Db::valor('SELECT COUNT(*) FROM lista_espera WHERE cita_id = ?', [$citaId]);
    }

    /** Anota o quita la cita de la lista. Solo la del propio paciente, futura y vigente. @return bool true si quedó anotada */
    public static function alternar(int $citaId, int $pacienteId): bool
    {
        $c = Db::fila("SELECT id FROM citas WHERE id = ? AND paciente_id = ? AND estado IN ('pendiente','confirmada') AND inicio > NOW()", [$citaId, $pacienteId]);
        if (!$c) {
            throw new ReglaNegocio('Solo puedes pedir aviso para una cita tuya que todavía no pasó.');
        }
        if (self::anotado($citaId)) {
            Db::ejecutar('DELETE FROM lista_espera WHERE cita_id = ?', [$citaId]);
            return false;
        }
        Db::ejecutar('INSERT INTO lista_espera (cita_id) VALUES (?)', [$citaId]);
        return true;
    }

    /** Avisa a quienes tienen una cita posterior con ese doctor. @return int avisos enviados */
    public static function huecoLibre(int $doctorId, string $inicio): int
    {
        if (strtotime($inicio) <= time()) {
            return 0;
        }
        $filas = Db::filas("SELECT c.id, p.usuario_id FROM lista_espera l JOIN citas c ON c.id = l.cita_id JOIN pacientes p ON p.id = c.paciente_id
            WHERE c.doctor_id = ? AND c.inicio > ? AND c.estado IN ('pendiente','confirmada') AND p.usuario_id IS NOT NULL ORDER BY l.creada", [$doctorId, $inicio]);
        foreach ($filas as $f) {
            Notificaciones::enviar((int) $f['usuario_id'], 'cita', 'Se liberó un horario antes de tu cita', 'Hay un hueco el ' . Util::fecha($inicio, true) . '. Entra a tus citas y reprograma si te conviene.', '/panel/citas');
            Db::ejecutar('UPDATE lista_espera SET avisada = NOW() WHERE cita_id = ?', [$f['id']]);
        }
        return count($filas);
    }

    public static function esperando(): int
    {
        return (int) Db::valor("SELECT COUNT(*) FROM lista_espera l JOIN citas c ON c.id = l.cita_id WHERE c.inicio > NOW() AND c.estado IN ('pendiente','confirmada')");
    }
}
