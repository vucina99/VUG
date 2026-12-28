<?php
/**
 * VUG - stranica KONTAKT (dodata 2026-11-14). Dvojezično (SR/EN).
 *
 * Čisti URL-ovi (.htaccess):  /kontakt i /en/contact  ->  kontakt.php (adrese su u php/routes.php)
 *
 * Samo kontakt: naslov + jedna kartica (podaci levo, forma desno) + mapa. Bez FAQ-a i
 * koraka (izričit zahtev korisnika 2026-11-14: „samo kontakt forma, šta će tu FAQ“) i
 * NAMERNO ne prati dizajn landing stranica.
 *
 * Markup forme, podataka i mape je iz partials/contact.php (varijanta 'page') - forma
 * i njen JS ostaju JEDAN izvor. Ovde je samo okvir (CSS .kt-* u $extra_head).
 *
 * Forma ostaje i na ostalim stranicama: kontakt sekcija ima ~48 reči teksta, Google je
 * tretira kao šablonski deo; ova stranica je jasan izvor kontakt podataka i adresa
 * stavke „Kontakt“ u meniju.
 */

require __DIR__ . '/php/routes.php';
$req  = $_SERVER['REQUEST_URI'] ?? '';
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
// Jezik iz PUTANJE (/kontakt ili /en/contact), ne iz query stringa.
$route = vug_route_match($base);
if (!$route && vug_request_path($base) !== 'kontakt.php') { require __DIR__ . '/404.php'; exit; }
$lang  = $route ? $route['lang'] : ((($_GET['lang'] ?? '') === 'en') ? 'en' : 'sr');
$t = require __DIR__ . '/lang/' . $lang . '.php';
require __DIR__ . '/php/icons.php';
require __DIR__ . '/php/org.php';

$SITE_URL = 'https://vugagency.com';

$phone_clean = preg_replace('/\s+/', '', $t['contact_info_phone']);
$phone_intl  = '+381' . ltrim($phone_clean, '0');

$abs_sr     = vug_abs('kontakt', 'sr', $SITE_URL);
$abs_en     = vug_abs('kontakt', 'en', $SITE_URL);
$canonical  = $lang === 'en' ? $abs_en : $abs_sr;
$href_other = vug_url('kontakt', $lang === 'en' ? 'sr' : 'en', $base);

// Direktan pristup /kontakt.php -> 301 na čist URL (ostali parametri, npr. utm_*, ostaju).
if (vug_request_path($base) === 'kontakt.php') {
    header('Location: ' . vug_url('kontakt', $lang, $base) . vug_keep_query(['lang']), true, 301);
    exit;
}
$home = vug_url('home', $lang, $base);

$C = [
    'sr' => [
        'meta_title'   => 'Kontakt i besplatne konsultacije | VUG Digital Agency',
        'meta_desc'    => 'Kontakt VUG Digital Agency: telefon, e-pošta, adresa i forma za upit. Radimo svakog dana od 7:30 do 20h. Besplatne konsultacije i ponuda za 24h.',
        'crumb_home'   => 'Početna',
        'crumb'        => 'Kontakt',
        'badge'        => 'Svakog dana od 7:30 do 20h',
        'title_1'      => 'Kontaktirajte nas',
        'title_2'      => 'za besplatne konsultacije',
        'lead'         => 'Pozovite nas ili pošaljite upit. Konsultacije su besplatne, a pisanu ponudu, koja Vas ne obavezuje, dobijate u roku od 24 sata.',
        'cta_form'     => 'Pošaljite upit',
        'call'         => 'Pozovite',
        'sec_eyebrow'  => 'Kontakt',
        'sec_h'        => 'Napravite <em>prvi korak</em>',
        'sec_lead'     => 'Popunite formu ili nas kontaktirajte direktno - telefonom ili e-poštom.',
    ],
    'en' => [
        'meta_title'   => 'Contact and free consultation | VUG Digital Agency',
        'meta_desc'    => 'Contact VUG Digital Agency: phone, email, address and an enquiry form. We work every day from 7:30 to 20:00. Free consultation and a quote within 24h.',
        'crumb_home'   => 'Home',
        'crumb'        => 'Contact',
        'badge'        => 'Every day from 7:30 to 20:00',
        'title_1'      => 'Get in touch',
        'title_2'      => 'for a free consultation',
        'lead'         => 'Call us or send an enquiry. The consultation is free, and you will receive a non-binding written quote within 24 hours.',
        'cta_form'     => 'Send an enquiry',
        'call'         => 'Call us',
        'sec_eyebrow'  => 'Contact',
        'sec_h'        => 'Take the <em>first step</em>',
        'sec_lead'     => 'Fill in the form or contact us directly - by phone or by email.',
    ],
][$lang];

/* ── SEO ── */
$meta_title       = $C['meta_title'];
$meta_description = $C['meta_desc'];
$hreflang         = ['sr' => $abs_sr, 'en' => $abs_en];
$geo_region       = 'RS-14';
$geo_placename    = 'Pančevo';

$in_lang = $lang === 'sr' ? 'sr-RS' : 'en';
$org     = vug_org_schema($SITE_URL, $lang, $phone_intl);
$org['contactPoint'] = [
    '@type' => 'ContactPoint', 'telephone' => $phone_intl, 'contactType' => 'customer service',
    'areaServed' => 'RS', 'availableLanguage' => ['Serbian', 'English'],
];
$json_ld = [
    '@context' => 'https://schema.org',
    '@graph' => [
        $org,
        [
            '@type' => 'WebSite', '@id' => $SITE_URL . '/#website', 'url' => $SITE_URL . '/',
            'name' => VUG_BRAND_NAME, 'alternateName' => VUG_BRAND_ALT, 'inLanguage' => $in_lang,
            'publisher' => ['@id' => $SITE_URL . '/#organization'],
        ],
        [
            '@type' => 'ContactPage', '@id' => $canonical . '#webpage', 'url' => $canonical,
            'name' => $meta_title, 'description' => $meta_description, 'inLanguage' => $in_lang,
            'isPartOf' => ['@id' => $SITE_URL . '/#website'],
            'about' => ['@id' => $SITE_URL . '/#organization'],
            'breadcrumb' => ['@id' => $canonical . '#breadcrumb'],
        ],
        [
            '@type' => 'BreadcrumbList', '@id' => $canonical . '#breadcrumb',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => $C['crumb_home'], 'item' => $lang === 'en' ? $SITE_URL . '/en' : $SITE_URL . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $C['crumb'], 'item' => $canonical],
            ],
        ],
    ],
];

/* ── Partiali ── */
$nav_prefix       = $home;
$nav_active       = 'contact';
$contact_href     = '#contact';
$cta_href         = '#contact';
$show_lang_toggle = true;

/* ── Izgled (2026-12-25, drugi krug na zahtev korisnika): hero kao na /projekti
   (.hero .hero--sub iz critical.css), pa ista kontakt sekcija kao na početnoj na
   svetloplavoj podlozi (.section--cream, mreža linija kao „Planirate sličan projekat?“).
   Poslednja površina je svetla - futer je taman. ── */
$extra_head = <<<'HTML'
    <style>
        .hero--sub{min-height:auto;padding:calc(var(--nav-h) + 64px) 0 clamp(72px,9vw,120px);}
        .hero--sub .hero-title{max-width:26ch;}
        .hero--sub .hero-lead{max-width:58ch;margin-bottom:40px;}
        @media (max-width:991.98px){.hero--sub{padding:calc(var(--nav-h) + 40px) 0 56px;}}
        .kt-crumb{display:flex;gap:8px;font-family:var(--ff-mono);font-size:13px;color:var(--txt-soft);margin-bottom:22px;}
        .kt-crumb a{color:var(--txt-soft);} .kt-crumb a:hover{color:var(--mint);}
    </style>
HTML;

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';

$contact_variant = 'page';
$contact_page    = $C + ['home' => $home];
require __DIR__ . '/partials/contact.php';

require __DIR__ . '/partials/footer.php';
