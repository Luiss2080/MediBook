<?php
declare(strict_types=1);

use MediBook\Core\Db;
use MediBook\Core\ReglaNegocio;
use MediBook\Panel\Crud;
use MediBook\Panel\Opciones;
use MediBook\Panel\Registro;

return [
    'slug' => 'disponibilidad', 'titulo' => 'Disponibilidad', 'singular' => 'bloque de horario', 'icono' => 'clock', 'grupo' => 'Personas',
    'desc' => 'Días y horas en que cada doctor atiende. De aquí salen los horarios libres para reservar.',
    'permisos' => ['admin' => 'vceb', 'doctor' => 'vceb', 'recepcion' => 'v'],
    'from' => 'disponibilidad dp JOIN doctores d ON d.id = dp.doctor_id JOIN usuarios u ON u.id = d.usuario_id JOIN especialidades e ON e.id = d.especialidad_id', 'id' => 'dp.id',
    'select' => "dp.id, dp.doctor_id, dp.dia, TIME_FORMAT(dp.desde, '%H:%i') desde, TIME_FORMAT(dp.hasta, '%H:%i') hasta, u.nombre doctor, e.nombre especialidad, d.consultorio, CONCAT(TIME_FORMAT(dp.desde, '%H:%i'), ' a ', TIME_FORMAT(dp.hasta, '%H:%i')) franja",
    'alcance' => fn ($u, $pf) => $u['rol'] === 'doctor' ? ['dp.doctor_id = ?', [$pf['doctor_id']]] : ['1=1', []],
    'buscar' => ['u.nombre', 'e.nombre'],
    'orden' => 'doctor',
    'columnas' => [
        ['k' => 'doctor', 'l' => 'Doctor', 'i' => 'stethoscope', 't' => 'avatar', 'sub' => 'especialidad', 'o' => 'u.nombre'],
        ['k' => 'dia', 'l' => 'Día', 'i' => 'calendar-days', 't' => 'dia', 'o' => 'dp.dia'],
        ['k' => 'franja', 'l' => 'Horario', 'i' => 'clock', 't' => 'texto', 'o' => 'dp.desde'],
        ['k' => 'consultorio', 'l' => 'Consultorio', 'i' => 'door-open', 't' => 'texto', 'o' => 'd.consultorio'],
    ],
    'tabs' => ['col' => 'dp.dia', 'valores' => [1 => ['Lunes', 'calendar'], 2 => ['Martes', 'calendar'], 3 => ['Miércoles', 'calendar'], 4 => ['Jueves', 'calendar'], 5 => ['Viernes', 'calendar'], 6 => ['Sábado', 'calendar']]],
    'filtros' => [['n' => 'doctor', 'l' => 'Doctor', 'i' => 'stethoscope', 'sql' => 'dp.doctor_id = ?', 'opciones' => fn () => Opciones::doctores()]],
    'cifras' => [
        ['Bloques', 'clock', 'ciruela', 'COUNT(*)', '1=1', 'franjas de atención', 'n', false],
        ['Doctores', 'stethoscope', 'jade', 'COUNT(DISTINCT dp.doctor_id)', '1=1', 'con horario abierto', 'n', false],
        ['Sábados', 'calendar-days', 'mostaza', 'COUNT(*)', 'dp.dia = 6', 'bloques en fin de semana', 'n', true],
        ['Tardes', 'sun', 'rojo', 'COUNT(*)', "dp.desde >= '14:00:00'", 'bloques de tarde', 'n', true],
    ],
    'campos' => [
        ['n' => 'doctor_id', 'l' => 'Doctor', 't' => 'select', 'i' => 'stethoscope', 'req' => true, 'opciones' => fn () => Opciones::doctores(), 'crean' => ['admin'], 'editan' => [], 'col' => 2],
        ['n' => 'dia', 'l' => 'Día de la semana', 't' => 'select', 'i' => 'calendar-days', 'req' => true, 'opciones' => fn () => Opciones::dias()],
        ['n' => 'desde', 'l' => 'Desde', 't' => 'time', 'i' => 'clock', 'req' => true],
        ['n' => 'hasta', 'l' => 'Hasta', 't' => 'time', 'i' => 'clock', 'req' => true],
    ],
    'ver' => [
        'titulo' => 'doctor', 'sub' => 'especialidad', 'tono' => 'mostaza', 'icono' => 'clock',
        'panel' => [['dia', 'Día', 'calendar-days', 'dia'], ['franja', 'Horario', 'clock', 'texto']],
        'detalle' => [['consultorio', 'Consultorio', 'door-open', 'texto']],
    ],
    'guardar' => function (array $d, ?array $actual, array $u, array $post): int {
        $doc = $u['rol'] === 'doctor' ? Registro::perfil($u)['doctor_id'] : (int) ($actual['doctor_id'] ?? $d['doctor_id'] ?? 0);
        if ($d['desde'] >= $d['hasta']) {
            throw new ReglaNegocio('La hora de inicio debe ser anterior a la de cierre.');
        }
        if (Db::valor('SELECT COUNT(*) FROM disponibilidad WHERE doctor_id = ? AND dia = ? AND id <> ? AND desde < ? AND hasta > ?', [$doc, $d['dia'], $actual['id'] ?? 0, $d['hasta'], $d['desde']])) {
            throw new ReglaNegocio('Ese horario se cruza con otro bloque del mismo día.');
        }
        $datos = ['dia' => (int) $d['dia'], 'desde' => $d['desde'], 'hasta' => $d['hasta']];
        if ($actual === null) {
            return Crud::insertar('disponibilidad', ['doctor_id' => $doc] + $datos);
        }
        Crud::actualizar('disponibilidad', (int) $actual['id'], $datos);
        return (int) $actual['id'];
    },
    'borrar' => function (array $fila, array $u): void {
        $futuras = Db::valor("SELECT COUNT(*) FROM citas WHERE doctor_id = ? AND inicio > NOW() AND DAYOFWEEK(inicio) = ? AND TIME(inicio) >= ? AND TIME(inicio) < ? AND estado IN ('pendiente','confirmada')",
            [$fila['doctor_id'], ((int) $fila['dia'] % 7) + 1, $fila['desde'], $fila['hasta']]);
        if ($futuras) {
            throw new ReglaNegocio("Hay $futuras citas futuras en ese bloque. Reprográmalas o cancélalas primero.");
        }
        Db::ejecutar('DELETE FROM disponibilidad WHERE id = ?', [$fila['id']]);
    },
];
