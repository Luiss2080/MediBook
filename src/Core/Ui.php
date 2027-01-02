<?php
declare(strict_types=1);

namespace MediBook\Core;

use MediBook\Services\Citas;

/** Piezas de interfaz del panel: chips, encabezado de módulo, cifras con anillo, control de filtros, pestañas y vacíos. */
final class Ui
{
    public const TONOS = [
        'jade' => 'bg-jade-100 text-jade-800', 'rojo' => 'bg-red-100 text-red-700', 'mostaza' => 'bg-mostaza-100 text-mostaza-700',
        'ciruela' => 'bg-ciruela-100 text-ciruela-700', 'gris' => 'bg-slate-100 text-slate-600',
    ];
    private const BORDES = ['jade' => 'border-b-jade-500', 'rojo' => 'border-b-red-500', 'mostaza' => 'border-b-mostaza-400', 'ciruela' => 'border-b-ciruela-500', 'gris' => 'border-b-slate-400'];
    private const ICONOS_BG = ['jade' => 'bg-jade-500', 'rojo' => 'bg-red-500', 'mostaza' => 'bg-mostaza-400 text-ciruela-950', 'ciruela' => 'bg-ciruela-600', 'gris' => 'bg-slate-500'];
    private const ANILLO = ['jade' => '#1faa81', 'rojo' => '#ef4444', 'mostaza' => '#f4b81f', 'ciruela' => '#7f46a5', 'gris' => '#64748b'];
    /** Estados de toda la app: valor => [etiqueta, icono, tono]. */
    public const ESTADOS = Citas::ESTADOS + [
        'pagado' => ['Pagado', 'circle-check', 'jade'], 'anulado' => ['Anulado', 'ban', 'gris'],
        'activo' => ['Activo', 'circle-check', 'jade'], 'inactivo' => ['Inactivo', 'ban', 'gris'],
        'leida' => ['Leída', 'check', 'gris'], 'nueva' => ['Nueva', 'bell-ring', 'mostaza'],
    ];

    public static function chip(string $texto, string $tono = 'gris', ?string $icono = null): string
    {
        return '<span class="chip ' . (self::TONOS[$tono] ?? self::TONOS['gris']) . '">' . ($icono ? icono($icono, 'h-3.5 w-3.5') : '') . e($texto) . '</span>';
    }

    public static function estado(string $valor): string
    {
        [$t, $i, $tono] = self::ESTADOS[$valor] ?? [ucfirst(str_replace('_', ' ', $valor)), 'info', 'gris'];
        return self::chip($t, $tono, $i);
    }

    public static function pct(int|float $parte, int|float $total): int
    {
        return $total > 0 ? (int) round($parte * 100 / $total) : 0;
    }

    /** @param list<array{string,string}> $miga pares [texto, url] */
    public static function cabecera(string $titulo, string $icono, array $miga = [], string $acciones = '', string $sub = '', string $ante = ''): string
    {
        return Encabezado::render($titulo, $icono, $miga, $acciones, $sub, $ante);
    }

    /** @param list<array{etq:string,valor:string,icono:string,tono:string,pill:string,txt:string,pct?:int}> $items */
    public static function cifras(array $items): string
    {
        $h = '<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">';
        foreach ($items as $i => $c) {
            $tono = $c['tono'];
            $anillo = isset($c['pct'])
                ? '<span class="relative grid h-14 w-14 shrink-0 place-items-center rounded-full" style="background:conic-gradient(' . self::ANILLO[$tono] . ' ' . (int) $c['pct'] . '%, #eadff3 0)"><span class="grid h-10 w-10 place-items-center rounded-full bg-white text-[11px] font-extrabold text-ciruela-800">' . (int) $c['pct'] . '%</span></span>'
                : '';
            $linea = isset($c['serie']) ? Graficos::tendencia($c['serie'], self::ANILLO[$tono]) : '';
            $h .= '<article data-rev style="transition-delay:' . ($i * 70) . 'ms" class="cifra relative overflow-hidden rounded-2xl rounded-tr-[2.5rem] border border-ciruela-100 border-b-4 ' . self::BORDES[$tono] . ' bg-white p-4 text-center shadow-sm transition hover:-translate-y-1 hover:shadow-lg">'
                . '<div class="flex items-center justify-center gap-2 text-xs font-bold uppercase tracking-wide text-ciruela-700"><span class="grid h-7 w-7 place-items-center rounded-lg text-white ' . self::ICONOS_BG[$tono] . '">' . icono($c['icono'], 'h-4 w-4') . '</span>' . e($c['etq']) . '</div>'
                . '<div class="mt-2 flex items-center justify-center gap-3"><p class="font-display text-3xl font-extrabold text-tinta" data-conteo>' . $c['valor'] . '</p>' . $anillo . $linea . '</div>'
                . '<p class="mt-2">' . self::chip($c['pill'], $tono) . '</p><p class="mt-1 text-xs text-slate-600">' . e($c['txt']) . '</p><span class="cifra-esquina ' . self::ICONOS_BG[$tono] . '" aria-hidden="true"></span></article>';
        }
        return $h . '</div>';
    }

    public static function control(string $titulo, string $desc, string $cuerpo, string $icono = 'sliders-horizontal', string $csv = ''): string
    {
        return '<section class="mb-5 rounded-2xl border border-ciruela-100 bg-white p-4 shadow-sm sm:p-5">'
            . '<div class="mb-4 flex flex-col items-center gap-3 text-center sm:flex-row sm:justify-between sm:text-left">'
            . '<div class="flex flex-col items-center gap-3 sm:flex-row"><span class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-ciruela-500 to-ciruela-800 text-white">' . icono($icono, 'h-5 w-5') . '</span>'
            . '<div><h2 class="text-lg font-extrabold text-tinta">' . e($titulo) . '</h2><p class="text-sm text-slate-600">' . e($desc) . '</p></div></div>'
            . '<div class="flex gap-2 no-print"><button type="button" data-copiar class="btn-borde !px-3 !py-2 !text-xs">' . icono('link', 'h-4 w-4') . '<span>Copiar enlace</span></button>'
            . ($csv ? '<a href="' . e($csv) . '" class="btn-borde !px-3 !py-2 !text-xs">' . icono('file-spreadsheet', 'h-4 w-4') . 'Exportar</a>' : '') . '</div></div>' . $cuerpo . '</section>';
    }

    /** @param array<string,array{string,string,int}> $tabs valor => [etiqueta, icono, conteo] */
    public static function tabs(array $tabs, string $activa, string $base, string $extraQuery = '', string $imprimir = ''): string
    {
        $h = '<div class="mb-4 flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-ciruela-100 bg-white p-2 shadow-sm"><nav class="flex flex-wrap gap-1.5" aria-label="Pestañas">';
        foreach ($tabs as $v => [$et, $ic, $n]) {
            $on = (string) $v === $activa;
            $h .= '<a href="' . e($base . '?' . http_build_query(['tab' => $v]) . $extraQuery) . '"' . ($on ? ' aria-current="page"' : '') . ' class="inline-flex items-center gap-1.5 rounded-xl px-3 py-2 text-sm font-bold transition ' . ($on ? 'bg-ciruela-600 text-white shadow' : 'text-ciruela-800 hover:bg-ciruela-50') . '">'
                . icono($ic, 'h-4 w-4') . e($et) . '<span class="rounded-full px-1.5 text-xs ' . ($on ? 'bg-white/25' : 'bg-mostaza-100 text-mostaza-700') . '">' . $n . '</span></a>';
        }
        return $h . '</nav><div class="flex gap-2 no-print"><button type="button" data-imprimir class="btn-borde !px-3 !py-2 !text-xs">' . icono('printer', 'h-4 w-4') . 'Imprimir</button>'
            . ($imprimir ? '<a href="' . e($imprimir) . '" class="btn-borde !px-3 !py-2 !text-xs">' . icono('file-spreadsheet', 'h-4 w-4') . 'CSV</a>' : '') . '</div></div>';
    }

    public static function vacio(string $titulo, string $texto, string $accion = '', string $icono = 'notebook-pen'): string
    {
        return '<div class="flex flex-col items-center gap-3 px-6 py-10 text-center">' . Ilustracion::de($icono)
            . '<h3 class="font-display text-xl font-extrabold">' . e($titulo) . '</h3><p class="max-w-sm text-sm text-slate-600">' . e($texto) . '</p>' . $accion . '</div>';
    }

    public static function avisos(): string
    {
        $h = '';
        foreach (Sesion::avisos() as $a) {
            $ok = $a['tipo'] === 'ok';
            $h .= '<div data-aviso role="status" class="mb-4 flex items-center justify-center gap-2 rounded-xl border px-4 py-3 text-center text-sm font-bold transition-opacity duration-700 ' . ($ok ? 'border-jade-300 bg-jade-50 text-jade-800' : 'border-red-300 bg-red-50 text-red-700') . '">'
                . icono($ok ? 'circle-check' : 'triangle-alert', 'h-5 w-5') . e($a['texto']) . '</div>';
        }
        return $h;
    }

    public static function campo(string $nombre, string $etiqueta, string $tipo = 'text', string $valor = '', string $extra = '', string $icono = ''): string
    {
        $ic = $icono ? '<span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ciruela-400">' . icono($icono, 'h-4 w-4') . '</span>' : '';
        return '<label class="block"><span class="etiqueta">' . e($etiqueta) . '</span><span class="relative block">' . $ic
            . '<input class="campo' . ($icono ? ' !pl-9' : '') . '" name="' . e($nombre) . '" type="' . e($tipo) . '" value="' . e($valor) . '" ' . $extra . '></span></label>';
    }

    /** @param array<string,string> $opciones valor => etiqueta */
    public static function seleccion(string $nombre, string $etiqueta, array $opciones, string $actual = '', string $extra = ''): string
    {
        $o = '';
        foreach ($opciones as $v => $t) {
            $o .= '<option value="' . e($v) . '"' . ((string) $v === $actual ? ' selected' : '') . '>' . e($t) . '</option>';
        }
        return '<label class="block"><span class="etiqueta">' . e($etiqueta) . '</span><select class="campo" name="' . e($nombre) . '" ' . $extra . '>' . $o . '</select></label>';
    }

    public static function confirmacion(): string
    {
        return '<div id="confirmacion" data-ventana hidden class="fixed inset-0 z-[60] hidden items-center justify-center overflow-y-auto bg-ciruela-950/70 p-4 backdrop-blur-sm [&:not([hidden])]:flex" role="alertdialog" aria-modal="true" aria-labelledby="conf-titulo">'
            . '<div class="grid max-h-full w-full max-w-2xl overflow-y-auto rounded-3xl bg-white text-center shadow-2xl sm:grid-cols-[2fr_3fr]"><div class="flex flex-col items-center justify-center gap-3 bg-gradient-to-br from-red-500 to-red-800 px-6 py-7 text-white">'
            . '<span class="grid h-20 w-20 place-items-center rounded-3xl bg-white/15 ring-4 ring-white/20">' . icono('triangle-alert', 'h-10 w-10') . '</span>'
            . '<h3 id="conf-titulo" data-conf-titulo class="font-display text-2xl font-extrabold">Confirma esta acción</h3><p class="rounded-full bg-white/15 px-3 py-1 text-xs font-bold">Revisa antes de confirmar</p></div>'
            . '<div class="flex flex-col justify-center gap-3 p-6"><p data-conf-texto class="text-sm text-slate-700"></p><dl data-conf-dato hidden class="rounded-xl bg-ciruela-50 p-3 text-left text-sm"><div data-conf-lista class="space-y-1"></div></dl>'
            . '<div class="flex justify-center gap-2 pt-2"><button type="button" data-cerrar class="btn-borde">Volver</button><button type="button" data-conf-ok class="btn-peligro"><span data-conf-ok-t>Confirmar</span></button></div></div></div></div>';
    }
}
