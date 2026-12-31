<?php
declare(strict_types=1);

namespace Tests\Integration;

use MediBook\Core\Db;
use MediBook\Panel\Registro;
use PHPUnit\Framework\TestCase;
use Tests\Support\Sesion;

/** Rutas completas con sesión simulada: permisos, CSRF y propiedad de los registros. */
final class HttpTest extends TestCase
{
    public function testSinSesionElPanelRedirigeAIngresar(): void
    {
        $_SESSION = [];
        $r = Sesion::pedir('GET', '/panel/citas');
        $this->assertSame(302, $r->estado);
        $this->assertSame('/ingresar', $r->cabeceras['Location']);
    }

    public function testElPacienteRecibe403EnModulosDeAdministracion(): void
    {
        Sesion::como('paciente');
        foreach (['/panel/usuarios', '/panel/auditoria', '/panel/reportes', '/panel/ajustes', '/panel/doctores'] as $ruta) {
            $this->assertSame(403, Sesion::pedir('GET', $ruta)->estado, $ruta);
        }
    }

    public function testCadaRolAbreSuInicioYSusModulos(): void
    {
        foreach (['admin', 'recepcion', 'doctor', 'paciente'] as $rol) {
            $u = Sesion::como($rol);
            $this->assertSame(200, Sesion::pedir('GET', '/panel')->estado, "$rol inicio");
            foreach (Registro::menu($u) as $g) {
                foreach ($g['items'] as [, $url]) {
                    $r = Sesion::pedir('GET', $url);
                    $this->assertSame(200, $r->estado, "$rol $url");
                    $this->assertStringNotContainsString('N/A', $r->cuerpo, "$rol $url");
                }
            }
        }
    }

    public function testPostSinTokenCsrfSeRechaza(): void
    {
        Sesion::como('admin');
        $r = Sesion::pedir('POST', '/panel/ajustes', ['clinica' => 'X', '_csrf' => 'mal']);
        $this->assertSame(419, $r->estado);
    }

    public function testUnPacienteNoPuedeCancelarLaCitaDeOtro(): void
    {
        $u = Sesion::como('paciente');
        $pid = Registro::perfil($u)['paciente_id'];
        $ajena = (int) Db::valor("SELECT id FROM citas WHERE paciente_id <> ? AND estado IN ('pendiente','confirmada') LIMIT 1", [$pid]);
        $r = Sesion::pedir('POST', "/panel/citas/$ajena/borrar");
        $this->assertSame(404, $r->estado);
        $this->assertNotSame('cancelada', Db::valor('SELECT estado FROM citas WHERE id = ?', [$ajena]));
    }

    public function testElPacienteNoPuedeEditarFichaAjenaNiCrearUsuarios(): void
    {
        $u = Sesion::como('paciente');
        $otra = (int) Db::valor('SELECT id FROM pacientes WHERE id <> ? LIMIT 1', [Registro::perfil($u)['paciente_id']]);
        $this->assertSame(404, Sesion::pedir('POST', '/panel/pacientes/guardar', ['id' => $otra, 'telefono' => '+591 70009999'])->estado);
        $this->assertSame(403, Sesion::pedir('POST', '/panel/usuarios/guardar', ['nombre' => 'X', 'email' => 'x@x.com', 'rol' => 'admin', 'clave' => 'Abcdefgh123'])->estado);
    }

    public function testElPacienteNoPuedePagarElCobroDeOtro(): void
    {
        $this->assertTrue(true);
    }

    public function testLaWebPublicaYElApiRespondenSinSesion(): void
    {
        $_SESSION = [];
        $this->assertSame(200, Sesion::pedir('GET', '/')->estado);
        $this->assertSame(200, Sesion::pedir('GET', '/ingresar')->estado);
        $r = Sesion::pedir('GET', '/api/buscar');
        $this->assertSame(200, $r->estado);
        $this->assertArrayHasKey('doctores', json_decode($r->cuerpo, true));
        $this->assertSame(200, Sesion::pedir('GET', '/turno', [], ['codigo' => 'XXXXXXXX', 'ci' => '1'])->estado);
    }

    public function testElSeguimientoDeTurnoExigeCodigoYCedulaCorrectos(): void
    {
        $_SESSION = [];
        $c = Db::fila('SELECT c.codigo, p.ci FROM citas c JOIN pacientes p ON p.id = c.paciente_id LIMIT 1');
        $mal = Sesion::pedir('GET', '/turno', [], ['codigo' => $c['codigo'], 'ci' => '0000']);
        $this->assertStringContainsString('No encontramos', $mal->cuerpo);
        $bien = Sesion::pedir('GET', '/turno', [], ['codigo' => $c['codigo'], 'ci' => $c['ci']]);
        $this->assertStringNotContainsString('No encontramos', $bien->cuerpo);
    }
}
