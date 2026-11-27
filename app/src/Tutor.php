<?php

declare(strict_types=1);

require_once __DIR__ . '/Bahasa.php';
require_once __DIR__ . '/Kandungan.php';
require_once __DIR__ . '/Laluan.php';
require_once __DIR__ . '/Subjek.php';
require_once __DIR__ . '/Fungsi.php';

/**
 * Tutor AI (dipakai oleh public/api/chat.php dan alat/prompt-tutor.php → excel/alat/eval-tutor.py):
 * - sistem(): arahan subjek (config/pek/<s>/[en/]prompt.php, atau suntingan admin) + PETA LAMAN yang dijana daripada kandungan
 *   + RUJUKAN TERSEMAK: entri laman yang paling sepadan dengan soalan (laluan menu, pintasan, sintaks yang sudah disemak).
 *   Model gpt-oss mereka laluan menu bila tiada rujukan (diukur 28 Nov 2026: "Home → Arrange" dalam Excel,
 *   "References → Mail Merge" dalam Word); entri laman memberinya fakta yang betul.
 * - kemasJawapan(): pautan dalaman yang tiada dalam laman = teks biasa (sauh yang salah dibuang), pautan luar = teks biasa,
 *   bentuk bahasa Indonesia → BM Malaysia (config/tutor.php ganti_bm). Kod/blok kod tidak disentuh.
 * Nilai boleh ubah = config/tutor.php; teks blok = config/bahasa 'tutor.peta.*', 'tutor.rujukan.*'.
 */
final class Tutor
{
    private static ?array $tetapan = null;

    public static function tetapan(): array
    {
        return self::$tetapan ??= require __DIR__ . '/../config/tutor.php';
    }

    public static function sistem(string $subjek, string $bhs, string $soalan = ''): string
    {
        $arahan = (string) (Kandungan::baca($subjek, 'prompt', $bhs) ?: Kandungan::baca($subjek, 'prompt'));
        $blok = array_filter([rtrim($arahan), self::peta($subjek, $bhs), self::rujukan($subjek, $bhs, $soalan)]);
        return implode("\n\n", $blok);
    }

    /** Senarai laluan relatif (bahasa $bhs) yang tutor boleh pautkan. '' bila subjek tiada halaman. */
    public static function peta(string $subjek, string $bhs): string
    {
        $halaman = Laluan::halaman($subjek);
        if (!$halaman) {
            return '';
        }
        return self::denganBahasa($bhs, function () use ($subjek, $bhs, $halaman) {
            $u = fn(string $h = '') => Laluan::subjek($subjek, $h, $bhs);
            $senarai = fn(array $x) => implode('; ', $x);
            $baris = [t('tutor.peta.tajuk')];
            // modul jejak tidak disenaraikan: arahan ~7.6K → lebih kecil (had token seminit Groq); sauh #jejak-* tetap sah (pautanSah)
            $baris[] = '- ' . t('hal.gambaran') . ': ' . $u();
            foreach ($halaman as $h) {
                if ($h === 'tutor') {
                    continue;   // pelajar sudah berada dalam tutor
                }
                $lebih = '';
                if ($h === 'cheatsheet') {
                    $x = array_map(fn($b) => self::polos($b['tajuk'] ?? '') . ' ' . $u('cheatsheet') . '#' . $b['id'],
                        array_filter(Kandungan::baca($subjek, 'cheatsheet', $bhs)['bahagian'] ?? [], fn($b) => !empty($b['id'])));
                    $lebih = $x ? ' (' . t('tutor.peta.bahagian') . ': ' . $senarai($x) . ')' : '';
                } elseif ($h === 'practice') {
                    $x = [];
                    foreach (Kandungan::baca($subjek, 'latihan', $bhs) as $id => $s) {
                        $x[] = self::polos($s['name'] ?? $id) . ' ' . $u('practice') . '#' . $id;
                    }
                    $lebih = $x ? ' (' . t('tutor.peta.set') . ': ' . $senarai($x) . ')' : '';
                } elseif ($h === 'reference' && $subjek === 'excel') {
                    $fn = array_map(fn($n) => $n . ' ' . $u('reference') . '/' . strtolower($n), array_keys(self::halamanFungsi($bhs)));
                    $lebih = ' (' . ($fn ? t('tutor.peta.fungsi') . ': ' . $senarai($fn) . '. ' : '')
                        . t('tutor.peta.sauh', ['contoh' => $u('reference') . '#fn-xmatch']) . ')';
                }
                $baris[] = '- ' . self::label($subjek, $h) . ': ' . $u($h) . $lebih;
            }
            return implode("\n", $baris);
        });
    }

    /** Blok RUJUKAN TERSEMAK: entri laman paling sepadan dengan soalan. '' bila tiada padanan cukup kuat. */
    public static function rujukan(string $subjek, string $bhs, string $soalan): string
    {
        $tt = self::tetapan();
        $kata = self::kata($soalan);
        if (!$kata && !preg_match('/[A-Za-z]/', $soalan)) {
            return '';
        }
        $dinamakan = $subjek === 'excel' ? self::fungsiDinamakan($soalan) : [];
        $calon = [];
        foreach (self::korpus($subjek, $bhs) as $e) {
            if ($e['fungsi'] !== '') {
                // 499 fungsi: hanya yang DINAMAKAN dalam soalan, dan sentiasa di depan (diukur 28 Nov: "guna IF" tiada rujukan;
                // "vlookup … table lain" dipenuhi 4 entri jadual umum dan VLOOKUP tersingkir)
                if (isset($dinamakan[$e['fungsi']])) {
                    $calon[] = [100 - $dinamakan[$e['fungsi']], $e];
                }
                continue;
            }
            $skor = 0;
            foreach ($kata as $k) {
                if (self::padan($k, $e['kata_tajuk'])) {
                    $skor += 3;
                } elseif (self::padan($k, $e['kata_isi'])) {
                    $skor += 1;
                }
            }
            if ($skor >= $tt['rujukan_skor_min']) {
                $calon[] = [$skor, $e];
            }
        }
        if (!$calon) {
            return '';
        }
        usort($calon, fn($a, $b) => $b[0] <=> $a[0]);
        return self::denganBahasa($bhs, function () use ($calon, $tt) {
            $baris = [t('tutor.rujukan.tajuk')];
            foreach (array_slice($calon, 0, $tt['rujukan_had']) as [, $e]) {
                $baris[] = '- ' . $e['tajuk'] . ' (' . $e['url'] . '): ' . mb_strimwidth($e['isi'], 0, $tt['rujukan_aksara'], '…');
            }
            return implode("\n", $baris);
        });
    }

    /**
     * Jawapan AI → apa yang pelajar lihat. Pautan markdown dalaman yang laluannya tiada = teks biasa; sauh yang tiada = dibuang;
     * pautan luar = teks biasa (arahan: jangan pautkan laman lain; URL rekaan = 404). Bentuk Indonesia → BM (luar kod).
     */
    public static function kemasJawapan(string $jawapan, string $bhs): string
    {
        $sah = self::pautanSah($bhs);
        $melayu = self::bahasaJawapan($jawapan) === 'ms';
        $kepingan = preg_split('/(```.*?(?:```|$)|`[^`\n]*`)/s', $jawapan, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$jawapan];
        foreach ($kepingan as $i => &$k) {
            if ($i % 2 === 1) {
                continue;   // kod: jangan sentuh
            }
            // imej = teks alt (tiada gambar luar dalam perbualan); pautan (dengan atau tanpa "tajuk") disemak
            $k = (string) preg_replace('/!\[([^\]\n]*)\]\([^)\n]*\)/', '$1', $k);
            $k = (string) preg_replace_callback('/\[([^\]\n]+)\]\(([^)\s]+)(?:\s+"[^"\n]*")?\)/', function ($m) use ($sah) {
                [$laluan, $sauh] = array_pad(explode('#', $m[2], 2), 2, '');
                if (!str_starts_with($laluan, '/') || !isset($sah['laluan'][$laluan])) {
                    return $m[1];
                }
                return '[' . $m[1] . '](' . $laluan . ($sauh !== '' && isset($sah['sauh'][$laluan . '#' . $sauh]) ? '#' . $sauh : '') . ')';
            }, $k);
            if ($melayu) {
                $k = self::gantiBm($k);
            }
        }
        unset($k);
        return implode('', $kepingan);
    }

    /**
     * Bentuk Indonesia → BM (config/tutor.php ganti_bm) di luar teks berpetik dan formula: data pelajar seperti "Tak Hadir" atau
     * =IF(C2="Dah Bayar",…) mesti kekal sama dengan helaian mereka (dapatan penyemak 28 Nov 2026). Sengkang tak pecah (U+2011)
     * dikira sebahagian perkataan.
     */
    private static function gantiBm(string $teks): string
    {
        $lindung = '/("[^"\n]*"|“[^”\n]*”|=[A-Za-z][A-Za-z0-9.]*\((?:[^()\n]|\([^()\n]*\))*\))/u';
        $bah = preg_split($lindung, $teks, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$teks];
        foreach ($bah as $j => &$t) {
            if ($j % 2 === 1) {
                continue;
            }
            foreach (self::tetapan()['ganti_bm'] as $dari => $ke) {
                $t = (string) preg_replace_callback('/(?<![\p{L}\p{N}_\-\x{2010}\x{2011}])' . preg_quote($dari, '/') . '(?![\p{L}\p{N}_\-\x{2010}\x{2011}])/iu',
                    fn($m) => self::ikutHuruf($m[0], $ke), $t);
            }
        }
        unset($t);
        return implode('', $bah);
    }

    /** 'ms' | 'en' | 'campur' daripada kata fungsi biasa (di luar kod) — penggantian BM hanya untuk jawapan Melayu. */
    public static function bahasaJawapan(string $s): string
    {
        $s = (string) preg_replace('/```.*?(```|$)|`[^`]*`/s', ' ', $s);
        preg_match_all('/\p{L}+/u', mb_strtolower($s), $m);
        $bm = $en = 0;
        foreach ($m[0] as $w) {
            $bm += isset(self::KATA_BM[$w]);
            $en += isset(self::KATA_EN[$w]);
        }
        return $bm >= 2 * max($en, 1) || ($bm >= 2 && $en === 0) ? 'ms' : ($en >= 2 * max($bm, 1) || ($en >= 2 && $bm === 0) ? 'en' : 'campur');
    }

    private const KATA_BM = ['yang' => 1, 'dan' => 1, 'untuk' => 1, 'dalam' => 1, 'ini' => 1, 'anda' => 1, 'dengan' => 1, 'ialah' => 1,
        'adalah' => 1, 'boleh' => 1, 'tidak' => 1, 'jika' => 1, 'atau' => 1, 'pada' => 1, 'akan' => 1, 'gunakan' => 1, 'contoh' => 1,
        'sila' => 1, 'setiap' => 1, 'supaya' => 1, 'bagi' => 1, 'sahaja' => 1, 'juga' => 1, 'kepada' => 1, 'daripada' => 1, 'lajur' => 1];
    private const KATA_EN = ['the' => 1, 'and' => 1, 'to' => 1, 'of' => 1, 'in' => 1, 'you' => 1, 'is' => 1, 'with' => 1, 'for' => 1,
        'this' => 1, 'if' => 1, 'or' => 1, 'on' => 1, 'will' => 1, 'use' => 1, 'example' => 1, 'each' => 1, 'so' => 1, 'only' => 1,
        'also' => 1, 'from' => 1, 'column' => 1, 'your' => 1, 'can' => 1, 'are' => 1];

    /** Fungsi Excel yang ada halaman sendiri (config/pek/excel/[en/]fungsi.php): nama → data. [] bila pek tiada. */
    public static function halamanFungsi(string $bhs): array
    {
        return Laluan::fungsi('excel', $bhs);
    }

    /** @return array{laluan:array<string,true>,sauh:array<string,true>} laluan dalaman + sauh yang wujud (semua subjek hidup). */
    public static function pautanSah(string $bhs): array
    {
        static $cache = [];
        if (isset($cache[$bhs])) {
            return $cache[$bhs];
        }
        $l = [Laluan::utama($bhs) => true];
        $s = [];
        foreach (array_keys(Subjek::semua()) as $sid) {
            if (!Subjek::hidup($sid)) {
                continue;
            }
            $u = fn(string $h = '') => Laluan::subjek($sid, $h, $bhs);
            $l[$u()] = true;
            foreach (Laluan::halaman($sid) as $h) {
                $l[$u($h)] = true;
            }
            foreach (Kandungan::baca($sid, 'jejak', $bhs)['modul'] ?? [] as $m) {
                $s[$u() . '#jejak-' . $m['id']] = true;
            }
            foreach (Kandungan::baca($sid, 'cheatsheet', $bhs)['bahagian'] ?? [] as $b) {
                if (!empty($b['id'])) {
                    $s[$u('cheatsheet') . '#' . $b['id']] = true;
                }
            }
            foreach (array_keys(Kandungan::baca($sid, 'latihan', $bhs)) as $set) {
                $s[$u('practice') . '#' . $set] = true;
            }
            foreach (Kandungan::baca($sid, 'rujukan', $bhs)['ciri'] ?? [] as $c) {
                $s[$u('reference') . '#ciri-' . self::slug(self::polos($c['nama'] ?? ''))] = true;
            }
            if ($sid === 'excel') {
                foreach (Fungsi::semua($bhs) as $f) {
                    $s[$u('reference') . '#fn-' . self::slug($f['name'])] = true;
                }
                foreach (array_keys(self::halamanFungsi($bhs)) as $n) {
                    $l[$u('reference') . '/' . strtolower($n)] = true;
                }
            }
        }
        return $cache[$bhs] = ['laluan' => $l, 'sauh' => $s];
    }

    // ---------------------------------------------------------------------------------------------------------------------

    /** Entri yang boleh dirujuk: rujukan ciri (Word/PowerPoint), item rujukan pantas, fungsi Excel. */
    private static function korpus(string $subjek, string $bhs): array
    {
        static $cache = [];
        $kunci = "$subjek/$bhs";
        if (isset($cache[$kunci])) {
            return $cache[$kunci];
        }
        $u = fn(string $h = '') => Laluan::subjek($subjek, $h, $bhs);
        $out = [];
        $tambah = function (string $tajuk, string $isi, string $url, string $fungsi = '') use (&$out) {
            $tajuk = self::polos($tajuk);
            $isi = self::polos($isi);
            if ($tajuk === '' || $isi === '') {
                return;
            }
            $out[] = ['tajuk' => $tajuk, 'isi' => $isi, 'url' => $url, 'fungsi' => $fungsi,
                'kata_tajuk' => self::kata($tajuk, false), 'kata_isi' => self::kata($isi, false)];
        };
        foreach (Kandungan::baca($subjek, 'rujukan', $bhs)['ciri'] ?? [] as $c) {
            $isi = implode(' ', array_filter([$c['desc'] ?? '', isset($c['langkah']) ? '→ ' . $c['langkah'] : '',
                isset($c['pintasan']) ? '[' . $c['pintasan'] . ']' : '', $c['tip'] ?? '', $c['awas'] ?? '']));
            $tambah($c['nama'] ?? '', $isi, $u('reference') . '#ciri-' . self::slug(self::polos($c['nama'] ?? '')));
        }
        foreach (Kandungan::baca($subjek, 'cheatsheet', $bhs)['bahagian'] ?? [] as $b) {
            if (empty($b['id'])) {
                continue;
            }
            $url = $u('cheatsheet') . '#' . $b['id'];
            foreach ($b['item'] ?? [] as $it) {
                if (isset($it['keys'])) {
                    $tambah(($b['tajuk'] ?? '') . ': ' . ($it['name'] ?? ''), implode('+', $it['keys']) . ' ' . ($it['desc'] ?? ''), $url);
                } elseif (is_array($it) && array_is_list($it)) {
                    $tambah((string) ($it[0] ?? ''), implode(' · ', array_map('strval', array_slice($it, 1))), $url);
                }
            }
            foreach ($b['baris'] ?? [] as $r) {
                $kepala = $b['kepala'] ?? [];
                $isi = [];
                foreach (array_slice($r, 1, null, true) as $i => $sel) {
                    $isi[] = (isset($kepala[$i]) ? self::polos($kepala[$i]) . ': ' : '') . $sel;
                }
                $tambah((string) ($r[0] ?? ''), implode(' · ', $isi), $url);
            }
        }
        if ($subjek === 'excel') {
            $hf = self::halamanFungsi($bhs);
            foreach (Fungsi::semua($bhs) as $f) {
                $url = isset($hf[$f['name']]) ? $u('reference') . '/' . strtolower($f['name']) : $u('reference') . '#fn-' . self::slug($f['name']);
                $tambah($f['name'], $f['syntax'] . ' ' . $f['desc'] . ' ' . ($f['usecase'] ?? ''), $url, $f['name']);
            }
        }
        return $cache[$kunci] = $out;
    }

    /**
     * Fungsi Excel yang dinamakan dalam soalan: nama → kedudukan dalam soalan (0 = pertama). Nama ≥ 4 aksara dipadan tanpa
     * mengira huruf (vlookup); nama pendek (IF, OR, PI, N, T) hanya bila ditaip HURUF BESAR supaya "if" Inggeris tidak dikira.
     */
    private static function fungsiDinamakan(string $soalan): array
    {
        static $nama = null;
        $nama ??= array_flip(array_column(Fungsi::semua('ms'), 'name'));
        $out = [];
        preg_match_all('/[A-Za-z][A-Za-z0-9.]*[A-Za-z0-9]|[A-Za-z]/', $soalan, $m);
        foreach ($m[0] as $w) {
            $u = strtoupper($w);
            if (isset($nama[$u]) && !isset($out[$u]) && (strlen($w) >= 4 || $w === $u)) {
                $out[$u] = count($out);
            }
        }
        return $out;
    }

    /** Kata bermakna (huruf kecil, ≥ 3 aksara, tanpa kata henti). $henti=false: untuk entri (kata henti tidak penting). */
    private static function kata(string $s, bool $henti = true): array
    {
        preg_match_all('/[\p{L}\p{N}][\p{L}\p{N}.]*[\p{L}\p{N}]|[\p{L}\p{N}]/u', mb_strtolower($s), $m);
        $henti = $henti ? array_flip(self::tetapan()['kata_henti']) : [];
        return array_values(array_unique(array_filter($m[0], fn($k) => mb_strlen($k) >= 3 && !isset($henti[$k]))));
    }

    /** Kata soalan sepadan dengan senarai kata entri: sama, atau awalan ≥ 4 aksara (susun ~ susunan, sejajar ~ sejajarkan). */
    private static function padan(string $k, array $senarai): bool
    {
        foreach ($senarai as $x) {
            if ($x === $k || (mb_strlen($k) >= 4 && mb_strlen($x) >= 4 && (str_starts_with($x, $k) || str_starts_with($k, $x)))) {
                return true;
            }
        }
        return false;
    }

    private static function label(string $subjek, string $h): string
    {
        return t($h === 'reference' ? ($subjek === 'excel' ? 'hal.reference.excel' : 'hal.reference.ciri') : "hal.$h");
    }

    private static function polos(mixed $s): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $s), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }

    /** Sama dengan sauh src/papar/rujukan.php: huruf kecil, bukan alfanumerik → sengkang. */
    private static function slug(string $n): string
    {
        return strtolower(trim((string) preg_replace('/[^A-Za-z0-9]+/', '-', $n), '-'));
    }

    private static function ikutHuruf(string $asal, string $baru): string
    {
        return mb_substr($asal, 0, 1) !== mb_strtolower(mb_substr($asal, 0, 1)) ? mb_strtoupper(mb_substr($baru, 0, 1)) . mb_substr($baru, 1) : $baru;
    }

    private static function denganBahasa(string $bhs, callable $fn): string
    {
        $asal = Bahasa::kod();
        Bahasa::tetap($bhs);
        try {
            return $fn();
        } finally {
            Bahasa::tetap($asal);
        }
    }
}
