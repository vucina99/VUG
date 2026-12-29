<?php
/**
 * Kartica projekta — deljena između sekcije #projects na početnoj i
 * stranice /projekti. Akcentne boje projekta idu kroz inline --a1/--a2,
 * pa CSS (.pf-card) ne mora ništa da zna o pojedinačnom projektu.
 *
 * Zahteva (definisati PRE require-a):
 *   $p     — projekat iz vug_projects()
 *   $base  — bazna putanja bez / na kraju
 *   $lang  — 'sr' | 'en'
 *   $t     — jezički niz
 *
 * Opciono:
 *   $lazy  — lazy-load slike  [default true]
 *   $card_note — rečenica umesto taglajna, posebna za stranicu na kojoj je kartica
 *                 (izdvojeni projekti na početnoj i landing stranicama, 2026-12-25)
 *   $card_h    — nivo naslova kartice [default 'h3']
 *   $card_sizes — `sizes` za srcset (mreža od 3 kolone ima uže kartice) [default 2 kolone]
 *
 * Sve kartice su ISTE veličine (.pf-grid: 2 kolone + grid-auto-rows:1fr),
 * pa kartica ne prima nikakvu širinu.
 */
$lazy = $lazy ?? true;
$card_h = $card_h ?? 'h3';
$card_sizes = $card_sizes ?? '(min-width: 1200px) 600px, (min-width: 768px) 48vw, 92vw';
$card_text = (isset($card_note) && $card_note !== '') ? $card_note : $p['tagline'];
$href = vug_project_url($base, $lang, $p['slug']);
// Manja verzija naslovne slike (800 px, 2026-12-25) za telefone i slajder „Još projekata“.
$cover_sm = str_replace('-1x.webp', '-800.webp', $p['cover']);
// ?v= vreme izmene: slike se keširaju godinu dana (immutable), pa zamenjena slika mora da dobije nov URL.
$ver = fn(string $rel): string => '?v=' . (@filemtime(__DIR__ . '/../' . $rel) ?: 1);
$srcset = ($cover_sm !== $p['cover'] && is_file(__DIR__ . '/../' . $cover_sm))
    ? str_replace(' ', '%20', $base) . '/' . $cover_sm . $ver($cover_sm) . ' 800w, ' . str_replace(' ', '%20', $base) . '/' . $p['cover'] . $ver($p['cover']) . ' 1600w' // razmak u srcset-u = %20
    : '';
?>
<a class="pf-card"
   href="<?= htmlspecialchars($href) ?>"
   data-cat="<?= htmlspecialchars($p['cat']) ?>"
   style="--a1: <?= htmlspecialchars($p['a1']) ?>; --a2: <?= htmlspecialchars($p['a2']) ?>;"><?php /* bez aria-label: ime linka je vidljiv tekst kartice (WCAG 2.5.3, Lighthouse label-content-name-mismatch, 2026-12-29) */ ?>
    <div class="pf-media">
        <img src="<?= $base ?>/<?= $p['cover'] ?><?= $ver($p['cover']) ?>"
             <?php if ($srcset): ?>srcset="<?= htmlspecialchars($srcset) ?>" sizes="<?= $card_sizes ?>"
             <?php endif; ?>alt="<?= htmlspecialchars($p['cover_alt'] ?? ($p['title'] . ' - ' . $p['cat_label'])) ?>"
             width="1600" height="1000"
             <?= $lazy ? 'loading="lazy" ' : '' ?>decoding="async">
        <div class="pf-badges">
            <span class="pf-cat"><?= htmlspecialchars($p['cat_label']) ?></span>
            <?php if (!empty($p['year'])): ?><span class="pf-year"><?= htmlspecialchars($p['year']) ?></span><?php endif; ?>
        </div>
        <span class="pf-open"><?= htmlspecialchars($t['projects_view']) ?> <?= vug_icon('arrow-up-right') ?></span>
    </div>
    <div class="pf-body">
        <?php /* Kad je klijent isto što i naziv (Fit Sport, VašTrener…), iznad naslova ide delatnost - bez ponavljanja. */ ?>
        <span class="pf-client"><?= htmlspecialchars($p['client'] !== $p['title'] ? $p['client'] : ($p['sector'] ?? $p['client'])) ?></span>
        <<?= $card_h ?> class="pf-title"><?= htmlspecialchars($p['title']) ?></<?= $card_h ?>>
        <p class="pf-tagline"><?= htmlspecialchars($card_text) ?></p>
        <div class="pf-tags">
            <?php foreach (array_slice($p['services'], 0, 3) as $svc): ?>
                <span class="pf-tag"><?= htmlspecialchars($svc) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</a>
