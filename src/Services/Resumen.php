<?php
declare(strict_types=1);

namespace MediBook\Services;

use MediBook\Core\Db;
use MediBook\Core\Dinero;
use MediBook\Core\Ui;
use MediBook\Panel\Registro;

/** Cifras del panel de inicio de cada rol, siempre calculadas con datos de la base. */
final class Resumen
{
    private static function n(string $sql, array $p = []): int
    {
        return (int) Db::valor($sql, $p);
    }

    /** @return list<array<string,mixed>> */
    public static function cifras(array $u): array
    {
        $pf = Registro::perfil($u);
        $mes = "DATE_FORMAT(CURDATE(), '%Y-%m-01')";
        switch ($u['rol']) {
            case 'doctor':
                $d = $pf['doctor_id'];
                $hoy = self::n('SELECT COUNT(*) FROM citas WHERE doctor_id = ? AND DATE(inicio) = CURDATE() AND estado <> \'cancelada\'', [$d]);
                $hecho = self::n('SELECT COUNT(*) FROM citas WHERE doctor_id = ? AND DATE(inicio) = CURDATE() AND estado = \'atendida\'', [$d]);
                $sala = self::n('SELECT COUNT(*) FROM citas WHERE doctor_id = ? AND DATE(inicio) = CURDATE() AND estado = \'en_sala\'', [$d]);
                $mesN = self::n("SELECT COUNT(*) FROM citas WHERE doctor_id = ? AND estado = 'atendida' AND inicio >= $mes", [$d]);
                $rec = self::n("SELECT COUNT(*) FROM recetas r JOIN consultas c ON c.id = r.consulta_id WHERE c.doctor_id = ? AND c.creada >= $mes", [$d]);
                return [
                    self::t('Citas de hoy', (string) $hoy, 'calendar-check', 'ciruela', "$hecho atendidas", 'en tu agenda del día', Ui::pct($hecho, $hoy)),
                    self::t('En sala', (string) $sala, 'armchair', 'mostaza', 'esperan turno', 'pacientes que ya llegaron'),
                    self::t('Atendidas del mes', (string) $mesN, 'circle-check', 'jade', 'este mes', 'consultas realizadas'),
                    self::t('Recetas del mes', (string) $rec, 'pill', 'rojo', 'este mes', 'medicamentos recetados'),
                ];
            case 'paciente':
                $p = $pf['paciente_id'];
                $prox = Db::fila("SELECT inicio FROM citas WHERE paciente_id = ? AND inicio >= NOW() AND estado IN ('pendiente','confirmada') ORDER BY inicio LIMIT 1", [$p]);
                $at = self::n("SELECT COUNT(*) FROM citas WHERE paciente_id = ? AND estado = 'atendida'", [$p]);
                $deuda = (float) Db::valor("SELECT COALESCE(SUM(co.monto),0) FROM cobros co JOIN citas c ON c.id = co.cita_id WHERE co.paciente_id = ? AND co.estado = 'pendiente' AND c.estado IN ('pendiente','confirmada','en_sala','atendida')", [$p]);
                $rec = self::n('SELECT COUNT(*) FROM recetas r JOIN consultas c ON c.id = r.consulta_id WHERE c.paciente_id = ?', [$p]);
                return [
                    self::t('Próxima cita', $prox ? date('d/m', strtotime($prox['inicio'])) : 'Sin cita', 'calendar-clock', 'ciruela', $prox ? date('H:i', strtotime($prox['inicio'])) : 'Reserva una', $prox ? 'te esperamos a esa hora' : 'aún no tienes una cita próxima'),
                    self::t('Citas atendidas', (string) $at, 'circle-check', 'jade', 'en tu historial', 'consultas realizadas'),
                    self::t('Por pagar', '<span class="monto">' . Dinero::fmt($deuda) . '</span>', 'wallet-cards', 'mostaza', 'pago simulado', 'cobros pendientes'),
                    self::t('Recetas', (string) $rec, 'pill', 'rojo', 'en tu historial', 'medicamentos recetados'),
                ];
            default:
                $hoy = self::n("SELECT COUNT(*) FROM citas WHERE DATE(inicio) = CURDATE() AND estado <> 'cancelada'");
                $hecho = self::n("SELECT COUNT(*) FROM citas WHERE DATE(inicio) = CURDATE() AND estado = 'atendida'");
                $sala = self::n("SELECT COUNT(*) FROM citas WHERE DATE(inicio) = CURDATE() AND estado = 'en_sala'");
                $conf = self::n("SELECT COUNT(*) FROM citas WHERE inicio >= NOW() AND estado = 'pendiente'");
                $conf2 = self::n("SELECT COUNT(*) FROM citas WHERE inicio >= NOW() AND estado IN ('pendiente','confirmada')");
                if ($u['rol'] === 'recepcion') {
                    $deuda = (float) Db::valor("SELECT COALESCE(SUM(co.monto),0) FROM cobros co JOIN citas c ON c.id = co.cita_id WHERE co.estado = 'pendiente' AND DATE(c.inicio) = CURDATE() AND c.estado IN ('en_sala','atendida')");
                    return [
                        self::t('Citas de hoy', (string) $hoy, 'calendar-check', 'ciruela', "$hecho atendidas", 'en toda la clínica', Ui::pct($hecho, $hoy)),
                        self::t('En sala', (string) $sala, 'armchair', 'mostaza', 'esperan turno', 'pacientes que ya llegaron'),
                        self::t('Por confirmar', (string) $conf, 'phone', 'rojo', "de $conf2 próximas", 'citas pendientes de confirmar', Ui::pct($conf, $conf2)),
                        self::t('Cobros de hoy', '<span class="monto">' . Dinero::fmt($deuda) . '</span>', 'wallet-cards', 'jade', 'pago simulado', 'pendientes de pacientes en sala'),
                    ];
                }
                $cobrado = (float) Db::valor("SELECT COALESCE(SUM(monto),0) FROM cobros WHERE estado = 'pagado' AND pagado_en >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)");
                $asis = self::n("SELECT COUNT(*) FROM citas WHERE estado = 'atendida' AND inicio >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) AND inicio < NOW()");
                $falt = self::n("SELECT COUNT(*) FROM citas WHERE estado = 'no_asistio' AND inicio >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)");
                $nuevos = self::n("SELECT COUNT(*) FROM pacientes WHERE creado >= $mes");
                $pac = self::n('SELECT COUNT(*) FROM pacientes');
                return [
                    self::t('Citas de hoy', (string) $hoy, 'calendar-check', 'ciruela', "$hecho atendidas", 'en toda la clínica', Ui::pct($hecho, $hoy)),
                    self::t('Cobrado en 30 días', '<span class="monto">' . Dinero::fmt($cobrado) . '</span>', 'wallet-cards', 'jade', 'pago simulado', 'consultas ya pagadas'),
                    self::t('Pacientes', (string) $pac, 'users-round', 'mostaza', "$nuevos nuevos", 'fichas registradas', Ui::pct($nuevos, $pac)),
                    self::t('Asistencia', Ui::pct($asis, $asis + $falt) . '%', 'badge-check', 'rojo', "$falt faltas", 'en los últimos 30 días', Ui::pct($asis, $asis + $falt)),
                ];
        }
    }

    private static function t(string $etq, string $valor, string $ic, string $tono, string $pill, string $txt, ?int $pct = null): array
    {
        $r = ['etq' => $etq, 'valor' => $valor, 'icono' => $ic, 'tono' => $tono, 'pill' => $pill, 'txt' => $txt];
        if ($pct !== null) {
            $r['pct'] = $pct;
        }
        return $r;
    }

    /** Citas por día de la próxima semana (para el gráfico de barras), dentro del alcance del usuario. @return list<array{dia:string,n:int}> */
    public static function semana(array $u): array
    {
        $pf = Registro::perfil($u);
        $w = match ($u['rol']) { 'doctor' => ' AND doctor_id = ' . (int) $pf['doctor_id'], 'paciente' => ' AND paciente_id = ' . (int) $pf['paciente_id'], default => '' };
        $cuenta = array_column(Db::filas("SELECT DATE(inicio) d, COUNT(*) n FROM citas WHERE inicio >= CURDATE() AND inicio < DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND estado NOT IN ('cancelada','no_asistio')$w GROUP BY DATE(inicio)"), 'n', 'd');
        $dias = ['dom', 'lun', 'mar', 'mié', 'jue', 'vie', 'sáb'];
        $r = [];
        for ($i = 0; $i < 7; $i++) {
            $t = strtotime("+$i days");
            $r[] = ['dia' => $dias[(int) date('w', $t)] . ' ' . date('j', $t), 'n' => (int) ($cuenta[date('Y-m-d', $t)] ?? 0)];
        }
        return $r;
    }
}
