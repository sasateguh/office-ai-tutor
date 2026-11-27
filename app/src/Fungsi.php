<?php

declare(strict_types=1);

/**
 * Rujukan fungsi Excel: config/formulas/<cat>.php (data + teks BM) digabung dengan config/formulas/en/<cat>.php (teks EN
 * ikut nama). Susunan kategori = config/formulas-complete.php.
 */
final class Fungsi
{
    public const KATEGORI = ['math', 'stat', 'text', 'date', 'lookup', 'logic', 'info', 'finance', 'engr', 'db', 'cube', 'web', 'compat'];

    /** @return list<array{name:string,cat:string,syntax:string,desc:string,example?:string,sample?:string,usecase?:string,version?:string,popular?:bool}> */
    public static function semua(string $bahasa = 'ms'): array
    {
        static $cache = [];
        if (isset($cache[$bahasa])) {
            return $cache[$bahasa];
        }
        $out = [];
        foreach (self::KATEGORI as $cat) {
            $ms = require __DIR__ . "/../config/formulas/$cat.php";
            $en = $bahasa === 'en' && is_file($f = __DIR__ . "/../config/formulas/en/$cat.php") ? require $f : [];
            foreach ($ms as $r) {
                if (isset($en[$r['name']])) {
                    $r['desc'] = $en[$r['name']]['desc'] ?? $r['desc'];
                    foreach (['usecase', 'sample'] as $k) {
                        if (isset($r[$k], $en[$r['name']][$k])) {
                            $r[$k] = $en[$r['name']][$k];
                        }
                    }
                }
                $out[] = $r;
            }
        }
        return $cache[$bahasa] = $out;
    }

    /**
     * Sintaks rasmi Microsoft daripada senarai argumen halaman fungsi (config/pek/excel/[en/]fungsi.php): argumen pilihan dalam
     * [ ], pasangan berulang ("criteria_range2, criteria2, …") = "[criteria_range2, criteria2], …". Satu sumber untuk halaman
     * fungsi; config/formulas + config/pek/excel/formula.php mesti sama (alat/semak-kandungan.php — dapatan penyemak 28 Nov 2026:
     * tutor memetik VLOOKUP(lookup_value, table, col_index, [exact]) sedangkan halaman yang dipautnya menulis nama lain).
     * @param list<array{nama:string,wajib:bool}> $argumen
     */
    public static function sintaks(string $nama, array $argumen): string
    {
        $a = array_map(function (array $x): string {
            if ($x['wajib']) {
                return $x['nama'];
            }
            return preg_match('/^(.+), …$/u', $x['nama'], $m) ? '[' . $m[1] . '], …' : '[' . $x['nama'] . ']';
        }, $argumen);
        return $nama . '(' . implode(', ', $a) . ')';
    }
}
