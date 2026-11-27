<?php

declare(strict_types=1);

/**
 * Halaman sendiri untuk fungsi Excel yang paling dicari (/excel/reference/<nama>; src/papar/fungsi.php). Skema: docs/REVAMP.md §fungsi.
 * Pilihan fungsi = volum carian Google Malaysia diukur 28 Nov 2026 (vlookup 4,400/bln, formula vlookup 2,400, xlookup 1,900,
 * sumif 880, formula if excel 880, countif 480, index match 320). Sintaks + versi datang dari config/formulas (src/Fungsi.php).
 * EN: en/fungsi.php — kunci, susunan, nama argumen, wajib, kod ralat, berkaitan dan saiz grid SAMA (alat/semak-kandungan.php).
 * Setiap contoh dikira oleh enjin formula laman dalam gerbang (ujian/uji_fungsi.py): hasil mesti sama dengan medan 'hasil'.
 * Grid: baris pertama = tajuk (sel A1); formula merujuk sel grid ini.
 */
$produk = [['Kod', 'Produk', 'Harga (RM)'], ['P001', 'Pen', 2.5], ['P002', 'Buku nota', 7.9], ['P003', 'Fail', 4.2], ['P004', 'Pembaris', 1.5]];
$jualan = [['Wilayah', 'Produk', 'Jualan (RM)'], ['Utara', 'Pen', 1200], ['Selatan', 'Pen', 800], ['Utara', 'Fail', 500],
    ['Timur', 'Pen', 650], ['Utara', 'Pen', 300]];

return [
    'VLOOKUP' => [
        'ringkas' => 'Mencari nilai dalam lajur pertama jadual, kemudian memulangkan nilai daripada lajur lain pada baris yang sama.',
        'argumen' => [
            ['nama' => 'lookup_value', 'wajib' => true, 'terang' => 'Nilai yang dicari, contohnya kod produk. Ia mesti berada dalam lajur pertama <code>table_array</code>.'],
            ['nama' => 'table_array', 'wajib' => true, 'terang' => 'Julat jadual. Lajur pertamanya ialah lajur yang dicari, dan lajur hasil mesti berada di sebelah kanannya.'],
            ['nama' => 'col_index_num', 'wajib' => true, 'terang' => 'Nombor lajur hasil dalam <code>table_array</code>, dikira dari kiri: 1 ialah lajur pertama, 2 lajur kedua dan seterusnya.'],
            ['nama' => 'range_lookup', 'wajib' => false, 'terang' => '<code>FALSE</code> atau <code>0</code> untuk padanan tepat. <code>TRUE</code>, <code>1</code> atau dibiarkan kosong untuk padanan anggaran, dan lajur pertama mesti diisih menaik.'],
        ],
        'contoh' => [
            ['tajuk' => 'Cari harga ikut kod produk', 'grid' => $produk, 'f' => '=VLOOKUP("P003",A2:C5,3,FALSE)', 'hasil' => '4.2',
                'terang' => 'Excel mencari P003 dalam lajur A, kemudian mengambil nilai lajur ketiga (Harga) pada baris yang sama. <code>FALSE</code> memastikan hanya padanan tepat diterima.'],
            ['tajuk' => 'Tukar markah kepada gred (padanan anggaran)', 'grid' => [['Markah minimum', 'Gred'], [0, 'F'], [40, 'D'], [50, 'C'], [65, 'B'], [80, 'A']],
                'f' => '=VLOOKUP(72,A2:B6,2,TRUE)', 'hasil' => 'B',
                'terang' => 'Dengan <code>TRUE</code>, Excel memilih nilai terbesar yang tidak melebihi 72, iaitu 65, lalu memulangkan B. Cara ini hanya betul bila lajur pertama diisih menaik.'],
        ],
        'ralat' => [
            ['kod' => '#N/A', 'terang' => 'Nilai tidak dijumpai dalam lajur pertama. Punca biasa: ruang tambahan dalam data (bersihkan dengan <code>TRIM</code>), nombor yang disimpan sebagai teks, atau kod yang memang tiada.'],
            ['kod' => '#REF!', 'terang' => '<code>col_index_num</code> lebih besar daripada bilangan lajur dalam <code>table_array</code>.'],
            ['kod' => '#VALUE!', 'terang' => '<code>col_index_num</code> kurang daripada 1.'],
        ],
        'petua' => [
            'Letakkan <code>FALSE</code> sebagai argumen terakhir untuk carian kod, nama atau nombor ID. Tanpanya, VLOOKUP menggunakan padanan anggaran dan boleh memulangkan baris yang salah tanpa sebarang ralat.',
            'Kunci julat dengan tanda $ (<code>$A$2:$C$5</code>) sebelum menyalin formula ke bawah, supaya julat tidak beralih.',
            'VLOOKUP tidak boleh mencari ke kiri. Gunakan <code>XLOOKUP</code>, atau <code>INDEX</code> dengan <code>MATCH</code>, bila lajur hasil berada di sebelah kiri lajur carian.',
        ],
        'berkaitan' => ['XLOOKUP', 'INDEX', 'MATCH', 'IFERROR', 'HLOOKUP'],
        'tanya' => 'Kenapa VLOOKUP saya memulangkan #N/A?',
    ],
    'XLOOKUP' => [
        'versi' => 'Microsoft 365 dan Excel 2021 ke atas',
        'ringkas' => 'Mencari nilai dalam satu julat dan memulangkan item pada kedudukan yang sama dalam julat lain. Padanan tepat secara lalai, boleh mencari ke kiri, dan boleh memaparkan teks gantian bila tiada padanan.',
        'argumen' => [
            ['nama' => 'lookup_value', 'wajib' => true, 'terang' => 'Nilai yang dicari.'],
            ['nama' => 'lookup_array', 'wajib' => true, 'terang' => 'Julat satu lajur atau satu baris tempat nilai itu dicari.'],
            ['nama' => 'return_array', 'wajib' => true, 'terang' => 'Julat yang nilainya dipulangkan. Bilangan barisnya mesti sama dengan <code>lookup_array</code>.'],
            ['nama' => 'if_not_found', 'wajib' => false, 'terang' => 'Nilai atau teks yang dipaparkan bila tiada padanan, contohnya <code>"Tiada"</code>. Jika kosong, hasilnya <code>#N/A</code>.'],
            ['nama' => 'match_mode', 'wajib' => false, 'terang' => '<code>0</code> padanan tepat (lalai). <code>-1</code> tepat atau item lebih kecil seterusnya. <code>1</code> tepat atau item lebih besar seterusnya. <code>2</code> padanan kad bebas dengan <code>*</code> dan <code>?</code>.'],
            ['nama' => 'search_mode', 'wajib' => false, 'terang' => '<code>1</code> cari dari item pertama (lalai). <code>-1</code> cari dari item terakhir. <code>2</code> dan <code>-2</code> carian binari atas data yang diisih menaik atau menurun.'],
        ],
        'contoh' => [
            ['tajuk' => 'Cari harga ikut kod produk', 'grid' => $produk, 'f' => '=XLOOKUP("P003",A2:A5,C2:C5,"Tiada")', 'hasil' => '4.2',
                'terang' => 'Excel mencari P003 dalam A2:A5 dan memulangkan nilai pada kedudukan yang sama dalam C2:C5. Tukar P003 kepada P009 untuk melihat teks gantian Tiada.'],
            ['tajuk' => 'Cari ke kiri', 'grid' => $produk, 'f' => '=XLOOKUP("Fail",B2:B5,A2:A5)', 'hasil' => 'P003',
                'terang' => 'Lajur hasil (A) berada di sebelah kiri lajur carian (B). VLOOKUP tidak boleh melakukan carian ini.'],
        ],
        'ralat' => [
            ['kod' => '#N/A', 'terang' => 'Tiada padanan dan <code>if_not_found</code> tidak diisi.'],
            ['kod' => '#VALUE!', 'terang' => '<code>lookup_array</code> dan <code>return_array</code> tidak sama saiz.'],
            ['kod' => '#NAME?', 'terang' => 'Versi Excel itu tiada XLOOKUP, contohnya Excel 2019 dan lebih lama. Gunakan <code>INDEX</code> dengan <code>MATCH</code>.'],
        ],
        'petua' => [
            'XLOOKUP ada dalam Microsoft 365, Excel 2021, Excel 2024 dan Excel untuk web. Fail yang dibuka dalam Excel 2019 memaparkan <code>#NAME?</code>.',
            'Argumen <code>if_not_found</code> menggantikan <code>IFERROR</code> yang biasa dibalut pada VLOOKUP.',
            '<code>return_array</code> boleh mengandungi beberapa lajur. Hasilnya melimpah ke sel di sebelah kanan.',
        ],
        'berkaitan' => ['VLOOKUP', 'XMATCH', 'INDEX', 'MATCH', 'FILTER'],
        'tanya' => 'Bila saya patut menggunakan XLOOKUP dan bukan VLOOKUP?',
    ],
    'IF' => [
        'ringkas' => 'Menguji satu syarat, kemudian memulangkan satu nilai bila syarat itu benar dan nilai lain bila syarat itu salah.',
        'argumen' => [
            ['nama' => 'logical_test', 'wajib' => true, 'terang' => 'Syarat yang dinilai sebagai TRUE atau FALSE, contohnya <code>B2&gt;=50</code>.'],
            ['nama' => 'value_if_true', 'wajib' => true, 'terang' => 'Nilai bila syarat benar. Teks mesti dalam tanda petik, contohnya <code>"Lulus"</code>.'],
            ['nama' => 'value_if_false', 'wajib' => false, 'terang' => 'Nilai bila syarat salah. Jika dibiarkan kosong, hasilnya FALSE.'],
        ],
        'contoh' => [
            ['tajuk' => 'Lulus atau gagal ikut markah', 'grid' => [['Pelajar', 'Markah'], ['Aina', 72], ['Badrul', 45], ['Chong', 50]],
                'f' => '=IF(B2>=50,"Lulus","Gagal")', 'hasil' => 'Lulus',
                'terang' => 'Markah Aina (72) lebih besar atau sama dengan 50, jadi IF memulangkan Lulus. Tukar B2 kepada B3 untuk melihat Gagal.'],
        ],
        'ralat' => [
            ['kod' => '#NAME?', 'terang' => 'Teks ditulis tanpa tanda petik, contohnya <code>=IF(B2&gt;=50,Lulus,Gagal)</code>. Excel menganggap Lulus sebagai nama yang tidak wujud.'],
            ['kod' => 'FALSE', 'terang' => 'Syarat salah dan <code>value_if_false</code> tidak diisi.'],
        ],
        'petua' => [
            'Gabungkan dengan <code>AND</code> atau <code>OR</code> untuk beberapa syarat: <code>=IF(AND(B2&gt;=50,C2="Hadir"),"Lulus","Gagal")</code>.',
            'Untuk lebih daripada dua keputusan, <code>IFS</code> (Excel 2019 dan Microsoft 365) lebih mudah dibaca daripada IF bersarang.',
            'Gunakan <code>""</code> sebagai nilai untuk memaparkan sel kosong.',
        ],
        'berkaitan' => ['IFS', 'AND', 'OR', 'IFERROR', 'COUNTIF'],
        'tanya' => 'Bagaimana menulis IF dengan tiga keputusan?',
    ],
    'IFERROR' => [
        'ringkas' => 'Memulangkan nilai gantian bila formula menghasilkan ralat, dan hasil formula itu sendiri bila tiada ralat.',
        'argumen' => [
            ['nama' => 'value', 'wajib' => true, 'terang' => 'Formula atau nilai yang disemak, contohnya formula VLOOKUP.'],
            ['nama' => 'value_if_error', 'wajib' => true, 'terang' => 'Nilai yang dipaparkan bila <code>value</code> ialah ralat: <code>#N/A</code>, <code>#VALUE!</code>, <code>#REF!</code>, <code>#DIV/0!</code>, <code>#NUM!</code>, <code>#NAME?</code> atau <code>#NULL!</code>.'],
        ],
        'contoh' => [
            ['tajuk' => 'Teks gantian bila carian gagal', 'grid' => $produk, 'f' => '=IFERROR(VLOOKUP("P009",A2:C5,3,FALSE),"Tiada")', 'hasil' => 'Tiada',
                'terang' => 'P009 tiada dalam senarai, jadi VLOOKUP memulangkan <code>#N/A</code> dan IFERROR memaparkan Tiada. Tukar P009 kepada P002 untuk melihat harga sebenar.'],
        ],
        'ralat' => [
            ['kod' => '#DIV/0!', 'terang' => 'Pembahagian dengan sifar, contohnya <code>=A2/B2</code> bila B2 kosong. <code>=IFERROR(A2/B2,0)</code> memaparkan 0.'],
        ],
        'petua' => [
            'IFERROR menyembunyikan SEMUA ralat, termasuk kesilapan sebenar seperti julat yang salah. Untuk carian, <code>IFNA</code> lebih selamat kerana ia hanya menangkap <code>#N/A</code>.',
            'Dalam Microsoft 365 dan Excel 2021 ke atas, XLOOKUP ada argumen <code>if_not_found</code> sendiri, jadi IFERROR tidak diperlukan untuk carian.',
        ],
        'berkaitan' => ['IFNA', 'ISERROR', 'VLOOKUP', 'XLOOKUP'],
        'tanya' => 'Bila menggunakan IFERROR dan bila menggunakan IFNA?',
    ],
    'SUMIF' => [
        'ringkas' => 'Menjumlahkan nilai dalam julat yang memenuhi satu syarat.',
        'argumen' => [
            ['nama' => 'range', 'wajib' => true, 'terang' => 'Julat yang disemak dengan syarat, contohnya lajur Wilayah.'],
            ['nama' => 'criteria', 'wajib' => true, 'terang' => 'Syarat: nilai (<code>"Utara"</code>), perbandingan (<code>"&gt;1000"</code>), kad bebas (<code>"Pen*"</code>) atau rujukan sel (<code>"&gt;"&amp;E1</code>).'],
            ['nama' => 'sum_range', 'wajib' => false, 'terang' => 'Julat yang dijumlahkan. Jika kosong, nilai dalam <code>range</code> itu sendiri dijumlahkan.'],
        ],
        'contoh' => [
            ['tajuk' => 'Jumlah jualan satu wilayah', 'grid' => $jualan, 'f' => '=SUMIF(A2:A6,"Utara",C2:C6)', 'hasil' => '2000',
                'terang' => 'Tiga baris Utara dijumlahkan: 1200 + 500 + 300 = 2000. Cuba <code>=SUMIF(C2:C6,"&gt;=600")</code> untuk jumlah semua jualan 600 ke atas.'],
        ],
        'ralat' => [
            ['kod' => '0', 'terang' => 'Hasil 0 walaupun nampak ada padanan: nombor dalam <code>sum_range</code> disimpan sebagai teks, atau data mengandungi ruang tambahan.'],
        ],
        'petua' => [
            'Susunan argumen SUMIF ialah <code>range</code>, <code>criteria</code>, <code>sum_range</code>. SUMIFS pula bermula dengan <code>sum_range</code>.',
            'Operator dalam syarat mesti dalam tanda petik dan disambung dengan &amp; bila merujuk sel: <code>"&gt;="&amp;E1</code>.',
            'Syarat tidak membezakan huruf besar dan kecil: "utara" sepadan dengan "Utara".',
        ],
        'berkaitan' => ['SUMIFS', 'COUNTIF', 'AVERAGEIF', 'SUM'],
        'tanya' => 'Bagaimana menggunakan SUMIF dengan syarat tarikh?',
    ],
    'SUMIFS' => [
        'ringkas' => 'Menjumlahkan nilai yang memenuhi SEMUA syarat yang diberi, contohnya wilayah Utara dan produk Pen.',
        'argumen' => [
            ['nama' => 'sum_range', 'wajib' => true, 'terang' => 'Julat yang dijumlahkan.'],
            ['nama' => 'criteria_range1', 'wajib' => true, 'terang' => 'Julat pertama yang disemak.'],
            ['nama' => 'criteria1', 'wajib' => true, 'terang' => 'Syarat untuk <code>criteria_range1</code>.'],
            ['nama' => 'criteria_range2, criteria2, …', 'wajib' => false, 'terang' => 'Pasangan julat dan syarat seterusnya, sehingga 127 pasangan. Semua julat mesti sama saiz.'],
        ],
        'contoh' => [
            ['tajuk' => 'Jumlah jualan ikut dua syarat', 'grid' => $jualan, 'f' => '=SUMIFS(C2:C6,A2:A6,"Utara",B2:B6,"Pen")', 'hasil' => '1500',
                'terang' => 'Hanya baris yang Utara dan Pen dijumlahkan: 1200 + 300 = 1500. Baris Utara dengan produk Fail tidak dikira.'],
        ],
        'ralat' => [
            ['kod' => '#VALUE!', 'terang' => 'Julat tidak sama saiz, contohnya <code>C2:C6</code> dengan <code>A2:A5</code>.'],
        ],
        'petua' => [
            'Semua syarat mesti benar pada baris yang sama. Untuk "atau", tambah dua SUMIFS: <code>=SUMIFS(C2:C6,A2:A6,"Utara")+SUMIFS(C2:C6,A2:A6,"Timur")</code>.',
            'Untuk julat tarikh, letakkan dua syarat pada lajur yang sama: <code>"&gt;="&amp;E1</code> dan <code>"&lt;="&amp;E2</code>.',
            '<code>sum_range</code> ialah argumen pertama, berbeza daripada SUMIF.',
        ],
        'berkaitan' => ['SUMIF', 'COUNTIFS', 'AVERAGEIFS', 'SUMPRODUCT'],
        'tanya' => 'Bagaimana menggunakan SUMIFS dengan dua kriteria?',
    ],
    'COUNTIF' => [
        'ringkas' => 'Mengira bilangan sel dalam julat yang memenuhi satu syarat.',
        'argumen' => [
            ['nama' => 'range', 'wajib' => true, 'terang' => 'Julat yang dikira.'],
            ['nama' => 'criteria', 'wajib' => true, 'terang' => 'Syarat: teks (<code>"Utara"</code>), perbandingan (<code>"&gt;=50"</code>), kad bebas (<code>"P*"</code>) atau rujukan sel.'],
        ],
        'contoh' => [
            ['tajuk' => 'Kira baris satu wilayah', 'grid' => $jualan, 'f' => '=COUNTIF(A2:A6,"Utara")', 'hasil' => '3',
                'terang' => 'Tiga sel dalam A2:A6 bertulis Utara. Cuba <code>=COUNTIF(C2:C6,"&gt;=800")</code> untuk mengira jualan 800 ke atas.'],
        ],
        'ralat' => [
            ['kod' => '0', 'terang' => 'Hasil 0 walaupun nampak ada padanan: data mengandungi ruang tambahan, atau nombor disimpan sebagai teks bila syarat ialah perbandingan nombor.'],
        ],
        'petua' => [
            'COUNTIF tidak membezakan huruf besar dan kecil.',
            'Untuk mengira sel yang tidak kosong, gunakan <code>"&lt;&gt;"</code> sebagai syarat, atau <code>COUNTA</code>.',
            'Untuk beberapa syarat sekali gus, gunakan <code>COUNTIFS</code>.',
        ],
        'berkaitan' => ['COUNTIFS', 'COUNTA', 'SUMIF', 'COUNTBLANK'],
        'tanya' => 'Bagaimana mengira bilangan pelajar yang lulus?',
    ],
    'COUNTIFS' => [
        'ringkas' => 'Mengira baris yang memenuhi SEMUA syarat yang diberi.',
        'argumen' => [
            ['nama' => 'criteria_range1', 'wajib' => true, 'terang' => 'Julat pertama yang disemak.'],
            ['nama' => 'criteria1', 'wajib' => true, 'terang' => 'Syarat untuk <code>criteria_range1</code>.'],
            ['nama' => 'criteria_range2, criteria2, …', 'wajib' => false, 'terang' => 'Pasangan julat dan syarat seterusnya, sehingga 127 pasangan. Semua julat mesti sama saiz.'],
        ],
        'contoh' => [
            ['tajuk' => 'Kira baris ikut dua syarat', 'grid' => $jualan, 'f' => '=COUNTIFS(A2:A6,"Utara",C2:C6,">=500")', 'hasil' => '2',
                'terang' => 'Baris Utara dengan jualan 500 ke atas ialah 1200 dan 500. Baris Utara bernilai 300 tidak dikira.'],
        ],
        'ralat' => [
            ['kod' => '#VALUE!', 'terang' => 'Julat tidak sama saiz.'],
        ],
        'petua' => [
            'Semua syarat mesti benar pada baris yang sama.',
            'Dua syarat pada lajur yang sama memberi julat nilai: <code>=COUNTIFS(C2:C6,"&gt;=500",C2:C6,"&lt;=1000")</code>.',
        ],
        'berkaitan' => ['COUNTIF', 'SUMIFS', 'AVERAGEIFS'],
        'tanya' => 'Bagaimana menggunakan COUNTIFS dengan julat tarikh?',
    ],
    'INDEX' => [
        'ringkas' => 'Memulangkan nilai pada kedudukan tertentu dalam julat, ikut nombor baris dan nombor lajur.',
        'argumen' => [
            ['nama' => 'array', 'wajib' => true, 'terang' => 'Julat atau tatasusunan.'],
            ['nama' => 'row_num', 'wajib' => true, 'terang' => 'Nombor baris dalam julat, dikira dari atas julat itu, bukan dari baris 1 lembaran kerja.'],
            ['nama' => 'column_num', 'wajib' => false, 'terang' => 'Nombor lajur dalam julat. Untuk mengambil satu sel daripada julat berbilang lajur, isi kedua-dua <code>row_num</code> dan <code>column_num</code>.'],
        ],
        'contoh' => [
            ['tajuk' => 'Ambil item ketiga', 'grid' => $produk, 'f' => '=INDEX(B2:B5,3)', 'hasil' => 'Fail',
                'terang' => 'Item ketiga dalam B2:B5 ialah Fail.'],
            ['tajuk' => 'INDEX dengan MATCH (cari ke kiri)', 'grid' => $produk, 'f' => '=INDEX(A2:A5,MATCH("Fail",B2:B5,0))', 'hasil' => 'P003',
                'terang' => '<code>MATCH</code> memberi kedudukan Fail dalam B2:B5, iaitu 3, lalu INDEX mengambil item ketiga dalam A2:A5. Gabungan ini berfungsi dalam semua versi Excel dan boleh mencari ke kiri.'],
        ],
        'ralat' => [
            ['kod' => '#REF!', 'terang' => '<code>row_num</code> atau <code>column_num</code> melebihi saiz julat.'],
        ],
        'petua' => [
            '<code>row_num</code> dikira dalam julat: dalam B2:B5, baris 1 ialah B2.',
            'INDEX dengan MATCH ialah pengganti XLOOKUP untuk Excel 2019 dan lebih lama.',
        ],
        'berkaitan' => ['MATCH', 'XLOOKUP', 'VLOOKUP', 'CHOOSE'],
        'tanya' => 'Bagaimana INDEX dan MATCH bekerja bersama?',
    ],
    'MATCH' => [
        'ringkas' => 'Memulangkan kedudukan sesuatu nilai dalam julat sebagai nombor, bukan nilai itu sendiri.',
        'argumen' => [
            ['nama' => 'lookup_value', 'wajib' => true, 'terang' => 'Nilai yang dicari.'],
            ['nama' => 'lookup_array', 'wajib' => true, 'terang' => 'Satu lajur atau satu baris tempat nilai itu dicari.'],
            ['nama' => 'match_type', 'wajib' => false, 'terang' => '<code>0</code> padanan tepat. <code>1</code> atau kosong: nilai terbesar yang kurang daripada atau sama dengan <code>lookup_value</code>, dan julat mesti diisih menaik. <code>-1</code>: nilai terkecil yang lebih besar daripada atau sama dengan <code>lookup_value</code>, dan julat mesti diisih menurun.'],
        ],
        'contoh' => [
            ['tajuk' => 'Kedudukan kod dalam senarai', 'grid' => $produk, 'f' => '=MATCH("P003",A2:A5,0)', 'hasil' => '3',
                'terang' => 'P003 berada di kedudukan ketiga dalam A2:A5. Kedudukan dikira dalam julat, bukan nombor baris lembaran kerja (baris 4).'],
        ],
        'ralat' => [
            ['kod' => '#N/A', 'terang' => 'Tiada padanan, atau <code>match_type</code> 1 atau -1 digunakan atas data yang tidak diisih.'],
        ],
        'petua' => [
            'Letakkan <code>0</code> sebagai <code>match_type</code> untuk kod, nama dan ID. Nilai lalainya ialah 1 (padanan anggaran).',
            'Dalam Microsoft 365 dan Excel 2021 ke atas, <code>XMATCH</code> menggunakan padanan tepat secara lalai.',
        ],
        'berkaitan' => ['INDEX', 'XMATCH', 'VLOOKUP', 'XLOOKUP'],
        'tanya' => 'Apakah beza MATCH dan XMATCH?',
    ],
];
