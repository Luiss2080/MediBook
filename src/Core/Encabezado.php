<?php
declare(strict_types=1);

namespace MediBook\Core;

/** Encabezado de módulo: hoja de cuaderno con espiral, miga, título resaltado, acciones y viñeta. */
final class Encabezado
{
    /** @param list<array{string,string}> $miga pares [texto, url] */
    public static function render(string $titulo, string $icono, array $miga = [], string $acciones = '', string $sub = '', string $ante = ''): string
    {
        $m = '';
        foreach ($miga as [$t, $u]) {
            $m .= '<a href="' . e($u) . '" class="font-semibold text-ciruela-600 hover:text-mostaza-600">' . e($t) . '</a>' . icono('chevron-right', 'h-3 w-3 opacity-60');
        }
        $partes = explode(' ', $titulo);
        $ultimo = array_pop($partes);
        return '<header class="hoja-cabecera relative mb-6 overflow-hidden rounded-3xl bg-white pl-9 pr-5 shadow-lg ring-1 ring-ciruela-100">'
            . '<span class="espiral pointer-events-none absolute inset-y-0 left-0 w-6 bg-ciruela-700" aria-hidden="true"></span>'
            . '<span class="pointer-events-none absolute inset-0 renglones opacity-50" aria-hidden="true"></span>'
            . self::ola()
            . '<div class="relative py-5">'
            . '<nav aria-label="Miga de pan" class="flex flex-wrap items-center gap-1.5 text-xs text-slate-600">' . icono('house', 'h-3.5 w-3.5 text-mostaza-600') . $m . '<span class="font-extrabold text-tinta">' . e($titulo) . '</span></nav>'
            . '<div class="mt-4 flex flex-col items-center gap-4 xl:flex-row">'
            . '<div class="flex min-w-0 flex-1 flex-col items-center gap-3 text-center sm:flex-row sm:text-left">'
            . '<span class="icono-vivo grid h-16 w-16 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-ciruela-500 to-ciruela-800 text-mostaza-300 shadow-lg ring-4 ring-mostaza-200">' . icono($icono, 'h-8 w-8') . '</span>'
            . '<div class="min-w-0">'
            . ($ante ? '<p class="text-xs font-extrabold uppercase tracking-widest text-jade-700">' . e($ante) . '</p>' : '')
            . '<h1 class="font-display text-3xl font-extrabold leading-tight text-ciruela-900 sm:text-4xl">' . e(implode(' ', $partes)) . ' <span class="marcador">' . e($ultimo) . '</span></h1>'
            . ($sub ? '<p class="mt-1 max-w-xl text-sm text-slate-700">' . e($sub) . '</p>' : '')
            . '</div></div>'
            . '<div class="hidden md:block">' . Ilustracion::de($icono) . '</div></div>'
            . ($acciones ? '<div class="no-print mt-4 flex flex-wrap items-center justify-center gap-2 border-t-2 border-dashed border-ciruela-100 pt-4 sm:justify-end">' . $acciones . '</div>' : '')
            . '</div></header>';
    }

    private static function ola(): string
    {
        return '<svg class="pointer-events-none absolute right-0 top-0 h-14 w-3/5" viewBox="0 0 600 60" preserveAspectRatio="none" aria-hidden="true">'
            . '<path d="M60 0H600V58C480 62 430 20 300 22S150 10 60 0Z" fill="#1faa81" opacity=".9"/>'
            . '<path d="M140 0H600V42C500 48 440 14 330 15S200 8 140 0Z" fill="#f4b81f"/>'
            . '<path d="M230 0H600V26C520 32 460 8 370 9S270 4 230 0Z" fill="#66348a"/></svg>';
    }
}
