<?php
declare(strict_types=1);

namespace Tests\Integration;

use MediBook\Core\Db;
use PHPUnit\Framework\TestCase;
use Tests\Support\Sesion;

/** Altas, cambios y bajas reales de administración, con auditoría. */
final class CrudTest extends TestCase
{
    public function testAdministracionCreaEditaYBorraUnaEspecialidad(): void
    {
        Sesion::como('admin');
        $r = Sesion::pedir('POST', '/panel/especialidades/guardar', ['nombre' => 'Nutrición de prueba', 'icono' => 'smile', 'duracion_min' => '30', 'precio' => '140', 'activa' => '1', 'descripcion' => 'Plan de alimentación.']);
        $this->assertSame(302, $r->estado);
        $id = (int) Db::valor("SELECT id FROM especialidades WHERE nombre = 'Nutrición de prueba'");
        $this->assertGreaterThan(0, $id);
        Sesion::pedir('POST', '/panel/especialidades/guardar', ['id' => $id, 'nombre' => 'Nutrición de prueba', 'icono' => 'smile', 'duracion_min' => '45', 'precio' => '160', 'activa' => '1', 'descripcion' => 'Plan.']);
        $this->assertSame(45, (int) Db::valor('SELECT duracion_min FROM especialidades WHERE id = ?', [$id]));
        Sesion::pedir('POST', "/panel/especialidades/$id/borrar");
        $this->assertSame(0, (int) Db::valor('SELECT COUNT(*) FROM especialidades WHERE id = ?', [$id]));
        $this->assertGreaterThan(0, (int) Db::valor("SELECT COUNT(*) FROM auditoria WHERE entidad = 'especialidades'"));
    }

    public function testNoSePuedeBorrarUnPacienteConCitas(): void
    {
        Sesion::como('admin');
        $id = (int) Db::valor('SELECT paciente_id FROM citas LIMIT 1');
        Sesion::pedir('POST', "/panel/pacientes/$id/borrar");
        $this->assertSame(1, (int) Db::valor('SELECT COUNT(*) FROM pacientes WHERE id = ?', [$id]));
    }

    public function testValidaCamposObligatoriosYUnicidadDeCedula(): void
    {
        Sesion::como('recepcion');
        $ci = Db::valor('SELECT ci FROM pacientes LIMIT 1');
        $antes = (int) Db::valor('SELECT COUNT(*) FROM pacientes');
        Sesion::pedir('POST', '/panel/pacientes/guardar', ['nombres' => 'Ana', 'apellidos' => 'Prueba', 'ci' => $ci, 'nacimiento' => '1990-02-02', 'sexo' => 'f', 'telefono' => '+591 70001234']);
        Sesion::pedir('POST', '/panel/pacientes/guardar', ['nombres' => '', 'apellidos' => 'Prueba']);
        $this->assertSame($antes, (int) Db::valor('SELECT COUNT(*) FROM pacientes'));
    }

    public function testElPacientePagaSuCobroDeFormaSimulada(): void
    {
        $u = Sesion::como('paciente');
        $pid = (int) Db::valor('SELECT id FROM pacientes WHERE usuario_id = ?', [$u['id']]);
        $cob = (int) Db::valor("SELECT co.id FROM cobros co JOIN citas c ON c.id = co.cita_id WHERE co.paciente_id = ? AND co.estado = 'pendiente' AND c.estado IN ('pendiente','confirmada') LIMIT 1", [$pid]);
        if (!$cob) {
            $this->markTestSkipped('El paciente de ejemplo no tiene cobros pendientes.');
        }
        Sesion::pedir('POST', "/panel/cobros/$cob/pagar");
        $this->assertSame('pagado', Db::valor('SELECT estado FROM cobros WHERE id = ?', [$cob]));
        $this->assertStringStartsWith('SIM-', (string) Db::valor('SELECT referencia FROM cobros WHERE id = ?', [$cob]));
    }

    public function testElPacienteNoPuedePagarElCobroDeOtro(): void
    {
        $u = Sesion::como('paciente');
        $pid = (int) Db::valor('SELECT id FROM pacientes WHERE usuario_id = ?', [$u['id']]);
        $otro = (int) Db::valor("SELECT id FROM cobros WHERE paciente_id <> ? AND estado = 'pendiente' LIMIT 1", [$pid]);
        $this->assertSame(404, Sesion::pedir('POST', "/panel/cobros/$otro/pagar")->estado);
        $this->assertSame('pendiente', Db::valor('SELECT estado FROM cobros WHERE id = ?', [$otro]));
    }
}
