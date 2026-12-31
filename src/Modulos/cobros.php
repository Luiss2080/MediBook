<?php
declare(strict_types=1);

use MediBook\Core\Db;
use MediBook\Core\ReglaNegocio;
use MediBook\Services\Auditoria;

return [
    'slug' => 'cobros', 'titulo' => 'Cobros', 'singular' => 'cobro', 'icono' => 'wallet-cards', 'grupo' => 'Clínica',
    'desc' => 'Cobros de consultas. Los pagos son simulados: no se mueve dinero real.',
    'permisos' => ['admin' => 've', 'recepcion' => 've', 'paciente' => 'v'],
    'from' => 'cobros co JOIN citas c ON c.id = co.cita_id JOIN pacientes p ON p.id = co.paciente_id JOIN doctores d ON d.id = c.doctor_id JOIN usuarios ud ON ud.id = d.usuario_id', 'id' => 'co.id',
    'select' => "co.id, co.concepto, co.monto, co.metodo, co.estado, co.referencia, co.pagado_en, co.creado, c.inicio, c.codigo, c.estado cita_estado, CONCAT(p.nombres, ' ', p.apellidos) paciente, p.ci, ud.nombre doctor",
    'alcance' => fn ($u, $pf) => $u['rol'] === 'paciente' ? ['co.paciente_id = ?', [$pf['paciente_id']]] : ['1=1', []],
    'buscar' => ['p.nombres', 'p.apellidos', 'p.ci', 'co.referencia', 'co.concepto'],
    'fecha' => 'c.inicio', 'orden' => 'inicio', 'dir' => 'desc',
    'columnas' => [
        ['k' => 'inicio', 'l' => 'Cita', 'i' => 'calendar-clock', 't' => 'fechahora', 'o' => 'c.inicio'],
        ['k' => 'paciente', 'l' => 'Paciente', 'i' => 'user-round', 't' => 'avatar', 'sub' => 'concepto', 'o' => 'p.apellidos'],
        ['k' => 'monto', 'l' => 'Monto', 'i' => 'banknote', 't' => 'bs', 'o' => 'co.monto'],
        ['k' => 'metodo', 'l' => 'Método', 'i' => 'credit-card', 't' => 'metodo', 'o' => 'co.metodo'],
        ['k' => 'pagado_en', 'l' => 'Pagado el', 'i' => 'calendar-check', 't' => 'fechahora', 'o' => 'co.pagado_en'],
        ['k' => 'estado', 'l' => 'Estado', 'i' => 'badge-check', 't' => 'estado', 'o' => 'co.estado'],
    ],
    'tabs' => ['col' => 'co.estado', 'valores' => ['pendiente' => ['Pendientes', 'clock'], 'pagado' => ['Pagados', 'circle-check'], 'anulado' => ['Anulados', 'ban']]],
    'cifras' => [
        ['Cobrado', 'wallet-cards', 'jade', 'SUM(co.monto)', "co.estado = 'pagado'", 'simulado, ya pagado', 'bs', false],
        ['Por cobrar', 'clock', 'mostaza', 'SUM(co.monto)', "co.estado = 'pendiente' AND c.estado IN ('pendiente','confirmada','en_sala')", 'de citas vigentes', 'bs', false],
        ['Pagados', 'circle-check', 'ciruela', 'COUNT(*)', "co.estado = 'pagado'", 'cobros completados', 'n', true],
        ['Anulados', 'ban', 'rojo', 'COUNT(*)', "co.estado = 'anulado'", 'citas canceladas', 'n', true],
    ],
    'campos' => [
        ['n' => 'metodo', 'l' => 'Método de pago (simulado)', 't' => 'select', 'i' => 'credit-card', 'req' => true, 'opciones' => ['efectivo' => 'Efectivo', 'qr' => 'QR simulado', 'tarjeta' => 'Tarjeta simulada'], 'editan' => ['admin', 'recepcion']],
        ['n' => 'estado', 'l' => 'Estado', 't' => 'select', 'i' => 'badge-check', 'req' => true, 'opciones' => ['pendiente' => 'Pendiente', 'pagado' => 'Pagado', 'anulado' => 'Anulado'], 'editan' => ['admin', 'recepcion']],
    ],
    'ver' => [
        'titulo' => 'paciente', 'sub' => 'concepto', 'tono' => 'jade', 'icono' => 'receipt-text',
        'panel' => [['monto', 'Monto', 'banknote', 'bs'], ['estado', 'Estado', 'badge-check', 'estado'], ['metodo', 'Método', 'credit-card', 'metodo', 'Sin pagar']],
        'detalle' => [['inicio', 'Cita', 'calendar-clock', 'fechahora'], ['doctor', 'Doctor', 'stethoscope', 'texto'], ['referencia', 'Referencia simulada', 'hash', 'texto', 'Aún sin pago'], ['pagado_en', 'Pagado el', 'calendar-check', 'fechahora', 'Aún sin pago'], ['codigo', 'Código de cita', 'qr-code', 'texto']],
    ],
    'aviso' => 'Pagos simulados: ningún cobro mueve dinero real.',
    'guardar' => function (array $d, ?array $actual, array $u, array $post): int {
        $id = (int) $actual['id'];
        if ($d['estado'] === 'pagado') {
            Db::ejecutar("UPDATE cobros SET estado = 'pagado', metodo = ?, pagado_en = COALESCE(pagado_en, NOW()), referencia = COALESCE(referencia, ?) WHERE id = ?", [$d['metodo'], 'SIM-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8)), $id]);
        } else {
            Db::ejecutar('UPDATE cobros SET estado = ?, metodo = ?, pagado_en = NULL, referencia = NULL WHERE id = ?', [$d['estado'], $d['estado'] === 'pendiente' ? null : $d['metodo'], $id]);
        }
        Auditoria::registrar('cobro', 'cobro', (string) $id, 'Estado ' . $d['estado'] . ' (simulado)', (int) $u['id']);
        return $id;
    },
    'pagar' => function (array $fila, array $u): void {
        if ($fila['estado'] !== 'pendiente' || in_array($fila['cita_estado'], ['cancelada', 'no_asistio'], true)) {
            throw new ReglaNegocio('Este cobro ya no está pendiente.');
        }
        Db::ejecutar("UPDATE cobros SET estado = 'pagado', metodo = 'qr', pagado_en = NOW(), referencia = ? WHERE id = ?", ['SIM-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8)), $fila['id']]);
        Auditoria::registrar('cobro', 'cobro', (string) $fila['id'], 'Pago simulado por QR', (int) $u['id']);
    },
];
