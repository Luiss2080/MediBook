<?php
declare(strict_types=1);

namespace MediBook\Http;

use MediBook\Core\Db;
use MediBook\Core\Dinero;

/** Datos de navegación de la web pública: los usan la cabecera, el cajón móvil y el pie. */
final class Menu
{
    /** @return list<array{id:string,titulo:string,icono:string,items:list<array{t:string,d:string,i:string,u:string}>}> */
    public static function grupos(): array
    {
        $esp = array_map(fn ($e) => ['t' => $e['nombre'], 'd' => $e['descripcion'] !== '' ? $e['descripcion'] : 'Consulta con especialista', 'i' => $e['icono'], 'u' => '/?esp=' . $e['id'] . '#buscar', 'x' => Dinero::fmt((float) $e['precio']) . ' · ' . (int) $e['duracion_min'] . ' min'],
            Db::filas('SELECT id, nombre, descripcion, icono, precio, duracion_min FROM especialidades WHERE activa = 1 ORDER BY nombre'));
        return [
            ['id' => 'especialidades', 'titulo' => 'Especialidades', 'icono' => 'stethoscope', 'items' => $esp],
            ['id' => 'reservar', 'titulo' => 'Reservar', 'icono' => 'calendar-plus', 'items' => [
                ['t' => 'Arma tu chequeo', 'd' => 'Junta consultas y paga menos', 'i' => 'list-checks', 'u' => '/#chequeo'],
                ['t' => 'Buscar horario libre', 'd' => 'Elige doctor y toma tu boleto', 'i' => 'search', 'u' => '/#buscar'],
                ['t' => 'Crear cuenta de paciente', 'd' => 'Reserva y guarda tu historial', 'i' => 'user-round-plus', 'u' => '/registro'],
                ['t' => 'Ingresar a mi panel', 'd' => 'Tus citas, pagos y recetas', 'i' => 'log-in', 'u' => '/ingresar'],
            ]],
            ['id' => 'turno', 'titulo' => 'Tu turno', 'icono' => 'ticket', 'items' => [
                ['t' => 'Seguir mi turno', 'd' => 'Con tu código y tu cédula', 'i' => 'ticket', 'u' => '/turno'],
                ['t' => 'Cambiar o cancelar', 'd' => 'Hasta 4 horas antes de la cita', 'i' => 'calendar-clock', 'u' => '/ingresar'],
                ['t' => 'Preguntas frecuentes', 'd' => 'Pagos, horarios y reglas', 'i' => 'circle-help', 'u' => '/#preguntas'],
            ]],
            ['id' => 'clinica', 'titulo' => 'La clínica', 'icono' => 'hospital', 'items' => [
                ['t' => 'Equipo médico', 'd' => 'Doctores y sus consultorios', 'i' => 'users-round', 'u' => '/#doctores'],
                ['t' => 'Sedes y horarios', 'd' => 'Equipetrol y Urbarí (ejemplo)', 'i' => 'map-pin', 'u' => '/#contacto'],
                ['t' => 'Privacidad', 'd' => 'Cómo cuidamos tus datos', 'i' => 'shield-check', 'u' => '/privacidad'],
            ]],
        ];
    }
}
