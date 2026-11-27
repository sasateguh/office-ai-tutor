<?php

declare(strict_types=1);

/**
 * Tutor AI: nilai yang boleh diubah tanpa menyentuh kod (dibaca oleh src/Tutor.php). Ubah → jalankan excel/alat/eval-tutor.py.
 */
return [
    // RUJUKAN TERSEMAK dalam arahan sistem: entri laman (rujukan ciri, rujukan pantas, fungsi) yang paling sepadan dengan soalan.
    'rujukan_had' => 3,          // bilangan entri paling banyak (had token seminit Groq ~8K setiap kunci)
    'rujukan_aksara' => 300,     // had aksara setiap entri
    'rujukan_skor_min' => 3,     // padanan tajuk = 3, padanan isi = 1; di bawah ini = tidak dimasukkan
    // Kata yang tidak dikira semasa memadan soalan dengan rujukan (BM + EN, huruf kecil).
    'kata_henti' => ['yang', 'dan', 'untuk', 'dalam', 'ini', 'itu', 'anda', 'saya', 'kami', 'dengan', 'macam', 'mana', 'nak', 'hendak',
        'mahu', 'cara', 'bagaimana', 'apa', 'apakah', 'kenapa', 'mengapa', 'boleh', 'tak', 'tidak', 'supaya', 'kepada', 'pada', 'dari',
        'daripada', 'atau', 'juga', 'ada', 'buat', 'membuat', 'guna', 'gunakan', 'menggunakan', 'tolong', 'sila', 'bila', 'jika', 'kalau',
        'the', 'and', 'for', 'with', 'how', 'what', 'why', 'can', 'does', 'use', 'using', 'into', 'from', 'this', 'that', 'your', 'you',
        'want', 'need', 'make', 'get', 'when', 'which', 'excel', 'word', 'powerpoint', 'microsoft', 'office', 'formula', 'formulas'],
    // Bentuk bahasa Indonesia → Bahasa Melayu Malaysia dalam jawapan AI (di luar kod). HANYA bentuk yang tiada dalam BM baku
    // atau bahasa Inggeris (diukur 28 Nov 2026: kapan, kolum, lembar kerja, tabel muncul dalam jawapan BM).
    'ganti_bm' => ['lembar kerja' => 'lembaran kerja', 'tabel' => 'jadual', 'kolom' => 'lajur', 'kolum' => 'lajur', 'kapan' => 'bila',
        'menghitung' => 'mengira', 'dihitung' => 'dikira', 'otomatis' => 'automatik', 'berkas' => 'fail', 'fitur' => 'ciri'],
    // TIDAK termasuk bahasa pasar (tak, kalau, nak, dah): ia juga label data sebenar dalam helaian pelajar ("Tak Hadir",
    // "Dah Bayar") dan menukarnya merosakkan formula (dapatan penyemak 28 Nov 2026). Gaya pasar = arahan + eval sahaja.
];
