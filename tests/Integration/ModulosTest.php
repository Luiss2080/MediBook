<?php
declare(strict_types=1);

namespace Tests\Integration;

use MediBook\Core\Db;
use MediBook\Panel\Listado;
use MediBook\Panel\Presentar;
use MediBook\Panel\Registro;
use MediBook\Panel\Tabla;
use MediBook\Services\Resumen;
use PHPUnit\Framework\TestCase;
use Tests\Support\Sesion;

final class ModulosTest extends TestCase
{
    public function testTodosLosModulosListanOrdenanYFiltranSinErrores(): void
    {
        $u = Sesion::como('admin');
        foreach (Registro::todos() as $slug => $mod) {
            $this->assertNotEmpty($mod['columnas'], $slug);
            foreach ($mod['columnas'] as $c) {
                $res = Listado::consultar($mod, $u, ['orden' => $c['k'], 'dir' => 'desc']);
                $this->assertIsArray($res['filas'], "$slug orden {$c['k']}");
            }
            foreach (array_keys($mod['tabs']['valores'] ?? []) as $t) {
                Listado::consultar($mod, $u, ['tab' => (string) $t]);
            }
            foreach ($mod['filtros'] ?? [] as $f) {
                foreach (array_slice(array_keys($f['opciones']()), 0, 2) as $v) {
                    Listado::consultar($mod, $u, ['f_' . $f['n'] => (string) $v]);
                }
            }
            $res = Listado::consultar($mod, $u, ['q' => 'a', 'desde' => '2020-01-01', 'hasta' => '2030-01-01']);
            foreach (array_slice($res['filas'], 0, 3) as $fila) {
                $d = Tabla::datos($mod, $fila);
                $this->assertNotSame('', $d['titulo'], "$slug título del modal");
                foreach (array_merge($d['panel'], $d['detalle']) as $x) {
                    $this->assertNotSame('N/A', $x['v']);
                }
            }
            foreach ($mod['cifras'] as [, , , $expr, $cond]) {
                $this->assertIsFloat(Listado::cifra($mod, $u, $expr, $cond), $slug);
            }
        }
    }

    public function testLosBotonesQueConfirmanEnvianSuFormulario(): void
    {
        $u = Sesion::como('admin');
        $mod = Registro::obtener('usuarios');
        $html = Tabla::render($mod, Listado::consultar($mod, $u, []), $u, '/panel/usuarios');
        preg_match_all('#<form[^>]+data-confirmar.*?<button ([^>]*)>#s', $html, $m);
        $this->assertNotEmpty($m[1]);
        foreach ($m[1] as $attrs) {
            $this->assertSame(1, substr_count($attrs, 'type='), $attrs);
            $this->assertStringContainsString('type="submit"', $attrs);
        }
    }

    public function testElOrdenEsRealSobreToda_laLista(): void
    {
        $u = Sesion::como('admin');
        $mod = Registro::obtener('cobros');
        $asc = Listado::consultar($mod, $u, ['orden' => 'monto', 'dir' => 'asc', 'por' => 10]);
        $desc = Listado::consultar($mod, $u, ['orden' => 'monto', 'dir' => 'desc', 'por' => 10]);
        $this->assertSame((float) Db::valor('SELECT MIN(monto) FROM cobros'), (float) $asc['filas'][0]['monto']);
        $this->assertSame((float) Db::valor('SELECT MAX(monto) FROM cobros'), (float) $desc['filas'][0]['monto']);
    }

    public function testLaSumaDeLasPestanasCoincideConElTotal(): void
    {
        $u = Sesion::como('admin');
        foreach (['citas', 'cobros', 'pacientes', 'usuarios'] as $slug) {
            $res = Listado::consultar(Registro::obtener($slug), $u, []);
            $suma = array_sum(array_map(fn ($t, $k) => $k === 'todas' ? 0 : $t[2], $res['tabs'], array_keys($res['tabs'])));
            $this->assertSame($res['total'], $suma, "$slug");
            $this->assertSame($res['total'], $res['tabs']['todas'][2]);
        }
    }

    public function testLasCifrasDelInicioCoincidenConLasListas(): void
    {
        $u = Sesion::como('admin');
        $cifras = Resumen::cifras($u);
        $hoy = Listado::consultar(Registro::obtener('citas'), $u, ['desde' => date('Y-m-d'), 'hasta' => date('Y-m-d')], true);
        $vigentes = count(array_filter($hoy['filas'], fn ($c) => $c['estado'] !== 'cancelada'));
        $this->assertSame((string) $vigentes, $cifras[0]['valor']);
    }

    public function testNingunHechoOcurridoTieneFechaFutura(): void
    {
        $this->assertSame(0, (int) Db::valor("SELECT COUNT(*) FROM citas WHERE estado IN ('atendida','en_sala') AND inicio > NOW()"));
        $this->assertSame(0, (int) Db::valor('SELECT COUNT(*) FROM cobros WHERE pagado_en > NOW()'));
        $this->assertSame(0, (int) Db::valor('SELECT COUNT(*) FROM consultas WHERE creada > NOW()'));
        $this->assertSame(0, (int) Db::valor('SELECT COUNT(*) FROM citas WHERE creada > NOW()'));
    }

    public function testElDineroNuncaSeParteYNoHayCodigosInternos(): void
    {
        $this->assertSame("Bs\u{00A0}1.250,50", \MediBook\Core\Dinero::fmt(1250.5));
        $this->assertSame('No asistió', Presentar::texto('estado', 'no_asistio'));
        $this->assertSame('QR simulado', Presentar::texto('metodo', 'qr'));
        $this->assertSame('Sábado', Presentar::dia(6));
    }

    public function testLosPacientesDeEjemploTienenTelefonoDeEjemplo(): void
    {
        $this->assertSame(0, (int) Db::valor("SELECT COUNT(*) FROM pacientes WHERE telefono NOT LIKE '+591 7000%'"));
    }
}
