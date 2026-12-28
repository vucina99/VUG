<?php
/**
 * VUG - kratak case ŠteteX (šablon 'case'), dodato 2026-12-21.
 * Sajt beogradske agencije za naplatu i naknadu štete (stetex-naplata-stete.rs,
 * Instagram @agencija_stetex). Boje brenda u css/case-stetex.css.
 * Ne prenositi brojke sa sajta klijenta (zadovoljni klijenti, predmeti) - to su
 * njihovi podaci, ne rezultat projekta.
 * KRATAK prikaz (zahtev korisnika 2026-12-21: „za njih možeš kratak opis ko su i šta su
 * i to je to“): samo hero (laptop + telefon, ista geometrija kao kod ostalih 'case'
 * projekata) i pregled sa logom. Ključevi u 'sr' i 'en' MORAJU biti identični.
 * Slike: img/projects/stetex/ - snimci početne strane živog sajta 2026-12-21
 * (headless Chrome 1440 @2x / 390 @3x). Tehnologije su očitane iz izvora stranice.
 * PROVERITI PRE OBJAVE: da se klijent slaže sa objavom; 'quote' je null.
 */
return [

'sections' => [
    ['id' => 'overview', 'type' => 'overview', 'bg' => 'light'],
    ['id' => 'quote',    'type' => 'quote',    'bg' => 'deep'],
],

'hero_img'  => '01-hero-mockup',
'logo_img'  => 'logo-stetex',
'instagram' => 'agencija_stetex', // nalog klijenta, u herou pored linka ka sajtu
'stack'     => ['PHP', 'Bootstrap', 'jQuery', 'Swiper'],
'preload_fonts' => ['inter-latin'],

/* ═══════════════════════════════ SRPSKI ═══════════════════════════════ */
'sr' => [

'meta_title'       => 'ŠteteX | Agencija za naplatu štete | VUG Digital Agency',
'meta_description' => 'Sajt beogradske agencije ŠteteX, koja oštećenima pomaže da naplate štetu od osiguranja, a svoju naknadu naplaćuje tek kada šteta bude isplaćena.',

'hero' => [
    'kicker'    => 'Sajt · Usluge · Kontakt',
    'lead'      => 'Sajt za ŠteteX, beogradsku agenciju za naplatu štete. Posetiocima jasno predstavlja kako se ostvaruje pravo na naknadu štete i omogućava im da odmah stupe u kontakt sa agencijom.',
    'alt'       => 'Početna strana sajta agencije ŠteteX na laptopu i telefonu',
    'delivered' => ['UI/UX dizajn', 'Sajt agencije', 'Responzivni dizajn'],
],

'overview' => [
    'logo_alt' => 'ŠteteX logo',
    'text' => [
        'ŠteteX je beogradska agencija koja oštećenima pomaže da ostvare pravo na naknadu štete. Bavi se povredama u saobraćaju, na radu i na javnim mestima, štetama na automobilima i kamionima, naplatom po kasko polisi, kao i štetama nastalim zbog rupa na putu i ujeda pasa. Agencija vodi ceo postupak i pregovara sa osiguravajućim društvima, a po dogovoru dolazi na adresu klijenta. Klijent nema troškove unapred - agencija svoju naknadu naplaćuje tek kada odšteta bude isplaćena na njegov račun.',
        'Sajt se obraća ljudima koji su doživeli nezgodu, pa smo ga osmislili tako da postupak objasni smireno i razumljivo. Na početnoj strani istaknute su prednosti agencije, a put do naknade prikazan je u četiri koraka. Slede oblasti u kojima agencija pomaže, iskustva klijenata i odgovori na česta pitanja. Zaglavlje sa dugmetom za poziv ostaje na vrhu ekrana tokom pregledanja, i na računaru i na telefonu.',
    ],
],

/* Citat klijenta: null = sekcija se ne prikazuje. */
'quote' => null,

],

/* ═══════════════════════════════ ENGLISH ═══════════════════════════════ */
'en' => [

'meta_title'       => 'ŠteteX | Claims agency website | VUG Digital Agency',
'meta_description' => 'The website of ŠteteX, a Belgrade agency that helps people recover compensation from insurers and charges its fee only once the claim is paid out.',

'hero' => [
    'kicker'    => 'Website · Services · Contact',
    'lead'      => 'A website for ŠteteX, a Belgrade-based claims agency. It sets out clearly how to claim compensation and lets visitors contact the agency without delay.',
    'alt'       => 'The ŠteteX agency website homepage on a laptop and a phone',
    'delivered' => ['UI/UX design', 'Agency website', 'Responsive design'],
],

'overview' => [
    'logo_alt' => 'ŠteteX logo',
    'text' => [
        'ŠteteX is a Belgrade-based claims agency that helps people obtain the compensation they are entitled to. It handles injuries sustained in road accidents, at work and in public places, damage to cars and lorries, comprehensive insurance claims, and damage caused by potholes and dog bites. The agency manages the entire process, negotiates with insurance companies and visits clients at an agreed address. Clients pay nothing upfront - the agency charges its fee only once the compensation has been paid into their bank account.',
        'The website speaks to people who have been through an accident, so we designed it to explain the process calmly and clearly. The homepage highlights the benefits of working with the agency and sets out the claims process in four steps. These are followed by the areas in which the agency helps, client experiences and answers to common questions. The header with the call button stays at the top of the screen while visitors browse, on both computers and phones.',
    ],
],

/* Citat klijenta: null = sekcija se ne prikazuje. */
'quote' => null,

],

];
