<?php
/**
 * VUG - case study Padel Pančevo (šablon 'case', partials/project-case.php).
 * Dodato 2026-12-19: sajt i sistem za online rezervaciju terena za padel klub u
 * Pančevu (padelpancevo.com; kod u C:\wamp64\www\padel - Laravel 11, Vue 3,
 * Bootstrap 5, Vite, MySQL). Stranica je u bojama kluba (css/case-padel-pancevo.css:
 * plava #507BB5 + limeta #BACA49, Raleway + Roboto), ne u VUG paleti.
 *
 * Priča je „od slobodnog termina do terena“: posle uvoda sekcija 'flow' prati jednu
 * rezervaciju na telefonu (termin -> teren -> cena), pa rezervacija i lista igrača na
 * računaru, 'scale' sa pravilima otkazivanja, pa klub (kredit, sve rezervacije, gost).
 * Nema 'stats' - izmišljene brojke ne pišemo.
 *
 * Strukturiran sadržaj, ne UI copy - zato nije u lang/*.php. Ključevi u 'sr' i 'en'
 * MORAJU biti identični. Kod tipova a/b je broj stavke = broj bele tačke na slici,
 * pa redosled stavki NE sme da se menja nezavisno od slike.
 *
 * Slike: img/projects/padel-pancevo/<naziv>.webp (2x) + <naziv>-1x.webp (pola).
 * Makete su iz snimaka lokalno pokrenute aplikacije (1440 @2x / 390 @3x) na KOPIJI
 * baze (SQLite u scratchpad-u, seederi projekta, nalozi iz UserSeeder/AdminSeeder)
 * sa DEMO podacima - imena, krediti i rezervacije su IZMIŠLJENI. Priča je za
 * 20.12.2026. (zahtev 2026-12-19: ponuđeni termini bez 22-23 h i paran broj, u prozoru
 * za izbor terena sva četiri terena): u kopiji su oslobođeni 14 h, 17 h i ceo 16 h, a
 * 22 h je kroz interfejs popunio administrator za goste, pa se nude termini 08-17 h
 * (10). Igrač Vuk Lazić (7.000 RSD) bira 16 i 17 h (5.500 RSD), pa ih stvarno
 * rezerviše - zato „Moje rezervacije“ i profil (1.500 RSD) prate isti tok.
 *
 * Činjenice su proverene u kodu (routes, PadelController, UserController,
 * AdminController, Reservation.vue, MyReservation.vue, UserList.vue,
 * PlayerReservation.vue): plaćanje kreditom (tokens) u RSD, termini od po sat
 * vremena 08-23 h sa cenom po dobu dana, teren se bira za svaki sat, provera
 * slobodnog terena pre upisa i upis u transakciji, igrač otkazuje samo ako je do
 * termina STROGO više od dva sata (UserController: now+2h mora biti pre početka),
 * administrator do početka termina, povraćaj kredita samo igračima, oduzimanje
 * kredita staje na nuli (ChangeTokenRequest inače prima i negativan iznos, pa se ne
 * piše „nikad ispod nule“), gost je obavezno polje kada rezerviše admin.
 * Namerno se NE tvrdi: onlajn plaćanje karticom, kupovina kredita na sajtu,
 * obaveštenja (e-mail/SMS), kalendar zauzetosti, ponavljajuće rezervacije,
 * „garantovano bez duplih rezervacija“, poslovni rezultati.
 * PROVERITI PRE OBJAVE: da se klijent slaže sa objavom; stack; 'quote' je null.
 */
return [

'sections' => [
    ['id' => 'overview',            'type' => 'overview', 'bg' => 'light'],
    ['id' => 'flow',                'type' => 'flow', 'bg' => 'white', 'imgs' => ['03-tok-1', '03-tok-2', '03-tok-3']],
    ['id' => 'booking-desktop',     'type' => 'b', 'img' => '04-rezervacija-desktop'],
    ['id' => 'my-bookings-desktop', 'type' => 'b', 'img' => '05-moje-rezervacije-desktop', 'bg' => 'white'],
    ['id' => 'cancellation',        'type' => 'scale', 'bg' => 'grey'],
    ['id' => 'credit-desktop',      'type' => 'b', 'img' => '06-kredit-igraca-desktop'],
    ['id' => 'bookings-desktop',    'type' => 'b', 'img' => '07-sve-rezervacije-desktop', 'bg' => 'white'],
    ['id' => 'guest-mobile',        'type' => 'a', 'img' => '08-gost-mobilni'],
    ['id' => 'mobile',              'type' => 'c', 'bg' => 'grey', 'imgs' => ['09-telefon-1', '09-telefon-2', '09-telefon-3', '09-telefon-4']],
    ['id' => 'panels',              'type' => 'panels', 'bg' => 'deep'],
    ['id' => 'goal',                'type' => 'goal',   'bg' => 'white'],
    ['id' => 'style',               'type' => 'style',  'bg' => 'light'],
    ['id' => 'quote',               'type' => 'quote',  'bg' => 'deep'],
],

'hero_img' => '01-hero-mockup',
'logo_img' => 'logo-padel-pancevo',
'instagram' => 'padel.pancevo', // nalog klijenta (zahtev 2026-12-19); u herou stoji pored linka ka sajtu
'stack'    => ['Laravel', 'Vue', 'Bootstrap', 'Vite', 'MySQL'],

// Fontovi sa prvog ekrana (projekat.php ih preload-uje): naslovi Raleway, tekst Roboto.
'preload_fonts' => ['raleway-latin', 'roboto-latin'],

/* Style guide: boje sajta i aplikacije (main.css, style.css, Reservation.vue u projektu padel). */
'colors' => ['#507BB5', '#BACA49', '#E9F1FC', '#E9EEC4', '#198754', '#DC3545'],
'type_sizes' => [[36, 43], [32, 38], [20, 28], [16, 24], [14, 21]],

/* ═══════════════════════════════ SRPSKI ═══════════════════════════════ */
'sr' => [

'meta_title'       => 'Padel Pančevo | Online rezervacija terena | VUG Digital Agency',
'meta_description' => 'Sajt i online rezervacija terena za padel klub u Pančevu: igrači rezervišu unapred uplaćenim kreditom, a klub prima i telefonske rezervacije.',

'hero' => [
    'kicker'    => 'Sajt kluba · Rezervacije · Kredit',
    'lead'      => 'Sajt i sistem za online rezervaciju terena za padel klub u Pančevu. Igrači u klubu unapred uplaćuju željeni iznos, koji im se evidentira kao kredit na nalogu, a zatim samostalno biraju datum, termin i teren i rezervišu sve dok ne iskoriste raspoloživi kredit. Klub prima i telefonske rezervacije, koje se plaćaju u prostorijama kluba, pre početka termina.',
    'alt'       => 'Sajt kluba Padel Pančevo na laptopu i rezervacija termina na telefonu',
    'delivered' => ['UI/UX dizajn', 'Sajt kluba', 'Online rezervacije', 'Administracija', 'Responzivni dizajn'],
],

'overview' => [
    'logo_alt' => 'Padel Pančevo logo',
    'text' => [
        'Kada se svi termini dogovaraju telefonom, klub mora za svaki poziv da proveri koji je sat slobodan i na kom terenu, a igrač ne zna da li je teren slobodan dok ne dobije odgovor. Raspored koji se vodi ručno lako dovodi do dve rezervacije za isti teren.',
        'Za padel klub Padel Pančevo izradili smo sajt kluba i sistem za online rezervaciju terena koji podržava oba načina zakazivanja. Igrač najpre u klubu uplati željeni iznos, koji mu administrator evidentira kao kredit na nalogu. Nakon toga samostalno bira datum, slobodan termin i teren, a cena svakog termina oduzima se od raspoloživog kredita.',
        'Igračima koji se jave telefonom termin rezerviše administrator, pa su sve rezervacije, online i telefonske, u jednom rasporedu. Takvi termini se plaćaju u prostorijama kluba, pre početka igre. U administratorskom panelu klub ima uvid u sve rezervacije i po potrebi ih otkazuje, dok javni deo sajta predstavlja klub, pravila igre, cene i radno vreme, uz česta pitanja i kontakt formu. Sve funkcioniše u pregledaču, na računaru i telefonu.',
    ],
    'note' => 'Imena, krediti i rezervacije na snimcima ekrana su izmišljeni i služe za demonstraciju rada sistema.',
],

'flow' => [
    'kicker' => 'Kako radi',
    'title'  => 'Od slobodnog termina do terena',
    'lead'   => 'Rezervacija je prilagođena telefonu: tri koraka, bez poziva i bez čekanja na odgovor kluba.',
    'steps'  => [
        ['Korak 1 · termin', 'Bira datum i sat', 'U listi su samo termini u kojima je bar jedan izabrani teren slobodan, a današnji termini koji su prošli se ne prikazuju.', 'Izbor datuma, terena i slobodnih termina na telefonu'],
        ['Korak 2 · teren', 'Bira teren za taj sat', 'Klik na termin otvara prozor sa terenima koji su u tom satu slobodni, uz datum i cenu termina.', 'Prozor za izbor slobodnog terena za termin od 16 do 17 časova'],
        ['Korak 3 · rezervacija', 'Vidi cenu i rezerviše', 'Izabrani termini su označeni bojom, a ispod su njihov broj i ukupna cena. Iznos se oduzima od kredita koji je igrač unapred uplatio u klubu.', 'Dva izabrana termina i ukupna cena od 5.500 dinara na telefonu'],
    ],
],

'booking-desktop' => [
    'kicker' => 'Igrač · rezervacija',
    'title'  => 'Više termina u jednoj rezervaciji',
    'lead'   => 'U okviru jedne rezervacije igrač može da izabere više termina na različitim terenima. Cene se razlikuju za dnevne i večernje termine, a ukupan iznos se automatski ažurira u realnom vremenu tokom izbora termina. Ukoliko na nalogu nema dovoljno kredita, sistem to odmah prikazuje i sprečava kreiranje rezervacije.',
    'alt'    => 'Ekran za rezervaciju sa dva izabrana termina i ukupnom cenom na laptopu',
    'items'  => [
        ['Datum', 'Kalendar za današnji ili neki od narednih dana. Prošli datumi ne mogu da se izaberu.'],
        ['Tereni', 'Na početku su uključena sva četiri terena, a igrač može da suzi izbor na one koje želi.'],
        ['Slobodni termini', 'Termini od po sat vremena, od 8 do 23 časa. Puni termini se ne prikazuju.'],
        ['Izabrani termini', 'Izabrani sati su označeni zelenkastom bojom, a teren je izabran za svaki sat posebno.'],
        ['Broj termina i cena', 'Broj izabranih termina i ukupna cena. Kada kredita nema dovoljno, iznos postaje crven.'],
        ['Rezervacija', 'Posle potvrde sistem proverava da li su tereni i dalje slobodni, upisuje termine i umanjuje kredit.'],
    ],
],

'my-bookings-desktop' => [
    'kicker' => 'Igrač · moje rezervacije',
    'title'  => 'Otkazivanje bez poziva klubu',
    'lead'   => 'Sve svoje rezervacije igrač može da prati na jednom mestu, poređane od najnovije ka najstarijoj. Ukoliko do početka termina ima više od dva sata, igrač ga može samostalno otkazati, a uplaćeni iznos mu se odmah vraća na kredit.',
    'alt'    => 'Lista sopstvenih rezervacija sa dugmadima za otkazivanje na laptopu',
    'items'  => [
        ['Termin i teren', 'Sat i teren za svaku rezervaciju.'],
        ['Pravilo od dva sata', 'Obaveštenje na vrhu liste podseća na rok od dva sata za otkazivanje.'],
        ['Datum', 'Datum termina. Poslednje napravljene rezervacije su na vrhu, a starije na sledećim stranicama.'],
        ['Cena', 'Cena svakog termina u dinarima.'],
        ['Otkaži', 'Otkazivanje uz potvrdu. Cena termina se vraća na kredit.'],
    ],
],

'cancellation' => [
    'kicker' => 'Pravila otkazivanja',
    'title'  => 'Ko može da otkaže termin i do kada',
    'lead'   => 'Za rezervacije napravljene preko naloga igrača pravila su ugrađena u sistem i važe isto za svakog igrača: igrač otkazuje sam dok do termina ima vremena, a posle toga samo klub.',
    'levels' => [
        ['više od 2 h', 'Otkazuje igrač', 'Iz liste „Moje rezervacije“, uz potvrdu. Cena termina se odmah vraća na kredit.', 'ok'],
        ['2 h ili manje', 'Otkazuje samo klub', 'Igrač više ne može da otkaže termin. Klub to može iz administracije sve do početka, uz povraćaj kredita igraču.', 'warn'],
        ['termin je počeo', 'Bez otkazivanja', 'Kada termin počne, rezervacija se ne može otkazati ni iz administracije.', 'danger'],
    ],
    'note' => 'Termini koje administrator rezerviše za igrače koji su se javili telefonom plaćaju se u klubu, pre početka igre, pa se pri njihovom otkazivanju kredit ne vraća.',
],

'credit-desktop' => [
    'kicker' => 'Klub · kredit igrača',
    'title'  => 'Kredit u visini uplate u klubu',
    'lead'   => 'Kredit predstavlja unapred uplaćen novac. Kada igrač izvrši uplatu u klubu, administrator ga pronalazi u listi i dodaje mu uplaćeni iznos na nalog. Igrač zatim rezerviše termine sve dok ne potroši raspoloživi kredit, a nakon svake nove uplate klub mu ga ponovo dopunjuje.',
    'alt'    => 'Lista igrača sa otvorenim prozorom za izmenu kredita na laptopu',
    'items'  => [
        ['Pretraga', 'Igrač se traži po imenu ili e-mail adresi.'],
        ['Igrač', 'Klik na red u listi otvara prozor sa podacima igrača.'],
        ['Trenutni kredit', 'Stanje kredita pre izmene, u dinarima.'],
        ['Kredit u listi', 'Stanje kredita svakog igrača vidi se i u samoj listi.'],
        ['Dodaj i oduzmi', 'Posle uplate u klubu kredit se povećava za uplaćeni iznos, a po potrebi se može i umanjiti. Kada se oduzima više nego što igrač ima, kredit ostaje na nuli.'],
        ['Iznos', 'Iznos u dinarima. Pri dopuni je to onoliko koliko je igrač uplatio u klubu.'],
    ],
],

'bookings-desktop' => [
    'kicker' => 'Klub · sve rezervacije',
    'title'  => 'Svi tereni na jednoj listi',
    'lead'   => 'Administrator ima uvid u svaku rezervaciju u klubu, uključujući vreme, teren, igrače i cenu. Kada do početka termina ostanu dva sata ili manje, otkazivanje je moguće isključivo putem ovog panela.',
    'alt'    => 'Lista svih rezervacija u klubu, online i telefonskih, na laptopu',
    'items'  => [
        ['Termin i teren', 'Sat i teren za svaku rezervaciju.'],
        ['Datum', 'Datum termina. Rezervacije su poređane od poslednje napravljene, po 20 na stranici.'],
        ['Igrač ili telefonska rezervacija', 'Ime igrača sa nalogom ili podaci o igraču koji je termin zakazao telefonom.'],
        ['Cena', 'Cena termina u dinarima.'],
        ['Otkaži', 'Otkazivanje uz potvrdu, do početka termina. Za rezervacije napravljene preko naloga igrača kredit se vraća.'],
    ],
],

'guest-mobile' => [
    'kicker' => 'Klub · rezervacija telefonom',
    'title'  => 'Termin za igrača koji je pozvao',
    'lead'   => 'Ne rezervišu svi online. Kada se igrač javi telefonom, administrator mu termin rezerviše kroz administratorski panel i u polje „Informacije o igraču“ upisuje ko dolazi. Termin se tako odmah vidi u rasporedu, a igrač ga plaća u prostorijama kluba, pre početka igre.',
    'alt'    => 'Rezervacija termina za igrača koji je pozvao telefonom, sa poljem za informacije o igraču',
    'items'  => [
        ['Termin', 'Isti izbor datuma, termina i terena kao kod igrača.'],
        ['Informacije o igraču', 'Ime i podaci igrača koji je pozvao, u jednom polju. Bez njih kreiranje rezervacije nije moguće.'],
        ['Cena', 'Ukupna cena termina, koju igrač plaća u klubu pre početka igre. Kredit se ne umanjuje.'],
        ['Rezervišite termin', 'Rezervacija se odmah vidi u listi svih rezervacija, sa podacima o igraču.'],
    ],
],

'mobile' => [
    'kicker' => 'Na telefonu',
    'title'  => 'Sajt i rezervacije u džepu',
    'lead'   => 'Svaki ekran, od sajta kluba do administracije, prilagođen je telefonu: meni se otvara preko stranice, a tabele se pomeraju vodoravno.',
    'shots'  => [
        ['Početna strana sajta kluba na telefonu', 'Sajt kluba', 'Početna strana sa dugmadima za rezervaciju i poziv, a ispod nje sekcije o klubu, pravilima, cenama, čestim pitanjima i kontaktu.'],
        ['Lista sopstvenih rezervacija na telefonu', 'Moje rezervacije', 'Igrač vidi svoje termine i otkazuje ih dok je do početka više od dva sata.'],
        ['Profil igrača sa stanjem kredita na telefonu', 'Profil i kredit', 'Stanje kredita, izmena imena i e-mail adrese i promena lozinke, uz potvrdu stare lozinke.'],
        ['Lista igrača sa pretragom na telefonu', 'Igrači', 'Administrator i sa telefona pronalazi igrača i dodaje mu kredit posle uplate u klubu.'],
    ],
],

'panels' => [
    'kicker' => 'Iza scene',
    'title'  => 'Uloge, pravila i tehnička osnova',
    'cards'  => [
        ['Uloge i pristup', 'Svaka uloga ima pristup isključivo onim funkcijama koje su joj potrebne:', [
            'Posetilac: pregled sajta kluba, registracija i prijava',
            'Igrač: rezervacija termina, pregled sopstvenih rezervacija, profil i stanje kredita',
            'Administrator: upravljanje igračima i kreditom, pregled svih rezervacija, kao i kreiranje rezervacija u ime igrača (npr. za telefonske prijave)',
            'Pravila otkazivanja: igrač može samostalno da otkaže termin dok je do početka više od dva sata, dok klub ima tu mogućnost sve do samog početka termina',
            'Bezbednost naloga: zaboravljena lozinka se lako resetuje putem linka koji stiže na e-mail',
        ]],
        ['Tehnička osnova', 'Tehnička rešenja su pažljivo prilagođena svakodnevnom radu kluba:', [
            'Dostupnost: moderna web aplikacija (Laravel i Vue), prilagođena za računar, tablet i telefon - bez potrebe za instalacijom',
            'Sigurnost: pristup administratorskom panelu i korisničkim stranicama proverava se direktno na serveru',
            'Tačnost rezervacija: pre samog upisa, server ponovo proverava da li je željeni teren u tom satu slobodan',
            'Pouzdan obračun kredita: svi termini jedne rezervacije i umanjenje kredita beleže se zajedno, u okviru jedne transakcije',
            'Fleksibilne cene: cena se vezuje za sam termin, što omogućava automatsku razliku između dnevne i večernje tarife',
        ]],
    ],
],

'goal' => [
    'title' => 'Cilj projekta',
    'text'  => [
        'Cilj je bio da igrač termin rezerviše sam, u bilo koje doba dana, i da odmah zna da li je teren slobodan i koja je cena. Online rezervacije, termini zakazani telefonom, otkazivanja i evidencija kredita nalaze se u istom sistemu, pa klub ne mora ručno da vodi raspored.',
        'Zato je rezervacija svedena na tri koraka - termin, teren i potvrda - a pravila kluba, od cene po dobu dana do roka od dva sata za otkazivanje, ugrađena su u sistem, pa važe isto za svakog igrača.',
    ],
],

'style' => [
    'kicker' => 'UI/UX dizajn',
    'title'  => 'Style guide',
    'text'   => [
        'Interfejs nosi boje kluba: plava iz znaka Padel Pančevo je boja menija, dugmadi i zaglavlja tabela, a zelenkasta označava izabrane terene i kredit. Tereni su nacrtani kao mali padel tereni sa linijama, pa se na prvi pogled vidi šta se bira.',
        'Slobodni termini su svetloplavi, a izabrani u svetloj zelenkastoj nijansi. Zelena ukupna cena znači da kredita ima dovoljno, a crvena da ga nema - ista crvena označava i otkazivanje. Naslovi sajta ispisani su fontom Raleway, a tekst, forme i tabele fontom Roboto.',
    ],
    'colors_title' => 'Boje',
    'colors' => [
        ['Plava', 'Meni, dugmad i tabele'],
        ['Zelenkasta', 'Izabrani tereni i kredit'],
        ['Svetloplava', 'Slobodni termini'],
        ['Svetla zelenkasta', 'Izabrani termini'],
        ['Zelena', 'Kredita ima dovoljno'],
        ['Crvena', 'Otkazivanje i nedovoljan kredit'],
    ],
    'type_title'    => 'Tipografija',
    'fonts'         => [
        ['Raleway', 'Naslovi sajta', 'head', [[400, 'Regular'], [600, 'SemiBold'], [700, 'Bold'], [800, 'ExtraBold']]],
        ['Roboto', 'Tekst, forme i tabele', 'body', [[400, 'Regular'], [500, 'Medium'], [700, 'Bold']]],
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

'meta_title'       => 'Padel Pančevo | Online court booking | VUG Digital Agency',
'meta_description' => 'Website and online court booking for a padel club in Pančevo: players book with credit paid in advance, and the club also takes bookings by phone.',

'hero' => [
    'kicker'    => 'Club website · Bookings · Credit',
    'lead'      => 'A website and online court booking system for a padel club in Pančevo. Players pay an amount of their choice in advance at the club, and the amount is credited to their account. They then choose a date, a slot and a court themselves, booking until they have used up their available credit. The club also takes bookings by phone, which are paid for at the club before the slot starts.',
    'alt'       => 'The Padel Pančevo club website on a laptop and slot booking on a phone',
    'delivered' => ['UI/UX design', 'Club website', 'Online booking', 'Administration', 'Responsive design'],
],

'overview' => [
    'logo_alt' => 'Padel Pančevo logo',
    'text' => [
        'When every booking is arranged by phone, the club has to check which hour is free and on which court for each call, and players do not know whether a court is free until they get an answer. A schedule kept by hand can easily end up with two bookings for the same court.',
        'For the Padel Pančevo club we built a club website and an online court booking system that supports both ways of booking. A player first pays an amount of their choice at the club, which the administrator records as credit on their account. The player then chooses a date, a free slot and a court on their own, and the price of each slot is deducted from the available credit.',
        'For players who call the club, the slot is booked by the administrator, so all bookings, online and by phone, are in a single schedule. These slots are paid for at the club, before the game starts. In the admin panel, the club has an overview of every booking and cancels them when needed, while the public part of the website presents the club, the rules of the game, prices and opening hours, along with FAQs and a contact form. Everything runs in the browser, on computers and phones.',
    ],
    'note' => 'The names, credit and bookings in the screenshots are fictitious and are used only to demonstrate the system.',
],

'flow' => [
    'kicker' => 'How it works',
    'title'  => 'From a free slot to the court',
    'lead'   => 'Booking is adapted for phones: three steps, with no calls and no waiting for the club to reply.',
    'steps'  => [
        ['Step 1 · slot', 'Chooses a date and a time', 'The list shows only slots in which at least one selected court is free, and today\'s slots that have already passed are not shown.', 'Choosing a date, courts and free slots on a phone'],
        ['Step 2 · court', 'Chooses a court for that hour', 'Clicking a slot opens a window with the courts that are free at that hour, along with the date and the price of the slot.', 'The window for choosing a free court for the 4 pm to 5 pm slot'],
        ['Step 3 · booking', 'Sees the price and books', 'Selected slots are highlighted in colour, with their number and the total price below. The amount is deducted from the credit the player paid in advance at the club.', 'Two selected slots and a total price of 5,500 dinars on a phone'],
    ],
],

'booking-desktop' => [
    'kicker' => 'Player · booking',
    'title'  => 'Several slots in one booking',
    'lead'   => 'Within a single booking, a player can choose several slots on different courts. Daytime and evening slots are priced differently, and the total updates automatically in real time as slots are chosen. If there is not enough credit on the account, the system shows it straight away and prevents the booking from being created.',
    'alt'    => 'The booking screen with two selected slots and the total price on a laptop',
    'items'  => [
        ['Date', 'A calendar for today or one of the following days. Past dates cannot be selected.'],
        ['Courts', 'All four courts are selected at the start, and the player can narrow the choice down to the ones they want.'],
        ['Free slots', 'One-hour slots from 8 am to 11 pm. Fully booked slots are not shown.'],
        ['Selected slots', 'Selected hours are highlighted in a greenish colour, and a court is chosen for each hour separately.'],
        ['Number of slots and price', 'The number of selected slots and the total price. When there is not enough credit, the amount turns red.'],
        ['Booking', 'After confirmation, the system checks that the courts are still free, saves the slots and deducts the credit.'],
    ],
],

'my-bookings-desktop' => [
    'kicker' => 'Player · my bookings',
    'title'  => 'Cancelling without calling the club',
    'lead'   => 'Players can follow all their bookings in one place, ordered from newest to oldest. If the slot is more than two hours away, the player can cancel it on their own, and the amount paid is refunded to their credit straight away.',
    'alt'    => 'The list of a player\'s own bookings with cancel buttons on a laptop',
    'items'  => [
        ['Slot and court', 'The time and court for each booking.'],
        ['The two-hour rule', 'A notice at the top of the list reminds players of the two-hour cancellation deadline.'],
        ['Date', 'The date of the slot. The most recently made bookings are at the top, and older ones on the following pages.'],
        ['Price', 'The price of each slot in dinars.'],
        ['Cancel', 'Cancellation after confirmation. The price of the slot is refunded to the player\'s credit.'],
    ],
],

'cancellation' => [
    'kicker' => 'Cancellation rules',
    'title'  => 'Who can cancel a slot, and until when',
    'lead'   => 'For bookings made through a player\'s account, the rules are built into the system and apply to every player in the same way: players cancel on their own while there is still time, and after that only the club can.',
    'levels' => [
        ['over 2 h', 'The player cancels', 'From the "My bookings" list, after confirmation. The price of the slot is refunded to their credit straight away.', 'ok'],
        ['2 h or less', 'Only the club cancels', 'The player can no longer cancel the slot. The club can do so in the admin panel until it starts, refunding the credit to the player.', 'warn'],
        ['slot has started', 'No cancellation', 'Once a slot starts, the booking cannot be cancelled, not even in the admin panel.', 'danger'],
    ],
    'note' => 'Slots the administrator books for players who called are paid for at the club before the game starts, so no credit is refunded when they are cancelled.',
],

'credit-desktop' => [
    'kicker' => 'Club · player credit',
    'title'  => 'Credit equal to the payment made at the club',
    'lead'   => 'Credit is money paid in advance. When a player makes a payment at the club, the administrator finds them in the list and adds the amount paid to their account. The player then books slots until they have used up the available credit, and after each new payment the club tops it up again.',
    'alt'    => 'The player list with the credit window open on a laptop',
    'items'  => [
        ['Search', 'Players are found by name or email address.'],
        ['Player', 'Clicking a row in the list opens a window with the player\'s details.'],
        ['Current credit', 'The credit balance before the change, in dinars.'],
        ['Credit in the list', 'Each player\'s credit balance is also shown in the list itself.'],
        ['Add and subtract', 'After a payment at the club, credit goes up by the amount paid, and it can also be reduced when needed. Subtracting more than the player has leaves the credit at zero.'],
        ['Amount', 'The amount in dinars. For a top-up, this is as much as the player paid at the club.'],
    ],
],

'bookings-desktop' => [
    'kicker' => 'Club · all bookings',
    'title'  => 'Every court in one list',
    'lead'   => 'The administrator has an overview of every booking at the club, including the time, court, players and price. When there are two hours or less until the slot starts, it can only be cancelled through this panel.',
    'alt'    => 'The list of all club bookings, online and by phone, on a laptop',
    'items'  => [
        ['Slot and court', 'The time and court for each booking.'],
        ['Date', 'The date of the slot. Bookings are listed from the most recently made, 20 per page.'],
        ['Player or phone booking', 'The name of a player with an account, or the details of a player who booked by phone.'],
        ['Price', 'The price of the slot in dinars.'],
        ['Cancel', 'Cancellation after confirmation, until the slot starts. Credit is refunded for bookings made through a player\'s account.'],
    ],
],

'guest-mobile' => [
    'kicker' => 'Club · booking by phone',
    'title'  => 'A slot for a player who called',
    'lead'   => 'Not everyone books online. When a player calls, the administrator books the slot for them through the admin panel and enters who is coming in the "Player information" field. The slot appears in the schedule straight away, and the player pays for it at the club, before the game starts.',
    'alt'    => 'Booking a slot for a player who called, with the player information field, on a phone',
    'items'  => [
        ['Slot', 'The same choice of date, slot and court as for players.'],
        ['Player information', 'The name and details of the player who called, in a single field. Without them, the booking cannot be created.'],
        ['Price', 'The total price of the slot, which the player pays at the club before the game starts. No credit is deducted.'],
        ['Book the slot', 'The booking appears straight away in the list of all bookings, with the player\'s details.'],
    ],
],

'mobile' => [
    'kicker' => 'On the phone',
    'title'  => 'The website and bookings in your pocket',
    'lead'   => 'Every screen, from the club website to the admin panel, is adapted for phones: the menu opens over the page, and tables scroll sideways.',
    'shots'  => [
        ['The club website homepage on a phone', 'Club website', 'The homepage with buttons to book and to call, followed by sections on the club, rules, prices, FAQs and contact.'],
        ['The list of a player\'s own bookings on a phone', 'My bookings', 'Players see their slots and cancel them while they are more than two hours away.'],
        ['A player profile with the credit balance on a phone', 'Profile and credit', 'The credit balance, changing the name and email address, and changing the password, with the old password confirmed.'],
        ['The player list with search on a phone', 'Players', 'Using a phone, the administrator can also find a player and add credit after payment at the club.'],
    ],
],

'panels' => [
    'kicker' => 'Behind the scenes',
    'title'  => 'Roles, rules and technical foundation',
    'cards'  => [
        ['Roles and access', 'Each role has access only to the functions it needs:', [
            'Visitor: browsing the club website, registration and login',
            'Player: booking slots, viewing their own bookings, profile and credit balance',
            'Administrator: managing players and credit, viewing all bookings, and creating bookings on behalf of players (e.g. for phone bookings)',
            'Cancellation rules: players can cancel a slot on their own while it is more than two hours away, while the club can do so right up until the slot starts',
            'Account security: a forgotten password is easily reset through a link sent by email',
        ]],
        ['Technical foundation', 'The technical solutions are carefully tailored to the club\'s day-to-day work:', [
            'Availability: a modern web application (Laravel and Vue), adapted for computers, tablets and phones - with nothing to install',
            'Security: access to the admin panel and to player pages is checked directly on the server',
            'Booking accuracy: just before saving, the server checks again that the chosen court is free at that hour',
            'Reliable credit accounting: all slots of a booking and the credit deduction are recorded together, in a single transaction',
            'Flexible pricing: the price is tied to the slot itself, which automatically distinguishes daytime and evening rates',
        ]],
    ],
],

'goal' => [
    'title' => 'Project goal',
    'text'  => [
        'The goal was for players to book a slot on their own, at any time of day, and to know straight away whether the court is free and what the price is. Online bookings, slots arranged by phone, cancellations and credit records are all in the same system, so the club does not have to keep the schedule by hand.',
        'That is why booking comes down to three steps - slot, court and confirmation - and the club\'s rules, from pricing by time of day to the two-hour cancellation deadline, are built into the system, so they apply equally to every player.',
    ],
],

'style' => [
    'kicker' => 'UI/UX design',
    'title'  => 'Style guide',
    'text'   => [
        'The interface carries the club\'s colours: the blue from the Padel Pančevo badge is the colour of the menu, buttons and table headers, while a greenish colour marks the selected courts and the credit. Courts are drawn as small padel courts with lines, so it is clear at a glance what is being chosen.',
        'Free slots are light blue and selected ones a light shade of green. A green total means there is enough credit, and a red one that there is not - the same red also marks cancellation. Website headings are set in Raleway, and text, forms and tables in Roboto.',
    ],
    'colors_title' => 'Colours',
    'colors' => [
        ['Blue', 'Menu, buttons and tables'],
        ['Greenish', 'Selected courts and credit'],
        ['Light blue', 'Free slots'],
        ['Light greenish', 'Selected slots'],
        ['Green', 'Enough credit'],
        ['Red', 'Cancellation and insufficient credit'],
    ],
    'type_title'    => 'Typography',
    'fonts'         => [
        ['Raleway', 'Website headings', 'head', [[400, 'Regular'], [600, 'SemiBold'], [700, 'Bold'], [800, 'ExtraBold']]],
        ['Roboto', 'Text, forms and tables', 'body', [[400, 'Regular'], [500, 'Medium'], [700, 'Bold']]],
    ],
    'weights_title' => 'Weights',
    'sizes_title'   => 'Sizes',
    'size_label'    => 'Font size %d, line height %d',
],

/* Client quote: [text, full name, role]. null = the section is not rendered. */
'quote' => null,

],

];
