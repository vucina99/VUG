<?php
/**
 * VUG - kratak case Advokatska kancelarija Janko Maksimović (šablon 'case').
 * KRATAK prikaz kao ŠteteX: samo hero (laptop + telefon, ista geometrija kao ostali
 * 'case' projekti) i pregled sa logom - zahtev korisnika 2026-12-25: „oni su one page
 * i njih prikazujemo onako kao stetex … ne radi se studija slučaja“. Sajt je posle
 * redizajna (2026-12-25) snimljen ponovo; boje i fontovi novog sajta su u
 * css/case-janko-maksimovic.css (teget, zlatna, Cormorant SC + Crimson Pro).
 * Sajt: jankomaksimovic.rs (kod u C:\wamp64\www\janko-website - PHP, Bootstrap,
 * jQuery, Swiper). Ključevi u 'sr' i 'en' MORAJU biti identični.
 * NE prenositi brojke sa sajta (klijenti, predmeti, % rešenih sporova, godine) i ne
 * tvrditi koji je udeo prakse naknada štete - samo „posebno iskustvo“.
 * Slike: img/projects/janko-maksimovic/ - snimci živog sajta 2026-12-25.
 * PROVERITI PRE OBJAVE: da se kancelarija slaže sa objavom; 'quote' je null.
 */
return [

'sections' => [
    ['id' => 'overview', 'type' => 'overview', 'bg' => 'light'],
    ['id' => 'quote',    'type' => 'quote',    'bg' => 'deep'],
],

'hero_img'  => '01-hero-mockup',
'logo_img'  => 'logo-janko-maksimovic',
'stack'     => ['PHP', 'Bootstrap', 'jQuery', 'Swiper'],
'preload_fonts' => ['cormorant-sc-600-latin', 'crimson-pro-latin'],

/* ═══════════════════════════════ SRPSKI ═══════════════════════════════ */
'sr' => [

'meta_title'       => 'Janko Maksimović | Sajt kancelarije | VUG Digital Agency',
'meta_description' => 'Sajt advokatske kancelarije Janko Maksimović iz Beograda: 14 oblasti prava, tim predstavljen na tablicama, česta pitanja i poziv kancelariji jednim dodirom.',

'hero' => [
    'kicker'    => 'Sajt · Oblasti prava · Kontakt',
    'lead'      => 'Sajt beogradske advokatske kancelarije Janko Maksimović, koja zastupa fizička i pravna lica širom Srbije i ima posebno iskustvo u postupcima naknade štete. Teget boja, zlatni detalji i klasična slova daju sajtu izgled ozbiljne pravne kuće, a posetilac odmah vidi čime se kancelarija bavi i kako da je pozove.',
    'alt'       => 'Početna strana sajta advokatske kancelarije Janko Maksimović na laptopu i telefonu',
    'delivered' => ['UI/UX dizajn', 'Sajt kancelarije', 'Responzivni dizajn'],
],

'overview' => [
    'logo_alt' => 'Janko Maksimović logo',
    'text' => [
        'Advokatska kancelarija Janko Maksimović ima sedište u Beogradu i pruža pravnu pomoć fizičkim i pravnim licima širom Srbije. Posebno iskustvo ima u postupcima naknade štete, naročito posle saobraćajnih nezgoda, a savetuje i zastupa klijente i u krivičnom, prekršajnom, građanskom, porodičnom, naslednom, privrednom i radnom pravu.',
        'Sajt je jedna pregledna stranica na kojoj klijent redom dobija odgovore na pitanja koja ima pre prvog razgovora sa advokatom - čime se kancelarija bavi, kako se obračunava nagrada advokata, ko radi u timu i kako izgleda postupak. Teget boja, zlatni detalji i stub iz znaka kancelarije daju mu ozbiljan izgled. Radno vreme i oba broja telefona stoje u traci na vrhu stranice, a na telefonu je pri dnu ekrana stalno vidljiva traka sa dugmadima „Pozovite“ i „Kontakt“.',
    ],
],

/* Citat klijenta: null = sekcija se ne prikazuje. */
'quote' => null,

],

/* ═══════════════════════════════ ENGLISH ═══════════════════════════════ */
'en' => [

'meta_title'       => 'Janko Maksimović | Law firm website | VUG Digital Agency',
'meta_description' => 'The website of the Janko Maksimović law firm in Belgrade: 14 areas of law, a team presented on name plates, FAQs and one-tap calling.',

'hero' => [
    'kicker'    => 'Website · Areas of law · Contact',
    'lead'      => 'The website of the Janko Maksimović law firm in Belgrade, which represents individuals and companies across Serbia and has particular experience in compensation claims. Navy, gold details and classic lettering give the site the look of a serious legal practice, and visitors see straight away what the firm does and how to call it.',
    'alt'       => 'The Janko Maksimović law firm website homepage on a laptop and a phone',
    'delivered' => ['UI/UX design', 'Law firm website', 'Responsive design'],
],

'overview' => [
    'logo_alt' => 'Janko Maksimović logo',
    'text' => [
        'The Janko Maksimović law firm is based in Belgrade and provides legal assistance to individuals and companies across Serbia. It has particular experience in compensation claims, especially following road accidents, and also advises and represents clients in criminal, misdemeanour, civil, family, inheritance, commercial and employment law.',
        'The website is a single, clearly organised page that answers, in order, the questions a client has before the first conversation with a lawyer - what the firm does, how legal fees are calculated, who is on the team and what the process looks like. Navy, gold details and the column from the firm\'s emblem give it a serious look. Opening hours and both phone numbers sit in the bar at the top of the page, and on a phone a bar with "Call" and "Contact" buttons stays visible at the bottom of the screen.',
    ],
],

/* Citat klijenta: null = sekcija se ne prikazuje. */
'quote' => null,

],

];
