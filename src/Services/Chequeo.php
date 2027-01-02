<?php
declare(strict_types=1);

namespace MediBook\Services;

use MediBook\Core\Db;

/** «Arma tu chequeo»: suma consultas con los precios reales y un descuento referencial por combinar. */
final class Chequeo
{
    /** cantidad mínima de consultas => porcentaje de descuento */
    public const DESCUENTOS = [3 => 10, 2 => 5];
    public const PLANES = [
        'Control anual' => ['Medicina general', 'Odontología', 'Oftalmología'],
        'Corazón al día' => ['Medicina general', 'Cardiología'],
        'Vuelta al colegio' => ['Pediatría', 'Odontología', 'Oftalmología'],
    ];

    public static function porcentaje(int $cantidad): int
    {
        foreach (self::DESCUENTOS as $min => $pct) {
            if ($cantidad >= $min) {
                return $pct;
            }
        }
        return 0;
    }

    /**
     * @param list<int> $ids especialidades elegidas (se ignoran repetidas, inactivas o inexistentes)
     * @return array{items:list<array{nombre:string,precio:float,min:int}>,subtotal:float,pct:int,descuento:float,total:float,minutos:int}
     */
    public static function cotizar(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), fn ($i) => $i > 0)));
        $items = [];
        if ($ids) {
            $marcas = implode(',', array_fill(0, count($ids), '?'));
            foreach (Db::filas("SELECT nombre, precio, duracion_min FROM especialidades WHERE activa = 1 AND id IN ($marcas) ORDER BY nombre", $ids) as $e) {
                $items[] = ['nombre' => (string) $e['nombre'], 'precio' => (float) $e['precio'], 'min' => (int) $e['duracion_min']];
            }
        }
        $subtotal = round((float) array_sum(array_column($items, 'precio')), 2);
        $pct = self::porcentaje(count($items));
        $descuento = round($subtotal * $pct / 100, 2);
        return ['items' => $items, 'subtotal' => $subtotal, 'pct' => $pct, 'descuento' => $descuento, 'total' => round($subtotal - $descuento, 2), 'minutos' => (int) array_sum(array_column($items, 'min'))];
    }
}
