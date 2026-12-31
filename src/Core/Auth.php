<?php
declare(strict_types=1);

namespace MediBook\Core;

use MediBook\Services\Auditoria;

/** Ingreso con hash (bcrypt), límite de intentos por correo e IP, y consulta del usuario en sesión. */
final class Auth
{
    public const MAX_INTENTOS = 5;
    public const BLOQUEO_MIN = 15;
    private const HASH_FALSO = '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';

    /** @return array<string,mixed>|null */
    public static function usuario(): ?array
    {
        $id = $_SESSION['uid'] ?? null;
        if (!$id) {
            return null;
        }
        static $cache = [];
        return $cache[$id] ??= Db::fila('SELECT id, nombre, email, rol, oficina_id, activo FROM usuarios WHERE id = ? AND activo = 1', [$id]);
    }

    public static function olvidarCache(): void
    {
        // El caché estático vive solo durante la petición; se reinicia al iniciar una sesión nueva.
    }

    /** @return array{ok:bool,error?:string,usuario?:array<string,mixed>} */
    public static function intentar(string $email, string $clave, string $ip): array
    {
        $email = mb_strtolower(trim($email));
        $fallos = (int) Db::valor('SELECT COUNT(*) FROM login_intentos WHERE exitoso = 0 AND creado > (NOW() - INTERVAL ? MINUTE) AND (email = ? OR ip = ?)', [self::BLOQUEO_MIN, $email, $ip]);
        $porIp = (int) Db::valor('SELECT COUNT(*) FROM login_intentos WHERE exitoso = 0 AND creado > (NOW() - INTERVAL ? MINUTE) AND ip = ?', [self::BLOQUEO_MIN, $ip]);
        $u = Db::fila('SELECT * FROM usuarios WHERE email = ?', [$email]);
        if ($u && $u['bloqueado_hasta'] && strtotime((string) $u['bloqueado_hasta']) > time()) {
            return ['ok' => false, 'error' => 'Por seguridad, el ingreso está bloqueado unos minutos. Inténtalo más tarde.'];
        }
        if ($porIp >= self::MAX_INTENTOS * 4) {
            return ['ok' => false, 'error' => 'Demasiados intentos desde tu red. Espera unos minutos.'];
        }
        $valido = password_verify($clave, $u['password_hash'] ?? self::HASH_FALSO) && $u && (int) $u['activo'] === 1;
        Db::ejecutar('INSERT INTO login_intentos (email, ip, exitoso) VALUES (?,?,?)', [$email, $ip, $valido ? 1 : 0]);
        if (!$valido) {
            if ($u) {
                $n = (int) $u['intentos_fallidos'] + 1;
                $bloq = $n >= self::MAX_INTENTOS ? date('Y-m-d H:i:s', time() + self::BLOQUEO_MIN * 60) : null;
                Db::ejecutar('UPDATE usuarios SET intentos_fallidos = ?, bloqueado_hasta = ? WHERE id = ?', [$bloq ? 0 : $n, $bloq, $u['id']]);
                Auditoria::registrar('ingreso_fallido', 'usuario', (string) $u['id'], $bloq ? 'Cuenta bloqueada por intentos' : "Intento $n", null, $ip);
            }
            return ['ok' => false, 'error' => 'Correo o contraseña incorrectos.'];
        }
        Db::ejecutar('UPDATE usuarios SET intentos_fallidos = 0, bloqueado_hasta = NULL, ultimo_acceso = NOW() WHERE id = ?', [$u['id']]);
        Sesion::regenerar();
        $_SESSION['uid'] = (int) $u['id'];
        unset($_SESSION['_csrf']);
        Auditoria::registrar('ingreso', 'usuario', (string) $u['id'], 'Ingreso correcto', (int) $u['id'], $ip);
        return ['ok' => true, 'usuario' => $u];
    }

    public static function salir(): void
    {
        $u = self::usuario();
        if ($u) {
            Auditoria::registrar('salida', 'usuario', (string) $u['id'], 'Cierre de sesión', (int) $u['id']);
        }
        Sesion::destruir();
    }

    public static function claveSegura(string $clave): ?string
    {
        if (mb_strlen($clave) < 10) {
            return 'La contraseña debe tener al menos 10 caracteres.';
        }
        if (!preg_match('/[A-Za-z]/', $clave) || !preg_match('/\d/', $clave)) {
            return 'Combina letras y números en la contraseña.';
        }
        return null;
    }

    public static function inicio(string $rol): string
    {
        return $rol === 'cliente' ? '/banca' : '/panel';
    }
}
