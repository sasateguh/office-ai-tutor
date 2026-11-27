<?php

declare(strict_types=1);

/**
 * Tutor AI dari baris arahan, SAMA seperti public/api/chat.php (src/Tutor.php). Dibaca oleh excel/alat/eval-tutor.py; tiada rangkaian.
 *   php alat/prompt-tutor.php <subjek> <ms|en> [soalan]   → arahan sistem penuh (arahan + PETA LAMAN + RUJUKAN TERSEMAK soalan)
 *   php alat/prompt-tutor.php --kemas <ms|en> < jawapan   → jawapan selepas Tutor::kemasJawapan (apa yang pelajar lihat)
 *   php alat/prompt-tutor.php --sah <ms|en>               → JSON laluan + sauh dalaman yang wujud (Tutor::pautanSah)
 */
require_once __DIR__ . '/../src/Tutor.php';

$a = array_slice($argv, 1);
if (($a[0] ?? '') === '--kemas' || ($a[0] ?? '') === '--sah') {
    $bhs = $a[1] ?? 'ms';
    if (!in_array($bhs, Bahasa::SEMUA, true)) {
        fwrite(STDERR, "bahasa tidak sah\n");
        exit(2);
    }
    Bahasa::tetap($bhs);
    echo $a[0] === '--kemas' ? Tutor::kemasJawapan((string) stream_get_contents(STDIN), $bhs)
        : json_encode(array_map('array_keys', Tutor::pautanSah($bhs)), JSON_UNESCAPED_SLASHES);
    exit(0);
}
[$subjek, $bhs, $soalan] = [$a[0] ?? 'excel', $a[1] ?? 'ms', $a[2] ?? ''];
if (!Subjek::sah($subjek) || !in_array($bhs, Bahasa::SEMUA, true)) {
    fwrite(STDERR, "subjek/bahasa tidak sah\n");
    exit(2);
}
Bahasa::tetap($bhs);
echo Tutor::sistem($subjek, $bhs, $soalan), "\n";
