<?php
declare(strict_types=1);

namespace MediBook\Http;

use MediBook\Core\Peticion;
use MediBook\Core\Respuesta;
use MediBook\Panel\Listado;
use MediBook\Panel\Registro;
use MediBook\Services\Resumen;
use MediBook\Services\Tendencias;

/** Pantalla de inicio del panel, distinta para cada rol. */
final class InicioController extends Base
{
    public static function resumen(Peticion $p): Respuesta
    {
        $u = self::usuario();
        $mod = Registro::obtener('citas');
        $q = $u['rol'] === 'paciente'
            ? ['desde' => date('Y-m-d'), 'orden' => 'inicio', 'dir' => 'asc', 'por' => 20]
            : ['desde' => date('Y-m-d'), 'hasta' => date('Y-m-d'), 'orden' => 'inicio', 'dir' => 'asc', 'por' => 50];
        $citas = array_values(array_filter(Listado::consultar($mod, $u, $q)['filas'], fn ($c) => !in_array($c['estado'], ['cancelada', 'no_asistio'], true)));
        $proximo = null;
        if (!$citas && $u['rol'] !== 'paciente' && ($proximo = Tendencias::proximoDia($u))) {
            $q = ['desde' => $proximo, 'hasta' => date('Y-m-d', strtotime($proximo . ' +14 days'))] + $q;
            $citas = array_values(array_filter(Listado::consultar($mod, $u, $q)['filas'], fn ($c) => in_array($c['estado'], ['pendiente', 'confirmada'], true)));
        }
        $cifras = Resumen::cifras($u);
        if ($u['rol'] !== 'paciente') {
            $cifras[0]['serie'] = Tendencias::ultimos($u);
            unset($cifras[0]['pct']);
        }
        return self::panel('panel/resumen', 'Inicio', '/panel', [
            'cifras' => $cifras, 'semana' => Resumen::semana($u), 'citas' => array_slice($citas, 0, 8),
            'reparto' => Tendencias::porEspecialidad($u), 'proximo' => $proximo,
        ]);
    }
}
