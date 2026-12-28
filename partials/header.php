<?php
/**
 * Deljeni header — uključuje se ODMAH posle <body> na svakoj stranici.
 * Emituje: traku napretka skrolovanja, SVG sprite, skip-link, pozadine
 * (mesh/grain), custom cursor, glavnu + mobilnu navigaciju i otvara
 * <main id="main">.
 *
 * Zahteva (definisati PRE require-a):
 *   $t     — jezički niz (lang/*.php)
 *   $base  — bazna putanja bez kose crte na kraju ('' na produkciji, '/VUG digital' na lokalu)
 *   $home  — URL početne za trenutni jezik
 *
 * Opciono:
 *   $nav_prefix        — prefiks za sidra ('' na početnoj, $home na podstranicama)  [default '']
 *   $contact_href      — cilj CTA dugmeta „Pošaljite upit“ (forma) [default $nav_prefix.'#contact']
 *   $cta_href          — link CTA dugmeta u navigaciji            [default $contact_href]
 *   (Stavka „Kontakt“ u meniju i futeru od 2026-11-14 UVEK vodi na /kontakt.)
 *   $show_lang_toggle  — prikaži prekidač jezika                  [default true]
 *   $href_other        — URL druge jezičke verzije (za prekidač)
 *   $nav_active        — 'projects' na portfoliju (stavka dobija aria-current)
 */
$nav_prefix       = $nav_prefix       ?? '';
$contact_href     = $contact_href     ?? ($nav_prefix . '#contact');
$cta_href         = $cta_href         ?? $contact_href;
$show_lang_toggle = $show_lang_toggle ?? true;
$is_sr            = (($t['lang_code'] ?? 'sr') === 'sr');

require_once __DIR__ . '/../php/routes.php';
$nav_lang = $is_sr ? 'sr' : 'en';

// Lokalne landing i uslužne stranice - JEDAN spisak za padajuću listu „Usluge“
// (desktop), mobilni meni i kolonu usluga u futeru (footer.php koristi isti $nav_lp).
// Ključ = ruta iz php/routes.php, pa EN posetilac dobija engleski URL.
// $nav_current_lp (ključ rute) postavljaju landing.php i usluga.php - ta stavka dobija aria-current.
$nav_current_lp = $nav_current_lp ?? '';
$nav_lp = [
    // Uslužne stranice bez grada (usluga.php, 2026-11-14) - prve, jer pokrivaju celu Srbiju.
    'firma'             => $t['lp_firma'],
    'shop'              => $t['lp_shop'],
    'cena'              => $t['lp_cena'],
    'web-beograd'       => $t['lp_web_beograd'],
    'web-pancevo'       => $t['lp_web_pancevo'],
    'social-beograd'    => $t['lp_social_beograd'],
    'social-pancevo'    => $t['lp_social_pancevo'],
    'marketing-beograd' => $t['lp_marketing_beograd'],
    'marketing-pancevo' => $t['lp_marketing_pancevo'],
];
$nav_lp_attr = fn($key) => $key === $nav_current_lp ? ' aria-current="page"' : '';

// Portfolio (/projekti, /en/projects) - footer.php koristi iste promenljive.
$projects_href = vug_url('projects', $nav_lang, $base);
$projects_attr = (($nav_active ?? '') === 'projects') ? ' aria-current="page"' : '';

// Stranica Kontakt (/kontakt, /en/contact) - footer.php koristi iste promenljive.
$contact_page_href = vug_url('kontakt', $nav_lang, $base);
$contact_page_attr = (($nav_active ?? '') === 'contact') ? ' aria-current="page"' : '';
?>
<?= vug_icon_sprite() ?>

<!-- Traka napretka skrolovanja (iznad navigacije; puni se levo -> desno) -->
<div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

<a class="skip-link" href="#main"><?= $is_sr ? 'Pređite na sadržaj' : 'Skip to content' ?></a>

<!-- Gradient mesh BG -->
<div class="mesh" aria-hidden="true"></div>
<div class="grain" aria-hidden="true"></div>

<!-- Custom cursor -->
<div class="cursor" id="cursor" aria-hidden="true"></div>
<div class="cursor-ring" id="cursorRing" aria-hidden="true"></div>

<!-- NAV -->
<nav class="nav" id="nav" aria-label="<?= $is_sr ? 'Glavna navigacija' : 'Main navigation' ?>">
    <div class="container nav-inner">
        <a href="<?= $home ?>" class="brand" aria-label="VUG - <?= $is_sr ? 'Početna' : 'Home' ?>">
            <img src="<?= $base ?>/img/logoes/logo-blue-white-c-2x.png" alt="VUG Digital Agency" class="brand-logo" width="382" height="80">
        </a>

        <div class="nav-links">
            <?php /* „Usluge“ + padajuća lista. Otvara se na hover i :focus-within (tastatura) -
                     čist CSS u critical.css; na ekranima bez hover-a (tablet) prvi dodir
                     samo otvori listu (js/main.js). Linkovi su u HTML-u, pa ih Google vidi. */ ?>
            <div class="nav-dd" id="navDd">
                <a href="<?= $nav_prefix ?>#services" class="nav-link nav-dd-trigger"><?= $t['nav_services'] ?><?= vug_icon('chevron-right') ?></a>
                <div class="nav-dd-menu">
                    <a href="<?= $nav_prefix ?>#services" class="nav-dd-item"><?= $t['nav_services_all'] ?></a>
                    <?php foreach ($nav_lp as $lp_key => $lp_label): ?>
                    <a href="<?= vug_url($lp_key, $nav_lang, $base) ?>" class="nav-dd-item"<?= $nav_lp_attr($lp_key) ?>><?= htmlspecialchars($lp_label) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <a href="<?= $projects_href ?>" class="nav-link"<?= $projects_attr ?>><?= $t['nav_projects'] ?></a>
            <a href="<?= $nav_prefix ?>#about" class="nav-link"><?= $t['nav_about'] ?></a>
            <a href="<?= $nav_prefix ?>#process" class="nav-link"><?= $t['nav_process'] ?></a>
            <a href="<?= $nav_prefix ?>#faq" class="nav-link"><?= $t['nav_faq'] ?></a>
            <a href="<?= $nav_prefix ?>#references" class="nav-link"><?= $t['nav_references'] ?></a>
            <a href="<?= $contact_page_href ?>" class="nav-link"<?= $contact_page_attr ?>><?= $t['nav_contact'] ?></a>
        </div>

        <div class="nav-actions">
            <?php if ($show_lang_toggle && !empty($href_other)): ?>
            <a href="<?= $href_other ?>" class="lang-toggle">
                <span class="now"><?= $t['lang_current_label'] ?></span>/<span class="other"><?= $t['lang_other_label'] ?></span>
            </a>
            <?php endif; ?>
            <a href="<?= $cta_href ?>" class="btn btn--primary is-magnetic"><?= $t['nav_cta'] ?></a>
            <button class="nav-toggle" id="navToggle" aria-label="<?= $is_sr ? 'Meni' : 'Menu' ?>" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</nav>

<div class="nav-mobile" id="navMobile" role="navigation" aria-label="<?= $is_sr ? 'Mobilna navigacija' : 'Mobile navigation' ?>" aria-hidden="true">
    <?php /* „Usluge“ je zatvoren na početku i otvara se dodirom (<details> - radi i bez
             JS-a; linkovi su u HTML-u, pa ih Google vidi). Zatvaranje menija ga resetuje (main.js). */ ?>
    <details class="nav-mobile-dd">
        <summary><?= $t['nav_services'] ?><?= vug_icon('chevron-right') ?></summary>
        <div class="nav-mobile-sub">
            <a href="<?= $nav_prefix ?>#services"><?= $t['nav_services_all'] ?></a>
            <?php foreach ($nav_lp as $lp_key => $lp_label): ?>
            <a href="<?= vug_url($lp_key, $nav_lang, $base) ?>"<?= $nav_lp_attr($lp_key) ?>><?= htmlspecialchars($lp_label) ?></a>
            <?php endforeach; ?>
        </div>
    </details>
    <a href="<?= $projects_href ?>"<?= $projects_attr ?>><?= $t['nav_projects'] ?></a>
    <a href="<?= $nav_prefix ?>#about"><?= $t['nav_about'] ?></a>
    <a href="<?= $nav_prefix ?>#process"><?= $t['nav_process'] ?></a>
    <a href="<?= $nav_prefix ?>#faq"><?= $t['nav_faq'] ?></a>
    <a href="<?= $nav_prefix ?>#references"><?= $t['nav_references'] ?></a>
    <a href="<?= $contact_page_href ?>"<?= $contact_page_attr ?>><?= $t['nav_contact'] ?></a>
</div>

<main id="main">
