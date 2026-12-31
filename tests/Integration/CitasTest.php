<?php
declare(strict_types=1);

namespace Tests\Integration;

use MediBook\Core\Db;
use MediBook\Core\ReglaNegocio;
use MediBook\Services\Agenda;
use MediBook\Services\Citas;
use PHPUnit\Framework\TestCase;

final class CitasTest extends TestCase
{
    /** Primer horario libre de un doctor en los próximos días. @return array{0:int,1:string} */
    private function hueco(int $doctorId, int $desde = 3): array
    {
        for ($i = $desde; $i < 40; $i++) {
            $f = date('Y-m-d', strtotime("+$i days"));
            foreach (Agenda::horarios($doctorId, $f) as $h) {
                if ($h['libre']) {
                    return [$doctorId, "$f {$h['hora']}:00"];
                }
            }
        }
        $this->fail('Sin huecos libres para la prueba');
    }

    private function paciente(int $n): int
    {
        return Db::insertar("INSERT INTO pacientes (nombres, apellidos, ci, nacimiento, sexo, telefono) VALUES ('Prueba', 'Número $n', ?, '1990-01-01', 'f', '+591 70009000')", ['T' . $n . random_int(1000, 9999)]);
    }

    public function testReservarCreaCobroPendienteYAvisos(): void
    {
        [$d, $ini] = $this->hueco(1);
        $id = Citas::reservar($this->paciente(20), $d, $ini, 'Chequeo', 'web');
        $c = Db::fila('SELECT * FROM citas WHERE id = ?', [$id]);
        $this->assertSame('pendiente', $c['estado']);
        $this->assertSame('pendiente', Db::valor('SELECT estado FROM cobros WHERE cita_id = ?', [$id]));
        $this->assertGreaterThan(0, (int) Db::valor("SELECT COUNT(*) FROM notificaciones WHERE titulo = 'Nueva cita reservada'"));
    }

    public function testNoSePuedeDobleReservarElMismoHorario(): void
    {
        [$d, $ini] = $this->hueco(2);
        Citas::reservar($this->paciente(21), $d, $ini, 'Uno', 'web');
        $this->expectException(ReglaNegocio::class);
        Citas::reservar($this->paciente(22), $d, $ini, 'Dos', 'web');
    }

    public function testElHuecoUnicoDeLaBaseImpideDuplicadosAunqueSeSaltenLasReglas(): void
    {
        [$d, $ini] = $this->hueco(3);
        Citas::reservar($this->paciente(10), $d, $ini, 'Uno', 'web');
        $this->expectException(\PDOException::class);
        Db::ejecutar("INSERT INTO citas (codigo, paciente_id, doctor_id, especialidad_id, inicio, fin) VALUES ('ZZZZZZZZ', ?, ?, (SELECT especialidad_id FROM doctores WHERE id = ?), ?, ?)", [$this->paciente(11), $d, $d, $ini, $ini]);
    }

    public function testCancelarLiberaElHorarioYAnulaElCobro(): void
    {
        [$d, $ini] = $this->hueco(4, 5);
        $id = Citas::reservar($this->paciente(12), $d, $ini, 'Cancelar', 'web');
        Citas::cancelar($id);
        $this->assertSame('cancelada', Db::valor('SELECT estado FROM citas WHERE id = ?', [$id]));
        $this->assertSame('anulado', Db::valor('SELECT estado FROM cobros WHERE cita_id = ?', [$id]));
        $this->assertTrue(Agenda::esLibre($d, $ini));
    }

    public function testElPacienteNoPuedeCancelarConMenosDeLasHorasMinimas(): void
    {
        $this->expectException(ReglaNegocio::class);
        $id = (int) Db::valor("SELECT id FROM citas WHERE estado = 'confirmada' AND inicio > NOW() ORDER BY inicio LIMIT 1");
        Db::ejecutar('UPDATE citas SET inicio = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = ?', [$id]);
        Citas::cancelar($id, null, true);
    }

    public function testReprogramarMueveLaCita(): void
    {
        [$d, $ini] = $this->hueco(5, 6);
        $id = Citas::reservar($this->paciente(13), $d, $ini, 'Mover', 'web');
        [, $nuevo] = $this->hueco(5, 12);
        Citas::reprogramar($id, $nuevo);
        $this->assertSame($nuevo, Db::valor('SELECT inicio FROM citas WHERE id = ?', [$id]));
    }

    public function testElTurnoSeAsignaAlPasarASalaYNoSePuedeSaltarEstados(): void
    {
        [$d, $ini] = $this->hueco(6, 1);
        $id = Citas::reservar($this->paciente(14), $d, $ini, 'Sala', 'web');
        try {
            Citas::cambiarEstado($id, 'atendida');
            $this->fail('No debería saltar de pendiente a atendida');
        } catch (ReglaNegocio) {
            $this->addToAssertionCount(1);
        }
        Citas::cambiarEstado($id, 'confirmada');
        // Solo el día de la cita se puede pasar a sala.
        Db::ejecutar('UPDATE citas SET inicio = CONCAT(CURDATE(), " 00:10:00"), fin = CONCAT(CURDATE(), " 00:40:00") WHERE id = ?', [$id]);
        Citas::cambiarEstado($id, 'en_sala');
        $this->assertGreaterThan(0, (int) Db::valor('SELECT turno FROM citas WHERE id = ?', [$id]));
    }

    public function testNoHayHorariosEnFeriados(): void
    {
        $f = (new \DateTimeImmutable('today'))->modify('+1 year')->format('Y') . '-01-01';
        $this->assertSame([], Agenda::horarios(1, $f));
    }

    public function testNoHayHorariosEnElPasadoNiEnDomingo(): void
    {
        $this->assertSame([], Agenda::horarios(1, date('Y-m-d', strtotime('-1 day'))));
        $domingo = date('Y-m-d', strtotime('next sunday'));
        $this->assertSame([], Agenda::horarios(1, $domingo));
    }
}
