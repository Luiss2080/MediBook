<?php
declare(strict_types=1);

namespace MediBook\Core;

/** Datos de la petición HTTP actual (o simulada en pruebas). */
final class Peticion
{
    public function __construct(
        public readonly string $metodo,
        public readonly string $ruta,
        public readonly array $consulta = [],
        public readonly array $cuerpo = [],
        public readonly array $params = [],
        public readonly array $cabeceras = [],
    ) {
    }

    public static function actual(): self
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $cab = [];
        foreach ($_SERVER as $k => $v) {
            if (str_starts_with($k, 'HTTP_')) {
                $cab[strtolower(str_replace('_', '-', substr($k, 5)))] = (string) $v;
            }
        }
        $cuerpo = $_POST;
        if (str_contains($cab['content-type'] ?? ($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json')) {
            $json = json_decode((string) file_get_contents('php://input'), true);
            $cuerpo = is_array($json) ? $json : [];
        }
        return new self($_SERVER['REQUEST_METHOD'] ?? 'GET', rtrim($uri, '/') ?: '/', $_GET, $cuerpo, [], $cab);
    }

    public function con(array $params): self
    {
        return new self($this->metodo, $this->ruta, $this->consulta, $this->cuerpo, $params, $this->cabeceras);
    }

    public function dato(string $clave, mixed $porDefecto = null): mixed
    {
        return $this->cuerpo[$clave] ?? $this->consulta[$clave] ?? $porDefecto;
    }

    public function texto(string $clave, string $porDefecto = ''): string
    {
        $v = $this->dato($clave, $porDefecto);
        return is_scalar($v) ? trim((string) $v) : $porDefecto;
    }

    public function entero(string $clave, int $porDefecto = 0): int
    {
        return (int) ($this->dato($clave, $porDefecto));
    }

    public function monto(string $clave): float
    {
        $v = str_replace([' ', 'Bs'], '', $this->texto($clave));
        $v = str_contains($v, ',') ? str_replace(['.', ','], ['', '.'], $v) : $v;
        return is_numeric($v) ? round((float) $v, 2) : 0.0;
    }

    public function param(string $clave): string
    {
        return (string) ($this->params[$clave] ?? '');
    }

    public function ip(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    public function esJson(): bool
    {
        return str_starts_with($this->ruta, '/api/');
    }
}
