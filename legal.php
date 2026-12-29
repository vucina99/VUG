<?php
/**
 * VUG — Politika privatnosti (SR /politika-privatnosti, EN /en/privacy-policy), 2026-12-28.
 *
 * Konačan tekst (bez oznake nacrta, zahtev korisnika). Opisuje STVARNO ponašanje sajta:
 * kontakt forma (php/contact.php, PHP mail() kod hostinga), reCAPTCHA v3 (lenjo, na formi),
 * Google Analytics 4 i Microsoft Clarity SAMO uz pristanak iz banera (partials/head.php,
 * js/main.js), Google mapa se prikazuje odmah (odluka korisnika 2026-12-28, partials/contact.php).
 * Ako se ponašanje promeni (novi alat, drugi rokovi), MORA da se promeni i ovaj tekst.
 * Rukovalac je fizičko lice Vuk Zdravković (posluje pod nazivom VUG Digital Agency; firma još
 * nije registrovana - potvrdio korisnik 2026-12-29). Kad se firma registruje, upisati naziv, PIB i MB.
 *
 * Stara politika kolačića 301-uje na #kolacici (.htaccess); stari uslovi korišćenja = 404.
 */

require __DIR__ . '/php/routes.php';
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

$route = vug_route_match($base);
if ($route && $route['key'] === 'privacy') {
    $lang = $route['lang'];
} elseif (vug_request_path($base) === 'legal.php') {
    $lang = ((($_GET['lang'] ?? '') === 'en')) ? 'en' : 'sr';
    header('Location: ' . vug_url('privacy', $lang, $base) . vug_keep_query(['doc', 'lang']), true, 301);
    exit;
} else {
    require __DIR__ . '/404.php';
    exit;
}
$t = require __DIR__ . '/lang/' . $lang . '.php';
require __DIR__ . '/php/icons.php';

$home = vug_url('home', $lang, $base);

// E-pošta ide kao %EMAIL% token (posle htmlspecialchars se menja obfuskacijom - nikad
// čista adresa u HTML-u), a link ka Povereniku kao %POVERENIK%.
$email_plain = $t['contact_info_email'];
$legal_text  = static function (string $s) use ($email_plain): string {
    $s = htmlspecialchars($s);
    $s = str_replace('%EMAIL%', '<a href="' . vug_email_obf('mailto:' . $email_plain) . '">' . vug_email_obf($email_plain) . '</a>', $s);
    return str_replace('%POVERENIK%', '<a href="https://www.poverenik.rs" target="_blank" rel="noopener">www.poverenik.rs</a>', $s);
};

$effective = ['sr' => '29. decembra 2026. godine', 'en' => '29 December 2026'];

/* ---------- Sadržaj: [naslov, [pasusi], [stavke liste] (opciono), id (opciono)] ---------- */
$C = [];

$C['sr'] = [
    'title'   => 'Politika privatnosti',
    'desc'    => 'Kako VUG Digital Agency obrađuje podatke o ličnosti prikupljene putem sajta, koje kolačiće koristi, koliko dugo čuva podatke i koja su Vaša prava.',
    'updated' => 'Važi od',
    'back'    => 'Nazad na početnu',
    'intro'   => 'Ovom politikom privatnosti obaveštavamo Vas o tome koje podatke o ličnosti prikupljamo putem sajta vugagency.com, u koje svrhe i po kom pravnom osnovu ih obrađujemo, kome ih možemo učiniti dostupnim, koliko dugo ih čuvamo i koja prava imate u vezi sa njihovom obradom. Politika je sačinjena u skladu sa Zakonom o zaštiti podataka o ličnosti („Službeni glasnik RS“, br. 87/2018) i propisima kojima se uređuju elektronske komunikacije.',
    'sections' => [
        ['1. Rukovalac podacima', [
            'Rukovalac podacima o ličnosti koji se prikupljaju putem ovog sajta je Vuk Zdravković, koji posluje pod nazivom VUG Digital Agency (u daljem tekstu: „VUG“, „mi“).',
            'Adresa za kontakt i prepisku: Vojvođanska 12b, 26000 Pančevo, Srbija. Elektronska pošta: %EMAIL%. Telefon: ' . $t['contact_info_phone'] . '.',
            'Sva pitanja u vezi sa obradom podataka o ličnosti i ostvarivanjem Vaših prava možete nam uputiti na navedenu adresu elektronske pošte.',
        ]],
        ['2. Podaci koje obrađujemo', [
            'Obrađujemo samo podatke koji su neophodni za svrhe navedene u ovoj politici:',
        ], [
            'podatke koje unesete u kontakt formu - ime i prezime, adresu elektronske pošte, naslov i sadržaj poruke, kao i IP adresu, podatke o pregledaču i vreme slanja, koji se radi sprečavanja zloupotrebe automatski beleže uz poruku;',
            'podatke iz prepiske i razgovora koje sa nama vodite elektronskom poštom ili telefonom;',
            'tehničke podatke koje pri svakoj poseti beleži server pružaoca usluga hostinga - IP adresu, vrstu i verziju pregledača, operativni sistem, vreme pristupa i adresu tražene stranice;',
            'podatke o uređaju i načinu korišćenja forme koje obrađuje servis Google reCAPTCHA radi zaštite od zloupotrebe, uključujući IP adresu koja se prosleđuje kompaniji Google radi provere;',
            'podatke o korišćenju sajta (posećene stranice, trajanje posete, izvor posete, vrsta uređaja, interakcije sa sadržajem) - isključivo ako ste dali pristanak za analitičke alate.',
        ]],
        ['3. Svrhe i pravni osnov obrade', [
            'Podatke obrađujemo u sledeće svrhe i na sledećem pravnom osnovu:',
        ], [
            'odgovor na upit i priprema ponude - preduzimanje radnji na Vaš zahtev pre zaključenja ugovora (član 12. stav 1. tačka 2) Zakona), odnosno naš legitimni interes da odgovorimo na upućenu poruku (član 12. stav 1. tačka 6) Zakona);',
            'zaštita kontakt forme od neželjenih i automatizovanih poruka i obezbeđivanje rada sajta - naš legitimni interes da sajt i forma budu bezbedni i dostupni (član 12. stav 1. tačka 6) Zakona);',
            'analiza posećenosti i načina korišćenja sajta putem servisa Google Analytics 4 i Microsoft Clarity - Vaš pristanak (član 12. stav 1. tačka 1) Zakona), koji dajete u obaveštenju o kolačićima i koji možete povući u svakom trenutku;',
            'prikaz Google mape u kontakt sekciji, kako bismo posetiocima olakšali da nas pronađu - naš legitimni interes (član 12. stav 1. tačka 6) Zakona); pri učitavanju mape Google može da obradi IP adresu i postavi svoje kolačiće;',
            'ispunjenje zakonskih obaveza - kada nas propis obavezuje da određene podatke čuvamo ili dostavimo nadležnom organu (član 12. stav 1. tačka 3) Zakona).',
        ]],
        ['4. Obavezni podaci', [
            'Sva polja kontakt forme su obavezna. Bez imena, adrese elektronske pošte, naslova i sadržaja poruke nismo u mogućnosti da odgovorimo na Vaš upit. Ukoliko ne želite da koristite formu, možete nam se obratiti direktno elektronskom poštom ili telefonom.',
        ]],
        ['5. Primaoci podataka', [
            'Vaše podatke ne prodajemo niti ih ustupamo trećim licima radi njihovog marketinga. Podaci mogu biti dostupni samo licima koja za nas obavljaju određene usluge, u meri u kojoj je to neophodno, kao i nadležnim organima kada to propis nalaže:',
        ], [
            'pružaocu usluga hostinga i elektronske pošte (Hostinger), na čijim se serverima nalazi sajt i preko kojih se šalju poruke iz kontakt forme;',
            'kompaniji Google - za servise reCAPTCHA, Google Analytics 4 (samo uz pristanak) i Google Maps (prikaz mape u kontakt sekciji);',
            'kompaniji Microsoft - za servis Microsoft Clarity (samo uz pristanak);',
            'nadležnim organima - kada smo na to obavezni zakonom.',
        ]],
        ['6. Prenos podataka u druge države', [
            'U okviru pružanja usluga hostinga, bezbednosti, analitike i prikaza mapa, naši pružaoci usluga mogu obrađivati podatke o ličnosti i izvan Republike Srbije, uključujući Sjedinjene Američke Države. Mesto obrade zavisi od konkretne usluge i načina na koji je ona podešena.',
            'Za dodatne informacije o primaocima podataka, državama u kojima se podaci obrađuju i merama zaštite koje se primenjuju možete nam se obratiti na %EMAIL%.',
        ]],
        ['7. Rok čuvanja podataka', [
            'Podatke čuvamo samo onoliko dugo koliko je potrebno za svrhu zbog koje su prikupljeni:',
        ], [
            'upite koji nisu doveli do saradnje, zajedno sa podacima koji se uz njih beleže - do 12 meseci od poslednje komunikacije;',
            'neželjene i zloupotrebljene poruke - do 30 dana;',
            'prepisku sa klijentima - tokom trajanja saradnje, a nakon toga koliko je potrebno radi ostvarivanja prava i obaveza iz ugovora ili propisanog roka čuvanja;',
            'tehničke zapise servera - u skladu sa pravilima pružaoca usluga hostinga, po pravilu do 30 dana;',
            'podatke analitičkih alata - u servisu Google Analytics 4 podaci na nivou korisnika i događaja čuvaju se najduže 14 meseci, u skladu sa podešavanjima servisa; snimci sesija u servisu Microsoft Clarity čuvaju se po pravilu 30 dana.',
        ]],
        ['8. Kolačići i slične tehnologije', [
            'Kolačići su male tekstualne datoteke koje sajt čuva u Vašem pregledaču. Pri prvoj poseti prikazujemo obaveštenje u kome možete da prihvatite ili odbijete analitičke kolačiće. Svoj izbor možete promeniti ili povući u svakom trenutku putem opcije „Podešavanja kolačića“ u podnožju sajta, kao i brisanjem kolačića u podešavanjima pregledača.',
            'Sajt koristi sledeće vrste kolačića:',
        ], [
            'neophodni kolačići - vug_consent čuva Vaš izbor u vezi sa kolačićima (6 meseci); kada otvorite kontakt formu, servis Google reCAPTCHA može da postavi kolačić neophodan za zaštitu forme od zloupotrebe;',
            'analitički kolačići, samo uz Vaš pristanak - Google Analytics 4 (_ga i _ga_*, do 2 godine) i Microsoft Clarity (_clck do 1 godine, _clsk 1 dan, kao i kolačići na domenima kompanije Microsoft);',
            'kolačići spoljnog sadržaja - Google može da postavi svoje kolačiće kada se učita mapa u kontakt sekciji.',
        ], 'kolacici'],
        ['9. Automatizovana obrada', [
            'Ne donosimo odluke isključivo na osnovu automatizovane obrade koje bi proizvodile pravne posledice po Vas ili na Vas značajno uticale. Servis Google reCAPTCHA automatski procenjuje da li poruku šalje čovek, isključivo radi zaštite forme. Ukoliko poruka ne prođe ovu proveru, molimo Vas da nas kontaktirate elektronskom poštom ili telefonom.',
        ]],
        ['10. Zaštita podataka', [
            'Primenjujemo odgovarajuće tehničke i organizacione mere kako bismo podatke zaštitili od neovlašćenog pristupa, gubitka ili izmene. Sajt je dostupan putem šifrovane veze (HTTPS), a pristup porukama iz kontakt forme imaju samo lica koja su ovlašćena da na njih odgovore.',
        ]],
        ['11. Vaša prava', [
            'U vezi sa obradom Vaših podataka o ličnosti imate pravo:',
        ], [
            'na pristup podacima i dobijanje kopije podataka koje obrađujemo;',
            'na ispravku netačnih i dopunu nepotpunih podataka;',
            'na brisanje podataka, kada za njihovu obradu više ne postoji osnov;',
            'na ograničenje obrade;',
            'na prenosivost podataka, kada se obrada zasniva na pristanku ili ugovoru i vrši automatizovano;',
            'na prigovor na obradu koja se zasniva na legitimnom interesu;',
            'da u svakom trenutku povučete dati pristanak, bez uticaja na zakonitost obrade pre povlačenja.',
        ]],
        ['12. Ostvarivanje prava i pritužba', [
            'Zahtev za ostvarivanje prava možete nam uputiti na %EMAIL%. Na zahtev odgovaramo bez nepotrebnog odlaganja, a najkasnije u roku od 30 dana od prijema, koji se u slučajevima predviđenim zakonom može produžiti.',
            'Ukoliko smatrate da obrada Vaših podataka nije u skladu sa zakonom, imate pravo da podnesete pritužbu Povereniku za informacije od javnog značaja i zaštitu podataka o ličnosti, Bulevar kralja Aleksandra 15, 11000 Beograd, %POVERENIK%.',
        ]],
        ['13. Maloletna lica', [
            'Sajt nije namenjen licima mlađim od 15 godina i svesno ne prikupljamo njihove podatke.',
        ]],
        ['14. Izmene politike privatnosti', [
            'Ovu politiku možemo izmeniti kada se promene propisi ili način na koji obrađujemo podatke. Važeća verzija je uvek objavljena na ovoj stranici, sa datumom od kada se primenjuje.',
        ]],
    ],
];

$C['en'] = [
    'title'   => 'Privacy policy',
    'desc'    => 'How VUG Digital Agency processes personal data collected through its website, which cookies it uses, how long data is kept and what your rights are.',
    'updated' => 'Effective from',
    'back'    => 'Back to home',
    'intro'   => 'This privacy policy explains which personal data we collect through the vugagency.com website, for what purposes and on what legal basis we process it, to whom we may disclose it, how long we keep it and what rights you have in relation to its processing. The policy has been prepared in accordance with the Law on Personal Data Protection of the Republic of Serbia (Official Gazette of the RS, No. 87/2018) and the regulations governing electronic communications.',
    'sections' => [
        ['1. Data controller', [
            'The controller of the personal data collected through this website is Vuk Zdravković, operating under the name VUG Digital Agency (hereinafter “VUG”, “we” or “us”).',
            'Contact and correspondence address: Vojvođanska 12b, 26000 Pančevo, Serbia. Email: %EMAIL%. Telephone: ' . $t['contact_info_phone'] . '.',
            'Please send any questions about the processing of personal data or the exercise of your rights to the email address above.',
        ]],
        ['2. Data we process', [
            'We process only the data necessary for the purposes set out in this policy:',
        ], [
            'data you enter in the contact form - your full name, email address, subject and message, together with the IP address, browser information and time of submission, which are recorded automatically with the message to prevent abuse;',
            'data from correspondence and calls you have with us by email or telephone;',
            'technical data recorded by our hosting provider’s server on every visit - IP address, browser type and version, operating system, time of access and the address of the requested page;',
            'device and form interaction data processed by Google reCAPTCHA to protect against abuse, including the IP address, which is passed to Google for verification;',
            'website usage data (pages visited, visit duration, traffic source, device type, interactions with content) - only if you have consented to analytics tools.',
        ]],
        ['3. Purposes and legal basis', [
            'We process data for the following purposes and on the following legal bases:',
        ], [
            'responding to your enquiry and preparing a quotation - taking steps at your request prior to entering into a contract (Article 12(1)(2) of the Law), or our legitimate interest in replying to the message you sent (Article 12(1)(6) of the Law);',
            'protecting the contact form from unwanted and automated messages and keeping the website running - our legitimate interest in a secure and available website and form (Article 12(1)(6) of the Law);',
            'analysing traffic and website usage with Google Analytics 4 and Microsoft Clarity - your consent (Article 12(1)(1) of the Law), which you give in the cookie notice and may withdraw at any time;',
            'displaying the Google map in the contact section, to help visitors find us - our legitimate interest (Article 12(1)(6) of the Law); when the map loads, Google may process your IP address and set its own cookies;',
            'compliance with legal obligations - where the law requires us to retain certain data or provide it to a competent authority (Article 12(1)(3) of the Law).',
        ]],
        ['4. Mandatory data', [
            'All fields of the contact form are mandatory. Without your name, email address, subject and message we are unable to respond to your enquiry. If you prefer not to use the form, you may contact us directly by email or telephone.',
        ]],
        ['5. Recipients', [
            'We do not sell your data or share it with third parties for their own marketing. Data may be accessible only to parties that provide certain services to us, to the extent necessary, and to competent authorities where the law requires it:',
        ], [
            'our hosting and email provider (Hostinger), whose servers host the website and send messages from the contact form;',
            'Google - for reCAPTCHA, Google Analytics 4 (only with consent) and Google Maps (the map in the contact section);',
            'Microsoft - for Microsoft Clarity (only with consent);',
            'competent authorities - where we are required to do so by law.',
        ]],
        ['6. International transfers', [
            'Our hosting, security, analytics and mapping service providers may process personal data outside the Republic of Serbia, including in the United States. The location of processing depends on the service and its configuration.',
            'For further information about recipients, processing locations and applicable safeguards, please contact us at %EMAIL%.',
        ]],
        ['7. Retention', [
            'We keep data only for as long as necessary for the purpose for which it was collected:',
        ], [
            'enquiries that did not lead to a working relationship, together with the data recorded with them - up to 12 months after the last communication;',
            'unwanted and abusive messages - up to 30 days;',
            'correspondence with clients - for the duration of the working relationship and thereafter for as long as necessary to exercise contractual rights and fulfil contractual obligations, or for the statutory retention period;',
            'server logs - in line with our hosting provider’s rules, generally up to 30 days;',
            'analytics data - in Google Analytics 4, user-level and event-level data are kept for no longer than 14 months, in line with the service settings; Microsoft Clarity session recordings are generally kept for 30 days.',
        ]],
        ['8. Cookies and similar technologies', [
            'Cookies are small text files that a website stores in your browser. On your first visit we display a notice in which you can accept or reject analytics cookies. You can change or withdraw your choice at any time using “Cookie settings” in the website footer, or by deleting cookies in your browser settings.',
            'The website uses the following types of cookies:',
        ], [
            'essential cookies - vug_consent stores your cookie choice (6 months); when you open the contact form, Google reCAPTCHA may set a cookie necessary to protect the form from abuse;',
            'analytics cookies, only with your consent - Google Analytics 4 (_ga and _ga_*, up to 2 years) and Microsoft Clarity (_clck up to 1 year, _clsk 1 day, as well as cookies on Microsoft domains);',
            'third-party content cookies - Google may set its own cookies when the map in the contact section loads.',
        ], 'cookies'],
        ['9. Automated processing', [
            'We do not make decisions based solely on automated processing that produce legal effects concerning you or otherwise significantly affect you. Google reCAPTCHA automatically assesses whether a message is sent by a human, solely to protect the form. If your message does not pass this check, please contact us by email or telephone.',
        ]],
        ['10. Data security', [
            'We apply appropriate technical and organisational measures to protect data against unauthorised access, loss or alteration. The website is available over an encrypted connection (HTTPS), and only the people authorised to respond have access to messages from the contact form.',
        ]],
        ['11. Your rights', [
            'In relation to the processing of your personal data, you have the right:',
        ], [
            'to access your data and obtain a copy of the data we process;',
            'to have inaccurate data rectified and incomplete data completed;',
            'to have your data erased where there is no longer a basis for processing it;',
            'to restriction of processing;',
            'to data portability, where processing is based on consent or a contract and carried out by automated means;',
            'to object to processing based on legitimate interest;',
            'to withdraw your consent at any time, without affecting the lawfulness of processing before its withdrawal.',
        ]],
        ['12. Exercising your rights and complaints', [
            'You may send a request to exercise your rights to %EMAIL%. We respond without undue delay and in any event within 30 days of receipt, which may be extended in the cases provided for by law.',
            'If you believe that the processing of your data does not comply with the law, you have the right to lodge a complaint with the Commissioner for Information of Public Importance and Personal Data Protection, Bulevar kralja Aleksandra 15, 11000 Belgrade, %POVERENIK%.',
        ]],
        ['13. Minors', [
            'The website is not intended for persons under the age of 15, and we do not knowingly collect their data.',
        ]],
        ['14. Changes to this policy', [
            'We may amend this policy when the regulations or the way we process data change. The current version is always published on this page, together with the date from which it applies.',
        ]],
    ],
];

$page = $C[$lang];

/* ── Zajednički layout (partials/head + header + footer) ── */
$SITE_URL    = 'https://vugagency.com';
$phone_clean = preg_replace('/\s+/', '', $t['contact_info_phone']);

$meta_title       = $page['title'] . ' | VUG Digital Agency';
$meta_description = $page['desc'];
$canonical        = vug_abs('privacy', $lang, $SITE_URL);
$robots           = 'index, follow';
$hreflang         = ['sr' => vug_abs('privacy', 'sr', $SITE_URL), 'en' => vug_abs('privacy', 'en', $SITE_URL)];
$href_other       = vug_url('privacy', $lang === 'sr' ? 'en' : 'sr', $base);

$nav_prefix       = $home;
$contact_href     = $home . '#contact';
$cta_href         = $home . '#contact';
$show_lang_toggle = true;

$extra_head = <<<'HTML'
    <style>
        .legal-wrap{max-width:820px;margin:0 auto;padding:calc(var(--nav-h) + 60px) 20px 96px;position:relative;z-index:1;}
        .legal-back{display:inline-flex;align-items:center;gap:8px;color:var(--txt-soft);font-weight:600;font-size:14px;margin-bottom:28px;}
        .legal-back:hover{color:var(--mint);}
        .legal-h1{font-size:clamp(32px,5vw,52px);font-weight:800;letter-spacing:-.03em;color:var(--txt);}
        .legal-updated{color:var(--txt-muted);font-family:var(--ff-mono);font-size:13px;margin-top:12px;}
        .legal-intro{color:var(--txt-soft);font-size:18px;line-height:1.7;margin:26px 0 8px;}
        .legal-section{margin-top:40px;scroll-margin-top:calc(var(--nav-h) + 24px);}
        .legal-section h2{font-size:clamp(19px,2.3vw,23px);font-weight:700;color:var(--txt);letter-spacing:-.02em;}
        .legal-section p{color:var(--txt-soft);line-height:1.75;margin-top:12px;}
        .legal-section ul{margin:12px 0 0;padding-left:20px;color:var(--txt-soft);line-height:1.75;}
        .legal-section li{margin-top:8px;}
        .legal-section li::marker{color:var(--mint);}
        .legal-section a,.legal-intro a{color:var(--mint);text-decoration:underline;text-underline-offset:3px;}
    </style>
HTML;

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
?>

<div class="legal-wrap">
    <a class="legal-back" href="<?= $home ?>"><?= vug_icon('arrow-left') ?> <?= htmlspecialchars($page['back']) ?></a>

    <h1 class="legal-h1"><?= htmlspecialchars($page['title']) ?></h1>
    <div class="legal-updated"><?= htmlspecialchars($page['updated']) ?>: <?= htmlspecialchars($effective[$lang]) ?></div>

    <p class="legal-intro"><?= $legal_text($page['intro']) ?></p>

    <?php foreach ($page['sections'] as $s): ?>
    <section class="legal-section"<?= isset($s[3]) ? ' id="' . $s[3] . '"' : '' ?>>
        <h2><?= htmlspecialchars($s[0]) ?></h2>
        <?php foreach ($s[1] as $para): ?><p><?= $legal_text($para) ?></p><?php endforeach; ?>
        <?php if (!empty($s[2])): ?>
        <ul><?php foreach ($s[2] as $li): ?><li><?= $legal_text($li) ?></li><?php endforeach; ?></ul>
        <?php endif; ?>
    </section>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
