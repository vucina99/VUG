<?php
/**
 * VUG - kratak case KaluPizza sajt (šablon 'case'), dodato 2026-12-21.
 * Javni sajt picerije KaluPizza (kalupizza.rs, Instagram @kalupizza.bg) - NIJE isto
 * što i aplikacija za evidenciju dostava (php/cases/kalupizza.php). Boje u
 * css/case-kalupizza-sajt.css (iste kao kod aplikacije, iz znaka picerije).
 * KRATAK prikaz (zahtev korisnika 2026-12-21: „za njih možeš kratak opis ko su i šta su
 * i to je to“): samo hero (laptop + telefon, ista geometrija kao kod ostalih 'case'
 * projekata) i pregled sa logom. Ključevi u 'sr' i 'en' MORAJU biti identični.
 * Slike: img/projects/kalupizza-sajt/ - snimci početne strane živog sajta 2026-12-21
 * (headless Chrome 1440 @2x / 390 @3x). Tehnologije su očitane iz izvora stranice.
 * PROVERITI PRE OBJAVE: da se klijent slaže sa objavom; 'quote' je null.
 */
return [

'sections' => [
    ['id' => 'overview', 'type' => 'overview', 'bg' => 'light'],
    ['id' => 'quote',    'type' => 'quote',    'bg' => 'deep'],
],

'hero_img'  => '01-hero-mockup',
'logo_img'  => 'logo-kalupizza',
'instagram' => 'kalupizza.bg', // nalog klijenta, u herou pored linka ka sajtu
'stack'     => ['PHP', 'Bootstrap', 'jQuery', 'Swiper'],
'preload_fonts' => ['inter-latin'],

/* ═══════════════════════════════ SRPSKI ═══════════════════════════════ */
'sr' => [

'meta_title'       => 'KaluPizza | Sajt picerije u Kaluđerici | VUG Digital Agency',
'meta_description' => 'Sajt picerije KaluPizza iz Kaluđerice: meni, galerija jela, iskustva gostiju, adresa i radno vreme, uz dugme za poziv koje je uvek na vrhu ekrana.',

'hero' => [
    'kicker'    => 'Sajt · Meni · Kontakt',
    'lead'      => 'Sajt za piceriju KaluPizza iz Kaluđerice. Gosti na njemu pregledaju meni i iskustva drugih gostiju, a porudžbinu obavljaju telefonom, pozivom direktno sa sajta.',
    'alt'       => 'Početna strana sajta picerije KaluPizza na laptopu i telefonu',
    'delivered' => ['UI/UX dizajn', 'Sajt picerije', 'Responzivni dizajn'],
],

'overview' => [
    'logo_alt' => 'KaluPizza logo',
    'text' => [
        'KaluPizza je picerija u Kaluđerici, na Smederevskom putu u Beogradu, otvorena svakog dana od 8 do 23 časa. Pored pica, u ponudi su paste, salate, palačinke, sendviči i doručak, a gosti mogu da dođu u lokal ili da poruče dostavu. Picerija posebnu pažnju posvećuje kvalitetu jela, svežini namirnica i ljubaznoj usluzi.',
        'Sajt smo organizovali oko informacija koje su gostima najvažnije - šta je u ponudi, gde se picerija nalazi i kada radi. Uz meni i galeriju jela, sajt predstavlja priču o piceriji, iskustva gostiju i kontakt podatke - adresu, broj telefona i radno vreme. Dugme „Pozovite“ stoji u zaglavlju koje ostaje na vrhu ekrana, pa gost može da pozove piceriju sa bilo kog dela stranice. Za istu piceriju izradili smo i web aplikaciju za evidenciju dostava.',
    ],
],

/* Citat klijenta: null = sekcija se ne prikazuje. */
'quote' => null,

],

/* ═══════════════════════════════ ENGLISH ═══════════════════════════════ */
'en' => [

'meta_title'       => 'KaluPizza | Pizzeria website | VUG Digital Agency',
'meta_description' => 'The website of KaluPizza, a pizzeria in Kaluđerica: the menu, a food gallery, guest reviews, the address and opening hours, with a call button always in view.',

'hero' => [
    'kicker'    => 'Website · Menu · Contact',
    'lead'      => 'A website for KaluPizza, a pizzeria in Kaluđerica. Visitors browse the menu and read other guests\' reviews, then call the pizzeria straight from the site to place an order.',
    'alt'       => 'The KaluPizza pizzeria website homepage on a laptop and a phone',
    'delivered' => ['UI/UX design', 'Pizzeria website', 'Responsive design'],
],

'overview' => [
    'logo_alt' => 'KaluPizza logo',
    'text' => [
        'KaluPizza is a pizzeria in Kaluđerica, on Smederevski put in Belgrade, open every day from 8 am to 11 pm. Alongside pizza, the menu includes pasta, salads, pancakes, sandwiches and breakfast, and guests can either visit the restaurant or order delivery. The pizzeria places particular emphasis on the quality of its food, fresh ingredients and friendly service.',
        'We built the website around the information guests need most - what is on the menu, where to find the pizzeria and when it is open. Alongside the menu and the food gallery, it presents the story of the pizzeria, guest reviews and contact details, including the address, phone number and opening hours. The “Call” button sits in a header that stays at the top of the screen, so guests can phone the pizzeria from anywhere on the page. For the same pizzeria, we also built a web application for keeping delivery records.',
    ],
],

/* Citat klijenta: null = sekcija se ne prikazuje. */
'quote' => null,

],

];
