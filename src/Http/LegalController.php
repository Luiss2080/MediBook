<?php
declare(strict_types=1);

namespace MediBook\Http;

use MediBook\Core\Peticion;
use MediBook\Core\Respuesta;
use MediBook\Core\Vista;
use MediBook\Services\Ajustes;

/** Páginas legales de la web pública (textos de ejemplo para la demostración). */
final class LegalController extends Base
{
    private const PAGINAS = [
        'privacidad' => ['Política de privacidad', 'Qué datos guardamos, para qué y quién puede verlos.', [
            ['Qué datos guardamos', 'Nombre, cédula, teléfono, citas, consultas y recetas. Nada más de lo necesario para atenderte.'],
            ['Quién puede verlos', 'Tú ves lo tuyo; tu doctor ve su historial con sus pacientes; recepción gestiona citas y cobros, pero no el historial clínico.'],
            ['Seguimiento de turno', 'La consulta pública exige el código de la cita y tu cédula, y solo muestra tu turno y la espera estimada.'],
            ['Tus derechos', 'Puedes pedir corrección o baja de tus datos escribiendo a recepción.'],
        ]],
        'terminos' => ['Términos del servicio', 'Reglas simples para reservar, cambiar y pagar tus citas.', [
            ['Qué es MediBook', 'Un sistema de citas. No da diagnósticos ni atiende urgencias: ante una urgencia, acude a emergencias.'],
            ['Cambios y cancelaciones', 'Puedes reprogramar o cancelar hasta 4 horas antes de la cita. Después, consulta con recepción.'],
            ['Pagos', 'Los cobros de esta demostración son simulados: no se mueve dinero real.'],
            ['Datos de ejemplo', 'Doctores, pacientes, precios y perfiles de redes son ficticios.'],
        ]],
        'cookies' => ['Política de cookies', 'Usamos solo lo imprescindible para que tu sesión funcione.', [
            ['Cookie de sesión', 'Mantiene tu ingreso al panel. Es HttpOnly y se borra al cerrar sesión.'],
            ['Sin publicidad', 'No usamos cookies de publicidad ni de seguimiento entre sitios.'],
            ['Cómo borrarlas', 'Desde la configuración de tu navegador puedes eliminarlas cuando quieras.'],
        ]],
    ];

    public static function ver(Peticion $p, array $ruta = []): Respuesta
    {
        $slug = ltrim($p->ruta, '/');
        [$t, $i, $b] = self::PAGINAS[$slug] ?? self::PAGINAS['privacidad'];
        return Vista::render('publico/legal', ['titulo' => $t, 'intro' => $i, 'bloques' => $b, 'actualizado' => '31 dic 2026', 'wa' => Ajustes::get('whatsapp'), 'clinica' => Ajustes::get('clinica'), 'tel' => Ajustes::get('telefono'), 'dir' => Ajustes::get('direccion')]);
    }
}
