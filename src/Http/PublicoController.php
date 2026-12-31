<?php
declare(strict_types=1);

namespace MediBook\Http;

use MediBook\Core\Peticion;
use MediBook\Core\Respuesta;

final class PublicoController extends Base
{
    public static function inicio(Peticion $p): Respuesta
    {
        return Respuesta::redirigir('/ingresar');
    }

    public static function turno(Peticion $p): Respuesta
    {
        return Respuesta::redirigir('/');
    }
}
