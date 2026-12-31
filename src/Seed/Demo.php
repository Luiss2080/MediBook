<?php
declare(strict_types=1);

namespace MediBook\Seed;

use MediBook\Core\Db;
use MediBook\Core\Env;
use MediBook\Services\Ajustes;
use MediBook\Services\Citas;

/** Siembra datos de ejemplo coherentes con la fecha de hoy: nada ocurrido queda en el futuro. */
final class Demo
{
    /** @param int $diasAtras cuánto historial crear; $diasAdelante cuánta agenda futura */
    public static function sembrar(int $pacientes = 110, int $diasAtras = 75, int $diasAdelante = 21, int $semilla = 2027): void
    {
        mt_srand($semilla);
        $clave = Env::get('DEMO_CLAVE') ?: bin2hex(random_bytes(12));
        $hash = password_hash($clave, PASSWORD_BCRYPT, ['cost' => 10]);
        foreach (Ajustes::DEFECTO as $k => $v) {
            Ajustes::guardar($k, $v);
        }
        $esp = [];
        foreach (Datos::ESPECIALIDADES as $n => [$ic, $d, $min, $p]) {
            $esp[$n] = Db::insertar('INSERT INTO especialidades (nombre, icono, descripcion, duracion_min, precio) VALUES (?,?,?,?,?)', [$n, $ic, $d, $min, $p]);
        }
        $usr = fn (string $nom, string $email, string $rol, ?string $tel = null) => Db::insertar('INSERT INTO usuarios (nombre, email, password_hash, rol, telefono) VALUES (?,?,?,?,?)', [$nom, $email, $hash, $rol, $tel]);
        $usr('Gabriela Montaño Ribera', Env::get('DEMO_ADMIN', 'admin@medibook.example'), 'admin', '+591 70000001');
        $usr('Marcela Rojas Cuéllar', Env::get('DEMO_RECEPCION', 'recepcion@medibook.example'), 'recepcion', '+591 70000002');
        $usr('Iván Terceros Durán', 'recepcion2@medibook.example', 'recepcion', '+591 70000003');
        $docs = [];
        foreach (Datos::DOCTORES as $i => [$nom, $email, $en, $mat, $cons, $sede, $anios]) {
            $uid = $usr($nom, $i === 0 ? Env::get('DEMO_DOCTOR', $email) : $email, 'doctor', '+591 7000' . sprintf('%04d', 10 + $i));
            $bio = "$en con $anios años de experiencia en consulta. Atiende en la sede $sede.";
            $did = Db::insertar('INSERT INTO doctores (usuario_id, especialidad_id, matricula, consultorio, sede, anios, bio) VALUES (?,?,?,?,?,?,?)', [$uid, $esp[$en], $mat, $cons, "Sede $sede", $anios, $bio]);
            $docs[$did] = $en;
            foreach (range(1, 5) as $dia) {
                $manana = $i % 2 === 0;
                Db::ejecutar('INSERT INTO disponibilidad (doctor_id, dia, desde, hasta) VALUES (?,?,?,?)', [$did, $dia, $manana ? '08:00' : '09:30', $manana ? '12:30' : '13:30']);
                if ($dia !== 5 && $i % 3 !== 0) {
                    Db::ejecutar('INSERT INTO disponibilidad (doctor_id, dia, desde, hasta) VALUES (?,?,?,?)', [$did, $dia, '15:00', '18:00']);
                }
            }
            if ($i % 2 === 1) {
                Db::ejecutar('INSERT INTO disponibilidad (doctor_id, dia, desde, hasta) VALUES (?,?,?,?)', [$did, 6, '09:00', '12:00']);
            }
        }
        $pids = [];
        for ($i = 0; $i < $pacientes; $i++) {
            $f = $i % 2 === 0;
            $nom = ($f ? Datos::NOMBRES_F : Datos::NOMBRES_M)[$i % 16];
            $ap = Datos::APELLIDOS[($i * 5) % 28] . ' ' . Datos::APELLIDOS[($i * 3 + 7) % 28];
            $uid = null;
            if ($i < 6) {
                $uid = $usr("$nom $ap", $i === 0 ? Env::get('DEMO_PACIENTE', 'paciente@medibook.example') : 'paciente' . ($i + 1) . '@medibook.example', 'paciente', '+591 7000' . sprintf('%04d', 100 + $i));
            }
            $nac = date('Y-m-d', strtotime('-' . mt_rand(2, 80) . ' years -' . mt_rand(0, 300) . ' days'));
            $pids[] = Db::insertar('INSERT INTO pacientes (usuario_id, nombres, apellidos, ci, nacimiento, sexo, telefono, email, sangre, alergias, direccion) VALUES (?,?,?,?,?,?,?,?,?,?,?)',
                [$uid, $nom, $ap, (string) (6100000 + $i * 7919 % 900000), $nac, $f ? 'f' : 'm', '+591 7000' . sprintf('%04d', 100 + $i), $uid ? "paciente" . ($i + 1) . '@medibook.example' : null,
                    Datos::SANGRE[$i % 9], Datos::ALERGIAS[$i % 8], Datos::BARRIOS[$i % 10] . ', Santa Cruz de la Sierra']);
        }
        self::citas($docs, $pids, $diasAtras, $diasAdelante);
        self::avisos();
    }

    /** @param array<int,string> $docs doctor_id => especialidad */
    private static function citas(array $docs, array $pids, int $atras, int $adelante): void
    {
        $ahora = time();
        $turnos = [];
        for ($d = -$atras; $d <= $adelante; $d++) {
            $dia = strtotime(date('Y-m-d') . " $d days");
            if (date('Y-m-d', $dia) === date('Y') . '-01-01' || date('N', $dia) === '7') {
                continue;
            }
            foreach ($docs as $did => $en) {
                $ex = Datos::ESPECIALIDADES[$en];
                $dur = $ex[2] * 60;
                foreach (Db::filas('SELECT desde, hasta FROM disponibilidad WHERE doctor_id = ? AND dia = ?', [$did, (int) date('N', $dia)]) as $b) {
                    for ($t = strtotime(date('Y-m-d', $dia) . ' ' . $b['desde']); $t + $dur <= strtotime(date('Y-m-d', $dia) . ' ' . $b['hasta']); $t += $dur) {
                        if (mt_rand(1, 100) > ($d < 0 ? 24 : 20)) {
                            continue;
                        }
                        $pid = $pids[mt_rand(0, count($pids) - 1)];
                        $ya = Db::valor("SELECT COUNT(*) FROM citas WHERE paciente_id = ? AND DATE(inicio) = ? AND estado NOT IN ('cancelada','no_asistio')", [$pid, date('Y-m-d', $dia)]);
                        if ($ya) {
                            continue;
                        }
                        self::una($did, $en, $pid, $t, $t + $dur, $ahora, $turnos);
                    }
                }
            }
        }
    }

    private static function una(int $did, string $en, int $pid, int $t, int $fin, int $ahora, array &$turnos): void
    {
        $r = mt_rand(1, 100);
        if ($fin <= $ahora) {
            $estado = $r <= 80 ? 'atendida' : ($r <= 90 ? 'cancelada' : 'no_asistio');
        } elseif ($t <= $ahora) {
            $estado = 'en_sala';
        } else {
            $estado = $r <= 55 ? 'confirmada' : ($r <= 95 ? 'pendiente' : 'cancelada');
        }
        $casos = Datos::CLINICA[$en];
        $caso = $casos[mt_rand(0, count($casos) - 1)];
        $dia = date('Y-m-d', $t);
        $turno = null;
        if (in_array($estado, ['atendida', 'en_sala'], true) && $dia === date('Y-m-d')) {
            $turno = $turnos[$dia] = ($turnos[$dia] ?? 0) + 1;
        }
        $id = Db::insertar('INSERT INTO citas (codigo, paciente_id, doctor_id, especialidad_id, inicio, fin, estado, turno, motivo, canal, creada) VALUES (?,?,?,(SELECT especialidad_id FROM doctores WHERE id = ?),?,?,?,?,?,?,?)',
            [Citas::codigo(), $pid, $did, $did, date('Y-m-d H:i:s', $t), date('Y-m-d H:i:s', $fin), $estado, $turno, $caso[0], ['web', 'web', 'recepcion', 'telefono'][mt_rand(0, 3)], date('Y-m-d H:i:s', min($ahora, $t - mt_rand(1, 9) * 86400))]);
        $precio = Datos::ESPECIALIDADES[$en][3];
        $pagado = $estado === 'atendida';
        Db::ejecutar('INSERT INTO cobros (cita_id, paciente_id, concepto, monto, metodo, estado, referencia, pagado_en, creado) VALUES (?,?,?,?,?,?,?,?,?)',
            [$id, $pid, 'Consulta de ' . mb_strtolower($en), $precio, $pagado ? ['efectivo', 'qr', 'tarjeta'][mt_rand(0, 2)] : null,
                $pagado ? 'pagado' : (in_array($estado, ['cancelada', 'no_asistio'], true) ? 'anulado' : 'pendiente'),
                $pagado ? 'SIM-' . strtoupper(substr(md5((string) $id), 0, 8)) : null, $pagado ? date('Y-m-d H:i:s', $fin) : null, date('Y-m-d H:i:s', min($ahora, $t))]);
        if ($pagado) {
            $cid = Db::insertar('INSERT INTO consultas (cita_id, doctor_id, paciente_id, diagnostico, indicaciones, creada) VALUES (?,?,?,?,?,?)', [$id, $did, $pid, $caso[1], $caso[2], date('Y-m-d H:i:s', $fin)]);
            foreach ($caso[3] as [$m, $dosis, $frec, $dias]) {
                Db::ejecutar('INSERT INTO recetas (consulta_id, medicamento, dosis, frecuencia, dias) VALUES (?,?,?,?,?)', [$cid, $m, $dosis, $frec, $dias]);
            }
        }
    }

    private static function avisos(): void
    {
        foreach (Db::filas("SELECT u.id, u.rol FROM usuarios u WHERE u.rol IN ('doctor','paciente','recepcion') ORDER BY u.id LIMIT 14") as $u) {
            Db::ejecutar('INSERT INTO notificaciones (usuario_id, tipo, titulo, texto, enlace, leida, creada) VALUES (?,?,?,?,?,?,?)',
                [$u['id'], 'sistema', 'Bienvenida a MediBook', 'Este es tu cuaderno de turnos. Los datos del sistema son de ejemplo.', '/panel', 0, date('Y-m-d H:i:s', strtotime('-2 hours'))]);
        }
        Db::ejecutar("INSERT INTO auditoria (usuario_id, accion, entidad, entidad_id, detalle, ip, creado) VALUES (1,'ingreso','usuario','1','Ingreso correcto','127.0.0.1', ?)", [date('Y-m-d H:i:s', strtotime('-3 hours'))]);
    }
}
