<?php
/**
 * VUG - kratak case farma Pro-Moravka (šablon 'case'), dodato 2026-12-25.
 * KRATAK prikaz kao ŠteteX: samo hero (laptop + telefon, ista geometrija kao ostali
 * 'case' projekti) i pregled sa logom - zahtev korisnika 2026-12-25: „oni su one page
 * i njih prikazujemo onako kao stetex … ne radi se studija slučaja“.
 * Sajt porodične farme svinja moravki iz Šumadije, na ćirilici (promoravka.rs; kod u
 * C:\wamp64\www\promoravka - PHP, Bootstrap, jQuery, Swiper, GLightbox). Boje i fontovi
 * sajta su u css/case-promoravka.css. Ključevi u 'sr' i 'en' MORAJU biti identični.
 * Činjenice su sa sajta farme: autohtona rasa, knez Miloš Obrenović i trgovina
 * moravkama, slobodan uzgoj, ishrana žitaricama, lucerkom i povrćem, ponuda (umatičena
 * grla, grla za tov, rezervacija suprasnih krmača i nazimica), galerija, iskustva,
 * česta pitanja, TV emisije. TikTok link vodi na stranicu pretrage, ne na profil.
 * NE prenositi brojke farme ni zdravstvene tvrdnje o mesu i masti; bez imena vlasnika
 * i autora iskustava.
 * Slike: img/projects/promoravka/ - snimci živog sajta 2026-12-25; logo pregleda je
 * logo-full.png farme sa providnom pozadinom izvan prstena.
 * PROVERITI PRE OBJAVE: da se farma slaže sa objavom; 'quote' je null.
 */
return [

'sections' => [
    ['id' => 'overview', 'type' => 'overview', 'bg' => 'light'],
    ['id' => 'quote',    'type' => 'quote',    'bg' => 'deep'],
],

'hero_img'  => '01-hero-mockup',
'logo_img'  => 'logo-promoravka',
'instagram' => 'farma_pro_moravka', // nalog klijenta, u herou pored linka ka sajtu
'stack'     => ['PHP', 'Bootstrap', 'jQuery', 'Swiper'],
'preload_fonts' => ['cormorant-garamond-latin', 'manrope-latin'],

/* ═══════════════════════════════ SRPSKI ═══════════════════════════════ */
'sr' => [

'meta_title'       => 'Pro-Moravka | Sajt farme svinja moravki | VUG Digital Agency',
'meta_description' => 'Sajt porodične farme Pro-Moravka iz Šumadije, na ćirilici: priča o autohtonoj rasi moravka, ponuda farme, iskustva posetilaca, galerija i česta pitanja.',

'hero' => [
    'kicker'    => 'Sajt · Ćirilica · Galerija',
    'lead'      => 'Sajt porodične farme Pro-Moravka iz Šumadije, koja u slobodnom uzgoju gaji moravku, staru autohtonu rasu svinja. Sajt je na ćirilici i priču o rasi i farmi pripoveda kroz fotografije sa imanja, kratak video, iskustva posetilaca i odgovore na pitanja kupaca.',
    'alt'       => 'Početna strana sajta farme Pro-Moravka na laptopu i telefonu',
    'delivered' => ['UI/UX dizajn', 'Sajt farme', 'Responzivni dizajn'],
],

'overview' => [
    'logo_alt' => 'Pro-Moravka logo',
    'text' => [
        'Pro-Moravka je porodična farma iz Šumadije koja gaji moravku, staru autohtonu rasu svinja koja se nekada držala u selima oko Morave. Životinje žive u prirodnim uslovima i hrane se žitaricama, lucerkom i povrćem. Farma prodaje umatičena grla, grla za produženi tov i za finalnu proizvodnju, a nudi i rezervaciju suprasnih krmača i nazimica.',
        'Sajt je jedna stranica na ćirilici, u tonu koji odgovara farmi: topla boja zemlje i papira, naslovi sa kurzivom za istaknute reči i fotografije sa imanja preko cele širine ekrana. Priča o rasi počinje od kneza Miloša Obrenovića i trgovine moravkama, a nastavlja se ponudom farme, iskustvima posetilaca, galerijom i odgovorima na česta pitanja. Na istoj stranici su i linkovi ka TV emisijama o farmi, Instagramu i TikTok-u, kontakt forma i mapa.',
    ],
],

/* Citat klijenta: null = sekcija se ne prikazuje. */
'quote' => null,

],

/* ═══════════════════════════════ ENGLISH ═══════════════════════════════ */
'en' => [

'meta_title'       => 'Pro-Moravka | Moravka pig farm website | VUG Digital Agency',
'meta_description' => 'The Cyrillic website of Pro-Moravka, a family farm in Šumadija: the native Moravka pig breed, what the farm offers, visitor reviews, a gallery and FAQs.',

'hero' => [
    'kicker'    => 'Website · Cyrillic · Gallery',
    'lead'      => 'The website of Pro-Moravka, a family farm in Šumadija that raises the Moravka, an old native Serbian pig breed, in free-range conditions. The site is in Cyrillic and tells the story of the breed and the farm through photographs of the land, a short video, visitor reviews and answers to buyers\' questions.',
    'alt'       => 'The Pro-Moravka farm website homepage on a laptop and a phone',
    'delivered' => ['UI/UX design', 'Farm website', 'Responsive design'],
],

'overview' => [
    'logo_alt' => 'Pro-Moravka logo',
    'text' => [
        'Pro-Moravka is a family farm in Šumadija that raises the Moravka, an old native pig breed once kept in the villages along the Morava river. The animals live in natural conditions and are fed on grain, lucerne and vegetables. The farm sells registered breeding stock and pigs for extended fattening and for finishing, and also takes reservations for in-pig sows and gilts.',
        'The website is a single page in Cyrillic, in a tone that suits the farm: warm earth and paper colours, headings with italics for highlighted words, and full-width photographs of the land. The story of the breed begins with Prince Miloš Obrenović and the trade in Moravka pigs, and continues with what the farm offers, visitor reviews, a gallery and answers to common questions. The same page also links to TV programmes about the farm, to Instagram and TikTok, and has a contact form and a map.',
    ],
],

/* Citat klijenta: null = sekcija se ne prikazuje. */
'quote' => null,

],

];
