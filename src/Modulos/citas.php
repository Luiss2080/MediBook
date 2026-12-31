<?php
declare(strict_types=1);

use MediBook\Core\ReglaNegocio;
use MediBook\Core\Ui;
use MediBook\Panel\Opciones;
use MediBook\Panel\Registro;
use MediBook\Services\Citas;

$estados = [];
foreach (Citas::ESTADOS as $k => [$t, $i]) {
    $estados[$k] = [$t, $i];
}

return [
    'slug' => 'citas', 'titulo' => 'Citas', 'singular' => 'cita', 'icono' => 'calendar-days', 'grupo' => 'Atención',
    'desc' => 'Reserva, reprograma y sigue cada cita desde su turno hasta la atención.',
    'permisos' => ['admin' => 'vceb', 'recepcion' => 'vceb', 'doctor' => 've', 'paciente' => 'vceb'],
    'from' => 'citas c JOIN pacientes p ON p.id = c.paciente_id JOIN doctores d ON d.id = c.doctor_id JOIN usuarios ud ON ud.id = d.usuario_id JOIN especialidades e ON e.id = c.especialidad_id LEFT JOIN cobros co ON co.cita_id = c.id',
    'id' => 'c.id',
    'select' => "c.id, c.codigo, c.inicio, c.estado, c.turno, c.motivo, c.notas, c.canal, c.paciente_id, c.doctor_id, DATE(c.inicio) fecha, TIME_FORMAT(c.inicio, '%H:%i') hora,
        CONCAT(p.nombres, ' ', p.apellidos) paciente, p.ci, p.telefono, ud.nombre doctor, e.nombre especialidad, d.consultorio, d.sede, co.monto, co.estado cobro",
    'alcance' => fn ($u, $pf) => match ($u['rol']) { 'doctor' => ['c.doctor_id = ?', [$pf['doctor_id']]], 'paciente' => ['c.paciente_id = ?', [$pf['paciente_id']]], default => ['1=1', []] },
    'buscar' => ['p.nombres', 'p.apellidos', 'p.ci', 'ud.nombre', 'c.motivo', 'c.codigo'],
    'fecha' => 'c.inicio', 'orden' => 'inicio', 'dir' => 'desc',
    'columnas' => [
        ['k' => 'inicio', 'l' => 'Fecha y hora', 'i' => 'calendar-clock', 't' => 'fechahora', 'o' => 'c.inicio'],
        ['k' => 'paciente', 'l' => 'Paciente', 'i' => 'user-round', 't' => 'avatar', 'sub' => 'ci', 'o' => 'p.apellidos'],
        ['k' => 'doctor', 'l' => 'Doctor', 'i' => 'stethoscope', 't' => 'avatar', 'sub' => 'especialidad', 'o' => 'ud.nombre'],
        ['k' => 'motivo', 'l' => 'Motivo', 'i' => 'clipboard-pen', 't' => 'texto', 'o' => 'c.motivo'],
        ['k' => 'monto', 'l' => 'Consulta', 'i' => 'banknote', 't' => 'bs', 'o' => 'co.monto'],
        ['k' => 'estado', 'l' => 'Estado', 'i' => 'badge-check', 't' => 'estado', 'o' => 'c.estado'],
    ],
    'tabs' => ['col' => 'c.estado', 'valores' => $estados],
    'filtros' => [
        ['n' => 'doctor', 'l' => 'Doctor', 'i' => 'stethoscope', 'sql' => 'c.doctor_id = ?', 'opciones' => fn () => Opciones::doctores()],
        ['n' => 'esp', 'l' => 'Especialidad', 'i' => 'layers', 'sql' => 'c.especialidad_id = ?', 'opciones' => fn () => Opciones::especialidades()],
    ],
    'cifras' => [
        ['Hoy', 'calendar-check', 'ciruela', 'COUNT(*)', 'DATE(c.inicio) = CURDATE()', 'citas en la agenda de hoy', 'n', true],
        ['Por atender', 'clock', 'mostaza', 'COUNT(*)', "c.inicio >= NOW() AND c.estado IN ('pendiente','confirmada')", 'próximas pendientes o confirmadas', 'n', true],
        ['Atendidas', 'circle-check', 'jade', 'COUNT(*)', "c.estado = 'atendida'", 'consultas ya realizadas', 'n', true],
        ['Canceladas', 'calendar-x', 'rojo', 'COUNT(*)', "c.estado IN ('cancelada','no_asistio')", 'canceladas o sin asistencia', 'n', true],
    ],
    'campos' => [
        ['n' => 'paciente_id', 'l' => 'Paciente', 't' => 'select', 'i' => 'user-round', 'req' => true, 'opciones' => fn () => Opciones::pacientes(), 'crean' => ['admin', 'recepcion'], 'editan' => [], 'col' => 2],
        ['n' => 'doctor_id', 'l' => 'Doctor', 't' => 'select', 'i' => 'stethoscope', 'req' => true, 'opciones' => fn () => Opciones::doctores(true), 'editan' => [], 'col' => 2],
        ['n' => 'horario', 'l' => 'Fecha y horario libre', 't' => 'horario', 'i' => 'calendar-clock', 'col' => 2, 'editan' => ['admin', 'recepcion', 'paciente']],
        ['n' => 'motivo', 'l' => 'Motivo de la consulta', 't' => 'text', 'i' => 'clipboard-pen', 'req' => true, 'max' => 200, 'col' => 2, 'editan' => ['admin', 'recepcion', 'paciente']],
        ['n' => 'estado', 'l' => 'Estado', 't' => 'select', 'i' => 'badge-check', 'opciones' => fn () => array_map(fn ($e) => $e[0], Citas::ESTADOS), 'crean' => [], 'editan' => ['admin', 'recepcion', 'doctor']],
        ['n' => 'notas', 'l' => 'Notas internas', 't' => 'text', 'i' => 'notebook-pen', 'max' => 300, 'crean' => ['admin', 'recepcion'], 'editan' => ['admin', 'recepcion', 'doctor']],
    ],
    'ver' => [
        'titulo' => 'paciente', 'sub' => 'especialidad', 'tono' => 'ciruela', 'icono' => 'calendar-check',
        'panel' => [['inicio', 'Fecha y hora', 'calendar-clock', 'fechahora'], ['estado', 'Estado', 'badge-check', 'estado'], ['turno', 'Turno del día', 'ticket', 'texto', 'Aún sin turno'], ['monto', 'Consulta', 'banknote', 'bs']],
        'detalle' => [['doctor', 'Doctor', 'stethoscope', 'texto'], ['consultorio', 'Consultorio', 'door-open', 'texto'], ['sede', 'Sede', 'map-pin', 'texto'], ['ci', 'CI del paciente', 'id-card', 'texto'], ['telefono', 'Teléfono', 'phone', 'texto'], ['motivo', 'Motivo', 'clipboard-pen', 'texto'], ['notas', 'Notas internas', 'notebook-pen', 'texto', 'Sin notas'], ['canal', 'Se reservó por', 'smartphone', 'canal'], ['codigo', 'Código de seguimiento', 'qr-code', 'texto']],
    ],
    'siguiente' => [
        'roles' => ['admin', 'recepcion', 'doctor'],
        'pasos' => ['pendiente' => ['confirmada', 'Confirmar cita', 'calendar-check'], 'confirmada' => ['en_sala', 'Llegó a sala', 'armchair'], 'en_sala' => ['atendida', 'Marcar atendida', 'circle-check']],
    ],
    'guardar' => function (array $d, ?array $actual, array $u, array $post): int {
        $esPac = $u['rol'] === 'paciente';
        $inicio = trim((string) ($post['fecha'] ?? '')) . ' ' . trim((string) ($post['hora'] ?? ''));
        if ($actual === null) {
            $pid = $esPac ? Registro::perfil($u)['paciente_id'] : (int) ($d['paciente_id'] ?? 0);
            $canal = $esPac ? 'web' : 'recepcion';
            return Citas::reservar($pid, (int) $d['doctor_id'], $inicio, (string) $d['motivo'], $canal, (int) $u['id']);
        }
        $id = (int) $actual['id'];
        if (isset($post['fecha'], $post['hora']) && $post['fecha'] !== '' && $post['hora'] !== '' && $u['rol'] !== 'doctor') {
            Citas::reprogramar($id, $inicio, (int) $u['id'], $esPac);
        }
        $campos = array_intersect_key($d, array_flip(['motivo', 'notas']));
        if ($campos) {
            \MediBook\Panel\Crud::actualizar('citas', $id, $campos);
        }
        if (!empty($d['estado']) && $d['estado'] !== $actual['estado']) {
            Citas::cambiarEstado($id, (string) $d['estado'], (int) $u['id']);
        }
        return $id;
    },
    'borrar' => function (array $fila, array $u): void {
        Citas::cancelar((int) $fila['id'], (int) $u['id'], $u['rol'] === 'paciente');
    },
    'borrar_texto' => ['Cancelar cita', 'La cita quedará cancelada y el horario volverá a estar libre.', 'Sí, cancelar'],
];
