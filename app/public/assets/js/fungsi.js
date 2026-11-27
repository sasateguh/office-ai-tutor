// Halaman satu fungsi (src/papar/fungsi.php): setiap [data-contoh] = grid + formula boleh disunting, dikira oleh enjin yang sama
// dengan makmal + latihan (formula-enjin.js). window.DATA.contoh[i] = { grid, f }. Tanpa JS: hasil yang dijangka kekal dipapar.
(function () {
    const E = window.EnjinFormula;
    const D = (window.DATA || {}).contoh || [];
    if (!E) return;
    document.querySelectorAll('[data-contoh]').forEach((el) => {
        const c = D[Number(el.dataset.contoh)];
        const input = el.querySelector('input');
        const out = el.querySelector('[data-hasil]');
        const semula = el.querySelector('[data-set-semula]');
        if (!c || !input || !out) return;
        function kira() {
            const f = input.value.trim();
            semula && (semula.hidden = input.value === c.f);
            if (!f) { out.textContent = ''; return; }
            let v;
            try { v = E.nilai(f.startsWith('=') ? f : '=' + f, c.grid); } catch (e) { v = { ralat: '#VALUE!' }; }
            out.textContent = E.papar(v);
            out.classList.toggle('text-err', E.isRalat(v));
            out.classList.toggle('text-accent-ink', !E.isRalat(v));
        }
        input.addEventListener('input', kira);
        semula && semula.addEventListener('click', () => { input.value = c.f; kira(); input.focus(); });
        kira();
    });
})();
