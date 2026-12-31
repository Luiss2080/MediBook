<?php
declare(strict_types=1);

namespace MediBook\Panel;

use MediBook\Core\Dinero;
use MediBook\Core\Ui;
use MediBook\Core\Util;

/** Convierte valores crudos en etiquetas legibles: nunca códigos internos, «N/A» ni fechas sin formato. */
final class Presentar
{
    private const DIAS = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo'];
    private const ROLES = ['admin' => 'Administración', 'recepcion' => 'Recepción', 'doctor' => 'Doctor', 'paciente' => 'Paciente'];
    private const METODOS = ['efectivo' => 'Efectivo', 'qr' => 'QR simulado', 'tarjeta' => 'Tarjeta simulada'];
    private const ACCIONES = ['ingreso' => 'Ingreso', 'ingreso_fallido' => 'Ingreso fallido', 'salida' => 'Cierre de sesión', 'reservar' => 'Reserva', 'reprogramar' => 'Reprogramación', 'cancelar' => 'Cancelación', 'estado' => 'Cambio de estado', 'cobro' => 'Cobro', 'consulta' => 'Consulta', 'crear' => 'Alta', 'editar' => 'Cambio', 'borrar' => 'Baja', 'ajustes' => 'Ajustes', 'registro' => 'Registro'];
    private const ENTIDADES = ['usuario' => 'Usuario', 'cita' => 'Cita', 'cobro' => 'Cobro', 'consulta' => 'Historial', 'paciente' => 'Paciente', 'doctor' => 'Doctor', 'especialidad' => 'Especialidad', 'disponibilidad' => 'Disponibilidad', 'ajuste' => 'Ajuste'];
    private const CANALES = ['web' => 'Web', 'recepcion' => 'Recepción', 'telefono' => 'Teléfono'];

    public static function dia(int $n): string
    {
        return self::DIAS[$n] ?? '';
    }

    public static function roles(): array
    {
        return self::ROLES;
    }

    /** Texto plano para modales, exportaciones y confirmaciones. */
    public static function texto(string $tipo, mixed $v): string
    {
        if ($v === null || $v === '') {
            return 'Sin dato';
        }
        return match ($tipo) {
            'bs' => Dinero::fmt($v),
            'fecha' => Util::fecha((string) $v),
            'fechahora' => Util::fecha((string) $v, true),
            'hora' => substr((string) $v, 0, 5),
            'estado' => Ui::ESTADOS[(string) $v][0] ?? ucfirst(str_replace('_', ' ', (string) $v)),
            'sino' => (int) $v === 1 ? 'Sí' : 'No',
            'dia' => self::DIAS[(int) $v] ?? '',
            'rol' => self::ROLES[(string) $v] ?? (string) $v,
            'metodo' => self::METODOS[(string) $v] ?? (string) $v,
            'canal' => self::CANALES[(string) $v] ?? (string) $v,
            'sexo' => $v === 'f' ? 'Femenino' : 'Masculino',
            'min' => $v . ' min',
            'edad' => $v . ' años',
            'accion' => self::ACCIONES[(string) $v] ?? ucfirst(str_replace('_', ' ', (string) $v)),
            'entidad' => self::ENTIDADES[(string) $v] ?? ucfirst((string) $v),
            default => (string) $v,
        };
    }

    /** HTML de una celda de tabla. */
    public static function celda(array $col, array $fila): string
    {
        $v = $fila[$col['k']] ?? null;
        $t = $col['t'] ?? 'texto';
        $txt = self::texto($t, $v);
        return match ($t) {
            'avatar' => '<span class="mx-auto flex w-full max-w-[10.5rem] items-center gap-2 text-left"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-ciruela-500 to-ciruela-800 text-xs font-extrabold text-white">'
                . e(Util::iniciales((string) $v)) . '</span><span class="min-w-0"><span class="block truncate font-bold">' . e($txt) . '</span>'
                . (isset($col['sub']) ? '<span class="block truncate text-xs text-slate-600">' . e(self::texto('texto', $fila[$col['sub']] ?? null)) . '</span>' : '') . '</span></span>',
            'estado' => Ui::estado((string) $v),
            'bs' => '<span class="monto font-bold">' . e($txt) . '</span>',
            'sino' => Ui::chip($txt, (int) $v === 1 ? 'jade' : 'gris'),
            'rol' => Ui::chip($txt, 'ciruela'),
            'accion' => Ui::chip($txt, 'mostaza'),
            'metodo' => $v ? Ui::chip($txt, 'ciruela') : '<span class="text-slate-500">Sin pagar</span>',
            'fechahora' => '<span class="whitespace-nowrap">' . e($txt) . '</span>',
            'fecha', 'hora', 'dia' => '<span class="whitespace-nowrap">' . e($txt) . '</span>',
            default => '<span class="block max-w-[9rem] truncate" title="' . e($txt) . '">' . e($txt) . '</span>',
        };
    }
}
