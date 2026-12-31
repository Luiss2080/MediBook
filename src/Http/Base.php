<?php
declare(strict_types=1);

namespace MediBook\Http;

use MediBook\Core\Auth;
use MediBook\Core\Respuesta;
use MediBook\Core\Sesion;
use MediBook\Core\Vista;
use MediBook\Panel\Registro;

/** Utilidades comunes de los controladores del panel. */
abstract class Base
{
    /** @return array<string,mixed> */
    protected static function usuario(): array
    {
        return Auth::usuario() ?? [];
    }

    /** Pantalla del panel con menú, usuario y diseño de aplicación. */
    protected static function panel(string $vista, string $titulo, string $ruta, array $datos = [], array $scripts = []): Respuesta
    {
        $u = self::usuario();
        return Vista::render($vista, $datos + ['usuario' => $u, 'titulo' => $titulo, 'ruta' => $ruta, 'menu' => Registro::menu($u), 'scripts' => $scripts], 'app');
    }

    protected static function error(int $codigo, string $titulo, string $texto): Respuesta
    {
        return Vista::render('error', ['codigo' => $codigo, 'titulo' => $titulo, 'texto' => $texto])->conEstado($codigo);
    }

    protected static function volver(string $porDefecto, string $tipo, string $texto): Respuesta
    {
        Sesion::aviso($tipo, $texto);
        $ref = parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH) ?: '';
        $q = parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_QUERY);
        $url = str_starts_with($ref, '/panel') ? $ref . ($q ? '?' . $q : '') : $porDefecto;
        return Respuesta::redirigir($url);
    }
}
