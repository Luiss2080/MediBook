<?php
declare(strict_types=1);

namespace MediBook\Panel;

use MediBook\Core\Ilustracion;

/** Ventanas Ver y Nuevo/Editar de dos columnas: panel de color con icono y datos reales + contenido al lado. */
final class Modales
{
    private const FONDOS = [
        'ciruela' => 'from-ciruela-600 to-ciruela-900 text-white', 'jade' => 'from-jade-500 to-jade-800 text-white',
        'mostaza' => 'from-mostaza-300 to-mostaza-500 text-ciruela-950', 'gris' => 'from-slate-600 to-slate-800 text-white',
    ];

    public static function ver(array $mod): string
    {
        $fondo = self::FONDOS[$mod['ver']['tono']] ?? self::FONDOS['ciruela'];
        return '<div id="m-ver" data-ventana hidden class="fixed inset-0 z-50 hidden items-center justify-center bg-ciruela-950/65 p-3 backdrop-blur-sm [&:not([hidden])]:flex" role="dialog" aria-modal="true" aria-labelledby="ver-titulo">'
            . '<div class="grid max-h-[92vh] w-full max-w-4xl overflow-hidden rounded-3xl bg-white shadow-2xl md:grid-cols-5">'
            . '<aside class="relative flex flex-col items-center justify-center gap-3 overflow-y-auto bg-gradient-to-br ' . $fondo . ' p-6 text-center md:col-span-2">'
            . '<div class="pointer-events-none absolute inset-0 fondo-puntos-claro opacity-40"></div>'
            . '<span class="relative grid h-16 w-16 place-items-center rounded-2xl bg-white/20 ring-4 ring-white/20 animate-pulso">' . icono($mod['ver']['icono'], 'h-8 w-8') . '</span>'
            . '<h2 id="ver-titulo" data-v-titulo class="relative font-display text-2xl font-extrabold leading-tight"></h2>'
            . '<p data-v-sub class="relative text-sm opacity-90"></p><dl data-v-panel class="relative mt-2 grid w-full gap-2 text-left"></dl></aside>'
            . '<div class="flex flex-col md:col-span-3"><div class="flex items-center justify-between border-b border-ciruela-100 px-5 py-3"><h3 class="flex items-center gap-2 font-display text-lg font-extrabold">' . icono('clipboard-list', 'h-5 w-5 text-ciruela-500') . 'Detalle de ' . e($mod['singular']) . '</h3>'
            . '<button type="button" data-cerrar class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100" aria-label="Cerrar">' . icono('x', 'h-5 w-5') . '</button></div>'
            . '<dl data-v-detalle class="grid flex-1 content-start gap-3 overflow-y-auto p-5 sm:grid-cols-2"></dl>'
            . '<div class="flex justify-center gap-2 border-t border-ciruela-100 p-4"><button type="button" data-cerrar class="btn-borde">Cerrar</button></div></div></div></div>';
    }

    public static function formulario(array $mod, array $u): string
    {
        $rol = $u['rol'];
        $h = '';
        foreach ($mod['campos'] as $c) {
            $crea = ($c['crean'] ?? null) === null || in_array($rol, $c['crean'], true);
            $edita = ($c['editan'] ?? null) === null || in_array($rol, $c['editan'], true);
            if (!$crea && !$edita) {
                continue;
            }
            $span = ($c['col'] ?? 1) === 2 ? ' sm:col-span-2' : '';
            $h .= '<div class="' . trim($span) . '" data-crea="' . (int) $crea . '" data-edita="' . (int) $edita . '">' . self::campo($c) . '</div>';
        }
        $fondo = self::FONDOS[$mod['ver']['tono']] ?? self::FONDOS['ciruela'];
        return '<div id="m-form" data-ventana hidden class="fixed inset-0 z-50 hidden items-center justify-center bg-ciruela-950/65 p-3 backdrop-blur-sm [&:not([hidden])]:flex" role="dialog" aria-modal="true" aria-labelledby="form-titulo">'
            . '<form method="post" action="/panel/' . e($mod['slug']) . '/guardar" data-form-modulo data-slug="' . e($mod['slug']) . '" class="grid max-h-[92vh] w-full max-w-4xl overflow-hidden rounded-3xl bg-white shadow-2xl md:grid-cols-5">' . csrf() . '<input type="hidden" name="id" value="">'
            . '<aside class="relative flex flex-col items-center justify-center gap-3 bg-gradient-to-br ' . $fondo . ' p-6 text-center md:col-span-2"><div class="pointer-events-none absolute inset-0 fondo-puntos-claro opacity-40"></div>'
            . '<div class="relative rounded-3xl bg-white/95 px-4 py-3 shadow-xl">' . Ilustracion::de($mod['icono']) . '</div>'
            . '<h2 id="form-titulo" data-f-titulo class="relative font-display text-2xl font-extrabold"></h2><p data-f-ayuda class="relative text-sm opacity-90"></p>'
            . '<p class="relative mt-2 rounded-xl bg-white/15 px-3 py-2 text-xs font-semibold">' . icono('shield-check', 'mr-1 inline h-4 w-4') . e($mod['aviso'] ?? 'Los datos de ejemplo son ficticios.') . '</p>'
            . '<ol class="relative hidden w-full space-y-2 text-left text-xs font-semibold md:block">' . self::pasos() . '</ol></aside>'
            . '<div class="flex flex-col md:col-span-3"><div class="flex items-center justify-between border-b border-ciruela-100 px-5 py-3"><h3 class="flex items-center gap-2 font-display text-lg font-extrabold">' . icono('pencil', 'h-5 w-5 text-ciruela-500') . 'Datos</h3>'
            . '<button type="button" data-cerrar class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100" aria-label="Cerrar">' . icono('x', 'h-5 w-5') . '</button></div>'
            . '<div class="grid flex-1 content-start gap-3 overflow-y-auto p-5 sm:grid-cols-2">' . $h . '</div>'
            . '<div class="flex justify-center gap-2 border-t border-ciruela-100 p-4"><button type="button" data-cerrar class="btn-borde">Volver</button><button class="btn-primario">' . icono('save', 'h-4 w-4') . 'Guardar</button></div></div></form></div>';
    }

    private static function pasos(): string
    {
        $h = '';
        foreach (['Completa los campos con asterisco', 'Revisa antes de guardar', 'El cambio queda en la auditoría'] as $i => $t) {
            $h .= '<li class="flex items-center gap-2 rounded-xl bg-white/10 px-3 py-2"><span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-mostaza-400 font-extrabold text-ciruela-950">' . ($i + 1) . '</span>' . e($t) . '</li>';
        }
        return $h;
    }

    private static function campo(array $c): string
    {
        $n = e($c['n']);
        $req = !empty($c['req']) ? ' required' : '';
        $ic = !empty($c['i']) ? '<span class="pointer-events-none absolute left-3 top-3 text-ciruela-400">' . icono($c['i'], 'h-4 w-4') . '</span>' : '';
        $et = '<span class="etiqueta">' . e($c['l']) . (!empty($c['req']) ? ' *' : '') . '</span>';
        switch ($c['t']) {
            case 'select':
                $op = is_callable($c['opciones']) ? $c['opciones']() : $c['opciones'];
                $o = '<option value="">Elige una opción</option>';
                foreach ($op as $v => $t) {
                    $o .= '<option value="' . e($v) . '">' . e($t) . '</option>';
                }
                return '<label class="block">' . $et . '<span class="relative block">' . $ic . '<select class="campo !pl-9" name="' . $n . '"' . $req . '>' . $o . '</select></span></label>';
            case 'textarea':
                return '<label class="block">' . $et . '<textarea class="campo" rows="4" name="' . $n . '" maxlength="' . (int) ($c['max'] ?? 400) . '"></textarea></label>';
            case 'horario':
                return '<div data-horario>' . $et . '<div class="grid gap-2 sm:grid-cols-2"><input class="campo" type="date" name="fecha" min="' . date('Y-m-d') . '" max="' . date('Y-m-d', strtotime('+60 days')) . '" aria-label="Fecha">'
                    . '<select class="campo" name="hora" aria-label="Hora libre"><option value="">Elige primero doctor y fecha</option></select></div><p data-horario-msg class="mt-1 text-xs text-slate-600"></p></div>';
            default:
                $tipo = in_array($c['t'], ['text', 'tel', 'email', 'number', 'date', 'time', 'password'], true) ? $c['t'] : 'text';
                $extra = $tipo === 'number' ? ' step="0.01" min="0"' : (' maxlength="' . (int) ($c['max'] ?? 200) . '"');
                return '<label class="block">' . $et . '<span class="relative block">' . $ic . '<input class="campo !pl-9" type="' . $tipo . '" name="' . $n . '"' . $req . $extra . ' autocomplete="off"></span></label>';
        }
    }
}
