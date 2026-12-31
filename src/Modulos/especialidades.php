<?php
declare(strict_types=1);

use MediBook\Core\Db;
use MediBook\Core\ReglaNegocio;
use MediBook\Panel\Crud;
use MediBook\Panel\Opciones;

return [
    'slug' => 'especialidades', 'titulo' => 'Especialidades', 'singular' => 'especialidad', 'icono' => 'layers', 'grupo' => 'Clínica',
    'desc' => 'Servicios médicos con su duración de consulta y su precio en bolivianos.',
    'permisos' => ['admin' => 'vceb', 'recepcion' => 'v'],
    'from' => 'especialidades e', 'id' => 'e.id',
    'select' => 'e.id, e.nombre, e.icono, e.descripcion, e.duracion_min, e.precio, e.activa, (SELECT COUNT(*) FROM doctores d WHERE d.especialidad_id = e.id AND d.activo = 1) doctores',
    'buscar' => ['e.nombre', 'e.descripcion'],
    'orden' => 'nombre',
    'columnas' => [
        ['k' => 'nombre', 'l' => 'Especialidad', 'i' => 'layers', 't' => 'texto', 'o' => 'e.nombre'],
        ['k' => 'descripcion', 'l' => 'Qué atiende', 'i' => 'notebook-pen', 't' => 'texto', 'o' => 'e.descripcion'],
        ['k' => 'duracion_min', 'l' => 'Duración', 'i' => 'timer', 't' => 'min', 'o' => 'e.duracion_min'],
        ['k' => 'precio', 'l' => 'Precio', 'i' => 'banknote', 't' => 'bs', 'o' => 'e.precio'],
        ['k' => 'doctores', 'l' => 'Doctores', 'i' => 'stethoscope', 't' => 'texto', 'o' => 'doctores'],
        ['k' => 'activa', 'l' => 'Visible', 'i' => 'eye', 't' => 'sino', 'o' => 'e.activa'],
    ],
    'tabs' => ['col' => 'e.activa', 'valores' => ['1' => ['Visibles', 'eye'], '0' => ['Ocultas', 'eye-off']]],
    'cifras' => [
        ['Especialidades', 'layers', 'ciruela', 'COUNT(*)', '1=1', 'servicios registrados', 'n', false],
        ['Visibles', 'eye', 'jade', 'COUNT(*)', 'e.activa = 1', 'se pueden reservar en la web', 'n', true],
        ['Precio medio', 'banknote', 'mostaza', 'COALESCE(ROUND(AVG(e.precio)), 0)', '1=1', 'bolivianos por consulta', 'bs', false],
        ['Duración media', 'timer', 'rojo', 'COALESCE(ROUND(AVG(e.duracion_min)), 0)', '1=1', 'minutos por consulta', 'n', false],
    ],
    'campos' => [
        ['n' => 'nombre', 'l' => 'Nombre', 't' => 'text', 'i' => 'layers', 'req' => true, 'max' => 80],
        ['n' => 'icono', 'l' => 'Icono', 't' => 'select', 'i' => 'sparkles', 'req' => true, 'opciones' => fn () => Opciones::iconosEspecialidad()],
        ['n' => 'duracion_min', 'l' => 'Duración (minutos)', 't' => 'number', 'i' => 'timer', 'req' => true],
        ['n' => 'precio', 'l' => 'Precio (Bs)', 't' => 'number', 'i' => 'banknote', 'req' => true],
        ['n' => 'activa', 'l' => '¿Visible en la web?', 't' => 'select', 'i' => 'eye', 'opciones' => fn () => Opciones::sino()],
        ['n' => 'descripcion', 'l' => 'Qué atiende', 't' => 'text', 'i' => 'notebook-pen', 'max' => 255, 'col' => 2],
    ],
    'ver' => [
        'titulo' => 'nombre', 'sub' => 'descripcion', 'tono' => 'mostaza', 'icono' => 'layers',
        'panel' => [['precio', 'Precio', 'banknote', 'bs'], ['duracion_min', 'Duración', 'timer', 'min'], ['doctores', 'Doctores activos', 'stethoscope', 'texto']],
        'detalle' => [['activa', 'Visible en la web', 'eye', 'sino']],
    ],
    'guardar' => function (array $d, ?array $actual, array $u, array $post): int {
        $d = array_filter($d, fn ($v) => $v !== null);
        if ((int) ($d['duracion_min'] ?? 30) < 10 || (int) ($d['duracion_min'] ?? 30) > 180) {
            throw new ReglaNegocio('La duración debe estar entre 10 y 180 minutos.');
        }
        if (Db::valor('SELECT COUNT(*) FROM especialidades WHERE nombre = ? AND id <> ?', [$d['nombre'], $actual['id'] ?? 0])) {
            throw new ReglaNegocio('Ya existe una especialidad con ese nombre.');
        }
        if ($actual === null) {
            return Crud::insertar('especialidades', $d);
        }
        Crud::actualizar('especialidades', (int) $actual['id'], $d);
        return (int) $actual['id'];
    },
    'borrar' => function (array $fila, array $u): void {
        if (Db::valor('SELECT COUNT(*) FROM doctores WHERE especialidad_id = ?', [$fila['id']])) {
            throw new ReglaNegocio('Hay doctores en esta especialidad. Ocúltala desde Editar.');
        }
        Db::ejecutar('DELETE FROM especialidades WHERE id = ?', [$fila['id']]);
    },
];
