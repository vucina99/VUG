<?php
/**
 * VUG — šablon 'case': pun case study sa pravim slikama (prvi: VašTrener,
 * 2026-11-18). Uključuje ga projekat.php kad zapis ima 'template' => 'case'.
 *
 * Stranica je u bojama i fontovima BRENDA KLIJENTA (--vt-*, Rajdhani + Inter),
 * ne u VUG paleti - VUG su samo zajednički meni i futer. CSS je u css/case.css
 * (projekat.php ga ubacuje inline, jer je hero above-the-fold).
 *
 * Rasporedi (iz uputstva):
 *   a - telefon sa tačkama: slika levo, numerisana lista desno
 *   b - desktop sa tačkama: naslov centriran, široka slika, lista u 2 kolone
 *       (redosled PO KOLONAMA: prva polovina levo, druga desno) ili u 3 kolone
 *   c - red uređaja sa naslovom i opisom ispod (na telefonu slider)
 *   clients - tekst + spisak klijenata koji već koriste rešenje (AdvApp)
 *   flow - koraci povezani linijom, uz svaki telefon (KaluPizza: jedna dostava, tri uloge)
 *   scale - skala sa značenjem boja (KaluPizza: vreme dostave)
 * Broj stavke = broj bele tačke na slici - tekst je HTML, na slikama nema teksta.
 *
 * Očekuje iz projekat.php: $p, $t, $lang, $base, $home, $pf_url, $case, $c,
 * $contact_href.
 */

$vt_dir = 'img/projects/' . $p['slug'];

/**
 * <img> sa 2x/1x srcset-om. width/height su 1x dimenzije (pola fajla), a CSS
 * ima max-width:100% - slika nikad ne prelazi svoju 1x širinu (pravilo iz
 * uputstva), a na užem ekranu se smanjuje.
 */
$vt_img = function (string $name, string $alt, string $sizes, string $class = '', bool $lcp = false) use ($base, $vt_dir): string {
    static $dims = [];
    $file = dirname(__DIR__) . '/' . $vt_dir . '/' . $name . '.webp';
    $dims[$name] = $dims[$name] ?? (@getimagesize($file) ?: [2, 2]);
    [$w, $h] = $dims[$name];
    $w1 = intdiv($w, 2);
    $h1 = intdiv($h, 2);
    // Razmak u putanji (lokalni podfolder „VUG digital“) mora da bude %20: u srcset-u
    // razmak odvaja URL od opisa širine, pa bi kandidati bili neispravni (Codex 2026-12-25).
    $u  = str_replace(' ', '%20', $base . '/' . $vt_dir . '/' . $name);
    // ?v= vreme izmene: slike se keširaju godinu dana (immutable), pa nova slika = nov URL.
    $v1 = '?v=' . (@filemtime(dirname(__DIR__) . '/' . $vt_dir . '/' . $name . '-1x.webp') ?: 1);
    $v2 = '?v=' . (@filemtime($file) ?: 1);
    // Manje verzije za telefone (-800 / -1200.webp, 2026-12-29: Lighthouse LCP 4 s na studiji) -
    // dodaju se u srcset samo ako fajl postoji i uži je od 1x.
    $small = '';
    foreach ([800, 1200] as $sw) {
        $sf = dirname(__DIR__) . '/' . $vt_dir . '/' . $name . '-' . $sw . '.webp';
        if ($sw < $w1 && is_file($sf)) $small .= $u . '-' . $sw . '.webp?v=' . filemtime($sf) . ' ' . $sw . 'w, ';
    }
    return '<img' . ($class ? ' class="' . $class . '"' : '')
        . ' src="' . $u . '-1x.webp' . $v1 . '"'
        . ' srcset="' . $small . $u . '-1x.webp' . $v1 . ' ' . $w1 . 'w, ' . $u . '.webp' . $v2 . ' ' . $w . 'w"'
        . ' sizes="' . $sizes . '"'
        . ' alt="' . htmlspecialchars($alt) . '"'
        . ' width="' . $w1 . '" height="' . $h1 . '"'
        . ($lcp ? ' fetchpriority="high"' : ' loading="lazy"')
        . ' decoding="async">';
};

/* Numerisana lista stavki (tipovi a i b). */
$vt_items = function (array $items, string $mod = '') : string {
    $rows = (int) ceil(count($items) / 2);
    $out  = '<ol class="vt-items stagger' . ($mod ? ' vt-items--' . $mod : '') . '" style="--rows:' . $rows . '">';
    foreach ($items as $i => $it) {
        $out .= '<li class="vt-item"><span class="vt-item__num" aria-hidden="true">' . ($i + 1) . '</span>'
              . '<div><h3 class="vt-item__title">' . htmlspecialchars($it[0]) . '</h3>'
              . '<p class="vt-item__text">' . htmlspecialchars($it[1]) . '</p></div></li>';
    }
    return $out . '</ol>';
};

/* Kicker + naslov + uvod. */
$vt_head = function (array $s, string $id, string $mod = '') : string {
    return '<div class="vt-head' . ($mod ? ' vt-head--' . $mod : '') . ' reveal">'
        . (!empty($s['kicker']) ? '<p class="vt-kicker">' . htmlspecialchars($s['kicker']) . '</p>' : '')
        . '<h2 class="vt-h2" id="' . $id . '-title">' . htmlspecialchars($s['title']) . '</h2>'
        . (!empty($s['lead']) ? '<p class="vt-lead">' . htmlspecialchars($s['lead']) . '</p>' : '')
        . '</div>';
};

$hero = $c['hero'];
$prev_dark = false; // hero ispred petlje je tamna, ali ga deli svetla S2
$dark_run  = 0;
?>

<div class="vt-case vt-case--<?= htmlspecialchars(basename($p['case'])) ?>">

<!-- S1 — HERO -->
<header class="vt-sec vt-bg-dark vt-hero" id="project-top">
    <div class="vt-wrap vt-hero-grid">
        <div class="vt-hero-media">
            <?= $vt_img($case['hero_img'], $hero['alt'], '(max-width: 991px) calc(100vw - 40px), (max-width: 1280px) 58vw, 800px', '', true) ?>
        </div>
        <div class="vt-hero-copy">
            <nav class="vt-crumbs" aria-label="Breadcrumb">
                <a href="<?= $home ?>"><?= htmlspecialchars($t['nav_home']) ?></a>
                <span aria-hidden="true">/</span>
                <a href="<?= $pf_url ?>"><?= htmlspecialchars($t['nav_projects']) ?></a>
                <span aria-hidden="true">/</span>
                <span aria-current="page"><?= htmlspecialchars($p['title']) ?></span>
            </nav>
            <p class="vt-kicker"><?= htmlspecialchars($hero['kicker']) ?></p>
            <h1 class="vt-h1"><?= htmlspecialchars($p['title']) ?></h1>
            <p class="vt-lead"><?= htmlspecialchars($hero['lead']) ?></p>

            <dl class="vt-meta">
                <div>
                    <dt><?= htmlspecialchars($t['pdc_delivered']) ?></dt>
                    <dd><?= htmlspecialchars(implode(', ', $hero['delivered'])) ?></dd>
                </div>
                <?php if (!empty($case['stack'])): ?>
                <div>
                    <dt><?= htmlspecialchars($t['pdc_tech']) ?></dt>
                    <dd><?= htmlspecialchars(implode(', ', $case['stack'])) ?></dd>
                </div>
                <?php endif; ?>
            </dl>

            <?php if (!empty($p['url']) || !empty($case['instagram'])): ?>
            <div class="vt-links">
                <?php if (!empty($p['url'])): ?>
                <a class="vt-link" href="<?= htmlspecialchars($p['url']) ?>" target="_blank" rel="noopener">
                    <span class="vt-link__ic"><?= vug_icon('globe') ?></span>
                    <span class="vt-link__t"><?= htmlspecialchars($t['pdc_website']) ?></span>
                </a>
                <?php endif; ?>
                <?php if (!empty($case['instagram'])): ?>
                <a class="vt-link" href="https://www.instagram.com/<?= rawurlencode($case['instagram']) ?>/" target="_blank" rel="noopener" aria-label="Instagram @<?= htmlspecialchars($case['instagram']) ?>">
                    <span class="vt-link__ic"><?= vug_icon('instagram') ?></span>
                    <span class="vt-link__t">Instagram</span>
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</header>

<?php foreach ($case['sections'] as $sec):
    $id   = $sec['id'];
    $type = $sec['type'];
    $s    = $c[$id] ?? null;
    if ($type === 'quote' && empty($s)) continue; // nema citata -> nema sekcije
    $bg   = $sec['bg'] ?? 'dark';
    $dark = $bg === 'dark';
    // Uzastopne tamne sekcije dele tanka linija (60% kontejnera), kao na referenci.
    $sep  = $dark && $prev_dark;
    $prev_dark = $dark;
    // Svaka druga tamna sekcija u nizu je preslikana (.vt-flip), da se nadovezuju
    // bez šava. Hero je prva u nizu (0), pa sekcija posle njega počinje od 1.
    $dark_run = $dark ? ($sep ? $dark_run + 1 : 0) : 0;
    $flip = $dark && $dark_run % 2 === 1;
    $bg_class = ['dark' => 'vt-bg-dark', 'deep' => 'vt-bg-deep', 'light' => 'vt-bg-light', 'white' => 'vt-bg-light vt-bg-white', 'grey' => 'vt-bg-light vt-bg-grey'][$bg] ?? 'vt-bg-dark';
?>
<section class="vt-sec <?= $bg_class ?> vt-s-<?= $type ?><?= $sep ? ' vt-sep' : '' ?><?= $flip ? ' vt-flip' : '' ?>" id="<?= $id ?>" aria-labelledby="<?= $id ?>-title">

<?php if ($type === 'overview'): ?>
    <div class="vt-wrap">
        <div class="vt-narrow reveal">
            <?php // width/height iz samog fajla (logotipi klijenata imaju različite proporcije)
                  [$lw, $lh] = @getimagesize(dirname(__DIR__) . '/' . $vt_dir . '/' . $case['logo_img'] . '.webp') ?: [108, 96]; ?>
            <img class="vt-logo" src="<?= $base ?>/<?= $vt_dir ?>/<?= $case['logo_img'] ?>.webp?v=<?= @filemtime(dirname(__DIR__) . '/' . $vt_dir . '/' . $case['logo_img'] . '.webp') ?: 1 ?>" alt="<?= htmlspecialchars($s['logo_alt']) ?>" width="<?= (int) $lw ?>" height="<?= (int) $lh ?>" loading="lazy" decoding="async">
            <h2 class="vt-sr" id="<?= $id ?>-title"><?= htmlspecialchars($p['title']) ?></h2>
            <?php foreach ($s['text'] as $para): ?><p class="vt-body vt-body--lg"><?= htmlspecialchars($para) ?></p><?php endforeach; ?>
            <?php if (!empty($s['note'])): // npr. „podaci na snimcima su izmišljeni“ (AdvApp) ?>
            <p class="vt-note"><?= htmlspecialchars($s['note']) ?></p>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ($type === 'b'): ?>
    <div class="vt-wrap"><?= $vt_head($s, $id, 'center') ?></div>
    <div class="vt-wide">
        <div class="vt-scroll">
            <!-- Na telefonu je tekst u snimku laptopa sitan (2-4px), pa se dodirom
                 otvara u lightbox-u (projekat.php) u punoj visini, sa vodoravnim
                 pomeranjem (data-pan, css/case.css). Stranica sama ne skroluje vodoravno. -->
            <button type="button" class="vt-zoom js-lb" data-pan data-src="<?= $base ?>/<?= $vt_dir ?>/<?= $sec['img'] ?>.webp?v=<?= @filemtime(dirname(__DIR__) . '/' . $vt_dir . '/' . $sec['img'] . '.webp') ?: 1 ?>" data-cap="<?= htmlspecialchars($s['alt']) ?>" aria-label="<?= htmlspecialchars($t['pdc_zoom'] . ': ' . $s['alt']) ?>">
                <?= $vt_img($sec['img'], $s['alt'], '(max-width: 1680px) 100vw, 1680px', 'vt-shot reveal') ?>
                <span class="vt-zoom__ic" aria-hidden="true"><?= vug_icon('arrows-angle-expand') ?></span>
            </button>
        </div>
    </div>
    <div class="vt-wrap"><?= $vt_items($s['items'], (string) ($sec['cols'] ?? 2)) ?></div>

<?php elseif ($type === 'a'): ?>
    <div class="vt-wrap vt-a-grid">
        <div class="vt-a-media">
            <?= $vt_img($sec['img'], $s['alt'], '(max-width: 991px) 420px, 40vw', 'vt-shot reveal') ?>
        </div>
        <div class="vt-a-copy">
            <?= $vt_head($s, $id) ?>
            <?= $vt_items($s['items']) ?>
        </div>
    </div>

<?php elseif ($type === 'c'): ?>
    <div class="vt-wrap">
        <?= $vt_head($s, $id, 'center') ?>
        <div class="vt-row stagger" style="--n:<?= count($sec['imgs']) ?>">
            <?php foreach ($sec['imgs'] as $i => $img): $sh = $s['shots'][$i]; ?>
            <figure class="vt-dev">
                <?= $vt_img($img, $sh[0], '(max-width: 767px) 300px, (max-width: 1199px) 45vw, 25vw') ?>
                <figcaption>
                    <h3 class="vt-dev__title"><?= htmlspecialchars($sh[1]) ?></h3>
                    <p class="vt-dev__text"><?= htmlspecialchars($sh[2]) ?></p>
                </figcaption>
            </figure>
            <?php endforeach; ?>
        </div>
    </div>

<?php elseif ($type === 'panels'): ?>
    <div class="vt-wrap">
        <?= $vt_head($s, $id, 'center') ?>
        <div class="vt-panels stagger">
            <?php foreach ($s['cards'] as $card): ?>
            <div class="vt-glass">
                <h3 class="vt-glass__title"><?= htmlspecialchars($card[0]) ?></h3>
                <p class="vt-body"><?= htmlspecialchars($card[1]) ?></p>
                <ul class="vt-ticks">
                    <?php foreach ($card[2] as $li): ?><li><?= htmlspecialchars($li) ?></li><?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php elseif ($type === 'clients'): ?>
    <?php /* Ko već koristi rešenje (prvi: AdvApp, 2026-12-16): tekst levo, desno tamna
             kartica sa spiskom. $s['users'] = nazivi klijenata; $s['more'] = poslednja
             stavka spiska („i druge…“), sa sledećim brojem, ali vizuelno odvojena. */
          $users = array_values($s['users']); ?>
    <div class="vt-wrap vt-clients">
        <div class="vt-clients__copy reveal">
            <?php if (!empty($s['kicker'])): ?><p class="vt-kicker"><?= htmlspecialchars($s['kicker']) ?></p><?php endif; ?>
            <h2 class="vt-h2" id="<?= $id ?>-title"><?= htmlspecialchars($s['title']) ?></h2>
            <?php foreach ($s['text'] as $para): ?><p class="vt-body vt-body--lg"><?= htmlspecialchars($para) ?></p><?php endforeach; ?>
        </div>
        <div class="vt-clients__card reveal">
            <p class="vt-clients__label" id="<?= $id ?>-users"><?= htmlspecialchars($s['users_title']) ?></p>
            <ul class="vt-clients__list" role="list" aria-labelledby="<?= $id ?>-users">
                <?php foreach ($users as $i => $u): ?>
                <li><span class="vt-clients__n" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span><span><?= htmlspecialchars($u) ?></span></li>
                <?php endforeach; ?>
                <?php if (!empty($s['more'])): ?>
                <li class="vt-clients__more"><span class="vt-clients__n" aria-hidden="true"><?= sprintf('%02d', count($users) + 1) ?></span><span><?= htmlspecialchars($s['more']) ?></span></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

<?php elseif ($type === 'flow'): ?>
    <?php /* Tok jedne stavke kroz uloge (prvi: KaluPizza, 2026-12-18): numerisani koraci
             povezani linijom (≥768px vodoravno, ispod vertikalno - pravilo za korake sa
             krugovima), uz svaki korak uloga, naslov, opis i telefon.
             $s['steps'] = [[uloga, naslov, opis, alt], …], $sec['imgs'] = slike istim redom. */ ?>
    <div class="vt-wrap">
        <?= $vt_head($s, $id, 'center') ?>
        <ol class="vt-flow stagger" style="--n:<?= count($s['steps']) ?>">
            <?php foreach ($s['steps'] as $i => $st): ?>
            <li class="vt-flow__step">
                <span class="vt-flow__n" aria-hidden="true"><?= $i + 1 ?></span>
                <div class="vt-flow__body">
                    <p class="vt-flow__role"><?= htmlspecialchars($st[0]) ?></p>
                    <h3 class="vt-flow__title"><?= htmlspecialchars($st[1]) ?></h3>
                    <p class="vt-flow__text"><?= htmlspecialchars($st[2]) ?></p>
                    <?= $vt_img($sec['imgs'][$i], $st[3], '(max-width: 767px) 260px, (max-width: 1199px) 30vw, 340px', 'vt-flow__img') ?>
                </div>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>

<?php elseif ($type === 'scale'): ?>
    <?php /* Skala sa značenjem boja (prvi: KaluPizza - vreme dostave): $s['levels'] =
             [[vrednost, naziv, opis, 'ok'|'warn'|'danger'], …]. */ ?>
    <div class="vt-wrap">
        <?= $vt_head($s, $id, 'center') ?>
        <ul class="vt-scale stagger" role="list">
            <?php foreach ($s['levels'] as $lv): ?>
            <li class="vt-scale__lv vt-scale__lv--<?= htmlspecialchars($lv[3]) ?>">
                <span class="vt-scale__bar" aria-hidden="true"></span>
                <p class="vt-scale__v"><?= htmlspecialchars($lv[0]) ?></p>
                <h3 class="vt-scale__title"><?= htmlspecialchars($lv[1]) ?></h3>
                <p class="vt-scale__text"><?= htmlspecialchars($lv[2]) ?></p>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php if (!empty($s['note'])): ?><p class="vt-scale__note reveal"><?= htmlspecialchars($s['note']) ?></p><?php endif; ?>
    </div>

<?php elseif ($type === 'goal'): ?>
    <svg class="vt-orbits" viewBox="0 0 600 600" aria-hidden="true" focusable="false">
        <circle cx="300" cy="300" r="120"/><circle cx="300" cy="300" r="190"/><circle cx="300" cy="300" r="260"/>
        <circle class="vt-orbit-dot vt-orbit-dot--a" cx="490" cy="300" r="9"/>
        <circle class="vt-orbit-dot vt-orbit-dot--b" cx="208" cy="76" r="7"/>
    </svg>
    <div class="vt-wrap">
        <div class="vt-narrow reveal">
            <h2 class="vt-h2" id="<?= $id ?>-title"><?= htmlspecialchars($s['title']) ?></h2>
            <?php foreach ($s['text'] as $para): ?><p class="vt-body vt-body--lg"><?= htmlspecialchars($para) ?></p><?php endforeach; ?>
        </div>
    </div>

<?php elseif ($type === 'stats'): ?>
    <div class="vt-wrap">
        <h2 class="vt-sr" id="<?= $id ?>-title"><?= htmlspecialchars($s['title']) ?></h2>
        <div class="vt-stats stagger">
            <?php foreach ($case['stats'] as $i => $st): ?>
            <div class="vt-stat">
                <div class="vt-stat__v"><span class="counter" data-target="<?= (int) $st['v'] ?>" data-suffix="<?= htmlspecialchars($st['suf']) ?>"><?= (int) $st['v'] . htmlspecialchars($st['suf']) ?></span></div>
                <div class="vt-stat__l"><?= htmlspecialchars($s['labels'][$i]) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php elseif ($type === 'style'): ?>
    <div class="vt-wrap">
        <?= $vt_head($s, $id) ?>
        <div class="vt-narrow reveal">
            <?php foreach ($s['text'] as $para): ?><p class="vt-body"><?= htmlspecialchars($para) ?></p><?php endforeach; ?>
        </div>

        <h3 class="vt-h3 reveal"><?= htmlspecialchars($s['colors_title']) ?></h3>
        <ul class="vt-swatches stagger">
            <?php foreach ($case['colors'] as $i => $hex): ?>
            <li class="vt-swatch">
                <span class="vt-swatch__dot<?= $hex === '#FFFFFF' ? ' is-white' : '' ?>" style="background:<?= $hex ?>"></span>
                <span class="vt-swatch__name"><?= htmlspecialchars($s['colors'][$i][0]) ?></span>
                <span class="vt-swatch__hex"><?= $hex ?></span>
                <span class="vt-swatch__use"><?= htmlspecialchars($s['colors'][$i][1]) ?></span>
            </li>
            <?php endforeach; ?>
        </ul>

        <h3 class="vt-h3 reveal"><?= htmlspecialchars($s['type_title']) ?></h3>
        <?php
        /* Jedan ili više fontova: $s['fonts'] = [[naziv, uloga, 'head'|'body', [[težina, naziv]…]], …].
           Bez 'fonts' (VašTrener) - jedan font za naslove, Rajdhani, sa $s['weights'].
           Veličine ($case['type_sizes']) idu samo uz prvi font. */
        $vt_fonts = $s['fonts'] ?? [['Rajdhani', $s['font_family'], 'head', $s['weights']]];
        foreach ($vt_fonts as $fi => $font): ?>
        <div class="vt-type vt-type--<?= $font[2] === 'body' ? 'body' : 'head' ?> reveal">
            <div class="vt-type__font">
                <p class="vt-type__name"><?= htmlspecialchars($font[0]) ?></p>
                <p class="vt-type__family"><?= htmlspecialchars($font[1]) ?></p>
                <p class="vt-type__abc">Aa Bb Cc Čč Ćć Dd Đđ Ee Ff Gg Hh Ii Jj Kk Ll Mm Nn Oo Pp Rr Ss Šš Tt Uu Vv Zz Žž<br>0 1 2 3 4 5 6 7 8 9 ! ? € %</p>
            </div>
            <div class="vt-type__col">
                <p class="vt-type__label"><?= htmlspecialchars($s['weights_title']) ?></p>
                <?php foreach ($font[3] as $wt): ?><p class="vt-type__weight" style="font-weight:<?= (int) $wt[0] ?>"><?= htmlspecialchars($wt[1]) ?></p><?php endforeach; ?>
            </div>
            <?php if ($fi === 0): ?>
            <div class="vt-type__col vt-type__col--sizes">
                <p class="vt-type__label"><?= htmlspecialchars($s['sizes_title']) ?></p>
                <?php foreach ($case['type_sizes'] as $sz): ?>
                <p class="vt-type__size" style="--fs:<?= (int) $sz[0] ?>px;font-size:<?= (int) $sz[0] ?>px;line-height:<?= (int) $sz[1] ?>px"><?= htmlspecialchars(sprintf($s['size_label'], $sz[0], $sz[1])) ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>

<?php elseif ($type === 'quote'): ?>
    <div class="vt-wrap">
        <h2 class="vt-sr" id="<?= $id ?>-title"><?= htmlspecialchars($p['title']) ?></h2>
        <figure class="vt-quote reveal">
            <span class="vt-quote__mark" aria-hidden="true">“</span>
            <blockquote><p><?= htmlspecialchars($s[0]) ?></p></blockquote>
            <figcaption><strong><?= htmlspecialchars($s[1]) ?></strong><span><?= htmlspecialchars($s[2]) ?></span></figcaption>
        </figure>
    </div>
<?php endif; ?>

</section>
<?php endforeach; ?>

<!-- S22 — JOŠ PROJEKATA (bela; poslednja sekcija pre futera je uvek svetla) -->
<section class="vt-sec vt-more section--light" id="next" aria-labelledby="next-title">
    <div class="vt-wrap">
        <div class="vt-more__head reveal">
            <h2 class="vt-h2" id="next-title"><?= htmlspecialchars($t['pdc_more_title']) ?></h2>
            <div class="vt-more__nav">
                <button type="button" class="vt-arrow js-vt-prev" aria-controls="vtSlider" aria-label="<?= htmlspecialchars($t['pd_prev']) ?>"><?= vug_icon('arrow-left') ?></button>
                <button type="button" class="vt-arrow js-vt-next" aria-controls="vtSlider" aria-label="<?= htmlspecialchars($t['pd_next']) ?>"><?= vug_icon('arrow-right') ?></button>
            </div>
        </div>
        <div class="vt-slider" id="vtSlider">
            <?php
            $self = $p;
            // Slajder: 3 kartice od 992px (do ~384px), 2 na tabletu, 86% na telefonu (css/case.css .vt-slider)
            $card_sizes = '(min-width: 1280px) 384px, (min-width: 992px) 30vw, (min-width: 768px) 46vw, 82vw';
            foreach (vug_projects($lang) as $p):
                if ($p['slug'] === $self['slug']) continue; ?>
            <div class="vt-slide"><?php require __DIR__ . '/project-card.php'; ?></div>
            <?php endforeach;
            $p = $self; unset($card_sizes); ?>
        </div>
    </div>
</section>

</div>

<!-- POZIV NA KONTAKT — siva (cream) traka u VUG dizajnu, ne u bojama klijenta
     (zahtev 2026-12-15: „kao sa našeg sajta“). Levo bold naslov u dva reda
     („Planirate“ / „sličan projekat?“ sa gradijentom) i kratak tekst ispod njega, desno
     „Pošaljite upit“ + „Pozovite“ (bez broja telefona u dugmetu). BEZ oznake „Sledeći
     korak“ i bez zelene tačke sa „Odgovaramo u roku…“ (uklonjeno na zahtev isti dan). Stoji van .vt-case, pa
     važe VUG tokeni i fontovi. Poslednja sekcija pre futera je svetla. -->
<section class="section section--cream vt-cta" aria-labelledby="vt-cta-title">
    <div class="container">
        <div class="vt-cta__in reveal">
            <div class="vt-cta__copy">
                <h2 class="vt-cta__title" id="vt-cta-title">
                    <span><?= htmlspecialchars($t['pd_cta_title_1']) ?></span>
                    <em><?= htmlspecialchars($t['pd_cta_title_2']) ?></em>
                </h2>
                <p class="vt-cta__lead"><?= htmlspecialchars($t['cta_subtitle']) ?></p>
            </div>
            <div class="pd-cta-actions">
                <a href="<?= $contact_href ?>" class="btn btn--primary is-magnetic">
                    <?= htmlspecialchars($t['cta_primary']) ?>
                    <?= vug_icon('arrow-up-right') ?>
                </a>
                <a href="tel:+381659377030" class="btn btn--ghost">
                    <?= vug_icon('telephone-fill') ?>
                    <?= htmlspecialchars($t['pdc_call']) ?>
                </a>
            </div>
        </div>
    </div>
</section>
