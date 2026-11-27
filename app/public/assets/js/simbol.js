// Jalur simbol formula untuk skrin sentuh. Papan kekunci telefon perlu bertukar mod untuk SETIAP = ( ) , : $ " (iOS: dua ketik
// untuk =), jadi menaip =SUMIF(A2:A6,"Utara",C2:C6) di telefon lambat. Bila medan input[data-simbol] aktif, jalur ini muncul tepat
// di bawahnya, berbalut (tiada tatal mendatar: semua simbol kelihatan). Sisipan pada KETIK sahaja (pointerup di butang yang sama,
// gerakan < 10 px), bukan pointerdown: tatal yang bermula atas butang tidak menyisip apa-apa (dapatan penyemak 28 Nov 2026).
// pointerdown/mousedown preventDefault supaya fokus kekal dalam medan dan papan kekunci tidak tertutup.
// Butang tabindex=-1: pengguna papan kekunci tidak memerlukan jalur ini, dan Tab dari medan terus ke butang Semak.
// aria-live="off": di halaman latihan jalur berada dalam kad soalan aria-live — perubahan cadangan tidak dibacakan.
// Cadangan nama fungsi: window.FUNGSI_NAMA (dari _bingkai.php bila templat menetapkan $simbol), paling banyak 3, yang kerap
// digunakan dahulu. Peristiwa 'input' dihantar selepas setiap sisipan supaya pratonton/hasil halaman dikira semula.
(function () {
    if (!window.matchMedia || !matchMedia('(pointer: coarse)').matches) return;
    const T = (window.LAMAN || {}).T || {};
    const SIMBOL = ['=', '(', ')', ',', ':', '$', '"', '&', '>', '<', '*', '/'];
    const NAMA = Array.isArray(window.FUNGSI_NAMA) ? window.FUNGSI_NAMA : [];
    const esc = (t) => String(t).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    let bar = null, aktif = null, lukisan = '';

    function separa() {
        // nama fungsi yang sedang ditaip: huruf selepas awal formula, ( , operator atau ruang
        const i = aktif, s = i.selectionStart == null ? i.value.length : i.selectionStart;
        const m = /(^|[=(,;+\-*/&<>^ ])([A-Za-z][A-Za-z0-9.]{0,15})$/.exec(i.value.slice(0, s));
        return m && i.value.trim().startsWith('=') ? m[2] : '';
    }
    function lukis() {
        const p = separa().toUpperCase();
        const cad = p ? NAMA.filter((n) => n.startsWith(p) && n !== p).slice(0, 3) : [];
        const kunci = p.length + '|' + cad.join(',');
        if (kunci === lukisan && bar.childElementCount) return;   // tiada perubahan: jangan bina semula DOM
        lukisan = kunci;
        bar.innerHTML = cad.map((n) => `<button type="button" tabindex="-1" class="cip-fn" data-t="${esc(n)}(" data-ganti="${p.length}">${esc(n)}</button>`).join('')
            + SIMBOL.map((x) => `<button type="button" tabindex="-1" data-t="${esc(x)}" aria-label="${esc((T['js.simbol.taip'] || 'Taip {s}').replace('{s}', x))}">${esc(x)}</button>`).join('');
    }
    function sisip(t, ganti) {
        const i = aktif;
        if (ganti !== undefined) {
            // cip fungsi: nama separa dikira semula pada kursor SEMASA. Kursor boleh beralih (ketik dalam medan) tanpa peristiwa
            // 'input', jadi bilangan yang disimpan semasa lukis() boleh basi dan memadam aksara lain (dapatan penyemak 28 Nov 2026:
            // "=SU", kursor ke 1, ketik SUM → "SUM(SU", tanda = hilang).
            const p = separa().toUpperCase();
            ganti = p && t.toUpperCase().startsWith(p) ? p.length : 0;
        }
        const s = i.selectionStart == null ? i.value.length : i.selectionStart, e = i.selectionEnd == null ? s : i.selectionEnd;
        i.setRangeText(t, Math.max(0, s - (Number(ganti) || 0)), e, 'end');
        if (document.activeElement !== i) i.focus({ preventScroll: true });
        i.dispatchEvent(new Event('input', { bubbles: true }));
        lukis();
    }
    function bina() {
        bar = document.createElement('div');
        bar.className = 'jalur-simbol';
        bar.setAttribute('role', 'toolbar');
        bar.setAttribute('aria-live', 'off');
        bar.setAttribute('aria-label', T['js.simbol.label'] || 'Simbol formula');
        // ketik = pointerdown + pointerup pada butang yang sama, bergerak < 10 px; tatal halaman yang bermula di sini = pointercancel
        // atau gerakan besar = tiada sisipan. click (detail 0) = papan kekunci / teknologi bantuan.
        let tekan = null;
        bar.addEventListener('pointerdown', (e) => {
            const b = e.target.closest('button');
            if (!b) return;
            e.preventDefault();   // fokus kekal dalam medan → papan kekunci tidak tertutup
            tekan = { b, x: e.clientX, y: e.clientY };
        });
        bar.addEventListener('pointerup', (e) => {
            const t = tekan;
            tekan = null;
            const b = e.target.closest('button');
            if (t && aktif && b === t.b && Math.abs(e.clientX - t.x) < 10 && Math.abs(e.clientY - t.y) < 10) sisip(b.dataset.t, b.dataset.ganti);
        });
        bar.addEventListener('pointercancel', () => { tekan = null; });
        bar.addEventListener('mousedown', (e) => e.preventDefault());
        bar.addEventListener('click', (e) => {
            const b = e.target.closest('button');
            if (b && aktif && e.detail === 0) sisip(b.dataset.t, b.dataset.ganti);
        });
    }
    document.addEventListener('focusin', (e) => {
        const i = e.target.closest ? e.target.closest('input[data-simbol]') : null;
        if (!i) return;
        aktif = i;
        if (!bar) bina();
        const tempat = i.closest('.medan-fx') || i.parentElement;
        if (tempat.nextElementSibling !== bar) tempat.insertAdjacentElement('afterend', bar);
        lukisan = '';
        lukis();
        bar.hidden = false;
    });
    document.addEventListener('focusout', (e) => {
        if (e.target !== aktif) return;
        setTimeout(() => {
            const f = document.activeElement;
            if (aktif && f !== aktif && !(bar && bar.contains(f))) { if (bar) bar.hidden = true; aktif = null; }
        }, 200);
    });
    document.addEventListener('input', (e) => { if (aktif && e.target === aktif) lukis(); });
    // kursor beralih tanpa menaip (ketik di tengah formula): cadangan fungsi ikut kedudukan baharu
    document.addEventListener('selectionchange', () => { if (aktif && bar && !bar.hidden && document.activeElement === aktif) lukis(); });
})();
