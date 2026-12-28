<?php
/**
 * VUG - JEDAN izvor adresa stranica (2026-12-25).
 *
 * Do 2026-12-25 EN stranice su imale srpski slug pod /en/ (/en/izrada-web-sajta-pancevo).
 * Na zahtev korisnika („kad je en verzija da se menja i url na engleskom“) EN
 * verzije imaju engleske slugove, a stari EN URL-ovi se 301-uju na nove u
 * .htaccess (blok „Stari EN URL-ovi“). Ključ rute je jezik-neutralan; svaka ruta
 * ima putanju za 'sr' i 'en' (bez kose crte na početku, '' = početna).
 *
 * Nova stranica = nov ključ ovde + RewriteRule za obe putanje u .htaccess (i u
 * regex pravila „3)“) + URL-ovi u sitemap.xml. Linkovi se NIKAD ne slažu ručno
 * ('/en/' . $slug) - uvek kroz vug_url()/vug_abs().
 */

const VUG_ROUTES = [
    'home'              => ['sr' => '',                                  'en' => 'en'],
    // Lokalne landing stranice (landing.php): ključ = "<svc>-<loc>"
    'web-pancevo'       => ['sr' => 'izrada-web-sajta-pancevo',          'en' => 'en/web-design-pancevo'],
    'web-beograd'       => ['sr' => 'izrada-web-sajta-beograd',          'en' => 'en/web-design-belgrade'],
    'social-pancevo'    => ['sr' => 'vodjenje-drustvenih-mreza-pancevo', 'en' => 'en/social-media-management-pancevo'],
    'social-beograd'    => ['sr' => 'vodjenje-drustvenih-mreza-beograd', 'en' => 'en/social-media-management-belgrade'],
    'marketing-pancevo' => ['sr' => 'marketing-agencija-pancevo',        'en' => 'en/digital-marketing-agency-pancevo'],
    'marketing-beograd' => ['sr' => 'marketing-agencija-beograd',        'en' => 'en/digital-marketing-agency-belgrade'],
    // Uslužne stranice bez grada (usluga.php): ključ = parametar p
    'cena'              => ['sr' => 'cena-izrade-sajta',                 'en' => 'en/website-design-prices'],
    'firma'             => ['sr' => 'izrada-sajta-za-firmu',             'en' => 'en/business-website-development'],
    'shop'              => ['sr' => 'izrada-internet-prodavnice',        'en' => 'en/ecommerce-website-development'],
    // Ostale stranice
    'kontakt'           => ['sr' => 'kontakt',                           'en' => 'en/contact'],
    'projects'          => ['sr' => 'projekti',                          'en' => 'en/projects'],
    // Politika privatnosti (legal.php) - vraćena 2026-12-28 kao konačan tekst
    'privacy'           => ['sr' => 'politika-privatnosti',              'en' => 'en/privacy-policy'],
];

/** Putanja rute bez vodeće kose crte ('' za srpsku početnu). */
function vug_route_path(string $key, string $lang): string {
    return VUG_ROUTES[$key][$lang === 'en' ? 'en' : 'sr'];
}

/** Base-aware link za HTML ($base je '' na produkciji, '/VUG digital' na lokalu). */
function vug_url(string $key, string $lang, string $base): string {
    $path = vug_route_path($key, $lang);
    return $path === '' ? ($base === '' ? '/' : $base . '/') : $base . '/' . $path;
}

/**
 * Putanja zahteva relativno na sajt, bez query stringa i bez kosih crta na krajevima.
 * Uzastopne kose crte se sažimaju jer ih Apache sažima pre mod_rewrite pravila, a PHP
 * dobija originalni REQUEST_URI (/en//web-design-belgrade bi inače promašio rutu).
 */
function vug_request_path(string $base): string {
    $path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH));
    $path = preg_replace('#/{2,}#', '/', $path);
    if ($base !== '' && str_starts_with($path, $base)) $path = substr($path, strlen($base));
    return trim($path, '/');
}

/**
 * Query string zahteva bez parametara rutiranja (lang, slug, doc, p, svc, loc), za
 * 301 preusmerenja: utm_*, gclid i ostalo se prenosi netaknuto (bez parse_str, da se
 * ponovljeni parametri i tačke u nazivima ne izmene). Vraća '' ili '?…'.
 */
function vug_keep_query(array $drop = ['lang', 'slug', 'doc', 'p', 'svc', 'loc']): string {
    $q = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
    $keep = array_filter(explode('&', $q), function ($pair) use ($drop) {
        return $pair !== '' && !in_array(urldecode(explode('=', $pair, 2)[0]), $drop, true);
    });
    return $keep ? '?' . implode('&', $keep) : '';
}

/**
 * Ruta iz PUTANJE zahteva (bez query stringa): ['key' => …, 'lang' => 'sr'|'en'] ili null.
 * Putanja je merodavna - .htaccess prepisuje uz [QSA], pa bi parametar iz adrese
 * (/izrada-web-sajta-pancevo?loc=beograd) inače pregazio stranicu (Codex, 2026-12-25).
 * Kosa crta na kraju se toleriše (pravilo „3)“ je ionako 301-uje).
 */
function vug_route_match(string $base): ?array {
    $path = vug_request_path($base);
    foreach (VUG_ROUTES as $key => $paths) {
        foreach ($paths as $lang => $p) {
            if ($p === $path) return ['key' => $key, 'lang' => $lang];
        }
    }
    return null;
}

/** Apsolutni URL (canonical, hreflang, JSON-LD, sitemap). */
function vug_abs(string $key, string $lang, string $site): string {
    $path = vug_route_path($key, $lang);
    return $path === '' ? $site . '/' : $site . '/' . $path;
}
