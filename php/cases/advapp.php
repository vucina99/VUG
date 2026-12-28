<?php
/**
 * VUG - case study AdvApp (šablon 'case', partials/project-case.php).
 * Dodato 2026-12-16: web aplikacija za advokatske kancelarije (kod u
 * C:\wamp64\www\Advokati - Laravel 8 + Vue 2, Bootstrap, FullCalendar, MySQL).
 * Stranica je u bojama i fontu aplikacije (css/case-advapp.css: tamnoplava
 * #1F3A68, Inter), ne u VUG paleti - VUG su samo meni, futer i traka za kontakt.
 *
 * Za razliku od VašTrener-a i Fit Sport-a, ovde nema brojki ('stats') - izmišljene
 * brojke ne pišemo, a broj modula ništa ne govori. Uređaji su izmešani (laptop,
 * telefon sa tačkama, red telefona), a sekcija 'clients' je nova: tekst o
 * prilagođavanju svakoj kancelariji + spisak kancelarija koje aplikaciju koriste.
 *
 * Strukturiran sadržaj (kao php/cases/fitsport.php), ne UI copy - zato nije u
 * lang/*.php. Ključevi u 'sr' i 'en' MORAJU biti identični. Kod tipova a/b je
 * broj stavke = broj bele tačke na slici.
 *
 * Slike: img/projects/advapp/<naziv>.webp (2x) + <naziv>-1x.webp (pola). Makete
 * su napravljene iz snimaka lokalno pokrenute aplikacije (http://127.0.0.1:8000,
 * 1440 @2x / 390 @3x) sa DEMO podacima iz seedera projekta - sva imena, brojevi
 * predmeta, registarske oznake i iznosi su IZMIŠLJENI; nazivi sudova i
 * osiguranja su stvarni javni nazivi institucija. Logo je tekstualni znak
 * „AdvApp.“ iz zaglavlja aplikacije.
 *
 * Činjenice su proverene u kodu (routes, kontroleri, migracije, Vue komponente).
 * Namerno se NE tvrdi: podsetnici/obaveštenja, sinhronizacija kalendara, izvoz u
 * Excel, veza ročišta sa predmetom, klijentski nalog - toga u kodu nema.
 * PROVERITI PRE OBJAVE:
 *   - da se kancelarije Gotovac, Maksimović i Stetex slažu da budu navedene i kako
 *     žele da im se ispiše naziv ('users' u sekciji 'offices');
 *   - stack ('MySQL' je izveden iz DATEDIFF upita u CaseController-u, 'AWS' je
 *     zadao korisnik 2026-12-18 - u kodu aplikacije se ne vidi);
 *   - 'quote' je null dok kancelarija ne da pravi citat.
 */
return [

'sections' => [
    ['id' => 'overview',        'type' => 'overview', 'bg' => 'light'],
    ['id' => 'home-desktop',    'type' => 'b', 'img' => '08-pocetna-desktop'],
    ['id' => 'cases-desktop',   'type' => 'b', 'img' => '03-predmeti-desktop', 'bg' => 'white'],
    ['id' => 'calendar-mobile', 'type' => 'a', 'img' => '04-rocista-mobilni'],
    ['id' => 'day-desktop',     'type' => 'b', 'img' => '05-dnevni-raspored-desktop', 'bg' => 'grey'],
    ['id' => 'claims-desktop',  'type' => 'b', 'img' => '06-vansudski-desktop'],
    ['id' => 'mobile',          'type' => 'c', 'bg' => 'white', 'imgs' => ['07-telefon-1', '07-telefon-2', '07-telefon-3', '07-telefon-4']],
    ['id' => 'offices',         'type' => 'clients', 'bg' => 'grey'],
    ['id' => 'panels',          'type' => 'panels', 'bg' => 'deep'],
    ['id' => 'goal',            'type' => 'goal',   'bg' => 'white'],
    ['id' => 'style',           'type' => 'style',  'bg' => 'light'],
    ['id' => 'quote',           'type' => 'quote',  'bg' => 'deep'],
],

'hero_img' => '01-hero-mockup',
'logo_img' => 'logo-advapp',
'stack'    => ['Laravel', 'Vue', 'Bootstrap', 'FullCalendar', 'MySQL', 'AWS'],

// Fontovi sa prvog ekrana (projekat.php ih preload-uje): sve je Inter (naslov
// „AdvApp“ je latin, uvod ima č/ć/š/ž - latin-ext).
'preload_fonts' => ['inter-latin', 'inter-latin-ext'],

/* Style guide: boje aplikacije (public/css/style.css u projektu Advokati). */
'colors' => ['#1F3A68', '#003366', '#0F9F6E', '#DC2626', '#0F172A', '#FFFFFF'],
'type_sizes' => [[28, 34], [18, 26], [16, 24], [14, 20], [13, 18], [12, 16]],

/* ═══════════════════════════════ SRPSKI ═══════════════════════════════ */
'sr' => [

'meta_title'       => 'AdvApp | Aplikacija za advokatske kancelarije | VUG Digital Agency',
'meta_description' => 'AdvApp je web aplikacija za advokatske kancelarije: predmeti po vrsti postupka, kalendar ročišta, vansudski odštetni zahtevi i dokumenta na jednom mestu.',

'hero' => [
    'kicker'    => 'Web aplikacija · Predmeti · Ročišta',
    'lead'      => 'AdvApp je web aplikacija za vođenje advokatske kancelarije. Predmeti razvrstani prema vrsti postupka, kalendar ročišta, vansudski odštetni zahtevi i dokumentacija nalaze se na jednom mestu, dostupni sa računara i telefona. Aplikaciju za svaku kancelariju prilagođavamo posebno, a već je koriste Advokat Gotovac, Janko Maksimović, agencija Stetex i druge kancelarije.',
    'alt'       => 'AdvApp prikazan na laptopu i telefonu',
    'delivered' => ['UI/UX dizajn', 'Web aplikacija', 'Responzivni dizajn', 'Prilagođavanje svakoj kancelariji', 'Prenos postojećih evidencija'],
],

'overview' => [
    'logo_alt' => 'AdvApp logo',
    'text' => [
        'Advokatska kancelarija svakodnevno radi sa velikim brojem predmeta, ročišta i dokumenata. Kada se parnični predmeti vode u jednoj tabeli, odštetni zahtevi u drugoj, a ročišta u rokovniku, i za jednostavno pitanje - koje ročište je sutra i u kojoj sudnici - potrebno je proveriti više izvora.',
        'AdvApp sve te podatke objedinjuje u jednoj web aplikaciji. Predmeti se vode prema vrsti postupka - parnični, krivični, prekršajni, izvršni i ostali - i svaka vrsta ima polja koja su za nju važna. Ročišta se prate kroz kalendar i dnevni raspored, a vansudski odštetni zahtevi imaju posebnu evidenciju u kojoj se prati ceo tok, od fotografisanja štete do isplate.',
        'Aplikacija se ne isporučuje kao gotov paket. Vrste predmeta, polja, šifarnik institucija i foldere za dokumenta prilagođavamo radu svake kancelarije, a postojeće evidencije iz Excel tabela možemo preneti u aplikaciju, tako da tim nastavlja rad sa dosadašnjim predmetima.',
        'AdvApp radi u pregledaču, na računaru i na telefonu, bez instalacije. Naloge zaposlenima otvara administrator kancelarije, a aplikacija razlikuje dve uloge: administratora i zaposlenog.',
    ],
    // Vidljiva napomena (preporuka iz Codex pregleda): na snimcima su imena, tablice i iznosi -
    // kod aplikacije za advokate posetilac ne sme da pomisli da su to podaci stvarnih klijenata.
    'note' => 'Podaci prikazani na snimcima ekrana su izmišljeni i služe za demonstraciju rada aplikacije.',
],

'home-desktop' => [
    'kicker' => 'Početna strana',
    'title'  => 'Brzi pregled rada kancelarije',
    'lead'   => 'Odmah posle prijave vidi se koliko predmeta kancelarija vodi, koja su ročišta zakazana za danas i šta je čeka u narednim danima. Sa početne strane do predmeta, vansudskih predmeta i kalendara ročišta stiže se jednim klikom.',
    'alt'    => 'Početna strana aplikacije AdvApp sa brzim pregledom i današnjim ročištima na laptopu',
    'items'  => [
        ['Pozdrav i datum', 'Ime prijavljenog korisnika i pregled kancelarije za tekući dan.'],
        ['Brzi pregled', 'Četiri podatka na prvi pogled: broj predmeta, vansudskih predmeta, ročišta danas i ročišta u narednih sedam dana.'],
        ['Moduli', 'Interaktivne kartice vode direktno do predmeta, vansudskih predmeta i ročišta, a administrator ovde vidi i institucije, zaposlene i foldere.'],
        ['Sva ročišta', 'Jednim klikom otvara se kompletan raspored ročišta za današnji dan.'],
        ['Današnja ročišta', 'Ročišta poređana po vremenu, sa strankama, institucijom, sudnicom i brojem predmeta.'],
    ],
],

'cases-desktop' => [
    'kicker' => 'Predmeti',
    'title'  => 'Svaka vrsta postupka ima svoja polja',
    'lead'   => 'Parnični, krivični, prekršajni, izvršni i ostali predmeti vode se u zasebnim karticama. U zavisnosti od vrste predmeta menjaju se polja, filteri za pretragu i kolone u tabeli: kod parnice su to sud, tužilac i tuženi, kod izvršenja izvršni poverilac i izvršni dužnik, a kod krivičnog postupka oštećeni i okrivljeni.',
    'alt'    => 'Lista parničnih predmeta sa pretragom na laptopu',
    'items'  => [
        ['Vrste predmeta', 'Parnični, krivični, prekršajni, izvršni i ostali predmeti, svaki u svojoj kartici.'],
        ['Filteri prema vrsti predmeta', 'Izborom vrste predmeta menjaju se i filteri za pretragu i kolone u tabeli: kod parnice se traži po tužiocu, tuženom i registarskim oznakama, kod izvršenja po izvršnom poveriocu i dužniku, a kod ostalih predmeta po P broju i arhivskom broju.'],
        ['Pretraga i novi predmet', 'Pretraga radi po više polja odjednom, a novi predmet automatski dobija sledeći broj u kancelariji.'],
        ['Registarske oznake', 'Za parnične predmete mogu se evidentirati i registarske oznake vozila.'],
        ['Sud iz šifarnika', 'Sud se bira iz šifarnika institucija, u kome su sudovi, tužilaštva, izvršitelji, osiguranja i javni beležnici.'],
        ['Izmena predmeta', 'Predmet se otvara u prozoru sa svim podacima, formatiranom beleškom i priloženim dokumentima.'],
    ],
],

'calendar-mobile' => [
    'kicker' => 'Ročišta na telefonu',
    'title'  => 'Kalendar ročišta',
    'lead'   => 'Kalendar za svaki radni dan prikazuje broj zakazanih ročišta, a dodir na dan otvara raspored tog dana. Ročište se može pronaći i bez listanja kalendara, po imenu prve stranke ili broju predmeta u kancelariji.',
    'alt'    => 'Kalendar ročišta za decembar na telefonu',
    'items'  => [
        ['Brza pretraga', 'Pretraga po imenu prve stranke ili broju predmeta u kancelariji prikazuje samo današnja i buduća ročišta.'],
        ['Mesec po mesec', 'Strelice za prethodni i sledeći mesec i dugme „Danas“ za povratak na tekući mesec.'],
        ['Radni dani', 'Kalendar prikazuje dane od ponedeljka do petka, bez vikenda.'],
        ['Broj ročišta po danu', 'Na svakom danu stoji broj zakazanih ročišta, a protekli dani su prikazani bleđe.'],
        ['Danas', 'Tekući dan je istaknut, pa je današnji raspored uvek na dohvat ruke.'],
    ],
],

'day-desktop' => [
    'kicker' => 'Dnevni raspored',
    'title'  => 'Sva ročišta jednog dana',
    'lead'   => 'Izborom dana u kalendaru otvara se raspored ročišta poređan po vremenu: institucija, sudnica, stranke, broj predmeta i zaposleni koji je zadužen za ročište. Raspored se jednim klikom izvozi u PDF.',
    'alt'    => 'Raspored ročišta za izabrani dan sa filterima na laptopu',
    'items'  => [
        ['Izabrani dan', 'Datum rasporeda i dugme za povratak na kalendar.'],
        ['Filteri', 'Institucija, broj u kancelariji i stranke, sa padajućim listama stranaka koje tog dana imaju ročište.'],
        ['Izvoz u PDF', 'Raspored dana spreman za štampu, sa vremenom, sudnicom, strankama i oznakom prisustva.'],
        ['Prisustvo', 'Crveni kružić označava ročište koje još nije odrađeno, a zeleni ročište koje je odrađeno. Status se menja klikom na kružić, uz potvrdu.'],
        ['Sudnica', 'Uz vreme i instituciju prikazuje se i broj sudnice, ako je unet.'],
        ['Stranke i broj predmeta', 'Obe stranke u postupku i broj predmeta u kancelariji, za svako ročište.'],
    ],
],

'claims-desktop' => [
    'kicker' => 'Vansudski predmeti',
    'title'  => 'Odštetni zahtevi od nezgode do isplate',
    'lead'   => 'Vansudski odštetni zahtevi imaju posebnu evidenciju u obliku tabele, nalik onima u kojima je kancelarija do tada vodila ove podatke. Svaki zahtev je jedan red - vozilo, oštećeni, osiguranje, datumi, iznosi i status - a vrednosti se menjaju direktno u tabeli.',
    'alt'    => 'Tabela vansudskih odštetnih zahteva sa datumima, rokom i statusom na laptopu',
    'items'  => [
        ['Novi zahtev', 'Novi red se dodaje jednim klikom i popunjava direktno u tabeli.'],
        ['Tok obrade', 'Datumi fotografisanja vozila, slanja veštaku, nalaza i prijave osiguranju, redom kojim se predmet odvija.'],
        ['Izmena u tabeli', 'Dvoklikom na polje podaci se menjaju direktno u tabeli, a unos teksta potvrđuje se tasterom Enter.'],
        ['Iznosi', 'Troškovi veštaka, traženi i isplaćeni iznos i provizija, u istom redu sa ostalim podacima o zahtevu.'],
        ['Rok', 'Broj dana od prijave osiguranju. Od 15. dana polje postaje žuto, a od 45. crveno.'],
        ['Status', 'Gde se zahtev trenutno nalazi - na primer u obradi, kod veštaka, prijavljen osiguranju ili isplaćen.'],
    ],
],

'mobile' => [
    'kicker' => 'Na telefonu',
    'title'  => 'Predmeti i ročišta i van kancelarije',
    'lead'   => 'Aplikacija je prilagođena telefonu, pa su raspored ročišta i podaci o predmetima dostupni i u sudu, između dva ročišta.',
    'shots'  => [
        ['Lista parničnih predmeta na telefonu', 'Predmeti', 'Tabela predmeta pomera se vodoravno, a pretraga stoji iznad nje.'],
        ['Raspored ročišta za izabrani dan na telefonu', 'Raspored dana', 'Vreme, institucija i sudnica za svako ročište, uz izvoz rasporeda u PDF.'],
        ['Tabela vansudskih predmeta na telefonu', 'Vansudski predmeti', 'Ista evidencija odštetnih zahteva kao na računaru, sa oštećenim i osiguranjem za svaki zahtev.'],
        ['Detaljni filter vansudskih predmeta na telefonu', 'Detaljni filter', 'Pretraga po registarskim oznakama, statusu, broju štete, periodu fotografisanja i roku.'],
    ],
],

'offices' => [
    'kicker'      => 'Prilagođavanje',
    'title'       => 'Prilagođena svakoj kancelariji',
    'text'        => [
        'Svaka kancelarija ima svoj način rada, pa AdvApp prilagođavamo svakoj advokatskoj kancelariji posebno. Zajedno sa njenim timom utvrđujemo koje vrste predmeta vodi, koje podatke evidentira i koji su joj pregledi potrebni u svakodnevnom radu, a na osnovu toga prilagođavamo polja, šifarnike i strukturu foldera za dokumenta.',
        'Postojeće evidencije iz Excel tabela možemo preneti u aplikaciju, čime se izbegava ponovno unošenje podataka.',
    ],
    'users_title' => 'AdvApp već koriste',
    'users'       => ['Advokat Gotovac', 'Janko Maksimović', 'Agencija Stetex'],
    'more'        => 'i druge advokatske kancelarije.',
],

'panels' => [
    'kicker' => 'Iza scene',
    'title'  => 'Administracija i tehnička osnova',
    'cards'  => [
        ['Administracija', 'Administrator kancelarije samostalno uređuje podatke sa kojima tim radi:', [
            'nalozi zaposlenih i dve uloge: administrator i zaposleni',
            'šifarnik institucija: sudovi, tužilaštva, izvršitelji, osiguranja i javni beležnici',
            'deaktiviranje institucija umesto brisanja, uz očuvane postojeće predmete',
            'folderi za razvrstavanje dokumenata vansudskih predmeta',
            'izmena osnovnih podataka i brisanje predmeta i ročišta, rezervisani za administratora',
        ]],
        ['Tehnička osnova', 'Tehnička rešenja izabrana su prema svakodnevnom radu kancelarije:', [
            'web aplikacija koja radi u pregledaču, na računaru i na telefonu, bez instalacije',
            'kalendar ročišta zasnovan na biblioteci FullCalendar',
            'izvoz dnevnog rasporeda u PDF, sa ispravnim prikazom slova č, ć, đ, š i ž',
            'dokumenta se preuzimaju preko potpisanih linkova ograničenog trajanja',
            'prenos postojećih evidencija iz Excel tabela u aplikaciju',
        ]],
    ],
],

'goal' => [
    'title' => 'Cilj projekta',
    'text'  => [
        'Cilj je bio da kancelarija sve predmete, ročišta i odštetne zahteve vodi na jednom mestu umesto u više odvojenih tabela, i da svaki podatak bude dostupan odmah - u kancelariji, u sudu ili na putu.',
        'Zato smo aplikaciju osmislili prema svakodnevnim potrebama advokata i saradnika: polja zavise od vrste postupka, pretraga koristi podatke koje kancelarija već vodi, a dnevni raspored ročišta dostupan je za pregled na ekranu i za štampu.',
        'Podjednako važno bilo je da se aplikacija lako prilagodi svakoj sledećoj kancelariji. Vrste predmeta, polja, šifarnici i folderi menjaju se prema potrebama kancelarije, dok osnova aplikacije ostaje ista.',
    ],
],

'style' => [
    'kicker' => 'UI/UX dizajn',
    'title'  => 'Style guide',
    'text'   => [
        'Interfejs je namerno smiren: svetlosiva podloga, bele kartice i tamnoplava kao glavna boja. Aplikacija je radni alat, pa čitljivost ima prednost nad ukrasima. Boje nose značenje - zelena za dodavanje, crvena za zahteve koji dugo čekaju i za brisanje, a tamnoplava za zaglavlja tabela i glavne akcije.',
        'Ceo interfejs koristi Inter, font napravljen za ekrane, koji ostaje čitljiv i u gustim tabelama sa mnogo kolona. Nazivi polja ispisani su velikim slovima, pa se u formama i tabelama jasno razlikuju od unetih podataka.',
    ],
    'colors_title' => 'Boje',
    'colors' => [
        ['Tamnoplava', 'Glavna boja i akcije'],
        ['Teget', 'Zaglavlja tabela'],
        ['Zelena', 'Dodavanje i potvrda'],
        ['Crvena', 'Rok i brisanje'],
        ['Tekst', 'Osnovni tekst'],
        ['Bela', 'Kartice i forme'],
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

'meta_title'       => 'AdvApp | Web application for law firms | VUG Digital Agency',
'meta_description' => 'AdvApp is a web application for law firms: cases by type of proceedings, a hearing calendar, out-of-court compensation claims and documents in one place.',

'hero' => [
    'kicker'    => 'Web application · Cases · Hearings',
    'lead'      => 'AdvApp is a web application for running a law firm. Cases of every type, the hearing calendar, out-of-court compensation claims and case documents are kept in one place, available on both computers and phones. We customise the application for each law firm individually, and it is already used by Advokat Gotovac, Janko Maksimović, the Stetex agency and other firms.',
    'alt'       => 'AdvApp shown on a laptop and a phone',
    'delivered' => ['UI/UX design', 'Web application', 'Responsive design', 'Customisation for each firm', 'Migration of existing records'],
],

'overview' => [
    'logo_alt' => 'AdvApp logo',
    'text' => [
        'A law firm deals with a large number of cases, hearings and documents every day. When civil cases are kept in one spreadsheet, compensation claims in another and hearings in a diary, even a simple question - which hearing is tomorrow, and in which courtroom - means checking several sources.',
        'AdvApp brings all of this information together in a single web application. Cases are organised by type of proceedings - civil, criminal, misdemeanour, enforcement and other - and each type has the fields that matter for it. Hearings are followed through a calendar and a daily schedule, while out-of-court compensation claims have a dedicated register that tracks the whole process, from photographing the damage to payment.',
        'The application is not an off-the-shelf package. We adapt the case types, fields, institution directory and document folders to the way each firm works, and can migrate existing records from Excel spreadsheets into the application, so the team carries on with its current cases.',
        'AdvApp runs in the browser, on computers and phones, with nothing to install. Staff accounts are created by the firm\'s administrator, and the application distinguishes between two roles: administrator and staff member.',
    ],
    'note' => 'The records shown in the screenshots are fictional and are used to demonstrate the application.',
],

'home-desktop' => [
    'kicker' => 'Dashboard',
    'title'  => 'The firm at a glance',
    'lead'   => 'As soon as they sign in, users can see how many cases the firm is handling, which hearings are scheduled for today and what lies ahead in the coming days. Cases, out-of-court cases and the hearings calendar are all one click away.',
    'alt'    => 'The AdvApp dashboard with a quick overview and today\'s hearings on a laptop',
    'items'  => [
        ['Welcome and date', 'The signed-in user\'s name and an overview of the firm for the current day.'],
        ['Quick overview', 'Four figures at a glance: cases, out-of-court cases, hearings today and hearings over the next seven days.'],
        ['Modules', 'Interactive cards lead straight to cases, out-of-court cases and hearings, and the administrator also sees institutions, staff and folders here.'],
        ['All hearings', 'A single click opens the complete hearing schedule for the day.'],
        ['Today\'s hearings', 'Hearings in chronological order, with the parties, institution, courtroom and case reference.'],
    ],
],

'cases-desktop' => [
    'kicker' => 'Cases',
    'title'  => 'Every type of proceedings has its own fields',
    'lead'   => 'Civil, criminal, misdemeanour, enforcement and other cases are kept on separate tabs. The fields, search filters and table columns vary by case type: civil cases record the court, claimant and defendant, enforcement cases the creditor and debtor, and criminal cases the injured party and the accused.',
    'alt'    => 'The list of civil cases with search on a laptop',
    'items'  => [
        ['Case types', 'Civil, criminal, misdemeanour, enforcement and other cases, each on its own tab.'],
        ['Filters for each case type', 'Choosing a case type also changes the search filters and the table columns: civil cases are searched by claimant, defendant and registration plates, enforcement cases by creditor and debtor, and other cases by P number and archive number.'],
        ['Search and new cases', 'Searches can combine several fields, and a new case is automatically given the next office reference.'],
        ['Registration plates', 'Civil cases can also record vehicle registration plates.'],
        ['Court from the directory', 'The court is selected from the institution directory, which covers courts, prosecutors\' offices, enforcement officers, insurers and notaries.'],
        ['Editing a case', 'A case opens in a window with all its details, a formatted note and the attached documents.'],
    ],
],

'calendar-mobile' => [
    'kicker' => 'Hearings on a phone',
    'title'  => 'Hearing calendar',
    'lead'   => 'For every working day, the calendar shows the number of scheduled hearings, and tapping a day opens that day\'s schedule. A hearing can also be found without browsing the calendar, by the first party\'s name or the office reference.',
    'alt'    => 'The December hearing calendar on a phone',
    'items'  => [
        ['Quick search', 'Searching by the first party\'s name or the office reference shows only today\'s and upcoming hearings.'],
        ['Month by month', 'Arrows for the previous and next month, and a "Today" button to return to the current month.'],
        ['Working days', 'The calendar shows Monday to Friday, without weekends.'],
        ['Hearings per day', 'Each day shows the number of scheduled hearings, and past days are shown in a lighter shade.'],
        ['Today', 'The current day is highlighted, so today\'s schedule is always within easy reach.'],
    ],
],

'day-desktop' => [
    'kicker' => 'Daily schedule',
    'title'  => 'Every hearing on a given day',
    'lead'   => 'Selecting a day in the calendar opens that day\'s hearings in order of time: institution, courtroom, parties, case reference and the staff member responsible for the hearing. The schedule can be exported to PDF with a single click.',
    'alt'    => 'The hearing schedule for a selected day with filters on a laptop',
    'items'  => [
        ['Selected day', 'The date of the schedule and a button to return to the calendar.'],
        ['Filters', 'Institution, office reference and parties, with drop-down lists of the parties who have a hearing that day.'],
        ['PDF export', 'The day\'s schedule ready to print, with times, courtrooms, parties and attendance.'],
        ['Attendance', 'A red dot marks a hearing that has not yet taken place, and a green dot one that has been completed. The status is changed by clicking the dot, after confirmation.'],
        ['Courtroom', 'The courtroom number appears alongside the time and institution, when it has been entered.'],
        ['Parties and case reference', 'Both parties to the proceedings and the office reference, for every hearing.'],
    ],
],

'claims-desktop' => [
    'kicker' => 'Out-of-court cases',
    'title'  => 'Compensation claims from accident to payment',
    'lead'   => 'Out-of-court compensation claims have a dedicated register in the form of a table, similar to the spreadsheets the firm previously used for this information. Each claim is one row - vehicle, injured party, insurer, dates, amounts and status - and values are edited directly in the table.',
    'alt'    => 'The table of out-of-court compensation claims with dates, deadline and status on a laptop',
    'items'  => [
        ['New claim', 'A new row is added with a single click and filled in directly in the table.'],
        ['Claim progress', 'The dates the vehicle was photographed, the file was sent to the expert, the report was issued and the claim was filed with the insurer, in the order the case unfolds.'],
        ['Editing in the table', 'Double-click a field to edit it directly in the table; text changes are saved with the Enter key.'],
        ['Amounts', 'Expert costs, the amount claimed, the amount paid and the commission, in the same row as the rest of the claim.'],
        ['Deadline', 'The number of days since the claim was filed with the insurer. The field turns yellow from day 15 and red from day 45.'],
        ['Status', 'Where each claim currently stands - for example in progress, with the expert, filed with the insurer or paid.'],
    ],
],

'mobile' => [
    'kicker' => 'On a phone',
    'title'  => 'Cases and hearings outside the office',
    'lead'   => 'The application is adapted for phones, so the hearing schedule and case details are also available at court, between two hearings.',
    'shots'  => [
        ['The list of civil cases on a phone', 'Cases', 'The case table scrolls sideways, with the search panel above it.'],
        ['The hearing schedule for a selected day on a phone', 'Daily schedule', 'Time, institution and courtroom for every hearing, with PDF export of the schedule.'],
        ['The out-of-court claims table on a phone', 'Out-of-court cases', 'The same register of compensation claims as on a computer, with the injured party and insurer for each claim.'],
        ['The detailed filter for out-of-court cases on a phone', 'Detailed filter', 'Search by registration plate, status, claim number, period in which the damage was photographed and deadline.'],
    ],
],

'offices' => [
    'kicker'      => 'Customisation',
    'title'       => 'Customised for every firm',
    'text'        => [
        'Every firm works in its own way, so we customise AdvApp for each law firm individually. Working with the firm\'s team, we establish which types of cases it handles, what information it records and which views it needs for its daily work, and then adapt the fields, directories and document folders accordingly.',
        'We can also migrate existing records from Excel spreadsheets, saving the team from entering the same information again.',
    ],
    'users_title' => 'AdvApp is already used by',
    'users'       => ['Advokat Gotovac', 'Janko Maksimović', 'Agencija Stetex'],
    'more'        => 'and other law firms.',
],

'panels' => [
    'kicker' => 'Behind the scenes',
    'title'  => 'Administration and technical foundations',
    'cards'  => [
        ['Administration', 'The firm\'s administrator manages the information the team works with:', [
            'staff accounts and two roles: administrator and staff member',
            'an institution directory: courts, prosecutors\' offices, enforcement officers, insurers and notaries',
            'institutions are deactivated rather than deleted, so existing cases are preserved',
            'folders for sorting the documents of out-of-court cases',
            'editing the details of cases and hearings and deleting them, reserved for the administrator',
        ]],
        ['Technical foundations', 'The technical choices follow the firm\'s day-to-day work:', [
            'a web application that runs in the browser, on computers and phones, with nothing to install',
            'a hearing calendar built on the FullCalendar library',
            'PDF export of the daily schedule, with Serbian characters such as č, ć, đ, š and ž displayed correctly',
            'documents are downloaded through signed links with a limited lifetime',
            'migration of existing records from Excel spreadsheets into the application',
        ]],
    ],
],

'goal' => [
    'title' => 'Project goal',
    'text'  => [
        'The goal was for the firm to keep all of its cases, hearings and compensation claims in one place instead of several separate spreadsheets, with every piece of information available straight away - at the office, at court or on the move.',
        'That is why we designed the application around the daily work of lawyers and their colleagues: fields vary by type of proceedings, searches use information the firm already records, and the daily hearing schedule can be viewed on screen or printed.',
        'It was just as important that the application could be easily adapted for every new firm. Case types, fields, directories and folders change with each firm\'s needs, while the core of the application stays the same.',
    ],
],

'style' => [
    'kicker' => 'UI/UX design',
    'title'  => 'Style guide',
    'text'   => [
        'The interface is deliberately calm: a light grey background, white cards and dark blue as the main colour. The application is a working tool, so readability takes priority over decoration. Colours carry meaning - green for adding, red for long-pending claims and deletion, and dark blue for table headers and the main actions.',
        'The whole interface uses Inter, a typeface designed for screens that stays legible even in dense tables with many columns. Field labels are set in capitals, so they stand out clearly from the data entered in forms and tables.',
    ],
    'colors_title' => 'Colours',
    'colors' => [
        ['Dark blue', 'Main colour and actions'],
        ['Navy', 'Table headers'],
        ['Green', 'Adding and confirmation'],
        ['Red', 'Deadlines and deletion'],
        ['Text', 'Body text'],
        ['White', 'Cards and forms'],
    ],
    'type_title'    => 'Typography',
    'fonts'         => [
        ['Inter', 'Headings, body text and interface', 'head', [[400, 'Regular'], [500, 'Medium'], [600, 'SemiBold'], [700, 'Bold']]],
    ],
    'weights_title' => 'Weights',
    'sizes_title'   => 'Sizes',
    'size_label'    => 'Font size %d, line height %d',
],

'quote' => null,

],
];
