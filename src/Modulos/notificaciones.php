<?php
declare(strict_types=1);

use MediBook\Core\Db;

return [
    'slug' => 'notificaciones', 'titulo' => 'Avisos', 'singular' => 'aviso', 'icono' => 'bell', 'grupo' => 'Control',
    'desc' => 'Avisos de tus citas y del sistema. Solo tú ves los tuyos.',
    'permisos' => ['admin' => 'vb', 'recepcion' => 'vb', 'doctor' => 'vb', 'paciente' => 'vb'],
    'from' => 'notificaciones n', 'id' => 'n.id',
    'select' => "n.id, n.tipo, n.titulo, n.texto, n.enlace, n.leida, n.creada, IF(n.leida = 1, 'leida', 'nueva') estado",
    'alcance' => fn ($u, $pf) => ['n.usuario_id = ?', [$u['id']]],
    'buscar' => ['n.titulo', 'n.texto'],
    'fecha' => 'n.creada', 'orden' => 'creada', 'dir' => 'desc',
    'columnas' => [
        ['k' => 'creada', 'l' => 'Cuándo', 'i' => 'calendar-clock', 't' => 'fechahora', 'o' => 'n.creada'],
        ['k' => 'titulo', 'l' => 'Aviso', 'i' => 'bell-ring', 't' => 'texto', 'o' => 'n.titulo'],
        ['k' => 'texto', 'l' => 'Detalle', 'i' => 'file-text', 't' => 'texto', 'o' => 'n.texto'],
        ['k' => 'estado', 'l' => 'Estado', 'i' => 'badge-check', 't' => 'estado', 'o' => 'n.leida'],
    ],
    'tabs' => ['col' => "IF(n.leida = 1, 'leida', 'nueva')", 'valores' => ['nueva' => ['Sin leer', 'bell-ring'], 'leida' => ['Leídas', 'check']]],
    'cifras' => [
        ['Avisos', 'bell', 'ciruela', 'COUNT(*)', '1=1', 'recibidos en total', 'n', false],
        ['Sin leer', 'bell-ring', 'mostaza', 'COUNT(*)', 'n.leida = 0', 'esperan tu lectura', 'n', true],
        ['Leídas', 'check', 'jade', 'COUNT(*)', 'n.leida = 1', 'ya revisadas', 'n', true],
        ['Hoy', 'calendar-check', 'rojo', 'COUNT(*)', 'DATE(n.creada) = CURDATE()', 'llegaron hoy', 'n', false],
    ],
    'campos' => [],
    'ver' => [
        'titulo' => 'titulo', 'sub' => 'texto', 'tono' => 'mostaza', 'icono' => 'bell-ring',
        'panel' => [['creada', 'Llegó', 'calendar-clock', 'fechahora'], ['estado', 'Estado', 'badge-check', 'estado']],
        'detalle' => [],
    ],
    'borrar' => function (array $fila, array $u): void {
        Db::ejecutar('DELETE FROM notificaciones WHERE id = ? AND usuario_id = ?', [$fila['id'], $u['id']]);
    },
    'borrar_texto' => ['Borrar aviso', 'El aviso desaparecerá de tu lista.', 'Sí, borrar'],
];
