<?php

declare(strict_types=1);

require_once __DIR__ . '/Bahasa.php';
require_once __DIR__ . '/Subjek.php';

/**
 * URL laman (revamp v2): [/en]/ · [/en]/<subjek>/ · [/en]/<subjek>/<halaman> · [/en]/<subjek>/reference/<fungsi>. Halaman setiap subjek = config/subjek.php
 * 'halaman'. URL lama (/formula.php, /word/rujukan …) dialih 301 oleh lama() — pautan dalam nota/WhatsApp pelajar kekal.
 */
final class Laluan
{
    /** halaman → templat src/papar */
    public const TEMPLAT = ['' => 'subjek', 'cheatsheet' => 'cheatsheet', 'formulas' => 'formula', 'reference' => 'rujukan',
        'practice' => 'latihan', 'playground' => 'playground', 'tutor' => 'tutor'];
    /** Halaman: huruf kecil, nombor, sengkang (slug panduan). Hanya halaman yang DIDAFTAR dalam subjek.php dilayan. */
    private const HALAMAN = '[a-z][a-z0-9-]{1,39}';

    /**
     * Templat src/papar untuk satu halaman subjek. Slug dalam pek 'panduan' subjek = 'panduan'; gambaran ('') subjek
     * tanpa latihan (cabang selain Office) = 'cabang' (senarai panduan); selebihnya ikut TEMPLAT. null = tiada templat
     * (halaman berdaftar tetapi panduannya tiada dalam pek) → 404.
     */
    public static function templat(string $subjek, string $halaman): ?string
    {
        $office = (Subjek::semua()[$subjek]['cabang'] ?? 'office') === 'office';
        if ($halaman === '') {
            return $office ? self::TEMPLAT[''] : 'cabang';
        }
        if (!$office) {
            return array_key_exists($halaman, self::panduan($subjek)) ? 'panduan' : null;
        }
        return self::TEMPLAT[$halaman] ?? null;
    }

    /** @return array<string,array> panduan subjek (bahasa semasa), [] bila tiada */
    public static function panduan(string $subjek): array
    {
        require_once __DIR__ . '/Kandungan.php';
        $p = Kandungan::baca($subjek, 'panduan', Bahasa::kod());
        return is_array($p) ? array_map(fn($g) => is_array($g) ? Kandungan::rujukBab($g) : $g, $p) : [];
    }

    /** @return array<string,array> halaman fungsi subjek (nama huruf besar → data), [] bila subjek tiada pek 'fungsi' */
    public static function fungsi(string $subjek, string $bahasa): array
    {
        require_once __DIR__ . '/Kandungan.php';
        $d = Kandungan::baca($subjek, 'fungsi', $bahasa);
        return is_array($d) ? $d : [];
    }

    /** URL halaman satu fungsi, cth /excel/reference/vlookup. */
    public static function fungsiUrl(string $subjek, string $nama, ?string $bahasa = null): string
    {
        return self::subjek($subjek, 'reference', $bahasa) . '/' . strtolower($nama);
    }

    public static function utama(?string $bahasa = null): string
    {
        return Bahasa::awalan($bahasa) . '/';
    }

    public static function subjek(string $subjek, string $halaman = '', ?string $bahasa = null): string
    {
        return Bahasa::awalan($bahasa) . '/' . $subjek . '/' . $halaman;
    }

    /** @return list<string> halaman yang subjek ini ada (tanpa '' = gambaran keseluruhan) */
    public static function halaman(string $subjek): array
    {
        return Subjek::semua()[$subjek]['halaman'] ?? [];
    }

    /**
     * Laluan lama → baharu (301). null = bukan URL lama.
     */
    public static function lama(string $laluan): ?string
    {
        static $peta = ['/index.php' => '/', '/cheatsheet.php' => '/excel/cheatsheet', '/formula.php' => '/excel/formulas',
            '/formula-lengkap.php' => '/excel/reference', '/reference.php' => '/excel/reference', '/latihan.php' => '/excel/practice',
            '/playground.php' => '/excel/playground', '/chat.php' => '/excel/tutor'];
        if (isset($peta[$laluan])) {
            return $peta[$laluan];
        }
        if (preg_match('~^(/en)?/([a-z]{2,20})/(rujukan|latihan|chat)$~', $laluan, $m)) {
            return $m[1] . '/' . $m[2] . '/' . ['rujukan' => 'reference', 'latihan' => 'practice', 'chat' => 'tutor'][$m[3]];
        }
        return null;
    }

    /**
     * Huraikan laluan permintaan. @return array{bahasa:string,subjek:?string,halaman:string}|array{alih:string}|null
     * null = 404.
     */
    public static function hurai(string $laluan): ?array
    {
        if (($baru = self::lama($laluan)) !== null) {
            return ['alih' => $baru];
        }
        $bahasa = 'ms';
        if ($laluan === '/en') {
            return ['alih' => '/en/'];
        }
        if (str_starts_with($laluan, '/en/')) {
            $bahasa = 'en';
            $laluan = substr($laluan, 3);
        }
        if ($laluan === '/') {
            return ['bahasa' => $bahasa, 'subjek' => null, 'halaman' => ''];
        }
        // Halaman satu fungsi: /<subjek>/reference/<nama> (config/pek/<subjek>/[en/]fungsi.php; templat 'fungsi'). Nama huruf
        // besar atau garis miring di hujung = 301 ke bentuk kanonik huruf kecil; fungsi tanpa halaman = 404.
        if (preg_match('~^/([a-z]{2,20})/reference/([A-Za-z0-9.]{1,40})(/?)$~', $laluan, $m)) {
            $nama = strtoupper($m[2]);
            if (!Subjek::sah($m[1]) || !isset(self::fungsi($m[1], $bahasa)[$nama])) {
                return null;
            }
            $kanonik = strtolower($nama);
            if ($m[2] !== $kanonik || $m[3] === '/') {
                return ['alih' => Bahasa::awalan($bahasa) . "/{$m[1]}/reference/$kanonik"];
            }
            return ['bahasa' => $bahasa, 'subjek' => $m[1], 'halaman' => 'reference', 'fungsi' => $nama];
        }
        if (!preg_match('~^/([a-z]{2,20})(/(' . self::HALAMAN . ')?)?/?$~', $laluan, $m)) {
            return null;
        }
        $subjek = $m[1];
        $halaman = $m[3] ?? '';
        if (!Subjek::sah($subjek)) {
            return null;
        }
        if (!isset($m[2])) {
            return ['alih' => Bahasa::awalan($bahasa) . "/$subjek/"];          // /excel → /excel/
        }
        if ($halaman !== '' && str_ends_with($laluan, '/')) {
            return ['alih' => Bahasa::awalan($bahasa) . "/$subjek/$halaman"];  // /excel/cheatsheet/ → tanpa garis miring
        }
        if ($halaman !== '' && !in_array($halaman, self::halaman($subjek), true)) {
            return null;
        }
        return ['bahasa' => $bahasa, 'subjek' => $subjek, 'halaman' => $halaman];
    }
}
