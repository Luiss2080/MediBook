<?php
declare(strict_types=1);

namespace Tests\Support;

use MediBook\Core\Db;
use MediBook\Core\Peticion;
use MediBook\Core\Respuesta;
use MediBook\Core\Router;

/** Ayudas de prueba: ingresar como un rol y despachar peticiones sin servidor. */
final class Sesion
{
    public static function como(string $rol, int $n = 0): array
    {
        $u = Db::filas('SELECT * FROM usuarios WHERE rol = ? ORDER BY id LIMIT 1 OFFSET ' . $n, [$rol])[0];
        $_SESSION = ['uid' => (int) $u['id'], '_csrf' => 'tok'];
        return $u;
    }

    public static function pedir(string $metodo, string $ruta, array $cuerpo = [], array $consulta = []): Respuesta
    {
        $router = new Router();
        require dirname(__DIR__, 2) . '/src/Http/rutas.php';
        if ($metodo === 'POST' && !isset($cuerpo['_csrf'])) {
            $cuerpo['_csrf'] = 'tok';
        }
        return $router->despachar(new Peticion($metodo, $ruta, $consulta, $cuerpo));
    }
}
