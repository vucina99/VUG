<?php
/**
 * VUG - case study Tara (šablon 'case', partials/project-case.php).
 * Dodato 2026-12-21: online prodavnica brenda Tara (taraorg.com, Instagram
 * @tara.naturalco) - biljni namazi i voćne kaše porodičnog gazdinstva iz Kačareva.
 * Izrađena na Shopify-ju (tema „Flow“ prilagođena brendu); u futeru sajta klijenta
 * stoji „Designed & developed by VUG Digital Agency“. Stranica je u bojama i fontovima
 * brenda (css/case-tara.css: maslinasta #858E2B iz znaka, Instrument Sans + Figtree).
 *
 * Priča je „od police do kutije po izboru“: početna sa dve linije proizvoda, red
 * telefona sa ukusima (boja ambalaže nosi prodavnicu), stranica proizvoda, pa glavna
 * funkcija „Sastavi svoju kutiju“ (laptop + 'flow' sa tri telefona jedne kupovine),
 * veleprodaja na telefonu. Nema 'stats' - izmišljene brojke ne pišemo.
 *
 * Tekst je nacrt modela Gemini (gemini-flash-lite-latest, besplatni nivo, 2026-12-21),
 * koji je Claude proverio i ispravio. Strukturiran sadržaj, ne UI copy - zato nije u
 * lang/*.php. Ključevi u 'sr' i 'en' MORAJU biti identični. Kod tipova a/b je broj
 * stavke = broj bele tačke na slici, pa redosled stavki NE sme da se menja nezavisno
 * od slike.
 *
 * Slike: img/projects/tara/<naziv>.webp (2x) + <naziv>-1x.webp (pola). Makete su iz
 * snimaka ŽIVOG sajta (headless Chrome 1440 @2x / 390 @3x, 2026-12-21); kutija je
 * sastavljena i dodata u korpu u pregledaču za snimanje (bez porudžbine). Na telefonu
 * je sakrivena traka iznad lepljivog zaglavlja (snimak je isečen 38 px odozgo), a panel
 * kutije je pomeren da se vidi dugme „Dodaj u korpu“.
 *
 * Činjenice (provereno na taraorg.com 2026-12-21): 8 ukusa namaza (pakovanje 10 x 50 g),
 * 4 voćne kaše (pakovanje 5 kom), kutija od 10 namaza po izboru (isti ukus više puta,
 * korpa aktivna tek na 10/10, sastav po ukusima u korpi), cena po 50 g, obavezna
 * potvrda veličine pakovanja, dostava samo u Srbiji, besplatna preko 2.000 din, lično
 * preuzimanje u Kačarevu, veleprodaja sa formom, FAQ, blog, hCaptcha na formama.
 * Namerno se NE tvrdi: „organski“ (nema podatka o sertifikatu), zdravstvene tvrdnje,
 * prodaja i posete, kartično plaćanje, rokovi isporuke, da je VUG radio brend,
 * ambalažu ili fotografije, da je kutija naš kod (na sajtu je klasa `fsb__*`, verovatno
 * aplikacija), cene proizvoda (menjaju se).
 * PROVERITI PRE OBJAVE: da se klijent slaže sa objavom; stack; 'quote' je null.
 */
return [

'sections' => [
    ['id' => 'overview',  'type' => 'overview', 'bg' => 'light'],
    ['id' => 'home',      'type' => 'b', 'img' => '03-pocetna-desktop'],
    ['id' => 'flavours',  'type' => 'c', 'bg' => 'grey', 'imgs' => ['04-ukusi-1', '04-ukusi-2', '04-ukusi-3', '04-ukusi-4']],
    ['id' => 'product',   'type' => 'b', 'img' => '05-proizvod-desktop', 'bg' => 'white'],
    ['id' => 'box',       'type' => 'b', 'img' => '06-kutija-desktop'],
    ['id' => 'flow',      'type' => 'flow', 'bg' => 'white', 'imgs' => ['07-tok-1', '07-tok-2', '07-tok-3']],
    ['id' => 'wholesale', 'type' => 'a', 'img' => '08-veleprodaja-mobilni', 'bg' => 'grey'],
    ['id' => 'panels',    'type' => 'panels', 'bg' => 'deep'],
    ['id' => 'goal',      'type' => 'goal',   'bg' => 'white'],
    ['id' => 'style',     'type' => 'style',  'bg' => 'light'],
    ['id' => 'quote',     'type' => 'quote',  'bg' => 'deep'],
],

'hero_img'  => '01-hero-mockup',
'logo_img'  => 'logo-tara',
'instagram' => 'tara.naturalco', // nalog klijenta (zahtev 2026-12-21); u herou stoji pored linka ka sajtu
'stack'     => ['Shopify'], // tema Flow prilagođena brendu; ostale tehnologije dodati tek kad ih korisnik potvrdi

// Fontovi sa prvog ekrana (projekat.php ih preload-uje): naslovi Instrument Sans, tekst Figtree.
'preload_fonts' => ['instrument-sans-latin', 'figtree-latin'],

/* Style guide: boje teme na taraorg.com (maslinasta traka i futer, tekst i dugmad,
   narandžasti brojač kutije, svetlosive pozadine fotografija). */
'colors' => ['#858E2B', '#242424', '#FFA842', '#F7F7F7', '#FFFFFF'],
'type_sizes' => [[48, 56], [36, 44], [24, 32], [16, 26], [14, 22]],

/* ═══════════════════════════════ SRPSKI ═══════════════════════════════ */
'sr' => [

'meta_title'       => 'Tara | Online prodavnica biljnih namaza | VUG Digital Agency',
'meta_description' => 'Shopify online prodavnica za brend Tara - biljne namaze i voćne kaše iz Kačareva - sa funkcijom za sastavljanje sopstvene kutije od 10 namaza.',

'hero' => [
    'kicker'    => 'Online prodavnica · Shopify · Brend hrane',
    'lead'      => 'Online prodavnica za brend Tara, pod kojim porodično gazdinstvo iz Kačareva proizvodi biljne namaze i voćne kaše. Prodavnica prenosi prepoznatljiv izgled ambalaže na ekran, vodi kupca kroz dve linije proizvoda i omogućava mu da sam sastavi kutiju od 10 namaza po izboru.',
    'alt'       => 'Početna strana prodavnice Tara na laptopu i stranica biljnog namaza od brokolija na telefonu',
    'delivered' => ['UI/UX dizajn', 'Shopify prodavnica', 'Sastavi svoju kutiju', 'Veleprodaja', 'Responzivni dizajn'],
],

'overview' => [
    'logo_alt' => 'Tara logo',
    'text' => [
        'Tara je brend porodičnog gazdinstva iz Kačareva, koje se više od 30 godina bavi poljoprivredom i koje je počelo proizvodnjom mleka. Iz želje da ponude zdraviju i prirodniju hranu nastali su biljni namazi i voćne kaše, koje brend predstavlja kao proizvode bez dodatog šećera, konzervansa i veštačkih sastojaka.',
        'Zadatak je bio da kvalitet i karakter ovog proizvođača dobiju jasnu i preglednu online prodavnicu. Po zahtevu klijenta, prodavnica je izrađena na platformi Shopify, na temi Flow koju smo prilagodili brendu - bojama, fontovima, rasporedu stranica i sadržaju - tako da fotografije proizvoda i šarena ambalaža budu u prvom planu.',
        'Prodavnica obuhvata obe linije proizvoda, stranice proizvoda sa svim podacima o sastavu i pakovanju, funkciju za sastavljanje kutije po izboru, stranicu za veleprodaju i informativne sadržaje, od priče o gazdinstvu do čestih pitanja i bloga.',
    ],
],

'home' => [
    'kicker' => 'Početna strana',
    'title'  => 'Dve linije proizvoda, dva jasna ulaza',
    'lead'   => 'Početna strana posetioca odmah vodi ka dve linije proizvoda - biljnim namazima i voćnim kašama. Ispod su nizovi proizvoda u kojima se iz fotografije pakovanja vidi šta se kupuje.',
    'alt'    => 'Početna strana prodavnice Tara sa linijama biljnih namaza i voćnih kaša na laptopu',
    'items'  => [
        ['Glavni meni', 'Prodavnica sa kategorijama proizvoda i Informacije sa stranicama o brendu.'],
        ['Biljni namazi', 'Ulaz u liniju od osam ukusa biljnih namaza, u pakovanjima od po 10 komada.'],
        ['Kartica proizvoda', 'Fotografija pakovanja u nizu proizvoda - kupac odmah vidi šta kupuje.'],
        ['Naziv i cena', 'Ispod svakog proizvoda stoje naziv, veličina pakovanja i cena.'],
        ['Pretraga, nalog i korpa', 'Ikonice u zaglavlju, dostupne na svakoj stranici prodavnice.'],
        ['Voćne kaše', 'Ulaz u liniju od četiri voćne kaše na bazi jabuke, u pakovanjima od po pet komada.'],
    ],
],

'flavours' => [
    'kicker' => 'Ukusi',
    'title'  => 'Svaki ukus ima svoju boju',
    'lead'   => 'Ambalaža svakog ukusa ima svoju boju, a prodavnica je tako i prikazuje - od kartice u nizu do stranice proizvoda. Kupac ukus prepoznaje po pakovanju, isto kao na polici.',
    'shots'  => [
        ['Stranica biljnog namaza od paprike na telefonu', 'Paprika', 'Crveno pakovanje biljnog namaza, sa cenom po 50 g i podacima o dostavi.'],
        ['Stranica biljnog namaza od spanaća na telefonu', 'Spanać', 'Tamnozeleno pakovanje i ista lista podataka kao kod svih namaza.'],
        ['Stranica voćne kaše od jabuke i banane na telefonu', 'Jabuka i banana', 'Voćne kaše se prodaju u pakovanju od pet komada, sa cenom po 100 g.'],
        ['Stranica voćne kaše od jabuke i suve šljive na telefonu', 'Jabuka i suva šljiva', 'Plava kutija za ukus sa suvom šljivom, prepoznatljiva već na prvi pogled.'],
    ],
],

'product' => [
    'kicker' => 'Stranica proizvoda',
    'title'  => 'Sve o proizvodu na jednom mestu',
    'lead'   => 'Na stranici proizvoda kupac pre kupovine vidi pakovanje, cenu i uslove dostave, a ispod se otvaraju opis, sastojci, nutritivne vrednosti i način čuvanja. Pre dodavanja u korpu potvrđuje da je razumeo veličinu pakovanja.',
    'alt'    => 'Stranica biljnog namaza od brokolija sa galerijom, cenom i dugmetom za dodavanje u korpu na laptopu',
    'items'  => [
        ['Galerija', 'Fotografije pakovanja i proizvoda iz više uglova.'],
        ['Sličice', 'Brz prelaz na bilo koju fotografiju iz galerije.'],
        ['Cena po 50 g', 'Pored cene pakovanja stoji i cena po jedinici mere, radi lakšeg poređenja.'],
        ['Ključni podaci', 'Pakovanje, dostava samo na teritoriji Srbije, veganska i posna ishrana i prag za besplatnu dostavu.'],
        ['Potvrda pakovanja', 'Obavezno polje kojim kupac potvrđuje da je razumeo da kupuje pakovanje od 10 komada.'],
        ['Dodaj u korpu', 'Proizvod ide u korpu tek posle potvrde veličine pakovanja.'],
    ],
],

'box' => [
    'kicker' => 'Glavna funkcija',
    'title'  => 'Sastavi svoju kutiju',
    'lead'   => 'Kupac sam sastavlja kutiju od 10 biljnih namaza po izboru, a isti ukus može da izabere i više puta. Brojač i panel sa izborom vode ga do pune kutije, a u korpu ona ide tek kada je svih 10 mesta popunjeno.',
    'alt'    => 'Sastavljanje kutije biljnih namaza sa šest od deset izabranih namaza na laptopu',
    'items'  => [
        ['Brojač', 'Pokazuje koliko je namaza izabrano od ukupno 10, na primer 6/10.'],
        ['Ukusi', 'Svih osam biljnih namaza, sa fotografijom pakovanja i nazivom.'],
        ['Dodaj', 'Dodaje ukus u kutiju, a isti ukus može da se doda više puta.'],
        ['Kutija i cena', 'Panel sa nazivom kutije i njenom cenom ostaje vidljiv dok kupac bira.'],
        ['Izabrani ukusi', 'Spisak izabranih ukusa, a svaki može da se ukloni jednim klikom.'],
        ['Dodaj u korpu', 'Dugme postaje aktivno tek kada je kutija puna.'],
    ],
],

'flow' => [
    'kicker' => 'Kupovina na telefonu',
    'title'  => 'Od izbora do korpe',
    'lead'   => 'Ista kutija u tri koraka, prilagođena telefonu: izbor ukusa je gore, a panel sa kutijom stalno je pri dnu ekrana.',
    'steps'  => [
        ['Korak 1 · izbor', 'Kupac bira ukuse', 'Svaki izbor se odmah vidi na brojaču i u panelu pri dnu ekrana.', 'Sastavljanje kutije na telefonu sa tri od deset izabranih namaza'],
        ['Korak 2 · puna kutija', 'Kutija je puna', 'Kada je izabrano 10 namaza, dugmad za dodavanje se isključuju, a dugme za korpu postaje aktivno.', 'Puna kutija od deset biljnih namaza na telefonu'],
        ['Korak 3 · korpa', 'Sastav u korpi', 'U korpi je kutija prikazana sa sastavom po ukusima, uz polje za napomenu uz porudžbinu.', 'Korpa sa kutijom i sastavom po ukusima na telefonu'],
    ],
],

'wholesale' => [
    'kicker' => 'Veleprodaja',
    'title'  => 'Upit za saradnju sa prodavcima',
    'lead'   => 'Posebna stranica namenjena je prodavcima koji žele da uvrste Tara proizvode u svoju ponudu. Saradnja je objašnjena u tri koraka, a upit se šalje kroz formu zaštićenu od spama.',
    'alt'    => 'Forma za veleprodajni upit na telefonu',
    'items'  => [
        ['Ime', 'Obavezno polje za ime osobe koja šalje upit.'],
        ['E-pošta', 'Obavezno polje, adresa na koju stiže odgovor.'],
        ['Naziv kompanije', 'Obavezno polje, jer je upit namenjen firmama.'],
        ['Sajt kompanije', 'Neobavezno polje, da bi proizvođač odmah video ko mu se javlja.'],
        ['Kako ste čuli za nas?', 'Neobavezno pitanje koje brendu pokazuje odakle dolaze partneri.'],
        ['Poruka', 'Obavezno polje za opis saradnje koju prodavac predlaže.'],
    ],
],

'panels' => [
    'kicker' => 'Iza scene',
    'title'  => 'Sadržaj i tehnička osnova',
    'cards'  => [
        ['Sadržaj i informacije', 'Pored prodaje, sajt predstavlja gazdinstvo i odgovara na pitanja kupaca:', [
            'O nama: priča o porodičnom gazdinstvu iz Kačareva',
            'Česta pitanja o proizvodima, čuvanju i dostavi',
            'Blog sa člancima o zdravoj ishrani',
            'Kontakt forma i podaci za lično preuzimanje u Kačarevu',
            'Prijava na newsletter i linkovi ka društvenim mrežama',
        ]],
        ['Tehnička osnova', 'Rešenja su birana prema načinu na koji brend prodaje:', [
            'Shopify, sa temom Flow prilagođenom brendu',
            'Kategorije proizvoda sa filtriranjem i sortiranjem',
            'Kutija po izboru sa pravilom od tačno 10 namaza',
            'Forme za kontakt i veleprodaju zaštićene od spama',
            'Prikaz prilagođen računaru, tabletu i telefonu',
        ]],
    ],
],

'goal' => [
    'title' => 'Cilj projekta',
    'text'  => [
        'Cilj je bio da porodično gazdinstvo sa dugom tradicijom dobije prodavnicu koja je jasna, pregledna i verna izgledu brenda. Kupac na svakoj stranici treba da zna šta kupuje: koji je ukus, kolika je veličina pakovanja, kako se proizvod čuva i kada je dostava besplatna.',
        'Zato je posebna pažnja posvećena kutiji po izboru, koja kupcu daje slobodu da u jednoj porudžbini kombinuje omiljene ukuse. Isti sajt služi i prodavcima, kojima je veleprodaja dostupna kroz posebnu stranicu i formu.',
    ],
],

'style' => [
    'kicker' => 'UI/UX dizajn',
    'title'  => 'Style guide',
    'text'   => [
        'Prodavnica nosi boje brenda: maslinastozelena iz znaka Tara boja je futera i dugmadi za akcije, poput „Kupi ovde“ i „Naruči odmah“, a skoro crna je boja teksta i dugmadi za kupovinu. Narandžasta označava brojač kutije, a svetlosive pozadine puštaju da šarena ambalaža proizvoda dođe do izražaja.',
        'Naslovi su ispisani fontom Instrument Sans, a tekst, cene i forme fontom Figtree - oba su čista i čitljiva i na malom ekranu telefona.',
    ],
    'colors_title' => 'Boje',
    'colors' => [
        ['Maslinastozelena', 'Znak, futer i dugmad za akcije'],
        ['Skoro crna', 'Tekst i dugmad'],
        ['Narandžasta', 'Brojač kutije'],
        ['Svetlosiva', 'Pozadine fotografija'],
        ['Bela', 'Osnovna pozadina'],
    ],
    'type_title'    => 'Tipografija',
    'fonts'         => [
        ['Instrument Sans', 'Naslovi', 'head', [[400, 'Regular'], [500, 'Medium'], [600, 'SemiBold'], [700, 'Bold']]],
        ['Figtree', 'Tekst, cene i forme', 'body', [[400, 'Regular'], [500, 'Medium'], [600, 'SemiBold'], [700, 'Bold']]],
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

'meta_title'       => 'Tara | Online shop for plant-based spreads | VUG Digital Agency',
'meta_description' => 'A Shopify online shop for Tara, a brand of plant-based spreads and fruit purées from Kačarevo, with a feature for building your own box of 10 spreads.',

'hero' => [
    'kicker'    => 'Online shop · Shopify · Food brand',
    'lead'      => 'An online shop for Tara, a brand of plant-based spreads and fruit purées from a family farm in Kačarevo. The shop brings the recognisable look of the packaging to the screen, guides customers through two product lines and lets them build their own box of 10 spreads.',
    'alt'       => 'The Tara shop homepage on a laptop and the broccoli spread product page on a phone',
    'delivered' => ['UI/UX design', 'Shopify shop', 'Build your own box', 'Wholesale', 'Responsive design'],
],

'overview' => [
    'logo_alt' => 'Tara logo',
    'text' => [
        'Tara is the brand of a family farm from Kačarevo that has been working in agriculture for more than 30 years, starting out with dairy production. Out of a wish to offer healthier and more natural food came plant-based spreads and fruit purées, which the brand presents as free from added sugar, preservatives and artificial ingredients.',
        'The task was to give the quality and character of this producer a clear, well-organised online shop. At the client\'s request, the shop was built on the Shopify platform, using the Flow theme, which we adapted to the brand - its colours, fonts, page layouts and content - so that product photography and the colourful packaging take centre stage.',
        'The shop covers both product lines, product pages with full details on ingredients and packaging, a feature for building a box of your choice, a wholesale page and informative content, from the story of the farm to FAQs and a blog.',
    ],
],

'home' => [
    'kicker' => 'Homepage',
    'title'  => 'Two product lines, two clear ways in',
    'lead'   => 'The homepage leads visitors straight to the two product lines - plant-based spreads and fruit purées. Below them are product rows in which the packaging photo shows exactly what is being bought.',
    'alt'    => 'The Tara shop homepage with the plant-based spread and fruit purée lines on a laptop',
    'items'  => [
        ['Main menu', 'Shop, with the product categories, and Information, with the pages about the brand.'],
        ['Plant-based spreads', 'The way into the line of eight spread flavours, in packs of 10.'],
        ['Product card', 'A packaging photo in the product row - customers see at once what they are buying.'],
        ['Name and price', 'The name, pack size and price are shown below every product.'],
        ['Search, account and basket', 'Header icons available on every page of the shop.'],
        ['Fruit purées', 'The way into the line of four apple-based fruit purées, in packs of five.'],
    ],
],

'flavours' => [
    'kicker' => 'Flavours',
    'title'  => 'Every flavour has its own colour',
    'lead'   => 'The packaging of each flavour has its own colour, and the shop shows it that way - from the card in a product row to the product page. Customers recognise a flavour by its packaging, just as they would on the shelf.',
    'shots'  => [
        ['The pepper spread product page on a phone', 'Pepper', 'The red pack of the plant-based spread, with the price per 50 g and delivery details.'],
        ['The spinach spread product page on a phone', 'Spinach', 'A dark green pack and the same list of details as every other spread.'],
        ['The apple and banana purée product page on a phone', 'Apple and banana', 'Fruit purées are sold in packs of five, with the price per 100 g.'],
        ['The apple and prune purée product page on a phone', 'Apple and prune', 'The blue box for the prune flavour, recognisable at first glance.'],
    ],
],

'product' => [
    'kicker' => 'Product page',
    'title'  => 'Everything about a product in one place',
    'lead'   => 'Before buying, customers see the pack, the price and the delivery terms on the product page, with the description, ingredients, nutritional values and storage instructions in expandable sections below. Before adding to the basket, they confirm that they understand the pack size.',
    'alt'    => 'The broccoli spread product page with the gallery, price and add-to-basket button on a laptop',
    'items'  => [
        ['Gallery', 'Photos of the pack and the product from several angles.'],
        ['Thumbnails', 'A quick way to any photo in the gallery.'],
        ['Price per 50 g', 'Next to the pack price is the unit price, for easier comparison.'],
        ['Key details', 'Pack size, delivery within Serbia only, suitability for vegans and religious fasting, and the free delivery threshold.'],
        ['Pack confirmation', 'A required field in which customers confirm that they are buying a pack of 10.'],
        ['Add to basket', 'The product goes into the basket only after the pack size is confirmed.'],
    ],
],

'box' => [
    'kicker' => 'Key feature',
    'title'  => 'Build your own box',
    'lead'   => 'Customers build their own box of 10 plant-based spreads, and they can choose the same flavour more than once. A counter and a selection panel guide them to a full box, which goes into the basket only once all 10 places are filled.',
    'alt'    => 'Building a box of plant-based spreads with six of ten spreads chosen on a laptop',
    'items'  => [
        ['Counter', 'Shows how many of the 10 spreads have been chosen, for example 6/10.'],
        ['Flavours', 'All eight plant-based spreads, with a packaging photo and name.'],
        ['Add', 'Adds a flavour to the box, and the same flavour can be added more than once.'],
        ['Box and price', 'A panel with the box name and price stays in view while customers choose.'],
        ['Chosen flavours', 'A list of the chosen flavours, each of which can be removed with one click.'],
        ['Add to basket', 'The button becomes active only when the box is full.'],
    ],
],

'flow' => [
    'kicker' => 'Shopping on a phone',
    'title'  => 'From choice to basket',
    'lead'   => 'The same box in three steps, adapted for phones: the flavours are at the top, and the box panel stays at the bottom of the screen.',
    'steps'  => [
        ['Step 1 · choice', 'Choosing flavours', 'Every choice shows straight away on the counter and in the panel at the bottom of the screen.', 'Building a box on a phone with three of ten spreads chosen'],
        ['Step 2 · full box', 'The box is full', 'Once 10 spreads are chosen, the add buttons are disabled and the basket button becomes active.', 'A full box of ten plant-based spreads on a phone'],
        ['Step 3 · basket', 'Contents in the basket', 'In the basket, the box is shown with its contents by flavour, along with a field for an order note.', 'The basket with the box and its contents by flavour on a phone'],
    ],
],

'wholesale' => [
    'kicker' => 'Wholesale',
    'title'  => 'Partnership enquiries from retailers',
    'lead'   => 'A dedicated page is aimed at retailers who want to add Tara products to their range. The partnership is explained in three steps, and enquiries are sent through a spam-protected form.',
    'alt'    => 'The wholesale enquiry form on a phone',
    'items'  => [
        ['Name', 'A required field for the name of the person making the enquiry.'],
        ['Email', 'A required field for the address the reply is sent to.'],
        ['Company name', 'A required field, as the enquiry is meant for businesses.'],
        ['Company website', 'An optional field, so the producer can see straight away who is getting in touch.'],
        ['How did you hear about us?', 'An optional question that shows the brand where its partners come from.'],
        ['Message', 'A required field for describing the partnership the retailer has in mind.'],
    ],
],

'panels' => [
    'kicker' => 'Behind the scenes',
    'title'  => 'Content and technical foundation',
    'cards'  => [
        ['Content and information', 'Alongside sales, the website presents the farm and answers customers\' questions:', [
            'About us: the story of the family farm from Kačarevo',
            'FAQs on the products, storage and delivery',
            'A blog with articles on healthy eating',
            'A contact form and details for collection in Kačarevo',
            'Newsletter sign-up and links to social media',
        ]],
        ['Technical foundation', 'The solutions were chosen around the way the brand sells:', [
            'Shopify, with the Flow theme adapted to the brand',
            'Product categories with filtering and sorting',
            'A box of your choice with a rule of exactly 10 spreads',
            'Spam-protected contact and wholesale forms',
            'Layouts adapted for computers, tablets and phones',
        ]],
    ],
],

'goal' => [
    'title' => 'Project goal',
    'text'  => [
        'The goal was to give a family farm with a long tradition a shop that is clear, well organised and true to the look of the brand. On every page, customers should know what they are buying: which flavour, what pack size, how the product is stored and when delivery is free.',
        'That is why particular attention went into the box of your choice, which gives customers the freedom to combine their favourite flavours in a single order. The same website also serves retailers, who can reach the wholesale offer through a dedicated page and form.',
    ],
],

'style' => [
    'kicker' => 'UI/UX design',
    'title'  => 'Style guide',
    'text'   => [
        'The shop carries the brand\'s colours: the olive green from the Tara mark is the colour of the footer and the action buttons, such as "Kupi ovde" (Buy here) and "Naruči odmah" (Order now), while near-black is used for text and purchase buttons. Orange marks the box counter, and light grey backgrounds let the colourful packaging stand out.',
        'Headings are set in Instrument Sans, and text, prices and forms in Figtree - both clean and legible even on a small phone screen.',
    ],
    'colors_title' => 'Colours',
    'colors' => [
        ['Olive green', 'Mark, footer and action buttons'],
        ['Near-black', 'Text and buttons'],
        ['Orange', 'Box counter'],
        ['Light grey', 'Photo backgrounds'],
        ['White', 'Main background'],
    ],
    'type_title'    => 'Typography',
    'fonts'         => [
        ['Instrument Sans', 'Headings', 'head', [[400, 'Regular'], [500, 'Medium'], [600, 'SemiBold'], [700, 'Bold']]],
        ['Figtree', 'Text, prices and forms', 'body', [[400, 'Regular'], [500, 'Medium'], [600, 'SemiBold'], [700, 'Bold']]],
    ],
    'weights_title' => 'Weights',
    'sizes_title'   => 'Sizes',
    'size_label'    => 'Font size %d, line height %d',
],

/* Client quote: [text, full name, role]. null = the section is not rendered. */
'quote' => null,

],

];
