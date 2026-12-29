<?php
/**
 * VUG — stranica pojedinačnog projekta (case study).
 *
 * Rute (root .htaccess):
 *   /projekti/<slug>          -> projekat.php?slug=<slug>
 *   /en/projects/<slug>       -> projekat.php?slug=<slug>&lang=en
 *
 * Nepoznat slug -> prava 404 stranica (404.php je samostalna, sama postavlja
 * status i sve svoje varijable).
 *
 * Ovaj fajl je KONTROLER: rutiranje, podaci, SEO/JSON-LD i lightbox. Prikaz je
 * partials/project-case.php (pun case study u bojama klijenta): tekst je u
 * php/cases/<case>.php, CSS css/case.css + css/case-<case>.css ide inline.
 * Šabloni web/app/social (partials/project-web|app|social|close.php) uklonjeni su
 * 2026-12-25 zajedno sa izmišljenim demo projektima - svaki projekat je 'case'.
 */

require __DIR__ . '/php/routes.php';
require __DIR__ . '/php/projects.php';
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

// Slug i jezik iz PUTANJE (/projekti/<slug>, /en/projects/<slug>), ne iz query
// parametara (.htaccess prepisuje uz QSA). Direktan /projekat.php?slug=… i
// MultiViews mreža u projekti.php padaju na parametre, pa 301 na čist URL niže.
$req_path = '/' . vug_request_path($base);
$get_slug = $_GET['slug'] ?? '';
if (preg_match('#^/(en/projects|projekti)/([a-z0-9-]+)$#', $req_path, $m)) {
    $lang     = $m[1] === 'en/projects' ? 'en' : 'sr';
    $url_slug = $m[2];
} elseif (preg_match('#^/(projekat\.php|projekti\.php/.+)$#', $req_path) && is_string($get_slug) && preg_match('/^[a-z0-9-]+$/', $get_slug)) {
    // Samo direktan pristup kontroleru; slug mora ceo da bude ispravan (ne „čisti“ se).
    $lang     = (($_GET['lang'] ?? '') === 'en') ? 'en' : 'sr';
    $url_slug = $get_slug;
} else {
    $url_slug = '';
    $lang     = str_starts_with($req_path, '/en/') ? 'en' : 'sr';
}
$slug = $url_slug === '' ? null : vug_project_slug_from_url($url_slug, $lang);
// Na EN adresi sa srpskim slugom (/en/projects/kalupizza-sajt) -> 301 na engleski slug.
if ($slug === null && $lang === 'en' && vug_project_url_slug($url_slug, 'en') !== $url_slug) {
    header('Location: ' . vug_project_url($base, 'en', $url_slug) . vug_keep_query(), true, 301);
    exit;
}

$t = require __DIR__ . '/lang/' . $lang . '.php';
require __DIR__ . '/php/icons.php';

$p = $slug === null ? null : vug_project($slug, $lang);
if ($p === null || empty($p['case']) || !is_file(__DIR__ . '/php/cases/' . basename($p['case']) . '.php')) {
    require __DIR__ . '/404.php';
    exit;
}

$SITE_URL = 'https://vugagency.com';
$home     = vug_url('home', $lang, $base);
$pf_url   = vug_projects_url($base, $lang);

$abs_sr    = $SITE_URL . vug_project_url('', 'sr', $slug);
$abs_en    = $SITE_URL . vug_project_url('', 'en', $slug);
$canonical = $lang === 'en' ? $abs_en : $abs_sr;

// Direktan pristup /projekat.php?slug=… -> 301 na čist URL.
if (!preg_match('#^/(en/projects|projekti)/#', $req_path)) {
    header('Location: ' . vug_project_url($base, $lang, $slug) . vug_keep_query(), true, 301);
    exit;
}

$phone_clean = preg_replace('/\s+/', '', $t['contact_info_phone']);
// Case study: sav tekst stranice je u php/cases/<case>.php (sr/en).
$case = require __DIR__ . '/php/cases/' . basename($p['case']) . '.php';
$c    = $case[$lang];

/* ── SEO ── */
// Razdvajač u title-u je uvek „ | “ (pravilo iz CLAUDE.md), bez meta keywords.
$meta_title       = $c['meta_title'] ?? ($p['title'] . ' | ' . $p['cat_label'] . ' | VUG Digital Agency');
$meta_description = $c['meta_description'] ?? mb_substr($p['tagline'], 0, 158);
$og_image         = $SITE_URL . '/img/og-image.png'; // OG mora da bude raster (SVG ne prolazi na mrežama)
$og_type          = 'article';
$hreflang         = ['sr' => $abs_sr, 'en' => $abs_en];
// DEMO sadržaj se ne indeksira (vidi php/projects.php); noindex, follow.
$robots = !empty($GLOBALS['VUG_PROJECTS_DEMO'])
    ? 'noindex, follow'
    : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';

$json_ld = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'CreativeWork',
            '@id' => $canonical . '#project',
            'name' => $p['title'],
            'headline' => $p['tagline'],
            'description' => $p['summary'],
            'url' => $canonical,
            'inLanguage' => $lang === 'sr' ? 'sr-RS' : 'en',
            'dateCreated' => $p['year'] !== '' ? $p['year'] : null,
            'genre' => $p['cat_label'],
            'keywords' => implode(', ', $p['stack']),
            'creator' => ['@id' => $SITE_URL . '/#organization'],
            'image' => $SITE_URL . '/' . $p['cover'],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => $t['nav_home'],     'item' => $SITE_URL . ($lang === 'en' ? '/en' : '/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $t['nav_projects'], 'item' => $SITE_URL . vug_projects_url('', $lang)],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $p['title'],        'item' => $canonical],
            ],
        ],
    ],
];
// Projekat bez godine (npr. VašTrener) - bez praznog dateCreated u grafu.
$json_ld['@graph'][0] = array_filter($json_ld['@graph'][0], fn($v) => $v !== null);

/* ── Konfiguracija deljenih partiala ── */
$nav_prefix       = $home;
// Portfolio nema formu - upit ide na stranicu Kontakt.
$contact_href     = vug_url('kontakt', $lang, $base);
$cta_href         = $contact_href;
$show_lang_toggle = true;
$href_other       = vug_project_url($base, $lang === 'en' ? 'sr' : 'en', $slug);
$nav_active       = 'projects';

// Case study: sopstveni CSS (boje i fontovi klijenta) INLINE, jer je hero
// above-the-fold - isti postupak kao css/critical.css u partials/head.php.
// css/case.css je zajednički šablon; css/case-<case>.css (ako postoji) dodaje
// boje i fontove konkretnog klijenta (npr. FitSport) i ide POSLE njega.
$client_css = __DIR__ . '/css/case-' . basename($p['case']) . '.css';
$case_css = (string) @file_get_contents(__DIR__ . '/css/case.css')
          . (is_file($client_css) ? (string) file_get_contents($client_css) : '');
$case_css = preg_replace('#/\*.*?\*/#s', '', $case_css);
$case_css = trim(preg_replace('/\s+/', ' ', (string) $case_css));
$case_css = str_replace('../fonts/', $base . '/fonts/', $case_css);
// Fontovi sa prvog ekrana (H1 + tekst); podrazumevano VašTrener: Rajdhani 700
// („š“ je u latin-ext) i Inter.
$extra_head = '';
foreach ($case['preload_fonts'] ?? ['rajdhani-700-latin', 'rajdhani-700-latin-ext', 'inter-latin'] as $font) {
    $extra_head .= "\n    <link rel=\"preload\" as=\"font\" type=\"font/woff2\" href=\"{$base}/fonts/{$font}.woff2\" crossorigin>";
}
$extra_head .= "\n    <style>{$case_css}</style>\n";
// Hero slika je LCP: preload sa ISTIM srcset/sizes kao <img> (vug_case_img), na vrhu <head>-a,
// pre preload-a fontova - inače je pregledač otkrije tek posle ~90 KB inline CSS-a (2026-12-29).
// Bez href: stariji pregledači bez imagesrcset ne preuzimaju pogrešnu verziju.
$vt_hero_sizes = '(max-width: 991px) calc(100vw - 40px), (max-width: 1280px) 58vw, 800px';
$hero_im = vug_case_img($base, 'img/projects/' . $p['slug'], $case['hero_img']);
$hero_preload = '<link rel="preload" as="image" imagesrcset="' . $hero_im['srcset'] . '" imagesizes="' . $vt_hero_sizes . '" fetchpriority="high">';

require __DIR__ . '/partials/head.php';
// Traka napretka skrolovanja dolazi iz partials/header.php (na svim stranicama),
// u VUG bojama kao na početnoj, ne u akcentu projekta.
require __DIR__ . '/partials/header.php';
?>

<?php require __DIR__ . '/partials/project-case.php'; ?>

<!-- LIGHTBOX (galerija) -->
<div class="lb" id="lightbox" role="dialog" aria-modal="true" aria-label="<?= htmlspecialchars($t['pd_gallery_title']) ?>" hidden>
    <button type="button" class="lb-close" id="lbClose" aria-label="<?= htmlspecialchars($t['pd_lb_close']) ?>"><?= vug_icon('x-lg') ?></button>
    <button type="button" class="lb-prev" id="lbPrev" aria-label="<?= htmlspecialchars($t['pd_lb_prev']) ?>"><?= vug_icon('chevron-left') ?></button>
    <?php /* Providan 1x1 GIF dok se lightbox ne otvori (js/main.js postavlja pravi src) - bez praznog src="". */ ?>
    <img class="lb-img" id="lbImg" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="">
    <button type="button" class="lb-next" id="lbNext" aria-label="<?= htmlspecialchars($t['pd_lb_next']) ?>"><?= vug_icon('chevron-right') ?></button>
    <p class="lb-cap" id="lbCap"></p>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
