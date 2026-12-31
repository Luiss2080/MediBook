<?php
declare(strict_types=1);

namespace MediBook\Http;

use MediBook\Core\Dinero;
use MediBook\Core\Peticion;
use MediBook\Core\Respuesta;
use MediBook\Panel\Presentar;
use MediBook\Services\Reportes;

/** Reportes del periodo para administración, con descarga en CSV. */
final class ReportesController extends Base
{
    public static function ver(Peticion $p): Respuesta
    {
        return self::panel('panel/reportes', 'Reportes', '/panel/reportes', ['r' => Reportes::periodo($p->entero('dias', 30))]);
    }

    public static function exportar(Peticion $p): Respuesta
    {
        $r = Reportes::periodo($p->entero('dias', 30));
        $f = fopen('php://temp', 'w+');
        fwrite($f, "\xEF\xBB\xBF");
        fputcsv($f, ['Sección', 'Concepto', 'Citas', 'Monto'], ';');
        foreach ($r['estados'] as $x) {
            fputcsv($f, ['Estado', Presentar::texto('estado', $x['estado']), $x['n'], ''], ';');
        }
        foreach ($r['esp'] as $x) {
            fputcsv($f, ['Especialidad', $x['nombre'], $x['n'], Dinero::fmt($x['cobrado'])], ';');
        }
        foreach ($r['docs'] as $x) {
            fputcsv($f, ['Doctor', $x['nombre'], $x['n'], ''], ';');
        }
        rewind($f);
        return Respuesta::descarga((string) stream_get_contents($f), 'medibook-reporte-' . $r['dias'] . 'd-' . date('Y-m-d') . '.csv', 'text/csv; charset=utf-8');
    }
}
