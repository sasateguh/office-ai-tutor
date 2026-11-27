<?php
/**
 * Halaman satu fungsi Excel (/excel/reference/<nama>): kandungan config/pek/excel/[en/]fungsi.php; versi + kategori daripada
 * config/formulas (src/Fungsi.php); sintaks dijana daripada argumen halaman. Contoh boleh disunting dikira oleh enjin formula yang sama dengan makmal + latihan
 * (assets/js/fungsi.js); tanpa JS, hasil yang dijangka dipapar. Set latihan dipaut bila jawapan kanoniknya menggunakan fungsi ini.
 */
require_once __DIR__ . '/../Fungsi.php';
$e = [Papar::class, 'e'];
$f = [Papar::class, 'f'];
$bhs = Bahasa::kod();
$d = Laluan::fungsi($subjekId, $bhs)[$fungsi];
// medan hilang (fail data/kandungan yang lama atau separa) = kosong, bukan amaran PHP (dapatan penyemak 28 Nov 2026)
$d += ['ringkas' => '', 'argumen' => [], 'contoh' => [], 'ralat' => [], 'petua' => [], 'berkaitan' => [], 'tanya' => ''];
$d['contoh'] = array_values(array_map(fn($c) => $c + ['tajuk' => '', 'terang' => '', 'hasil' => ''],
    array_filter($d['contoh'], fn($c) => !empty($c['grid']) && is_array($c['grid'][0] ?? null) && isset($c['f']))));
$d['argumen'] = array_map(fn($a) => $a + ['nama' => '', 'wajib' => false, 'terang' => ''], $d['argumen']);
$d['ralat'] = array_map(fn($r) => $r + ['kod' => '', 'terang' => ''], $d['ralat']);
$info = current(array_filter(Fungsi::semua($bhs), fn($r) => $r['name'] === $fungsi)) ?: ['syntax' => $fungsi . '()', 'cat' => '', 'version' => ''];
$semuaFungsi = array_column(Fungsi::semua($bhs), null, 'name');
$adaHalaman = Laluan::fungsi($subjekId, $bhs);
$slug = fn(string $n) => strtolower(trim((string) preg_replace('/[^A-Za-z0-9]+/', '-', $n), '-'));
$urlFungsi = fn(string $n) => isset($adaHalaman[$n]) ? Laluan::fungsiUrl($subjekId, $n) : Laluan::subjek($subjekId, 'reference') . '#fn-' . $slug($n);
// sintaks dijana daripada argumen halaman ini (nama rasmi Microsoft) supaya sepadan dengan senarai Argumen di bawahnya
$sintaks = Fungsi::sintaks($fungsi, $d['argumen']);
$versi = isset($d['versi']) ? (string) $d['versi'] : match ($info['version'] ?? '') {
    '365' => 'Microsoft 365', 'legacy' => t('fn.lama'), '', '2007' => t('fn.hal.versi_semua'), default => 'Excel ' . $info['version'],
};

$tajuk = t('fn.hal.tajuk', ['nama' => $fungsi]);
$huraian = Papar::polos($d['ringkas']);
$seo = false;
$simbol = true;
$skrip = ['/assets/vendor/formula.min.js', '/assets/js/formula-enjin.js', '/assets/js/fungsi.js'];
$data = ['contoh' => array_map(fn($c) => ['grid' => $c['grid'], 'f' => $c['f']], $d['contoh'])];

// set latihan yang jawapan kanoniknya menggunakan fungsi ini (dikira; bukan senarai tangan)
$setLatihan = [];
foreach (Kandungan::baca($subjekId, 'latihan', $bhs) as $sid => $set) {
    $n = count(array_filter($set['questions'] ?? [], fn($q) => preg_match('/(?<![A-Z.])' . preg_quote($fungsi, '/') . '\s*\(/i', (string) ($q['canonical'] ?? ''))));
    if ($n > 0) {
        $setLatihan[] = [$sid, Papar::polos($set['name'] ?? $sid), $n];
    }
}
usort($setLatihan, fn($a, $b) => $b[2] <=> $a[2]);

$urlRujukan = Laluan::subjek($subjekId, 'reference');
$remah = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Excel', 'item' => (require __DIR__ . '/../../config/laman.php')['url'] . Laluan::subjek($subjekId)],
    ['@type' => 'ListItem', 'position' => 2, 'name' => t('hal.reference.excel'), 'item' => (require __DIR__ . '/../../config/laman.php')['url'] . $urlRujukan],
    ['@type' => 'ListItem', 'position' => 3, 'name' => $fungsi],
]];
?>
<script type="application/ld+json"><?= json_encode($remah, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>

<div class="bekas max-w-4xl pt-8">
  <nav aria-label="<?= te('fn.hal.remah') ?>" class="text-sm text-muted">
    <ol class="flex flex-wrap items-center gap-1.5">
      <li><a class="inline-flex items-center min-h-6 hover:text-ink" href="<?= Laluan::subjek($subjekId) ?>">Excel</a></li>
      <li aria-hidden="true"><?= Papar::ikon('chevron-right', 'w-3.5 h-3.5') ?></li>
      <li><a class="inline-flex items-center min-h-6 hover:text-ink" href="<?= $urlRujukan ?>"><?= te('hal.reference.excel') ?></a></li>
      <li aria-hidden="true"><?= Papar::ikon('chevron-right', 'w-3.5 h-3.5') ?></li>
      <li aria-current="page" class="font-mono text-ink-2"><?= $e($fungsi) ?></li>
    </ol>
  </nav>

  <header class="mt-6">
    <p class="eyebrow-aksen"><?= te('fn.hal.eyebrow') ?></p>
    <h1 class="mt-3 text-h1 font-mono tracking-[-0.03em]"><?= $e($fungsi) ?></h1>
    <p class="mt-4 text-ink-2 text-[1.0625rem] leading-relaxed max-w-[62ch]"><?= $f($d['ringkas']) ?></p>
    <ul class="mt-5 flex flex-wrap gap-2">
      <li class="lencana"><?= $e($versi) ?></li>
      <?php if (!empty($info['cat'])): ?><li class="lencana"><?= te("fn.kat.{$info['cat']}") ?></li><?php endif; ?>
    </ul>
  </header>

  <section class="mt-8" aria-labelledby="fn-sintaks">
    <h2 id="fn-sintaks" class="text-sm font-medium text-ink-2"><?= te('fn.hal.sintaks') ?></h2>
    <p class="mt-2 rounded-xl border border-line bg-surface-2 p-3.5 sm:p-4"><code class="font-mono text-[0.9375rem] leading-relaxed break-words"><?= $e($sintaks) ?></code></p>
  </section>

  <section class="mt-12" aria-labelledby="fn-argumen">
    <h2 id="fn-argumen" class="text-h3"><?= te('fn.hal.argumen') ?></h2>
    <dl class="mt-4 kad-timbul divide-y divide-line">
      <?php foreach ($d['argumen'] as $a): ?>
      <div class="fn-arg p-4 sm:p-6 grid gap-1.5 min-w-0">
        <dt class="min-w-0 flex flex-wrap items-center gap-2">
          <code class="font-mono text-[0.875rem] font-semibold text-ink break-words"><?= $e($a['nama']) ?></code>
          <span class="text-xs <?= $a['wajib'] ? 'text-accent-ink font-medium' : 'text-muted' ?>"><?= te($a['wajib'] ? 'fn.hal.wajib' : 'fn.hal.pilihan') ?></span>
        </dt>
        <dd class="min-w-0 text-[0.9375rem] text-ink-2 leading-relaxed"><?= $f($a['terang']) ?></dd>
      </div>
      <?php endforeach; ?>
    </dl>
  </section>

  <section class="mt-12" aria-labelledby="fn-cuba">
    <h2 id="fn-cuba" class="text-h3"><?= te('fn.hal.cuba') ?></h2>
    <p class="mt-2 text-sm text-ink-2 max-w-[62ch]"><?= te('fn.hal.cuba_nota') ?></p>
    <div class="mt-5 space-y-6">
      <?php foreach ($d['contoh'] as $i => $c): $lajur = max(array_map(fn($r) => is_array($r) ? count($r) : 0, $c['grid'])); ?>
      <article class="kad-timbul overflow-hidden min-w-0" data-contoh="<?= $i ?>">
        <h3 class="px-4 pt-4 sm:p-6 sm:pb-0 font-semibold tracking-tight"><?= $f($c['tajuk']) ?></h3>
        <div class="tatal-x mt-3 border-t border-b border-line" tabindex="0" role="region" aria-label="<?= te('fn.hal.data') ?>: <?= $e(Papar::polos($c['tajuk'])) ?>">
          <table class="hamparan w-full">
            <thead><tr><td></td><?php for ($k = 0; $k < $lajur; $k++): ?><th scope="col"><?= chr(65 + $k) ?></th><?php endfor; ?></tr></thead>
            <tbody>
              <?php foreach ($c['grid'] as $b => $baris): ?>
              <tr><th scope="row"><?= $b + 1 ?></th><?php for ($k = 0; $k < $lajur; $k++): $v = $baris[$k] ?? ''; ?><td class="<?= $b === 0 ? 'tajuk' : (is_int($v) || is_float($v) ? 'nombor' : '') ?>"><?= $e(is_float($v) || is_int($v) ? (string) $v : $v) ?></td><?php endfor; ?></tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="p-4 sm:p-6">
          <label for="fx-<?= $i ?>" class="block text-sm font-medium mb-2"><?= te('fn.hal.formula') ?></label>
          <div class="medan-fx">
            <span class="medan-fx-fx" aria-hidden="true">fx</span>
            <input id="fx-<?= $i ?>" type="text" value="<?= $e($c['f']) ?>" autocomplete="off" autocapitalize="off" autocorrect="off" spellcheck="false" data-simbol>
          </div>
          <p class="mt-3 flex flex-wrap items-baseline gap-x-2 gap-y-1">
            <span class="text-sm text-ink-2"><?= te('fn.hal.hasil') ?></span>
            <output for="fx-<?= $i ?>" class="font-mono text-[1.0625rem] font-semibold text-accent-ink" data-hasil aria-live="polite"><?= $e($c['hasil']) ?></output>
            <button type="button" class="ml-auto btn btn-sm btn-hantu" data-set-semula hidden><?= Papar::ikon('rotate-ccw') ?><?= te('fn.hal.set_semula') ?></button>
          </p>
          <p class="mt-3 text-[0.9375rem] text-ink-2 leading-relaxed"><?= $f($c['terang']) ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="mt-12" aria-labelledby="fn-ralat">
    <h2 id="fn-ralat" class="text-h3"><?= te('fn.hal.ralat') ?></h2>
    <ul class="mt-4 grid gap-3">
      <?php foreach ($d['ralat'] as $r): ?>
      <li class="kad-timbul p-4 sm:p-6 flex gap-3.5 min-w-0">
        <code class="shrink-0 self-start rounded-md bg-err-soft text-err px-2 py-1 font-mono text-[0.8125rem] font-semibold"><?= $e($r['kod']) ?></code>
        <p class="min-w-0 text-[0.9375rem] text-ink-2 leading-relaxed"><?= $f($r['terang']) ?></p>
      </li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section class="mt-12" aria-labelledby="fn-petua">
    <h2 id="fn-petua" class="text-h3"><?= te('fn.hal.petua') ?></h2>
    <ul class="mt-4 space-y-3">
      <?php foreach ($d['petua'] as $p): ?>
      <li class="flex gap-3 text-[0.9375rem] text-ink-2 leading-relaxed"><?= Papar::ikon('lightbulb', 'w-4 h-4 mt-1 shrink-0 text-accent') ?><span class="min-w-0"><?= $f($p) ?></span></li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section class="mt-12" aria-labelledby="fn-berkaitan">
    <h2 id="fn-berkaitan" class="text-h3"><?= te('fn.hal.berkaitan') ?></h2>
    <ul class="mt-4 flex flex-wrap gap-2">
      <?php foreach ($d['berkaitan'] as $n): if (!isset($semuaFungsi[$n])) continue; ?>
      <li><a class="cip font-mono" href="<?= $e($urlFungsi($n)) ?>"><?= $e($n) ?></a></li>
      <?php endforeach; ?>
      <li><a class="cip" href="<?= $urlRujukan ?>"><?= te('fn.hal.semua') ?></a></li>
    </ul>
  </section>

  <section class="mt-12 grid gap-4 sm:grid-cols-2" aria-label="<?= te('fn.hal.seterusnya') ?>" data-cta-tutor>
    <?php if ($setLatihan): ?>
    <div class="kad-timbul p-5 sm:p-6 min-w-0">
      <span class="jubin jubin-sm" aria-hidden="true"><?= Papar::ikon('square-check-big', 'w-4 h-4') ?></span>
      <h2 class="mt-4 font-semibold tracking-tight"><?= te('fn.hal.latihan', ['nama' => $fungsi]) ?></h2>
      <ul class="mt-3 space-y-1">
        <?php foreach (array_slice($setLatihan, 0, 3) as [$sid, $nama, $n]): ?>
        <li><a class="pautan-jejak group" href="<?= Laluan::subjek($subjekId, 'practice') ?>#<?= $e($sid) ?>"><span class="min-w-0"><?= $e($nama) ?></span><span class="text-xs text-muted shrink-0"><?= te('fn.hal.latihan_n', ['n' => $n]) ?></span></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
    <div class="kad-timbul p-5 sm:p-6 min-w-0 flex flex-col">
      <span class="jubin jubin-sm" aria-hidden="true"><?= Papar::ikon('message-square', 'w-4 h-4') ?></span>
      <h2 class="mt-4 font-semibold tracking-tight"><?= te('fn.hal.tanya', ['nama' => $fungsi]) ?></h2>
      <?php if ($d['tanya'] !== ''): ?><p class="mt-2 text-sm text-ink-2 flex-1">“<?= $e($d['tanya']) ?>”</p><?php else: ?><span class="flex-1"></span><?php endif; ?>
      <a class="mt-4 btn btn-utama self-start" href="<?= Laluan::subjek($subjekId, 'tutor') ?><?= $d['tanya'] !== '' ? '#q=' . rawurlencode($d['tanya']) : '' ?>"><?= te('tutor.tanya') ?><?= Papar::ikon('arrow-right') ?></a>
    </div>
  </section>
</div>
