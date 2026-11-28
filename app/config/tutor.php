<?php

declare(strict_types=1);

/**
 * Tutor AI: nilai yang boleh diubah tanpa menyentuh kod (dibaca oleh src/Tutor.php). Ubah → jalankan excel/alat/eval-tutor.py.
 */
return [
    // Butang tutor terapung (panel perbualan, src/papar/_widget.php) pada halaman ini sahaja, dari lebar 640 px. 'reference' termasuk
    // halaman fungsi /<subjek>/reference/<nama>. Di telefon ia DISOROK: diukur 28 Nov 2026 (WebKit iPhone 13) ia menutup cip penapis
    // /formulas dan senarai kandungan /cheatsheet sebaik dibuka, dan butang Salin semasa menatal — pintu tutor telefon = butang
    // Tutor di bar atas (_bingkai.php). Latihan TIDAK: setiap soalan sudah ada butang "Tanya tutor" yang membawa soalan itu.
    'widget_halaman' => ['cheatsheet', 'formulas', 'reference'],
    // RUJUKAN TERSEMAK dalam arahan sistem: entri laman (rujukan ciri, rujukan pantas, fungsi) yang paling sepadan dengan soalan.
    'rujukan_had' => 3,          // bilangan entri paling banyak (had token seminit Groq ~8K setiap kunci)
    'rujukan_aksara' => 300,     // had aksara setiap entri
    // Skor entri = jumlah berat kata soalan yang sepadan (berat = kejarangan kata dalam korpus, IDF; padanan dalam isi × berat_isi).
    // Entri dimasukkan bila skor ≥ nisbah × jumlah berat kata soalan: satu kata umum yang sama ("cell", "sheet") tidak mencukupi.
    'rujukan_nisbah' => 0.75,    // diukur 28 Nov 2026 atas 25 soalan: 0.5 = masih 6 rujukan palsu, 0.75 = 1 lemah, yang betul kekal
    'rujukan_berat_isi' => 0.5,
    'rujukan_kata_atas' => 4,    // maklumat soalan = jumlah berat 4 kata paling jarang (soalan panjang tetap boleh mendapat rujukan)
    'rujukan_kata_min' => 2,     // kata soalan berbeza yang mesti sepadan (kata majmuk = 2); soalan satu kata: 1
    // Nama fungsi yang DIKIRA walaupun ditaip huruf kecil (vlookup, index match). Fungsi lain hanya bila HURUF BESAR atau diikuti "(":
    // perkataan biasa seperti sign, drop, type, sheet, text, find, value, decimal, count JANGAN masuk (dapatan penyemak 28 Nov 2026).
    'fungsi_kecil' => ['VLOOKUP', 'XLOOKUP', 'HLOOKUP', 'SUMIF', 'SUMIFS', 'COUNTIF', 'COUNTIFS', 'COUNTA', 'COUNTBLANK', 'AVERAGEIF',
        'AVERAGEIFS', 'IFERROR', 'IFNA', 'INDEX', 'MATCH', 'XMATCH', 'SUMPRODUCT', 'TEXTJOIN', 'CONCATENATE', 'CONCAT', 'DATEDIF',
        'NETWORKDAYS', 'EOMONTH', 'EDATE', 'SUM', 'AVERAGE', 'ROUND', 'ROUNDUP', 'ROUNDDOWN', 'TRIM', 'PROPER', 'SUBTOTAL'],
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
