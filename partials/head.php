<?php
/**
 * Deljeni <head> — jedinstven za SVE stranice. Emituje <!DOCTYPE>, <html>,
 * kompletan <head> (meta/SEO/OG/Twitter/favicon/fontovi/JSON-LD) i otvara <body>.
 *
 * Zahteva (definisati PRE require-a):
 *   $lang              — 'sr' | 'en'
 *   $t                 — jezički niz (lang/*.php)
 *   $base              — bazna putanja bez / na kraju
 *   $meta_title        — <title> + og:title
 *   $meta_description  — meta description + og:description
 *   $canonical         — apsolutni canonical URL ('' = bez canonical-a i og:url, npr. 404)
 *
 * Opciono:
 *   $SITE_URL          [default 'https://vugagency.com']
 *   $robots            [default 'index, follow, max-image-preview:large, max-snippet:-1']
 *   $hreflang          — ['sr' => apsolutni URL, 'en' => apsolutni URL] jezičkog para
 *                        (izostaviti na stranicama koje nemaju par ili su noindex)
 *   $og_image        [default $SITE_URL/img/og-image.png]
 *   $og_type           [default 'website']
 *   $og_image_alt      [default 'VUG - Digitalna agencija' / 'Digital Agency']
 *   $geo_region        — npr. 'RS-14' (izostavlja se ako nije zadato)
 *   $geo_placename     — npr. 'Pančevo'
 *   $json_ld           — PHP niz koji se serijalizuje u <script type="application/ld+json">
 *   $extra_head        — sirovi HTML za stranicu (page-specific <style>/<link>)
 */
$SITE_URL      = $SITE_URL      ?? 'https://vugagency.com';
$robots        = $robots        ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
$og_image     = $og_image      ?? ($SITE_URL . '/img/og-image.png');
$og_type       = $og_type       ?? 'website';
$json_ld       = $json_ld       ?? null;
$extra_head    = $extra_head    ?? '';
$hero_preload  = $hero_preload  ?? '';   // <link rel="preload" as="image"> LCP slike, prvi u <head>-u (2026-12-29)
$is_sr         = (($lang ?? 'sr') === 'sr');

/* OBE JEZIČKE VERZIJE SE INDEKSIRAJU (od 2026-11-05; od 2026-10-01 do tada
   je EN bila noindex). Pravila:
   - Canonical je UVEK samoreferentan (EN stranica -> EN URL), nikad ka drugom
     jeziku - prevod nije duplikat.
   - hreflang par (sr + en + x-default -> srpska) mora biti RECIPROČAN: obe
     verzije ispisuju isti skup. Isti parovi stoje i u sitemap.xml.
   - Stranica koja je noindex (404, pravne stranice u nacrtu) NE sme da ima
     hreflang - noindex u hreflang klasteru može da povuče ceo klaster.
   - BEZ meta keywords: Google ga ne koristi, a Bing natrpan tag tretira kao spam signal. */
$hreflang = (!empty($hreflang) && stripos($robots, 'noindex') === false) ? $hreflang : null;
$og_image_alt  = $og_image_alt  ?? ('VUG - ' . ($is_sr ? 'Digitalna agencija' : 'Digital Agency'));
$css_v         = @filemtime(dirname(__DIR__) . '/css/style.css');
$GA_ID         = 'G-W07YT5991W';
$CLARITY_ID    = 'z4sinp8pww';

/* Critical CSS (nav + hero) se ubacuje INLINE, pa prvi ekran nema ni jedan
   blokirajući zahtev; ostatak (css/style.css) se učitava non-blocking.
   Lagana minifikacija u letu — nema build stepa, a ~22 KB izvora se svede
   na ~17 KB u HTML-u (uz gzip razlika je mala, ali je parsiranje brže). */
$critical_css = (string) @file_get_contents(dirname(__DIR__) . '/css/critical.css');
$critical_css = preg_replace('#/\*.*?\*/#s', '', $critical_css);
$critical_css = trim(preg_replace('/\s+/', ' ', (string) $critical_css));
/* VAŽNO: u inline <style> relativne putanje se razrešavaju prema URL-u
   STRANICE, ne prema css/ folderu — zato '../fonts/' mora u apsolutnu putanju.
   Ovako je identična <link rel="preload"> URL-u ispod, pa preload zaista
   pokrije font i nema dvostrukog preuzimanja. */
$critical_css = str_replace('../fonts/', $base . '/fonts/', $critical_css);
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang_code']) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if ($hero_preload): ?>    <?= $hero_preload ?>
<?php endif; ?>
    <meta name="theme-color" content="#0d0820">

    <title><?= htmlspecialchars($meta_title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($meta_description) ?>">
    <meta name="author" content="VUG">
    <meta name="publisher" content="VUG">
    <meta name="robots" content="<?= htmlspecialchars($robots) ?>">
    <meta name="format-detection" content="telephone=no">
<?php if (!empty($geo_region)): ?>
    <meta name="geo.region" content="<?= htmlspecialchars($geo_region) ?>">
<?php endif; ?>
<?php if (!empty($geo_placename)): ?>
    <meta name="geo.placename" content="<?= htmlspecialchars($geo_placename) ?>">
<?php endif; ?>

<?php if (!empty($canonical)): ?>
    <link rel="canonical" href="<?= htmlspecialchars($canonical) ?>">
<?php endif; ?>
<?php if ($hreflang): ?>
    <!-- Jezički par (recipročan; x-default = srpska verzija) -->
    <link rel="alternate" hreflang="sr" href="<?= htmlspecialchars($hreflang['sr']) ?>">
    <link rel="alternate" hreflang="en" href="<?= htmlspecialchars($hreflang['en']) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($hreflang['sr']) ?>">
<?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:type" content="<?= htmlspecialchars($og_type) ?>">
    <meta property="og:locale" content="<?= $is_sr ? 'sr_RS' : 'en_GB' ?>">
<?php if ($hreflang): ?>
    <meta property="og:locale:alternate" content="<?= $is_sr ? 'en_GB' : 'sr_RS' ?>">
<?php endif; ?>
    <!-- og:site_name = isti naziv kao WebSite.name u JSON-LD-u početne (Google
         ih poredi kad bira naziv sajta u rezultatima). -->
    <meta property="og:site_name" content="VUG Digital Agency">
    <meta property="og:title" content="<?= htmlspecialchars($meta_title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($meta_description) ?>">
<?php if (!empty($canonical)): ?>
    <meta property="og:url" content="<?= htmlspecialchars($canonical) ?>">
<?php endif; ?>
    <meta property="og:image" content="<?= htmlspecialchars($og_image) ?>">
    <meta property="og:image:secure_url" content="<?= htmlspecialchars($og_image) ?>">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?= htmlspecialchars($og_image_alt) ?>">

    <!-- Twitter / X -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($meta_title) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($meta_description) ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($og_image) ?>">
    <meta name="twitter:image:alt" content="<?= htmlspecialchars($og_image_alt) ?>">

    <!-- Favicon / PWA -->
    <link rel="icon" href="<?= $base ?>/favicon.ico" sizes="any">
    <link rel="icon" type="image/svg+xml" href="<?= $base ?>/img/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $base ?>/img/icon-32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $base ?>/img/icon-16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $base ?>/img/apple-touch-icon.png">
    <link rel="manifest" href="<?= $base ?>/site.webmanifest">
    <meta name="application-name" content="VUG">
    <meta name="apple-mobile-web-app-title" content="VUG">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <!-- Preload loga u navigaciji -->
    <link rel="preload" as="image" href="<?= $base ?>/img/logoes/logo-blue-white-c-2x.png">
<?php if ($json_ld !== null): ?>
    <script type="application/ld+json">
<?= json_encode($json_ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) ?>
    </script>
<?php endif; ?>

    <!-- Kritičan font (self-hosted, isti origin) -->
    <link rel="preload" as="font" type="font/woff2" href="<?= $base ?>/fonts/plus-jakarta-sans-normal-latin.woff2" crossorigin>
    <link rel="preload" as="font" type="font/woff2" href="<?= $base ?>/fonts/plus-jakarta-sans-normal-latin-ext.woff2" crossorigin>

    <!-- Critical CSS (above-the-fold: nav + hero) — inline, bez blokirajućeg
         zahteva. Izvor je css/critical.css; ne pisati stilove direktno ovde. -->
    <style><?= $critical_css ?></style>

    <!-- Google Analytics + Microsoft Clarity — SAMO uz pristanak (baner u partials/header.php),
         i tada LENJO (posle load-a ili na prvu interakciju), pa ne troše propusni opseg
         na putu do prvog iscrtavanja. dataLayer i clarity.q su queue: pozivi pre
         dolaska biblioteke se izvrše kad ona stigne. -->
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?= $GA_ID ?>');
        window.clarity = window.clarity || function () { (window.clarity.q = window.clarity.q || []).push(arguments); };
        // PRISTANAK (2026-12-28): GA i Clarity se učitavaju SAMO uz pristanak iz banera
        // (kolačić vug_consent=granted, inline skripta uz baner u partials/header.php). Bez pristanka se ne učitava ništa.
        window.vugConsent = (document.cookie.match(/(?:^|; )vug_consent=(granted|denied)(?:;|$)/) || [])[1] || null;
        window.vugLoadAnalytics = function () {
            var done = false;
            // Clarity consent API (queue se izvrši kad stigne biblioteka) - analitika da, oglasi ne.
            window.clarity('consentv2', { ad_Storage: 'denied', analytics_Storage: 'granted' });
            function add(src) {
                var s = document.createElement('script');
                s.async = true;
                s.src = src;
                document.head.appendChild(s);
            }
            function load() {
                if (done) return;
                done = true;
                add('https://www.googletagmanager.com/gtag/js?id=<?= $GA_ID ?>');
                add('https://www.clarity.ms/tag/<?= $CLARITY_ID ?>');
            }
            function afterLoad() { setTimeout(load, 1000); }
            if (document.readyState === 'complete') afterLoad();
            else window.addEventListener('load', afterLoad, { once: true });
            // Ako korisnik pre toga bilo šta uradi, učitaj odmah.
            ['pointerdown', 'keydown', 'touchstart', 'scroll'].forEach(function (ev) {
                window.addEventListener(ev, load, { once: true, passive: true });
            });
        };
        if (window.vugConsent === 'granted') window.vugLoadAnalytics();
    </script>

    <!-- Ostatak stilova — NON-BLOCKING: media="print" ne blokira iscrtavanje,
         a onload ga prebaci na "all". <noscript> je fallback bez JS-a.
         Stoji PRE $extra_head, pa stranični <style> blokovi ostaju POSLE njega
         u kaskadi i dalje pobeđuju — isti redosled kao pre razdvajanja CSS-a. -->
    <!-- BEZ <link rel="preload" as="style"> (uklonjen 2026-10-06): preload je
         dizao style.css (~107 KB) na najviši prioritet, pa se otimao o propusni
         opseg sa HTML-om, fontovima i hero slikom. Lighthouse mobilni bez njega:
         FCP 2,6 s -> 1,8 s (landing), 2,9 s -> 2,3 s (početna). Cena: na vrlo
         sporoj vezi sadržaj ISPOD prvog ekrana može nakratko biti bez stilova
         dok se fajl ne učita - prvi ekran je pokriven inline critical CSS-om. -->
<?php if (!empty($style_blocking)): ?>
    <!-- $style_blocking (kontakt.php): forma je na PRVOM ekranu, a njeni stilovi su u
         style.css - blokirajuće učitavanje, da polja ne „uskoče“ posle prvog iscrtavanja. -->
    <link rel="stylesheet" href="<?= $base ?>/css/style.css?v=<?= $css_v ?>">
<?php else: ?>
    <link rel="stylesheet" href="<?= $base ?>/css/style.css?v=<?= $css_v ?>" media="print" onload="this.media='all';this.onload=null">
    <noscript><link rel="stylesheet" href="<?= $base ?>/css/style.css?v=<?= $css_v ?>"></noscript>
<?php endif; ?>
    <!-- Bez JS-a .reveal/.stagger ostaju na opacity:0 (animaciju pokreće main.js) - sadržaj,
         uključujući cene, mora da se vidi i tada (Codex 2026-12-28). -->
    <noscript><style>.reveal,.stagger>*{opacity:1!important;transform:none!important}.js-consent-open{display:none!important}</style></noscript>
<?= $extra_head ?>
</head>
<body data-lang="<?= htmlspecialchars($t['lang_code']) ?>">
