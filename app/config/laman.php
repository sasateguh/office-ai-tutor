<?php

declare(strict_types=1);

/**
 * Site identity — copy and edit for your own deployment (no names or numbers are hard-coded in templates).
 * Used by src/papar/_bingkai.php (brand, canonical URL, footer), utama.php (instructor card) and the sitemap.
 */
return [
    'url' => 'https://example.com',
    'jenama' => 'Office Tutor',
    'pemilik' => 'Your name',
    'warna_tema' => ['cerah' => '#fafaf9', 'gelap' => '#0a0a0c'],   // browser UI colour: light / dark theme
    'sumber' => '',   // link to your source code (required by AGPL if you modify and host it); empty = hidden
    // parent organisation (JSON-LD on the home page + one footer line); empty org.@id = both hidden
    'induk' => [
        'org' => ['@id' => '', 'name' => '', 'legalName' => '', 'url' => ''],
        'pengasas' => ['@id' => ''],   // founder: schema.org Person @id
        'url' => ['ms' => '', 'en' => ''],   // footer link per language
    ],
    // Analitik Umami (tanpa kuki, Do Not Track; data-domains = hos laman sahaja). id kosong = tiada tag.
    'analitik' => ['skrip' => '', 'id' => '', 'domain' => ''],
    // Latihan untuk organisasi (kad pengajar halaman utama): pautan tempahan + halaman latihan, ayat bukti. Kosong = disorok.
    'latihan' => ['tempah' => ['ms' => '', 'en' => ''], 'url' => ['ms' => '', 'en' => ''], 'bukti' => ['ms' => '', 'en' => '']],
    'pengajar' => [
        'nama' => 'Instructor name',
        'peranan' => 'Instructor',
        'foto' => '/assets/img/pengajar.svg',
        'whatsapp' => '',   // international number without "+" (e.g. 60123456789); empty = WhatsApp button hidden
        'bio' => ['ms' => '', 'en' => ''],
    ],
];
