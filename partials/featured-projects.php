<?php
/**
 * Izdvojeni projekti (2026-12-25) - 3 kartice + link „Pogledajte sve projekte“.
 * Koriste ga početna (index.php), landing stranice za izradu sajta (landing.php) i
 * uslužne stranice firma/cena (usluga.php, tip sekcije 'projects'). Kartice su iste kao
 * na /projekti (partials/project-card.php), ali svaka stranica daje SVOJU rečenicu uz
 * karticu ($fp['notes']), da tekst ne ponavlja /projekti.
 *
 * Zahteva (definisati PRE require-a):
 *   $fp       — ['slugs' => [...], 'notes' => [slug => rečenica]]
 *              Oznaka, naslov i uvod su ISTI svuda (fp_eyebrow/fp_h2/fp_lead u lang/*.php,
 *              zahtev korisnika 2026-12-28); posebna po stranici je samo rečenica uz karticu.
 *   $fp_num   — broj sekcije ('04', $num() …)
 *   $fp_class — klase sekcije (pozadina zbog ritma; ne mora da bude ista na svakoj stranici)
 *   $t, $lang, $base
 */
require_once __DIR__ . '/../php/routes.php';
require_once __DIR__ . '/../php/projects.php';

$fp_all = [];
foreach (vug_projects($lang) as $fp_p) $fp_all[$fp_p['slug']] = $fp_p;
?>
<section class="<?= htmlspecialchars($fp_class) ?>" id="izdvojeni-projekti" aria-labelledby="fp-title">
    <div class="container">
        <div class="s-head reveal">
            <div class="s-index"><strong><?= htmlspecialchars($fp_num) ?></strong><span class="line"></span><span><?= htmlspecialchars($t['fp_eyebrow']) ?></span></div>
            <h2 class="s-title" id="fp-title"><?= $t['fp_h2'] ?></h2>
            <p class="s-lead"><?= htmlspecialchars($t['fp_lead']) ?></p>
        </div>
        <div class="pf-grid pf-grid--3 stagger">
            <?php foreach ($fp['slugs'] as $fp_slug):
                if (!isset($fp_all[$fp_slug])) continue;
                $p         = $fp_all[$fp_slug];
                $card_note = $fp['notes'][$fp_slug] ?? '';
                require __DIR__ . '/project-card.php';
            endforeach;
            unset($p, $card_note, $card_text, $card_h, $fp_slug, $fp_p); ?>
        </div>
        <div class="fp-all reveal">
            <a href="<?= vug_url('projects', $lang, $base) ?>" class="btn btn--ghost">
                <?= htmlspecialchars($t['projects_all']) ?>
                <?= vug_icon('arrow-right') ?>
            </a>
        </div>
    </div>
</section>
<?php unset($fp_all); ?>
