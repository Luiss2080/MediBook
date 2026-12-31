<?php
declare(strict_types=1);

namespace MediBook\Core;

/** Renderiza plantillas PHP de /views dentro de un diseño. */
final class Vista
{
    public static function raiz(): string
    {
        return dirname(__DIR__, 2) . '/views';
    }

    /** @param array<string,mixed> $datos */
    public static function parcial(string $nombre, array $datos = []): string
    {
        extract($datos, EXTR_SKIP);
        ob_start();
        include self::raiz() . '/' . $nombre . '.php';
        return (string) ob_get_clean();
    }

    /** @param array<string,mixed> $datos */
    public static function render(string $nombre, array $datos = [], string $diseno = 'publico'): Respuesta
    {
        $contenido = self::parcial($nombre, $datos);
        $html = self::parcial('disenos/' . $diseno, $datos + ['contenido' => $contenido]);
        return Respuesta::html($html);
    }
}
