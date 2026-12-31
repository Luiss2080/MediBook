<?php
declare(strict_types=1);

namespace MediBook\Http;

use MediBook\Core\Db;
use MediBook\Core\Dinero;

/** Preguntas frecuentes de Turnito (respuestas guiadas, sin IA). Los precios salen de las especialidades activas. */
final class Faq
{
    /** @return list<array{id:string,q:string,i:string,r:string,a:?string,u:?string,k:string}> */
    public static function lista(): array
    {
        $p = Db::fila('SELECT MIN(precio) minimo, MAX(precio) maximo, COUNT(*) n FROM especialidades WHERE activa = 1') ?: ['minimo' => 0, 'maximo' => 0, 'n' => 0];
        $precios = 'Las consultas van desde ' . Dinero::fmt((float) $p['minimo']) . ' hasta ' . Dinero::fmt((float) $p['maximo']) . ' según la especialidad. Cada tarjeta muestra su precio y duración. Son valores de ejemplo y el pago es simulado.';
        return [
            ['id' => 'reservar', 'q' => '¿Cómo reservo?', 'i' => 'calendar-plus', 'r' => 'Usa el buscador: elige especialidad, toma un boleto de horario libre y crea tu cuenta de paciente. La reserva queda hecha al instante y recibes tu código de turno.', 'a' => 'Buscar horario libre', 'u' => '/#buscar', 'k' => 'reservar cita agendar sacar turno ficha'],
            ['id' => 'precios', 'q' => '¿Cuánto cuesta?', 'i' => 'banknote', 'r' => $precios, 'a' => 'Ver especialidades', 'u' => '/#especialidades', 'k' => 'precio precios costo cuesta cuanto bs pagar'],
            ['id' => 'especialidades', 'q' => '¿Qué especialidades hay?', 'i' => 'stethoscope', 'r' => 'Tenemos ' . $p['n'] . ' especialidades, entre ellas Medicina general, Pediatría, Cardiología y Ginecología. Mira cada una con su doctor y horarios libres.', 'a' => 'Ver especialidades', 'u' => '/#especialidades', 'k' => 'especialidad especialidades doctor medico pediatra cardiologo'],
            ['id' => 'turno', 'q' => '¿Cómo sigo mi turno?', 'i' => 'ticket', 'r' => 'Con el código de tu cita y tu cédula ves cuántas personas esperan antes que tú y la espera estimada.', 'a' => 'Seguir mi turno', 'u' => '/turno', 'k' => 'turno espera fila codigo seguir'],
            ['id' => 'cancelar', 'q' => 'Cambiar o cancelar', 'i' => 'calendar-clock', 'r' => 'Desde tu panel puedes reprogramar o cancelar hasta 4 horas antes de la cita. Si falta menos, escribe a recepción.', 'a' => 'Ingresar a mi panel', 'u' => '/ingresar', 'k' => 'cambiar cancelar reprogramar anular mover'],
            ['id' => 'pagos', 'q' => '¿Cómo se paga?', 'i' => 'wallet-cards', 'r' => 'En esta demostración los pagos son simulados: se registran en tu panel como pagados, sin mover dinero real.', 'a' => null, 'u' => null, 'k' => 'pago pagos pagar tarjeta qr efectivo'],
            ['id' => 'horarios', 'q' => 'Horarios y sedes', 'i' => 'clock', 'r' => 'Atendemos de lunes a viernes de 8:00 a 18:00 y sábados de 9:00 a 12:00, en las sedes Equipetrol y Urbarí (direcciones de ejemplo). No atendemos domingos ni feriados.', 'a' => 'Ver contacto', 'u' => '/#contacto', 'k' => 'horario horarios sede donde direccion ubicacion abierto'],
            ['id' => 'llevar', 'q' => '¿Qué llevo a mi cita?', 'i' => 'id-card', 'r' => 'Tu cédula de identidad y tu código de turno. Llega 10 minutos antes; si tienes estudios o recetas previas, tráelos.', 'a' => null, 'u' => null, 'k' => 'llevar documento cedula ci requisitos'],
            ['id' => 'historial', 'q' => 'Recetas e historial', 'i' => 'file-heart', 'r' => 'Tu doctor registra la consulta y las recetas simples. Tú las ves en tu panel; recepción no accede al historial clínico.', 'a' => 'Crear cuenta', 'u' => '/registro', 'k' => 'receta recetas historial clinico consulta privacidad'],
            ['id' => 'urgencia', 'q' => 'Tengo una urgencia', 'i' => 'siren', 'r' => 'MediBook es para citas programadas y no da diagnósticos. Ante una urgencia, acude ahora al servicio de emergencias más cercano.', 'a' => null, 'u' => null, 'k' => 'urgencia emergencia dolor grave sangre accidente'],
            ['id' => 'humano', 'q' => 'Hablar con recepción', 'i' => 'message-circle', 'r' => 'Con gusto: recepción te atiende por WhatsApp en horario de atención (número de ejemplo).', 'a' => 'Abrir WhatsApp', 'u' => 'wa', 'k' => 'recepcion persona humano whatsapp hablar ayuda'],
        ];
    }
}
