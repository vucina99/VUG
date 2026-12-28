<?php
/**
 * VUG - case study Fit Sport (šablon 'case', partials/project-case.php).
 * Dodato 2026-12-16 po uzoru na VašTrener: stranica je u bojama i fontovima
 * brenda Fit Sport (css/case-fitsport.css: narandžasta #F47920, teget-zelena
 * #183642, Michroma + Archivo), ne u VUG paleti - VUG su samo meni, futer i
 * završna traka za kontakt.
 *
 * Strukturiran sadržaj (kao php/cases/vastrener.php), ne UI copy - zato nije u
 * lang/*.php. Ključevi u 'sr' i 'en' MORAJU biti identični. Opis polja
 * ('sections', tipovi a/b/c, pozadine) je u php/cases/vastrener.php.
 * Kod tipova a/b je broj stavke = broj bele tačke na slici.
 *
 * Slike: img/projects/fitsport/<naziv>.webp (2x) + <naziv>-1x.webp (pola).
 * Nema izvornih PNG-ova od klijenta: makete su napravljene iz snimaka ekrana
 * živog sajta fitsport.co.rs (2026-12-16) i lokalno pokrenutog admin panela
 * (kod iz C:\wamp64\www\FitSport). Podaci u admin snimcima (žalbe, imena,
 * e-pošta) su IZMIŠLJENI demo podaci iz kopije baze - nema pravih članova.
 * Tri vesti u editoru su prave javne vesti sa sajta.
 *
 * Činjenice su proverene u kodu (composer.json, package.json, routes, enums,
 * resources/content) i na živom sajtu. PROVERITI SA KLIJENTOM PRE OBJAVE:
 *   - stack (Laravel 13, Vue 3 + Inertia, TypeScript, Bootstrap 5, Vite, MySQL);
 *   - brojke u 'stats' (izvedene iz projekta, ne iz poslovnih podataka);
 *   - 'quote' je null dok klijent ne da pravi citat.
 */
return [

'sections' => [
    ['id' => 'overview',          'type' => 'overview', 'bg' => 'light'],
    ['id' => 'pricing-desktop',   'type' => 'b', 'img' => '03-cenovnik-desktop'],
    ['id' => 'locations-mobile',  'type' => 'a', 'img' => '04-lokacije-mobilni', 'bg' => 'white'],
    ['id' => 'schedule-desktop',  'type' => 'b', 'img' => '05-raspored-desktop', 'bg' => 'grey'],
    ['id' => 'location-desktop',  'type' => 'b', 'img' => '06-lokacija-desktop'],
    ['id' => 'one-pass',          'type' => 'c', 'bg' => 'white', 'imgs' => ['07-one-pass-1', '07-one-pass-2', '07-one-pass-3', '07-one-pass-4']],
    ['id' => 'admin-news',        'type' => 'b', 'img' => '09-admin-vesti', 'bg' => 'grey'],
    ['id' => 'admin-inbox',       'type' => 'b', 'img' => '08-admin-zalbe'],
    ['id' => 'panels',            'type' => 'panels', 'bg' => 'deep'],
    ['id' => 'goal',              'type' => 'goal',   'bg' => 'light'],
    ['id' => 'stats',             'type' => 'stats',  'bg' => 'white'],
    ['id' => 'style',             'type' => 'style',  'bg' => 'light'],
    ['id' => 'quote',             'type' => 'quote',  'bg' => 'deep'],
],

'hero_img'  => '01-hero-mockup',
'logo_img'  => 'logo-fitsport',
'stack'     => ['Laravel', 'Vue', 'Inertia.js', 'TypeScript', 'Bootstrap', 'Vite', 'MySQL'],
'instagram' => 'fitsport.pancevo', // nalog klijenta; u herou stoji pored linka ka sajtu

// Fontovi sa prvog ekrana (projekat.php ih preload-uje): naslov Michroma, tekst Archivo.
'preload_fonts' => ['michroma-latin', 'archivo-latin', 'archivo-latin-ext'], // naslov „Fit Sport“ je latin; uvod ima č/ć/š (latin-ext)

/* Brojke: vrednost u HTML-u je konačna (pravilo za .counter iz CLAUDE.md). */
'stats' => [
    ['v' => 3, 'suf' => ''],
    ['v' => 1, 'suf' => ''],
    ['v' => 2, 'suf' => ''],
    ['v' => 3, 'suf' => ''],
],

/* Style guide: boje brenda Fit Sport (resources/css/tokens.css u projektu klijenta). */
'colors' => ['#F47920', '#F15A29', '#183642', '#0B1B22', '#13262E', '#FFFFFF'],
'type_sizes' => [[48, 56], [36, 44], [28, 36], [22, 30], [18, 26], [14, 20]],

/* ═══════════════════════════════ SRPSKI ═══════════════════════════════ */
'sr' => [

'meta_title'       => 'Fit Sport | Sajt za lanac teretana | VUG Digital Agency',
'meta_description' => 'Kako smo dizajnirali i razvili sajt za Fit Sport, lanac od tri teretane u Pančevu: One Pass, cenovnik, raspored, stranice lokacija i admin panel.',

'hero' => [
    'kicker'    => 'Sajt · One Pass · Admin panel',
    'lead'      => 'Fit Sport je lanac od tri teretane u Pančevu: Big Fashion, Centar i Misa. Novi sajt predstavlja sve tri teretane kao jedan sistem, jasno objašnjava članarinu Fit Sport One Pass koja važi na svim lokacijama i vodi posetioca do probnog treninga, a tim Fit Sporta kroz sopstveni admin panel samostalno objavljuje novosti i prati poruke, žalbe i sugestije članova.',
    'alt'       => 'Fit Sport sajt prikazan na laptopu i telefonu',
    'delivered' => ['UI/UX dizajn', 'Sajt na srpskom i engleskom', 'Responzivni dizajn', 'Admin panel', 'Novosti i newsletter', 'Tehnički SEO'],
],

'overview' => [
    'logo_alt' => 'Fit Sport logo',
    'text' => [
        'Fit Sport je deo Pančeva već 14 godina. Teretana Octagon u centru grada postala je Fit Sport Centar, a na Misi se uskoro otvara treća teretana, pa je lanac dobio novu ponudu koju je trebalo predstaviti jednostavno: jednu članarinu koja važi u svim teretanama, uz grupne programe i raspored koji se razlikuju po lokacijama.',
        'Sajt smo dizajnirali i razvili od početka, u bojama i tipografiji brenda Fit Sport. Svaka teretana ima svoju stranicu sa opisom prostora, opremom, radnim vremenom, galerijom i kontaktom, a cenovnik, raspored i One Pass ih povezuju u jednu celinu. Posetilac za nekoliko klikova saznaje gde može da trenira, koliko to košta i kako da počne.',
        'Sajt je u potpunosti dostupan na srpskom i engleskom jeziku, sa zasebnim adresama stranica za svaki jezik, i jednako dobro radi na telefonu i na računaru. Sajt jasno objašnjava i ulogu aplikacije GoFitness, preko koje se automatski plaćaju mesečne rate za ugovore na 6 i 12 meseci, a QR kodom ulazi u teretanu.',
        'Iza sajta je sopstveni admin panel u kom tim Fit Sporta objavljuje novosti na oba jezika, prati poruke sa kontakt forme i vodi žalbe i sugestije članova od prijema do rešenja, uz tri korisničke uloge: administrator, urednik i recepcija.',
    ],
],

'pricing-desktop' => [
    'kicker' => 'Cenovnik',
    'title'  => 'Sve cene na jednom mestu',
    'lead'   => 'Cenovnik objedinjuje sve pakete Fit Sport One Pass, studentsku članarinu, dnevni trening i grupne programe, uz jasnu razliku između mesečne cene i ukupne obaveze.',
    'alt'    => 'Cenovnik Fit Sport sa paketima One Pass na laptopu',
    'items'  => [
        ['Izbor teretane', 'Izborom teretane (Big Fashion, Centar ili Misa) prikazuju se cene i napomene za tu lokaciju.'],
        ['Kako radi One Pass', 'Link u zaglavlju paketa vodi na stranicu koja korak po korak objašnjava članarinu.'],
        ['Mesečna cena', 'Cena je istaknuta krupno i uvek uz jedinicu, a najtraženiji paket nosi posebnu oznaku.'],
        ['Ukupna obaveza', 'Uz svaki paket stoje broj mesečnih uplata i ukupan iznos, pa je cela obaveza vidljiva odmah.'],
        ['Probni trening', 'Dugme za zakazivanje probnog treninga stoji odmah uz cene, kao prirodan sledeći korak.'],
        ['Godišnja uplata', 'Uplata cele godine unapred prikazana je kao zasebna opcija, uz jasno istaknut iznos za celu godinu.'],
    ],
],

'locations-mobile' => [
    'kicker' => 'Početna strana na telefonu',
    'title'  => 'Tri teretane, jedan pogled',
    'lead'   => 'Odmah ispod uvoda posetilac bira teretanu. Svaka kartica na dohvat ruke daje adresu, telefon i link ka stranici teretane.',
    'alt'    => 'Kartice teretana Big Fashion i Centar na početnoj strani, na telefonu',
    'items'  => [
        ['Meni', 'Jedno dugme otvara bočni meni sa svim stranicama sajta.'],
        ['Kartica teretane', 'Naziv i kratak opis koji pokazuje po čemu se teretana izdvaja.'],
        ['Adresa', 'Adresa otvara lokaciju u Google mapama, u novom tabu.'],
        ['Poziv', 'Broj telefona je dugme: jedan dodir pokreće poziv baš te teretane.'],
        ['Pogledaj lokaciju', 'Vodi na stranicu teretane sa cenama, rasporedom, galerijom i kontaktom.'],
    ],
],

'schedule-desktop' => [
    'kicker' => 'Raspored',
    'title'  => 'Raspored grupnih treninga',
    'lead'   => 'Svi nedeljni termini na jednoj stranici, sa filterima koji izbor sužavaju na lokaciju, program ili trenera. Izabrani filteri ostaju u adresi stranice, pa se filtriran raspored može podeliti linkom.',
    'alt'    => 'Nedeljni raspored grupnih treninga sa filterima na laptopu',
    'items'  => [
        ['Lokacija', 'Sve lokacije ili samo jedna od tri teretane.'],
        ['Program', 'HIIT, Tae Bo, Hatha Yoga ili Workout Yoga.'],
        ['Trener', 'Samo termini koje vodi izabrani trener.'],
        ['Nedeljni ritam', 'Termini se ponavljaju iz nedelje u nedelju, što je naglašeno odmah iznad kalendara.'],
        ['Danas', 'Tekući dan je istaknut tamnom bojom i oznakom „Danas“.'],
        ['Termin', 'Svaki termin prikazuje vreme, program, lokaciju i trenera.'],
    ],
],

'location-desktop' => [
    'kicker' => 'Stranica teretane',
    'title'  => 'Svaka teretana ima svoju stranicu',
    'lead'   => 'Big Fashion, Centar i Misa imaju zasebne stranice sa opisom prostora, opremom, cenama, rasporedom, galerijom i kontaktom te lokacije, a svaka je povezana sa zasebnim Google Business profilom teretane.',
    'alt'    => 'Stranica teretane Big Fashion na laptopu',
    'items'  => [
        ['Putanja', 'Početna, Lokacije, Big Fashion. Putanja je pretraživačima dostupna i kroz strukturirane podatke.'],
        ['Naziv i opis', 'Kvadratura, oprema, radno vreme i parking, sažeti u nekoliko rečenica.'],
        ['Dve akcije', 'Slanje poruke i poziv na broj telefona upravo te teretane.'],
        ['Navigacija kroz stranicu', 'Brz prelaz na delove stranice: o teretani, cene, raspored, galerija i kontakt.'],
        ['Zaglavlje', 'Zakazivanje probnog treninga, izbor jezika i meni, dostupni na svakoj stranici.'],
        ['Osnovni podaci', 'Adresa, radno vreme, telefon i e-mail na jednom mestu.'],
    ],
],

'one-pass' => [
    'kicker' => 'Fit Sport One Pass',
    'title'  => 'Sve o One Pass članarini',
    'lead'   => 'Za članarinu One Pass osmislili smo zasebnu stranicu koja pre upisa objašnjava ključne uslove kroz tekst i grafikone: koliko košta, kako se plaća, kako se ulazi u teretanu i šta ako je potrebna pauza.',
    'shots'  => [
        ['One Pass stranica, uvod na telefonu', 'Jedna članarina', 'Ponuda u jednoj rečenici: jedna članarina za sve tri teretane, na 1, 6 ili 12 meseci, uz do 40% nižu mesečnu cenu na godišnjem paketu.'],
        ['Koraci One Pass članarine na telefonu', 'Četiri koraka', 'Za ugovore na 6 i 12 meseci put do prvog treninga ima četiri koraka: program i trajanje, ugovor, povezivanje kartice u aplikaciji i QR kod na ulazu.'],
        ['Aplikacija GoFitness na One Pass stranici, na telefonu', 'Aplikacija GoFitness', 'GoFitness automatski naplaćuje mesečne rate ugovora na 6 i 12 meseci, a QR kod iz aplikacije otvara pametnu kapiju na ulazu.'],
        ['Grafikon produžetka ugovora za dane pauze, na telefonu', 'Zamrzavanje', 'Pauza je moguća do mesec dana uz godišnji i do dve nedelje uz polugodišnji ugovor, a grafikon pokazuje kako se ugovor produžava za tačan broj dana pauze.'],
    ],
],

'admin-news' => [
    'kicker' => 'Admin panel',
    'title'  => 'Novosti na dva jezika',
    'lead'   => 'Tim Fit Sporta samostalno objavljuje novosti. Srpska i engleska verzija uređuju se jedna pored druge, a vest ne može biti objavljena dok engleski prevod nije odobren.',
    'alt'    => 'Uređivanje vesti na srpskom i engleskom u admin panelu',
    'items'  => [
        ['Dva jezika', 'Naslov, kratak opis i tekst na srpskom i engleskom, u dve kolone.'],
        ['Adresa vesti', 'Zasebna adresa (slug) za svaki jezik, sa dugmetom koje je predlaže iz naslova.'],
        ['Uređivač teksta', 'Osnovno formatiranje: podebljano, kurziv, podnaslovi, liste, citat i link.'],
        ['Status', 'Nacrt, zakazano ili objavljeno. Kada vest prvi put postane javna, pretplatnici newslettera dobijaju obaveštenje.'],
        ['Datum objave', 'Objava se zakazuje unapred, po beogradskom vremenu.'],
        ['Indeksiranje', 'Urednik za svaku vest određuje da li je pretraživači mogu indeksirati, pa kratka obaveštenja mogu ostati van pretrage.'],
        ['Naslovna slika', 'Slika se otprema jednom, a sistem sam pravi optimizovane WebP verzije za sajt.'],
    ],
],

'admin-inbox' => [
    'kicker' => 'Prijemno sanduče',
    'title'  => 'Praćenje žalbi i sugestija',
    'lead'   => 'Svaka poslata žalba, sugestija ili pohvala evidentira se pod jedinstvenim brojem i prati kroz definisane faze obrade do konačnog rešenja, čime Fit Sport tim u svakom trenutku ima jasan uvid u predmete koji čekaju odgovor.',
    'alt'    => 'Lista žalbi i sugestija sa filterima u admin panelu',
    'items'  => [
        ['Brojač u meniju', 'Poruke i žalbe prikazuju broj novih stavki direktno u bočnom meniju.'],
        ['Pregled po statusu', 'Novo, u obradi, rešeno i zatvoreno, na prvi pogled.'],
        ['Pretraga i filteri', 'Pretraga po broju, e-pošti ili temi, uz filtere za status, vrstu, prioritet i lokaciju.'],
        ['Broj prijave', 'Jedinstven broj otvara detalje prijave, uz interne beleške tima.'],
        ['Status i prioritet', 'Status i prioritet (nizak, normalan, visok) označeni su bojom, vidljivi bez otvaranja prijave.'],
        ['Zaduženje i vreme prijema', 'Prijava se dodeljuje članu tima, uz evidentiran datum i vreme prijema.'],
    ],
],

'panels' => [
    'kicker' => 'Iza scene',
    'title'  => 'Admin panel i tehnička osnova',
    'cards'  => [
        ['Admin panel', 'Sopstveni sistem za upravljanje sadržajem, napravljen prema svakodnevnom radu tima Fit Sporta:', [
            'kontrolna tabla sa novim porukama, žalbama i nacrtima vesti',
            'novosti na srpskom i engleskom, sa zakazivanjem objave',
            'opciona izrada nacrta engleskog prevoda pomoću veštačke inteligencije, uz obaveznu uredničku proveru',
            'newsletter sa potvrdom prijave i odjavom jednim klikom',
            'tri korisničke uloge: administrator, urednik i recepcija',
        ]],
        ['Tehnička osnova', 'Sajt je napravljen da bude brz, pristupačan i razumljiv pretraživačima:', [
            'renderovanje na serveru, pa je sadržaj odmah dostupan posetiocima i Google-u',
            'zasebne adrese stranica i hreflang oznake za srpski i engleski',
            'strukturirani podaci za teretane, radno vreme i novosti',
            'analitički i marketinški kolačići tek uz pristanak posetioca',
            'preusmerenja sa starog sajta, kako postojeći linkovi ne bi vodili na praznu stranicu',
            'automatski testovi, uključujući proveru pristupačnosti',
        ]],
    ],
],

'goal' => [
    'title' => 'Cilj projekta',
    'text'  => [
        'Glavni izazov bio je da tri teretane različitih kapaciteta i programa povežemo u jedan brend i jedno digitalno iskustvo, a da ponuda svake lokacije ostane jasna i laka za poređenje. Posetilac treba odmah da razume da jednom članarinom trenira tamo gde mu tog dana najviše odgovara.',
        'Posetiocima smo obezbedili jasan put od prvog utiska do probnog treninga: lokacije, cene, raspored i odgovori na najčešća pitanja dostupni su u nekoliko klikova, na telefonu jednako kao na računaru.',
        'Timu Fit Sporta smo dali alat koji pojednostavljuje svakodnevni rad: novosti se objavljuju bez programera, a poruke, žalbe i sugestije članova imaju jasan tok od prijema do rešenja.',
    ],
],

'stats' => [
    'title'  => 'Fit Sport u brojkama',
    'labels' => ['teretane u jednom sistemu', 'članarina za sve lokacije', 'jezika sajta', 'korisničke uloge u admin panelu'],
],

'style' => [
    'kicker' => 'UI/UX dizajn',
    'title'  => 'Style guide',
    'text'   => [
        'Vizuelni jezik prati identitet brenda Fit Sport. Tamna teget-zelena daje ozbiljnost i kontrast, a narandžasti gradijent iz logotipa usmerava pogled ka glavnim akcijama, od zakazivanja probnog treninga do One Pass ponude. Uvodne sekcije su tamne i energične, dok su cene, raspored i forme na svetloj podlozi zbog čitljivosti.',
        'Širok, tehnički font Michroma nosi naslove i daje sajtu prepoznatljiv sportski karakter, a varijabilni Archivo je zadužen za tekst i interfejs. Komponente su dosledne kroz ceo sajt: kartice teretana, narandžasta linija kao oznaka sekcije, oznake programa i krupne cene uvek prikazane sa jedinicom.',
    ],
    'colors_title' => 'Boje',
    'colors' => [
        ['Narandžasta', 'Glavna boja i akcije'],
        ['Tamnonarandžasta', 'Kraj gradijenta'],
        ['Teget-zelena', 'Glavna tamna boja'],
        ['Tamna površina', 'Uvodne sekcije i futer'],
        ['Tekst', 'Osnovni tekst'],
        ['Bela', 'Pozadine'],
    ],
    'type_title'    => 'Tipografija',
    'fonts'         => [
        ['Michroma', 'Naslovi', 'head', [[400, 'Regular']]],
        ['Archivo', 'Tekst i interfejs', 'body', [[400, 'Regular'], [500, 'Medium'], [600, 'SemiBold'], [700, 'Bold']]],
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

'meta_title'       => 'Fit Sport | Gym chain website | VUG Digital Agency',
'meta_description' => 'How we designed and built the website for Fit Sport, a chain of three gyms in Pančevo: One Pass, pricing, timetable, gym pages and an admin panel.',

'hero' => [
    'kicker'    => 'Website · One Pass · Admin panel',
    'lead'      => 'Fit Sport is a chain of three gyms in Pančevo: Big Fashion, Centar and Misa. The new website presents all three gyms as one system, clearly explains the Fit Sport One Pass membership that is valid at every location and guides visitors towards a trial session, while the Fit Sport team uses its own admin panel to publish news and keep track of members\' messages, complaints and suggestions.',
    'alt'       => 'The Fit Sport website shown on a laptop and a phone',
    'delivered' => ['UI/UX design', 'Website in Serbian and English', 'Responsive design', 'Admin panel', 'News and newsletter', 'Technical SEO'],
],

'overview' => [
    'logo_alt' => 'Fit Sport logo',
    'text' => [
        'Fit Sport has been part of Pančevo for 14 years. The Octagon gym in the town centre has become Fit Sport Centar and a third gym is due to open soon in Misa, giving the chain a new offer that needed to be presented simply: one membership valid at every gym, with group programmes and timetables that differ from location to location.',
        'We designed and built the website from scratch, in the Fit Sport brand colours and typography. Each gym has its own page covering the space, equipment, opening hours, gallery and contact details, while the pricing, timetable and One Pass pages tie them together into a single whole. In just a few clicks, visitors find out where they can train, how much it costs and how to get started.',
        'The website is fully available in Serbian and English, with separate page addresses for each language, and works equally well on phones and computers. The website also clearly explains the role of the GoFitness app, which handles automatic monthly payments on six- and twelve-month plans and QR code entry to the gym.',
        'Behind the website is a custom admin panel where the Fit Sport team publishes news in both languages, keeps track of contact form messages and handles members\' complaints and suggestions from receipt to resolution, with three user roles: administrator, editor and reception.',
    ],
],

'pricing-desktop' => [
    'kicker' => 'Pricing',
    'title'  => 'Every price in one place',
    'lead'   => 'The price list brings together every Fit Sport One Pass plan, the student membership, the day pass and group programmes, with a clear distinction between the monthly price and the total commitment.',
    'alt'    => 'The Fit Sport price list with One Pass plans on a laptop',
    'items'  => [
        ['Choose a gym', 'Selecting a gym (Big Fashion, Centar or Misa) displays the prices and notes for that location.'],
        ['How One Pass works', 'A link in the plans header leads to a page that explains the membership step by step.'],
        ['Monthly price', 'Prices are displayed prominently and always with their unit, and the most popular plan carries its own label.'],
        ['Total commitment', 'Each plan lists the number of monthly payments and the total amount, so the full commitment is clear at a glance.'],
        ['Trial session', 'The button for booking a trial session sits right next to the prices, as the natural next step.'],
        ['Annual payment', 'Paying for the whole year upfront is shown as a separate option, with the full annual price clearly displayed.'],
    ],
],

'locations-mobile' => [
    'kicker' => 'Home page on a phone',
    'title'  => 'Three gyms at a glance',
    'lead'   => 'Right below the introduction, visitors choose a gym. Each card puts the address, phone number and a link to the gym page within easy reach.',
    'alt'    => 'Big Fashion and Centar gym cards on the home page, on a phone',
    'items'  => [
        ['Menu', 'A single button opens a side menu with every page of the website.'],
        ['Gym card', 'The name and a short description showing what makes the gym stand out.'],
        ['Address', 'The address opens the location in Google Maps, in a new tab.'],
        ['Call', 'The phone number is a button: one tap calls that particular gym.'],
        ['View location', 'Leads to the gym page with prices, timetable, gallery and contact details.'],
    ],
],

'schedule-desktop' => [
    'kicker' => 'Timetable',
    'title'  => 'Group class timetable',
    'lead'   => 'Every weekly class on a single page, with filters that narrow the choice down by location, programme or trainer. The selected filters stay in the page address, so a filtered timetable can be shared with a link.',
    'alt'    => 'The weekly group class timetable with filters on a laptop',
    'items'  => [
        ['Location', 'All locations or just one of the three gyms.'],
        ['Programme', 'HIIT, Tae Bo, Hatha Yoga or Workout Yoga.'],
        ['Trainer', 'Only the classes led by the selected trainer.'],
        ['Weekly rhythm', 'Classes repeat from week to week, which is highlighted right above the calendar.'],
        ['Today', 'The current day is highlighted in a dark colour and labelled "Today".'],
        ['Class', 'Each class shows the time, programme, location and trainer.'],
    ],
],

'location-desktop' => [
    'kicker' => 'Gym page',
    'title'  => 'Every gym has its own page',
    'lead'   => 'Big Fashion, Centar and Misa each have their own page covering the space, equipment, prices, timetable, gallery and contact details for that location, and each one is linked to the gym\'s own Google Business Profile.',
    'alt'    => 'The Big Fashion gym page on a laptop',
    'items'  => [
        ['Breadcrumbs', 'Home, Locations, Big Fashion. Structured data also makes this path available to search engines.'],
        ['Name and description', 'Floor space, equipment, opening hours and parking, summed up in a few sentences.'],
        ['Two actions', 'Sending a message and calling that particular gym.'],
        ['In-page navigation', 'Quick access to every part of the page: about the gym, prices, timetable, gallery and contact.'],
        ['Header', 'Trial session booking, language switch and menu, available on every page.'],
        ['Key details', 'Address, opening hours, phone and email in one place.'],
    ],
],

'one-pass' => [
    'kicker' => 'Fit Sport One Pass',
    'title'  => 'Everything about the One Pass membership',
    'lead'   => 'We designed a dedicated One Pass page that uses text and charts to explain the key terms before visitors sign up: how much it costs, how it is paid, how members get into the gym and what happens if they need a break.',
    'shots'  => [
        ['One Pass page introduction on a phone', 'One membership', 'The offer in a single sentence: one membership for all three gyms, for 1, 6 or 12 months, with a monthly price up to 40% lower on the annual plan.'],
        ['One Pass membership steps on a phone', 'Four steps', 'On six- and twelve-month plans, getting to the first session takes four steps: programme and duration, contract, linking a card in the app and a QR code at the entrance.'],
        ['The GoFitness app on the One Pass page, on a phone', 'The GoFitness app', 'GoFitness collects the monthly instalments on six- and twelve-month plans automatically, and a QR code from the app opens the smart gate at the entrance.'],
        ['Phone screen showing a chart of how a membership freeze extends the contract', 'Membership freeze', 'Members can freeze their membership for up to one month on an annual contract or two weeks on a six-month contract. The chart shows how the contract is extended by the exact duration of the freeze.'],
    ],
],

'admin-news' => [
    'kicker' => 'Admin panel',
    'title'  => 'News in two languages',
    'lead'   => 'The Fit Sport team publishes news on its own. The Serbian and English versions are edited side by side, and a post cannot be published until its English translation has been approved.',
    'alt'    => 'Editing a news post in Serbian and English in the admin panel',
    'items'  => [
        ['Two languages', 'Title, short description and body text in Serbian and English, in two columns.'],
        ['Post address', 'A separate address (slug) for each language, with a button that suggests it from the title.'],
        ['Text editor', 'Basic formatting: bold, italics, subheadings, lists, quotes and links.'],
        ['Status', 'Draft, scheduled or published. When a post goes live for the first time, newsletter subscribers are notified.'],
        ['Publication date', 'Posts can be scheduled in advance, in Belgrade time.'],
        ['Indexing', 'Editors choose whether search engines may index each post, so short notices can stay out of search results.'],
        ['Cover image', 'An image is uploaded once and the system creates optimised WebP versions for the website.'],
    ],
],

'admin-inbox' => [
    'kicker' => 'Inbox',
    'title'  => 'Managing complaints and suggestions',
    'lead'   => 'Every complaint, suggestion or compliment submitted is logged under a unique reference number and tracked through defined processing stages until it is finally resolved, giving the Fit Sport team a clear, up-to-date view of the cases awaiting a reply.',
    'alt'    => 'The list of complaints and suggestions with filters in the admin panel',
    'items'  => [
        ['Menu counter', 'Messages and complaints show the number of new items directly in the side menu.'],
        ['Status overview', 'New, in review, resolved and closed, at a glance.'],
        ['Search and filters', 'Search by reference, email or subject, with filters for status, type, priority and location.'],
        ['Reference number', 'A unique reference opens the full details, along with the team\'s internal notes.'],
        ['Status and priority', 'Status and priority (low, normal, high) are colour-coded and visible without opening the entry.'],
        ['Assignment and time received', 'Entries are assigned to a team member, with the date and time of submission recorded.'],
    ],
],

'panels' => [
    'kicker' => 'Behind the scenes',
    'title'  => 'Admin panel and technical foundations',
    'cards'  => [
        ['Admin panel', 'A custom content management system, built around the Fit Sport team\'s day-to-day work:', [
            'a dashboard with new messages, complaints and draft posts',
            'news in Serbian and English, with scheduled publishing',
            'optional AI-assisted drafts of English translations, which require editorial approval before publication',
            'a newsletter with confirmed sign-up and one-click unsubscribe',
            'three user roles: administrator, editor and reception',
        ]],
        ['Technical foundations', 'The website is built to be fast, accessible and easy for search engines to understand:', [
            'server-side rendering, so content is immediately available to visitors and to Google',
            'separate page addresses and hreflang tags for Serbian and English',
            'structured data for the gyms, opening hours and news',
            'analytics and marketing cookies only with the visitor\'s consent',
            'redirects from the old website, so existing links do not lead to an empty page',
            'automated tests, including accessibility checks',
        ]],
    ],
],

'goal' => [
    'title' => 'Project goal',
    'text'  => [
        'The main challenge was to bring three gyms with different facilities and programmes together into one brand and one digital experience, while keeping each location\'s offer clear and easy to compare. Visitors should understand straight away that a single membership lets them train wherever suits them best on the day.',
        'For visitors, we created a clear path from first impression to trial session: locations, prices, timetable and answers to the most common questions are only a few clicks away, on a phone just as on a computer.',
        'For the Fit Sport team, we provided a tool that simplifies their day-to-day work: news is published without a developer, and members\' messages, complaints and suggestions follow a clear path from receipt to resolution.',
    ],
],

'stats' => [
    'title'  => 'Fit Sport in numbers',
    'labels' => ['gyms in one system', 'membership for every location', 'website languages', 'user roles in the admin panel'],
],

'style' => [
    'kicker' => 'UI/UX design',
    'title'  => 'Style guide',
    'text'   => [
        'The visual language follows the Fit Sport brand identity. A deep teal brings weight and contrast, while the orange gradient from the logo draws the eye to the main actions, from booking a trial session to the One Pass offer. The introductory sections are dark and energetic, while prices, the timetable and forms sit on a light background for readability.',
        'The wide, technical Michroma typeface carries the headings and gives the website a distinctive sporty character, while the variable Archivo typeface handles body text and the interface. Components are consistent across the whole website: gym cards, an orange line marking each section, programme labels and large prices always shown with their unit.',
    ],
    'colors_title' => 'Colours',
    'colors' => [
        ['Orange', 'Main colour and actions'],
        ['Dark orange', 'End of the gradient'],
        ['Deep teal', 'Main dark colour'],
        ['Dark surface', 'Introductory sections and footer'],
        ['Text', 'Body text'],
        ['White', 'Backgrounds'],
    ],
    'type_title'    => 'Typography',
    'fonts'         => [
        ['Michroma', 'Headings', 'head', [[400, 'Regular']]],
        ['Archivo', 'Body text and interface', 'body', [[400, 'Regular'], [500, 'Medium'], [600, 'SemiBold'], [700, 'Bold']]],
    ],
    'weights_title' => 'Weights',
    'sizes_title'   => 'Sizes',
    'size_label'    => 'Font size %d, line height %d',
],

'quote' => null,

],
];
