<?php
/**
 * VUG - portfolio: podaci o projektima.
 *
 * Svi projekti su PRAVI (od 2026-12-25 - izmišljeni demo projekti i šabloni
 * web/app/social su obrisani na zahtev korisnika). Svaki zapis koristi šablon
 * 'case' (partials/project-case.php): tekst stranice je u php/cases/<case>.php,
 * boje i fontovi klijenta u css/case-<case>.css, slike u img/projects/<slug>/.
 *
 * REDOSLED zapisa = redosled na /projekti i u slajderu „Još projekata“ (zadao
 * korisnik 2026-12-25): VašTrener, Fit Sport, KaluPizza, Gotovac, AdvApp, Padel
 * Pančevo, Tara, Janko Maksimović, ŠteteX, KaluPizza sajt, Pro-Moravka.
 *
 * Struktura: jedan zapis = zajednički (jezik-neutralni) podaci + 'sr'/'en'
 * blokovi sa tekstom kartice (client, title, sector, tagline, summary, services,
 * cover_alt, cat_label). Ključevi u 'sr' i 'en' MORAJU biti identični.
 * 'cover' je naslovna slika kartice (1600x1000); pored nje postoji i -800.webp
 * varijanta za srcset (partials/project-card.php).
 *
 * VAŽNO za boje: 'a1' je glavni akcent, a 'a2' MORA biti svetao ton jer se
 * koristi kao pozadina bedževa sa tamnim tekstom (var(--deep)) i kao boja
 * loadera na kartici. Ako 'a2' postane tamna boja, bedževi postaju nečitki.
 *
 * Novi projekat: zapis ovde + php/cases/<slug>.php + css/case-<slug>.css + slike
 * (hero i kartica iste geometrije kao ostali, vidi CLAUDE.md) + 2 URL-a u sitemap.xml.
 */

// Portfolio se indeksira od 2026-12-25 (demo sadržaj je uklonjen). true bi vratio
// noindex na /projekti i stranice projekata.
$GLOBALS['VUG_PROJECTS_DEMO'] = false;

if (!function_exists('vug_projects_raw')) {

/** Sirovi zapisi (baza + oba jezika). */
function vug_projects_raw(): array {
    return [

/* PRAVI projekat (2026-11-18), ne demo: sopstveni šablon 'case'
   (partials/project-case.php), sav tekst stranice je u php/cases/vastrener.php.
   Ovde je samo ono što trebaju kartica, lista projekata i JSON-LD. Vizuali su
   prave slike (img/projects/vastrener/), pa nema 'art' za generator. */
'vastrener' => [
    'cat' => 'web-app', 'a1' => '#2666D4', 'a2' => '#8DBBFF', 'year' => '',
    'url' => 'https://vastrener.com',
    'case' => 'vastrener',
    'cover' => 'img/projects/vastrener/02-kartica-projekta-1x.webp',
    'stack' => ['Laravel/PHP', 'Vue', 'Bootstrap', 'jQuery', 'Vite', 'AWS'], // isto kao 'stack' u php/cases/vastrener.php
    'sr' => [
        'cat_label' => 'Web aplikacija', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'VašTrener', 'title' => 'VašTrener',
        'sector' => 'Sport i rekreacija',
        'tagline' => 'Najveća baza personalnih trenera u Srbiji - pretraga sa filterima, profili trenera, trenerski i admin panel.',
        'summary' => 'Web aplikacija koja klijentima omogućava da trenera pronađu po lokaciji, sportu, tipu treninga i ceni, a trenerima daje profesionalni profil i direktan kontakt sa klijentima, bez provizije.',
        'services' => ['Web aplikacija', 'Trenerski panel', 'Admin panel', 'UI/UX dizajn', 'SEO osnova'],
        'cover_alt' => 'VašTrener web aplikacija na laptopu i telefonu',
    ],
    'en' => [
        'cat_label' => 'Web application', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'VašTrener', 'title' => 'VašTrener',
        'sector' => 'Sports & recreation',
        'tagline' => 'The largest personal trainer database in Serbia - filtered search, trainer profiles, a trainer panel and an admin panel.',
        'summary' => 'A web application that lets clients find a trainer by location, sport, training type and price, and gives trainers a professional profile and direct contact with clients, with no commission.',
        'services' => ['Web application', 'Trainer panel', 'Admin panel', 'UI/UX design', 'SEO foundations'],
        'cover_alt' => 'VašTrener web application on a laptop and a phone',
    ],
],

/* PRAVI projekat (2026-12-16), drugi u šablonu 'case' posle VašTrener-a: sav
   tekst je u php/cases/fitsport.php, boje i fontovi brenda u css/case-fitsport.css,
   makete u img/projects/fitsport/. Sajt + admin panel, pa kategorija 'web'. */
'fitsport' => [
    'cat' => 'web', 'a1' => '#F47920', 'a2' => '#FFD9BD', 'year' => '2026',
    'url' => 'https://fitsport.co.rs',
    'case' => 'fitsport',
    'cover' => 'img/projects/fitsport/02-kartica-projekta-1x.webp',
    'stack' => ['Laravel', 'Vue', 'Inertia.js', 'TypeScript', 'Bootstrap', 'Vite', 'MySQL'], // isto kao 'stack' u php/cases/fitsport.php
    'sr' => [
        'cat_label' => 'Web sajt', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'Fit Sport', 'title' => 'Fit Sport',
        'sector' => 'Sport i rekreacija',
        'tagline' => 'Sajt za lanac od tri teretane u Pančevu - One Pass članarina, cenovnik, raspored, stranice teretana i admin panel.',
        'summary' => 'Dvojezičan sajt koji tri teretane predstavlja kao jedan sistem i vodi posetioca do probnog treninga, uz sopstveni admin panel za novosti, poruke, žalbe i sugestije.',
        'services' => ['Sajt', 'Admin panel', 'UI/UX dizajn', 'Tehnički SEO'],
        'cover_alt' => 'Fit Sport sajt na laptopu i telefonu',
    ],
    'en' => [
        'cat_label' => 'Website', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'Fit Sport', 'title' => 'Fit Sport',
        'sector' => 'Sports & recreation',
        'tagline' => 'A website for a chain of three gyms in Pančevo - One Pass membership, pricing, timetable, gym pages and an admin panel.',
        'summary' => 'A bilingual website that presents three gyms as one system and guides visitors towards a trial session, with a custom admin panel for news, messages, complaints and suggestions.',
        'services' => ['Website', 'Admin panel', 'UI/UX design', 'Technical SEO'],
        'cover_alt' => 'The Fit Sport website on a laptop and a phone',
    ],
],

/* PRAVI projekat (2026-12-18), četvrti u šablonu 'case': web aplikacija za
   evidenciju dostava picerije KaluPizza (kod u C:\wamp64\www\kalupizza-app).
   Sav tekst je u php/cases/kalupizza.php, boje i font aplikacije u
   css/case-kalupizza.css, makete u img/projects/kalupizza/ (snimci sa demo
   podacima). Nema javnog sajta, pa 'url' => null. */
'kalupizza' => [
    'cat' => 'web-app', 'a1' => '#7E0303', 'a2' => '#FFBD59', 'year' => '',
    'url' => null,
    'case' => 'kalupizza',
    'cover' => 'img/projects/kalupizza/02-kartica-projekta-1x.webp',
    'stack' => ['Laravel', 'Vue', 'Bootstrap', 'Vite', 'MySQL'], // isto kao 'stack' u php/cases/kalupizza.php
    'sr' => [
        'cat_label' => 'Web aplikacija', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'Picerija KaluPizza', 'title' => 'KaluPizza',
        'sector' => 'Ugostiteljstvo',
        'tagline' => 'Web aplikacija za evidenciju dostava picerije - radnica zadužuje dostavu, dostavljač je potvrđuje na telefonu, a vlasnik prati izveštaje.',
        'summary' => 'Jedna dostava, tri uloge: aplikacija po meri u kojoj radnica za pultom, dostavljač i vlasnik rade svako u svom prikazu, uz boje koje same pokazuju kašnjenje.',
        'services' => ['Web aplikacija', 'UI/UX dizajn', 'Tri korisničke uloge', 'Izveštaji'],
        'cover_alt' => 'Aplikacija KaluPizza na laptopu i telefonu',
    ],
    'en' => [
        'cat_label' => 'Web application', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'KaluPizza pizzeria', 'title' => 'KaluPizza',
        'sector' => 'Hospitality',
        'tagline' => 'A delivery tracking web application for a pizzeria - staff assign deliveries, couriers confirm them on their phones and the owner follows the reports.',
        'summary' => 'One delivery, three roles: a custom application in which the counter staff, couriers and the owner each work in their own view, with colours that show delays on their own.',
        'services' => ['Web application', 'UI/UX design', 'Three user roles', 'Reports'],
        'cover_alt' => 'The KaluPizza application on a laptop and a phone',
    ],
],

/* PRAVI projekat (2026-12-22), sedmi u šablonu 'case': dvojezični sajt advokatske
   kancelarije Gotovac & Saradnici iz Beograda (advokatigotovac.com; kod u
   C:\wamp64\www\gotovacWebsiteNew). Sav tekst je u php/cases/gotovac.php, boje i
   fontovi sajta u css/case-gotovac.css, makete u img/projects/gotovac/ (snimci lokalno
   pokrenutog sajta na kopiji baze; tri prave objave, ostalo demo). */
'gotovac' => [
    'cat' => 'web', 'a1' => '#0E2442', 'a2' => '#E8D6B2', 'year' => '',
    'url' => 'https://advokatigotovac.com',
    'case' => 'gotovac',
    'cover' => 'img/projects/gotovac/02-kartica-projekta-1x.webp',
    'stack' => ['Laravel', 'Vue', 'Bootstrap', 'Vite', 'MySQL', 'TinyMCE'], // isto kao 'stack' u php/cases/gotovac.php
    'sr' => [
        'cat_label' => 'Web sajt',
        'client' => 'Advokatska kancelarija', 'title' => 'Gotovac & Saradnici',
        'sector' => 'Pravne usluge',
        'tagline' => 'Dvojezični sajt beogradske advokatske kancelarije - klasičan pravni dizajn, blog koji kancelarija sama uređuje i zakazivanje online konsultacija.',
        'summary' => 'Sajt kancelarije koja od 1996. godine zastupa klijente u postupcima naknade štete, sa galerijom latinskih pravnih maksima i stručnim blogom na srpskom i engleskom jeziku.',
        'services' => ['Sajt', 'UI/UX dizajn', 'Blog', 'Online konsultacije'],
        'cover_alt' => 'Sajt advokatske kancelarije Gotovac & Saradnici na laptopu i telefonu',
    ],
    'en' => [
        'cat_label' => 'Website',
        'client' => 'Law firm', 'title' => 'Gotovac & Saradnici',
        'sector' => 'Legal services',
        'tagline' => 'A bilingual website for a Belgrade law firm - classic legal design, a blog the firm edits itself and online consultation booking.',
        'summary' => 'The website of a firm that has represented clients in compensation claims since 1996, with a gallery of Latin legal maxims and an expert blog in Serbian and English.',
        'services' => ['Website', 'UI/UX design', 'Blog', 'Online consultations'],
        'cover_alt' => 'The Gotovac & Saradnici law firm website on a laptop and a phone',
    ],
],

/* PRAVI projekat (2026-12-16), treći u šablonu 'case': web aplikacija za
   advokatske kancelarije (kod u C:\wamp64\www\Advokati). Sav tekst je u
   php/cases/advapp.php, boje i font aplikacije u css/case-advapp.css, makete u
   img/projects/advapp/ (snimci sa demo podacima). Nema javnog sajta, pa 'url' => null. */
'advapp' => [
    'cat' => 'web-app', 'a1' => '#4C7FE0', 'a2' => '#C9DAF8', 'year' => '',
    'url' => null,
    'case' => 'advapp',
    'cover' => 'img/projects/advapp/02-kartica-projekta-1x.webp',
    'stack' => ['Laravel', 'Vue', 'Bootstrap', 'FullCalendar', 'MySQL', 'AWS'], // isto kao 'stack' u php/cases/advapp.php
    'sr' => [
        'cat_label' => 'Web aplikacija', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'Advokatske kancelarije', 'title' => 'AdvApp',
        'sector' => 'Pravne usluge',
        'tagline' => 'Web aplikacija za advokatske kancelarije - predmeti po vrsti postupka, kalendar ročišta, vansudski odštetni zahtevi i dokumenta.',
        'summary' => 'Aplikacija koju za svaku kancelariju prilagođavamo posebno: predmeti, ročišta, odštetni zahtevi i dokumentacija na jednom mestu, na računaru i na telefonu.',
        'services' => ['Web aplikacija', 'UI/UX dizajn', 'Responzivni dizajn', 'Prilagođavanje kancelariji'],
        'cover_alt' => 'Aplikacija AdvApp na laptopu i telefonu',
    ],
    'en' => [
        'cat_label' => 'Web application', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'Law firms', 'title' => 'AdvApp',
        'sector' => 'Legal services',
        'tagline' => 'A web application for law firms - cases by type of proceedings, a hearing calendar, out-of-court compensation claims and documents.',
        'summary' => 'An application we customise for each firm individually: cases, hearings, compensation claims and documents in one place, on computers and phones.',
        'services' => ['Web application', 'UI/UX design', 'Responsive design', 'Customisation for each firm'],
        'cover_alt' => 'The AdvApp application on a laptop and a phone',
    ],
],

/* PRAVI projekat (2026-12-19), peti u šablonu 'case': sajt i sistem za online
   rezervaciju terena za padel klub Padel Pančevo (kod u C:\wamp64\www\padel).
   Sav tekst je u php/cases/padel-pancevo.php, boje i fontovi kluba u
   css/case-padel-pancevo.css, makete u img/projects/padel-pancevo/ (snimci sa
   demo podacima na kopiji baze). Javni sajt postoji, pa 'url' je padelpancevo.com. */
'padel-pancevo' => [
    'cat' => 'web-app', 'a1' => '#507BB5', 'a2' => '#BACA49', 'year' => '',
    'url' => 'https://padelpancevo.com',
    'case' => 'padel-pancevo',
    'cover' => 'img/projects/padel-pancevo/02-kartica-projekta-1x.webp',
    'stack' => ['Laravel', 'Vue', 'Bootstrap', 'Vite', 'MySQL'], // isto kao 'stack' u php/cases/padel-pancevo.php
    'sr' => [
        'cat_label' => 'Web aplikacija', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'Padel Pančevo', 'title' => 'Padel Pančevo',
        'sector' => 'Sport i rekreacija',
        'tagline' => 'Sajt i online rezervacija terena za padel klub - igrači rezervišu unapred uplaćenim kreditom, a klub prima i telefonske rezervacije.',
        'summary' => 'Od slobodnog termina do terena u tri koraka: igrač rezerviše online dok ne iskoristi unapred uplaćen kredit, a telefonske rezervacije plaćaju se u klubu, pre početka termina.',
        'services' => ['Sajt kluba', 'Online rezervacije', 'UI/UX dizajn', 'Administracija'],
        'cover_alt' => 'Sajt kluba Padel Pančevo na laptopu i rezervacija termina na telefonu',
    ],
    'en' => [
        'cat_label' => 'Web application', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'Padel Pančevo', 'title' => 'Padel Pančevo',
        'sector' => 'Sports & recreation',
        'tagline' => 'A website and online court booking for a padel club - players book with credit paid in advance, and the club also takes bookings by phone.',
        'summary' => 'From a free slot to the court in three steps: players book online until they have used up their prepaid credit, and phone bookings are paid for at the club before the slot starts.',
        'services' => ['Club website', 'Online booking', 'UI/UX design', 'Administration'],
        'cover_alt' => 'The Padel Pančevo club website on a laptop and slot booking on a phone',
    ],
],

/* PRAVI projekat (2026-12-21), šesti u šablonu 'case': online prodavnica brenda Tara
   (biljni namazi i voćne kaše porodičnog gazdinstva iz Kačareva), Shopify + tema Flow.
   Sav tekst je u php/cases/tara.php, boje i fontovi brenda u css/case-tara.css,
   makete u img/projects/tara/ (snimci živog sajta taraorg.com). */
'tara' => [
    'cat' => 'web-app', 'a1' => '#858E2B', 'a2' => '#E3EA9C', 'year' => '',
    'url' => 'https://taraorg.com',
    'case' => 'tara',
    'cover' => 'img/projects/tara/02-kartica-projekta-1x.webp',
    'stack' => ['Shopify'], // isto kao 'stack' u php/cases/tara.php
    'sr' => [
        'cat_label' => 'Web aplikacija', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'Tara', 'title' => 'Tara',
        'sector' => 'Proizvodnja hrane',
        'tagline' => 'Shopify online prodavnica za brend biljnih namaza i voćnih kaša iz Kačareva - sa kutijom od 10 namaza koju kupac sam sastavlja.',
        'summary' => 'Prodavnica koja nosi boje ambalaže: dve linije proizvoda, stranice sa svim podacima o pakovanju i kutija po izboru koja u korpu ide tek kada je puna.',
        'services' => ['Online prodavnica', 'UI/UX dizajn', 'Sastavi svoju kutiju', 'Veleprodaja'],
        'cover_alt' => 'Online prodavnica Tara na laptopu i telefonu',
    ],
    'en' => [
        'cat_label' => 'Web application', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'Tara', 'title' => 'Tara',
        'sector' => 'Food production',
        'tagline' => 'A Shopify online shop for a brand of plant-based spreads and fruit purées from Kačarevo - with a box of 10 spreads that customers build themselves.',
        'summary' => 'A shop that carries the colours of the packaging: two product lines, pages with full pack details and a box of your choice that goes into the basket only when it is full.',
        'services' => ['Online shop', 'UI/UX design', 'Build your own box', 'Wholesale'],
        'cover_alt' => 'The Tara online shop on a laptop and a phone',
    ],
],

/* PRAVI projekat (2026-12-21, snimci i tekst osveženi 2026-12-25 posle redizajna sajta
   kancelarije). KRATAK prikaz kao ŠteteX - hero + pregled sa logom (one page sajt, ne
   studija slučaja; zahtev korisnika 2026-12-25). Tekst je u php/cases/janko-maksimovic.php,
   boje i fontovi sajta u css/case-janko-maksimovic.css. */
'janko-maksimovic' => [
    'cat' => 'web', 'a1' => '#13223A', 'a2' => '#ECDCB8', 'year' => '',
    'url' => 'https://jankomaksimovic.rs',
    'case' => 'janko-maksimovic',
    'cover' => 'img/projects/janko-maksimovic/02-kartica-projekta-1x.webp',
    'stack' => ['PHP', 'Bootstrap', 'jQuery', 'Swiper'],
    'sr' => [
        'cat_label' => 'Web sajt', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'Advokatska kancelarija', 'title' => 'Janko Maksimović',
        'sector' => 'Pravne usluge',
        'tagline' => 'Sajt beogradske advokatske kancelarije u bojama njenog znaka - 14 oblasti prava, tim na tablicama, česta pitanja i poziv jednim dodirom.',
        'summary' => 'Sajt kancelarije koja fizičkim i pravnim licima širom Srbije pruža pravnu pomoć, posebno u postupcima naknade štete.',
        'services' => ['Sajt', 'UI/UX dizajn', 'Responzivni dizajn'],
        'cover_alt' => 'Sajt advokatske kancelarije Janko Maksimović na laptopu i telefonu',
    ],
    'en' => [
        'cat_label' => 'Website', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'Law firm', 'title' => 'Janko Maksimović',
        'sector' => 'Legal services',
        'tagline' => 'The website of a Belgrade law firm in the colours of its emblem - 14 areas of law, the team on name plates, FAQs and one-tap calling.',
        'summary' => 'The website of a firm that provides legal assistance to individuals and companies across Serbia, particularly in compensation claims.',
        'services' => ['Website', 'UI/UX design', 'Responsive design'],
        'cover_alt' => 'The Janko Maksimović law firm website on a laptop and a phone',
    ],
],

/* PRAVI projekti (2026-12-21), KRATAK prikaz u šablonu 'case' (samo hero + pregled,
   zahtev: „kratak opis ko su i šta su i to je to“). Sajtovi na PHP-u, Bootstrap-u,
   jQuery-ju i Swiper-u (očitano iz izvora stranica). Tekst u php/cases/<slug>.php,
   boje u css/case-<slug>.css, hero i kartica u img/projects/<slug>/. */
'stetex' => [
    'cat' => 'web', 'a1' => '#0A2A66', 'a2' => '#F7C5C7', 'year' => '',
    'url' => 'https://stetex-naplata-stete.rs',
    'case' => 'stetex',
    'cover' => 'img/projects/stetex/02-kartica-projekta-1x.webp',
    'stack' => ['PHP', 'Bootstrap', 'jQuery', 'Swiper'],
    'sr' => [
        'cat_label' => 'Web sajt', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'Agencija ŠteteX', 'title' => 'ŠteteX',
        'sector' => 'Naplata i naknada štete',
        'tagline' => 'Sajt beogradske agencije za naplatu štete - jasno objašnjen postupak, oblasti u kojima pomaže i poziv jednim dodirom.',
        'summary' => 'Sajt agencije koja oštećenima pomaže da naplate štetu posle saobraćajne nezgode, povrede ili oštećenja vozila.',
        'services' => ['Sajt', 'UI/UX dizajn', 'Responzivni dizajn'],
        'cover_alt' => 'Sajt agencije ŠteteX na laptopu i telefonu',
    ],
    'en' => [
        'cat_label' => 'Website', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'ŠteteX agency', 'title' => 'ŠteteX',
        'sector' => 'Damage claims',
        'tagline' => 'The website of a Belgrade claims agency - a clearly explained process, the areas it covers and one-tap calling.',
        'summary' => 'The website of an agency that helps people recover compensation after a road accident, an injury or damage to their vehicle.',
        'services' => ['Website', 'UI/UX design', 'Responsive design'],
        'cover_alt' => 'The ŠteteX agency website on a laptop and a phone',
    ],
],

'kalupizza-sajt' => [
    'cat' => 'web', 'a1' => '#7E0303', 'a2' => '#FFBD59', 'year' => '',
    'url' => 'https://kalupizza.rs',
    'case' => 'kalupizza-sajt', 'slug_en' => 'kalupizza-website', // EN adresa bez srpske reči „sajt“
    'cover' => 'img/projects/kalupizza-sajt/02-kartica-projekta-1x.webp',
    'stack' => ['PHP', 'Bootstrap', 'jQuery', 'Swiper'],
    'sr' => [
        'cat_label' => 'Web sajt', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'Picerija KaluPizza', 'title' => 'KaluPizza sajt',
        'sector' => 'Ugostiteljstvo',
        'tagline' => 'Sajt picerije iz Kaluđerice - meni, galerija jela, iskustva gostiju i porudžbina jednim pozivom.',
        'summary' => 'Javni sajt picerije KaluPizza, za koju smo izradili i aplikaciju za evidenciju dostava.',
        'services' => ['Sajt', 'UI/UX dizajn', 'Responzivni dizajn'],
        'cover_alt' => 'Sajt picerije KaluPizza na laptopu i telefonu',
    ],
    'en' => [
        'cat_label' => 'Website', // oznaka na kartici (zadao korisnik 2026-12-21)
        'client' => 'KaluPizza pizzeria', 'title' => 'KaluPizza website',
        'sector' => 'Hospitality',
        'tagline' => 'The website of a pizzeria in Kaluđerica - the menu, a food gallery, guest reviews and ordering with a single call.',
        'summary' => 'The public website of the KaluPizza pizzeria, for which we also built a delivery tracking application.',
        'services' => ['Website', 'UI/UX design', 'Responsive design'],
        'cover_alt' => 'The KaluPizza pizzeria website on a laptop and a phone',
    ],
],

/* PRAVI projekat (2026-12-25): sajt porodične farme svinja moravki iz Šumadije, na
   ćirilici (promoravka.rs; kod u C:\wamp64\www\promoravka). KRATAK prikaz kao ŠteteX -
   hero + pregled sa logom (one page sajt, ne studija slučaja). Tekst je u
   php/cases/promoravka.php, boje i fontovi sajta u css/case-promoravka.css, slike u
   img/projects/promoravka/ (snimci živog sajta). */
'promoravka' => [
    'cat' => 'web', 'a1' => '#1D2619', 'a2' => '#E3D6BF', 'year' => '',
    'url' => 'https://promoravka.rs',
    'case' => 'promoravka',
    'cover' => 'img/projects/promoravka/02-kartica-projekta-1x.webp',
    'stack' => ['PHP', 'Bootstrap', 'jQuery', 'Swiper'], // isto kao 'stack' u php/cases/promoravka.php
    'sr' => [
        'cat_label' => 'Web sajt',
        'client' => 'Farma Pro-Moravka', 'title' => 'Pro-Moravka',
        'sector' => 'Poljoprivreda',
        'tagline' => 'Sajt porodične farme svinja moravki iz Šumadije, na ćirilici - priča o autohtonoj rasi, ponuda farme, iskustva posetilaca i galerija sa imanja.',
        'summary' => 'Sajt farme koja u slobodnom uzgoju gaji moravku, staru autohtonu rasu svinja, sa fotografijama sa imanja i odgovorima na pitanja kupaca.',
        'services' => ['Sajt', 'UI/UX dizajn', 'Responzivni dizajn', 'Galerija'],
        'cover_alt' => 'Sajt farme Pro-Moravka na laptopu i telefonu',
    ],
    'en' => [
        'cat_label' => 'Website',
        'client' => 'Pro-Moravka farm', 'title' => 'Pro-Moravka',
        'sector' => 'Agriculture',
        'tagline' => 'The Cyrillic website of a family Moravka pig farm in Šumadija - the story of a native breed, what the farm offers, visitor reviews and a gallery.',
        'summary' => 'The website of a farm that raises the Moravka, an old native pig breed, in free-range conditions, with photographs of the land and answers to buyers\' questions.',
        'services' => ['Website', 'UI/UX design', 'Responsive design', 'Gallery'],
        'cover_alt' => 'The Pro-Moravka farm website on a laptop and a phone',
    ],
],

    ];
}

/** Nazivi kategorija (bilingvalno) - podrazumevana oznaka na kartici ako zapis nema 'cat_label'. */
function vug_project_cat_labels(string $lang = 'sr'): array {
    $l = [
        'sr' => ['web' => 'Sajtovi', 'web-app' => 'Aplikacije', 'social' => 'Društvene mreže'],
        'en' => ['web' => 'Websites', 'web-app' => 'Apps', 'social' => 'Social media'],
    ];
    return $l[$lang] ?? $l['sr'];
}

/**
 * Svi projekti u jednom jeziku, redom iz vug_projects_raw() - spljošteno
 * (baza + tekst tog jezika). Rezultat se pamti po jeziku (lista se traži i na
 * stranici projekta i u slajderu „Još projekata“).
 */
function vug_projects(string $lang = 'sr'): array {
    static $cache = [];
    $lang = $lang === 'en' ? 'en' : 'sr';
    if (isset($cache[$lang])) return $cache[$lang];
    $out = [];
    foreach (vug_projects_raw() as $slug => $p) {
        $tx = $p[$lang];
        unset($p['sr'], $p['en'], $tx['shots']);
        $p['slug']      = $slug;
        $p['cat_label'] = vug_project_cat_labels($lang)[$p['cat']] ?? $p['cat'];
        // 'cat_label' iz jezičkog bloka (oznaka po projektu) pregazi naziv kategorije.
        $out[$slug] = array_merge($p, $tx);
    }
    return $cache[$lang] = $out;
}

/** Jedan projekat ili null ako slug ne postoji. */
function vug_project(string $slug, string $lang = 'sr'): ?array {
    return vug_projects($lang)[$slug] ?? null;
}

/** URL portfolio stranice (base-path aware, po jeziku). */
function vug_projects_url(string $base, string $lang): string {
    return function_exists('vug_url') ? vug_url('projects', $lang, $base) : ($lang === 'en' ? $base . '/en/projects' : $base . '/projekti');
}

/**
 * Slug projekta u adresi za dati jezik. Zapis može da ima 'slug_en' kada srpski
 * slug sadrži srpsku reč (kalupizza-sajt -> kalupizza-website, 2026-12-25: EN
 * adrese su na engleskom); inače je slug isti na oba jezika (naziv brenda).
 */
function vug_project_url_slug(string $slug, string $lang): string {
    return $lang === 'en' ? (vug_projects_raw()[$slug]['slug_en'] ?? $slug) : $slug;
}

/** Ključ projekta iz sluga u adresi (null ako takav projekat ne postoji). */
function vug_project_slug_from_url(string $url_slug, string $lang): ?string {
    foreach (vug_projects_raw() as $slug => $p) {
        if (vug_project_url_slug($slug, $lang) === $url_slug) return $slug;
    }
    return null;
}

/** URL pojedinačnog projekta. */
function vug_project_url(string $base, string $lang, string $slug): string {
    return vug_projects_url($base, $lang) . '/' . vug_project_url_slug($slug, $lang);
}

/**
 * src/srcset slike studije (<ime>.webp = 2x, -1x, opciono -800/-1200). JEDAN izvor za <img>
 * u partials/project-case.php i za preload hero slike u projekat.php - URL-ovi moraju biti
 * identični, inače se slika preuzima dvaput (Codex 2026-12-29).
 * Vraća ['src', 'srcset', 'w' (1x), 'h' (1x)].
 */
function vug_case_img(string $base, string $dir, string $name): array {
    static $cache = [];
    $key = $base . '|' . $dir . '/' . $name;
    if (isset($cache[$key])) return $cache[$key];
    $root = __DIR__ . '/../' . $dir . '/' . $name;
    [$w, $h] = @getimagesize($root . '.webp') ?: [2, 2];
    $w1 = intdiv($w, 2);
    // Razmak u putanji (lokalni podfolder „VUG digital“) mora da bude %20: u srcset-u
    // razmak odvaja URL od opisa širine, pa bi kandidati bili neispravni (Codex 2026-12-25).
    $u = str_replace(' ', '%20', $base . '/' . $dir . '/' . $name);
    // ?v= vreme izmene: slike se keširaju godinu dana (immutable), pa nova slika = nov URL.
    $v1 = '?v=' . (@filemtime($root . '-1x.webp') ?: 1);
    $v2 = '?v=' . (@filemtime($root . '.webp') ?: 1);
    // Manje verzije za telefone (-800 / -1200.webp, 2026-12-29: Lighthouse LCP 4 s na studiji) -
    // dodaju se u srcset samo ako fajl postoji i uži je od 1x.
    $small = '';
    foreach ([800, 1200] as $sw) {
        $sf = $root . '-' . $sw . '.webp';
        if ($sw < $w1 && is_file($sf)) $small .= $u . '-' . $sw . '.webp?v=' . filemtime($sf) . ' ' . $sw . 'w, ';
    }
    return $cache[$key] = [
        'src'    => $u . '-1x.webp' . $v1,
        'srcset' => $small . $u . '-1x.webp' . $v1 . ' ' . $w1 . 'w, ' . $u . '.webp' . $v2 . ' ' . $w . 'w',
        'w'      => $w1,
        'h'      => intdiv($h, 2),
    ];
}

}
