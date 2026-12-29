<?php
/**
 * VUG - uslužne stranice bez grada (dodato 2026-11-14). Dvojezično (SR/EN),
 * isti layout kao landing.php (partials/head + header + lp-style + footer).
 *
 * Čisti URL-ovi (.htaccess):
 *   /cena-izrade-sajta             -> usluga.php?p=cena
 *   /izrada-sajta-za-firmu         -> usluga.php?p=firma
 *   /izrada-internet-prodavnice    -> usluga.php?p=shop
 *   i engleske adrese (/en/website-design-prices, /en/business-website-development,
 *   /en/ecommerce-website-development) - sve adrese su u php/routes.php.
 *
 * Kontroler + prikaz; sav tekst je u php/usluga-content.php. Sekcije se ispisuju
 * redom iz 'sections' (tip bira prikaz), pa nova sekcija = novi zapis u sadržaju.
 * Za lokalne stranice (grad u nazivu) ostaje landing.php - ovde nema grada.
 *
 * NAPOMENA (2026-12-25): fajl je REKONSTRUISAN - telo šablona i CSS paketa/tabele
 * napisani su ponovo po uzoru na landing.php i opis u CLAUDE.md, posle gubitka
 * fajla tokom rada. Kontroler (rutiranje, tokeni) je isti kao ranije.
 */

require __DIR__ . '/php/routes.php';
$req  = $_SERVER['REQUEST_URI'] ?? '';
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

// Stranica i jezik dolaze iz PUTANJE (php/routes.php), ne iz query parametara.
$route = vug_route_match($base);
if ($route && in_array($route['key'], ['cena', 'firma', 'shop'], true)) {
    $page = $route['key'];
    $lang = $route['lang'];
} elseif (vug_request_path($base) === 'usluga.php') {
    // Direktan pristup /usluga.php?… (stari linkovi): parametri, pa 301 na čist URL niže.
    $page = in_array($_GET['p'] ?? '', ['cena', 'firma', 'shop'], true) ? $_GET['p'] : 'cena';
    $lang = (($_GET['lang'] ?? '') === 'en') ? 'en' : 'sr';
} else {
    require __DIR__ . '/404.php';
    exit;
}
$t = require __DIR__ . '/lang/' . $lang . '.php';
require __DIR__ . '/php/icons.php';
require __DIR__ . '/php/org.php';

$SITE_URL = 'https://vugagency.com';

$phone_clean = preg_replace('/\s+/', '', $t['contact_info_phone']);
$phone_intl  = '+381' . ltrim($phone_clean, '0');

$UC     = require __DIR__ . '/php/usluga-content.php';
$U      = $UC['ui'][$lang];
$PG     = $UC['pages'][$page];
$C      = $PG[$lang];
$PRICES = $UC['prices'];

/* ── URL-ovi / jezik ── */
$url_sr_page = vug_url($page, 'sr', $base);
$url_en_page = vug_url($page, 'en', $base);
$abs_sr      = vug_abs($page, 'sr', $SITE_URL);
$abs_en      = vug_abs($page, 'en', $SITE_URL);
$canonical   = $lang === 'en' ? $abs_en : $abs_sr;
$href_other  = $lang === 'en' ? $url_sr_page : $url_en_page;

// Direktan pristup /usluga.php?... -> 301 na čist URL (isto pravilo kao landing.php).
if (vug_request_path($base) === 'usluga.php') {
    header('Location: ' . ($lang === 'en' ? $url_en_page : $url_sr_page) . vug_keep_query(['p', 'lang']), true, 301);
    exit;
}
$home = vug_url('home', $lang, $base);

/* ── Tokeni: cene „od“ i interni linkovi ──
   Cena: SR „990 €“, EN „€990“ (britanski zapis). Linkovi su base-aware i iz
   php/routes.php - EN posetilac ne sme da padne na srpsku stranicu. */
$fmt_price = function (int $n) use ($lang) {
    return $lang === 'en' ? '€' . number_format($n, 0, '.', ',') : number_format($n, 0, ',', '.') . ' €';
};
$tokens = [
    '{price_presentation}' => $fmt_price($PRICES['presentation']),
    '{price_business}'     => $fmt_price($PRICES['business']),
    '{price_shop}'         => $fmt_price($PRICES['shop']),
    '{lp_cena}'            => vug_url('cena', $lang, $base),
    '{lp_firma}'           => vug_url('firma', $lang, $base),
    '{lp_shop}'            => vug_url('shop', $lang, $base),
    '{lp_web_beograd}'     => vug_url('web-beograd', $lang, $base),
    '{lp_web_pancevo}'     => vug_url('web-pancevo', $lang, $base),
];
array_walk_recursive($C, function (&$v) use ($tokens) {
    if (is_string($v)) $v = strtr($v, $tokens);
});

/* ── SEO varijable za deljeni head ── */
$meta_title       = $C['meta_title'];
$meta_description = $C['meta_desc'];
$og_image         = $SITE_URL . '/img/og-image.png';
$og_image_alt     = $C['img_alt'];
$hreflang         = ['sr' => $abs_sr, 'en' => $abs_en];

/* ── JSON-LD: Service (+ ponuda sa cenom „od“) + WebSite + WebPage/FAQPage + BreadcrumbList ──
   Cene u schema-i su ISTE kao vidljive (jedan izvor: $VUG_PRICE_FROM). */
$org_id  = $SITE_URL . '/#organization';
$in_lang = $lang === 'sr' ? 'sr-RS' : 'en';
$price_spec = fn(int $n) => ['@type' => 'PriceSpecification', 'minPrice' => $n, 'priceCurrency' => 'EUR'];

$service = [
    '@type' => 'Service',
    '@id' => $canonical . '#service',
    'serviceType' => $C['svc_type'],
    'name' => $C['svc_name'],
    'description' => $meta_description,
    'url' => $canonical,
    'provider' => vug_org_schema($SITE_URL, $lang, $phone_intl),
    'areaServed' => ['@type' => 'Country', 'name' => $lang === 'sr' ? 'Srbija' : 'Serbia'],
];
$faq_items = [];
foreach ($C['sections'] as $sec) {
    // Paketi (stranica cene) -> katalog ponuda, svaka sa cenom „od“.
    if ($sec['type'] === 'packages') {
        $offers = [];
        foreach ($sec['items'] as $pk) {
            $offers[] = [
                '@type' => 'Offer',
                'name' => $pk['name'],
                'description' => $pk['for'],
                'priceSpecification' => $price_spec($PRICES[$pk['key']]),
                'itemOffered' => ['@type' => 'Service', 'name' => $pk['name']],
            ];
        }
        $service['hasOfferCatalog'] = ['@type' => 'OfferCatalog', 'name' => $C['svc_name'], 'itemListElement' => $offers];
    }
    if ($sec['type'] === 'faq') $faq_items = $sec['items'];
}
// Sajt za firmu i prodavnica nose svoju cenu „od“ (ista kao na stranici cene).
if (!empty($C['price_key']) && empty($service['hasOfferCatalog'])) {
    $service['offers'] = [
        '@type' => 'Offer',
        'priceSpecification' => $price_spec($PRICES[$C['price_key']]),
        'url' => $canonical,
    ];
}

$webpage = [
    '@type' => 'WebPage', '@id' => $canonical . '#webpage', 'url' => $canonical,
    'name' => $meta_title, 'description' => $meta_description, 'inLanguage' => $in_lang,
    'isPartOf' => ['@id' => $SITE_URL . '/#website'], 'about' => ['@id' => $org_id],
    'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $og_image, 'width' => 1200, 'height' => 630],
    'breadcrumb' => ['@id' => $canonical . '#breadcrumb'],
    'dateModified' => date('Y-m-d', @filemtime(__DIR__ . '/php/usluga-content.php') ?: time()),
];
// FAQPage - pitanja koja su STVARNO prikazana na stranici (sekcija 'faq' ispod).
if ($faq_items) {
    $webpage['@type'] = ['WebPage', 'FAQPage'];
    $webpage['mainEntity'] = array_map(fn($f) => [
        '@type' => 'Question',
        'name' => $f[1],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(strip_tags($f[2]))],
    ], $faq_items);
}

$json_ld = [
    '@context' => 'https://schema.org',
    '@graph' => [
        $service,
        [
            '@type' => 'WebSite', '@id' => $SITE_URL . '/#website', 'url' => $SITE_URL . '/',
            'name' => VUG_BRAND_NAME, 'alternateName' => VUG_BRAND_ALT, 'inLanguage' => $in_lang,
            'publisher' => ['@id' => $org_id],
        ],
        $webpage,
        [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical . '#breadcrumb',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => $U['crumb_home'], 'item' => vug_abs('home', $lang, $SITE_URL)],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $C['crumb'], 'item' => $canonical],
            ],
        ],
    ],
];

/* ── Konfiguracija za header/footer partiale ── */
$nav_prefix       = $home;
$nav_current_lp   = $page;     // stavka ove stranice u padajućoj listi „Usluge“ dobija aria-current
$contact_href     = '#contact';
$cta_href         = '#contact';
$show_lang_toggle = true;

/* ── Stil: deljeni CSS landing/uslužnih stranica + paketi i tabela poređenja ── */
require __DIR__ . '/partials/lp-style.php';
$extra_head .= <<<'HTML'
    <style>
        /* Paketi sa cenom (.lp-pk) - tri kartice iste visine; istaknuti paket ima
           akcentnu ivicu i oznaku. Link „Više o …“ stoji IZNAD dugmeta, pa su dugmad
           sve tri kartice poravnata na dnu. Kartice su deca .stagger-a, pa transition
           mora da sadrži transform i opacity. */
        .lp-pk{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:clamp(16px,2vw,26px);align-items:stretch;}
        @media(max-width:1024px){.lp-pk{grid-template-columns:1fr;max-width:560px;}}
        .lp-pk-card{position:relative;display:flex;flex-direction:column;padding:clamp(26px,2.6vw,36px);
            border:1px solid var(--line);border-radius:22px;background:rgba(255,255,255,.03);
            transition:transform .45s var(--ease),border-color .35s,box-shadow .35s,opacity .6s;}
        .lp-pk-card:hover{transform:translateY(-4px);border-color:var(--line-strong);}
        .lp-pk-card.is-featured{border-color:rgba(93,211,245,.55);
            background:linear-gradient(180deg,rgba(93,211,245,.08),rgba(79,70,152,.06) 60%,rgba(255,255,255,.02));
            box-shadow:0 30px 70px -40px rgba(93,211,245,.45);}
        .lp-pk-flag{position:absolute;top:-13px;left:clamp(26px,2.6vw,36px);padding:5px 13px;border-radius:100px;
            font-size:12px;font-weight:700;letter-spacing:.02em;color:var(--deep);
            background:linear-gradient(135deg,var(--cyan),var(--mint));}
        .lp-pk-ic{width:46px;height:46px;border-radius:13px;display:grid;place-items:center;margin-bottom:18px;
            background:linear-gradient(135deg,rgba(93,211,245,.16),rgba(79,70,152,.20));
            border:1px solid var(--line-strong);color:var(--mint);}
        .lp-pk-ic .vi{width:21px;height:21px;}
        .lp-pk-card h3{font-size:clamp(19px,1.7vw,22px);font-weight:800;letter-spacing:-.02em;color:var(--txt);margin-bottom:8px;}
        .lp-pk-for{font-size:14.5px;line-height:1.65;color:var(--txt-soft);margin-bottom:20px;}
        .lp-pk-price{display:flex;align-items:baseline;gap:8px;padding:16px 0;margin-bottom:18px;
            border-top:1px solid var(--line);border-bottom:1px solid var(--line);}
        .lp-pk-price small{font-family:var(--ff-mono);font-size:13px;color:var(--txt-muted);}
        .lp-pk-price strong{font-size:clamp(30px,3vw,38px);font-weight:800;letter-spacing:-.03em;color:var(--txt);}
        .lp-pk-inc{font-family:var(--ff-mono);font-size:12px;letter-spacing:.08em;text-transform:uppercase;
            color:var(--txt-muted);margin-bottom:12px;}
        .lp-pk-list{list-style:none;margin:0 0 24px;padding:0;display:grid;gap:10px;}
        .lp-pk-list li{position:relative;padding-left:24px;font-size:14.5px;line-height:1.55;color:var(--txt-soft);}
        .lp-pk-list li::before{content:'';position:absolute;left:2px;top:.5em;width:12px;height:7px;
            border-left:2px solid var(--mint);border-bottom:2px solid var(--mint);transform:rotate(-45deg);}
        .lp-pk-foot{margin-top:auto;display:grid;gap:14px;}
        .lp-pk-more{display:inline-flex;align-items:center;gap:8px;font-size:14.5px;font-weight:600;color:var(--mint);}
        .lp-pk-more .vi{width:15px;height:15px;transition:transform .3s var(--ease);}
        .lp-pk-more:hover .vi{transform:translateX(4px);}
        .lp-pk-foot .btn{justify-content:center;width:100%;}

        /* Poređenje „gotova šema / po meri“ (.lp-cmp) - prava <table>; na telefonu se
           redovi slažu u kartice, a naziv kolone dolazi iz data-label. */
        .lp-cmp-wrap{border:1px solid var(--line);border-radius:22px;overflow:hidden;background:rgba(255,255,255,.03);}
        .lp-cmp{width:100%;border-collapse:collapse;}
        .lp-cmp .sr-only{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;}
        .lp-cmp th,.lp-cmp td{padding:18px clamp(16px,2vw,26px);text-align:left;vertical-align:top;
            font-size:15px;line-height:1.6;border-bottom:1px solid var(--line);}
        .lp-cmp tr:last-child th,.lp-cmp tr:last-child td{border-bottom:0;}
        .lp-cmp thead th{font-family:var(--ff-mono);font-size:12.5px;letter-spacing:.06em;text-transform:uppercase;
            color:var(--txt-muted);font-weight:600;background:rgba(255,255,255,.03);}
        .lp-cmp thead th:last-child{color:var(--mint);}
        .lp-cmp tbody th{font-weight:700;color:var(--txt);width:22%;}
        .lp-cmp td{color:var(--txt-soft);}
        .lp-cmp td:last-child{color:var(--txt);background:rgba(93,211,245,.05);}
        @media(max-width:760px){
            .lp-cmp thead{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;}
            .lp-cmp,.lp-cmp tbody,.lp-cmp tr,.lp-cmp th,.lp-cmp td{display:block;width:auto;}
            .lp-cmp tr{padding:18px clamp(16px,4vw,22px);border-bottom:1px solid var(--line);}
            .lp-cmp tr:last-child{border-bottom:0;}
            .lp-cmp th,.lp-cmp td{padding:6px 0;border:0;}
            .lp-cmp tbody th{width:auto;font-size:16px;margin-bottom:4px;}
            .lp-cmp td::before{content:attr(data-label);display:block;font-family:var(--ff-mono);font-size:11.5px;
                letter-spacing:.06em;text-transform:uppercase;color:var(--txt-muted);margin-bottom:2px;}
            .lp-cmp td:last-child{background:none;}
        }

        /* Svetle sekcije: mint/cijan akcenti prelaze u violet/plavo (kao .lp-card). */
        .section--light .lp-pk-card,.section--cream .lp-pk-card,
        .section--light .lp-cmp-wrap,.section--cream .lp-cmp-wrap{background:#fff;box-shadow:0 1px 2px rgba(42,28,74,.04);}
        .section--light .lp-pk-ic,.section--cream .lp-pk-ic{background:rgba(79,70,152,.08);border-color:rgba(79,70,152,.18);color:var(--violet);}
        .section--light .lp-pk-list li::before,.section--cream .lp-pk-list li::before{border-color:var(--violet);}
        .section--light .lp-pk-more,.section--cream .lp-pk-more,
        .section--light .lp-cmp thead th:last-child,.section--cream .lp-cmp thead th:last-child{color:var(--violet);}
    </style>
HTML;

// Hero SVG je LCP, a <img> je posle ~85 KB inline CSS-a - preload na vrhu <head>-a (2026-12-29).
$hero_preload = '<link rel="preload" as="image" href="' . $base . '/img/' . $PG['img'] . '" fetchpriority="high">';
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';

$bg_class = fn($bg) => 'section' . ($bg === 'light' ? ' section--light' : ($bg === 'cream' ? ' section--cream' : ''));
?>

<!-- HERO: tekst + slika -->
<header class="lp-hero">
    <div class="lp-hero-glow" aria-hidden="true"></div>
    <div class="container">
        <div class="lp-grid">
            <div>
                <nav class="lp-crumb" aria-label="<?= $lang === 'sr' ? 'Putanja' : 'Breadcrumb' ?>">
                    <a href="<?= $home ?>"><?= htmlspecialchars($U['crumb_home']) ?></a><span class="lp-crumb-sep" aria-hidden="true">/</span>
                    <span><?= htmlspecialchars($C['crumb']) ?></span>
                </nav>
                <div class="lp-badge"><span class="dot"></span> <?= htmlspecialchars($C['badge']) ?></div>
                <h1 class="lp-h1"><?= $C['h1'] ?></h1>
                <p class="lp-lead"><?= $C['lead'] ?></p>
                <div class="lp-actions">
                    <a href="#contact" class="btn btn--violet is-magnetic"><?= vug_icon('chat-left-text') ?> <?= htmlspecialchars($t['nav_cta']) ?></a>
                    <a href="tel:+381659377030" class="btn btn--blue is-magnetic"><?= vug_icon('telephone') ?> <?= htmlspecialchars($U['cta_phone']) ?></a>
                </div>
            </div>
            <div class="lp-figure">
                <!-- LCP element prvog ekrana: NE sme loading="lazy"; fetchpriority ga diže na vrh reda. -->
                <img src="<?= $base ?>/img/<?= $PG['img'] ?>" width="640" height="480" alt="<?= htmlspecialchars($C['img_alt']) ?>" fetchpriority="high" decoding="async">
            </div>
        </div>
    </div>
</header>

<?php
// Sekcije redom iz sadržaja; numeracija broji samo renderovane sekcije (+ kontakt na kraju).
$sn  = 0;
$num = function () use (&$sn) { return str_pad((string)(++$sn), 2, '0', STR_PAD_LEFT); };

foreach ($C['sections'] as $sec):
    $sid = htmlspecialchars($sec['id']);
    $center = $sec['type'] === 'faq';
    // Traka recenzija ima sopstvenu sekciju (partials/testimonials.php). NAMERNO nije ni na
    // jednoj uslužnoj stranici (vidi CLAUDE.md), ali tip postoji u sadržaju.
    if ($sec['type'] === 'rev') {
        $tst_num = $num(); $tst_class = $bg_class($sec['bg'] ?? ''); $tst_izrada = true;
        require __DIR__ . '/partials/testimonials.php';
        continue;
    }
    // Izdvojeni projekti (2026-12-25) - sopstvena sekcija (partials/featured-projects.php).
    if ($sec['type'] === 'projects') {
        $fp         = $sec;
        $fp_num     = $num();
        $fp_class   = $bg_class($sec['bg'] ?? '');
        $card_sizes = '(min-width: 1200px) 403px, (min-width: 992px) 31vw, (min-width: 600px) 560px, 92vw';
        require __DIR__ . '/partials/featured-projects.php';
        unset($card_sizes);
        continue;
    }
?>
<section class="<?= $bg_class($sec['bg'] ?? '') ?>" id="<?= $sid ?>" aria-labelledby="<?= $sid ?>-title">
    <div class="container">
        <div class="s-head<?= $center ? ' s-head--center' : '' ?> reveal">
            <div class="s-index"<?= $center ? ' style="justify-content:center;"' : '' ?>><strong><?= $num() ?></strong><span class="line"></span><span><?= htmlspecialchars($sec['eyebrow']) ?></span></div>
            <h2 class="s-title" id="<?= $sid ?>-title"><?= $sec['h2'] ?></h2>
            <?php if (!empty($sec['lead'])): ?><p class="s-lead"><?= $sec['lead'] ?></p><?php endif; ?>
        </div>

        <?php switch ($sec['type']):
        case 'prose': ?>
        <div class="lp-cols reveal">
            <div class="lp-prose">
                <?php foreach ($sec['paras'] as $para): ?><p><?= $para ?></p><?php endforeach; ?>
            </div>
            <aside class="lp-side">
                <div class="lp-side-h"><span class="lp-side-t"><?= $sec['side_h'] ?></span></div>
                <ul class="lp-check">
                    <?php foreach ($sec['checks'] as $ch): ?>
                    <li>
                        <span class="lp-ic"><?= vug_icon($ch[0]) ?></span>
                        <span class="lp-ct"><strong><?= htmlspecialchars($ch[1]) ?></strong><small><?= htmlspecialchars($ch[2]) ?></small></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </aside>
        </div>
        <?php break;

        case 'packages': ?>
        <div class="lp-pk stagger">
            <?php foreach ($sec['items'] as $pk): ?>
            <article class="lp-pk-card<?= $pk['featured'] ? ' is-featured' : '' ?>">
                <?php if ($pk['featured']): ?><span class="lp-pk-flag"><?= htmlspecialchars($U['pk_featured']) ?></span><?php endif; ?>
                <span class="lp-pk-ic"><?= vug_icon($pk['icon']) ?></span>
                <h3><?= htmlspecialchars($pk['name']) ?></h3>
                <p class="lp-pk-for"><?= htmlspecialchars($pk['for']) ?></p>
                <div class="lp-pk-price"><small><?= htmlspecialchars($U['pk_from']) ?></small><strong><?= htmlspecialchars($fmt_price($PRICES[$pk['key']])) ?></strong></div>
                <div class="lp-pk-inc"><?= htmlspecialchars($U['pk_inc']) ?></div>
                <ul class="lp-pk-list">
                    <?php foreach ($pk['inc'] as $inc): ?><li><?= htmlspecialchars($inc) ?></li><?php endforeach; ?>
                </ul>
                <div class="lp-pk-foot">
                    <?php if (!empty($pk['link'])): ?>
                    <a href="<?= htmlspecialchars($pk['link']) ?>" class="lp-pk-more"><?= htmlspecialchars($pk['link_label']) ?> <?= vug_icon('arrow-right') ?></a>
                    <?php endif; ?>
                    <a href="#contact" class="btn <?= $pk['featured'] ? 'btn--cyan' : 'btn--ghost' ?>"><?= vug_icon('send-fill') ?> <?= htmlspecialchars($U['pk_cta']) ?></a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php break;

        case 'cards': ?>
        <div class="lp-cards stagger">
            <?php foreach ($sec['items'] as $it): ?>
            <article class="lp-card">
                <span class="lp-card-ic"><?= vug_icon($it[0]) ?></span>
                <h3><?= htmlspecialchars($it[1]) ?></h3>
                <p><?= $it[2] ?></p>
            </article>
            <?php endforeach; ?>
        </div>
        <?php break;

        case 'compare': ?>
        <div class="lp-cmp-wrap reveal">
            <table class="lp-cmp" role="table" aria-labelledby="<?= $sid ?>-title">
                <thead role="rowgroup">
                    <tr role="row"><th scope="col" role="columnheader"><span class="sr-only"><?= $lang === 'sr' ? 'Stavka' : 'Aspect' ?></span></th><th scope="col" role="columnheader"><?= htmlspecialchars($U['cmp_col_a']) ?></th><th scope="col" role="columnheader"><?= htmlspecialchars($U['cmp_col_b']) ?></th></tr>
                </thead>
                <tbody role="rowgroup">
                    <?php foreach ($sec['rows'] as $row): ?>
                    <tr role="row">
                        <th scope="row" role="rowheader"><?= htmlspecialchars($row[0]) ?></th>
                        <td role="cell" data-label="<?= htmlspecialchars($U['cmp_col_a']) ?>"><?= htmlspecialchars($row[1]) ?></td>
                        <td role="cell" data-label="<?= htmlspecialchars($U['cmp_col_b']) ?>"><?= htmlspecialchars($row[2]) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php break;

        case 'steps': ?>
        <ol class="lp-steps stagger">
            <?php foreach ($sec['steps'] as $si => $st): ?>
            <li class="lp-step">
                <span class="lp-step-rail"><span class="lp-step-n"><?= $si + 1 ?></span></span>
                <div>
                    <h3><?= htmlspecialchars($st[0]) ?></h3>
                    <p><?= $st[1] ?></p>
                </div>
            </li>
            <?php endforeach; ?>
        </ol>
        <?php break;

        case 'split': ?>
        <div class="lp-split">
            <ol class="lp-steps stagger">
                <?php foreach ($sec['steps'] as $si => $st): ?>
                <li class="lp-step">
                    <span class="lp-step-rail"><span class="lp-step-n"><?= $si + 1 ?></span></span>
                    <div>
                        <h3><?= htmlspecialchars($st[0]) ?></h3>
                        <p><?= $st[1] ?></p>
                    </div>
                </li>
                <?php endforeach; ?>
            </ol>
            <aside class="lp-note reveal">
                <h3><?= htmlspecialchars($sec['note_h']) ?></h3>
                <p><?= $sec['note'] ?></p>
                <div class="lp-btns">
                    <a href="#contact" class="btn btn--violet is-magnetic"><?= vug_icon('send-fill') ?> <?= htmlspecialchars($U['cta_primary']) ?></a>
                    <a href="tel:+381659377030" class="btn btn--ghost"><?= vug_icon('telephone') ?> <?= htmlspecialchars($U['cta_phone']) ?></a>
                </div>
            </aside>
        </div>
        <?php break;

        case 'chips': ?>
        <ul class="lp-chips stagger">
            <?php foreach ($sec['items'] as $in): ?><li><?= htmlspecialchars($in) ?></li><?php endforeach; ?>
        </ul>
        <?php break;

        case 'faq': ?>
        <div class="faq-cards stagger">
            <?php foreach ($sec['items'] as $fi => $f): ?>
            <details class="faq-card"<?= $fi === 0 ? ' open' : '' ?>>
                <summary class="faq-card-summary">
                    <div class="faq-card-head">
                        <span class="faq-card-num"><?= str_pad((string)($fi + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <span class="faq-card-ic"><?= vug_icon($f[0]) ?></span>
                    </div>
                    <h3 class="faq-card-q"><?= htmlspecialchars($f[1]) ?></h3>
                    <span class="faq-card-toggle" aria-hidden="true"></span>
                </summary>
                <p class="faq-card-a"><?= $f[2] ?></p>
            </details>
            <?php endforeach; ?>
        </div>
        <?php break;
        endswitch; ?>
    </div>
</section>
<?php endforeach; ?>

<?php
/* KONTAKT - isti markup kao na početnoj, iz partials/contact.php (jedan izvor forme). */
$contact_num = $num();
require __DIR__ . '/partials/contact.php';
?>

<?php require __DIR__ . '/partials/footer.php'; ?>
