<?php
declare(strict_types=1);

namespace MediBook\Panel;

use MediBook\Core\Db;

/** Carga las definiciones de src/Modulos/*.php y decide permisos y menú por rol. */
final class Registro
{
    /** @var array<string,array<string,mixed>>|null */
    private static ?array $mods = null;

    /** @return array<string,array<string,mixed>> */
    public static function todos(): array
    {
        if (self::$mods === null) {
            self::$mods = [];
            foreach (glob(dirname(__DIR__) . '/Modulos/*.php') ?: [] as $f) {
                $m = require $f;
                self::$mods[$m['slug']] = $m;
            }
        }
        return self::$mods;
    }

    public static function obtener(string $slug): ?array
    {
        return self::todos()[$slug] ?? null;
    }

    /** Letras de permiso del rol: v ver, c crear, e editar, b borrar. */
    public static function permiso(array $mod, string $rol): string
    {
        return $mod['permisos'][$rol] ?? '';
    }

    public static function puede(array $mod, string $rol, string $letra): bool
    {
        return str_contains(self::permiso($mod, $rol), $letra);
    }

    /** Id de doctor y de paciente ligados al usuario (para el alcance de cada rol). */
    public static function perfil(array $u): array
    {
        static $c = [];
        return $c[$u['id']] ??= [
            'doctor_id' => $u['rol'] === 'doctor' ? (int) Db::valor('SELECT id FROM doctores WHERE usuario_id = ?', [$u['id']]) : 0,
            'paciente_id' => $u['rol'] === 'paciente' ? (int) Db::valor('SELECT id FROM pacientes WHERE usuario_id = ?', [$u['id']]) : 0,
        ];
    }

    /** @return list<array{titulo:string,sub:string,icono:string,items:list<array{0:string,1:string,2:string,3:?int}>}> */
    public static function menu(array $u): array
    {
        $rol = $u['rol'];
        $n = fn (string $slug): ?int => self::contar($slug, $u);
        $hoy = (int) Db::valor('SELECT COUNT(*) FROM citas c WHERE DATE(c.inicio) = CURDATE() AND c.estado IN (\'pendiente\',\'confirmada\',\'en_sala\')' . self::filtroCitas($u), self::paramsCitas($u));
        $avisos = ['Avisos', '/panel/notificaciones', 'bell', (int) Db::valor('SELECT COUNT(*) FROM notificaciones WHERE usuario_id = ? AND leida = 0', [$u['id']])];
        $g = fn (string $t, string $s, string $i, array $items) => ['titulo' => $t, 'sub' => $s, 'icono' => $i, 'items' => $items];
        return match ($rol) {
            'admin' => [
                $g('Atención', 'Citas y sala de turnos', 'calendar-check', [['Panel', '/panel', 'layout-dashboard', null], ['Citas', '/panel/citas', 'calendar-days', $n('citas')], ['Sala de turnos', '/panel/sala', 'armchair', $hoy], ['Reservar cita', '/panel/reservar', 'calendar-plus', null]]),
                $g('Personas', 'Pacientes y equipo', 'users', [['Pacientes', '/panel/pacientes', 'users-round', $n('pacientes')], ['Doctores', '/panel/doctores', 'stethoscope', $n('doctores')], ['Disponibilidad', '/panel/disponibilidad', 'clock', $n('disponibilidad')], ['Usuarios y roles', '/panel/usuarios', 'user-cog', $n('usuarios')]]),
                $g('Clínica', 'Servicios y caja', 'hospital', [['Especialidades', '/panel/especialidades', 'layers', $n('especialidades')], ['Historial y recetas', '/panel/consultas', 'clipboard-list', $n('consultas')], ['Cobros', '/panel/cobros', 'wallet-cards', $n('cobros')]]),
                $g('Control', 'Cifras y seguridad', 'shield-check', [['Reportes', '/panel/reportes', 'chart-column', null], ['Auditoría', '/panel/auditoria', 'scroll-text', $n('auditoria')], $avisos, ['Ajustes', '/panel/ajustes', 'settings-2', null]]),
            ],
            'recepcion' => [
                $g('Atención', 'Citas y sala de turnos', 'calendar-check', [['Panel', '/panel', 'layout-dashboard', null], ['Citas', '/panel/citas', 'calendar-days', $n('citas')], ['Sala de turnos', '/panel/sala', 'armchair', $hoy], ['Reservar cita', '/panel/reservar', 'calendar-plus', null]]),
                $g('Personas', 'Pacientes y doctores', 'users', [['Pacientes', '/panel/pacientes', 'users-round', $n('pacientes')], ['Doctores', '/panel/doctores', 'stethoscope', $n('doctores')], ['Disponibilidad', '/panel/disponibilidad', 'clock', $n('disponibilidad')]]),
                $g('Caja', 'Cobros simulados', 'wallet-cards', [['Cobros', '/panel/cobros', 'wallet-cards', $n('cobros')], ['Especialidades', '/panel/especialidades', 'layers', $n('especialidades')], $avisos]),
            ],
            'doctor' => [
                $g('Mi consulta', 'Agenda y sala', 'stethoscope', [['Panel', '/panel', 'layout-dashboard', null], ['Mi agenda', '/panel/citas', 'calendar-days', $n('citas')], ['Sala de turnos', '/panel/sala', 'armchair', $hoy], ['Mi disponibilidad', '/panel/disponibilidad', 'clock', $n('disponibilidad')]]),
                $g('Mis pacientes', 'Historial y recetas', 'clipboard-list', [['Pacientes', '/panel/pacientes', 'users-round', $n('pacientes')], ['Historial y recetas', '/panel/consultas', 'clipboard-list', $n('consultas')], $avisos]),
            ],
            default => [
                $g('Mis citas', 'Reserva y seguimiento', 'calendar-check', [['Mi cuaderno', '/panel', 'layout-dashboard', null], ['Reservar cita', '/panel/reservar', 'calendar-plus', null], ['Mis citas', '/panel/citas', 'calendar-days', $n('citas')]]),
                $g('Mi salud', 'Historial y pagos', 'heart-pulse', [['Historial y recetas', '/panel/consultas', 'clipboard-list', $n('consultas')], ['Mis cobros', '/panel/cobros', 'wallet-cards', $n('cobros')], ['Mi ficha', '/panel/pacientes', 'id-card', null], $avisos]),
            ],
        };
    }

    public static function contar(string $slug, array $u): ?int
    {
        $mod = self::obtener($slug);
        if (!$mod || !self::puede($mod, $u['rol'], 'v')) {
            return null;
        }
        [$w, $p] = Listado::alcance($mod, $u);
        return (int) Db::valor('SELECT COUNT(*) FROM ' . $mod['from'] . ' WHERE ' . $w, $p);
    }

    private static function filtroCitas(array $u): string
    {
        return match ($u['rol']) { 'doctor' => ' AND c.doctor_id = ?', 'paciente' => ' AND c.paciente_id = ?', default => '' };
    }

    private static function paramsCitas(array $u): array
    {
        $p = self::perfil($u);
        return match ($u['rol']) { 'doctor' => [$p['doctor_id']], 'paciente' => [$p['paciente_id']], default => [] };
    }
}
