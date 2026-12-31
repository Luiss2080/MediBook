<?php
declare(strict_types=1);

return [
    'slug' => 'auditoria', 'titulo' => 'Auditoría', 'singular' => 'registro', 'icono' => 'scroll-text', 'grupo' => 'Control',
    'desc' => 'Quién hizo qué y cuándo: ingresos, reservas, cambios de estado y cobros.',
    'permisos' => ['admin' => 'v'],
    'from' => 'auditoria a LEFT JOIN usuarios u ON u.id = a.usuario_id', 'id' => 'a.id',
    'select' => "a.id, a.accion, a.entidad, a.entidad_id, a.detalle, a.ip, a.creado, COALESCE(u.nombre, 'Sistema') usuario, COALESCE(u.email, 'Registro automático') correo",
    'buscar' => ['u.nombre', 'a.detalle', 'a.accion', 'a.ip'],
    'fecha' => 'a.creado', 'orden' => 'creado', 'dir' => 'desc',
    'columnas' => [
        ['k' => 'creado', 'l' => 'Cuándo', 'i' => 'calendar-clock', 't' => 'fechahora', 'o' => 'a.creado'],
        ['k' => 'usuario', 'l' => 'Quién', 'i' => 'user-round', 't' => 'avatar', 'sub' => 'correo', 'o' => 'u.nombre'],
        ['k' => 'accion', 'l' => 'Acción', 'i' => 'zap', 't' => 'accion', 'o' => 'a.accion'],
        ['k' => 'entidad', 'l' => 'Sobre', 'i' => 'layers', 't' => 'entidad', 'o' => 'a.entidad'],
        ['k' => 'detalle', 'l' => 'Detalle', 'i' => 'file-text', 't' => 'texto', 'o' => 'a.detalle'],
    ],
    'tabs' => ['col' => 'a.entidad', 'valores' => ['usuario' => ['Accesos', 'log-in'], 'cita' => ['Citas', 'calendar-days'], 'cobro' => ['Cobros', 'wallet-cards'], 'consulta' => ['Historial', 'clipboard-list'], 'ajuste' => ['Ajustes', 'settings-2']]],
    'cifras' => [
        ['Registros', 'scroll-text', 'ciruela', 'COUNT(*)', '1=1', 'acciones guardadas', 'n', false],
        ['Hoy', 'calendar-check', 'jade', 'COUNT(*)', 'DATE(a.creado) = CURDATE()', 'acciones de hoy', 'n', true],
        ['Ingresos fallidos', 'shield-alert', 'rojo', 'COUNT(*)', "a.accion = 'ingreso_fallido'", 'intentos con clave errónea', 'n', true],
        ['Cambios de cita', 'calendar-clock', 'mostaza', 'COUNT(*)', "a.entidad = 'cita'", 'reservas, estados y cancelaciones', 'n', true],
    ],
    'campos' => [],
    'ver' => [
        'titulo' => 'usuario', 'sub' => 'correo', 'tono' => 'gris', 'icono' => 'scroll-text',
        'panel' => [['creado', 'Cuándo', 'calendar-clock', 'fechahora'], ['accion', 'Acción', 'zap', 'accion']],
        'detalle' => [['entidad', 'Sobre', 'layers', 'entidad'], ['detalle', 'Detalle', 'file-text', 'texto', 'Sin detalle'], ['ip', 'Dirección de red', 'wifi', 'texto']],
    ],
];
