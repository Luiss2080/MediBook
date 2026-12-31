<?php
declare(strict_types=1);

namespace MediBook\Panel;

use MediBook\Core\Db;

/** Listas de opciones para selectores y filtros (valor => etiqueta legible). */
final class Opciones
{
    public static function pacientes(): array
    {
        return array_column(Db::filas("SELECT id, CONCAT(apellidos, ' ', nombres, ' · CI ', ci) t FROM pacientes ORDER BY apellidos, nombres"), 't', 'id');
    }

    public static function doctores(bool $soloActivos = false): array
    {
        return array_column(Db::filas('SELECT d.id, CONCAT(u.nombre, \' · \', e.nombre) t FROM doctores d JOIN usuarios u ON u.id = d.usuario_id JOIN especialidades e ON e.id = d.especialidad_id' . ($soloActivos ? ' WHERE d.activo = 1' : '') . ' ORDER BY u.nombre'), 't', 'id');
    }

    public static function especialidades(): array
    {
        return array_column(Db::filas('SELECT id, nombre FROM especialidades ORDER BY nombre'), 'nombre', 'id');
    }

    public static function dias(): array
    {
        return array_combine(range(1, 7), array_map([Presentar::class, 'dia'], range(1, 7)));
    }

    public static function sino(): array
    {
        return ['1' => 'Sí', '0' => 'No'];
    }

    public static function iconosEspecialidad(): array
    {
        return ['stethoscope' => 'Estetoscopio', 'baby' => 'Bebé', 'heart-pulse' => 'Corazón', 'hand-heart' => 'Mano con corazón', 'bone' => 'Hueso', 'sparkles' => 'Brillo', 'smile' => 'Sonrisa', 'eye' => 'Ojo', 'brain' => 'Cerebro', 'ear' => 'Oído', 'syringe' => 'Jeringa', 'microscope' => 'Microscopio'];
    }
}
