<?php
declare(strict_types=1);

namespace MediBook\Seed;

/** Datos FICTICIOS de ejemplo (Santa Cruz de la Sierra). Ninguna persona, CI ni teléfono es real. */
final class Datos
{
    /** nombre => [icono, descripción, minutos, precio] */
    public const ESPECIALIDADES = [
        'Medicina general' => ['stethoscope', 'Chequeos, fiebre, dolor y control de enfermedades comunes.', 30, 120],
        'Pediatría' => ['baby', 'Salud de bebés, niñas y niños hasta los 14 años.', 30, 150],
        'Cardiología' => ['heart-pulse', 'Corazón, presión arterial y riesgo cardiovascular.', 40, 250],
        'Ginecología' => ['hand-heart', 'Control ginecológico, embarazo y salud de la mujer.', 40, 200],
        'Traumatología' => ['bone', 'Huesos, articulaciones, lesiones deportivas y rehabilitación.', 30, 220],
        'Dermatología' => ['sparkles', 'Piel, cabello y uñas: acné, alergias y lunares.', 30, 180],
        'Odontología' => ['smile', 'Limpieza, caries, ortodoncia y urgencias dentales.', 45, 130],
        'Oftalmología' => ['eye', 'Vista, graduación de lentes y salud del ojo.', 30, 170],
    ];

    /** nombre, email, especialidad, matrícula, consultorio, sede, años */
    public const DOCTORES = [
        ['Dra. Camila Suárez Roca', 'doctor@medibook.example', 'Medicina general', 'MG-1042', 'Consultorio 101', 'Equipetrol', 12],
        ['Dr. Marcelo Antelo Vaca', 'marcelo.antelo@medibook.example', 'Medicina general', 'MG-1187', 'Consultorio 102', 'Equipetrol', 8],
        ['Dra. Lucía Parada Soliz', 'lucia.parada@medibook.example', 'Pediatría', 'PE-2210', 'Consultorio 103', 'Equipetrol', 15],
        ['Dr. Andrés Villarroel Egüez', 'andres.villarroel@medibook.example', 'Cardiología', 'CA-3301', 'Consultorio 201', 'Equipetrol', 18],
        ['Dra. Fernanda Chávez Ribera', 'fernanda.chavez@medibook.example', 'Ginecología', 'GI-4120', 'Consultorio 202', 'Equipetrol', 11],
        ['Dr. Rodrigo Menacho Salvatierra', 'rodrigo.menacho@medibook.example', 'Traumatología', 'TR-5033', 'Consultorio 12', 'Urbarí', 14],
        ['Dra. Paola Justiniano Barba', 'paola.justiniano@medibook.example', 'Dermatología', 'DE-6075', 'Consultorio 14', 'Urbarí', 9],
        ['Dr. Gustavo Arteaga Peña', 'gustavo.arteaga@medibook.example', 'Odontología', 'OD-7014', 'Consultorio 21', 'Urbarí', 16],
        ['Dra. Daniela Rivero Lijerón', 'daniela.rivero@medibook.example', 'Oftalmología', 'OF-8142', 'Consultorio 23', 'Urbarí', 10],
        ['Dr. Sergio Méndez Banzer', 'sergio.mendez@medibook.example', 'Odontología', 'OD-7099', 'Consultorio 22', 'Urbarí', 7],
    ];

    public const NOMBRES_F = ['Valeria', 'Camila', 'Mariana', 'Sofía', 'Daniela', 'Carolina', 'Alejandra', 'Gabriela', 'Fernanda', 'Lorena', 'Paola', 'Andrea', 'Rosario', 'Ximena', 'Noelia', 'Jimena'];
    public const NOMBRES_M = ['Diego', 'Mateo', 'Sebastián', 'Gonzalo', 'Rodrigo', 'Álvaro', 'Pablo', 'Marco', 'Iván', 'Nelson', 'Fabián', 'Joaquín', 'Esteban', 'Ramiro', 'Héctor', 'Bruno'];
    public const APELLIDOS = ['Justiniano', 'Rojas', 'Vaca', 'Soliz', 'Egüez', 'Montaño', 'Roca', 'Parada', 'Salvatierra', 'Banzer', 'Peña', 'Lijerón', 'Barba', 'Ribera', 'Suárez', 'Chávez', 'Antelo', 'Menacho', 'Cuéllar', 'Durán', 'Méndez', 'Arteaga', 'Terceros', 'Flores', 'Gutiérrez', 'Añez', 'Hurtado', 'Saucedo'];
    public const BARRIOS = ['Equipetrol', 'Urbarí', 'Plan Tres Mil', 'Las Palmas', 'Hamacas', 'Villa 1º de Mayo', 'Barrio Sirari', 'Pampa de la Isla', 'Los Lotes', 'Avenida Banzer'];
    public const SANGRE = ['O+', 'O+', 'O+', 'A+', 'A+', 'B+', 'AB+', 'O-', 'A-'];
    public const ALERGIAS = ['Ninguna conocida', 'Ninguna conocida', 'Ninguna conocida', 'Penicilina', 'Polvo y ácaros', 'Mariscos', 'Ibuprofeno', 'Polen'];

    /** especialidad => [[motivo, diagnóstico, indicaciones, [medicamentos]]...] */
    public const CLINICA = [
        'Medicina general' => [
            ['Fiebre y dolor de garganta', 'Faringitis aguda', 'Reposo, abundante líquido y control si la fiebre sigue a los 3 días.', [['Paracetamol 500 mg', '1 tableta', 'Cada 8 horas', 4], ['Ambroxol jarabe', '10 ml', 'Cada 12 horas', 5]]],
            ['Chequeo anual', 'Control general sin hallazgos', 'Mantener actividad física y repetir análisis en un año.', []],
            ['Dolor de estómago', 'Gastritis leve', 'Evitar picantes y café; comidas pequeñas y frecuentes.', [['Omeprazol 20 mg', '1 cápsula', 'En ayunas', 14]]],
        ],
        'Pediatría' => [
            ['Tos y resfrío', 'Resfriado común', 'Lavado nasal con suero, líquidos y reposo.', [['Suero fisiológico', '2 gotas por fosa', 'Cada 6 horas', 5]]],
            ['Control de crecimiento', 'Crecimiento y desarrollo normales', 'Continuar con vacunas al día.', []],
        ],
        'Cardiología' => [
            ['Presión alta', 'Hipertensión arterial controlada', 'Dieta baja en sal y caminatas diarias de 30 minutos.', [['Losartán 50 mg', '1 tableta', 'Cada mañana', 30]]],
            ['Palpitaciones', 'Extrasístoles benignas', 'Reducir cafeína y repetir electrocardiograma en 3 meses.', []],
        ],
        'Ginecología' => [
            ['Control anual', 'Control ginecológico normal', 'Repetir Papanicolaou en un año.', []],
            ['Control prenatal', 'Embarazo de curso normal', 'Ácido fólico y control mensual.', [['Ácido fólico 5 mg', '1 tableta', 'Cada día', 30]]],
        ],
        'Traumatología' => [
            ['Dolor de rodilla', 'Tendinitis rotuliana', 'Hielo local, reposo deportivo y fisioterapia.', [['Diclofenaco gel', 'Capa fina', 'Cada 8 horas', 7]]],
            ['Dolor lumbar', 'Lumbalgia mecánica', 'Evitar cargar peso y hacer estiramientos.', [['Ibuprofeno 400 mg', '1 tableta', 'Cada 8 horas', 5]]],
        ],
        'Dermatología' => [
            ['Acné', 'Acné inflamatorio leve', 'Limpieza suave dos veces al día y protector solar.', [['Peróxido de benzoílo 5%', 'Capa fina', 'Cada noche', 30]]],
            ['Picazón en la piel', 'Dermatitis de contacto', 'Evitar el jabón perfumado.', [['Loratadina 10 mg', '1 tableta', 'Cada día', 7]]],
        ],
        'Odontología' => [
            ['Limpieza dental', 'Profilaxis realizada', 'Cepillado después de cada comida y control en 6 meses.', []],
            ['Dolor de muela', 'Caries profunda', 'Se programa tratamiento de conducto.', [['Ibuprofeno 400 mg', '1 tableta', 'Cada 8 horas', 3]]],
        ],
        'Oftalmología' => [
            ['Vista borrosa', 'Miopía leve', 'Uso de lentes con la graduación indicada.', []],
            ['Ojo rojo', 'Conjuntivitis alérgica', 'Compresas frías y no frotarse los ojos.', [['Lágrimas artificiales', '1 gota', 'Cada 6 horas', 7]]],
        ],
    ];
}
