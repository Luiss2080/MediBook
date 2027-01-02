<?php
declare(strict_types=1);

namespace MediBook\Panel;

use MediBook\Core\Ui;

/** Tabla centrada con icono por columna, orden real por columna, acciones Ver/Editar/Borrar y paginación. */
final class Tabla
{
    /** Datos de una fila para los modales: ya formateados, sin códigos internos. */
    public static function datos(array $mod, array $fila): array
    {
        $ver = $mod['ver'];
        $fmt = function (array $e) use ($fila): array {
            [$k, $l, $i, $t] = $e;
            $v = $fila[$k] ?? null;
            return ['l' => $l, 'i' => $i, 'v' => ($v === null || $v === '') ? ($e[4] ?? 'Sin dato') : Presentar::texto($t, $v), 'k' => $k, 'estado' => $t === 'estado' ? (string) $v : null];
        };
        return [
            'id' => (int) $fila[ltrim(strrchr($mod['id'], '.') ?: $mod['id'], '.')],
            'raw' => $fila,
            'titulo' => Presentar::texto('texto', $fila[$ver['titulo']] ?? ''),
            'sub' => Presentar::texto('texto', $fila[$ver['sub']] ?? ''),
            'panel' => array_map($fmt, $ver['panel']),
            'detalle' => array_map($fmt, $ver['detalle']),
        ];
    }

    public static function render(array $mod, array $res, array $u, string $base): string
    {
        $rol = $u['rol'];
        $puedeE = Registro::puede($mod, $rol, 'e');
        $puedeB = Registro::puede($mod, $rol, 'b');
        if (!$res['filas']) {
            $accion = Registro::puede($mod, $rol, 'c') ? '<button type="button" data-nuevo class="btn-primario mt-2">' . icono('plus', 'h-4 w-4') . 'Crear ' . e($mod['singular']) . '</button>' : '';
            return '<div class="rounded-2xl border border-ciruela-100 bg-white shadow-sm">' . Ui::vacio('Aquí no hay ' . mb_strtolower($mod['titulo']) . ' todavía', 'Prueba con otros filtros o crea el primero.', $accion) . '</div>';
        }
        $h = '<div class="tabla-resp overflow-hidden rounded-2xl border border-ciruela-100 bg-white shadow-sm"><div class="overflow-x-auto"><table class="w-full min-w-[40rem] border-collapse"><thead class="bg-ciruela-50"><tr>';
        foreach ($mod['columnas'] as $c) {
            $dir = ($res['orden'] === $c['k'] && $res['dir'] === 'asc') ? 'desc' : 'asc';
            $ordenable = !empty($c['o']);
            $inner = icono($c['i'], 'h-4 w-4 text-ciruela-500') . '<span>' . e($c['l']) . '</span>' . ($ordenable ? icono($res['orden'] === $c['k'] ? ($res['dir'] === 'asc' ? 'arrow-up' : 'chevron-down') : 'chevrons-up-down', 'h-3.5 w-3.5 opacity-70') : '');
            $h .= '<th scope="col" class="th" ' . ($res['orden'] === $c['k'] ? 'aria-sort="' . ($res['dir'] === 'asc' ? 'ascending' : 'descending') . '"' : '') . '>'
                . ($ordenable ? '<a href="' . e(self::url($base, ['orden' => $c['k'], 'dir' => $dir, 'pagina' => 1])) . '" class="inline-flex items-center justify-center gap-1.5 hover:text-ciruela-900">' . $inner . '</a>' : '<span class="inline-flex items-center gap-1.5">' . $inner . '</span>') . '</th>';
        }
        $h .= '<th scope="col" class="th"><span class="inline-flex items-center gap-1.5">' . icono('zap', 'h-4 w-4 text-ciruela-500') . 'Acciones</span></th></tr></thead><tbody class="divide-y divide-ciruela-50">';
        foreach ($res['filas'] as $f) {
            $d = self::datos($mod, $f);
            $h .= '<tr class="transition hover:bg-mostaza-50/60" data-fila="' . e(json_encode($d, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE)) . '">';
            foreach ($mod['columnas'] as $c) {
                $h .= '<td class="td" data-label="' . e($c['l']) . '">' . Presentar::celda($c, $f) . '</td>';
            }
            $h .= '<td class="td td-acciones" data-label="Acciones"><div class="mx-auto flex max-w-[11.5rem] flex-wrap items-center justify-center gap-1">' . self::botones($mod, $f, $u, $puedeE, $puedeB) . '</div></td></tr>';
        }
        return $h . '</tbody></table></div></div>';
    }

    private static function boton(string $tono, string $icono, string $texto, string $attrs = ''): string
    {
        $c = ['ver' => 'bg-ciruela-100 text-ciruela-800 hover:bg-ciruela-200', 'ed' => 'bg-mostaza-100 text-mostaza-700 hover:bg-mostaza-200', 'bo' => 'bg-red-100 text-red-700 hover:bg-red-200', 'ok' => 'bg-jade-100 text-jade-800 hover:bg-jade-200'][$tono];
        $tipo = str_contains($attrs, 'type=') ? '' : 'type="button" ';
        return '<button ' . $tipo . $attrs . ' class="inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-2 py-1.5 text-xs font-bold transition ' . $c . '">' . icono($icono, 'h-3.5 w-3.5') . $texto . '</button>';
    }

    private static function form(string $url, string $btn, string $confirmar, string $titulo, string $botonTxt, bool $peligro = true, array $extra = []): string
    {
        $campos = '';
        foreach ($extra as $k => $v) {
            $campos .= '<input type="hidden" name="' . e($k) . '" value="' . e($v) . '">';
        }
        return '<form method="post" action="' . e($url) . '" data-confirmar="' . e($confirmar) . '" data-titulo="' . e($titulo) . '" data-boton="' . e($botonTxt) . '"' . ($peligro ? '' : ' data-peligro="0"') . ' class="inline">' . csrf() . $campos . $btn . '</form>';
    }

    private static function botones(array $mod, array $f, array $u, bool $puedeE, bool $puedeB): string
    {
        $slug = $mod['slug'];
        $id = (int) $f[ltrim(strrchr($mod['id'], '.') ?: $mod['id'], '.')];
        $b = self::boton('ver', 'eye', 'Ver', 'data-accion="ver"');
        if (isset($mod['siguiente']) && in_array($u['rol'], $mod['siguiente']['roles'], true) && isset($mod['siguiente']['pasos'][$f['estado']])) {
            [$nuevo, $txt, $ic] = $mod['siguiente']['pasos'][$f['estado']];
            if (!in_array($nuevo, ['en_sala', 'atendida'], true) || substr((string) $f['inicio'], 0, 10) <= date('Y-m-d')) {
                $b .= self::form("/panel/$slug/$id/estado", self::boton('ok', $ic, $txt, 'type="submit"'), "¿Pasar la cita a «" . Presentar::texto('estado', $nuevo) . "»?", $txt, 'Sí, continuar', false, ['estado' => $nuevo]);
            }
        }
        if (isset($mod['pagar']) && $f['estado'] === 'pendiente' && in_array($f['cita_estado'] ?? '', ['pendiente', 'confirmada', 'en_sala', 'atendida'], true) && $u['rol'] === 'paciente') {
            $b .= self::form("/panel/$slug/$id/pagar", self::boton('ok', 'qr-code', 'Pagar', 'type="submit"'), 'Pago simulado por QR: no se cobra dinero real.', 'Pagar consulta (simulado)', 'Pagar ahora', false);
        }
        if (isset($mod['enlace']) && in_array($u['rol'], $mod['enlace'][3], true)) {
            $b .= '<a href="' . e($mod['enlace'][2]($f)) . '" class="inline-flex items-center gap-1 whitespace-nowrap rounded-lg bg-jade-100 px-2 py-1.5 text-xs font-bold text-jade-800 transition hover:bg-jade-200">' . icono($mod['enlace'][1], 'h-3.5 w-3.5') . e($mod['enlace'][0]) . '</a>';
        }
        $editable = $puedeE && !(($f['estado'] ?? '') && in_array($f['estado'], ['cancelada', 'no_asistio', 'atendida'], true) && $slug === 'citas' && $u['rol'] === 'paciente');
        if ($editable) {
            $b .= self::boton('ed', 'pencil', $slug === 'citas' && $u['rol'] === 'paciente' ? 'Reprogramar' : 'Editar', 'data-accion="editar"');
        }
        $cancelable = $slug !== 'citas' || in_array($f['estado'] ?? '', ['pendiente', 'confirmada'], true);
        if ($puedeB && $cancelable) {
            [$t, $msg, $ok] = $mod['borrar_texto'] ?? ['Borrar ' . $mod['singular'], 'Esta acción no se puede deshacer.', 'Sí, borrar'];
            $b .= self::form("/panel/$slug/$id/borrar", self::boton('bo', 'trash-2', $slug === 'citas' ? 'Cancelar' : 'Borrar', 'type="submit"'), $msg, $t, $ok);
        }
        return $b;
    }

    public static function url(string $base, array $cambios): string
    {
        $q = array_merge($_GET, $cambios);
        return $base . '?' . http_build_query($q);
    }

    public static function paginacion(array $res, string $base): string
    {
        $h = '<div class="mt-4 flex flex-col items-center justify-between gap-3 rounded-2xl border border-ciruela-100 bg-white p-3 text-sm shadow-sm sm:flex-row no-print">'
            . '<p class="text-slate-600">Mostrando <strong>' . count($res['filas']) . '</strong> de <strong>' . $res['total'] . '</strong> · página ' . $res['pag'] . ' de ' . $res['paginas'] . '</p><div class="flex flex-wrap items-center justify-center gap-1">';
        $ini = max(1, $res['pag'] - 2);
        $fin = min($res['paginas'], $res['pag'] + 2);
        $enlace = fn (int $p, string $t, bool $on = false, bool $off = false) => $off ? '<span class="rounded-lg px-3 py-1.5 text-slate-400">' . $t . '</span>'
            : '<a href="' . e(self::url($base, ['pagina' => $p])) . '" ' . ($on ? 'aria-current="page"' : '') . ' class="rounded-lg px-3 py-1.5 font-bold ' . ($on ? 'bg-ciruela-600 text-white' : 'text-ciruela-800 hover:bg-ciruela-50') . '">' . $t . '</a>';
        $h .= $enlace(max(1, $res['pag'] - 1), 'Anterior', false, $res['pag'] <= 1);
        for ($p = $ini; $p <= $fin; $p++) {
            $h .= $enlace($p, (string) $p, $p === $res['pag']);
        }
        $h .= $enlace(min($res['paginas'], $res['pag'] + 1), 'Siguiente', false, $res['pag'] >= $res['paginas']) . '</div>'
            . '<form method="get" class="flex items-center gap-2">';
        foreach (array_diff_key($_GET, ['por' => 1, 'pagina' => 1]) as $k => $v) {
            $h .= '<input type="hidden" name="' . e($k) . '" value="' . e(is_array($v) ? '' : $v) . '">';
        }
        $h .= '<label class="text-slate-600" for="por">Filas</label><select id="por" name="por" data-auto class="campo !w-auto !py-1.5">';
        foreach (Listado::POR_PAGINA as $n) {
            $h .= '<option' . ($n === $res['por'] ? ' selected' : '') . '>' . $n . '</option>';
        }
        return $h . '</select></form></div>';
    }
}
