<?php
/**
 * VUG - case study VašTrener (šablon 'case', partials/project-case.php).
 * Dodato 2026-11-18 po uputstvu „VašTrener - case study stranica“ (referenca
 * qwertify.io/my-kids-pass): stranica je u bojama i fontovima brenda VašTrener,
 * ne u VUG paleti - VUG su samo zajednički meni i futer.
 *
 * Strukturiran sadržaj (kao php/landing-content.php i php/projects.php), ne UI
 * copy - zato nije u lang/*.php. Ključevi u 'sr' i 'en' MORAJU biti identični.
 *
 *   'sections' - jezik-neutralan raspored: redosled, tip prikaza, pozadina, slike.
 *                Pozadina ('bg'): dark (podrazumevano) | deep | light | white | grey.
 *                Snimci ekrana NAMERNO smenjuju tamnoplavu, belu i sivu podlogu
 *                (zahtev 2026-11-18: „da ne bude samo plava“) - ne vraćati sve na dark.
 *                Tipovi: overview | b (desktop sa tačkama) | a (telefon sa tačkama)
 *                | c (red uređaja sa opisom) | panels | goal | stats | style
 *                | quote (sekcija sa videom uklonjena 2026-12-16 na zahtev korisnika)
 *   'sr'/'en'  - tekst po ID-ju sekcije. Kod tipova a/b je broj stavke = broj
 *                bele tačke na slici, pa redosled stavki NE sme da se menja
 *                nezavisno od slike.
 *
 * Slike: img/projects/vastrener/<naziv>.webp (2x) + <naziv>-1x.webp (pola).
 * Izvorni PNG-ovi su u img/VasTrener_case_study_v7/slike (ne idu na produkciju).
 *
 * PROVERITI PRE OBJAVE (podaci koje klijent treba da potvrdi):
 *   - 'stack' u herou: „Laravel/PHP, Vue“ zadao korisnik 2026-12-15; Bootstrap,
 *     jQuery i Vite su očitani sa živog sajta 2026-11-18, AWS je zadao korisnik
 *     2026-12-18. Baza nije poznata.
 *   - 'stats': treća brojka je broj filtera pretrage (20, zadao korisnik
 *     2026-12-15) umesto ranijeg „0% provizije“.
 *   - brojke u 'stats': 110 trenera i 19 sportova su sa vastrener.com 2026-12-15
 *     (2026-11-18 je bilo 93 / 17). Snimci 01, 02 (početna: 110 / 19), 05 i 11
 *     („Prikazano rezultata 15 / 110“) osveženi su istog dana; stari izvorni
 *     PNG-ovi su sačuvani kao *-2026-11-18.png. Ekrani kreiranja profila
 *     nisu menjani.
 *   - spiskovi funkcija trenerskog i admin panela ('panels').
 *   - 'quote' je null dok klijent ne da pravi citat - sekcija se tada ne
 *     ispisuje (na projektima nema izmišljenih citata).
 */
return [

'sections' => [
    ['id' => 'overview',        'type' => 'overview', 'bg' => 'light'],
    ['id' => 'search-desktop',  'type' => 'b', 'img' => '05-pretraga-desktop'],
    ['id' => 'card-mobile',     'type' => 'a', 'img' => '11-kartica-mobilni', 'bg' => 'white'],
    ['id' => 'profile-desktop', 'type' => 'b', 'img' => '09-profil-desktop', 'bg' => 'grey'],
    ['id' => 'account',         'type' => 'b', 'img' => '13-registracija-prijava', 'cols' => 3],
    ['id' => 'create-profile',  'type' => 'c', 'bg' => 'white', 'imgs' => ['15-kreiranje-profila-1', '15-kreiranje-profila-2', '15-kreiranje-profila-3', '15-kreiranje-profila-4']],
    ['id' => 'panels',          'type' => 'panels', 'bg' => 'deep'],
    ['id' => 'goal',            'type' => 'goal',   'bg' => 'light'],
    ['id' => 'stats',           'type' => 'stats',  'bg' => 'white'],
    ['id' => 'style',           'type' => 'style',  'bg' => 'light'],
    ['id' => 'quote',           'type' => 'quote',  'bg' => 'deep'],
],

'hero_img'  => '01-hero-mockup',
'logo_img'  => 'logo-vastrener-plavi',
'stack'     => ['Laravel/PHP', 'Vue', 'Bootstrap', 'jQuery', 'Vite', 'AWS'],
'instagram' => 'vastrener.official', // nalog klijenta; u herou stoji pored linka ka sajtu

/* Brojke: vrednost u HTML-u je konačna (pravilo za .counter iz CLAUDE.md). */
'stats' => [
    ['v' => 110, 'suf' => '+'],
    ['v' => 19,  'suf' => ''],
    ['v' => 20,  'suf' => ''],
    ['v' => 100, 'suf' => '%'],
],

/* Style guide: boje brenda VašTrener [naziv-ključ, HEX]. */
'colors' => ['#004591', '#2666D4', '#00366F', '#6E7A90', '#FFFFFF', '#E8C547'],
'type_sizes' => [[56, 64], [40, 48], [28, 36], [20, 28], [16, 22], [12, 16]],

/* ═══════════════════════════════ SRPSKI ═══════════════════════════════ */
'sr' => [

'meta_title'       => 'VašTrener | Web aplikacija za trenere | VUG Digital Agency',
'meta_description' => 'Kako smo dizajnirali i razvili VašTrener, najveću bazu personalnih trenera u Srbiji: pretraga sa filterima, profili, registracija i paneli.',

'hero' => [
    'kicker'    => 'Web aplikacija · Trenerski panel · Admin panel',
    'lead'      => 'VašTrener je najveća baza personalnih trenera u Srbiji. Platforma omogućava klijentima da za nekoliko sekundi pronađu trenera po lokaciji, sportu, tipu treninga, ceni i mnogim drugim filterima, a trenerima daje profesionalni profil, besplatnu promociju i direktan kontakt sa novim klijentima, bez posrednika i bez provizije.',
    'alt'       => 'VašTrener web aplikacija prikazana na laptopu i telefonu',
    'delivered' => ['UI/UX dizajn', 'Web aplikacija', 'Responzivni dizajn', 'Trenerski panel', 'Admin panel', 'Blog', 'SEO osnova'],
],

'overview' => [
    'logo_alt' => 'VašTrener logo',
    'text' => [
        'Pronalaženje pravog personalnog trenera u Srbiji godinama se svodilo na preporuke poznanika, pretraživanje Instagram profila i slanje poruka koje često ostaju bez odgovora. Klijentima je nedostajalo jedno mesto na kojem mogu da uporede trenere, njihove kvalifikacije, specijalnosti i cene, dok su brojni kvalitetni treneri ostajali neprimećeni uprkos svom znanju i stručnosti.',
        'VašTrener je vodeća platforma za pronalaženje personalnih trenera u Srbiji, koja postavlja nove standarde u domaćoj fitnes industriji. Na jednom mestu objedinjuje sve što je potrebno za jednostavan, brz i pouzdan izbor trenera. Napredni filteri omogućavaju korisnicima da pronađu trenera prema svojim ciljevima, potrebama i budžetu, detaljno uporede profile, iskustvo, sertifikate i ponude, a zatim direktno stupe u kontakt sa trenerom koji im najviše odgovara.',
        'Trenerima VašTrener pruža profesionalni digitalni prostor za izgradnju ličnog brenda, veću vidljivost i privlačenje novih klijenata, uz potpunu kontrolu nad sopstvenim profilom, ponudama i galerijom. Svaki profil prolazi kroz proces provere i odobravanja od strane VašTrener tima, čime se dodatno osiguravaju kvalitet i kredibilitet platforme.',
        'VašTrener je centralno mesto domaće fitnes zajednice, koje modernizuje način na koji treneri razvijaju svoje poslovanje, a klijenti pronalaze stručnu podršku na putu do svojih ciljeva.',
    ],
],



'search-desktop' => [
    'kicker' => 'Lista trenera',
    'title'  => 'Pretraga koja sužava izbor',
    'lead'   => 'Stranica sa listom trenera je srce platforme. Napravljena je tako da klijent u nekoliko klikova suzi izbor sa više od stotinu trenera na nekoliko pravih.',
    'alt'    => 'Stranica sa listom trenera i filterima pretrage na laptopu',
    'items'  => [
        ['Prijava trenera', 'Izdvojeno dugme u navigaciji vodi trenere na prijavu ili registraciju, uvek na istom mestu, na svakoj strani.'],
        ['Osnovni filteri', 'Lokacija, sport, tip treninga, jezik i pol trenera kroz pregledne padajuće izbore.'],
        ['Cenovni opseg', 'Dvostruki klizač od 0 do 2.000 € za pretragu trenera u okviru budžeta.'],
        ['Detaljna pretraga', 'Otvara napredne filtere: online saradnja, licenca, probni trening, plan ishrane, savetovanje, konsultacije, rehabilitacija, korektivni i medicinski fitnes trener, rad sa osobama sa posebnim potrebama, suplementacija i oprema.'],
        ['Pretraga', 'Primarno dugme pokreće pretragu i prikazuje samo trenere koji odgovaraju svim izabranim kriterijumima.'],
        ['Restart filtera', 'Jednim klikom vraća sve filtere na početno stanje.'],
        ['Broj rezultata', 'Klijent odmah vidi koliko trenera odgovara pretrazi u odnosu na ukupan broj trenera.'],
        ['Sortiranje', 'Rezultati se sortiraju po najnovijim, ceni rastuće, ceni opadajuće ili oceni.'],
    ],
],




'card-mobile' => [
    'kicker' => 'Prikaz trenera na telefonu',
    'title'  => 'Kartica stvorena za skrolovanje',
    'lead'   => '',
    'alt'    => 'Kartica trenera u rezultatima pretrage na telefonu',
    'items'  => [
        ['Filteri pretrage', 'Filteri su skupljeni u jedno dugme iznad rezultata, pa lista trenera ostaje u fokusu. Jedan dodir ih otvara.'],
        ['Premium oznaka', 'Zlatna oznaka izdvaja premium trenere već na prvi pogled.'],
        ['Ocena', 'Prosečna ocena klijenata u gornjem desnom uglu fotografije.'],
        ['Online saradnja', 'Oznaka koja pokazuje da trener radi i online, nezavisno od grada.'],
        ['Sportovi', 'Pregled sportova za koje je trener specijalizovan.'],
        ['Ključne informacije', 'Iskustvo, pol, telefon i početna cena u dve kolone, čitljivo i na malom ekranu.'],
        ['Društvene mreže', 'Facebook, Instagram i sajt trenera kao velika dugmad prilagođena dodiru.'],
        ['Pogledaj profil', 'Primarna akcija na dnu kartice vodi na kompletan profil trenera.'],
    ],
],

'profile-desktop' => [
    'kicker' => 'Profil trenera',
    'title'  => 'Profil koji gradi poverenje',
    'lead'   => 'Profil trenera je digitalna vizitkarta, sa dovoljno informacija da klijent donese odluku i odmah stupi u kontakt.',
    'alt'    => 'Profil trenera na laptopu sa označenim delovima',
    'items'  => [
        ['Premium status', 'Zlatna kruna i zlatni krug oko slike označavaju trenere sa premium paketom.'],
        ['Iskustvo', 'Godine iskustva istaknute u gornjem desnom uglu profilne kartice.'],
        ['Lične i kontakt informacije', 'Telefon, e-mail, prebivalište, godine, pol i radno vreme pregledno u jednoj koloni.'],
        ['Ocena', 'Prosečna ocena trenera od strane klijenata, na skali od 1 do 5.'],
        ['Društvene mreže', 'Facebook, Instagram i sajt trenera. Aktivne mreže su istaknute, a neaktivne prigušene.'],
        ['Kontaktiraj trenera', 'Primarna akcija na dnu kartice, uvek na istom mestu.'],
        ['Informacije', 'Prvi tab: vrste sportova, tip treninga, lokacije, jezici, načini plaćanja, dodatne usluge, edukacija, sertifikati i biografija.'],
        ['Galerija', 'Fotografije sa treninga i takmičenja koje trener sam dodaje.'],
        ['Ponude', 'Paketi treninga sa opisom i cenom, uključujući akcijske cene.'],
        ['Ocene', 'Utisci i ocene klijenata koji su već trenirali sa trenerom.'],
    ],
],



'account' => [
    'kicker' => 'Nalog trenera',
    'title'  => 'Od registracije do objavljenog profila',
    'lead'   => '',
    'alt'    => 'Prijava trenera i prozor sa koracima registracije',
    'items'  => [
        ['Prijava na nalog', 'Treneri se prijavljuju e-mail adresom i lozinkom i ulaze u svoju kontrolnu tablu.'],
        ['Kreiraj profil', 'Novi treneri jednim klikom započinju registraciju.'],
        ['Koraci registracije', 'Registracija se odvija u pet koraka: prijava, verifikacija e-mail adrese, popunjavanje informacija, pregled profila od strane VašTrener tima i odobravanje profila.'],
    ],
],


'create-profile' => [
    'kicker' => 'Kreiranje profila',
    'title'  => 'Kreiranje profila',
    'lead'   => 'Popunjavanje profila trenera odvija se u četiri koraka. Svaki korak ima jasan cilj, a indikator na vrhu ekrana pokazuje napredak. Nakon poslednjeg koraka profil se kreira i čeka odobrenje VašTrener tima, pa na platformi postaje vidljiv tek kada je proveren.',
    'shots'  => [
        ['Korak 1 kreiranja profila, opšte informacije', 'Opšte informacije', 'Trener unosi osnovne podatke: broj telefona, pol, godine, linkove ka Instagram i Facebook profilu i sajtu, jezike koje govori, mesto prebivališta, lokacije treninga i radno vreme.'],
        ['Korak 2 kreiranja profila, profesionalne informacije', 'Profesionalne informacije', 'Vrste sportova, tipovi treninga, načini plaćanja, godine radnog iskustva, obrazovanje i kvalifikacije (sa mogućnošću dodavanja više polja) i biografija koju trener piše u editoru sa osnovnim formatiranjem.'],
        ['Korak 3 kreiranja profila, fotografije', 'Fotografije', 'Profilna fotografija i galerija do 20 fotografija sa treninga. Podržani su formati JPG, PNG, SVG i WebP.'],
        ['Korak 4 kreiranja profila, ponude', 'Ponude', 'Trener kreira pakete treninga sa nazivom, cenom u evrima, opcionalnom akcijskom cenom i opisom. Na ovom poslednjem koraku kreira se profil koji čeka odobrenje VašTrener tima pre objave.'],
    ],
],

'panels' => [
    'kicker' => 'Iza scene',
    'title'  => 'Paneli koji pokreću platformu',
    'cards'  => [
        ['Trenerski panel', 'Svaki trener posle odobrenja profila dobija svoj panel u kome samostalno upravlja prisustvom na platformi:', [
            'uređivanje profila, biografije, sportova i lokacija',
            'dodavanje i izmena ponuda i cena',
            'upravljanje galerijom fotografija',
            'sanduče sa porukama',
            'izmena, deaktivacija ili brisanje profila',
        ]],
        ['Admin panel', 'Administratorski panel daje VašTrener timu punu kontrolu nad kvalitetom platforme:', [
            'pregled i odobravanje novih profila trenera',
            'upravljanje profilima i premium statusima',
            'moderacija ocena i komentara',
            'upravljanje blogom',
            'pregled statistike platforme',
        ]],
    ],
],

'goal' => [
    'title' => 'Cilj projekta',
    'text'  => [
        'Cilj projekta bio je da digitalizujemo tržište personalnih trenera u Srbiji i kreiramo platformu koja postavlja nove standarde u načinu na koji se klijenti i treneri povezuju.',
        'Klijentima smo omogućili da na jednom mestu pronađu, uporede i odaberu trenera prema svojim potrebama, uz transparentne cene, proverene profile i direktnu komunikaciju bez posrednika.',
        'Trenerima smo pružili moćan alat za razvoj poslovanja, izgradnju prepoznatljivog ličnog brenda i privlačenje novih klijenata, uz potpunu kontrolu nad sopstvenom prezentacijom i bez provizije na ostvarene saradnje.',
    ],
],

'stats' => [
    'title'  => 'VašTrener u brojkama',
    'labels' => ['aktivnih trenera', 'vrsta sportova', 'filtera za pretragu', 'besplatno za klijente'],
],

'style' => [
    'kicker' => 'UI/UX dizajn',
    'title'  => 'Style guide',
    'text'   => [
        'Vizuelni jezik prati energiju sporta. Duboka plava je osnova poverenja, svetliji plavi tonovi vode korisnika ka akcijama, a uglasta sportska tipografija daje naslovima snagu. Hero sekcija na tamnoj pozadini deluje snažno i motivišuće, dok su liste, forme i profili na svetloj pozadini zbog čitljivosti.',
        'Komponente su dosledne kroz celu platformu: zaobljene kartice, oznake (chips) za sportove i usluge, primarna i sekundarna dugmad i ikonica uz svaki podatak. Zlatna boja koristi se isključivo za premium status, pa zadržava svoju vrednost.',
    ],
    'colors_title' => 'Boje',
    'colors' => [
        ['Plava', 'Glavna boja'],
        ['Svetloplava', 'Akcenti i linkovi'],
        ['Tamnoplava', 'Hover i tamne površine'],
        ['Siva', 'Sekundarni tekst'],
        ['Bela', 'Pozadine'],
        ['Premium zlatna', 'Samo premium oznake'],
    ],
    'type_title'  => 'Tipografija',
    'font_family' => 'Font Family',
    'weights_title' => 'Težine',
    'weights'     => [[400, 'Regular'], [500, 'Medium'], [600, 'SemiBold'], [700, 'Bold']],
    'sizes_title' => 'Veličine',
    'size_label'  => 'Font size %d, line height %d',
],

/* Citat klijenta: [tekst, ime i prezime, funkcija]. null = sekcija se ne prikazuje. */
'quote' => null,

],

/* ═══════════════════════════════ ENGLISH ═══════════════════════════════ */
'en' => [

'meta_title'       => 'VašTrener | Personal trainer web app | VUG Digital Agency',
'meta_description' => 'How we designed and built VašTrener, the largest personal trainer directory in Serbia: filtered search, trainer profiles, sign-up and admin panels.',

'hero' => [
    'kicker'    => 'Web application · Trainer panel · Admin panel',
    'lead'      => 'VašTrener is the largest database of personal trainers in Serbia. The platform lets clients find a trainer by location, sport, training type, price and many other filters in a matter of seconds, while trainers get a professional profile, free promotion and direct contact with new clients - with no middlemen and no commission.',
    'alt'       => 'VašTrener web application shown on a laptop and a phone',
    'delivered' => ['UI/UX design', 'Web application', 'Responsive design', 'Trainer panel', 'Admin panel', 'Blog', 'SEO foundations'],
],

'overview' => [
    'logo_alt' => 'VašTrener logo',
    'text' => [
        'For years, finding the right personal trainer in Serbia came down to recommendations from friends, browsing Instagram profiles and sending messages that often went unanswered. Clients lacked a single place to compare trainers, their qualifications, specialisms and prices, while many skilled trainers went unnoticed despite their knowledge and expertise.',
        'VašTrener is the leading platform for finding personal trainers in Serbia, setting new standards in the local fitness industry. It brings together everything needed for a simple, fast and reliable choice of trainer. Advanced filters let users find a trainer that matches their goals, needs and budget, compare profiles, experience, certificates and offers in detail, and then get in touch directly with the trainer who best suits their needs.',
        'For trainers, VašTrener provides a professional digital space to build a personal brand, gain visibility and attract new clients, with full control over their own profile, offers and gallery. Every profile goes through a review and approval process by the VašTrener team, which further ensures the quality and credibility of the platform.',
        'VašTrener is at the heart of the local fitness community, modernising how trainers grow their business and how clients find expert support in reaching their goals.',
    ],
],



'search-desktop' => [
    'kicker' => 'Trainer list',
    'title'  => 'Search that narrows the choice',
    'lead'   => 'The trainer list is the heart of the platform. It is built so that a client can narrow more than a hundred trainers down to a few of the right ones in just a few clicks.',
    'alt'    => 'Trainer list page with search filters on a laptop',
    'items'  => [
        ['Trainer login', 'A highlighted navigation button takes trainers to login or sign-up - always in the same place, on every page.'],
        ['Core filters', 'Location, sport, training type, language and trainer gender through clear drop-down menus.'],
        ['Price range', 'A dual slider from €0 to €2,000 for finding trainers within budget.'],
        ['Advanced search', 'Opens advanced filters: online coaching, licence, trial session, meal plan, advice, consultations, rehabilitation, corrective and medical fitness trainers, work with people with special needs, supplements and equipment.'],
        ['Search', 'The primary button runs the search and shows only the trainers who match every selected criterion.'],
        ['Reset filters', 'Returns all filters to their default state in a single click.'],
        ['Result count', 'Clients see straight away how many trainers match their search out of the total number of trainers.'],
        ['Sorting', 'Results can be sorted by newest, price ascending, price descending or rating.'],
    ],
],




'card-mobile' => [
    'kicker' => 'Trainer cards on a phone',
    'title'  => 'A card built for scrolling',
    'lead'   => '',
    'alt'    => 'Trainer card in search results on a phone',
    'items'  => [
        ['Search filters', 'Filters are gathered into a single button above the results, so the trainer list stays in focus. One tap opens them.'],
        ['Premium badge', 'A gold badge makes premium trainers stand out at first glance.'],
        ['Rating', 'The average client rating in the top-right corner of the photo.'],
        ['Online coaching', 'A badge showing that the trainer also works online, wherever the client lives.'],
        ['Sports', 'An overview of the sports the trainer specialises in.'],
        ['Key information', 'Experience, gender, phone and starting price in two columns, easy to read even on a small screen.'],
        ['Social media', 'Facebook, Instagram and the trainer’s website as large, touch-friendly buttons.'],
        ['View profile', 'The primary action at the bottom of the card leads to the trainer’s full profile.'],
    ],
],

'profile-desktop' => [
    'kicker' => 'Trainer profile',
    'title'  => 'A profile that builds trust',
    'lead'   => 'The trainer profile is a digital business card, with enough information for a client to make a decision and get in touch straight away.',
    'alt'    => 'Trainer profile on a laptop with the key areas marked',
    'items'  => [
        ['Premium status', 'A gold crown and a gold ring around the photo mark trainers on the premium plan.'],
        ['Experience', 'Years of experience highlighted in the top-right corner of the profile card.'],
        ['Personal and contact details', 'Phone, email, place of residence, age, gender and working hours, neatly in one column.'],
        ['Rating', 'The trainer’s average client rating on a scale from 1 to 5.'],
        ['Social media', 'The trainer’s Facebook, Instagram and website. Active channels are highlighted, inactive ones are muted.'],
        ['Contact the trainer', 'The primary action at the bottom of the card, always in the same place.'],
        ['Information', 'The first tab: sports, training type, locations, languages, payment methods, extra services, education, certificates and biography.'],
        ['Gallery', 'Photos from training sessions and competitions, added by the trainer.'],
        ['Offers', 'Training packages with a description and price, including discounted prices.'],
        ['Reviews', 'Feedback and ratings from clients who have already trained with the trainer.'],
    ],
],



'account' => [
    'kicker' => 'Trainer account',
    'title'  => 'From sign-up to a published profile',
    'lead'   => '',
    'alt'    => 'Trainer login and a window showing the sign-up steps',
    'items'  => [
        ['Account login', 'Trainers log in with their email address and password and enter their own dashboard.'],
        ['Create a profile', 'New trainers start the sign-up in a single click.'],
        ['Sign-up steps', 'Registration takes five steps: sign-up, email verification, filling in details, a profile review by the VašTrener team and profile approval.'],
    ],
],


'create-profile' => [
    'kicker' => 'Creating a profile',
    'title'  => 'Creating a profile',
    'lead'   => 'Trainers complete their profile in four steps. Each step has a clear purpose, and an indicator at the top of the screen shows progress. After the final step the profile is created and awaits approval from the VašTrener team, so it only becomes visible on the platform once it has been checked.',
    'shots'  => [
        ['Profile creation step 1, general information', 'General information', 'The trainer enters the basics: phone number, gender, age, links to their Instagram and Facebook profiles and website, the languages they speak, place of residence, training locations and working hours.'],
        ['Profile creation step 2, professional information', 'Professional information', 'Sports, training types, payment methods, years of experience, education and qualifications (with the option to add more fields) and a biography written in an editor with basic formatting.'],
        ['Profile creation step 3, photos', 'Photos', 'A profile photo and a gallery of up to 20 training photos. JPG, PNG, SVG and WebP formats are supported.'],
        ['Profile creation step 4, offers', 'Offers', 'The trainer creates training packages with a name, a price in euros, an optional discounted price and a description. This final step creates the profile, which then awaits approval from the VašTrener team before going live.'],
    ],
],

'panels' => [
    'kicker' => 'Behind the scenes',
    'title'  => 'The panels that power the platform',
    'cards'  => [
        ['Trainer panel', 'Once their profile is approved, every trainer gets their own panel to manage their presence on the platform independently:', [
            'editing the profile, biography, sports and locations',
            'adding and updating offers and prices',
            'managing the photo gallery',
            'managing messages in the inbox',
            'editing, deactivating or deleting the profile',
        ]],
        ['Admin panel', 'The admin panel gives the VašTrener team full control over the quality of the platform:', [
            'reviewing and approving new trainer profiles',
            'managing profiles and premium statuses',
            'moderating ratings and comments',
            'managing the blog',
            'viewing platform statistics',
        ]],
    ],
],

'goal' => [
    'title' => 'Project goal',
    'text'  => [
        'The goal of the project was to digitalise the personal training market in Serbia and create a platform that sets new standards in how clients and trainers connect.',
        'We enabled clients to find, compare and choose a trainer to suit their needs in one place, with transparent prices, verified profiles and direct communication with no middlemen.',
        'We gave trainers a powerful tool to grow their business, build a recognisable personal brand and attract new clients, with full control over how they present themselves and no commission on the work they secure.',
    ],
],

'stats' => [
    'title'  => 'VašTrener in numbers',
    'labels' => ['active trainers', 'sports', 'search filters', 'free for clients'],
],

'style' => [
    'kicker' => 'UI/UX design',
    'title'  => 'Style guide',
    'text'   => [
        'The visual language follows the energy of sport. Deep blue is the foundation of trust, lighter blues guide users towards actions, and angular sporty typography gives the headlines their strength. The hero on a dark background feels bold and motivating, while lists, forms and profiles sit on a light background for readability.',
        'Components are consistent across the whole platform: rounded cards, chips for sports and services, primary and secondary buttons and an icon next to every piece of information. Gold is used exclusively for premium status, so it keeps its value.',
    ],
    'colors_title' => 'Colours',
    'colors' => [
        ['Blue', 'Primary colour'],
        ['Light blue', 'Accents and links'],
        ['Dark blue', 'Hover and dark surfaces'],
        ['Grey', 'Secondary text'],
        ['White', 'Backgrounds'],
        ['Premium gold', 'Premium badges only'],
    ],
    'type_title'  => 'Typography',
    'font_family' => 'Font Family',
    'weights_title' => 'Weights',
    'weights'     => [[400, 'Regular'], [500, 'Medium'], [600, 'SemiBold'], [700, 'Bold']],
    'sizes_title' => 'Sizes',
    'size_label'  => 'Font size %d, line height %d',
],

'quote' => null,

],
];
