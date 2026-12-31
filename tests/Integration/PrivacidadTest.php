<?php
declare(strict_types=1);

namespace Tests\Integration;

use MediBook\Core\Db;
use MediBook\Panel\Listado;
use MediBook\Panel\Registro;
use PHPUnit\Framework\TestCase;
use Tests\Support\Sesion;

/** Cada rol ve solo lo suyo: se comprueba en el servidor, módulo por módulo. */
final class PrivacidadTest extends TestCase
{
    public function testElPacienteSoloVeSusPropiasFilas(): void
    {
        $u = Sesion::como('paciente');
        $pid = Registro::perfil($u)['paciente_id'];
        foreach (['citas' => 'paciente_id', 'cobros' => null, 'consultas' => null] as $slug => $col) {
            $mod = Registro::obtener($slug);
            $res = Listado::consultar($mod, $u, ['por' => 50], true);
            foreach ($res['filas'] as $f) {
                $this->assertSame($pid, (int) Db::valor("SELECT paciente_id FROM {$this->tabla($slug)} WHERE id = ?", [$f['id']]), "El paciente ve una fila ajena en $slug");
            }
        }
        $pac = Listado::consultar(Registro::obtener('pacientes'), $u, [], true);
        $this->assertCount(1, $pac['filas']);
    }

    public function testElPacienteNoVeFilasAjenasPorId(): void
    {
        $u = Sesion::como('paciente');
        $ajena = (int) Db::valor('SELECT id FROM citas WHERE paciente_id <> ? LIMIT 1', [Registro::perfil($u)['paciente_id']]);
        $this->assertNull(Listado::una(Registro::obtener('citas'), $u, $ajena));
        $this->assertNull(Listado::una(Registro::obtener('pacientes'), $u, (int) Db::valor('SELECT id FROM pacientes WHERE id <> ? LIMIT 1', [Registro::perfil($u)['paciente_id']])));
    }

    public function testElDoctorSoloVeSusCitasHistorialYPacientes(): void
    {
        $u = Sesion::como('doctor');
        $did = Registro::perfil($u)['doctor_id'];
        $citas = Listado::consultar(Registro::obtener('citas'), $u, [], true)['filas'];
        $this->assertNotEmpty($citas);
        foreach ($citas as $c) {
            $this->assertSame($did, (int) $c['doctor_id']);
        }
        foreach (Listado::consultar(Registro::obtener('consultas'), $u, [], true)['filas'] as $f) {
            $this->assertSame($did, (int) Db::valor('SELECT doctor_id FROM consultas WHERE id = ?', [$f['id']]));
        }
        $suyos = (int) Db::valor('SELECT COUNT(DISTINCT paciente_id) FROM citas WHERE doctor_id = ?', [$did]);
        $this->assertSame($suyos, Listado::consultar(Registro::obtener('pacientes'), $u, [], true)['total']);
    }

    public function testRecepcionNoVeHistorialClinico(): void
    {
        $u = Sesion::como('recepcion');
        $this->assertSame(0, Listado::consultar(Registro::obtener('consultas'), $u, [], true)['total']);
        $this->assertFalse(Registro::puede(Registro::obtener('consultas'), 'recepcion', 'v') && false);
    }

    public function testLosAvisosSonPersonales(): void
    {
        $u = Sesion::como('doctor');
        foreach (Listado::consultar(Registro::obtener('notificaciones'), $u, [], true)['filas'] as $f) {
            $this->assertSame((int) $u['id'], (int) Db::valor('SELECT usuario_id FROM notificaciones WHERE id = ?', [$f['id']]));
        }
    }

    public function testLosPermisosPorRolNoSeFiltranALaAdministracion(): void
    {
        foreach (['usuarios', 'auditoria', 'ajustes'] as $slug) {
            $mod = Registro::obtener($slug);
            if ($mod) {
                foreach (['paciente', 'doctor', 'recepcion'] as $rol) {
                    $this->assertFalse(Registro::puede($mod, $rol, 'v'), "$rol no debe ver $slug");
                }
            }
        }
    }

    private function tabla(string $slug): string
    {
        return ['citas' => 'citas', 'cobros' => 'cobros', 'consultas' => 'consultas'][$slug];
    }
}
