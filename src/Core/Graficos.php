<?php
declare(strict_types=1);

namespace MediBook\Core;

/** Gráficos SVG del panel: línea de tendencia y anillo por categorías. */
final class Graficos
{
    public const PALETA = ['#66348a', '#f4b81f', '#1faa81', '#a06bc2', '#b97609', '#146c55', '#c19ad9', '#ffe18a'];

    /** @param list<int|float> $valores */
    public static function tendencia(array $valores, string $color = '#66348a'): string
    {
        if (count($valores) < 2) {
            return '';
        }
        $max = max(1, ...$valores);
        $paso = 100 / (count($valores) - 1);
        $pts = [];
        foreach (array_values($valores) as $i => $v) {
            $pts[] = round($i * $paso, 2) . ',' . round(28 - ($v / $max) * 25, 2);
        }
        $linea = implode(' ', $pts);
        [$x, $y] = explode(',', (string) end($pts));
        return '<svg viewBox="-2 0 104 30" class="trazo h-9 w-28" preserveAspectRatio="none" role="img" aria-label="Tendencia de los últimos ' . count($valores) . ' días">'
            . '<polygon points="0,30 ' . $linea . ' 100,30" fill="' . e($color) . '" opacity=".13"/>'
            . '<polyline points="' . $linea . '" fill="none" stroke="' . e($color) . '" stroke-width="2.2" stroke-linejoin="round" pathLength="1"/>'
            . '<circle cx="' . $x . '" cy="' . $y . '" r="2.4" fill="' . e($color) . '"/></svg>';
    }

    /** Anillo con leyenda. @param list<array{etq:string,n:int}> $partes */
    public static function anillo(array $partes, string $centro): string
    {
        $total = array_sum(array_column($partes, 'n'));
        if ($total <= 0) {
            return '';
        }
        $arcos = '';
        $leyenda = '';
        $acumulado = 0.0;
        foreach (array_values($partes) as $i => $p) {
            $color = self::PALETA[$i % count(self::PALETA)];
            $pct = $p['n'] * 100 / $total;
            $arcos .= '<circle cx="21" cy="21" r="15.915" fill="none" stroke="' . $color . '" stroke-width="6" stroke-dasharray="' . round(max(0.5, $pct - 0.8), 2) . ' ' . round(100 - max(0.5, $pct - 0.8), 2) . '" stroke-dashoffset="' . round(25 - $acumulado, 2) . '"><title>' . e($p['etq']) . ': ' . (int) $p['n'] . '</title></circle>';
            $acumulado += $pct;
            $leyenda .= '<li class="text-sm"><div class="flex items-center gap-2"><span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background:' . $color . '"></span><span class="min-w-0 flex-1 truncate">' . e($p['etq']) . '</span><b class="tabular-nums">' . (int) $p['n'] . '</b><span class="w-9 text-right text-xs text-slate-600">' . (int) round($pct) . '%</span></div>'
                . '<span class="mt-1 block h-1.5 overflow-hidden rounded-full bg-papel-2"><span class="crece-x block h-full rounded-full" style="width:' . round($pct, 1) . '%;background:' . $color . '"></span></span></li>';
        }
        return '<div class="relative mx-auto h-44 w-44"><svg viewBox="0 0 42 42" class="girar-entrada h-full w-full" role="img" aria-label="' . e($centro) . ' por categoría">' . $arcos . '</svg>'
            . '<div class="absolute inset-0 grid place-content-center text-center"><span class="font-display text-3xl font-extrabold text-ciruela-900" data-conteo>' . $total . '</span><span class="text-xs text-slate-600">' . e($centro) . '</span></div></div>'
            . '<ul class="mt-4 grid gap-2.5">' . $leyenda . '</ul>';
    }
}
