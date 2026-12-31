<?php
declare(strict_types=1);

namespace MediBook\Http;

use MediBook\Core\Auth;
use MediBook\Core\Db;
use MediBook\Core\Peticion;
use MediBook\Core\Respuesta;
use MediBook\Core\Sesion;
use MediBook\Core\Vista;
use MediBook\Services\Auditoria;
use MediBook\Services\Notificaciones;

/** Ingreso, salida y registro de pacientes. */
final class AuthController extends Base
{
    public static function formIngreso(Peticion $p): Respuesta
    {
        if (Auth::usuario()) {
            return Respuesta::redirigir('/panel');
        }
        return Vista::render('auth/ingresar', ['titulo' => 'Ingresar', 'error' => null, 'email' => ''], 'auth');
    }

    public static function ingresar(Peticion $p): Respuesta
    {
        $r = Auth::intentar($p->texto('email'), (string) $p->dato('clave', ''), $p->ip());
        if (!$r['ok']) {
            return Vista::render('auth/ingresar', ['titulo' => 'Ingresar', 'error' => $r['error'], 'email' => $p->texto('email')], 'auth')->conEstado(401);
        }
        return Respuesta::redirigir('/panel');
    }

    public static function salir(Peticion $p): Respuesta
    {
        Auth::salir();
        return Respuesta::redirigir('/');
    }

    public static function formRegistro(Peticion $p): Respuesta
    {
        return Vista::render('auth/registro', ['titulo' => 'Crear cuenta', 'error' => null, 'v' => []], 'auth');
    }

    public static function registrar(Peticion $p): Respuesta
    {
        $v = array_map(fn ($k) => $p->texto($k), array_combine(['nombres', 'apellidos', 'ci', 'nacimiento', 'sexo', 'telefono', 'email', 'clave'], ['nombres', 'apellidos', 'ci', 'nacimiento', 'sexo', 'telefono', 'email', 'clave']));
        $error = null;
        $v['email'] = mb_strtolower($v['email']);
        if (in_array('', [$v['nombres'], $v['apellidos'], $v['ci'], $v['nacimiento'], $v['telefono'], $v['email']], true) || !in_array($v['sexo'], ['f', 'm'], true)) {
            $error = 'Completa todos los campos.';
        } elseif (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
            $error = 'Escribe un correo válido.';
        } elseif (!strtotime($v['nacimiento']) || $v['nacimiento'] > date('Y-m-d')) {
            $error = 'Revisa tu fecha de nacimiento.';
        } elseif ($e = Auth::claveSegura($v['clave'])) {
            $error = $e;
        } elseif (Db::valor('SELECT COUNT(*) FROM usuarios WHERE email = ?', [$v['email']])) {
            $error = 'Ya existe una cuenta con ese correo.';
        } elseif (Db::valor('SELECT COUNT(*) FROM pacientes WHERE ci = ?', [$v['ci']])) {
            $error = 'Esa cédula ya tiene una ficha. Pide ayuda a recepción para vincularla.';
        }
        if ($error) {
            return Vista::render('auth/registro', ['titulo' => 'Crear cuenta', 'error' => $error, 'v' => $v], 'auth')->conEstado(422);
        }
        $uid = Db::transaccion(function () use ($v): int {
            $uid = Db::insertar('INSERT INTO usuarios (nombre, email, password_hash, rol, telefono) VALUES (?,?,?,?,?)', [$v['nombres'] . ' ' . $v['apellidos'], $v['email'], password_hash($v['clave'], PASSWORD_BCRYPT), 'paciente', $v['telefono']]);
            Db::ejecutar('INSERT INTO pacientes (usuario_id, nombres, apellidos, ci, nacimiento, sexo, telefono, email) VALUES (?,?,?,?,?,?,?,?)', [$uid, $v['nombres'], $v['apellidos'], $v['ci'], $v['nacimiento'], $v['sexo'], $v['telefono'], $v['email']]);
            return $uid;
        });
        Auditoria::registrar('registro', 'usuario', (string) $uid, 'Registro de paciente', $uid, $p->ip());
        Notificaciones::enviar($uid, 'sistema', 'Bienvenida a MediBook', 'Tu ficha está lista. Ya puedes reservar tu primera cita.', '/panel/reservar');
        Sesion::regenerar();
        $_SESSION['uid'] = $uid;
        return Respuesta::redirigir('/panel');
    }
}
