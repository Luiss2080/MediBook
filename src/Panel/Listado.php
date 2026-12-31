<?php
declare(strict_types=1);

namespace MediBook\Panel;

use MediBook\Core\Db;

/** Motor de listados: alcance por rol, búsqueda, filtros, pestañas con conteo, orden real y paginación. */
final class Listado
{
    public const POR_PAGINA = [10, 20, 50];

    /** @return array{0:string,1:list<mixed>} */
    public static function alcance(array $mod, array $u): array
    {
        if (!isset($mod['alcance'])) {
            return ['1=1', []];
        }
        return $mod['alcance']($u, Registro::perfil($u));
    }

    /** Condiciones de búsqueda, filtros y fechas (sin la pestaña). @return array{0:list<string>,1:list<mixed>} */
    private static function condiciones(array $mod, array $q): array
    {
        $w = [];
        $p = [];
        $texto = trim((string) ($q['q'] ?? ''));
        if ($texto !== '' && !empty($mod['buscar'])) {
            $w[] = '(' . implode(' OR ', array_map(fn ($c) => "$c LIKE ?", $mod['buscar'])) . ')';
            array_push($p, ...array_fill(0, count($mod['buscar']), '%' . addcslashes($texto, '%_') . '%'));
        }
        foreach ($mod['filtros'] ?? [] as $f) {
            $v = trim((string) ($q['f_' . $f['n']] ?? ''));
            if ($v !== '' && (!isset($f['opciones']) || array_key_exists($v, $f['opciones']()))) {
                $w[] = $f['sql'];
                $p[] = $v;
            }
        }
        if (!empty($mod['fecha'])) {
            foreach (['desde' => '>=', 'hasta' => '<='] as $k => $op) {
                $v = (string) ($q[$k] ?? '');
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) {
                    $w[] = 'DATE(' . $mod['fecha'] . ") $op ?";
                    $p[] = $v;
                }
            }
        }
        return [$w, $p];
    }

    /** @return array<string,mixed> */
    public static function consultar(array $mod, array $u, array $q, bool $todo = false): array
    {
        [$wa, $pa] = self::alcance($mod, $u);
        [$wc, $pc] = self::condiciones($mod, $q);
        $base = array_merge([$wa], $wc);
        $params = array_merge($pa, $pc);
        $tabs = [];
        $activa = 'todas';
        if (!empty($mod['tabs'])) {
            $col = $mod['tabs']['col'];
            $cuentas = array_column(Db::filas("SELECT v, COUNT(*) n FROM (SELECT $col AS v FROM {$mod['from']} WHERE " . implode(' AND ', $base) . ") t GROUP BY v", $params), 'n', 'v');
            $tabs['todas'] = ['Todas', 'list', (int) array_sum($cuentas)];
            foreach ($mod['tabs']['valores'] as $v => [$et, $ic]) {
                $tabs[$v] = [$et, $ic, (int) ($cuentas[$v] ?? 0)];
            }
            $pedida = (string) ($q['tab'] ?? 'todas');
            $activa = isset($tabs[$pedida]) ? $pedida : 'todas';
            if ($activa !== 'todas') {
                $base[] = "$col = ?";
                $params[] = $activa;
            }
        }
        $where = implode(' AND ', $base);
        $total = (int) Db::valor("SELECT COUNT(*) FROM {$mod['from']} WHERE $where", $params);
        $ordenes = [];
        foreach ($mod['columnas'] as $c) {
            if (!empty($c['o'])) {
                $ordenes[$c['k']] = $c['o'];
            }
        }
        $ok = (string) ($q['orden'] ?? $mod['orden'] ?? array_key_first($ordenes));
        $ok = isset($ordenes[$ok]) ? $ok : (string) ($mod['orden'] ?? array_key_first($ordenes));
        $dir = (($q['dir'] ?? $mod['dir'] ?? 'asc') === 'desc') ? 'DESC' : 'ASC';
        $por = in_array((int) ($q['por'] ?? 10), self::POR_PAGINA, true) ? (int) ($q['por'] ?? 10) : 10;
        $paginas = max(1, (int) ceil($total / $por));
        $pag = min($paginas, max(1, (int) ($q['pagina'] ?? 1)));
        $limite = $todo ? '' : " LIMIT $por OFFSET " . (($pag - 1) * $por);
        $filas = Db::filas("SELECT {$mod['select']} FROM {$mod['from']} WHERE $where ORDER BY {$ordenes[$ok]} $dir, {$mod['id']} DESC$limite", $params);
        return compact('filas', 'total', 'tabs', 'activa', 'por', 'pag', 'paginas') + ['orden' => $ok, 'dir' => strtolower($dir)];
    }

    /** Una fila dentro del alcance del usuario (nunca fuera de él). @return array<string,mixed>|null */
    public static function una(array $mod, array $u, int $id): ?array
    {
        [$wa, $pa] = self::alcance($mod, $u);
        return Db::fila("SELECT {$mod['select']} FROM {$mod['from']} WHERE $wa AND {$mod['id']} = ?", array_merge($pa, [$id]));
    }

    /** Valor agregado de una cifra sobre el alcance del usuario. */
    public static function cifra(array $mod, array $u, string $expr, string $cond = '1=1'): float
    {
        [$wa, $pa] = self::alcance($mod, $u);
        return (float) Db::valor("SELECT COALESCE($expr, 0) FROM {$mod['from']} WHERE $wa AND ($cond)", $pa);
    }
}
