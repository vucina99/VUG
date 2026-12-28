<?php
/**
 * VUG - case study Gotovac & Saradnici (šablon 'case', partials/project-case.php).
 * Dodato 2026-12-22: dvojezični sajt advokatske kancelarije iz Beograda
 * (advokatigotovac.com; kod u C:\wamp64\www\gotovacWebsiteNew - Laravel 12, Vue 3
 * komponente u Blade-u, Bootstrap 5, Vite, MySQL, TinyMCE). Stranica je u bojama
 * sajta kancelarije (css/case-gotovac.css: teget #0E2442 + mesing #A8834A, Cinzel +
 * Lora), ne u VUG paleti.
 *
 * Fokus je na početnoj strani i blogu (zahtev korisnika 2026-12-22: „fokus na
 * početnoj strani … blog strana, blog objave, ne toliko na admin panelu“): početna
 * (prvi ekran, oblasti prava, galerija pravnih maksima, tim na laptopu snimljen na 1680 px -
 * na 1440 px se vrh stuba ne vidi; stubovi postoje tek od 1280 px - uz telefon), red telefona
 * (meni, usluge, maksime, česta pitanja; tim je izdvojen 2026-12-23), lista bloga,
 * 'flow' čitaoca na telefonu, objava, pa kratko online konsultacije i uređivač bloga.
 * Nema 'stats' - brojke sa sajta su podaci kancelarije, ne rezultat projekta.
 *
 * Strukturiran sadržaj, ne UI copy - zato nije u lang/*.php. Ključevi u 'sr' i 'en'
 * MORAJU biti identični. Kod tipova a/b je broj stavke = broj bele tačke na slici,
 * pa redosled stavki NE sme da se menja nezavisno od slike.
 *
 * Slike: img/projects/gotovac/<naziv>.webp (2x) + <naziv>-1x.webp (pola). Makete su
 * iz snimaka LOKALNO pokrenutog sajta (1440 @2x / 390 @3x; sekcija maksima @1,5x jer
 * se Chrome na 2x zaglavi na njenoj pozadini) na KOPIJI baze (SQLite u scratchpad-u,
 * demo nalog administratora). Tri objave su prave javne objave sa sajta („Naplata
 * potraživanja“, „Naknada štete po Evropskom izveštaju“, „Povreda na radu…“), ostale
 * objave, zakazane konsultacije i podaci u formama su DEMO.
 *
 * Činjenice su proverene u kodu (routes, IndexController, BlogController, BlogList,
 * index.blade.php, content.blade.php, blog/*.blade.php, ConsultationForm.vue,
 * CreateBlog.vue, public/js/main.js, public/css/style.css): 6 oblasti prava sa rimskim
 * brojevima, 14 stranica o naknadi štete + razvod braka, 6 latinskih maksima sa
 * umetničkim delima (sama smena, prsten napretka, pauza, strelice, bez smene uz
 * „smanji animacije“), 8 čestih pitanja numerisanih sa „§“, tim na tablicama po
 * mestu rada (Srbija / Republika Srpska), kancelarija i u Zvorniku, blog sa
 * kategorijama (posebna adresa), pretragom NASLOVA na jeziku posetioca, 12 objava po
 * strani i 3 najnovije objave, SR i EN verzija objave, BlogPosting/LegalService/
 * BreadcrumbList strukturirani podaci, mapa sajta sa aktivnim objavama; konsultacije:
 * radni dani od sutra, 13-17 h u kalendaru (server to NE proverava), isti termin
 * odbija validacija (unique u FormRequest-u, ali bez unique indeksa u bazi - ne tvrditi
 * da je dupla rezervacija nemoguća), objavljivanje/povlačenje objave ide uz potvrdu;
 * uređivač: Paragraf/Naslov/Podnaslov, lepljenje bez stranih fontova/boja, brojač do
 * 360 znakova za uvod kartice, aktivacija objave u listi.
 * NE tvrditi: pretragu celog teksta, automatski prevod, sinhronizaciju Google
 * recenzija ili ocene, video pozive, plaćanje, obaveštenja o konsultaciji, rezultate
 * (posete, upite, pozicije), brojke kancelarije kao rezultat projekta.
 * PROVERITI PRE OBJAVE: da se kancelarija slaže sa objavom; stack; 'quote' je null.
 */
return [

'sections' => [
    ['id' => 'overview',        'type' => 'overview', 'bg' => 'light'],
    ['id' => 'home-desktop',    'type' => 'b', 'img' => '03-pocetna-desktop'],
    ['id' => 'services-desktop', 'type' => 'b', 'img' => '04-usluge-desktop', 'bg' => 'white'],
    ['id' => 'maxims-desktop',  'type' => 'b', 'img' => '05-maksime-desktop'],
    ['id' => 'team-desktop',    'type' => 'b', 'img' => '05b-tim-desktop', 'bg' => 'white'],
    ['id' => 'mobile',         'type' => 'c', 'bg' => 'grey', 'imgs' => ['06-telefon-1', '06-telefon-2', '06-telefon-3', '06-telefon-4']],
    ['id' => 'blog-desktop',    'type' => 'b', 'img' => '07-blog-desktop'],
    ['id' => 'reading',         'type' => 'flow', 'bg' => 'white', 'imgs' => ['08-tok-1', '08-tok-2', '08-tok-3']],
    ['id' => 'post-desktop',    'type' => 'b', 'img' => '09-objava-desktop'],
    ['id' => 'consult-mobile',  'type' => 'a', 'img' => '10-konsultacije-mobilni', 'bg' => 'grey'],
    ['id' => 'editor-desktop',  'type' => 'b', 'img' => '11-admin-blog-desktop'],
    ['id' => 'panels',          'type' => 'panels', 'bg' => 'deep'],
    ['id' => 'goal',            'type' => 'goal',   'bg' => 'white'],
    ['id' => 'style',           'type' => 'style',  'bg' => 'light'],
    ['id' => 'quote',           'type' => 'quote',  'bg' => 'deep'],
],

'hero_img' => '01-hero-mockup',
'logo_img' => 'logo-gotovac',
'stack'    => ['Laravel', 'Vue', 'Bootstrap', 'Vite', 'MySQL', 'TinyMCE'],

// Fontovi sa prvog ekrana (projekat.php ih preload-uje): naslovi Cinzel, tekst Lora.
'preload_fonts' => ['cinzel-latin', 'lora-latin'],

/* Style guide: boje sajta kancelarije (public/css/style.css u projektu gotovacWebsiteNew). */
'colors' => ['#0E2442', '#081528', '#A8834A', '#C9A66B', '#F6F0E4', '#FFFDF8'],
'type_sizes' => [[56, 70], [40, 50], [26, 33], [17, 29], [14, 22]],

/* ═══════════════════════════════ SRPSKI ═══════════════════════════════ */
'sr' => [

'meta_title'       => 'Gotovac & Saradnici | Sajt kancelarije | VUG Digital Agency',
'meta_description' => 'Dvojezični sajt advokatske kancelarije Gotovac & Saradnici: klasičan pravni dizajn, blog koji kancelarija sama uređuje i zakazivanje online konsultacija.',

'hero' => [
    'kicker'    => 'Web sajt kancelarije · Blog · Online konsultacije',
    'lead'      => 'Dvojezični web sajt beogradske advokatske kancelarije Gotovac & Saradnici, koja od 1996. godine zastupa klijente u postupcima naknade štete i drugim oblastima prava. Klasična pravna estetika - teget, mesing i rimski brojevi - spojena je sa blogom koji kancelarija sama uređuje i zakazivanjem online konsultacija.',
    'alt'       => 'Sajt advokatske kancelarije Gotovac & Saradnici na laptopu i telefonu',
    'delivered' => ['UI/UX dizajn', 'Sajt kancelarije', 'Blog', 'Online konsultacije', 'Administracija', 'Responzivni dizajn'],
],

'overview' => [
    'logo_alt' => 'Gotovac & Saradnici logo',
    'text' => [
        'Advokatska kancelarija Gotovac & Saradnici iz Beograda od 1996. godine zastupa fizička i pravna lica, pre svega u postupcima naknade štete posle saobraćajnih nezgoda i povreda na radu, ali i u privrednom, obligacionom, krivičnom i porodičnom pravu. Budući da radi i u Zvorniku, obraća se klijentima u Srbiji i u Republici Srpskoj.',
        'Za kancelariju smo izradili web sajt koji odražava njenu tradiciju i ozbiljnost. Naslovi u fontu Cinzel, tekst u fontu Lora, teget, mesing i podloga sa teksturom papira daju stranicama izgled pravnog izdanja. Svaka oblast prava ima svoje mesto, a početna strana vodi posetioca od prvog utiska do kontakta.',
        'Važan deo projekta čini blog na srpskom i engleskom jeziku: kancelarija sama objavljuje stručne tekstove razvrstane po kategorijama i odgovara na najčešća pitanja klijenata. Posetilac može i da zakaže online konsultaciju u željenom terminu, a sve prijave stižu u administratorski panel.',
    ],
    'note' => 'Objave „Naplata potraživanja“, „Naknada štete po Evropskom izveštaju“ i „Povreda na radu“ su prave objave sa sajta. Ostale objave, zakazane konsultacije i podaci u formama na snimcima ekrana služe za demonstraciju.',
],

'home-desktop' => [
    'kicker' => 'Početna strana',
    'title'  => 'Prvi utisak koji uliva poverenje',
    'lead'   => 'Već na prvom ekranu početna strana upoznaje posetioca sa kancelarijom, njenom tradicijom i oblastima rada. Statua boginje pravde, pečat sa vagom i naziv ispisan klasičnim slovima odmah ukazuju na ozbiljnu pravnu kuću, a dva dugmeta vode do kontakta ili pregleda usluga.',
    'alt'    => 'Prvi ekran početne strane sajta Gotovac & Saradnici na laptopu',
    'items'  => [
        ['Zaglavlje sajta', 'Logo i naziv kancelarije sa godinom osnivanja. Meni ostaje na vrhu ekrana tokom skrolovanja, a oblasti prava otvaraju se u padajućoj listi.'],
        ['Naziv kancelarije', 'Ispisan je fontom Cinzel, sa znakom „&“ u boji mesinga, iznad kratkog opisa delatnosti kancelarije.'],
        ['Pozivi na akciju', 'Dugmad za kontakt i pregled usluga, neposredno ispod opisa kancelarije.'],
        ['Kancelarija u brojkama', 'Broj zadovoljnih klijenata, završenih predmeta i godina rada na pločama u bojama sajta.'],
        ['Jezik i online konsultacije', 'Izbor srpskog ili engleskog jezika i dugme za zakazivanje online konsultacije u zaglavlju na računaru.'],
        ['Google recenzije', 'Ocena kancelarije vodi direktno na Google recenzije, gde posetilac može da pročita iskustva klijenata.'],
    ],
],

'services-desktop' => [
    'kicker' => 'Oblasti prava',
    'title'  => 'Usluge složene kao poglavlja',
    'lead'   => 'Oblasti su numerisane rimskim brojevima, poput poglavlja u pravnom zborniku. Naknada štete iz saobraćajnih nezgoda, kao okosnica prakse, zauzima najveće polje i vodi na 14 posebnih stranica, a ostale grane prava prikazane su karticama sa spiskom usluga.',
    'alt'    => 'Oblasti prava na početnoj strani sajta Gotovac & Saradnici na laptopu',
    'items'  => [
        ['Glavna oblast', 'Advokat za saobraćajne nezgode, u istaknutom tamnom polju sa rimskim brojem I.'],
        ['Stranice o naknadi štete', 'Ukupno 14 stranica o naknadi štete - od evropskog izveštaja i kasko štete do povreda na radu i kašnjenja leta.'],
        ['Ostale oblasti prava', 'Obligaciono, krivično i porodično pravo i pravo osiguranja - svaka oblast sa svojom ikonicom i rimskim brojem.'],
        ['Privredno pravo', 'Spisak usluga za privredu, od ugovora i obezbeđenja potraživanja do zastupanja stranih kompanija.'],
        ['Zakažite konsultaciju', 'Četiri kartice oblasti prava završavaju se pozivom na konsultaciju, a kartica porodičnog prava vodi na posebnu stranicu o razvodu braka.'],
    ],
],

'maxims-desktop' => [
    'kicker' => 'Pravne maksime',
    'title'  => 'Istorija prava kao galerija',
    'lead'   => 'Sekcija po kojoj se sajt pamti donosi šest latinskih pravnih maksima, svaku uz umetničko delo iz istorije prava, od Justinijana do Cicerona. Smenjuju se same, a posetilac može da zaustavi prikaz ili izabere maksimu koju želi da pročita.',
    'alt'    => 'Galerija latinskih pravnih maksima sa Justinijanovim mozaikom na laptopu',
    'items'  => [
        ['Umetničko delo u luku', 'Delo uz svaku maksimu stoji u luku sa dvostrukim mesinganim okvirom, a ista slika, zamućena, ispunjava pozadinu sekcije.'],
        ['Sličice za izbor', 'Šest sličica za izbor maksime. Krug oko aktivne sličice popunjava se tokom prikaza i najavljuje sledeću.'],
        ['Maksima na latinskom', 'Ispisana je krupnim fontom Cinzel, uz rimski broj maksime u pozadini.'],
        ['Poreklo maksime', 'Kratak natpis o poreklu maksime, a kod pojedinih maksima i pravni princip koji izražavaju.'],
        ['Strelice i pauza', 'Ručno listanje i zaustavljanje smene. Posetiocima koji su u podešavanjima uređaja isključili animacije maksime se ne smenjuju same.'],
    ],
],

'team-desktop' => [
    'kicker' => 'Tim kancelarije',
    'title'  => 'Imena kao na vratima kancelarije',
    'lead'   => 'Članovi tima predstavljeni su na mesinganim i teget tablicama, nalik onima na vratima advokatske kancelarije. Na širim ekranima sekciju uokviruju klasični stubovi, a na telefonu se tablice slažu u dve kolone.',
    'alt'    => 'Sekcija tima sa jonskim stubovima na laptopu i tablicama u dve kolone na telefonu',
    'items'  => [
        ['Jonski stubovi', 'Na širim ekranima sekciju sa obe strane uokviruje crtež jonskog stuba u tankim linijama boje mesinga, nalik arhitektonskom nacrtu. Na manjim ekranima se ne prikazuje.'],
        ['Dve grupe tima', 'Članovi tima grupisani su prema tome da li rade u Republici Srbiji ili u Republici Srpskoj, a naslov svake grupe prate tanke linije boje mesinga.'],
        ['Mesingane tablice', 'Većina članova tima ima tablicu boje mesinga, sa imenom ispisanim klasičnim slovima i zvanjem ispod njega.'],
        ['Teget tablice', 'Advokatski pripravnici i menadžer kancelarije izdvajaju se teget tablicama sa tankim unutrašnjim okvirom.'],
        ['Raspored tablica', 'Na telefonu su tablice raspoređene u dve kolone, a duža imena i zvanja po potrebi prelaze u novi red.'],
    ],
],

'mobile' => [
    'kicker' => 'Na telefonu',
    'title'  => 'Isti utisak i na malom ekranu',
    'lead'   => 'Sajt je prilagođen ekranu telefona bez gubitka karaktera: meni se otvara sa desne strane, oblasti prava nižu se jedna ispod druge, a galerija maksima i česta pitanja ostaju pregledni.',
    'shots'  => [
        ['Meni sajta na telefonu', 'Meni', 'Stranice sajta, oblasti prava u padajućoj listi, izbor jezika i dugme za poziv kancelariji.'],
        ['Oblasti prava na telefonu', 'Usluge', 'Ispod polja za saobraćajne nezgode nižu se kartice ostalih oblasti prava.'],
        ['Galerija latinskih pravnih maksima sa Justinijanovim mozaikom na telefonu', 'Maksime', 'Posetilac bira jednu od šest latinskih maksima pomoću sličica ili strelica i može da zaustavi njihovu automatsku smenu.'],
        ['Česta pitanja na telefonu', 'Česta pitanja', 'Osam čestih pitanja klijenata, numerisanih znakom paragrafa, sa odgovorima koji se otvaraju dodirom.'],
    ],
],

'blog-desktop' => [
    'kicker' => 'Blog',
    'title'  => 'Stručni tekstovi na jednom mestu',
    'lead'   => 'Na blogu kancelarija jasnim jezikom objašnjava pravna pitanja sa kojima se klijenti najčešće susreću. Objave su razvrstane po kategorijama, po 12 na stranici. Svaka kartica prikazuje kategoriju, autora i datum, a sa strane stoje pretraga, lista kategorija i najnoviji tekstovi.',
    'alt'    => 'Lista blog objava sa pretragom i kategorijama na laptopu',
    'items'  => [
        ['Kategorija', 'Oznaka kategorije na slici svake objave.'],
        ['Autor i datum', 'Ime autora teksta i datum objavljivanja.'],
        ['Naslov i uvod', 'Naslov i kratak uvod u tekst, koji kancelarija piše posebno za karticu.'],
        ['Pretraga', 'Pretraga objava po naslovu, na jeziku koji je posetilac izabrao.'],
        ['Kategorije', 'Klik na kategoriju otvara samo njene objave, na posebnoj adresi.'],
        ['Nedavne objave', 'Tri najnovije objave sa slikom, na listi i uz svaki tekst.'],
    ],
],

'reading' => [
    'kicker' => 'Blog na telefonu',
    'title'  => 'Od pitanja do odgovora',
    'lead'   => 'Put čitaoca je kratak: od najnovijih objava na početnoj strani, preko kategorije koja ga zanima, do teksta koji se lako čita i na telefonu.',
    'steps'  => [
        ['Korak 1 · početna', 'Najnovije objave', 'Tri najnovije objave nalaze se na početnoj strani, odmah posle predstavljanja tima.', 'Najnovije blog objave na početnoj strani, na telefonu'],
        ['Korak 2 · blog', 'Pretraga i kategorije', 'Na stranici bloga posetilac pretražuje naslove ili bira kategoriju koja ga zanima.', 'Pretraga i kategorije bloga na telefonu'],
        ['Korak 3 · objava', 'Tekst prilagođen čitanju', 'Naslov objave, datum, autor i kategorija, a zatim naslovna slika i tekst.', 'Objava „Naknada štete po Evropskom izveštaju“ na telefonu'],
    ],
],

'post-desktop' => [
    'kicker' => 'Blog objava',
    'title'  => 'Dizajnirano za čitanje',
    'lead'   => 'Duži stručni tekstovi prate tipografiju sajta i ostaju pregledni: naslovi poglavlja ispisani su fontom Cinzel, tekst fontom Lora, a nazivi propisa i najvažniji pojmovi posebno su istaknuti. Sa strane su pretraga, kategorije i nedavne objave, pa čitalac lako nastavlja dalje.',
    'alt'    => 'Objava „Naknada štete po Evropskom izveštaju“ na laptopu',
    'items'  => [
        ['Naslov poglavlja', 'Svaki veći deo teksta počinje naslovom u fontu Cinzel.'],
        ['Nazivi propisa', 'Nazivi zakona ispisani su kurzivom, uz član na koji se tekst poziva.'],
        ['Podnaslov', 'Manji naslovi dele poglavlje na kraće celine.'],
        ['Numerisane liste', 'Koraci - na primer šta fotografisati na mestu nezgode - prikazani su kao numerisana lista.'],
        ['Istaknuti pojmovi', 'Najvažnije tvrdnje su podebljane kako bi ih čitalac lakše uočio pri pregledu teksta.'],
        ['Nedavne objave', 'Tri najnovije objave sa slikom, za nastavak čitanja.'],
    ],
],

'consult-mobile' => [
    'kicker' => 'Online konsultacije',
    'title'  => 'Termin za razgovor sa advokatom',
    'lead'   => 'Posetilac zakazuje online konsultaciju bez telefonskog poziva: unosi ime, e-mail adresu i broj telefona, bira datum i vreme i ukratko opisuje problem. Zakazane konsultacije kancelarija vidi u administratorskom panelu, gde može da ih pretražuje i dopisuje beleške.',
    'alt'    => 'Zakazivanje online konsultacije sa otvorenim kalendarom na telefonu',
    'items'  => [
        ['Podaci za kontakt', 'Ime, e-mail adresa i broj telefona, a ispod kalendara kratak opis problema.'],
        ['Datum i vreme', 'Polje otvara kalendar u bojama sajta.'],
        ['Samo radni dani', 'Kalendar dozvoljava izbor radnih dana, počev od narednog dana. Vikendi i prošli dani su sivi.'],
        ['Izabrani dan', 'Odabrani dan obeležen je teget bojom.'],
        ['Vreme', 'Vreme se bira u okviru termina za konsultacije, od 13 do 17 časova.'],
        ['Potvrda izbora', 'Izabrani dan i sat upisuju se u formu, a zahtev se šalje dugmetom „Zakaži termin“. Pre upisa sistem proverava da li je izabrani termin već zauzet.'],
    ],
],

'editor-desktop' => [
    'kicker' => 'Administracija',
    'title'  => 'Blog koji kancelarija uređuje sama',
    'lead'   => 'Objave se pišu u uređivaču koji tekst prikazuje u fontovima sajta. Svaka objava ima srpsku i englesku verziju, kategoriju, naslovnu sliku sa opisom i metapodatke za pretraživače. Kancelarija je iz liste objava, uz potvrdu, objavljuje ili povlači sa sajta. U istom panelu su i kategorije bloga i zakazane konsultacije.',
    'alt'    => 'Uređivač blog objave na srpskom i engleskom jeziku na laptopu',
    'items'  => [
        ['Uvod za karticu', 'Kratak tekst za karticu na blogu, sa brojačem znakova i ograničenjem od 360 znakova, posebno za srpski i engleski jezik.'],
        ['Alatke uređivača', 'Paragraf, naslov i podnaslov, podebljan tekst i kurziv, poravnanje, liste, citat i linkovi.'],
        ['Tekst na srpskom', 'Pri lepljenju teksta iz drugih programa uklanjaju se strani fontovi, veličine i boje, pa objava zadržava izgled sajta.'],
        ['Naslovi poglavlja', 'Naslov se već u uređivaču prikazuje u fontu Cinzel, kao na sajtu.'],
        ['Tekst na engleskom', 'Engleska verzija ima svoj uređivač, pa se objava prikazuje na jeziku koji je posetilac izabrao.'],
    ],
],

'panels' => [
    'kicker' => 'Iza scene',
    'title'  => 'Sadržaj i tehnička osnova',
    'cards'  => [
        ['Sadržaj sajta', 'Sajt pruža posetiocu najvažnije informacije pre prvog razgovora sa advokatom:', [
            'Početna strana sa uslugama, galerijom pravnih maksima, čestim pitanjima, timom i najnovijim objavama',
            '14 stranica o naknadi štete i posebna stranica o razvodu braka',
            'Advokatska tarifa u tabeli, uz dokument za preuzimanje u PDF formatu',
            'Kontakt stranica sa mapom i adresama kancelarija u Beogradu i Zvorniku',
            'Srpska i engleska verzija sajta i bloga',
        ]],
        ['Tehnička osnova', 'Tehnička rešenja na kojima sajt počiva:', [
            'Laravel i Vue, uz uređivač TinyMCE za blog objave',
            'Naslovna slika u WebP formatu i u više veličina učitava se prioritetno, a većina ostalih slika tek kada je potrebna',
            'Strukturirani podaci za kancelariju, putanje stranica i blog objave',
            'Mapa sajta koja automatski uključuje svaku aktivnu objavu',
            'Kontakt forma zaštićena reCAPTCHA proverom i ograničenjem broja slanja',
        ]],
    ],
],

'goal' => [
    'title' => 'Cilj projekta',
    'text'  => [
        'Cilj je bio da web sajt kancelarije sa tri decenije iskustva deluje jednako ozbiljno kao i njena praksa, te da posetiocu sa pravnim problemom brzo pokaže oblasti rada i načine za kontakt.',
        'Zato vizuelni identitet počiva na klasičnim pravnim simbolima - vagi, paragrafu, rimskim brojevima i latinskim maksimama - a sadržaj na blogu koji kancelarija sama dopunjuje i kojim na srpskom i engleskom jeziku odgovara na pitanja klijenata.',
    ],
],

'style' => [
    'kicker' => 'UI/UX dizajn',
    'title'  => 'Style guide',
    'text'   => [
        'Paleta je preuzeta iz pravne tradicije: teget kao boja ozbiljnosti, mesing kao boja pečata i tablica na vratima kancelarije, uz pergament i ton papira kao podlogu. Pozadina nosi jedva primetnu teksturu papira, a sekcije dele tanke linije i ukrasi u obliku romba.',
        'Naslovi su ispisani fontom Cinzel, nastalim po uzoru na rimske natpise, a tekst fontom Lora, čitljivim i u dužim stručnim člancima. Znak paragrafa „§“ stoji ispred natpisa sekcija i numeriše česta pitanja.',
    ],
    'colors_title' => 'Boje',
    'colors' => [
        ['Teget', 'Zaglavlje, naslovi i dugmad'],
        ['Tamni teget', 'Tamne sekcije i futer'],
        ['Mesing', 'Ukrasi, linije i pečati'],
        ['Svetli mesing', 'Akcenti na tamnoj podlozi'],
        ['Pergament', 'Podloga stranica'],
        ['Papir', 'Kartice i tekst objava'],
    ],
    'type_title'    => 'Tipografija',
    'fonts'         => [
        ['Cinzel', 'Naslovi i natpisi', 'head', [[400, 'Regular'], [500, 'Medium'], [600, 'SemiBold'], [700, 'Bold']]],
        ['Lora', 'Tekst, forme i blog objave', 'body', [[400, 'Regular'], [500, 'Medium'], [600, 'SemiBold']]],
    ],
    'weights_title' => 'Težine',
    'sizes_title'   => 'Veličine',
    'size_label'    => 'Font size %d, line height %d',
],

/* Citat klijenta: [tekst, ime i prezime, funkcija]. null = sekcija se ne prikazuje. */
'quote' => null,

],

/* ═══════════════════════════════ ENGLISH ═══════════════════════════════ */
'en' => [

'meta_title'       => 'Gotovac & Saradnici | Law firm website | VUG Digital Agency',
'meta_description' => 'A bilingual website for Gotovac & Saradnici, a Belgrade law firm: classic legal design, a blog the firm edits itself and online consultation booking.',

'hero' => [
    'kicker'    => 'Firm website · Blog · Online consultations',
    'lead'      => 'A bilingual website for Gotovac & Saradnici, a Belgrade law firm representing clients in compensation claims and other areas of law since 1996. Classic legal aesthetics - navy, brass and Roman numerals - meet a blog the firm edits itself and online consultation booking.',
    'alt'       => 'The Gotovac & Saradnici law firm website on a laptop and a phone',
    'delivered' => ['UI/UX design', 'Firm website', 'Blog', 'Online consultations', 'Administration', 'Responsive design'],
],

'overview' => [
    'logo_alt' => 'Gotovac & Saradnici logo',
    'text' => [
        'Since 1996, the Belgrade law firm Gotovac & Saradnici has represented individuals and companies, primarily in compensation claims after road traffic accidents and workplace injuries, as well as in commercial law, the law of obligations, criminal and family law. With an office in Zvornik as well, it serves clients in Serbia and Republika Srpska.',
        'We built a website that reflects the firm\'s long tradition and professionalism. Headings are set in Cinzel and body text in Lora, while navy, brass and a paper-textured background give the site the look of a legal publication. Every area of law has its own place, and the home page guides visitors from the first impression to getting in touch.',
        'The blog is an important part of the site: the firm publishes its own expert articles in Serbian and English, organised by category, answering the questions clients ask most often. Visitors can also book an online consultation at a time that suits them, with every request arriving in the admin panel.',
    ],
    'note' => 'The posts “Debt Collection”, “Compensation for Damages under the European Accident Statement” and “Injury at work” are real posts from the website. The other posts, booked consultations and form data in the screenshots are for demonstration only.',
],

'home-desktop' => [
    'kicker' => 'Home page',
    'title'  => 'A first impression that builds trust',
    'lead'   => 'From the opening screen, the home page presents the firm, its tradition and its areas of practice. A statue of Lady Justice, a seal with scales and the firm\'s name in classic lettering show straight away that this is a serious law firm, while two buttons lead to contact details or an overview of services.',
    'alt'    => 'The first screen of the Gotovac & Saradnici home page on a laptop',
    'items'  => [
        ['Navigation header', 'The firm\'s logo, name and founding year. The menu stays at the top of the screen while scrolling, with the areas of law in a drop-down list.'],
        ['Firm name', 'Set in Cinzel with a brass-coloured “&”, above a short description of the firm\'s work.'],
        ['Two calls to action', 'Buttons for contact and an overview of services sit directly below the description of the firm.'],
        ['The firm in figures', 'Figures for satisfied clients, completed cases and years in practice, set on panels in the site\'s colours.'],
        ['Language and online consultations', 'A choice between Serbian and English alongside a button for booking an online consultation, placed in the desktop header.'],
        ['Google reviews', 'The firm\'s rating links directly to its Google reviews, where visitors can read about clients\' experiences.'],
    ],
],

'services-desktop' => [
    'kicker' => 'Areas of law',
    'title'  => 'Services arranged like chapters',
    'lead'   => 'The practice areas are numbered with Roman numerals, like chapters in a legal compendium. Compensation for road traffic accidents, the firm\'s main area of practice, takes the largest panel and leads to 14 dedicated pages, while the remaining areas of law appear as cards listing services.',
    'alt'    => 'Areas of law on the Gotovac & Saradnici home page on a laptop',
    'items'  => [
        ['Main practice area', 'Road traffic accident lawyer, highlighted in a prominent dark panel with the Roman numeral I.'],
        ['Compensation pages', '14 pages on compensation claims in total, covering topics from the European Accident Statement and comprehensive motor insurance claims to workplace injuries and flight delays.'],
        ['Other areas of law', 'The law of obligations, criminal, family and insurance law, each marked with its own icon and Roman numeral.'],
        ['Commercial law', 'A list of services for businesses, from contracts and securing claims to representing foreign companies.'],
        ['Book a consultation', 'Four practice area cards end with an invitation to book a consultation, while the family law card links to a dedicated page on divorce.'],
    ],
],

'maxims-desktop' => [
    'kicker' => 'Legal maxims',
    'title'  => 'Legal history as a gallery',
    'lead'   => 'A memorable section of the website: six Latin legal maxims, each paired with a work of art from the history of law, from Justinian to Cicero. The maxims cycle on their own, and visitors can pause them or select the one they wish to read.',
    'alt'    => 'The gallery of Latin legal maxims with Justinian\'s mosaic on a laptop',
    'items'  => [
        ['Artwork in an arch', 'Each maxim\'s artwork sits inside an arch with a double brass frame, while a blurred version of the same image fills the section background.'],
        ['Maxim thumbnails', 'Six thumbnails for selecting a maxim. The ring around the active thumbnail fills while it is displayed, showing when the next one will appear.'],
        ['The Latin maxim', 'Set in large Cinzel lettering, with the maxim\'s Roman numeral in the background.'],
        ['Origin of the maxim', 'A brief note on the maxim\'s origin and, for some, the legal principle it expresses.'],
        ['Arrows and pause', 'Controls for manual browsing and pausing. When animations are turned off in a visitor\'s device settings, the maxims do not cycle on their own.'],
    ],
],

'team-desktop' => [
    'kicker' => 'The team',
    'title'  => 'Names like those on the office door',
    'lead'   => 'Team members are presented on brass and navy nameplates, like those on the door of a law firm. On wider screens, classical columns frame the section, while on a phone the nameplates are arranged in two columns.',
    'alt'    => 'The team section with Ionic columns on a laptop and nameplates in two columns on a phone',
    'items'  => [
        ['Ionic columns', 'On wider screens, a drawing of an Ionic column in thin brass lines frames each side of the section, like an architect\'s sketch. It is not shown on smaller screens.'],
        ['Two groups', 'Team members are grouped by whether they work in Serbia or Republika Srpska, and each group\'s heading is flanked by thin brass lines.'],
        ['Brass nameplates', 'Most team members have a brass nameplate, with the name in classical lettering and the title below it.'],
        ['Navy nameplates', 'Trainee lawyers and the office manager stand out on navy nameplates with a fine inner border.'],
        ['Nameplate layout', 'On a phone, the nameplates form two columns, with longer names and titles wrapping onto a new line where needed.'],
    ],
],

'mobile' => [
    'kicker' => 'On a phone',
    'title'  => 'The same impression on smaller screens',
    'lead'   => 'The website adapts to phones without losing its character: the menu opens from the right, the areas of law are listed one below the other, and the maxims gallery and FAQs remain easy to follow.',
    'shots'  => [
        ['The website menu on a phone', 'Menu', 'The site\'s pages, the areas of law in a drop-down list, the language choice and a button for calling the firm.'],
        ['Areas of law on a phone', 'Services', 'The panel for road traffic accidents and cards for the other areas of law, one below the other.'],
        ['The gallery of Latin legal maxims with Justinian\'s mosaic on a phone', 'Maxims', 'Visitors can select any of the six Latin maxims using the thumbnails or arrows and pause the slideshow.'],
        ['FAQs on a phone', 'FAQs', 'Eight frequently asked questions, numbered with the section sign, with answers that open with a tap.'],
    ],
],

'blog-desktop' => [
    'kicker' => 'Blog',
    'title'  => 'Expert articles in one place',
    'lead'   => 'On the blog, the firm explains common legal issues in plain language. Posts are sorted into categories, 12 to a page. Each card shows the category, author and publication date, and the sidebar holds a search box, a list of categories and the latest posts.',
    'alt'    => 'The list of blog posts with search and categories on a laptop',
    'items'  => [
        ['Category label', 'A category label on the image of each post.'],
        ['Author and date', 'Who wrote the article and when it was published.'],
        ['Title and introduction', 'The article title and a short introduction written by the firm specifically for the card.'],
        ['Title search', 'Search posts by title in the language the visitor has chosen.'],
        ['Category filter', 'Clicking a category shows only its posts, at a separate web address.'],
        ['Recent posts', 'The three latest posts with an image, shown on the blog page and alongside every article.'],
    ],
],

'reading' => [
    'kicker' => 'The blog on a phone',
    'title'  => 'From question to answer',
    'lead'   => 'The path for readers is short: from the latest posts on the home page, through the relevant category, to an article that reads comfortably on a phone as well.',
    'steps'  => [
        ['Step 1 · home page', 'Latest posts', 'The three latest posts appear on the home page, right after the team section.', 'The latest blog posts on the home page, on a phone'],
        ['Step 2 · blog', 'Search and categories', 'On the blog page, visitors search titles or select the category they are interested in.', 'Blog search and categories on a phone'],
        ['Step 3 · post', 'Text made for reading', 'The post title, date, author and category appear first, followed by the cover image and the article.', 'The post “Compensation for Damages under the European Accident Statement” on a phone'],
    ],
],

'post-desktop' => [
    'kicker' => 'Blog post',
    'title'  => 'Designed for reading',
    'lead'   => 'Longer expert articles remain easy to read because they follow the website\'s typography: chapter headings are set in Cinzel, body text in Lora, and the names of regulations and key terms are highlighted. Search, categories and recent posts sit alongside the text so readers can continue exploring.',
    'alt'    => 'The post “Compensation for Damages under the European Accident Statement” on a laptop',
    'items'  => [
        ['Chapter heading', 'Every major part of the text begins with a heading in Cinzel.'],
        ['Names of regulations', 'The names of laws appear in italics alongside the specific article the text refers to.'],
        ['Section subheading', 'Smaller headings divide each chapter into shorter sections.'],
        ['Numbered lists', 'Practical steps, such as what to photograph at the scene of an accident, are set out as a numbered list.'],
        ['Key terms', 'Important statements are set in bold so readers notice them even when skimming the article.'],
        ['Recent posts', 'The three latest posts with an image, for further reading.'],
    ],
],

'consult-mobile' => [
    'kicker' => 'Online consultations',
    'title'  => 'An appointment with a lawyer',
    'lead'   => 'Visitors book an online consultation without making a phone call: they enter their name, email address and phone number, choose a date and time and briefly describe the issue. The firm sees booked consultations in the admin panel, where it can search them and add notes.',
    'alt'    => 'Booking an online consultation with the calendar open on a phone',
    'items'  => [
        ['Contact details', 'Name, email address and phone number, with a brief description of the issue below the calendar.'],
        ['Date and time', 'Selecting the field opens a calendar styled in the website\'s colours.'],
        ['Working days only', 'In the calendar, only working days from the following day onwards can be selected, and weekends and past days are greyed out.'],
        ['Selected day', 'The selected day is highlighted in navy.'],
        ['Time slot', 'Visitors choose a time within consultation hours, between 1 pm and 5 pm.'],
        ['Confirming the choice', 'The chosen date and time are entered into the form, and the “Schedule an appointment” button submits the request. Before saving, the system checks whether that slot is already booked.'],
    ],
],

'editor-desktop' => [
    'kicker' => 'Administration',
    'title'  => 'A blog the firm edits itself',
    'lead'   => 'Posts are written in an editor that previews text in the website\'s typefaces. Each post has a Serbian and an English version, a category, a cover image with a description and search engine metadata, and can be published or taken down from the post list after confirmation. The same panel also holds blog categories and booked consultations.',
    'alt'    => 'The blog post editor in Serbian and English on a laptop',
    'items'  => [
        ['Card introduction', 'A short introduction for the blog card, entered separately in Serbian and English, with a character counter and a limit of 360 characters.'],
        ['Editor tools', 'Paragraph, heading and subheading, bold and italics, alignment, lists, quotes and links.'],
        ['Text in Serbian', 'When text is pasted from other programs, its original fonts, sizes and colours are removed, so posts keep the look of the website.'],
        ['Chapter headings', 'Headings appear in Cinzel inside the editor, just as they do on the website.'],
        ['Text in English', 'The English version has its own editor field, so each post is shown in the language the visitor has chosen.'],
    ],
],

'panels' => [
    'kicker' => 'Behind the scenes',
    'title'  => 'Content and technical foundation',
    'cards'  => [
        ['Website content', 'The website brings together the information visitors need before their first conversation with a lawyer:', [
            'A home page with services, a gallery of legal maxims, FAQs, the team and the latest posts',
            '14 pages on compensation claims and a dedicated page on divorce',
            'The lawyers\' fee schedule in a table, with a PDF document to download',
            'A contact page with a map and the addresses of the offices in Belgrade and Zvornik',
            'Serbian and English versions of the website and the blog',
        ]],
        ['Technical foundation', 'The technical solutions the website is built on:', [
            'Laravel and Vue, with the TinyMCE editor for blog posts',
            'The hero image is prioritised and served in WebP format at several sizes, while most other images load only when needed',
            'Structured data for the firm, page breadcrumbs and blog posts',
            'A sitemap that automatically includes every active post',
            'A contact form protected by reCAPTCHA and a limit on the number of submissions',
        ]],
    ],
],

'goal' => [
    'title' => 'Project goal',
    'text'  => [
        'The goal was to create a website that reflects the professionalism of a firm with three decades of experience, while quickly showing visitors with a legal issue what the firm handles and how to get in touch.',
        'That is why the visual identity draws on classic legal symbols - scales, the section sign, Roman numerals and Latin maxims - while the content centres on the blog, which the firm manages independently to answer clients\' questions in Serbian and English.',
    ],
],

'style' => [
    'kicker' => 'UI/UX design',
    'title'  => 'Style guide',
    'text'   => [
        'The palette is drawn from legal tradition: navy for seriousness, brass for seals and office door nameplates, and parchment and paper for the backdrop. A faint paper texture runs across the background, with sections separated by thin lines and diamond-shaped ornaments.',
        'Headings are set in Cinzel, a typeface modelled on Roman inscriptions, and body text in Lora for comfortable reading even in longer expert articles. The section sign “§” precedes section labels and numbers the FAQs.',
    ],
    'colors_title' => 'Colours',
    'colors' => [
        ['Navy', 'Header, headings and buttons'],
        ['Dark navy', 'Dark sections and footer'],
        ['Brass', 'Ornaments, lines and seals'],
        ['Light brass', 'Accents on dark backgrounds'],
        ['Parchment', 'Page background'],
        ['Paper', 'Cards and post text'],
    ],
    'type_title'    => 'Typography',
    'fonts'         => [
        ['Cinzel', 'Headings and labels', 'head', [[400, 'Regular'], [500, 'Medium'], [600, 'SemiBold'], [700, 'Bold']]],
        ['Lora', 'Text, forms and blog posts', 'body', [[400, 'Regular'], [500, 'Medium'], [600, 'SemiBold']]],
    ],
    'weights_title' => 'Weights',
    'sizes_title'   => 'Sizes',
    'size_label'    => 'Font size %d, line height %d',
],

/* Client quote: [text, full name, role]. null = the section is not shown. */
'quote' => null,

],

];
