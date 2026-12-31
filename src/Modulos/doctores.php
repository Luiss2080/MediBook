<?php
declare(strict_types=1);

use MediBook\Core\Auth;
use MediBook\Core\Db;
use MediBook\Core\ReglaNegocio;
use MediBook\Panel\Crud;
use MediBook\Panel\Opciones;

return [
    'slug' => 'doctores', 'titulo' => 'Doctores', 'singular' => 'doctor', 'icono' => 'stethoscope', 'grupo' => 'Personas',
    'desc' => 'Equipo médico con su especialidad, consultorio y sede de atención.',
    'permisos' => ['admin' => 'vceb', 'recepcion' => 'v'],
    'from' => 'doctores d JOIN usuarios u ON u.id = d.usuario_id JOIN especialidades e ON e.id = d.especialidad_id', 'id' => 'd.id',
    'select' => "d.id, u.nombre, u.email, u.telefono, d.matricula, d.consultorio, d.sede, d.anios, d.bio, d.activo, d.especialidad_id, e.nombre especialidad, d.usuario_id,
        (SELECT COUNT(*) FROM citas c WHERE c.doctor_id = d.id AND c.estado = 'atendida' AND c.inicio >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)) atendidas",
    'buscar' => ['u.nombre', 'e.nombre', 'd.matricula', 'd.consultorio'],
    'orden' => 'nombre',
    'columnas' => [
        ['k' => 'nombre', 'l' => 'Doctor', 'i' => 'stethoscope', 't' => 'avatar', 'sub' => 'matricula', 'o' => 'u.nombre'],
        ['k' => 'especialidad', 'l' => 'Especialidad', 'i' => 'layers', 't' => 'texto', 'o' => 'e.nombre'],
        ['k' => 'consultorio', 'l' => 'Consultorio', 'i' => 'door-open', 't' => 'texto', 'o' => 'd.consultorio'],
        ['k' => 'sede', 'l' => 'Sede', 'i' => 'map-pin', 't' => 'texto', 'o' => 'd.sede'],
        ['k' => 'atendidas', 'l' => 'Atendidas (30 d)', 'i' => 'circle-check', 't' => 'texto', 'o' => 'atendidas'],
        ['k' => 'activo', 'l' => 'Agenda', 'i' => 'badge-check', 't' => 'sino', 'o' => 'd.activo'],
    ],
    'tabs' => ['col' => 'd.activo', 'valores' => ['1' => ['Activos', 'circle-check'], '0' => ['Inactivos', 'ban']]],
    'filtros' => [['n' => 'esp', 'l' => 'Especialidad', 'i' => 'layers', 'sql' => 'd.especialidad_id = ?', 'opciones' => fn () => Opciones::especialidades()]],
    'cifras' => [
        ['Doctores', 'stethoscope', 'ciruela', 'COUNT(*)', '1=1', 'en el equipo médico', 'n', false],
        ['Activos', 'circle-check', 'jade', 'COUNT(*)', 'd.activo = 1', 'con agenda abierta', 'n', true],
        ['Experiencia', 'award', 'mostaza', 'COALESCE(ROUND(AVG(d.anios)), 0)', '1=1', 'años promedio de práctica', 'n', false],
        ['Atenciones', 'clipboard-check', 'rojo', "(SELECT COUNT(*) FROM citas c WHERE c.estado = 'atendida' AND c.inicio >= DATE_SUB(CURDATE(), INTERVAL 30 DAY))", '1=1', 'consultas atendidas en 30 días', 'n', false],
    ],
    'campos' => [
        ['n' => 'nombre', 'l' => 'Nombre completo', 't' => 'text', 'i' => 'user', 'req' => true, 'max' => 120, 'col' => 2],
        ['n' => 'email', 'l' => 'Correo de ingreso', 't' => 'email', 'i' => 'mail', 'req' => true, 'max' => 160],
        ['n' => 'telefono', 'l' => 'Teléfono', 't' => 'tel', 'i' => 'phone', 'max' => 30],
        ['n' => 'especialidad_id', 'l' => 'Especialidad', 't' => 'select', 'i' => 'layers', 'req' => true, 'opciones' => fn () => Opciones::especialidades()],
        ['n' => 'matricula', 'l' => 'Matrícula profesional', 't' => 'text', 'i' => 'badge-check', 'req' => true, 'max' => 30],
        ['n' => 'consultorio', 'l' => 'Consultorio', 't' => 'text', 'i' => 'door-open', 'req' => true, 'max' => 60],
        ['n' => 'sede', 'l' => 'Sede', 't' => 'text', 'i' => 'map-pin', 'req' => true, 'max' => 60],
        ['n' => 'anios', 'l' => 'Años de experiencia', 't' => 'number', 'i' => 'award', 'req' => true],
        ['n' => 'activo', 'l' => '¿Agenda abierta?', 't' => 'select', 'i' => 'circle-check', 'opciones' => fn () => Opciones::sino(), 'crean' => []],
        ['n' => 'clave', 'l' => 'Contraseña inicial', 't' => 'password', 'i' => 'key-round', 'req' => true, 'max' => 72, 'editan' => []],
        ['n' => 'bio', 'l' => 'Presentación', 't' => 'text', 'i' => 'notebook-pen', 'max' => 400, 'col' => 2],
    ],
    'ver' => [
        'titulo' => 'nombre', 'sub' => 'especialidad', 'tono' => 'ciruela', 'icono' => 'stethoscope',
        'panel' => [['consultorio', 'Consultorio', 'door-open', 'texto'], ['sede', 'Sede', 'map-pin', 'texto'], ['atendidas', 'Atendidas en 30 días', 'circle-check', 'texto']],
        'detalle' => [['matricula', 'Matrícula', 'badge-check', 'texto'], ['anios', 'Experiencia', 'award', 'texto'], ['email', 'Correo', 'mail', 'texto'], ['telefono', 'Teléfono', 'phone', 'texto'], ['activo', 'Agenda abierta', 'circle-check', 'sino'], ['bio', 'Presentación', 'notebook-pen', 'texto']],
    ],
    'guardar' => function (array $d, ?array $actual, array $u, array $post): int {
        $uid = $actual['usuario_id'] ?? 0;
        if (Db::valor('SELECT COUNT(*) FROM usuarios WHERE email = ? AND id <> ?', [mb_strtolower($d['email']), $uid])) {
            throw new ReglaNegocio('Ese correo ya está en uso.');
        }
        $perfil = array_intersect_key($d, array_flip(['especialidad_id', 'matricula', 'consultorio', 'sede', 'anios', 'bio', 'activo']));
        $perfil = array_filter($perfil, fn ($v) => $v !== null);
        if ($actual === null) {
            if ($e = Auth::claveSegura((string) ($d['clave'] ?? ''))) {
                throw new ReglaNegocio($e);
            }
            $uid = Db::insertar('INSERT INTO usuarios (nombre, email, password_hash, rol, telefono) VALUES (?,?,?,?,?)', [$d['nombre'], mb_strtolower($d['email']), password_hash($d['clave'], PASSWORD_BCRYPT), 'doctor', $d['telefono']]);
            return Crud::insertar('doctores', ['usuario_id' => $uid] + $perfil);
        }
        Db::ejecutar('UPDATE usuarios SET nombre = ?, email = ?, telefono = ? WHERE id = ?', [$d['nombre'], mb_strtolower($d['email']), $d['telefono'], $uid]);
        Crud::actualizar('doctores', (int) $actual['id'], $perfil);
        return (int) $actual['id'];
    },
    'borrar' => function (array $fila, array $u): void {
        if (Db::valor('SELECT COUNT(*) FROM citas WHERE doctor_id = ?', [$fila['id']])) {
            throw new ReglaNegocio('Este doctor tiene citas registradas. Desactiva su agenda desde Editar.');
        }
        Db::ejecutar('DELETE FROM doctores WHERE id = ?', [$fila['id']]);
        Db::ejecutar('DELETE FROM usuarios WHERE id = ?', [$fila['usuario_id']]);
    },
];
