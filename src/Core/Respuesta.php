<?php
declare(strict_types=1);

namespace MediBook\Core;

/** Respuesta HTTP: HTML, JSON, redirección o descarga. */
final class Respuesta
{
    /** @param array<string,string> $cabeceras */
    public function __construct(public string $cuerpo = '', public int $estado = 200, public array $cabeceras = [])
    {
    }

    public static function html(string $html, int $estado = 200): self
    {
        return new self($html, $estado, ['Content-Type' => 'text/html; charset=utf-8']);
    }

    public static function json(array $datos, int $estado = 200): self
    {
        return new self((string) json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $estado, ['Content-Type' => 'application/json; charset=utf-8', 'Cache-Control' => 'no-store']);
    }

    public static function redirigir(string $url, int $estado = 302): self
    {
        return new self('', $estado, ['Location' => $url]);
    }

    public static function descarga(string $contenido, string $nombre, string $mime): self
    {
        return new self($contenido, 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'attachment; filename="' . $nombre . '"',
            'Cache-Control' => 'no-store',
        ]);
    }

    public function conEstado(int $e): self
    {
        $this->estado = $e;
        return $this;
    }

    public function enviar(): void
    {
        http_response_code($this->estado);
        foreach ($this->cabeceras as $k => $v) {
            header("$k: $v");
        }
        echo $this->cuerpo;
    }
}
