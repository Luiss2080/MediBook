<?php
declare(strict_types=1);

namespace MediBook\Core;

use Closure;

/** Enrutador por método y patrón con parámetros {id}; cada ruta declara los roles permitidos. */
final class Router
{
    /** @var list<array{string,string,callable,?array,bool}> */
    private array $rutas = [];

    /** @param ?list<string> $roles null = pública; [] = cualquier usuario con sesión */
    public function agregar(string $metodo, string $patron, callable $accion, ?array $roles = null, bool $csrf = true): void
    {
        $this->rutas[] = [$metodo, $patron, $accion, $roles, $csrf];
    }

    public function get(string $p, callable $a, ?array $roles = null): void
    {
        $this->agregar('GET', $p, $a, $roles, false);
    }

    public function post(string $p, callable $a, ?array $roles = null, bool $csrf = true): void
    {
        $this->agregar('POST', $p, $a, $roles, $csrf);
    }

    public function despachar(Peticion $p): Respuesta
    {
        $permitidos = [];
        foreach ($this->rutas as [$metodo, $patron, $accion, $roles, $csrf]) {
            $re = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $patron) . '$#';
            if (!preg_match($re, $p->ruta, $m)) {
                continue;
            }
            if ($metodo !== $p->metodo) {
                $permitidos[] = $metodo;
                continue;
            }
            $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
            $p = $p->con($params);
            if ($roles !== null) {
                $u = Auth::usuario();
                if ($u === null) {
                    return $p->esJson() ? Respuesta::json(['error' => 'Sesión requerida'], 401) : Respuesta::redirigir('/ingresar');
                }
                if ($roles !== [] && !in_array($u['rol'], $roles, true)) {
                    return self::prohibido($p);
                }
            }
            if ($csrf && $metodo === 'POST' && !Sesion::validarToken((string) ($p->cuerpo['_csrf'] ?? $p->cabeceras['x-csrf-token'] ?? ''))) {
                return $p->esJson() ? Respuesta::json(['error' => 'Token CSRF inválido'], 419)
                    : Vista::render('error', ['codigo' => 419, 'titulo' => 'La sesión del formulario venció', 'texto' => 'Vuelve atrás, recarga la página e inténtalo de nuevo.'])->conEstado(419);
            }
            return $accion($p);
        }
        if ($permitidos) {
            return new Respuesta('Método no permitido', 405);
        }
        return $p->esJson() ? Respuesta::json(['error' => 'No encontrado'], 404)
            : Vista::render('error', ['codigo' => 404, 'titulo' => 'No encontramos esa página', 'texto' => 'Revisa la dirección o vuelve al inicio.'])->conEstado(404);
    }

    private static function prohibido(Peticion $p): Respuesta
    {
        return $p->esJson() ? Respuesta::json(['error' => 'Sin permiso'], 403)
            : Vista::render('error', ['codigo' => 403, 'titulo' => 'No tienes permiso para esto', 'texto' => 'Tu rol no puede abrir esta sección.'])->conEstado(403);
    }
}
