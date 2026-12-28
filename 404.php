<?php
/**
 * VUG — brendirana 404 stranica (pravi HTTP 404 status).
 * Koristi zajednički layout: partials/head + header + footer.
 * Postavljena preko: ErrorDocument 404 /404.php (u .htaccess).
 */
http_response_code(404);

$req = $_SERVER['REQUEST_URI'] ?? '';
// Jezik iz putanje (ne iz query stringa - /kontakt?ref=/en/ nije engleska stranica).
$base404 = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$path404 = preg_replace('#/{2,}#', '/', rawurldecode((string) parse_url($req, PHP_URL_PATH)));
if ($base404 !== '' && str_starts_with($path404, $base404)) $path404 = substr($path404, strlen($base404));
$lang = preg_match('#^/en(/|$)#', $path404) ? 'en' : 'sr';
$t = require __DIR__ . '/lang/' . $lang . '.php';
require __DIR__ . '/php/icons.php';

$SITE_URL    = 'https://vugagency.com';
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$home = $base === '' ? '/' : $base . '/';
if ($lang === 'en') $home = $base . '/en';
$phone_clean = preg_replace('/\s+/', '', $t['contact_info_phone']);

$copy = $lang === 'sr' ? [
    'title'    => 'Stranica nije pronađena | VUG Digital Agency',
    'eyebrow'  => 'Greška 404 · Stranica ne postoji',
    'h1'       => 'Ova stranica se izgubila u digitalnom svemiru',
    'lead'     => 'Link koji ste pratili je možda zastareo, preimenovan ili nikada nije ni postojao. Bez brige - vratimo Vas na pravi put.',
    'home'     => 'Nazad na početnu',
    'contact'  => 'Javite nam se',
    'explore'  => 'Ili istražite dalje',
    'services' => 'Usluge',
    'refs'     => 'Reference',
    'faq'      => 'Česta pitanja',
    'contact2' => 'Kontakt',
] : [
    'title'    => 'Page not found | VUG Digital Agency',
    'eyebrow'  => 'Error 404 · Page not found',
    'h1'       => 'This page got lost in the digital universe',
    'lead'     => 'The link you followed may be outdated, renamed, or never existed. No worries - let’s get you back on track.',
    'home'     => 'Back to home',
    'contact'  => 'Get in touch',
    'explore'  => 'Or explore further',
    'services' => 'Services',
    'refs'     => 'References',
    'faq'      => 'FAQ',
    'contact2' => 'Contact',
];

$links = [
    ['#services',   'code-slash', $copy['services']],
    ['#references', 'briefcase',  $copy['refs']],
    ['#faq',        'chat-dots',  $copy['faq']],
    ['#contact',    'envelope',   $copy['contact2']],
];

/* ── Zajednički layout ── */
$meta_title       = $copy['title'];
$meta_description = $copy['lead'];
// Bez canonical-a: 404 nije duplikat početne (canonical ka „/“ je bio pogrešan
// signal); head.php izostavlja canonical i og:url kad je $canonical prazan.
$canonical        = '';
$robots           = 'noindex, follow';
$href_other       = $lang === 'sr' ? $base . '/en' : ($base === '' ? '/' : $base . '/');

$nav_prefix       = $home;
$contact_href     = $home . '#contact';
$cta_href         = $home . '#contact';
$show_lang_toggle = true;

$extra_head = <<<'HTML'
    <style>
        .e404 {
            position: relative; z-index: 1;
            min-height: calc(100vh - var(--nav-h)); min-height: calc(100svh - var(--nav-h));
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            text-align: center; padding: 80px 20px 70px; overflow: hidden;
        }
        .e404-eyebrow {
            display: inline-flex; align-items: center; justify-content: center;
            flex-wrap: wrap; gap: 6px 12px; max-width: 100%;
            font-family: var(--ff-mono); font-size: 13px; font-weight: 600;
            letter-spacing: 0.16em; text-transform: uppercase; color: var(--txt-muted);
            margin-bottom: 20px;
        }
        .e404-eyebrow .dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--mint); box-shadow: 0 0 16px var(--mint);
            animation: e404-pulse 2s infinite;
        }
        @keyframes e404-pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(207, 251, 246, 0.6); }
            70% { box-shadow: 0 0 0 12px rgba(207, 251, 246, 0); }
        }
        .e404-num-wrap { position: relative; display: inline-block; margin: 4px 0 6px; }
        .e404-num-wrap::before {
            content: ""; position: absolute; left: 50%; top: 52%;
            width: 78%; height: 62%; transform: translate(-50%, -50%);
            background: radial-gradient(ellipse at center, rgba(93, 211, 245, 0.40), transparent 65%);
            filter: blur(60px); z-index: -1; pointer-events: none;
        }
        .e404-num {
            font-family: var(--ff-mono); font-weight: 700; line-height: 0.82;
            letter-spacing: -0.04em; font-size: clamp(96px, 30vw, 360px);
            background: linear-gradient(125deg, var(--mint) 0%, var(--cyan) 45%, var(--soft) 100%);
            -webkit-background-clip: text; background-clip: text;
            -webkit-text-fill-color: transparent; color: var(--mint);
            animation: e404-float 6s ease-in-out infinite;
        }
        @keyframes e404-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-16px); }
        }
        .e404-h1 {
            font-size: clamp(26px, 4vw, 44px); font-weight: 800;
            letter-spacing: -0.03em; line-height: 1.08; color: var(--txt);
            max-width: 20ch; margin: 6px auto 0;
        }
        .e404-lead {
            font-size: clamp(16px, 1.6vw, 19px); line-height: 1.6;
            color: var(--txt-soft); max-width: 54ch; margin: 20px auto 36px;
        }
        .e404-actions { display: flex; flex-wrap: wrap; gap: 14px; justify-content: center; }
        .e404-explore { margin-top: 44px; }
        .e404-explore-label {
            font-family: var(--ff-mono); font-size: 12px; font-weight: 600;
            letter-spacing: 0.14em; text-transform: uppercase; color: var(--txt-muted);
            display: block; margin-bottom: 16px;
        }
        .e404-links { display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; }
        .e404-links a {
            display: inline-flex; align-items: center; gap: 9px;
            padding: 11px 20px; border-radius: 100px;
            border: 1px solid var(--line-strong); color: var(--txt-soft);
            font-weight: 600; font-size: 14px;
            transition: color .25s, border-color .25s, background .25s, transform .25s;
        }
        .e404-links a:hover {
            color: var(--mint); border-color: rgba(207, 251, 246, 0.4);
            background: rgba(207, 251, 246, 0.06); transform: translateY(-2px);
        }
        .e404-links .vi { font-size: 15px; }
        @media (prefers-reduced-motion: reduce) {
            .e404-num { animation: none; }
            .e404-eyebrow .dot { animation: none; }
            .e404-links a:hover { transform: none; }
        }
    </style>
HTML;

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
?>

<div class="e404">
    <span class="e404-eyebrow">
        <span class="dot"></span>
        <?= htmlspecialchars($copy['eyebrow']) ?>
    </span>

    <div class="e404-num-wrap">
        <div class="e404-num" aria-hidden="true">404</div>
    </div>

    <h1 class="e404-h1"><?= htmlspecialchars($copy['h1']) ?></h1>
    <p class="e404-lead"><?= htmlspecialchars($copy['lead']) ?></p>

    <div class="e404-actions">
        <a href="<?= $home ?>" class="btn btn--primary"><?= vug_icon('arrow-right') ?> <?= htmlspecialchars($copy['home']) ?></a>
        <a href="<?= $home ?>#contact" class="btn btn--ghost"><?= vug_icon('chat-left-text') ?> <?= htmlspecialchars($copy['contact']) ?></a>
    </div>

    <nav class="e404-explore" aria-label="<?= $lang === 'sr' ? 'Korisni linkovi' : 'Helpful links' ?>">
        <span class="e404-explore-label"><?= htmlspecialchars($copy['explore']) ?></span>
        <div class="e404-links">
            <?php foreach ($links as $l): ?>
                <a href="<?= $home . $l[0] ?>"><?= vug_icon($l[1]) ?> <?= htmlspecialchars($l[2]) ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
