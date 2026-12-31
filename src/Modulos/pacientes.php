<?php
declare(strict_types=1);

use MediBook\Core\Db;
use MediBook\Core\ReglaNegocio;
use MediBook\Panel\Crud;
use MediBook\Panel\Opciones;

return [
    'slug' => 'pacientes', 'titulo' => 'Pacientes', 'singular' => 'paciente', 'icono' => 'users-round', 'grupo' => 'Personas',
    'desc' => 'Fichas de pacientes con sus datos de contacto, grupo sanguíneo y alergias.',
    'permisos' => ['admin' => 'vceb', 'recepcion' => 'vceb', 'doctor' => 'v', 'paciente' => 've'],
    'from' => 'pacientes p', 'id' => 'p.id',
    'select' => "p.id, p.nombres, p.apellidos, CONCAT(p.nombres, ' ', p.apellidos) nombre, p.ci, p.nacimiento, p.sexo, p.telefono, p.email, p.sangre, p.alergias, p.direccion, p.creado, TIMESTAMPDIFF(YEAR, p.nacimiento, CURDATE()) edad",
    'alcance' => fn ($u, $pf) => match ($u['rol']) {
        'doctor' => ['EXISTS (SELECT 1 FROM citas x WHERE x.paciente_id = p.id AND x.doctor_id = ?)', [$pf['doctor_id']]],
        'paciente' => ['p.id = ?', [$pf['paciente_id']]],
        default => ['1=1', []],
    },
    'buscar' => ['p.nombres', 'p.apellidos', 'p.ci', 'p.telefono'],
    'orden' => 'nombre',
    'columnas' => [
        ['k' => 'nombre', 'l' => 'Paciente', 'i' => 'user-round', 't' => 'avatar', 'sub' => 'ci', 'o' => 'p.apellidos'],
        ['k' => 'edad', 'l' => 'Edad', 'i' => 'cake', 't' => 'edad', 'o' => 'p.nacimiento'],
        ['k' => 'telefono', 'l' => 'Teléfono', 'i' => 'phone', 't' => 'texto', 'o' => 'p.telefono'],
        ['k' => 'sangre', 'l' => 'Sangre', 'i' => 'droplets', 't' => 'texto', 'o' => 'p.sangre'],
        ['k' => 'alergias', 'l' => 'Alergias', 'i' => 'shield-alert', 't' => 'texto', 'o' => 'p.alergias'],
        ['k' => 'creado', 'l' => 'Registro', 'i' => 'calendar', 't' => 'fecha', 'o' => 'p.creado'],
    ],
    'tabs' => ['col' => 'p.sexo', 'valores' => ['f' => ['Mujeres', 'user-round'], 'm' => ['Hombres', 'user']]],
    'filtros' => [['n' => 'sangre', 'l' => 'Grupo sanguíneo', 'i' => 'droplets', 'sql' => 'p.sangre = ?', 'opciones' => fn () => ['O+' => 'O+', 'O-' => 'O-', 'A+' => 'A+', 'A-' => 'A-', 'B+' => 'B+', 'AB+' => 'AB+']]],
    'cifras' => [
        ['Pacientes', 'users-round', 'ciruela', 'COUNT(*)', '1=1', 'fichas dentro de tu alcance', 'n', false],
        ['Con cuenta', 'user-check', 'jade', 'COUNT(*)', 'p.usuario_id IS NOT NULL', 'pueden reservar desde la web', 'n', true],
        ['Con alergias', 'shield-alert', 'mostaza', 'COUNT(*)', "p.alergias NOT LIKE 'Ninguna%'", 'alergias registradas', 'n', true],
        ['Nuevos del mes', 'user-round-plus', 'rojo', 'COUNT(*)', 'p.creado >= DATE_FORMAT(CURDATE(), \'%Y-%m-01\')', 'fichas creadas este mes', 'n', true],
    ],
    'campos' => [
        ['n' => 'nombres', 'l' => 'Nombres', 't' => 'text', 'i' => 'user', 'req' => true, 'max' => 80, 'editan' => ['admin', 'recepcion']],
        ['n' => 'apellidos', 'l' => 'Apellidos', 't' => 'text', 'i' => 'user', 'req' => true, 'max' => 80, 'editan' => ['admin', 'recepcion']],
        ['n' => 'ci', 'l' => 'Cédula de identidad', 't' => 'text', 'i' => 'id-card', 'req' => true, 'max' => 20, 'editan' => ['admin', 'recepcion']],
        ['n' => 'nacimiento', 'l' => 'Fecha de nacimiento', 't' => 'date', 'i' => 'calendar', 'req' => true, 'editan' => ['admin', 'recepcion']],
        ['n' => 'sexo', 'l' => 'Sexo', 't' => 'select', 'i' => 'user-round', 'req' => true, 'opciones' => ['f' => 'Femenino', 'm' => 'Masculino'], 'editan' => ['admin', 'recepcion']],
        ['n' => 'telefono', 'l' => 'Teléfono', 't' => 'tel', 'i' => 'phone', 'req' => true, 'max' => 30],
        ['n' => 'email', 'l' => 'Correo', 't' => 'email', 'i' => 'mail', 'max' => 160],
        ['n' => 'sangre', 'l' => 'Grupo sanguíneo', 't' => 'select', 'i' => 'droplets', 'opciones' => ['O+' => 'O+', 'O-' => 'O-', 'A+' => 'A+', 'A-' => 'A-', 'B+' => 'B+', 'AB+' => 'AB+'], 'editan' => ['admin', 'recepcion']],
        ['n' => 'alergias', 'l' => 'Alergias', 't' => 'text', 'i' => 'shield-alert', 'max' => 200],
        ['n' => 'direccion', 'l' => 'Dirección', 't' => 'text', 'i' => 'map-pin', 'max' => 160, 'col' => 2],
    ],
    'ver' => [
        'titulo' => 'nombre', 'sub' => 'ci', 'tono' => 'jade', 'icono' => 'id-card',
        'panel' => [['edad', 'Edad', 'cake', 'edad'], ['sangre', 'Sangre', 'droplets', 'texto'], ['sexo', 'Sexo', 'user-round', 'sexo']],
        'detalle' => [['nacimiento', 'Nacimiento', 'calendar', 'fecha'], ['telefono', 'Teléfono', 'phone', 'texto'], ['email', 'Correo', 'mail', 'texto', 'Sin correo'], ['alergias', 'Alergias', 'shield-alert', 'texto'], ['direccion', 'Dirección', 'map-pin', 'texto'], ['creado', 'Ficha creada', 'calendar-plus', 'fecha']],
    ],
    'enlace' => ['Nueva cita', 'calendar-plus', fn ($f) => '/panel/reservar?paciente=' . $f['id'], ['admin', 'recepcion']],
    'guardar' => function (array $d, ?array $actual, array $u, array $post): int {
        if (isset($d['ci']) && Db::valor('SELECT COUNT(*) FROM pacientes WHERE ci = ? AND id <> ?', [$d['ci'], $actual['id'] ?? 0])) {
            throw new ReglaNegocio('Ya existe un paciente con esa cédula.');
        }
        if ($actual === null) {
            return Crud::insertar('pacientes', $d);
        }
        Crud::actualizar('pacientes', (int) $actual['id'], $d);
        return (int) $actual['id'];
    },
    'borrar' => function (array $fila, array $u): void {
        if (Db::valor('SELECT COUNT(*) FROM citas WHERE paciente_id = ?', [$fila['id']])) {
            throw new ReglaNegocio('Este paciente tiene citas registradas; no se puede borrar su ficha.');
        }
        Db::ejecutar('DELETE FROM pacientes WHERE id = ?', [$fila['id']]);
    },
];
