<?php
/**
 * VUG - sadržaj uslužnih stranica (usluga.php), dodato 2026-11-14:
 *   /cena-izrade-sajta            ('cena')  - upiti „izrada sajta cena“, „web dizajn cena“
 *   /izrada-sajta-za-firmu        ('firma') - upit „izrada sajta za firmu“ (B2B)
 *   /izrada-internet-prodavnice   ('shop')  - upiti „izrada internet/web prodavnice“ (+ „cena“)
 * EN verzije su pod /en/ sa istim srpskim slug-om (kao landing stranice).
 *
 * Strukturiran sadržaj (kao php/landing-content.php) - NE ide u lang/*.php.
 * Ključevi u 'sr' i 'en' MORAJU biti identični.
 *
 * JEDNA NAMERA PO STRANICI (bez kanibalizacije):
 *   - cena  = koliko košta sajt uopšte (paketi, šta je uključeno, dodatni troškovi);
 *   - firma = poslovni sajt koji donosi upite (B2B, SEO osnova, merenje, održavanje);
 *   - shop  = internet prodavnica po meri (plaćanje, dostava, integracije, cena shopa);
 *   - gradovi (landing.php) = lokalna namera „izrada sajta Beograd/Pančevo“.
 * Stranica cene samo NAJAVLJUJE firmu i shop (kartica + link); detalji su na njihovim
 * stranicama. Rečenice se ne prenose između stranica - provera je ista kao za gradove
 * (0 identičnih rečenica u <main>, osim deljenih labela i kontakt sekcije).
 *
 * Sekcije se renderuju redom iz 'sections'; 'type' bira prikaz:
 *   prose | packages | cards | compare | steps | split | chips | rev | faq
 *   ('rev' = traka recenzija - NAMERNO nije na ovim stranicama od 2026-11-14:
 *   istih 515 reči je bilo na 9 od 10 stranica, vidi CLAUDE.md)
 * 'bg' bira pozadinu ('' tamno, 'light', 'cream') - ritam prati početnu
 * (tamno → svetlo), a poslednja sekcija pre kontakta NIJE svetla jer je kontakt svetao.
 *
 * Tokeni (menja usluga.php):
 *   {price_presentation} {price_business} {price_shop} - iz $VUG_PRICE_FROM ispod
 *   {lp_cena} {lp_firma} {lp_shop} {lp_web_beograd} {lp_web_pancevo} - interni linkovi
 * Tokene za linkove NE stavljati u 'cards'/'packages' opise - oni idu u JSON-LD.
 */

/* ── CENE „OD“ (EUR) - JEDAN izvor za sve tri stranice i JSON-LD ──
   2026-12-28: iznose 400 / 800 / 990 € zadao korisnik (pre toga 490/1.190/2.490 usklađeno sa tržištem (pretraga cenovnika agencija u Srbiji: sajt do 5 strana
   300-800 €, 10-20 strana 800-2.500 €, prodavnica po meri ~1.700-3.400 €; Claude + Codex,
   zahtev korisnika „nađi realne cene … i u odnosu na to napiši“). ). Rokovi u paketima
   ('inc' „Rok: …“) i FAQ-u su ručno upisani - menjati ih zajedno. Iznosi se menjaju
   samo ovde; tekst i schema se pune sami. */
$VUG_PRICE_FROM = [
    'presentation' => 400,
    'business'     => 800,
    'shop'         => 990,
];

return [

'prices' => $VUG_PRICE_FROM,

/* ══════════════════════════════════════════════════════════════════════════
   OKVIR (labele) - deli se između stranica
   ══════════════════════════════════════════════════════════════════════════ */
'ui' => [
    'sr' => [
        'crumb_home'   => 'Početna',
        'cta_primary'  => 'Zatražite besplatnu ponudu',
        'cta_phone'    => 'Pozovite odmah',
        'pk_from'      => 'od',
        'pk_featured'  => 'Najčešći izbor',
        'pk_inc'       => 'Uključeno',
        'pk_cta'       => 'Zatražite ponudu',
        'cmp_col_a'    => 'Gotova šema ili platforma',
        'cmp_col_b'    => 'VUG - prodavnica po meri',
    ],
    'en' => [
        'crumb_home'   => 'Home',
        'cta_primary'  => 'Request a free quote',
        'cta_phone'    => 'Call us now',
        'pk_from'      => 'from',
        'pk_featured'  => 'Most popular',
        'pk_inc'       => 'Included',
        'pk_cta'       => 'Request a quote',
        'cmp_col_a'    => 'Ready-made theme or platform',
        'cmp_col_b'    => 'VUG - a custom-built shop',
    ],
],

'pages' => [

/* ══════════════════════════════════════════════════════════════════════════
   CENA IZRADE SAJTA
   ══════════════════════════════════════════════════════════════════════════ */
'cena' => [
'img'  => 'pricing-mockup.svg',
'sr' => [
    'meta_title' => 'Cena izrade sajta i web dizajna | VUG Digital Agency',
    'meta_desc'  => 'Koliko košta izrada sajta? Paketi sa cenama, spisak onoga što ulazi u cenu i faktori koji je menjaju. Besplatne konsultacije i ponuda za 24h.',
    'crumb'      => 'Cena izrade sajta',
    'badge'      => 'Cene i paketi',
    'h1'         => 'Cena izrade <em>sajta</em>',
    'lead'       => 'Pre prvog razgovora želite da znate u kom rasponu se kreće ulaganje - i to je sasvim opravdano. Zato ovde objavljujemo početne cene tri najčešća tipa sajta, tačno navodimo šta svaki paket pokriva i objašnjavamo zbog čega konačna ponuda može da bude viša.',
    'img_alt'    => 'Paketi i cene izrade sajta - VUG Digital Agency',
    'svc_type'   => 'Izrada web sajtova',
    'svc_name'   => 'Izrada sajta - paketi i cene',
    'sections' => [
        [
            'type' => 'prose', 'bg' => 'cream', 'id' => 'tekst',
            'eyebrow' => 'Zašto objavljujemo cene',
            'h2' => 'Cena koju znate unapred <em>-</em>',
            'paras' => [
                'Na pitanje „koliko košta sajt“ većina agencija odgovara sa „zavisi“. To je tačno, ali Vam ne pomaže da isplanirate budžet niti da uporedite ponude. Iskustvo nam pokazuje da klijent koji unapred zna okvir donosi bolju odluku - a razgovor o projektu tada počinje od onoga što je zaista važno.',
                '<strong>Cene koje vidite su realne polazne tačke.</strong> Svaki paket ima jasno definisan obim, a ako Vašem poslovanju treba više od toga, u ponudi tačno piše koja stavka podiže cenu i za koliko. Bez stavki „ostalo“ i bez naknadnih računa za ono što je trebalo da bude uključeno od početka.',
                'Sve sajtove pišemo u <span class="lp-mark">čistom kodu</span>, bez kupljenih tema i dodataka koji usporavaju učitavanje. Zato razlika u ceni ne zavisi od toga koliko je „lep“ šablon, već od toga koliko stranica, funkcionalnosti i sadržaja projekat zaista ima.',
                'Ako niste sigurni koji paket odgovara Vašem poslu, ne morate to sami da procenjujete. Posle kratkog razgovora predlažemo obim koji ima smisla za Vaš budžet i ciljeve, a <strong>pisanu ponudu sa fiksnom cenom dobijate u roku od 24 sata</strong>.',
            ],
            'side_h' => 'Svaka ponuda <em>sadrži</em>',
            'checks' => [
                ['cash-coin',     'Fiksnu cenu',              'Iznos se ne menja tokom izrade bez Vaše saglasnosti'],
                ['check2-circle', 'Tačan spisak stavki',      'Šta ulazi u posao, a šta ne - crno na belo'],
                ['clock',         'Rokove po fazama',         'Datumi za dizajn, izradu i lansiranje'],
                ['person',        'Vlasništvo nad sajtom',    'Domen, hosting i kod su na Vaše ime'],
                ['tools',         'Uslove podrške',           'Šta je pokriveno posle lansiranja'],
            ],
        ],
        [
            'type' => 'packages', 'bg' => '', 'id' => 'paketi',
            'eyebrow' => 'Paketi',
            'h2' => 'Tri polazna paketa <em>-</em>',
            'lead' => 'Cene su izražene u evrima i predstavljaju iznos za navedeni obim. Konačan iznos dobijate u pisanoj ponudi, posle razgovora o Vašim potrebama.',
            'items' => [
                ['key' => 'presentation', 'icon' => 'code-slash', 'featured' => false,
                 'name' => 'Prezentacioni sajt',
                 'for'  => 'Za preduzetnike, zanatlije i manje lokalne biznise kojima treba uredno i pouzdano prisustvo na internetu.',
                 'inc'  => [
                     'Do 5 stranica - početna, usluge, o nama, kontakt',
                     'Dizajn usklađen sa Vašim logom i bojama',
                     'Prikaz prilagođen telefonu, tabletu i računaru',
                     'Kontakt forma, poziv jednim dodirom i Google mapa',
                     'Tehnička SEO osnova i Search Console',
                     'Rok: okvirno 8 do 12 radnih dana',
                 ],
                 'link' => '', 'link_label' => ''],
                ['key' => 'business', 'icon' => 'briefcase', 'featured' => true,
                 'name' => 'Sajt za firmu',
                 'for'  => 'Za firme kojima sajt treba da donosi upite i predstavi širu ponudu usluga.',
                 'inc'  => [
                     'Do 12 stranica, sa posebnom stranicom za svaku uslugu',
                     'Dizajn po meri Vašeg brenda',
                     'Administracija za samostalne izmene sadržaja',
                     'Sekcija za vesti, reference ili karijere',
                     'Merenje upita i poziva u Google Analytics-u',
                     'Rok: okvirno 4 do 6 nedelja',
                 ],
                 'link' => '{lp_firma}', 'link_label' => 'Više o izradi sajta za firmu'],
                ['key' => 'shop', 'icon' => 'cart', 'featured' => false,
                 'name' => 'Internet prodavnica',
                 'for'  => 'Za prodaju proizvoda online - od manjeg asortimana do kataloga sa stotinama artikala.',
                 'inc'  => [
                     'Katalog sa kategorijama, filterima i varijantama',
                     'Korpa, porudžbina i potvrda kupcu e-poštom',
                     'Plaćanje pouzećem, karticom ili uplatom na račun',
                     'Obračun dostave prema Vašoj kurirskoj službi',
                     'Administracija za proizvode, porudžbine i zalihe',
                     'Rok: okvirno 6 do 10 nedelja',
                 ],
                 'link' => '{lp_shop}', 'link_label' => 'Više o izradi internet prodavnice'],
            ],
        ],
        [
            'type' => 'cards', 'bg' => 'light', 'id' => 'ukljuceno',
            'eyebrow' => 'Uključeno u cenu',
            'h2' => 'Šta dobijate u svakom paketu <em>-</em>',
            'lead' => 'Ove stavke ne naplaćujemo posebno, bez obzira na to koji paket izaberete.',
            'items' => [
                ['phone',                 'Prilagođenost svim ekranima', 'Raspored slažemo prvo za telefon, pa za tablet i računar. Ne postoji „mobilna verzija“ koja se doplaćuje.'],
                ['lightning-charge-fill', 'Optimizacija brzine',         'Slike u modernim formatima, minimalan kod i provera Core Web Vitals pokazatelja pre lansiranja.'],
                ['search',                'Tehnička SEO osnova',         'Naslovi i opisi stranica, mapa sajta, ispravna hijerarhija naslova i strukturirani podaci koje Google razume.'],
                ['check2-circle',         'Sigurna veza i zaštita forme', 'HTTPS sertifikat, zaštita kontakt forme od spama i rezervna kopija sajta pre predaje.'],
                ['graph-up',              'Analitika od prvog dana',     'Povezivanje sa Google Analytics-om i Search Console-om, da odmah vidite odakle dolaze posetioci.'],
                ['person',                'Predaja svih pristupa',       'Pristupne podatke za domen, hosting i sajt dobijate pri lansiranju, uz kratko uputstvo za rad.'],
            ],
        ],
        [
            'type' => 'split', 'bg' => '', 'id' => 'faktori',
            'eyebrow' => 'Od čega zavisi cena',
            'h2' => 'Šta podiže konačan iznos <em>-</em>',
            'lead' => 'Kada Vašem projektu treba više od polaznog obima paketa, cena raste zbog jedne od sledećih stavki - i svaka se u ponudi navodi posebno.',
            'steps' => [
                ['Broj stranica i jezika',     'Svaka dodatna stranica usluge ili jezička verzija znači još dizajna, sadržaja i provere. Engleska verzija, na primer, nije samo prevod - traži i zasebnu pripremu za pretragu na tom jeziku.'],
                ['Funkcionalnosti po meri',    'Online zakazivanje, kalkulator cene, korisnički nalozi, veleprodajni cenovnik ili veza sa knjigovodstvenim programom. Svaku funkcionalnost procenjujemo pojedinačno.'],
                ['Tekstovi i fotografije',     'Kada je sadržaj spreman, izrada ide brže. Ako ga nemate, pišemo prodajne tekstove i pripremamo vizuale - kao zasebnu stavku čija je cena poznata unapred.'],
                ['Prelazak sa starog sajta',   'Kod redizajna prenosimo postojeći sadržaj i preusmeravamo stare adrese, kako sajt ne bi izgubio pozicije na Google-u. Obim zavisi od broja stranica koje se prenose.'],
            ],
            'note_h' => 'Šta se plaća odvojeno',
            'note'   => 'Domen i hosting plaćate direktno registru i hosting provajderu, na ime Vaše firme - ne preprodajemo ih i ne zarađujemo na njima. Održavanje posle lansiranja je opciono i ugovara se mesečno. Okvirne iznose za sve tri stavke dobijate zajedno sa ponudom.',
        ],
        [
            'type' => 'faq', 'bg' => 'cream', 'id' => 'pitanja',
            'eyebrow' => 'Česta pitanja',
            'h2' => 'Pitanja o ceni izrade sajta <em>-</em>',
            'lead' => 'Odgovori na ono što nas klijenti najčešće pitaju pre nego što zatraže ponudu.',
            'items' => [
                ['cash-coin', 'Zašto je cena „od“, a ne fiksna?',
                    'Zato što dva sajta istog tipa retko imaju isti obim. Cena „od“ pokriva ono što je navedeno u paketu; ako Vam treba više stranica, posebna funkcionalnost ili izrada tekstova, to se dodaje kao zasebna stavka. U pisanoj ponudi cena je <strong>fiksna</strong> i ne menja se tokom izrade bez Vaše saglasnosti.'],
                ['check2-circle', 'Da li postoje skriveni troškovi?',
                    'Ne postoje. Ponuda navodi sve što ulazi u posao, ali i ono što ne ulazi. Van naše naknade ostaju samo domen i hosting, koje plaćate direktno provajderu, i eventualni budžet za oglašavanje - a njihove okvirne iznose znate pre nego što se odlučite.'],
                ['star-fill', 'Zašto je sajt po meri skuplji od gotove teme?',
                    'Gotova tema se kupuje za nekoliko desetina evra, ali nosi kod za stotine funkcija koje nećete koristiti, liči na hiljade drugih sajtova i često traži plaćene dodatke. Sajt pisan po meri košta više na početku, a zauzvrat je brži, lakši za održavanje i <strong>nema ograničenja</strong> kada poželite novu funkcionalnost.'],
                ['tools', 'Koliko košta održavanje sajta?',
                    'Održavanje nije obavezno. Ako ga izaberete, plaća se mesečno i obuhvata ažuriranja, rezervne kopije, bezbednosne provere i manje izmene sadržaja. Iznos zavisi od veličine sajta i učestalosti izmena, a u ponudi stoji odvojeno od cene izrade.'],
                ['arrow-repeat', 'Koliko košta redizajn postojećeg sajta?',
                    'Redizajn se računa po istim paketima, uz dodatak za prenos sadržaja i preusmeravanje starih adresa. Ako je postojeći sadržaj kvalitetan i može da se zadrži, redizajn je najčešće jeftiniji od izrade potpuno novog sajta.'],
                ['geo-alt', 'Da li je cena ista u Beogradu, Pančevu i ostatku Srbije?',
                    'Jeste - cena zavisi od obima projekta, a ne od grada. Sa klijentima iz cele Srbije sarađujemo online, a sastanak uživo dogovaramo kada je potreban. Kako radimo u dva grada u kojima imamo najviše klijenata, opisali smo na stranicama <a href="{lp_web_beograd}">izrada web sajta u Beogradu</a> i <a href="{lp_web_pancevo}">izrada web sajta u Pančevu</a>.'],
                ['briefcase', 'Da li je ponuda obavezujuća?',
                    'Nije. Ponuda je besplatna i ne obavezuje Vas ni na šta. Ako je iznos iznad Vašeg budžeta, predlažemo manji početni obim koji kasnije može da se proširi - sajt pisan po meri se nadograđuje bez ponovne izrade.'],
            ],
        ],
        // Izdvojeni projekti (2026-12-28) - posle FAQ-a, odvojeno od paketa: bez redosleda po obimu
        // i bez veze projekat = paket (cene klijenata se ne objavljuju).
        [
            'type' => 'projects',
            'id' => 'projekti-primeri',
            'bg' => '',
            'slugs' => ['gotovac', 'fitsport', 'stetex'],
            'notes' => [
                'gotovac'   => 'Dva jezika i blog koji kancelarija sama uređuje - uz oblasti prava, tim i galeriju maksima, sa formom za zakazivanje konsultacija.',
                'fitsport'  => 'Više lokacija i sopstveni admin panel - pisanje dvojezičnih novosti, obrada poruka, žalbi i sugestija, uz One Pass, cenovnik i raspored.',
                'stetex'    => 'Usluga objašnjena korak po korak - postupak u četiri koraka, oblasti rada, iskustva klijenata, česta pitanja i dugme za poziv na vrhu.',
            ],
        ],
    ],
],
'en' => [
    'meta_title' => 'Website design prices in Serbia | VUG Digital Agency',
    'meta_desc'  => 'How much does a website cost? Packages with prices, what every price includes and the factors that change it. Free consultation and a quote within 24h.',
    'crumb'      => 'Website pricing',
    'badge'      => 'Prices and packages',
    'h1'         => 'Website development <em>prices</em>',
    'lead'       => 'Before the first conversation you want to know what range of investment to expect - and that is perfectly reasonable. That is why we publish the starting prices of the three most common types of website here, set out exactly what each package covers and explain why the final quote can be higher.',
    'img_alt'    => 'Website packages and prices - VUG Digital Agency',
    'svc_type'   => 'Website development',
    'svc_name'   => 'Website development - packages and prices',
    'sections' => [
        [
            'type' => 'prose', 'bg' => 'cream', 'id' => 'tekst',
            'eyebrow' => 'Why we publish prices',
            'h2' => 'A price you know in advance <em>-</em>',
            'paras' => [
                'Ask most agencies “how much does a website cost” and the answer is “it depends”. That is true, but it doesn’t help you plan a budget or compare quotes. Experience tells us that a client who knows the range in advance makes a better decision - and the conversation about the project then starts with what really matters.',
                '<strong>The prices you see are realistic starting points.</strong> Every package has a clearly defined scope, and if your business needs more than that, the quote states exactly which item raises the price and by how much. No “miscellaneous” lines and no follow-up invoices for things that should have been included from the start.',
                'We write every website in <span class="lp-mark">clean code</span>, without bought themes and plugins that slow it down. So the difference in price doesn’t come from how “pretty” a template is, but from how many pages, features and how much content the project actually has.',
                'If you aren’t sure which package suits your business, you don’t have to work it out alone. After a short conversation we propose a scope that makes sense for your budget and goals, and <strong>you receive a written fixed-price quote within 24 hours</strong>.',
            ],
            'side_h' => 'Every quote <em>includes</em>',
            'checks' => [
                ['cash-coin',     'A fixed price',             'The amount doesn’t change during the build without your consent'],
                ['check2-circle', 'An exact list of items',    'What the job includes and what it doesn’t - in black and white'],
                ['clock',         'Deadlines per phase',       'Dates for design, build and launch'],
                ['person',        'Ownership of the site',     'The domain, hosting and code are in your name'],
                ['tools',         'Support terms',             'What is covered after launch'],
            ],
        ],
        [
            'type' => 'packages', 'bg' => '', 'id' => 'paketi',
            'eyebrow' => 'Packages',
            'h2' => 'Three starting packages <em>-</em>',
            'lead' => 'Prices are in euros and cover the scope listed. You receive the final figure in a written quote, after we talk through your needs.',
            'items' => [
                ['key' => 'presentation', 'icon' => 'code-slash', 'featured' => false,
                 'name' => 'Brochure website',
                 'for'  => 'For sole traders, tradespeople and smaller local businesses that need a tidy, reliable presence online.',
                 'inc'  => [
                     'Up to 5 pages - home, services, about, contact',
                     'Design matched to your logo and colours',
                     'Layout adapted to phone, tablet and desktop',
                     'Contact form, tap-to-call and a Google map',
                     'Technical SEO foundation and Search Console',
                     'Timeline: approximately 8 to 12 working days',
                 ],
                 'link' => '', 'link_label' => ''],
                ['key' => 'business', 'icon' => 'briefcase', 'featured' => true,
                 'name' => 'Business website',
                 'for'  => 'For companies that need the website to generate enquiries and present a wider range of services.',
                 'inc'  => [
                     'Up to 12 pages, with a dedicated page for each service',
                     'Design tailored to your brand',
                     'Admin panel for editing content yourself',
                     'A section for news, case studies or careers',
                     'Enquiry and call tracking in Google Analytics',
                     'Timeline: approximately 4 to 6 weeks',
                 ],
                 'link' => '{lp_firma}', 'link_label' => 'More about business websites'],
                ['key' => 'shop', 'icon' => 'cart', 'featured' => false,
                 'name' => 'Online shop',
                 'for'  => 'For selling products online - from a small range to a catalogue with hundreds of items.',
                 'inc'  => [
                     'Catalogue with categories, filters and variants',
                     'Basket, checkout and email confirmation to the customer',
                     'Cash on delivery, card payment or bank transfer',
                     'Shipping costs calculated for your courier',
                     'Admin panel for products, orders and stock',
                     'Timeline: approximately 6 to 10 weeks',
                 ],
                 'link' => '{lp_shop}', 'link_label' => 'More about online shop development'],
            ],
        ],
        [
            'type' => 'cards', 'bg' => 'light', 'id' => 'ukljuceno',
            'eyebrow' => 'Included in the price',
            'h2' => 'What you get in every package <em>-</em>',
            'lead' => 'We don’t charge separately for any of these, whichever package you choose.',
            'items' => [
                ['phone',                 'Built for every screen',       'We lay out the design for phones first, then tablets and desktops. There is no “mobile version” charged as an extra.'],
                ['lightning-charge-fill', 'Speed optimisation',           'Images in modern formats, lean code and a Core Web Vitals check before launch.'],
                ['search',                'Technical SEO foundation',     'Page titles and descriptions, a sitemap, a correct heading hierarchy and structured data that Google understands.'],
                ['check2-circle',         'Secure connection and form protection', 'An HTTPS certificate, spam protection on the contact form and a backup of the site before handover.'],
                ['graph-up',              'Analytics from day one',       'Connection to Google Analytics and Search Console, so you see straight away where your visitors come from.'],
                ['person',                'Handover of all access',       'You receive the login details for the domain, hosting and site at launch, with a short guide to using it.'],
            ],
        ],
        [
            'type' => 'split', 'bg' => '', 'id' => 'faktori',
            'eyebrow' => 'What the price depends on',
            'h2' => 'What raises the final amount <em>-</em>',
            'lead' => 'When your project needs more than a package’s starting scope, the price goes up because of one of the following items - and each is listed separately in the quote.',
            'steps' => [
                ['Number of pages and languages', 'Every extra service page or language version means more design, content and testing. An English version, for example, isn’t just a translation - it also needs its own preparation for search in that language.'],
                ['Custom functionality',          'Online booking, a price calculator, user accounts, a wholesale price list or a link to your accounting software. We estimate each feature individually.'],
                ['Copy and photography',          'When the content is ready, the build goes faster. If you don’t have it, we write sales copy and prepare the visuals - as a separate item with a price known in advance.'],
                ['Moving from an old site',       'With a redesign we migrate the existing content and redirect old addresses, so the site doesn’t lose its Google rankings. The scope depends on how many pages are moved.'],
            ],
            'note_h' => 'What is paid separately',
            'note'   => 'You pay for the domain and hosting directly to the registry and the hosting provider, in your company’s name - we don’t resell them or earn anything on them. Maintenance after launch is optional and agreed monthly. You receive approximate amounts for all three items together with the quote.',
        ],
        [
            'type' => 'faq', 'bg' => 'cream', 'id' => 'pitanja',
            'eyebrow' => 'FAQ',
            'h2' => 'Questions about website pricing <em>-</em>',
            'lead' => 'Answers to what clients ask us most often before requesting a quote.',
            'items' => [
                ['cash-coin', 'Why is the price “from” rather than fixed?',
                    'Because two websites of the same type rarely have the same scope. The “from” price covers what is listed in the package; if you need more pages, a particular feature or copywriting, it is added as a separate item. In the written quote the price is <strong>fixed</strong> and doesn’t change during the build without your consent.'],
                ['check2-circle', 'Are there any hidden costs?',
                    'There aren’t. The quote lists everything the job includes, and also what it doesn’t. The only costs outside our fee are the domain and hosting, which you pay directly to the provider, and any advertising budget - and you know their approximate amounts before you decide.'],
                ['star-fill', 'Why does a custom website cost more than a ready-made theme?',
                    'A ready-made theme costs a few dozen euros, but it carries code for hundreds of features you will never use, looks like thousands of other sites and often needs paid plugins. A custom-built site costs more at the start, and in return it is faster, easier to maintain and <strong>has no limits</strong> when you want a new feature.'],
                ['tools', 'How much does website maintenance cost?',
                    'Maintenance isn’t compulsory. If you choose it, it is paid monthly and covers updates, backups, security checks and minor content changes. The amount depends on the size of the site and how often it changes, and the quote shows it separately from the build price.'],
                ['arrow-repeat', 'How much does it cost to redesign an existing website?',
                    'A redesign is priced on the same packages, plus an allowance for migrating content and redirecting old addresses. If your existing content is good and can be kept, a redesign usually costs less than building an entirely new site.'],
                ['geo-alt', 'Is the price the same in Belgrade, Pančevo and the rest of Serbia?',
                    'It is - the price depends on the scope of the project, not on the city. We work with clients from all over Serbia online, and arrange an in-person meeting when one is needed. How we work in the two cities where most of our clients are is described on the pages <a href="{lp_web_beograd}">website development in Belgrade</a> and <a href="{lp_web_pancevo}">website development in Pančevo</a>.'],
                ['briefcase', 'Is the quote binding?',
                    'No. The quote is free and commits you to nothing. If the amount is above your budget, we suggest a smaller initial scope that can be extended later - a custom-built site can be expanded without being rebuilt.'],
            ],
        ],
        // Izdvojeni projekti (2026-12-28) - posle FAQ-a, odvojeno od paketa: bez redosleda po obimu
        // i bez veze projekat = paket (cene klijenata se ne objavljuju).
        [
            'type' => 'projects',
            'id' => 'projekti-primeri',
            'bg' => '',
            'slugs' => ['gotovac', 'fitsport', 'stetex'],
            'notes' => [
                'gotovac'   => 'Two languages and a blog the firm edits itself - alongside practice areas, the team and a gallery of maxims, with a consultation booking form.',
                'fitsport'  => 'Several locations and a custom admin panel - bilingual news, messages, complaints and suggestions, plus One Pass and prices.',
                'stetex'    => 'A service explained step by step - a four-step process, practice areas, client reviews, FAQs and a call button kept at the top of the screen.',
            ],
        ],
    ],
],
],

/* ══════════════════════════════════════════════════════════════════════════
   IZRADA SAJTA ZA FIRMU (B2B)
   ══════════════════════════════════════════════════════════════════════════ */
'firma' => [
'img'  => 'business-mockup.svg',
'sr' => [
    'meta_title' => 'Izrada sajta za firmu | VUG Digital Agency',
    'meta_desc'  => 'Izrada sajta za firmu koji donosi upite: jasna ponuda usluga, SEO osnova, brzina i održavanje posle lansiranja. Besplatne konsultacije i ponuda za 24h.',
    'crumb'      => 'Izrada sajta za firmu',
    'badge'      => 'Poslovni sajtovi',
    'h1'         => 'Izrada sajta za <em>firmu</em>',
    'lead'       => 'Sajt je često prvo mesto na kojem Vas budući klijent, partner ili zaposleni procenjuje. Pravimo poslovne sajtove koji jasno predstavljaju ono što radite, ulivaju poverenje i pretvaraju posetu u upit - uz tehničku osnovu za Google i podršku i posle lansiranja.',
    'img_alt'    => 'Izrada poslovnog sajta za firmu - VUG Digital Agency',
    'svc_type'   => 'Izrada web sajtova',
    'svc_name'   => 'Izrada sajta za firmu',
    'price_key'  => 'business',
    'sections' => [
        [
            'type' => 'prose', 'bg' => 'cream', 'id' => 'tekst',
            'eyebrow' => 'Zašto VUG',
            'h2' => 'Sajt kao deo prodajnog procesa <em>-</em>',
            'paras' => [
                'Kod poslovnih klijenata odluka se retko donosi u jednom danu. Pre prvog poziva, nabavka, direktor ili vlasnik prouče Vaš sajt, uporede ga sa konkurencijom i traže potvrdu da ste ozbiljan partner: reference, jasan opis usluga, kontakt osobu i način rada. Sajt koji na ta pitanja ne odgovara ne gubi samo posetu - gubi upit koji nikada nije poslat.',
                '<strong>Zato poslovni sajt planiramo kao prodajni alat, a ne kao vizit kartu.</strong> Svaka usluga dobija svoju stranicu sa jasnim opisom, prednostima i pozivom na akciju, a od prve posete do poslatog upita posetioca deli svega nekoliko klikova.',
                'Tehnički deo radimo tako da sajt bude <span class="lp-mark">brz</span>, bezbedan i spreman za pretragu od prvog dana: logična struktura stranica, strukturirani podaci o firmi, sigurna veza i merenje svakog poslatog upita. Tako posle lansiranja tačno znate koliko kontakata sajt donosi i sa kojih stranica dolaze.',
                'Firma se menja - dolaze nove usluge, ljudi i tržišta. Sajt pišemo u kodu koji se lako nadograđuje, a posle lansiranja ostajemo uz Vas kroz <strong>redovno održavanje, izmene i nove funkcionalnosti</strong>, bez potrebe da se za dve godine sve gradi iznova.',
            ],
            'side_h' => 'Poslovni sajt <em>uključuje</em>',
            'checks' => [
                ['briefcase',             'Stranicu za svaku uslugu',    'Ponuda koju kupac razume i bez poziva'],
                ['chat-left-text',        'Forme i pozive na akciju',    'Na svakoj stranici - kratak put do kontakta'],
                ['search',                'SEO osnovu',                  'Struktura, opisi i podaci koje Google razume'],
                ['lightning-charge-fill', 'Brzo učitavanje',             'Lagan kod, bez nepotrebnih dodataka'],
                ['tools',                 'Održavanje i nadogradnje',    'Podrška i posle lansiranja'],
            ],
        ],
        [
            'type' => 'cards', 'bg' => '', 'id' => 'usluge',
            'eyebrow' => 'Šta dobijate',
            'h2' => 'Šta poslovni sajt treba da radi za Vas <em>-</em>',
            'lead' => 'Šest stvari po kojima se sajt koji donosi posao razlikuje od sajta koji samo postoji.',
            'items' => [
                ['chat-left-text',        'Upiti, a ne samo posete',   'Forme prilagođene vrsti upita, uvek vidljiv telefon i jasni pozivi na akciju. Svaki poslat upit se meri, pa znate šta sajt zaista donosi.'],
                ['search',                'SEO osnova od prvog dana',  'Logična struktura stranica, opisni naslovi, mapa sajta i strukturirani podaci o firmi - temelj na kojem se kasnije gradi vidljivost na Google-u.'],
                ['lightning-charge-fill', 'Brzina i stabilnost',       'Sajt se otvara za trenutak i na slabijoj mobilnoj mreži. Brzina utiče i na utisak posetioca i na pozicije u pretrazi.'],
                ['star-fill',             'Poverenje i reference',     'Prostor za reference, sertifikate, partnere i tim - sve što poslovnom kupcu potvrđuje da sarađuje sa ozbiljnom firmom.'],
                ['globe',                 'Više jezika i tržišta',     'Za firme koje posluju sa inostranstvom pravimo jezičke verzije sa ispravnim oznakama za pretraživače, da svaki kupac vidi sajt na svom jeziku.'],
                ['tools',                 'Održavanje bez zastoja',    'Ažuriranja, rezervne kopije, bezbednosne provere i izmene sadržaja - po mesečnom dogovoru ili po potrebi.'],
            ],
        ],
        [
            'type' => 'steps', 'bg' => 'light', 'id' => 'proces',
            'eyebrow' => 'Kako radimo',
            'h2' => 'Kako nastaje poslovni sajt <em>-</em>',
            'lead' => 'Proces prilagođen firmama u kojima odluku donosi više ljudi - sa jasnim fazama, odobrenjima i jednom kontakt osobom.',
            'steps' => [
                ['Razgovor o ciljevima',   'Sa Vama i ljudima iz prodaje ili uprave definišemo kome se sajt obraća, koje usluge su prioritet i šta se smatra uspehom: broj upita, kvalitet kontakata ili zapošljavanje.'],
                ['Arhitektura i sadržaj',  'Pravimo mapu stranica i redosled informacija za svaku uslugu. Ako nemate tekstove, pišemo ih zajedno sa Vašim stručnjacima, da sadržaj bude tačan i razumljiv kupcu.'],
                ['Dizajn i razvoj',        'Dizajn usklađujemo sa vizuelnim identitetom firme, zatim ga kodiramo i proveravamo brzinu, prikaz na svim uređajima i ispravnost svake forme.'],
                ['Lansiranje i merenje',   'Objavljujemo sajt, postavljamo merenje upita i predajemo pristupe. Posle prvog meseca zajedno gledamo podatke i predlažemo šta vredi unaprediti.'],
            ],
        ],
        [
            'type' => 'chips', 'bg' => '', 'id' => 'delatnosti',
            'eyebrow' => 'Za koga radimo',
            'h2' => 'Firme kojima pravimo sajtove <em>-</em>',
            'lead' => 'Poslovne sajtove radimo za preduzeća različitih veličina - od porodičnih firmi do kompanija sa više sektora i tržišta.',
            'items' => [
                'Proizvodna preduzeća',
                'Građevinske i izvođačke firme',
                'Špedicija i međunarodni transport',
                'IT i softverske kompanije',
                'Knjigovodstvene i konsultantske kuće',
                'Advokatske kancelarije',
                'Distributeri i uvoznici',
                'Inženjering i projektni biroi',
                'Agencije za zapošljavanje',
                'Servisne i tehničke firme',
                'Privatne zdravstvene ustanove',
                'Centri za obuku i sertifikaciju',
            ],
        ],
        // Izdvojeni projekti - samostalna bela sekcija (partials/featured-projects.php), 2026-12-28
        [
            'type' => 'projects', 'bg' => 'light', 'id' => 'projekti-primeri',
            'slugs' => ['fitsport', 'gotovac', 'stetex'],
            'notes' => [
                'fitsport'  => 'Tri teretane kao jedan brend - cene, raspored i lokacije na jednom mestu, a kroz admin panel tim sam piše dvojezične novosti.',
                'gotovac'   => 'Sajt koji gradi poverenje pre prvog poziva - oblasti prava, tim i stručni blog na dva jezika, uz formu za online konsultacije.',
                'stetex'    => 'Postupak naplate štete objašnjen u četiri koraka, uz oblasti rada, iskustva klijenata i dugme za poziv koje stoji na vrhu ekrana.',
            ],
        ],
        [
            'type' => 'split', 'bg' => '', 'id' => 'cena',
            'eyebrow' => 'Cena',
            'h2' => 'Koliko košta sajt za firmu <em>-</em>',
            'lead' => 'Paket „Sajt za firmu“ počinje od {price_business}. Konačan iznos zavisi od tri stavke koje su karakteristične za poslovne sajtove.',
            'steps' => [
                ['Broj usluga i sektora', 'Firma sa jednom delatnošću i firma sa pet sektora nemaju isti obim. Svaka usluga dobija svoju stranicu, pa je njihov broj glavna stavka ponude.'],
                ['Jezičke verzije',       'Svaki dodatni jezik znači prevod, stručnu proveru termina i posebnu pripremu za pretragu na tom tržištu.'],
                ['Integracije',           'Povezivanje sa CRM-om, sistemom za zakazivanje, portalom za klijente ili internim programom procenjuje se pojedinačno.'],
            ],
            'note_h' => 'Detaljan pregled cena',
            'note'   => 'Uporedni pregled svih paketa, spisak onoga što ulazi u svaku cenu i troškove koji se plaćaju odvojeno pronaći ćete na stranici <a href="{lp_cena}">cena izrade sajta</a>. Za Vašu firmu pripremamo ponudu sa fiksnom cenom u roku od 24 sata.',
        ],
        [
            'type' => 'faq', 'bg' => 'cream', 'id' => 'pitanja',
            'eyebrow' => 'Česta pitanja',
            'h2' => 'Česta pitanja o sajtu za firmu <em>-</em>',
            'lead' => 'Pitanja koja nam direktori, vlasnici i marketing timovi postavljaju pre početka saradnje.',
            'items' => [
                ['briefcase', 'Po čemu se sajt za firmu razlikuje od prezentacionog sajta?',
                    'Prezentacioni sajt predstavlja ko ste. Sajt za firmu ide korak dalje: svaku uslugu objašnjava na posebnoj stranici, odgovara na pitanja koja kupac ima pre odluke i vodi ga do upita. Uz to dobija <strong>merenje upita</strong> i strukturu pripremljenu za rast u pretrazi.'],
                ['person', 'Da li ćemo moći sami da menjamo sadržaj?',
                    'Hoćete. Sajt za firmu dobija administraciju u kojoj Vaš tim menja tekstove i dodaje vesti, reference i otvorene pozicije, bez poznavanja programiranja. Pri predaji pokazujemo kako se sve to radi.'],
                ['bar-chart', 'Kako merite koliko upita donosi sajt?',
                    'Svaku poslatu formu, klik na broj telefona i klik na e-adresu beležimo kao konverziju u Google Analytics-u. Tako vidite koliko kontakata sajt donosi mesečno, sa kojih stranica i iz kojih izvora - pretrage, oglasa ili društvenih mreža.'],
                ['globe', 'Može li sajt da bude na više jezika?',
                    'Može. Najčešće radimo srpsku i englesku verziju, a po potrebi i druge jezike. Svaka verzija ima sopstvene adrese i tehničke oznake, pa Google korisnicima iz različitih zemalja prikazuje odgovarajući jezik.'],
                ['tools', 'Šta obuhvata održavanje poslovnog sajta?',
                    'Redovna ažuriranja, rezervne kopije, praćenje dostupnosti i bezbednosti, kao i manje izmene sadržaja. Održavanje je opciono, a obim prilagođavamo tome koliko često se sadržaj sajta Vaše firme menja.'],
                ['clock', 'Koliko traje izrada sajta za firmu?',
                    'Okvirno od četiri do šest nedelja, u zavisnosti od broja stranica i od toga da li pišemo tekstove. Najviše vremena obično odnosi priprema sadržaja i usaglašavanje unutar firme, pa rok delimo na faze sa jasnim datumima za Vaša odobrenja.'],
                ['arrow-repeat', 'Radite li redizajn sajta koji firma već ima?',
                    'Radimo. Polazimo od analize: koje stranice donose posete i upite, šta je zastarelo i šta treba sačuvati zbog pozicija u pretrazi. Novi sajt zatim gradimo tako da zadrži postojeću vidljivost, uz preusmerenja sa starih adresa.'],
                ['geo-alt', 'Sarađujete li sa firmama iz cele Srbije?',
                    'Da. Veći deo saradnje vodimo online - video sastanci, deljeni dokumenti i jasni rokovi - a kada je potrebno, dolazimo na sastanak uživo. Za firme iz dva grada u kojima najčešće radimo pripremili smo i posebne stranice: <a href="{lp_web_beograd}">izrada web sajta u Beogradu</a> i <a href="{lp_web_pancevo}">izrada web sajta u Pančevu</a>.'],
            ],
        ],
    ],
],
'en' => [
    'meta_title' => 'Business website development | VUG Digital Agency',
    'meta_desc'  => 'Business websites that bring in enquiries: a clear service offer, SEO foundations, speed and maintenance after launch. Free consultation and a quote within 24h.',
    'crumb'      => 'Business websites',
    'badge'      => 'Business websites',
    'h1'         => 'Websites for <em>businesses</em>',
    'lead'       => 'Your website is often the first place a future client, partner or employee judges your company. We build business websites that clearly present what you do, inspire trust and turn a visit into an enquiry - with a technical foundation for Google and support long after launch.',
    'img_alt'    => 'Business website development - VUG Digital Agency',
    'svc_type'   => 'Website development',
    'svc_name'   => 'Business website development',
    'price_key'  => 'business',
    'sections' => [
        [
            'type' => 'prose', 'bg' => 'cream', 'id' => 'tekst',
            'eyebrow' => 'Why VUG',
            'h2' => 'A website as part of your sales process <em>-</em>',
            'paras' => [
                'Business clients rarely decide in a single day. Before the first call, procurement, a director or the owner study your website, compare it with competitors and look for proof that you are a serious partner: references, a clear description of services, a contact person and a way of working. A site that doesn’t answer those questions doesn’t just lose a visit - it loses an enquiry that was never sent.',
                '<strong>That is why we plan a business website as a sales tool, not a business card.</strong> Every service gets its own page with a clear description, benefits and a call to action, and only a few clicks separate a visitor’s first visit from a sent enquiry.',
                'We build the technical side so the site is <span class="lp-mark">fast</span>, secure and search-ready from day one: a logical page structure, structured data about your company, a secure connection and tracking of every enquiry sent. After launch you know exactly how many contacts the site brings in and which pages they come from.',
                'Companies change - new services, people and markets arrive. We write the site in code that is easy to extend, and after launch we stay with you through <strong>regular maintenance, changes and new features</strong>, so there is no need to rebuild everything two years later.',
            ],
            'side_h' => 'A business website <em>includes</em>',
            'checks' => [
                ['briefcase',             'A page for every service',   'An offer the buyer understands without calling'],
                ['chat-left-text',        'Forms and calls to action',  'On every page - a short path to contact'],
                ['search',                'An SEO foundation',          'Structure, descriptions and data Google understands'],
                ['lightning-charge-fill', 'Fast loading',               'Lean code with no unnecessary plugins'],
                ['tools',                 'Maintenance and upgrades',   'Support after launch, too'],
            ],
        ],
        [
            'type' => 'cards', 'bg' => '', 'id' => 'usluge',
            'eyebrow' => 'What you get',
            'h2' => 'What a business website should do for you <em>-</em>',
            'lead' => 'Six things that set a website that wins work apart from one that merely exists.',
            'items' => [
                ['chat-left-text',        'Enquiries, not just visits',  'Forms tailored to the type of enquiry, a phone number that is always visible and clear calls to action. Every enquiry sent is tracked, so you know what the site really delivers.'],
                ['search',                'SEO foundations from day one', 'A logical page structure, descriptive titles, a sitemap and structured data about your company - the base on which visibility in Google is built later.'],
                ['lightning-charge-fill', 'Speed and stability',         'The site opens in an instant, even on a weaker mobile connection. Speed affects both the visitor’s impression and your search rankings.'],
                ['star-fill',             'Trust and references',        'Space for case studies, certificates, partners and your team - everything that confirms to a business buyer that they are dealing with a serious company.'],
                ['globe',                 'Multiple languages and markets', 'For companies that trade abroad we build language versions with the correct tags for search engines, so every buyer sees the site in their own language.'],
                ['tools',                 'Maintenance without downtime', 'Updates, backups, security checks and content changes - on a monthly agreement or as needed.'],
            ],
        ],
        [
            'type' => 'steps', 'bg' => 'light', 'id' => 'proces',
            'eyebrow' => 'How we work',
            'h2' => 'How a business website is made <em>-</em>',
            'lead' => 'A process designed for companies where several people take the decision - with clear phases, sign-offs and a single point of contact.',
            'steps' => [
                ['A conversation about goals', 'With you and the people from sales or management we define who the site speaks to, which services are the priority and what counts as success: the number of enquiries, the quality of leads or recruitment.'],
                ['Architecture and content',   'We map out the pages and the order of information for every service. If you don’t have the copy, we write it together with your specialists, so the content is accurate and clear to the buyer.'],
                ['Design and development',     'We align the design with your company’s visual identity, then code it and check the speed, the display on every device and that every form works.'],
                ['Launch and measurement',     'We publish the site, set up enquiry tracking and hand over access. After the first month we look at the data together and suggest what is worth improving.'],
            ],
        ],
        [
            'type' => 'chips', 'bg' => '', 'id' => 'delatnosti',
            'eyebrow' => 'Who we work with',
            'h2' => 'Companies we build websites for <em>-</em>',
            'lead' => 'We build business websites for companies of different sizes - from family firms to businesses with several divisions and markets.',
            'items' => [
                'Manufacturing companies',
                'Construction and contracting firms',
                'Freight forwarding and international transport',
                'IT and software companies',
                'Accounting and consulting firms',
                'Law firms',
                'Distributors and importers',
                'Engineering and design offices',
                'Recruitment agencies',
                'Service and technical companies',
                'Private healthcare providers',
                'Training and certification centres',
            ],
        ],
        // Izdvojeni projekti - samostalna bela sekcija (partials/featured-projects.php), 2026-12-28
        [
            'type' => 'projects', 'bg' => 'light', 'id' => 'projekti-primeri',
            'slugs' => ['fitsport', 'gotovac', 'stetex'],
            'notes' => [
                'fitsport'  => 'Three gyms as one brand - prices, the timetable and locations in one place, with an admin panel where the team writes bilingual news.',
                'gotovac'   => 'A website that builds trust before the first call - practice areas, the team and a bilingual expert blog, plus a consultation form.',
                'stetex'    => 'The claims process explained in four steps, with practice areas, client reviews and a call button that stays at the top of the screen.',
            ],
        ],
        [
            'type' => 'split', 'bg' => '', 'id' => 'cena',
            'eyebrow' => 'Pricing',
            'h2' => 'How much a business website costs <em>-</em>',
            'lead' => 'The “Business website” package starts from {price_business}. The final amount depends on three items typical of business websites.',
            'steps' => [
                ['Number of services and divisions', 'A company with one line of business and a company with five divisions don’t have the same scope. Every service gets its own page, so their number is the main item in the quote.'],
                ['Language versions',                'Each additional language means translation, an expert check of the terminology and separate preparation for search in that market.'],
                ['Integrations',                     'Connecting to a CRM, a booking system, a client portal or internal software is estimated individually.'],
            ],
            'note_h' => 'A detailed price overview',
            'note'   => 'A side-by-side overview of all packages, a list of what each price includes and the costs paid separately are on the <a href="{lp_cena}">website pricing</a> page. For your company we prepare a fixed-price quote within 24 hours.',
        ],
        [
            'type' => 'faq', 'bg' => 'cream', 'id' => 'pitanja',
            'eyebrow' => 'FAQ',
            'h2' => 'Frequently asked questions about business websites <em>-</em>',
            'lead' => 'Questions directors, owners and marketing teams ask us before we start working together.',
            'items' => [
                ['briefcase', 'How is a business website different from a brochure site?',
                    'A brochure site shows who you are. A business website goes a step further: it explains each service on a separate page, answers the questions a buyer has before deciding and guides them to an enquiry. It also comes with <strong>enquiry tracking</strong> and a structure prepared for growth in search.'],
                ['person', 'Will we be able to edit the content ourselves?',
                    'You will. A business website comes with an admin panel where your team edits copy and adds news, case studies and job openings without any programming knowledge. At handover we show you how it all works.'],
                ['bar-chart', 'How do you measure how many enquiries the site brings?',
                    'Every form submitted, every click on the phone number and every click on the email address is recorded as a conversion in Google Analytics. You see how many contacts the site brings each month, from which pages and from which sources - search, ads or social media.'],
                ['globe', 'Can the site be in several languages?',
                    'It can. Most often we build Serbian and English versions, and other languages when needed. Each version has its own addresses and technical tags, so Google shows users from different countries the right language.'],
                ['tools', 'What does maintaining a business website involve?',
                    'Regular updates, backups, uptime and security monitoring, and minor content changes. Maintenance is optional, and we adapt its scope to how often the content of your company’s site changes.'],
                ['clock', 'How long does it take to build a business website?',
                    'Approximately four to six weeks, depending on the number of pages and whether we write the copy. Preparing content and getting agreement inside the company usually take the most time, so we split the timeline into phases with clear dates for your sign-offs.'],
                ['arrow-repeat', 'Do you redesign a website the company already has?',
                    'We do. We start with an analysis: which pages bring visits and enquiries, what is out of date and what must be kept for the sake of search rankings. We then build the new site so it keeps its existing visibility, with redirects from the old addresses.'],
                ['geo-alt', 'Do you work with companies from all over Serbia?',
                    'Yes. Most of the collaboration runs online - video meetings, shared documents and clear deadlines - and when needed we come to meet in person. For companies from the two cities where we work most often we have also prepared dedicated pages: <a href="{lp_web_beograd}">website development in Belgrade</a> and <a href="{lp_web_pancevo}">website development in Pančevo</a>.'],
            ],
        ],
    ],
],
],

/* ══════════════════════════════════════════════════════════════════════════
   IZRADA INTERNET PRODAVNICE (po meri - bez gotovih šema, zahtev korisnika 2026-11-14)
   ══════════════════════════════════════════════════════════════════════════ */
'shop' => [
'img'  => 'shop-mockup.svg',
'sr' => [
    'meta_title' => 'Izrada internet prodavnice | VUG Digital Agency',
    'meta_desc'  => 'Izrada internet prodavnice po meri, bez gotovih šema: kartice, kurirske službe, administracija i SEO za proizvode. Besplatne konsultacije i ponuda za 24h.',
    'crumb'      => 'Izrada internet prodavnice',
    'badge'      => 'Web prodavnice po meri',
    'h1'         => 'Izrada internet <em>prodavnice</em>',
    'lead'       => 'Internet prodavnice pravimo u kodu pisanom po meri, bez gotovih šema i platformi koje određuju šta Vaša prodavnica sme da radi. Od kataloga i korpe do plaćanja, dostave i administracije - sve gradimo oko načina na koji Vi prodajete.',
    'img_alt'    => 'Izrada internet prodavnice po meri - VUG Digital Agency',
    'svc_type'   => 'Izrada internet prodavnica',
    'svc_name'   => 'Izrada internet prodavnice',
    'price_key'  => 'shop',
    'sections' => [
        [
            'type' => 'prose', 'bg' => 'cream', 'id' => 'tekst',
            'eyebrow' => 'Zašto VUG',
            'h2' => 'Prodavnica koja prati Vaš način prodaje <em>-</em>',
            'paras' => [
                'Izrada web prodavnice nije samo postavljanje proizvoda na internet. Kupac treba brzo da pronađe artikal, razume cenu i rok isporuke i završi kupovinu bez prepreka - a Vi treba da porudžbine obrađujete jednostavno, bez prepisivanja podataka iz jednog programa u drugi.',
                '<strong>Zato ne koristimo gotove šeme.</strong> Svaku prodavnicu pišemo od nule, prema Vašem asortimanu, cenovnoj politici i logistici. Ako prodajete na veliko i malo, imate posebne cene za partnere ili proizvode sa dosta opcija, prodavnica se pravi prema Vašem načinu rada, a ne obrnuto. Gotove platforme poput Shopify-a koristimo isključivo na zahtev klijenta.',
                'Kod internet prodaje brzina je direktno povezana sa prihodom: što kupac duže čeka, to je manja verovatnoća da će završiti kupovinu. Prodavnica pisana u <span class="lp-mark">čistom kodu</span> učitava samo ono što koristi, pa ostaje brza i kada katalog naraste na stotine i hiljade artikala.',
                'Posle lansiranja ostajemo partner u rastu: dodajemo nove načine plaćanja, integracije i funkcionalnosti kako posao napreduje, a <strong>prodavnica i kod ostaju Vaše vlasništvo</strong> - bez mesečne licence platforme i bez provizije po porudžbini.',
            ],
            'side_h' => 'Prodavnica <em>uključuje</em>',
            'checks' => [
                ['cart',      'Katalog i korpu',       'Kategorije, filteri, varijante i brza pretraga'],
                ['cash-coin', 'Plaćanje i dostavu',    'Kartice, pouzeće i obračun dostave'],
                ['grid',      'Administraciju',        'Proizvodi, porudžbine i zalihe na jednom mestu'],
                ['search',    'SEO za proizvode',      'Kategorije i artikli spremni za Google'],
                ['bar-chart', 'Praćenje prodaje',      'Merenje porudžbina i izvora kupaca'],
            ],
        ],
        [
            'type' => 'compare', 'bg' => '', 'id' => 'po-meri',
            'eyebrow' => 'Po meri ili gotova šema',
            'h2' => 'Zašto prodavnica po meri, a ne gotova šema <em>-</em>',
            'lead' => 'Gotove šeme i platforme su jeftinije na startu i mogu da posluže za probnu prodaju. Kada internet prodaja postane ozbiljan deo poslovanja, njihova ograničenja počinju da koštaju više od uštede.',
            'rows' => [
                ['Funkcionalnosti',        'Samo ono što šema ili dodaci podržavaju - posebne potrebe se rešavaju kompromisom', 'Sve što Vaš proces prodaje zahteva, bez ograničenja platforme'],
                ['Brzina',                 'Kod za stotine funkcija koje ne koristite i dodaci koji se međusobno opterećuju', 'Samo kod koji prodavnica zaista koristi'],
                ['Troškovi tokom vremena', 'Niža početna cena, ali često mesečne licence, plaćeni dodaci i provizije koje rastu sa prometom', 'Jednokratna izrada, bez licence i provizije po porudžbini'],
                ['Dizajn',                 'Izgled sličan hiljadama drugih prodavnica na istoj šemi', 'Dizajn građen za Vaš brend i Vaše kupce'],
                ['Nadogradnja',            'Ažuriranje šeme ili dodatka može da poremeti funkcije koje već rade', 'Nove funkcije dodajemo kontrolisano, jer poznajemo svaki deo koda'],
                ['Vlasništvo',             'Zavisnost od platforme, njenih pravila i cenovnika', 'Kod i podaci su Vaši i mogu da se prenesu bilo kome'],
            ],
        ],
        [
            'type' => 'cards', 'bg' => 'light', 'id' => 'funkcionalnosti',
            'eyebrow' => 'Funkcionalnosti',
            'h2' => 'Plaćanje, dostava i sve između <em>-</em>',
            'lead' => 'Integracije koje su domaćoj internet prodaji zaista potrebne, povezane tako da porudžbina od korpe do isporuke prolazi bez ručnog prepisivanja.',
            'items' => [
                ['cash-coin',   'Plaćanje karticama',              'Povezivanje sa sistemom za internet naplatu Vaše banke za sigurno plaćanje karticama, uz plaćanje pouzećem i uplatu na račun.'],
                ['send-fill',   'Kurirske službe',                 'Obračun dostave po težini, zoni ili iznosu porudžbine i priprema podataka o pošiljkama za kurirsku službu sa kojom već radite.'],
                ['grid',        'Administracija prodavnice',       'Unos i izmena proizvoda, praćenje porudžbina i njihovih statusa, upravljanje zalihama i akcijama - u panelu koji ne traži tehničko znanje.'],
                ['diagram-3',   'Veza sa poslovnim programom',     'Razmena artikala, cena, zaliha i porudžbina sa Vašim knjigovodstvenim ili ERP programom, kako se podaci ne bi unosili dva puta.'],
                ['search',      'SEO za kategorije i proizvode',   'Jedinstveni naslovi i opisi, čiste adrese, strukturirani podaci o proizvodima i brzo učitavanje - da se kategorije i artikli pojavljuju u pretrazi.'],
                ['tag',         'Akcije, kuponi i B2B cene',       'Popusti po kategoriji ili proizvodu, kupon kodovi, besplatna dostava iznad određenog iznosa i posebni cenovnici za poslovne kupce.'],
            ],
        ],
        [
            'type' => 'steps', 'bg' => '', 'id' => 'proces',
            'eyebrow' => 'Kako radimo',
            'h2' => 'Od kataloga do prve porudžbine <em>-</em>',
            'lead' => 'Internet prodavnicu gradimo u četiri faze, sa probnim kupovinama pre nego što prodavnica postane dostupna kupcima.',
            'steps' => [
                ['Analiza asortimana i logistike', 'Prolazimo kroz Vaše proizvode, varijante, cene, načine plaćanja i dostave, kao i programe koje već koristite. Na osnovu toga definišemo šta prodavnica mora da ume od prvog dana.'],
                ['Struktura i dizajn',             'Planiramo kategorije, filtere i put kupca od pretrage do potvrde porudžbine, a dizajn prilagođavamo Vašem brendu i vrsti proizvoda.'],
                ['Razvoj i integracije',           'Programiramo katalog, korpu i administraciju, povezujemo plaćanje i dostavu i unosimo ili uvozimo proizvode.'],
                ['Probna kupovina i lansiranje',   'Pre otvaranja prolazimo kroz probne porudžbine sa svim načinima plaćanja i dostave. Tek kada sve radi bez greške, prodavnica se otvara za kupce, a mi ostajemo uz Vas tokom prvih nedelja prodaje.'],
            ],
        ],
        [
            'type' => 'split', 'bg' => 'cream', 'id' => 'cena',
            'eyebrow' => 'Cena',
            'h2' => 'Koliko košta izrada internet prodavnice <em>-</em>',
            'lead' => 'Internet prodavnica po meri počinje od {price_shop}. Taj iznos pokriva katalog, korpu, plaćanje, dostavu i administraciju, a na konačnu cenu najviše utiču tri stvari.',
            'steps' => [
                ['Veličina i složenost kataloga', 'Broj proizvoda, varijante (veličine, boje, pakovanja) i posebni atributi za filtriranje. Uvoz velikog broja artikala iz postojećeg programa radimo automatski i procenjujemo posebno.'],
                ['Integracije',                   'Svaka veza sa spoljnim sistemom - bankom, kurirskom službom, ERP-om ili knjigovodstvenim programom - zaseban je deo posla i u ponudi stoji kao posebna stavka.'],
                ['Posebna pravila prodaje',       'Veleprodajni cenovnici, korisnički nalozi za partnere, konfigurator proizvoda ili prodaja na više jezika i u više valuta.'],
            ],
            'note_h' => 'Uporedite sa ostalim paketima',
            'note'   => 'Cene prezentacionog sajta i sajta za firmu, kao i spisak onoga što je uključeno u svaki paket, objavili smo na stranici <a href="{lp_cena}">cena izrade sajta</a>. Za Vašu prodavnicu šaljemo pisanu ponudu u roku od 24 sata, bez obaveze.',
        ],
        [
            'type' => 'faq', 'bg' => '', 'id' => 'pitanja',
            'eyebrow' => 'Česta pitanja',
            'h2' => 'Česta pitanja o izradi internet prodavnice <em>-</em>',
            'lead' => 'Šta nas trgovci najčešće pitaju pre nego što krenu u internet prodaju ili pređu sa postojeće platforme.',
            'items' => [
                ['code-slash', 'Zašto ne radite prodavnice na gotovim šemama?',
                    'Gotova šema je dobar izbor kada želite brzo i jeftino da isprobate prodaju. Ozbiljnoj prodavnici ubrzo zatreba nešto što šema ne podržava, pa se problem rešava dodacima koji usporavaju sajt, plaćaju se mesečno i ne rade uvek zajedno. Kod pisan po meri <strong>nema tu granicu</strong>: svaka funkcija koja Vam zatreba može da se doda, bez promene platforme.'],
                ['cash-coin', 'Koji načini plaćanja mogu da se povežu?',
                    'Plaćanje platnim karticama preko Vaše banke, pouzećem i uplatom na račun, a po potrebi i drugi načini koje Vaša banka podržava. Za kartice je potreban ugovor sa bankom o internet naplati - mi preuzimamo tehnički deo povezivanja i testiranja.'],
                ['send-fill', 'Može li prodavnica da se poveže sa kurirskom službom?',
                    'Može. Cenu dostave računamo po težini, zoni ili iznosu porudžbine, a podatke o pošiljkama pripremamo u obliku koji Vaša kurirska služba koristi. Gde kurirska služba nudi direktnu vezu, porudžbine se prenose automatski, bez ručnog unosa.'],
                ['grid', 'Da li ću moći sam da dodajem proizvode?',
                    'Hoćete. Kroz administraciju dodajete i menjate proizvode, cene, zalihe i akcije, pratite porudžbine i menjate im status. Za veće kataloge omogućavamo i uvoz iz Excel tabele ili iz Vašeg poslovnog programa.'],
                ['clock', 'Koliko traje izrada internet prodavnice?',
                    'Okvirno od šest do deset nedelja. Rok najviše zavisi od broja integracija i od toga koliko su podaci o proizvodima spremni - fotografije, opisi i cene. Ako unos proizvoda preuzimamo mi, planiramo ga kao posebnu fazu.'],
                ['search', 'Mogu li moji proizvodi da se pojave na Google-u?',
                    'Mogu. Svaka kategorija i svaki proizvod dobijaju sopstvenu adresu, naslov i opis, a stranice proizvoda nose strukturirane podatke o ceni i dostupnosti. Tako Google tačno razume šta prodajete i po kojoj ceni.'],
                ['person', 'Kome pripada prodavnica posle izrade?',
                    'Vama. Kod, baza proizvoda i podaci o kupcima su Vaše vlasništvo, bez mesečne licence platforme i bez provizije po porudžbini. Domen i hosting se registruju na Vašu firmu, pa prodavnicu u svakom trenutku možete da prenesete.'],
                ['briefcase', 'Radite li prodavnice za veleprodaju (B2B)?',
                    'Radimo. Za veleprodaju pravimo naloge za partnere sa posebnim cenovnicima, minimalnim količinama i odloženim plaćanjem, a porudžbine mogu da se prenose direktno u Vaš poslovni program. Ista prodavnica može istovremeno da prodaje i krajnjim kupcima.'],
            ],
        ],
    ],
],
'en' => [
    'meta_title' => 'E-commerce website development | VUG Digital Agency',
    'meta_desc'  => 'Custom online shop development with no ready-made themes: card payments, couriers, an admin panel and product SEO. Free consultation and a quote within 24h.',
    'crumb'      => 'Online shop development',
    'badge'      => 'Custom-built online shops',
    'h1'         => 'Online shop <em>development</em>',
    'lead'       => 'We build online shops in custom-written code, without ready-made themes and platforms that decide what your shop is allowed to do. From the catalogue and basket to payments, delivery and the admin panel - we build everything around the way you sell.',
    'img_alt'    => 'Custom online shop development - VUG Digital Agency',
    'svc_type'   => 'E-commerce development',
    'svc_name'   => 'Online shop development',
    'price_key'  => 'shop',
    'sections' => [
        [
            'type' => 'prose', 'bg' => 'cream', 'id' => 'tekst',
            'eyebrow' => 'Why VUG',
            'h2' => 'A shop that follows the way you sell <em>-</em>',
            'paras' => [
                'Building an online shop isn’t just putting products on the internet. The customer needs to find an item quickly, understand the price and delivery time and complete the purchase without obstacles - and you need to process orders easily, without copying data from one program to another.',
                '<strong>That is why we don’t use ready-made themes.</strong> We write every shop from scratch, around your product range, pricing policy and logistics. If you sell wholesale and retail, have special prices for partners or products with many options, the shop is built around the way you work, not the other way round. We use ready-made platforms such as Shopify only at a client’s request.',
                'In online retail, speed is directly linked to revenue: the longer a customer waits, the less likely they are to complete the purchase. A shop written in <span class="lp-mark">clean code</span> loads only what it uses, so it stays fast even when the catalogue grows to hundreds or thousands of items.',
                'After launch we remain a partner in your growth: we add new payment methods, integrations and features as the business develops, and <strong>the shop and its code remain your property</strong> - with no monthly platform licence and no commission per order.',
            ],
            'side_h' => 'The shop <em>includes</em>',
            'checks' => [
                ['cart',      'Catalogue and basket',   'Categories, filters, variants and fast search'],
                ['cash-coin', 'Payment and delivery',   'Cards, cash on delivery and shipping costs'],
                ['grid',      'An admin panel',         'Products, orders and stock in one place'],
                ['search',    'Product SEO',            'Categories and items ready for Google'],
                ['bar-chart', 'Sales tracking',         'Measuring orders and where customers come from'],
            ],
        ],
        [
            'type' => 'compare', 'bg' => '', 'id' => 'po-meri',
            'eyebrow' => 'Custom or ready-made',
            'h2' => 'Why a custom shop rather than a ready-made theme <em>-</em>',
            'lead' => 'Ready-made themes and platforms are cheaper at the start and can work for a trial run. Once online sales become a serious part of the business, their limitations start to cost more than they saved.',
            'rows' => [
                ['Functionality',      'Only what the theme or plugins support - special needs are solved with compromises', 'Everything your sales process requires, with no platform limits'],
                ['Speed',              'Code for hundreds of features you don’t use, and plugins that weigh each other down', 'Only the code the shop actually uses'],
                ['Costs over time',    'A lower starting price, but often monthly licences, paid plugins and commissions that grow with turnover', 'A one-off build, with no licence and no commission per order'],
                ['Design',             'A look similar to thousands of other shops on the same theme', 'A design built for your brand and your customers'],
                ['Upgrades',           'Updating the theme or a plugin can break features that already work', 'We add new features in a controlled way, because we know every part of the code'],
                ['Ownership',          'Dependence on the platform, its rules and its price list', 'The code and data are yours and can be handed over to anyone'],
            ],
        ],
        [
            'type' => 'cards', 'bg' => 'light', 'id' => 'funkcionalnosti',
            'eyebrow' => 'Features',
            'h2' => 'Payments, delivery and everything in between <em>-</em>',
            'lead' => 'The integrations online retail in Serbia really needs, connected so an order goes from basket to delivery without manual re-typing.',
            'items' => [
                ['cash-coin',   'Card payments',                  'A connection to your bank’s online payment system for secure card payments, alongside cash on delivery and bank transfer.'],
                ['send-fill',   'Courier services',               'Shipping costs by weight, zone or order value, and shipment data prepared for the courier you already work with.'],
                ['grid',        'Shop admin panel',               'Adding and editing products, tracking orders and their status, managing stock and promotions - in a panel that needs no technical knowledge.'],
                ['diagram-3',   'Link to your business software', 'Exchange of items, prices, stock and orders with your accounting or ERP software, so data never has to be entered twice.'],
                ['search',      'SEO for categories and products', 'Unique titles and descriptions, clean URLs, product structured data and fast loading - so categories and items can appear in search.'],
                ['tag',         'Promotions, coupons and B2B prices', 'Discounts by category or product, coupon codes, free delivery above a set amount and separate price lists for business customers.'],
            ],
        ],
        [
            'type' => 'steps', 'bg' => '', 'id' => 'proces',
            'eyebrow' => 'How we work',
            'h2' => 'From catalogue to first order <em>-</em>',
            'lead' => 'We build an online shop in four phases, with test purchases before the shop becomes available to customers.',
            'steps' => [
                ['Product range and logistics analysis', 'We go through your products, variants, prices, payment and delivery methods, and the software you already use. On that basis we define what the shop must be able to do from day one.'],
                ['Structure and design',                 'We plan the categories, filters and the customer’s path from search to order confirmation, and adapt the design to your brand and type of product.'],
                ['Development and integrations',         'We program the catalogue, basket and admin panel, connect payment and delivery, and enter or import the products.'],
                ['Test purchases and launch',            'Before opening we run test orders with every payment and delivery method. Only when everything works as it should does the shop open to customers, and we stay with you through the first weeks of sales.'],
            ],
        ],
        [
            'type' => 'split', 'bg' => 'cream', 'id' => 'cena',
            'eyebrow' => 'Pricing',
            'h2' => 'How much online shop development costs <em>-</em>',
            'lead' => 'A custom online shop starts from {price_shop}. That covers the catalogue, basket, payment, delivery and admin panel, and three things affect the final price most.',
            'steps' => [
                ['Size and complexity of the catalogue', 'The number of products, variants (sizes, colours, pack sizes) and special attributes for filtering. Importing a large number of items from existing software is automated and estimated separately.'],
                ['Integrations',                         'Every link to an external system - a bank, a courier, an ERP or accounting software - is a separate part of the job and appears in the quote as a separate item.'],
                ['Special sales rules',                  'Wholesale price lists, user accounts for partners, a product configurator or selling in several languages and currencies.'],
            ],
            'note_h' => 'Compare with the other packages',
            'note'   => 'The prices of a brochure website and a business website, along with what each package includes, are published on the <a href="{lp_cena}">website pricing</a> page. For your shop we send a written quote within 24 hours, with no obligation.',
        ],
        [
            'type' => 'faq', 'bg' => '', 'id' => 'pitanja',
            'eyebrow' => 'FAQ',
            'h2' => 'Frequently asked questions about online shop development <em>-</em>',
            'lead' => 'What retailers ask us most often before they start selling online or move away from their current platform.',
            'items' => [
                ['code-slash', 'Why don’t you build shops on ready-made themes?',
                    'A ready-made theme is a good choice when you want to test online sales quickly and cheaply. A serious shop soon needs something the theme doesn’t support, and the problem gets solved with plugins that slow the site down, cost money every month and don’t always work together. Custom code <strong>has no such ceiling</strong>: any feature you need can be added, without changing platform.'],
                ['cash-coin', 'Which payment methods can be connected?',
                    'Card payments through your bank, cash on delivery and bank transfer, and other methods your bank supports when needed. Card payments require an online acquiring agreement with the bank - we take care of the technical side of connecting and testing.'],
                ['send-fill', 'Can the shop be connected to a courier service?',
                    'It can. We calculate shipping by weight, zone or order value, and prepare shipment data in the format your courier uses. Where the courier offers a direct connection, orders are transferred automatically, with no manual entry.'],
                ['grid', 'Will I be able to add products myself?',
                    'You will. In the admin panel you add and edit products, prices, stock and promotions, track orders and change their status. For larger catalogues we also enable import from an Excel spreadsheet or from your business software.'],
                ['clock', 'How long does it take to build an online shop?',
                    'Approximately six to ten weeks. The timeline depends mostly on the number of integrations and on how ready the product data is - photos, descriptions and prices. If we take over entering the products, we plan it as a separate phase.'],
                ['search', 'Can my products appear on Google?',
                    'They can. Every category and every product gets its own address, title and description, and product pages carry structured data about price and availability. That way Google understands exactly what you sell and at what price.'],
                ['person', 'Who owns the shop once it is built?',
                    'You do. The code, the product database and the customer data are your property, with no monthly platform licence and no commission per order. The domain and hosting are registered to your company, so you can move the shop at any time.'],
                ['briefcase', 'Do you build wholesale (B2B) shops?',
                    'We do. For wholesale we build partner accounts with separate price lists, minimum quantities and deferred payment, and orders can be passed straight into your business software. The same shop can sell to consumers at the same time.'],
            ],
        ],
    ],
],
],

], /* end pages */
];
