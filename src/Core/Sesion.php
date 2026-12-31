<?php
declare(strict_types=1);

namespace MediBook\Core;

/** Sesión segura: cookie HttpOnly + SameSite, id regenerado al ingresar, caducidad por inactividad y token CSRF. */
final class Sesion
{
    public const INACTIVIDAD = 1500; // 25 minutos

    public static function iniciar(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_name('medibook_sid');
        session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        if (PHP_SAPI !== 'cli') {
            session_start();
        } else {
            $_SESSION = $_SESSION ?? [];
        }
        $ahora = time();
        if (isset($_SESSION['_ultimo']) && $ahora - $_SESSION['_ultimo'] > self::INACTIVIDAD) {
            self::destruir();
            self::iniciar();
        }
        $_SESSION['_ultimo'] = $ahora;
    }

    public static function regenerar(): void
    {
        if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public static function destruir(): void
    {
        $_SESSION = [];
        if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_ACTIVE) {
            if (ini_get('session.use_cookies')) {
                $p = session_get_cookie_params();
                setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
            }
            session_destroy();
        }
    }

    public static function token(): string
    {
        return $_SESSION['_csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function validarToken(?string $recibido): bool
    {
        return is_string($recibido) && isset($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $recibido);
    }

    public static function aviso(string $tipo, string $texto): void
    {
        $_SESSION['_avisos'][] = ['tipo' => $tipo, 'texto' => $texto];
    }

    /** @return list<array{tipo:string,texto:string}> */
    public static function avisos(): array
    {
        $a = $_SESSION['_avisos'] ?? [];
        unset($_SESSION['_avisos']);
        return $a;
    }
}
