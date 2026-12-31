<?php
declare(strict_types=1);

use MediBook\Core\Db;
use MediBook\Core\ReglaNegocio;
use MediBook\Services\Auditoria;
use MediBook\Services\Citas;

/** Convierte líneas «Medicamento | dosis | frecuencia | días» en recetas de la consulta. */
$guardarRecetas = function (int $consultaId, string $texto): void {
    Db::ejecutar('DELETE FROM recetas WHERE consulta_id = ?', [$consultaId]);
    foreach (preg_split('/\R/', $texto) ?: [] as $linea) {
        $p = array_map('trim', explode('|', $linea));
        if (($p[0] ?? '') === '') {
            continue;
        }
        if (count($p) < 3) {
            throw new ReglaNegocio('Escribe cada receta como: Medicamento | dosis | frecuencia | días.');
        }
        Db::ejecutar('INSERT INTO recetas (consulta_id, medicamento, dosis, frecuencia, dias) VALUES (?,?,?,?,?)', [$consultaId, mb_substr($p[0], 0, 100), mb_substr($p[1], 0, 60), mb_substr($p[2], 0, 60), max(1, (int) ($p[3] ?? 5))]);
    }
};

return [
    'slug' => 'consultas', 'titulo' => 'Historial y recetas', 'singular' => 'consulta', 'icono' => 'clipboard-list', 'grupo' => 'Clínica',
    'desc' => 'Diagnósticos, indicaciones y recetas simples de cada consulta atendida.',
    'permisos' => ['admin' => 'v', 'doctor' => 'vce', 'paciente' => 'v'],
    'from' => 'consultas cn JOIN citas c ON c.id = cn.cita_id JOIN pacientes p ON p.id = cn.paciente_id JOIN doctores d ON d.id = cn.doctor_id JOIN usuarios ud ON ud.id = d.usuario_id JOIN especialidades e ON e.id = c.especialidad_id', 'id' => 'cn.id',
    'select' => "cn.id, cn.cita_id, cn.diagnostico, cn.indicaciones, cn.creada, c.inicio, c.motivo, CONCAT(p.nombres, ' ', p.apellidos) paciente, p.ci, p.alergias, ud.nombre doctor, e.nombre especialidad,
        (SELECT COUNT(*) FROM recetas r WHERE r.consulta_id = cn.id) n_recetas,
        (SELECT GROUP_CONCAT(CONCAT(r.medicamento, ' · ', r.dosis, ' · ', r.frecuencia, ' · ', r.dias, ' días') SEPARATOR '\n') FROM recetas r WHERE r.consulta_id = cn.id) recetas,
        (SELECT GROUP_CONCAT(CONCAT(r.medicamento, ' | ', r.dosis, ' | ', r.frecuencia, ' | ', r.dias) SEPARATOR '\n') FROM recetas r WHERE r.consulta_id = cn.id) recetas_texto",
    'alcance' => fn ($u, $pf) => match ($u['rol']) { 'doctor' => ['cn.doctor_id = ?', [$pf['doctor_id']]], 'paciente' => ['cn.paciente_id = ?', [$pf['paciente_id']]], 'admin' => ['1=1', []], default => ['1=0', []] },
    'buscar' => ['p.nombres', 'p.apellidos', 'p.ci', 'cn.diagnostico', 'ud.nombre'],
    'fecha' => 'cn.creada', 'orden' => 'creada', 'dir' => 'desc',
    'columnas' => [
        ['k' => 'creada', 'l' => 'Consulta', 'i' => 'calendar-check', 't' => 'fechahora', 'o' => 'cn.creada'],
        ['k' => 'paciente', 'l' => 'Paciente', 'i' => 'user-round', 't' => 'avatar', 'sub' => 'ci', 'o' => 'p.apellidos'],
        ['k' => 'doctor', 'l' => 'Doctor', 'i' => 'stethoscope', 't' => 'avatar', 'sub' => 'especialidad', 'o' => 'ud.nombre'],
        ['k' => 'diagnostico', 'l' => 'Diagnóstico', 'i' => 'clipboard-pen', 't' => 'texto', 'o' => 'cn.diagnostico'],
        ['k' => 'n_recetas', 'l' => 'Recetas', 'i' => 'pill', 't' => 'texto', 'o' => 'n_recetas'],
    ],
    'tabs' => ['col' => "IF((SELECT COUNT(*) FROM recetas r WHERE r.consulta_id = cn.id) > 0, 'con', 'sin')", 'valores' => ['con' => ['Con receta', 'pill'], 'sin' => ['Sin receta', 'file-text']]],
    'cifras' => [
        ['Consultas', 'clipboard-list', 'ciruela', 'COUNT(*)', '1=1', 'registradas en el historial', 'n', false],
        ['Con receta', 'pill', 'jade', 'COUNT(*)', 'EXISTS (SELECT 1 FROM recetas r WHERE r.consulta_id = cn.id)', 'incluyen medicamentos', 'n', true],
        ['Este mes', 'calendar-days', 'mostaza', 'COUNT(*)', "cn.creada >= DATE_FORMAT(CURDATE(), '%Y-%m-01')", 'consultas del mes', 'n', true],
        ['Pacientes', 'users-round', 'rojo', 'COUNT(DISTINCT cn.paciente_id)', '1=1', 'personas atendidas', 'n', false],
    ],
    'campos' => [
        ['n' => 'cita_id', 'l' => 'Cita atendida', 't' => 'select', 'i' => 'calendar-check', 'req' => true, 'col' => 2, 'editan' => [], 'opciones' => function () {
            $u = \MediBook\Core\Auth::usuario();
            $pf = \MediBook\Panel\Registro::perfil($u);
            return array_column(Db::filas("SELECT c.id, CONCAT(DATE_FORMAT(c.inicio, '%d/%m %H:%i'), ' · ', p.nombres, ' ', p.apellidos) t FROM citas c JOIN pacientes p ON p.id = c.paciente_id
                WHERE c.doctor_id = ? AND c.estado IN ('en_sala','atendida') AND NOT EXISTS (SELECT 1 FROM consultas x WHERE x.cita_id = c.id) ORDER BY c.inicio DESC", [$pf['doctor_id']]), 't', 'id');
        }],
        ['n' => 'diagnostico', 'l' => 'Diagnóstico', 't' => 'text', 'i' => 'clipboard-pen', 'req' => true, 'max' => 200, 'col' => 2],
        ['n' => 'indicaciones', 'l' => 'Indicaciones', 't' => 'textarea', 'i' => 'notebook-pen', 'max' => 400, 'col' => 2],
        ['n' => 'recetas_texto', 'l' => 'Recetas (una por línea: medicamento | dosis | frecuencia | días)', 't' => 'textarea', 'i' => 'pill', 'max' => 800, 'col' => 2],
    ],
    'ver' => [
        'titulo' => 'paciente', 'sub' => 'diagnostico', 'tono' => 'jade', 'icono' => 'clipboard-list',
        'panel' => [['inicio', 'Fecha de la cita', 'calendar-clock', 'fechahora'], ['doctor', 'Atendió', 'stethoscope', 'texto'], ['n_recetas', 'Recetas', 'pill', 'texto']],
        'detalle' => [['motivo', 'Motivo de consulta', 'clipboard-pen', 'texto'], ['alergias', 'Alergias', 'shield-alert', 'texto'], ['indicaciones', 'Indicaciones', 'notebook-pen', 'texto', 'Sin indicaciones'], ['recetas', 'Recetas', 'pill', 'texto', 'Sin recetas']],
    ],
    'guardar' => function (array $d, ?array $actual, array $u, array $post) use ($guardarRecetas): int {
        return Db::transaccion(function () use ($d, $actual, $u, $guardarRecetas): int {
            if ($actual === null) {
                $c = Db::fila('SELECT id, paciente_id, doctor_id, estado FROM citas WHERE id = ? AND doctor_id = ? FOR UPDATE', [(int) $d['cita_id'], \MediBook\Panel\Registro::perfil($u)['doctor_id']]);
                if (!$c || !in_array($c['estado'], ['en_sala', 'atendida'], true)) {
                    throw new ReglaNegocio('Elige una cita tuya que ya esté en sala o atendida.');
                }
                if ($c['estado'] === 'en_sala') {
                    Citas::cambiarEstado((int) $c['id'], 'atendida', (int) $u['id']);
                }
                $id = Db::insertar('INSERT INTO consultas (cita_id, doctor_id, paciente_id, diagnostico, indicaciones) VALUES (?,?,?,?,?)', [$c['id'], $c['doctor_id'], $c['paciente_id'], $d['diagnostico'], (string) $d['indicaciones']]);
            } else {
                $id = (int) $actual['id'];
                Db::ejecutar('UPDATE consultas SET diagnostico = ?, indicaciones = ? WHERE id = ?', [$d['diagnostico'], (string) $d['indicaciones'], $id]);
            }
            $guardarRecetas($id, (string) ($d['recetas_texto'] ?? ''));
            Auditoria::registrar('consulta', 'consulta', (string) $id, 'Historial clínico actualizado', (int) $u['id']);
            return $id;
        });
    },
];
