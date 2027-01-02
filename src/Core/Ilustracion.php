<?php
declare(strict_types=1);

namespace MediBook\Core;

/** Viñetas SVG propias de cada módulo, con los tres colores de la marca a partes iguales. */
final class Ilustracion
{
    private const CIRUELA = '#66348a';
    private const MOSTAZA = '#f4b81f';
    private const JADE = '#1faa81';

    private const ESCENA = [
        'calendar-days' => 'agenda', 'calendar-plus' => 'agenda', 'clock' => 'agenda',
        'users-round' => 'fichas', 'stethoscope' => 'fichas', 'user-cog' => 'fichas',
        'wallet-cards' => 'caja', 'chart-column' => 'caja',
        'armchair' => 'sala',
    ];

    /** Escena ilustrada con la insignia del módulo encima. */
    public static function de(string $icono): string
    {
        $escena = self::ESCENA[$icono] ?? 'cuaderno';
        return '<div class="relative h-[7.5rem] w-48 shrink-0" aria-hidden="true">'
            . '<svg viewBox="0 0 200 128" class="h-full w-full">'
            . '<ellipse cx="100" cy="118" rx="80" ry="7" fill="#3d2054" opacity=".12"/>'
            . self::{$escena}()
            . '</svg>'
            . '<span class="absolute -right-3 bottom-1 grid h-11 w-11 animate-flota place-items-center rounded-2xl bg-white text-ciruela-700 shadow-lg ring-2 ring-mostaza-300">' . icono($icono, 'h-6 w-6') . '</span>'
            . '</div>';
    }

    private static function r(int $x, int $y, int $an, int $al, string $color, int $radio = 6, string $extra = ''): string
    {
        return "<rect x=\"$x\" y=\"$y\" width=\"$an\" height=\"$al\" rx=\"$radio\" fill=\"$color\" $extra/>";
    }

    private static function c(int $x, int $y, int $radio, string $color, string $extra = ''): string
    {
        return "<circle cx=\"$x\" cy=\"$y\" r=\"$radio\" fill=\"$color\" $extra/>";
    }

    private static function agenda(): string
    {
        $h = self::r(30, 20, 120, 94, '#fff', 12) . self::r(30, 20, 120, 24, self::CIRUELA, 12) . self::r(30, 34, 120, 10, self::CIRUELA, 0);
        $h .= self::r(52, 12, 8, 18, self::MOSTAZA, 4) . self::r(120, 12, 8, 18, self::MOSTAZA, 4);
        foreach (range(0, 11) as $i) {
            $color = [3 => self::MOSTAZA, 6 => self::JADE, 9 => self::CIRUELA][$i] ?? '#efe3f6';
            $h .= self::r(40 + ($i % 4) * 27, 52 + intdiv($i, 4) * 19, 19, 13, $color, 4, 'class="late" style="animation-delay:' . ($i * 120) . 'ms"');
        }
        return $h . '<g class="mece">' . self::r(128, 82, 58, 30, self::MOSTAZA, 5) . self::c(128, 97, 5, '#fff') . self::c(186, 97, 5, '#fff') . self::r(142, 92, 30, 4, '#2b1640', 2) . self::r(147, 100, 20, 3, '#2b1640', 2, 'opacity=".5"') . '</g>';
    }

    private static function fichas(): string
    {
        $ficha = fn (int $x, int $y, string $color, int $giro) => "<g transform=\"rotate($giro " . ($x + 45) . ' ' . ($y + 30) . ')">' . self::r($x, $y, 90, 60, '#fff', 10, 'stroke="#dcc5ec"')
            . self::c($x + 20, $y + 24, 11, $color) . self::r($x + 38, $y + 16, 40, 6, '#3d2054', 3) . self::r($x + 38, $y + 28, 28, 5, '#dcc5ec', 2) . self::r($x + 10, $y + 44, 70, 5, '#efe3f6', 2) . '</g>';
        return $ficha(22, 24, self::JADE, -10) . $ficha(86, 20, self::MOSTAZA, 9) . '<g class="mece">' . $ficha(52, 50, self::CIRUELA, -2) . '</g>';
    }

    private static function caja(): string
    {
        $h = self::r(26, 18, 128, 96, '#fff', 12, 'stroke="#dcc5ec"');
        foreach ([[34, self::CIRUELA], [52, self::MOSTAZA], [44, self::JADE], [68, self::CIRUELA], [60, self::MOSTAZA]] as $i => [$alto, $color]) {
            $h .= self::r(40 + $i * 22, 102 - $alto, 14, $alto, $color, 4, 'class="crece" style="animation-delay:' . ($i * 110) . 'ms"');
        }
        return $h . '<g class="mece">' . self::c(160, 92, 22, self::MOSTAZA) . self::c(160, 92, 16, '#ffe18a') . '<text x="160" y="98" text-anchor="middle" font-size="16" font-weight="800" fill="#2b1640">Bs</text></g>';
    }

    private static function sala(): string
    {
        $silla = fn (int $x, string $color) => self::r($x, 52, 36, 36, $color, 10) . self::r($x - 4, 80, 44, 16, $color, 7) . self::r($x + 2, 96, 5, 18, '#3d2054', 2) . self::r($x + 29, 96, 5, 18, '#3d2054', 2);
        return $silla(24, self::CIRUELA) . $silla(78, self::MOSTAZA) . $silla(132, self::JADE)
            . '<g class="mece">' . self::r(70, 8, 56, 34, '#fff', 8, 'stroke="#f4b81f" stroke-width="3"') . '<text x="98" y="33" text-anchor="middle" font-size="20" font-weight="800" fill="#2b1640">A-14</text></g>';
    }

    private static function cuaderno(): string
    {
        $h = self::r(34, 14, 128, 102, self::CIRUELA, 12) . self::r(44, 20, 112, 90, '#fff', 8);
        foreach ([38, 52, 66, 80, 94] as $i => $y) {
            $h .= self::c(44, $y, 4, '#fff', 'stroke="#3d2054" stroke-width="2"') . self::r(56, $y - 3, [80, 62, 88, 54, 70][$i], 6, ['#dcc5ec', '#ffe18a', '#a3ead0', '#dcc5ec', '#ffe18a'][$i], 3, 'class="late" style="animation-delay:' . ($i * 200) . 'ms"');
        }
        return $h . '<g class="mece">' . self::r(138, 78, 40, 26, self::JADE, 6) . '<path d="M148 91l7 7 12-14" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></g>';
    }
}
