<?php
use MediBook\Core\Ui;
use MediBook\Panel\Modales;
use MediBook\Panel\Registro;
use MediBook\Panel\Tabla;

/** @var array $mod @var array $res @var array $cifras @var array $usuario */
$rol = $usuario['rol'];
$base = '/panel/' . $mod['slug'];
$puedeC = Registro::puede($mod, $rol, 'c');
$q = $_GET;
$acciones = '<a href="' . e(Tabla::url($base, [])) . '" class="btn-borde !border-white/40 !bg-white/10 !text-white hover:!bg-white/20">' . icono('refresh-cw', 'h-4 w-4') . 'Actualizar</a>'
    . ($mod['slug'] === 'notificaciones' ? '<form method="post" action="/panel/notificaciones/leer">' . csrf() . '<button class="btn-mostaza">' . icono('check', 'h-4 w-4') . 'Marcar todo como leído</button></form>' : '')
    . ($puedeC ? '<button type="button" data-nuevo class="btn-mostaza">' . icono('plus', 'h-4 w-4') . (in_array($mod['singular'], ['cita', 'consulta', 'especialidad'], true) ? 'Nueva ' : 'Nuevo ') . e($mod['singular']) . '</button>' : '');
echo Ui::cabecera($mod['titulo'], $mod['icono'], [[ucfirst($mod['grupo']), '/panel']], $acciones, $mod['desc'], $mod['grupo'] . ' · ' . $mod['singular']);
echo Ui::cifras($cifras);

$filtros = '<form method="get" action="' . e($base) . '" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4 lg:items-end">';
if ($res['activa'] !== 'todas') {
    $filtros .= '<input type="hidden" name="tab" value="' . e($res['activa']) . '">';
}
$filtros .= '<label class="block lg:col-span-1"><span class="etiqueta">Buscar</span><span class="relative block"><span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ciruela-400">' . icono('search', 'h-4 w-4') . '</span><input class="campo !pl-9" name="q" value="' . e($q['q'] ?? '') . '" placeholder="Nombre, CI, motivo…"></span></label>';
foreach ($mod['filtros'] ?? [] as $f) {
    $o = '<option value="">Todos</option>';
    foreach ($f['opciones']() as $v => $t) {
        $o .= '<option value="' . e($v) . '"' . ((string) ($q['f_' . $f['n']] ?? '') === (string) $v ? ' selected' : '') . '>' . e($t) . '</option>';
    }
    $filtros .= '<label class="block"><span class="etiqueta">' . e($f['l']) . '</span><span class="relative block"><span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ciruela-400">' . icono($f['i'], 'h-4 w-4') . '</span><select class="campo !pl-9" name="f_' . e($f['n']) . '">' . $o . '</select></span></label>';
}
if (!empty($mod['fecha'])) {
    $filtros .= '<label class="block"><span class="etiqueta">Desde</span><input type="date" class="campo" name="desde" value="' . e($q['desde'] ?? '') . '"></label><label class="block"><span class="etiqueta">Hasta</span><input type="date" class="campo" name="hasta" value="' . e($q['hasta'] ?? '') . '"></label>';
}
$orden = '<option value="">Ordenar por…</option>';
foreach ($mod['columnas'] as $c) {
    if (!empty($c['o'])) {
        $orden .= '<option value="' . e($c['k']) . '"' . ($res['orden'] === $c['k'] ? ' selected' : '') . '>' . e($c['l']) . '</option>';
    }
}
$filtros .= '<label class="block"><span class="etiqueta">Ordenar por</span><select class="campo" name="orden">' . $orden . '</select></label>'
    . '<label class="block"><span class="etiqueta">Sentido</span><select class="campo" name="dir"><option value="asc"' . ($res['dir'] === 'asc' ? ' selected' : '') . '>De menor a mayor</option><option value="desc"' . ($res['dir'] === 'desc' ? ' selected' : '') . '>De mayor a menor</option></select></label>'
    . '<div class="flex gap-2 sm:col-span-2 lg:col-span-1"><button class="btn-primario flex-1">' . icono('search', 'h-4 w-4') . 'Buscar</button><a href="' . e($base) . '" class="btn-borde">Limpiar</a></div></form>';
echo Ui::control('Control de ' . mb_strtolower($mod['titulo']), 'Filtra, busca y ordena toda la lista, no solo la página que ves.', $filtros, 'sliders-horizontal', $base . '/exportar?' . http_build_query($q));
if ($res['tabs']) {
    $extra = '';
    foreach (array_diff_key($q, ['tab' => 1, 'pagina' => 1]) as $k => $v) {
        $extra .= '&' . urlencode((string) $k) . '=' . urlencode(is_array($v) ? '' : (string) $v);
    }
    echo Ui::tabs($res['tabs'], $res['activa'], $base, $extra, $base . '/exportar?' . http_build_query($q));
}
echo Tabla::render($mod, $res, $usuario, $base);
echo Tabla::paginacion($res, $base);
echo Modales::ver($mod);
if ($mod['campos']) {
    echo Modales::formulario($mod, $usuario);
}
?>
<script type="application/json" id="cfg-modulo"><?= json_encode(['slug' => $mod['slug'], 'singular' => $mod['singular'], 'rol' => $rol], JSON_UNESCAPED_UNICODE) ?></script>
