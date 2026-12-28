<?php
/**
 * Deljeni footer — uključuje se na KRAJU sadržaja svake stranice.
 * Zatvara <main>, emituje podnožje, dugme "na vrh", učitava main.js
 * i zatvara <body>/<html>.
 *
 * Zahteva (definisati PRE require-a):
 *   $t, $base, $home, $phone_clean, $lang
 *
 * Opciono:
 *   $nav_prefix   — prefiks za sidra ('' na početnoj, $home na podstranicama)  [default '']
 *   $contact_href — link stavke "Kontakt"                    [default $nav_prefix.'#contact']
 */
$nav_prefix   = $nav_prefix   ?? '';
$contact_href = $contact_href ?? ($nav_prefix . '#contact');
$is_sr        = (($t['lang_code'] ?? 'sr') === 'sr');
require_once __DIR__ . '/../php/routes.php';
$foot_lang    = $is_sr ? 'sr' : 'en';
$root         = dirname(__DIR__);
?>
</main>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="footer-top">
            <div>
                <a href="<?= $home ?>" class="brand brand--footer">
                    <img src="<?= $base ?>/img/logoes/logo-blue-white-c-2x.png" alt="VUG Digital Agency" class="brand-logo" width="382" height="80" loading="lazy">
                </a>
                <p class="footer-tagline"><?= $t['footer_tagline'] ?></p>
                <div class="socials footer-socials">
                    <a href="https://www.instagram.com/vugagency" target="_blank" rel="noopener" aria-label="Instagram"><?= vug_icon('instagram') ?></a>
                    <a href="https://www.facebook.com/profile.php?id=61592111037904" target="_blank" rel="noopener" aria-label="Facebook"><?= vug_icon('facebook') ?></a>
                    <a href="https://www.linkedin.com/company/vug-digital-agency/" target="_blank" rel="noopener" aria-label="LinkedIn"><?= vug_icon('linkedin') ?></a>
                </div>
            </div>
            <div>
                <div class="footer-h"><?= $t['footer_nav'] ?></div>
                <ul class="footer-list">
                    <li><a href="<?= $nav_prefix ?>#services"><?= $t['nav_services'] ?></a></li>
                    <li><a href="<?= $projects_href ?>"><?= $t['nav_projects'] ?></a></li>
                    <li><a href="<?= $nav_prefix ?>#about"><?= $t['nav_about'] ?></a></li>
                    <li><a href="<?= $nav_prefix ?>#process"><?= $t['nav_process'] ?></a></li>
                    <li><a href="<?= $nav_prefix ?>#faq"><?= $t['nav_faq'] ?></a></li>
                    <li><a href="<?= $nav_prefix ?>#references"><?= $t['nav_references'] ?></a></li>
                    <li><a href="<?= $contact_page_href ?>"><?= $t['nav_contact'] ?></a></li>
                </ul>
            </div>
            <div>
                <div class="footer-h"><?= $t['footer_services'] ?></div>
                <ul class="footer-list">
                    <?php /* Isti spisak kao padajuća lista „Usluge“ u meniju ($nav_lp iz
                             partials/header.php; adrese iz php/routes.php, EN ima engleski URL). */ ?>
                    <?php /* Marketing agencija Pančevo/Beograd NE idu u futer (zahtev 2026-12-25) - ostaju u meniju. */ ?>
                    <?php foreach ($nav_lp as $lp_key => $lp_label): if (str_starts_with($lp_key, 'marketing-')) continue; ?>
                    <li><a href="<?= vug_url($lp_key, $foot_lang, $base) ?>"><?= htmlspecialchars($lp_label) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div>
                <div class="footer-h"><?= $t['footer_contact'] ?></div>
                <ul class="footer-list">
                    <li><?= vug_icon('envelope') ?><a href="<?= vug_email_obf('mailto:' . $t['contact_info_email']) ?>"><?= vug_email_obf($t['contact_info_email']) ?></a></li>
                    <li><?= vug_icon('telephone') ?><a href="tel:+381659377030"><?= $t['contact_info_phone'] ?></a></li>
                    <li><?= vug_icon('geo-alt') ?><a href="<?= htmlspecialchars($t['contact_info_maps_url']) ?>" target="_blank" rel="noopener" aria-label="<?= htmlspecialchars($t['contact_info_maps_aria']) ?>"><?= $t['contact_info_location'] ?></a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> VUG Digital Agency. <?= $t['footer_rights'] ?></span>
            <span class="footer-legal">
                <a href="<?= vug_url('privacy', $foot_lang, $base) ?>"><?= $t['footer_privacy'] ?></a>
                <button type="button" class="footer-legal-btn js-consent-open"><?= $t['consent_settings'] ?></button>
            </span>
        </div>
    </div>
</footer>

<!-- Pristanak za kolačiće (2026-12-28). Skriven dok js/main.js ne utvrdi da izbor ne postoji;
     „Prihvatam“ i „Odbijam“ su jednako vidljivi. Izbor = kolačić vug_consent (6 meseci). -->
<div class="consent" id="consent" role="region" aria-label="<?= htmlspecialchars($t['consent_label']) ?>" hidden>
    <p class="consent-text"><?= htmlspecialchars($t['consent_text']) ?>
        <a href="<?= vug_url('privacy', $foot_lang, $base) ?><?= $foot_lang === 'en' ? '#cookies' : '#kolacici' ?>"><?= htmlspecialchars($t['consent_more']) ?></a></p>
    <div class="consent-actions">
        <button type="button" class="btn consent-btn js-consent-reject"><?= htmlspecialchars($t['consent_reject']) ?></button>
        <button type="button" class="btn consent-btn js-consent-accept"><?= htmlspecialchars($t['consent_accept']) ?></button>
    </div>
</div>

<a href="#main" class="to-top" aria-label="<?= $is_sr ? 'Na vrh' : 'Back to top' ?>"><?= vug_icon('arrow-up') ?></a>

<!-- reCAPTCHA se učitava LENJO (na prvu interakciju sa formom) preko js/main.js. -->
<script src="<?= $base ?>/js/main.js?v=<?= @filemtime($root . '/js/main.js') ?>" defer></script>
</body>
</html>
