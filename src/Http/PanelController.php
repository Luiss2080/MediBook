<?php
declare(strict_types=1);

namespace MediBook\Http;

use MediBook\Core\Db;
use MediBook\Core\Peticion;
use MediBook\Core\ReglaNegocio;
use MediBook\Core\Respuesta;
use MediBook\Core\Ui;
use MediBook\Panel\Crud;
use MediBook\Panel\Listado;
use MediBook\Panel\Presentar;
use MediBook\Panel\Registro;
use MediBook\Services\Auditoria;

/** Controlador genérico de los módulos: lista, exporta, guarda, borra y ejecuta acciones por fila. */
final class PanelController extends Base
{
    private static function modulo(Peticion $p, string $letra): array|Respuesta
    {
        $mod = Registro::obtener($p->param('modulo'));
        $u = self::usuario();
        if (!$mod) {
            return self::error(404, 'No encontramos esa sección', 'Revisa la dirección o vuelve al panel.');
        }
        if (!Registro::puede($mod, $u['rol'], $letra)) {
            return self::error(403, 'No tienes permiso para esto', 'Tu rol no puede usar esta sección.');
        }
        return $mod;
    }

    public static function lista(Peticion $p): Respuesta
    {
        $mod = self::modulo($p, 'v');
        if ($mod instanceof Respuesta) {
            return $mod;
        }
        $u = self::usuario();
        $res = Listado::consultar($mod, $u, $p->consulta);
        $cifras = [];
        $total = Listado::cifra($mod, $u, 'COUNT(*)');
        foreach ($mod['cifras'] as [$et, $ic, $tono, $expr, $cond, $txt, $fmt, $anillo]) {
            $v = Listado::cifra($mod, $u, $expr, $cond);
            $c = ['etq' => $et, 'icono' => $ic, 'tono' => $tono, 'txt' => $txt, 'valor' => $fmt === 'bs' ? bs($v) : number_format($v, 0, ',', '.')];
            if ($anillo) {
                $c['pct'] = Ui::pct($v, $total);
                $c['pill'] = number_format($v, 0, ',', '.') . ' de ' . number_format($total, 0, ',', '.');
            } else {
                $c['pill'] = 'Al día de hoy';
            }
            $cifras[] = $c;
        }
        return self::panel('panel/lista', $mod['titulo'], '/panel/' . $mod['slug'], compact('mod', 'res', 'cifras'), ['/assets/js/panel.js']);
    }

    public static function exportar(Peticion $p): Respuesta
    {
        $mod = self::modulo($p, 'v');
        if ($mod instanceof Respuesta) {
            return $mod;
        }
        $res = Listado::consultar($mod, self::usuario(), $p->consulta, true);
        $seguro = fn (string $s) => preg_match('/^[=+\-@\t\r]/', $s) ? "'" . $s : $s;
        $f = fopen('php://temp', 'w+');
        fwrite($f, "\xEF\xBB\xBF");
        fputcsv($f, array_map(fn ($c) => $c['l'], $mod['columnas']), ';');
        foreach ($res['filas'] as $fila) {
            fputcsv($f, array_map(fn ($c) => $seguro(Presentar::texto($c['t'], $fila[$c['k']] ?? null)), $mod['columnas']), ';');
        }
        rewind($f);
        return Respuesta::descarga((string) stream_get_contents($f), 'medibook-' . $mod['slug'] . '-' . date('Y-m-d') . '.csv', 'text/csv; charset=utf-8');
    }

    public static function guardar(Peticion $p): Respuesta
    {
        $id = $p->entero('id');
        $mod = self::modulo($p, $id ? 'e' : 'c');
        if ($mod instanceof Respuesta) {
            return $mod;
        }
        $u = self::usuario();
        $actual = $id ? Listado::una($mod, $u, $id) : null;
        if ($id && !$actual) {
            return self::error(404, 'No encontramos ese registro', 'Puede que ya no exista o que no sea tuyo.');
        }
        try {
            $d = Crud::validar($mod, $p->cuerpo, $u['rol'], $actual === null);
            $nuevoId = $mod['guardar']($d, $actual, $u, $p->cuerpo);
            if (!in_array($mod['slug'], ['citas', 'consultas', 'cobros'], true)) {
                Auditoria::registrar($actual ? 'editar' : 'crear', $mod['slug'], (string) $nuevoId, ($actual ? 'Cambio en ' : 'Alta de ') . $mod['singular'], (int) $u['id']);
            }
        } catch (ReglaNegocio $e) {
            return self::volver('/panel/' . $mod['slug'], 'error', $e->getMessage());
        }
        return self::volver('/panel/' . $mod['slug'], 'ok', ($id ? 'Cambios guardados.' : 'Se creó correctamente.'));
    }

    public static function borrar(Peticion $p): Respuesta
    {
        $mod = self::modulo($p, 'b');
        if ($mod instanceof Respuesta) {
            return $mod;
        }
        $u = self::usuario();
        $fila = Listado::una($mod, $u, (int) $p->param('id'));
        if (!$fila) {
            return self::error(404, 'No encontramos ese registro', 'Puede que ya no exista o que no sea tuyo.');
        }
        try {
            $mod['borrar']($fila, $u);
            if (!in_array($mod['slug'], ['citas', 'notificaciones'], true)) {
                Auditoria::registrar('borrar', $mod['slug'], (string) $p->param('id'), 'Baja de ' . $mod['singular'], (int) $u['id']);
            }
        } catch (ReglaNegocio $e) {
            return self::volver('/panel/' . $mod['slug'], 'error', $e->getMessage());
        }
        return self::volver('/panel/' . $mod['slug'], 'ok', $mod['slug'] === 'citas' ? 'La cita quedó cancelada.' : 'Se borró correctamente.');
    }

    /** Siguiente paso de una cita (confirmar, llegó a sala, atendida). */
    public static function estado(Peticion $p): Respuesta
    {
        $u = self::usuario();
        $mod = Registro::obtener('citas');
        $fila = Listado::una($mod, $u, (int) $p->param('id'));
        if (!$fila || !in_array($u['rol'], $mod['siguiente']['roles'], true)) {
            return self::error(404, 'No encontramos esa cita', 'Puede que ya no exista o que no sea tuya.');
        }
        try {
            \MediBook\Services\Citas::cambiarEstado((int) $fila['id'], $p->texto('estado'), (int) $u['id']);
        } catch (ReglaNegocio $e) {
            return self::volver('/panel/citas', 'error', $e->getMessage());
        }
        return self::volver('/panel/citas', 'ok', 'La cita avanzó de estado.');
    }

    /** Pago simulado del paciente. */
    public static function pagar(Peticion $p): Respuesta
    {
        $u = self::usuario();
        $mod = Registro::obtener('cobros');
        $fila = Listado::una($mod, $u, (int) $p->param('id'));
        if (!$fila || $u['rol'] !== 'paciente') {
            return self::error(404, 'No encontramos ese cobro', 'Puede que ya no exista o que no sea tuyo.');
        }
        try {
            $mod['pagar']($fila, $u);
        } catch (ReglaNegocio $e) {
            return self::volver('/panel/cobros', 'error', $e->getMessage());
        }
        return self::volver('/panel/cobros', 'ok', 'Pago simulado registrado. No se cobró dinero real.');
    }

    public static function leerAvisos(Peticion $p): Respuesta
    {
        Db::ejecutar('UPDATE notificaciones SET leida = 1 WHERE usuario_id = ?', [self::usuario()['id']]);
        return self::volver('/panel/notificaciones', 'ok', 'Todos tus avisos quedaron como leídos.');
    }
}
