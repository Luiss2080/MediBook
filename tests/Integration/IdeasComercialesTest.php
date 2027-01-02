<?php
declare(strict_types=1);

namespace Tests\Integration;

use MediBook\Core\Db;
use MediBook\Core\ReglaNegocio;
use MediBook\Services\Chequeo;
use MediBook\Services\Citas;
use MediBook\Services\ListaEspera;
use PHPUnit\Framework\TestCase;
use Tests\Support\Sesion;

final class IdeasComercialesTest extends TestCase
{
    /** Cita futura más lejana de un doctor, de un paciente con cuenta. */
    private function citaConCuenta(): array
    {
        return Db::fila("SELECT c.* , p.usuario_id FROM citas c JOIN pacientes p ON p.id = c.paciente_id WHERE p.usuario_id IS NOT NULL AND c.estado IN ('pendiente','confirmada') AND c.inicio > NOW() ORDER BY c.inicio DESC LIMIT 1")
            ?? $this->fail('La semilla no dejó citas futuras de pacientes con cuenta');
    }

    public function testElChequeoSumaPreciosRealesYDescuentaPorCombinar(): void
    {
        $esp = Db::filas('SELECT id, precio FROM especialidades WHERE activa = 1 ORDER BY id LIMIT 3');
        $ids = array_map('intval', array_column($esp, 'id'));
        $suma = (float) array_sum(array_column($esp, 'precio'));
        $r = Chequeo::cotizar([...$ids, $ids[0], 99999, -1]);
        $this->assertCount(3, $r['items']);
        $this->assertSame(10, $r['pct']);
        $this->assertEqualsWithDelta($suma * 0.9, $r['total'], 0.01);
        $this->assertSame(5, Chequeo::cotizar(array_slice($ids, 0, 2))['pct']);
        $this->assertSame(0, Chequeo::cotizar([$ids[0]])['pct']);
        $this->assertEqualsWithDelta(0.0, Chequeo::cotizar([])['total'], 0.001);
    }

    public function testElApiDelChequeoResponde(): void
    {
        $_SESSION = [];
        $id = (int) Db::valor('SELECT id FROM especialidades WHERE activa = 1 LIMIT 1');
        $r = Sesion::pedir('GET', '/api/chequeo', [], ['ids' => (string) $id]);
        $this->assertSame(200, $r->estado);
        $this->assertCount(1, json_decode($r->cuerpo, true)['items']);
        $this->assertStringContainsString('Arma tu chequeo', Sesion::pedir('GET', '/')->cuerpo);
    }

    public function testAlLiberarseUnHorarioAnteriorSeAvisaAQuienEspera(): void
    {
        $c = $this->citaConCuenta();
        Db::ejecutar('DELETE FROM lista_espera');
        $this->assertTrue(ListaEspera::alternar((int) $c['id'], (int) $c['paciente_id']));
        $antes = (int) Db::valor('SELECT COUNT(*) FROM notificaciones WHERE usuario_id = ?', [$c['usuario_id']]);
        $hueco = date('Y-m-d H:i:s', max(time() + 3600, strtotime($c['inicio']) - 3600));
        $this->assertSame(1, ListaEspera::huecoLibre((int) $c['doctor_id'], $hueco));
        $this->assertSame($antes + 1, (int) Db::valor('SELECT COUNT(*) FROM notificaciones WHERE usuario_id = ?', [$c['usuario_id']]));
        $this->assertSame(0, ListaEspera::huecoLibre((int) $c['doctor_id'], date('Y-m-d H:i:s', strtotime($c['inicio']) + 86400)), 'Un hueco posterior no interesa');
        $this->assertFalse(ListaEspera::alternar((int) $c['id'], (int) $c['paciente_id']), 'Tocar otra vez quita el aviso');
    }

    public function testCancelarUnaCitaAnteriorDisparaElAviso(): void
    {
        $c = $this->citaConCuenta();
        Db::ejecutar('DELETE FROM lista_espera');
        ListaEspera::alternar((int) $c['id'], (int) $c['paciente_id']);
        $otra = Db::valor("SELECT id FROM citas WHERE doctor_id = ? AND id <> ? AND estado IN ('pendiente','confirmada') AND inicio > NOW() AND inicio < ? ORDER BY inicio LIMIT 1", [$c['doctor_id'], $c['id'], $c['inicio']]);
        $this->assertNotNull($otra);
        Citas::cancelar((int) $otra);
        $this->assertNotNull(Db::valor('SELECT avisada FROM lista_espera WHERE cita_id = ?', [$c['id']]));
    }

    public function testUnPacienteNoPuedeAnotarLaCitaDeOtro(): void
    {
        $c = $this->citaConCuenta();
        $this->expectException(ReglaNegocio::class);
        ListaEspera::alternar((int) $c['id'], (int) $c['paciente_id'] + 1000);
    }

    public function testLaRutaDeEsperaEsSoloParaElPacienteDueno(): void
    {
        Sesion::como('admin');
        $c = $this->citaConCuenta();
        $this->assertSame(403, Sesion::pedir('POST', "/panel/citas/{$c['id']}/espera")->estado);
    }
}
