<?php
declare(strict_types=1);

use MediBook\Core\Auth;
use MediBook\Core\Db;
use MediBook\Core\ReglaNegocio;
use MediBook\Panel\Presentar;

return [
    'slug' => 'usuarios', 'titulo' => 'Usuarios y roles', 'singular' => 'usuario', 'icono' => 'user-cog', 'grupo' => 'Personas',
    'desc' => 'Cuentas de acceso y su rol: administración, recepción, doctores y pacientes.',
    'permisos' => ['admin' => 'vceb'],
    'from' => 'usuarios u', 'id' => 'u.id',
    'select' => 'u.id, u.nombre, u.email, u.rol, u.telefono, u.activo, u.ultimo_acceso, u.creado',
    'buscar' => ['u.nombre', 'u.email', 'u.telefono'],
    'orden' => 'nombre',
    'columnas' => [
        ['k' => 'nombre', 'l' => 'Usuario', 'i' => 'user-round', 't' => 'avatar', 'sub' => 'email', 'o' => 'u.nombre'],
        ['k' => 'rol', 'l' => 'Rol', 'i' => 'shield-check', 't' => 'rol', 'o' => 'u.rol'],
        ['k' => 'telefono', 'l' => 'Teléfono', 'i' => 'phone', 't' => 'texto', 'o' => 'u.telefono'],
        ['k' => 'ultimo_acceso', 'l' => 'Último ingreso', 'i' => 'log-in', 't' => 'fechahora', 'o' => 'u.ultimo_acceso'],
        ['k' => 'activo', 'l' => 'Acceso', 'i' => 'lock-open', 't' => 'sino', 'o' => 'u.activo'],
    ],
    'tabs' => ['col' => 'u.rol', 'valores' => ['admin' => ['Administración', 'shield-check'], 'recepcion' => ['Recepción', 'armchair'], 'doctor' => ['Doctores', 'stethoscope'], 'paciente' => ['Pacientes', 'users-round']]],
    'cifras' => [
        ['Cuentas', 'users', 'ciruela', 'COUNT(*)', '1=1', 'usuarios del sistema', 'n', false],
        ['Con acceso', 'lock-open', 'jade', 'COUNT(*)', 'u.activo = 1', 'pueden ingresar', 'n', true],
        ['Personal', 'user-cog', 'mostaza', 'COUNT(*)', "u.rol IN ('admin','recepcion')", 'administración y recepción', 'n', true],
        ['Pacientes', 'users-round', 'rojo', 'COUNT(*)', "u.rol = 'paciente'", 'con cuenta web', 'n', true],
    ],
    'campos' => [
        ['n' => 'nombre', 'l' => 'Nombre completo', 't' => 'text', 'i' => 'user', 'req' => true, 'max' => 120, 'col' => 2],
        ['n' => 'email', 'l' => 'Correo de ingreso', 't' => 'email', 'i' => 'mail', 'req' => true, 'max' => 160],
        ['n' => 'telefono', 'l' => 'Teléfono', 't' => 'tel', 'i' => 'phone', 'max' => 30],
        ['n' => 'rol', 'l' => 'Rol', 't' => 'select', 'i' => 'shield-check', 'req' => true, 'opciones' => ['admin' => 'Administración', 'recepcion' => 'Recepción'], 'editan' => []],
        ['n' => 'activo', 'l' => '¿Puede ingresar?', 't' => 'select', 'i' => 'lock-open', 'opciones' => fn () => ['1' => 'Sí', '0' => 'No'], 'crean' => []],
        ['n' => 'clave', 'l' => 'Contraseña (mínimo 10, con letras y números)', 't' => 'password', 'i' => 'key-round', 'req' => true, 'max' => 72, 'col' => 2],
    ],
    'ver' => [
        'titulo' => 'nombre', 'sub' => 'email', 'tono' => 'ciruela', 'icono' => 'user-cog',
        'panel' => [['rol', 'Rol', 'shield-check', 'rol'], ['activo', 'Acceso', 'lock-open', 'sino']],
        'detalle' => [['telefono', 'Teléfono', 'phone', 'texto', 'Sin teléfono'], ['ultimo_acceso', 'Último ingreso', 'log-in', 'fechahora', 'Aún no ingresó'], ['creado', 'Cuenta creada', 'calendar-plus', 'fecha']],
    ],
    'guardar' => function (array $d, ?array $actual, array $u, array $post): int {
        $id = (int) ($actual['id'] ?? 0);
        $d['email'] = mb_strtolower((string) $d['email']);
        if (Db::valor('SELECT COUNT(*) FROM usuarios WHERE email = ? AND id <> ?', [$d['email'], $id])) {
            throw new ReglaNegocio('Ese correo ya está en uso.');
        }
        if (!empty($d['clave']) && ($e = Auth::claveSegura((string) $d['clave']))) {
            throw new ReglaNegocio($e);
        }
        if ($actual === null) {
            return Db::insertar('INSERT INTO usuarios (nombre, email, password_hash, rol, telefono) VALUES (?,?,?,?,?)', [$d['nombre'], $d['email'], password_hash($d['clave'], PASSWORD_BCRYPT), $d['rol'], $d['telefono']]);
        }
        if ((int) $u['id'] === $id && isset($d['activo']) && $d['activo'] === '0') {
            throw new ReglaNegocio('No puedes quitarte el acceso a ti mismo.');
        }
        Db::ejecutar('UPDATE usuarios SET nombre = ?, email = ?, telefono = ?, activo = ? WHERE id = ?', [$d['nombre'], $d['email'], $d['telefono'], (int) ($d['activo'] ?? $actual['activo']), $id]);
        if (!empty($d['clave'])) {
            Db::ejecutar('UPDATE usuarios SET password_hash = ? WHERE id = ?', [password_hash($d['clave'], PASSWORD_BCRYPT), $id]);
        }
        return $id;
    },
    'borrar' => function (array $fila, array $u): void {
        if ((int) $fila['id'] === (int) $u['id']) {
            throw new ReglaNegocio('No puedes borrar tu propia cuenta.');
        }
        if (in_array($fila['rol'], ['doctor', 'paciente'], true)) {
            throw new ReglaNegocio('Los doctores y pacientes se gestionan desde su propio módulo. Aquí puedes quitarles el acceso con Editar.');
        }
        try {
            Db::ejecutar('DELETE FROM usuarios WHERE id = ?', [$fila['id']]);
        } catch (\PDOException) {
            throw new ReglaNegocio('Esta cuenta tiene registros asociados. Quítale el acceso con Editar.');
        }
    },
];
