<?php
/**
 * VUG - case study KaluPizza (šablon 'case', partials/project-case.php).
 * Dodato 2026-12-18: web aplikacija za evidenciju dostava picerije KaluPizza
 * (kod u C:\wamp64\www\kalupizza-app - Laravel 13, Vue 3, Sanctum, Bootstrap 5,
 * Vite, MySQL). Stranica je u bojama aplikacije (css/case-kalupizza.css:
 * tamnocrvena #7E0303 + zlatna #FFBD59, Inter), ne u VUG paleti.
 *
 * Priča je „jedna dostava, tri uloge“ (predlog iz Codex analize): posle uvoda
 * sekcija 'flow' prati dostavu od radnice za pultom, preko dostavljača, do
 * vlasnika, a zatim svaka uloga dobija svoj ekran sa tačkama. Nova su dva tipa
 * sekcije: 'flow' (koraci povezani linijom, uz svaki telefon) i 'scale' (granice
 * vremena dostave u bojama aplikacije). Nema 'stats' - izmišljene brojke ne pišemo.
 *
 * Strukturiran sadržaj, ne UI copy - zato nije u lang/*.php. Ključevi u 'sr' i
 * 'en' MORAJU biti identični. Kod tipova a/b je broj stavke = broj bele tačke na
 * slici, pa redosled stavki NE sme da se menja nezavisno od slike.
 *
 * Slike: img/projects/kalupizza/<naziv>.webp (2x) + <naziv>-1x.webp (pola). Makete
 * su iz snimaka lokalno pokrenute aplikacije (http://127.0.0.1:8000, 1440 @2x /
 * 390 @3x, prijava demo nalozima iz DatabaseSeeder-a) sa DEMO podacima - imena,
 * iznosi i tablice su IZMIŠLJENI. Za snimak dostavljača su preko ekrana radnice
 * dodate dve demo dostave (1.850 i 1.290 RSD, Petar Ilić), da se vide sva tri
 * stanja kartice.
 *
 * Činjenice su proverene u kodu (routes/api.php, Delivery model, politike, Vue
 * komponente): granice 15/25 min (Delivery::WARNING_MINUTES/DANGER_MINUTES),
 * izmena radnice do 10 min dok je dostava na čekanju (WORKER_EDIT_MINUTES), boje
 * redova u tabelama samo za isporučene dostave (DeliveriesTable.vue), odbijanje
 * uz obavezan razlog, tablice od nule svakog dana, soft delete dostava.
 * Namerno se NE tvrdi: onlajn poručivanje za kupce, GPS/mape, obaveštenja,
 * rad u realnom vremenu, plaćanje, obračun plata, grafikoni.
 * PROVERITI PRE OBJAVE: da se klijent slaže sa objavom i nazivom; stack;
 * 'quote' je null dok klijent ne da pravi citat.
 */
return [

'sections' => [
    ['id' => 'overview',          'type' => 'overview', 'bg' => 'light'],
    ['id' => 'flow',              'type' => 'flow', 'bg' => 'white', 'imgs' => ['03-tok-1', '03-tok-2', '03-tok-3']],
    ['id' => 'counter-desktop',   'type' => 'b', 'img' => '04-nova-dostava-desktop'],
    ['id' => 'courier-mobile',    'type' => 'a', 'img' => '05-dostavljac-mobilni', 'bg' => 'white'],
    ['id' => 'timing',            'type' => 'scale', 'bg' => 'grey'],
    ['id' => 'deliveries-desktop', 'type' => 'b', 'img' => '06-sve-dostave-desktop'],
    ['id' => 'reports-desktop',   'type' => 'b', 'img' => '07-izvestaji-desktop', 'bg' => 'white'],
    ['id' => 'mobile',            'type' => 'c', 'bg' => 'grey', 'imgs' => ['08-telefon-1', '08-telefon-2', '08-telefon-3', '08-telefon-4']],
    ['id' => 'panels',            'type' => 'panels', 'bg' => 'deep'],
    ['id' => 'goal',              'type' => 'goal',   'bg' => 'white'],
    ['id' => 'style',             'type' => 'style',  'bg' => 'light'],
    ['id' => 'quote',             'type' => 'quote',  'bg' => 'deep'],
],

'hero_img' => '01-hero-mockup',
'logo_img' => 'logo-kalupizza',
'stack'    => ['Laravel', 'Vue', 'Bootstrap', 'Vite', 'MySQL'],

// Fontovi sa prvog ekrana (projekat.php ih preload-uje): sve je Inter.
'preload_fonts' => ['inter-latin', 'inter-latin-ext'],

/* Style guide: boje aplikacije (resources/css/app.css u projektu kalupizza-app). */
'colors' => ['#7E0303', '#FFBD59', '#1A9D5A', '#D9932B', '#CC3243', '#1F2430'],
'type_sizes' => [[28, 34], [20, 28], [16, 24], [14, 20], [12, 16]],

/* ═══════════════════════════════ SRPSKI ═══════════════════════════════ */
'sr' => [

'meta_title'       => 'KaluPizza | Aplikacija za evidenciju dostava | VUG Digital Agency',
'meta_description' => 'Web aplikacija za dostave picerije KaluPizza: radnica zadužuje dostavu, dostavljač je potvrđuje na telefonu, a vlasnik prati zaradu i vreme dostave.',

'hero' => [
    'kicker'    => 'Web aplikacija · Dostave · Tri uloge',
    'lead'      => 'Aplikacija za evidenciju dostava picerije KaluPizza, u kojoj svako radi u prikazu prilagođenom svom poslu. Radnica za pultom zadužuje dostave i vozila, prati status svake dostave i ima statistiku po dostavljačima. Dostavljač porudžbinu isporučuje i potvrđuje na telefonu i prati svoj učinak, a vlasnik prati broj dostava, zaradu i vreme isporuke i ima kontrolu nad celim poslovanjem.',
    'alt'       => 'Aplikacija KaluPizza prikazana na laptopu i telefonu',
    'delivered' => ['UI/UX dizajn', 'Web aplikacija', 'Tri korisničke uloge', 'Responzivni dizajn', 'Izveštaji'],
],

'overview' => [
    'logo_alt' => 'KaluPizza logo',
    'text' => [
        'U piceriji sa dostavom svako veče prolazi kroz iste korake: porudžbina se zaduži dostavljaču, dostavljač je odveze, a na kraju smene treba znati koliko je dostava bilo, koliko su trajale i koliko je zarađeno. Kada se to vodi na papiru ili kroz poruke, podaci se gube upravo onda kada su najpotrebniji - u najvećoj gužvi.',
        'Za piceriju KaluPizza napravili smo web aplikaciju po zahtevu klijenta, u kojoj jedna dostava prolazi kroz tri uloge: radnicu za pultom, dostavljača na terenu i vlasnika. Svaka uloga ima svoj, jednostavan prikaz - radnica dostavu zadužuje sa dva podatka, dostavljač je zatvara jednim dodirom, a vlasnik u svakom trenutku vidi brojke za današnji dan ili za određeni period.',
        'Pored dostava, aplikacija vodi dnevnu evidenciju tablica vozila kojima dostavljači voze, naloge zaposlenih i izveštaje po dostavljačima. Radi u pregledaču, na računaru, tabletu i telefonu, bez instalacije.',
    ],
    'note' => 'Imena, iznosi i tablice na snimcima ekrana su izmišljeni i služe za demonstraciju rada aplikacije.',
],

'flow' => [
    'kicker' => 'Kako radi',
    'title'  => 'Jedna dostava, tri uloge',
    'lead'   => 'Od trenutka kada porudžbina izađe iz kuhinje do izveštaja na kraju dana, dostava prolazi kroz ruke tri osobe. Svaka od njih u aplikaciji vidi samo ono što joj je potrebno.',
    'steps'  => [
        ['Radnica · za pultom', 'Zadužuje dostavu', 'Unosi cenu porudžbine i bira dostavljača. Vreme zaduženja aplikacija beleži sama.', 'Ekran za novu dostavu na telefonu radnice'],
        ['Dostavljač · na terenu', 'Isporučuje porudžbinu', 'Dostava se nalazi u njegovoj listi na telefonu, a po završetku je označava kao dostavljenu ili odbijenu.', 'Lista dostava na čekanju na telefonu dostavljača'],
        ['Vlasnik · bilo gde', 'Prati rezultate', 'Broj dostava, zarada i prosečno vreme dostave za današnji dan, uz izveštaje za svaki period.', 'Pregled dana sa brojem dostava i zaradom na telefonu vlasnika'],
    ],
],

'counter-desktop' => [
    'kicker' => 'Radnica za pultom',
    'title'  => 'Nova dostava u dva poteza',
    'lead'   => 'U najvećoj gužvi nema vremena za duge forme, pa nova dostava traži samo dva podatka: cenu porudžbine i dostavljača. Ako je radnica pogrešila, dostavu može da ispravi u roku od deset minuta, dok je još na čekanju - posle toga izmene radi samo vlasnik.',
    'alt'    => 'Forma za novu dostavu sa unetom cenom i izabranim dostavljačem na tabletu',
    'items'  => [
        ['Meni radnice', 'Četiri ekrana: nova dostava, današnje dostave, tablice vozila i učinak dostavljača.'],
        ['Cena porudžbine', 'Iznos u dinarima je jedini podatak koji se kuca.'],
        ['Izabrani dostavljač', 'Izbor je označen bojom i kvačicom, da se dostava ne zaduži pogrešnoj osobi.'],
        ['Podešavanja', 'Radnica bira koji se dostavljači prikazuju u njenoj listi, u zavisnosti od smena dostavljača.'],
        ['Dostupni dostavljači', 'Aktivni dostavljači prikazani su kao velika dugmad, pa se izbor pravi jednim dodirom.'],
        ['Kreiranje dostave', 'Dostava se beleži sa vremenom zaduženja, a dostavljač je vidi u svojoj listi nakon što radnica kreira zaduženje.'],
    ],
],

'courier-mobile' => [
    'kicker' => 'Dostavljač na terenu',
    'title'  => 'Sve dostave u džepu',
    'lead'   => 'Dostavljač na telefonu vidi samo svoje dostave koje čekaju isporuku, poređane kao kartice sa velikim dugmadima, pogodnim za rad u pokretu. Kada isporuči porudžbinu, dostavu zatvara jednim dodirom.',
    'alt'    => 'Lista dostava na čekanju sa oznakama vremena na telefonu dostavljača',
    'items'  => [
        ['Na čekanju', 'Broj dostava koje dostavljač trenutno ima kod sebe.'],
        ['Osveži', 'Lista se osvežava jednim dodirom.'],
        ['Cena i status', 'Iznos porudžbine i status dostave na vrhu svake kartice.'],
        ['Vreme dostave', 'Kada dostava traje duže od 15 minuta, pri osvežavanju liste na kartici se pojavljuje žuta, a posle 25 minuta crvena oznaka sa brojem minuta.'],
        ['Dostavljeno', 'Isporuka se potvrđuje jednim dodirom, a vreme isporuke se beleži automatski.'],
        ['Odbijanje', 'Ako kupac ne preuzme porudžbinu, dostavljač je zatvara uz kratko obrazloženje.'],
    ],
],

'timing' => [
    'kicker' => 'Vreme dostave',
    'title'  => 'Kašnjenje se vidi na prvi pogled',
    'lead'   => 'Za svaku dostavu aplikacija računa koliko je trajala u celim minutima, od zaduženja do isporuke. Granice su postavljene prema radu picerije, pa boja odmah pokazuje koje dostave kasne.',
    'levels' => [
        ['do 15 min', 'Na vreme', 'Uobičajena dostava - red u tabeli i kartica dostavljača ostaju bez oznake.', 'ok'],
        ['16-25 min', 'Upozorenje', 'Isporučena dostava koja je trajala duže nego obično dobija žut red u tabeli.', 'warn'],
        ['od 26 min', 'Kašnjenje', 'Crvena boja izdvaja isporučene dostave koje su trajale predugo, da vlasnik lako uoči gde dolazi do kašnjenja.', 'danger'],
    ],
    'note' => 'Na kartici dostavljača oznaka se pojavljuje i dok dostava još traje, pa se kašnjenje vidi pre isporuke. Odbijene dostave nemaju oznaku vremena.',
],

'deliveries-desktop' => [
    'kicker' => 'Vlasnik',
    'title'  => 'Sve dostave na jednom mestu',
    'lead'   => 'Vlasnik vidi svaku dostavu, za bilo koji period, i može je pretražiti po dostavljaču i statusu. Iznad tabele je ukupna vrednost isporučenih dostava za izabrani period, a dostave koje su trajale predugo izdvojene su bojom.',
    'alt'    => 'Tabela svih dostava sa filterima i istaknutim dostavama koje su kasnile na laptopu',
    'items'  => [
        ['Filteri', 'Period od - do, dostavljač i status, u bilo kojoj kombinaciji.'],
        ['Zarada za period', 'Ukupna vrednost isporučenih dostava za izabrani period i filtere.'],
        ['Boje kašnjenja', 'Žuti i crveni redovi izdvajaju dostave koje su trajale duže od 15, odnosno 25 minuta.'],
        ['Nova dostava', 'I vlasnik može da zaduži dostavu, isto kao radnica za pultom.'],
        ['Status', 'Dostavljeno, odbijeno ili na čekanju, uz ikonicu i boju.'],
        ['Detalji i izmene', 'Klik na red otvara sve podatke o dostavi, a vlasnik je može izmeniti ili obrisati.'],
    ],
],

'reports-desktop' => [
    'kicker' => 'Izveštaji',
    'title'  => 'Učinak svakog dostavljača',
    'lead'   => 'Izveštaj po dostavljačima pokazuje ko je koliko dostava odvezao, koliko ih je odbijeno i koliko su prosečno trajale. Na kraju je zbirna kartica, a ukupni izveštaji iste brojke daju za celu piceriju.',
    'alt'    => 'Izveštaj po dostavljačima sa karticama za svakog dostavljača na laptopu',
    'items'  => [
        ['Period', 'Izveštaj za izabrani period - od jednog dana do celog meseca i duže.'],
        ['Dostavljač', 'Ceo tim ili samo jedan dostavljač.'],
        ['Kartica dostavljača', 'Dostavljene, odbijene i dostave na čekanju za svakog dostavljača.'],
        ['Zarada', 'Ukupna vrednost dostava koje je dostavljač isporučio.'],
        ['Prosečno vreme', 'Prosečno trajanje dostave, za poređenje dostavljača.'],
        ['Ukupno', 'Zbirna kartica za sve prikazane dostavljače, istaknuta bojom.'],
    ],
],

'mobile' => [
    'kicker' => 'Na telefonu',
    'title'  => 'Svaka korisnička uloga prilagođena je telefonu',
    'lead'   => 'Na telefonu se meni otvara sa strane, a tabele i kartice prilagođavaju se uskom ekranu - aplikacija se podjednako koristi za pultom, u kolima i van picerije.',
    'shots'  => [
        ['Dnevna evidencija tablica vozila na telefonu', 'Tablice vozila', 'Na početku smene radnica upisuje tablicu vozila za svakog dostavljača. Svaki dan se unosi ispočetka.'],
        ['Odbijanje dostave sa poljem za razlog na telefonu', 'Odbijanje uz razlog', 'Dostava se ne može odbiti bez obrazloženja, a razlog ostaje zapisan uz dostavu.'],
        ['Istorija dostava i zarada dostavljača na telefonu', 'Moje dostave', 'Dostavljač vidi svoje dostave i zaradu za izabrani period.'],
        ['Upravljanje korisnicima na telefonu vlasnika', 'Korisnici', 'Vlasnik otvara naloge, dodeljuje uloge i deaktivira naloge, a istorija dostava ostaje sačuvana.'],
    ],
],

'panels' => [
    'kicker' => 'Iza scene',
    'title'  => 'Uloge, pravila i tehnička osnova',
    'cards'  => [
        ['Uloge i pristup', 'Svaka uloga vidi samo ono što joj je potrebno za posao:', [
            'vlasnik: pregled dana, korisnici, sve dostave, tablice i izveštaji',
            'radnica: nova dostava, današnje dostave, tablice i učinak dostavljača',
            'dostavljač: samo sopstvene dostave, današnje i ranije',
            'radnica ispravlja dostavu najviše deset minuta posle zaduženja, i samo dok je na čekanju',
            'deaktiviran nalog gubi pristup, a njegove dostave ostaju u evidenciji',
        ]],
        ['Tehnička osnova', 'Rešenja su birana prema svakodnevnom radu picerije:', [
            'web aplikacija na Laravel-u i Vue-u, za računar, tablet i telefon, bez instalacije',
            'pristup funkcijama svake uloge proverava se na serveru, a pravila važe i na nivou pojedinačne dostave',
            'vreme dostave i izveštaji računaju se na serveru, za bilo koji period',
            'obrisane dostave se arhiviraju, ne brišu se trajno iz baze',
            'tablice vozila čuvaju se po danu, sa podatkom ko ih je uneo',
        ]],
    ],
],

'goal' => [
    'title' => 'Cilj projekta',
    'text'  => [
        'Cilj je bio da evidencija dostava prestane da bude dodatni posao. Radnica za pultom, dostavljač i vlasnik rade u istoj aplikaciji, ali svako u prikazu koji odgovara njegovom poslu, pa svaki podatak nastaje tamo gde se posao i obavlja.',
        'Zato je aplikacija svedena na ono što je u gužvi zaista važno: dva podatka za novu dostavu, jedan dodir za isporuku i boje koje same pokazuju kašnjenje. Vlasnik na kraju dana ne mora ništa da sabira - brojke po dostavljačima i za celu piceriju već su spremne.',
    ],
],

'style' => [
    'kicker' => 'UI/UX dizajn',
    'title'  => 'Style guide',
    'text'   => [
        'Interfejs nosi boje brenda KaluPizza: tamnocrvena je glavna boja menija, dugmadi i zaglavlja tabela, a zlatna iz logotipa označava naslove sekcija i zbirne kartice. Podloga je svetlosiva, a sadržaj stoji na belim karticama sa zaobljenim ivicama.',
        'Boje statusa imaju stalno značenje u celoj aplikaciji - zelena za isporučeno, žuta za upozorenje i crvena za kašnjenje i odbijene dostave. Tekst je ispisan fontom Inter, uz sistemske fontove kao rezervu, a dugmad i polja su dovoljno veliki za rad prstom.',
    ],
    'colors_title' => 'Boje',
    'colors' => [
        ['Tamnocrvena', 'Glavna boja i akcije'],
        ['Zlatna', 'Naslovi sekcija i zbirne kartice'],
        ['Zelena', 'Dostavljeno'],
        ['Žuta', 'Upozorenje'],
        ['Crvena', 'Kašnjenje i odbijeno'],
        ['Tekst', 'Osnovni tekst'],
    ],
    'type_title'    => 'Tipografija',
    'fonts'         => [
        ['Inter', 'Naslovi, tekst i interfejs', 'head', [[400, 'Regular'], [500, 'Medium'], [600, 'SemiBold'], [700, 'Bold']]],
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

'meta_title'       => 'KaluPizza | Delivery tracking web application | VUG Digital Agency',
'meta_description' => 'A delivery web app for the KaluPizza pizzeria: staff assign deliveries, couriers confirm them on their phones and the owner tracks earnings and delivery times.',

'hero' => [
    'kicker'    => 'Web application · Deliveries · Three roles',
    'lead'      => 'A delivery tracking application for the KaluPizza pizzeria, where everyone works in a view tailored to their job. The counter staff assign deliveries and vehicles, follow the status of every delivery and have statistics for each courier. Couriers deliver orders, confirm them on their phones and follow their own performance, while the owner tracks the number of deliveries, earnings and delivery times and has control over the entire business.',
    'alt'       => 'The KaluPizza application on a laptop and a phone',
    'delivered' => ['UI/UX design', 'Web application', 'Three user roles', 'Responsive design', 'Reports'],
],

'overview' => [
    'logo_alt' => 'KaluPizza logo',
    'text' => [
        'In a pizzeria with delivery, every evening follows the same steps: an order is assigned to a courier, the courier drives it out, and at the end of the shift someone needs to know how many deliveries there were, how long they took and how much was earned. When this is kept on paper or in messages, the information gets lost exactly when it matters most - at the busiest time.',
        'For the KaluPizza pizzeria we built a web application to the client\'s requirements, in which a single delivery passes through three roles: the counter staff, the courier on the road and the owner. Each role has its own simple view - the counter staff assign a delivery with two pieces of information, the courier closes it with a single tap, and the owner can see the figures for today or for a selected period at any time.',
        'Alongside deliveries, the application keeps a daily record of the vehicles the couriers drive, staff accounts and reports for each courier. It runs in the browser on computers, tablets and phones, with nothing to install.',
    ],
    'note' => 'The names, amounts and registration plates in the screenshots are fictitious and are used only to demonstrate the application.',
],

'flow' => [
    'kicker' => 'How it works',
    'title'  => 'One delivery, three roles',
    'lead'   => 'From the moment an order leaves the kitchen to the report at the end of the day, a delivery passes through the hands of three people. Each of them sees only what they need in the application.',
    'steps'  => [
        ['Counter staff member · in store', 'Assigns the delivery', 'Enters the order price and chooses the courier. The application records the assignment time automatically.', 'The new delivery screen on a staff member\'s phone'],
        ['Courier · on the road', 'Delivers the order', 'The delivery appears in the courier\'s list on their phone, and once it is completed they mark it as delivered or rejected.', 'The list of pending deliveries on a courier\'s phone'],
        ['Owner · anywhere', 'Follows the results', 'The number of deliveries, earnings and average delivery time for today, with reports for any period.', 'The daily overview with deliveries and earnings on the owner\'s phone'],
    ],
],

'counter-desktop' => [
    'kicker' => 'At the counter',
    'title'  => 'A new delivery in two steps',
    'lead'   => 'At the busiest times there is no time for long forms, so a new delivery needs only two pieces of information: the order price and the courier. If the staff member makes a mistake, they can correct the delivery within ten minutes while it is still pending - after that, only the owner can make changes.',
    'alt'    => 'The new delivery form with a price entered and a courier selected on a tablet',
    'items'  => [
        ['Staff menu', 'Four screens: new delivery, today\'s deliveries, vehicle plates and courier performance.'],
        ['Order price', 'The amount in dinars is the only thing that needs to be typed.'],
        ['Selected courier', 'The selection is marked with colour and a tick, so a delivery is not assigned to the wrong person.'],
        ['Settings', 'Each staff member chooses which couriers appear in their own list, depending on the couriers\' shifts.'],
        ['Available couriers', 'Active couriers are shown as large buttons, so the choice takes a single tap.'],
        ['Creating the delivery', 'The delivery is saved with its assignment time, and the courier sees it in their list once the staff member creates the assignment.'],
    ],
],

'courier-mobile' => [
    'kicker' => 'On the road',
    'title'  => 'Every delivery in your pocket',
    'lead'   => 'On their phone, a courier sees only their own deliveries waiting to be handed over, laid out as cards with large buttons that are easy to use on the move. Once the order is delivered, a single tap closes the delivery.',
    'alt'    => 'The list of pending deliveries with timing labels on a courier\'s phone',
    'items'  => [
        ['Pending', 'The number of deliveries the courier is currently carrying.'],
        ['Refresh', 'The list is refreshed with a single tap.'],
        ['Price and status', 'The order amount and delivery status at the top of each card.'],
        ['Delivery time', 'Once a delivery takes longer than 15 minutes, a yellow label with the number of minutes appears on the card when the list is refreshed, and after 25 minutes a red one.'],
        ['Delivered', 'Delivery is confirmed with a single tap, and the delivery time is recorded automatically.'],
        ['Rejection', 'If the customer does not accept the order, the courier closes the delivery with a short explanation.'],
    ],
],

'timing' => [
    'kicker' => 'Delivery time',
    'title'  => 'Delays stand out at a glance',
    'lead'   => 'For every delivery, the application calculates how long it took in whole minutes, from assignment to hand-over. The thresholds are set around the way the pizzeria works, so the colour immediately shows which deliveries are running late.',
    'levels' => [
        ['up to 15 min', 'On time', 'A typical delivery - the table row and the courier\'s card carry no label.', 'ok'],
        ['16-25 min', 'Warning', 'A completed delivery that took longer than usual gets a yellow row in the table.', 'warn'],
        ['26 min or more', 'Late', 'Red highlights completed deliveries that took too long, so the owner can easily spot where delays occur.', 'danger'],
    ],
    'note' => 'On the courier\'s card the label appears while the delivery is still under way, so a delay is visible before hand-over. Rejected deliveries carry no timing label.',
],

'deliveries-desktop' => [
    'kicker' => 'Owner',
    'title'  => 'Every delivery in one place',
    'lead'   => 'The owner can see every delivery for any period and filter them by courier and status. Above the table is the total value of completed deliveries for the selected period, and deliveries that took too long are highlighted in colour.',
    'alt'    => 'The table of all deliveries with filters and highlighted late deliveries on a laptop',
    'items'  => [
        ['Filters', 'Date range, courier and status, in any combination.'],
        ['Earnings for the period', 'The total value of completed deliveries for the selected period and filters.'],
        ['Delay colours', 'Yellow and red rows highlight deliveries that took longer than 15 and 25 minutes respectively.'],
        ['New delivery', 'The owner can also assign a delivery, just like the counter staff.'],
        ['Status', 'Delivered, rejected or pending, with an icon and colour.'],
        ['Details and changes', 'Clicking a row opens all the delivery details, and the owner can edit or delete it.'],
    ],
],

'reports-desktop' => [
    'kicker' => 'Reports',
    'title'  => 'Performance of every courier',
    'lead'   => 'The courier report shows how many deliveries each courier made, how many were rejected and how long they took on average. A summary card comes last, and the overall reports give the same figures for the entire pizzeria.',
    'alt'    => 'The courier report with a card for each courier on a laptop',
    'items'  => [
        ['Period', 'A report for the selected period - from a single day to a whole month or longer.'],
        ['Courier', 'The whole team or a single courier.'],
        ['Courier card', 'Delivered, rejected and pending deliveries for each courier.'],
        ['Earnings', 'The total value of the deliveries the courier completed.'],
        ['Average time', 'The average delivery time, for comparing couriers.'],
        ['Total', 'A summary card for all couriers shown, highlighted in colour.'],
    ],
],

'mobile' => [
    'kicker' => 'On the phone',
    'title'  => 'Every user role is adapted for mobile',
    'lead'   => 'On a phone the menu slides in from the side, and tables and cards adapt to the narrow screen - the application is just as usable at the counter, in the car and away from the pizzeria.',
    'shots'  => [
        ['The daily vehicle plate record on a phone', 'Vehicle plates', 'At the start of a shift, staff enter the registration of the vehicle each courier drives. The plates are entered anew every day.'],
        ['Rejecting a delivery with a reason field on a phone', 'Rejection with a reason', 'A delivery cannot be rejected without an explanation, and the reason stays recorded with the delivery.'],
        ['A courier\'s delivery history and earnings on a phone', 'My deliveries', 'Couriers can see their own deliveries and earnings for the selected period.'],
        ['User management on the owner\'s phone', 'Users', 'The owner opens accounts, assigns roles and deactivates accounts, while the delivery history is kept.'],
    ],
],

'panels' => [
    'kicker' => 'Behind the scenes',
    'title'  => 'Roles, rules and technical foundation',
    'cards'  => [
        ['Roles and access', 'Each role sees only what it needs for the job:', [
            'owner: daily overview, users, all deliveries, plates and reports',
            'counter staff: new delivery, today\'s deliveries, plates and courier performance',
            'courier: only their own deliveries, today\'s and earlier ones',
            'counter staff can correct a delivery for up to ten minutes after assignment, and only while it is pending',
            'a deactivated account loses access, while its deliveries stay on record',
        ]],
        ['Technical foundation', 'The solutions were chosen around the pizzeria\'s daily work:', [
            'a web application built with Laravel and Vue, for computers, tablets and phones, with nothing to install',
            'access to the functions of each role is checked on the server, and rules also apply to each individual delivery',
            'delivery times and reports are calculated on the server, for any period',
            'deleted deliveries are archived rather than permanently removed from the database',
            'vehicle plates are stored by day, together with who entered them',
        ]],
    ],
],

'goal' => [
    'title' => 'Project goal',
    'text'  => [
        'The goal was for delivery tracking to stop being extra work. The counter staff, couriers and the owner all use the same application, but each in a view that matches their job, so every piece of information is created where the work actually happens.',
        'That is why the application is reduced to what really matters at busy times: two pieces of information for a new delivery, a single tap for hand-over and colours that show delays on their own. At the end of the day the owner has nothing to add up - the figures for each courier and for the whole pizzeria are already there.',
    ],
],

'style' => [
    'kicker' => 'UI/UX design',
    'title'  => 'Style guide',
    'text'   => [
        'The interface carries the KaluPizza brand colours: deep red is the main colour of the menu, buttons and table headers, while the gold from the logo marks section headings and summary cards. The background is light grey, and content sits on white cards with rounded corners.',
        'Status colours keep the same meaning throughout the application - green for delivered, yellow for a warning and red for delays and rejected deliveries. Text is set in Inter, with system fonts as a fallback, and buttons and fields are large enough to use with a finger.',
    ],
    'colors_title' => 'Colours',
    'colors' => [
        ['Deep red', 'Main colour and actions'],
        ['Gold', 'Section headings and summary cards'],
        ['Green', 'Delivered'],
        ['Yellow', 'Warning'],
        ['Red', 'Late and rejected'],
        ['Text', 'Body text'],
    ],
    'type_title'    => 'Typography',
    'fonts'         => [
        ['Inter', 'Headings, text and interface', 'head', [[400, 'Regular'], [500, 'Medium'], [600, 'SemiBold'], [700, 'Bold']]],
    ],
    'weights_title' => 'Weights',
    'sizes_title'   => 'Sizes',
    'size_label'    => 'Font size %d, line height %d',
],

/* Client quote: [text, full name, role]. null = the section is not rendered. */
'quote' => null,

],

];
