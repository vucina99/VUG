<?php
/**
 * VUG - lokalne landing stranice za izradu web sajtova po gradovima.
 * Dvojezično (SR/EN), koristi zajednički layout: partials/head + header + footer.
 *
 * Čisti URL-ovi (.htaccess):
 *   /izrada-web-sajta-<grad>, /vodjenje-drustvenih-mreza-<grad>, /marketing-agencija-<grad>
 *   i engleske adrese (/en/web-design-<grad>, /en/social-media-management-<grad>,
 *   /en/digital-marketing-agency-<grad>) -> landing.php. Adrese su u php/routes.php.
 */

require __DIR__ . '/php/routes.php';
$req  = $_SERVER['REQUEST_URI'] ?? '';
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

// Usluga ('web' izrada sajta, 'social' društvene mreže, 'marketing' oglašavanje,
// Google profil, SEO), grad i jezik dolaze iz PUTANJE (php/routes.php), ne iz
// query parametara - tako ?loc=… u adresi ne može da podmetne drugu stranicu.
$route = vug_route_match($base);
if ($route && preg_match('/^(web|social|marketing)-(pancevo|beograd)$/', $route['key'], $m)) {
    [, $svc, $loc] = $m;
    $lang = $route['lang'];
} elseif (vug_request_path($base) === 'landing.php') {
    // Direktan pristup /landing.php?… (stari linkovi): parametri, pa 301 na čist URL niže.
    $loc  = in_array($_GET['loc'] ?? '', ['pancevo', 'beograd'], true) ? $_GET['loc'] : 'pancevo';
    $svc  = in_array($_GET['svc'] ?? '', ['web', 'social', 'marketing'], true) ? $_GET['svc'] : 'web';
    $lang = (($_GET['lang'] ?? '') === 'en') ? 'en' : 'sr';
} else {
    require __DIR__ . '/404.php';
    exit;
}
$route_key = $svc . '-' . $loc;
$t = require __DIR__ . '/lang/' . $lang . '.php';
require __DIR__ . '/php/icons.php';
require __DIR__ . '/php/org.php';

$SITE_URL = 'https://vugagency.com';

$phone_clean = preg_replace('/\s+/', '', $t['contact_info_phone']);
$phone_intl  = '+381' . ltrim($phone_clean, '0');

/* ──────────────────────────────────────────────────────────────────────────
   Podaci po gradu (name = nominativ, loc = lokativ „u …”, gen = genitiv).
   VAŽNO ZA SEO: tekst (intro, naslov sekcije, pasusi, meta, lista „uključuje“
   u herou) je NAMERNO jedinstven za svaki grad - Pančevo i Beograd nemaju isti
   sadržaj. `checks` je do 2026-10-06 bio zajednički u $COPY, pa je pet stavki
   bilo identično na obe stranice iste usluge - ne vraćati ga u $COPY.
   ────────────────────────────────────────────────────────────────────────── */
$CITY = [
    'pancevo' => [
        'other' => 'beograd', 'region' => 'RS-14',
        'sr' => [
            'name' => 'Pančevo', 'loc' => 'Pančevu', 'gen' => 'Pančeva',
            'intro' => 'Potreban Vam je moderan, brz i profesionalan web sajt? VUG Digital Agency pruža uslugu izrade web sajtova u Pančevu, uz individualan pristup, unikatan dizajn i SEO optimizaciju. Kreiramo sajtove koji predstavljaju Vaš biznis, privlače potencijalne klijente i doprinose rastu poslovanja.',
            'sec_h2' => 'Zašto Vašem biznisu u Pančevu treba profesionalan sajt?',
            'p1' => 'Pančevo je grad u kojem posao i dalje najviše ide od preporuke i poznanstva - ali sve više kupaca prvo „proveri“ firmu na internetu pre nego što pozove. Ako Vas u tom trenutku ne pronađu ili naiđu na zastareo sajt, poverenje tiho odlazi konkurenciji koja je uložila u svoje online prisustvo.',
            'p2' => '<strong>Mi smo domaća agencija iz Pančeva.</strong> Za dogovor Vam ne treba više od kratke šetnje ili poziva, a sve možemo rešiti i online. Izrada web sajtova i web aplikacija je jedna od naših ključnih delatnosti: svaki projekat radimo posvećeno i po meri Vašeg posla, bez šablonskih rešenja koja se ne izdvajaju od drugih.',
            'p3' => 'Za lokalni biznis presudno je da se pojavi baš kad neko iz okoline traži uslugu. Zato Vaš sajt gradimo da bude <span class="lp-mark">brz</span>, pregledan i prilagođen svim mobilnim telefonima, te povezan sa Google profilom i mapama - da Vas podjednako lako nađu klijenti iz Pančeva, Srbije pa i celog sveta.',
            'p4' => 'Radimo sa klijentima iz svih delatnosti. Pre nego što napravimo prvi korak ka realizaciji projekta, dobro se upoznamo sa Vašim biznisom: čime se bavite, ko su Vaši klijenti i šta želite da postignete. Tek onda gradimo sajt po meri - uz direktan razgovor, jasne rokove i cene bez skrivenih troškova - tako da rezultat nije samo još jedan web sajt na internetu, već web sajt koji će Vam donositi <strong>konkretne pozive i upite</strong>.',
            'meta_title' => 'Izrada web sajta Pančevo | VUG Digital Agency',
            'meta_desc'  => 'Izrada sajtova u Pančevu sa fokusom na kvalitet, funkcionalnost i rezultate. Predstavite svoj biznis na pravi način. Besplatne konsultacije i ponuda za 24h.',
            'checks' => [
                ['palette2', 'Dizajn po meri Vašeg brenda', 'Unikatan dizajn koji gradimo za Vas'],
                ['phone', 'Prilagođen mobilnim uređajima', 'Pregledan prikaz na telefonu, tabletu i računaru'],
                ['graph-up', 'Brz i lako se pronalazi', 'Brzo učitavanje i spremnost za Google pretragu'],
                ['cash-coin', 'Napravljen da donosi upite', 'Jasni pozivi na akciju koji pretvaraju posetioce u klijente'],
                ['tools', 'Podrška nakon lansiranja', 'Tu smo za izmene, savete i održavanje'],
            ],
        ],
        'en' => [
            'name' => 'Pančevo', 'loc' => 'Pančevo', 'gen' => 'Pančevo',
            'intro' => 'Do you need a modern, fast and professional website? VUG Digital Agency provides website development in Pančevo, with an individual approach, unique design and SEO optimisation. We create websites that represent your business, attract potential clients and contribute to your growth.',
            'sec_h2' => 'Why your Pančevo business needs a professional website',
            'p1' => 'In Pančevo, business still grows mostly through word of mouth and personal contacts - but more and more customers now “check” a company online before they ever call. If they can’t find you at that moment, or land on an outdated site, trust quietly moves to a competitor who invested in their online presence.',
            'p2' => '<strong>We are a local agency based in Pančevo.</strong> Arranging a meeting is as easy as a short walk or a call, and we can handle everything online too. Building websites and web applications is one of our core activities: we treat every project with care and tailor it to your business, never using cookie-cutter templates that don’t stand out from the rest.',
            'p3' => 'For a local business it’s crucial to show up the very moment someone nearby searches for a service. That’s why we build your site to be <span class="lp-mark">fast</span>, clear and optimised for all mobile phones, and connected to your Google profile and maps - so clients from Pančevo, across Serbia and around the world can find you with equal ease.',
            'p4' => 'We work with clients from every industry. Before we take the first step towards your project, we get to know your business properly: what your business is about, who your clients are and what you want to achieve. Only then do we build a tailored site - through direct conversation, clear deadlines and pricing with no hidden costs - so the result isn’t just another website on the internet, but a website that will bring you <strong>real calls and enquiries</strong>.',
            'meta_title' => 'Web design and development Pančevo | VUG Digital Agency',
            'meta_desc'  => 'Website development in Pančevo focused on quality, functionality and results. Present your business the right way. Free consultation and a quote within 24h.',
            'checks' => [
                ['palette2', 'Design tailored to your brand', 'A unique design we build just for you'],
                ['phone', 'Optimised for mobile devices', 'Easy to read on phones, tablets and desktops'],
                ['graph-up', 'Fast and easy to find', 'Fast loading and search-ready'],
                ['cash-coin', 'Built to bring enquiries', 'Clear calls to action that turn visitors into clients'],
                ['tools', 'Support after launch', 'We’re here for changes, advice and maintenance'],
            ],
        ],
    ],
    'beograd' => [
        'other' => 'pancevo', 'region' => 'RS-00',
        'sr' => [
            'name' => 'Beograd', 'loc' => 'Beogradu', 'gen' => 'Beograda',
            'intro' => 'Na tržištu na kojem je konkurencija velika, Vaš web sajt mora da bude više od digitalne prezentacije. U VUG Digital Agency razvijamo profesionalne web sajtove za kompanije i preduzetnike u Beogradu, sa fokusom na dizajn, funkcionalnost i korisničko iskustvo.',
            'sec_h2' => 'Kako se izdvojiti sajtom na beogradskom tržištu?',
            'p1' => 'Beograd je najveće i najzahtevnije tržište u Srbiji - za pažnju istih kupaca svakodnevno se bori na hiljade firmi. Ovde nije dovoljno samo „imati sajt“. Ako se sporo učitava, izgleda zastarelo ili se ne pojavljuje u rezultatima pretrage, korisnik će za svega nekoliko sekundi preći na konkurenciju. Da biste zadržali njegovu pažnju, Vaše online prisustvo mora od prvog trenutka da <strong>uliva poverenje</strong>.',
            'p2' => '<strong>Tu VUG pravi razliku.</strong> Izrada web sajtova i web aplikacija jedna je od naših ključnih delatnosti, a svakom projektu pristupamo strateški. Analiziramo kome se obraćate, kako nastupa Vaša konkurencija i šta je potrebno da Vaša ponuda bude predstavljena jasnije, brže i ubedljivije. Rezultat je sajt po meri Vašeg poslovanja, osmišljen da Vas izdvoji na tržištu.',
            'p3' => 'Svaki sajt izrađujemo tako da bude <span class="lp-mark">brz</span>, pregledan i potpuno prilagođen svim uređajima. Jasna struktura vodi posetioca od prvog kontakta sa Vašim brendom do poziva, poruke ili slanja upita. Pre početka projekta detaljno se upoznajemo sa Vašim poslovanjem, ciljevima i konkurencijom, kako konačno rešenje ne bi bilo samo vizuelno privlačno, već i usmereno ka konkretnim rezultatima.',
            'p4' => 'Sarađujemo sa firmama različitih veličina i delatnosti širom Beograda. Komunikaciju vodimo brzo i profesionalno, uživo ili online, uz jasno definisane rokove i transparentne cene bez skrivenih troškova. Naš cilj nije da napravimo još jedan sajt koji će se izgubiti među konkurencijom, već <strong>digitalno rešenje koje će Vam donositi konkretne upite i nove klijente</strong>.',
            'meta_title' => 'Izrada web sajta Beograd | VUG Digital Agency',
            'meta_desc'  => 'Profesionalna izrada web sajtova u Beogradu, prilagođena Vašem poslovanju. Moderan dizajn, brzina i SEO optimizacija. Besplatne konsultacije i ponuda za 24h.',
            // „za“, ne „u“: nemamo kancelariju u Beogradu (adresa na stranici je pančevačka).
            'badge'      => 'Digitalna agencija za Beograd',
            'checks' => [
                ['palette2', 'Vizuelni identitet bez šablona', 'Izgled koji se ne meša sa stotinama sličnih sajtova'],
                ['phone', 'Prilagođen svakom ekranu', 'Većina posetilaca dolazi sa telefona - njih planiramo prve'],
                ['graph-up', 'Vidljiv na Google pretrazi', 'Tehnička SEO osnova i optimizovana brzina od prvog dana'],
                ['cash-coin', 'Fokus na upite i prodaju', 'Svaka stranica vodi posetioca ka pozivu ili poruci'],
                ['tools', 'Održavanje i dorade', 'Posle lansiranja ostajemo uz Vas za izmene i nove funkcije'],
            ],
        ],
        'en' => [
            'name' => 'Belgrade', 'loc' => 'Belgrade', 'gen' => 'Belgrade',
            'intro' => 'In a market where competition is fierce, your website has to be more than a digital brochure. At VUG Digital Agency we build professional websites for companies and entrepreneurs in Belgrade, with a focus on design, functionality and user experience.',
            'sec_h2' => 'How to stand out with a website in the Belgrade market',
            'p1' => 'Belgrade is the largest and most demanding market in Serbia - thousands of companies compete for the same customers every single day. Here it isn’t enough to simply “have a website”. If it loads slowly, looks dated or doesn’t appear in search results, the user will move on to a competitor within seconds. To hold their attention, your online presence has to <strong>inspire trust</strong> from the very first moment.',
            'p2' => '<strong>This is where VUG makes the difference.</strong> Building websites and web applications is one of our core activities, and we approach every project strategically. We analyse who you’re addressing, how your competitors present themselves and what it takes for your offer to come across more clearly, faster and more convincingly. The result is a site tailored to your business, designed to set you apart in the market.',
            'p3' => 'We build every website to be <span class="lp-mark">fast</span>, clear and fully responsive on all devices. A clear structure guides visitors from their first contact with your brand to a call, a message or an enquiry. Before the project begins we get to know your business, goals and competitors in detail, so the final solution isn’t just visually appealing but geared towards real results.',
            'p4' => 'We work with companies of different sizes and industries across Belgrade. We communicate quickly and professionally, in person or online, with clearly defined deadlines and transparent pricing with no hidden costs. Our goal isn’t to build just another site that gets lost among the competition, but a <strong>digital solution that brings you real enquiries and new clients</strong>.',
            'meta_title' => 'Web design and development Belgrade | VUG Digital Agency',
            'meta_desc'  => 'Professional website development in Belgrade, tailored to your business. Modern design, speed and SEO optimisation. Free consultation and a quote within 24h.',
            'badge'      => 'Digital agency for Belgrade',
            'checks' => [
                ['palette2', 'A visual identity with no templates', 'A look that doesn’t blend in with hundreds of similar sites'],
                ['phone', 'Built for every screen', 'Most visitors arrive on a phone - we plan for them first'],
                ['graph-up', 'Visible in Google Search', 'A technical SEO foundation and optimised speed from day one'],
                ['cash-coin', 'Focused on enquiries and sales', 'Every page guides the visitor towards a call or a message'],
                ['tools', 'Maintenance and upgrades', 'After launch we stay with you for changes and new features'],
            ],
        ],
    ],
];

/* ── Sadržaj za VOĐENJE DRUŠTVENIH MREŽA (jedinstven po gradu) ── */
$CITY_SOCIAL = [
    'pancevo' => [
        'other' => 'beograd', 'region' => 'RS-14',
        'sr' => [
            'name' => 'Pančevo', 'loc' => 'Pančevu', 'gen' => 'Pančeva',
            'intro' => 'Potrebno Vam je profesionalno vođenje društvenih mreža u Pančevu? VUG kreira sadržaj, dizajn i kampanje koje Vaš brend čine prepoznatljivim i dovode nove kupce - dok se Vi bavite svojim poslom.',
            'sec_h2' => 'Zašto Vašem biznisu u Pančevu treba prisustvo na mrežama?',
            'p1' => 'Vaši kupci u Pančevu svakodnevno provode sate na Instagramu, Facebook-u i TikTok-u. Ako Vas tamo nema - ili objavljujete neredovno i bez plana - konkurencija preuzima pažnju koja je mogla biti Vaša. Aktivan i osmišljen profil gradi poverenje i drži Vaš brend ispred pravih ljudi.',
            'p2' => '<strong>Vođenje društvenih mreža je jedna od naših ključnih delatnosti.</strong> Ne objavljujemo nasumično - pravimo strategiju: kome se obraćate, šta objavljujemo, kada i sa kojim ciljem. Vi se fokusirate na biznis, a mreže rade za Vas.',
            'p3' => 'Za svaki profil pravimo <span class="lp-mark">mesečni plan sadržaja</span>, dizajniramo vizuale, snimamo i montiramo reels, pišemo tekstove i odgovaramo na poruke i komentare. Sve na jednom mestu, sa jasnim tonom Vašeg brenda.',
            'p4' => 'Pre nego što krenemo, upoznamo se sa Vašim poslovanjem i ciljevima. Radimo sa firmama, radnjama i lokalima iz Pančeva i okoline - uz jasne rokove, transparentne cene i mesečne izveštaje, tako da tačno vidite šta dobijate za svoj novac.',
            'meta_title' => 'Vođenje društvenih mreža Pančevo | VUG Digital Agency',
            'meta_desc'  => 'Vođenje društvenih mreža u Pančevu - plan sadržaja, dizajn vizuala, reels i oglasi koji dovode nove kupce. Besplatne konsultacije i ponuda za 24h.',
            'checks' => [
                ['tag', 'Kalendar objava', 'Mesečni plan sadržaja i redovno objavljivanje'],
                ['palette2', 'Dizajn vizuala', 'Grafika, priče i reels koji privlače pažnju'],
                ['chat-dots', 'Komunikacija sa pratiocima', 'Odgovaramo na poruke i komentare umesto Vas'],
                ['cash-coin', 'Oglašavanje (Meta Ads)', 'Ciljane kampanje usmerene na nove kupce i upite'],
                ['graph-up', 'Mesečni izveštaji', 'Jasni rezultati i preporuke za sledeći korak'],
            ],
        ],
        'en' => [
            'name' => 'Pančevo', 'loc' => 'Pančevo', 'gen' => 'Pančevo',
            'intro' => 'Need professional social media management in Pančevo? VUG creates the content, design and campaigns that make your brand recognisable and bring in new customers - while you focus on running your business.',
            'sec_h2' => 'Why your Pančevo business needs a social media presence',
            'p1' => 'Your customers in Pančevo spend hours every day on Instagram, Facebook and TikTok. If you’re not there - or you post irregularly and without a plan - competitors take the attention that could have been yours. An active, well-planned profile builds trust and keeps your brand in front of the right people.',
            'p2' => '<strong>Social media management is one of our core activities.</strong> We don’t post at random - we build a strategy: who you’re speaking to, what we post, when and with what goal. You focus on your business while your channels work for you.',
            'p3' => 'For every profile we create a <span class="lp-mark">monthly content plan</span>, design the visuals, shoot and edit reels, write the captions and reply to messages and comments - all in one place, in your brand’s voice.',
            'p4' => 'Before we start, we get to know your business and goals. We work with companies, shops and local venues in Pančevo and the surrounding area - with clear deadlines, transparent pricing and monthly reports, so you see exactly what you get for your money.',
            'meta_title' => 'Social media management Pančevo | VUG Digital Agency',
            'meta_desc'  => 'Social media management in Pančevo - content planning, visual design, reels and ads that bring in new customers. Free consultation and a quote within 24h.',
            'checks' => [
                ['tag', 'Content plan & posting', 'A monthly content plan and consistent posting'],
                ['palette2', 'Visual design', 'Graphics, stories and reels that grab attention'],
                ['chat-dots', 'Community management', 'We reply to messages and comments for you'],
                ['cash-coin', 'Advertising (Meta Ads)', 'Targeted campaigns focused on new customers and enquiries'],
                ['graph-up', 'Monthly reports', 'Clear results and recommendations for the next step'],
            ],
        ],
    ],
    'beograd' => [
        'other' => 'pancevo', 'region' => 'RS-00',
        'sr' => [
            'name' => 'Beograd', 'loc' => 'Beogradu', 'gen' => 'Beograda',
            'intro' => 'Profesionalno vođenje društvenih mreža u Beogradu, osmišljeno da Vaš brend izdvoji na prezasićenom tržištu. VUG spaja strategiju, kvalitetan sadržaj i ciljane kampanje kako bi doneo više pratilaca, upita i prodaje.',
            'sec_h2' => 'Kako da Vaš brend postane prepoznatljiv na beogradskom tržištu?',
            'p1' => 'Beograd je najkonkurentnije tržište u Srbiji, na kojem se pažnja korisnika osvaja u prvih nekoliko sekundi. Prezasićen feed i visoka očekivanja publike znače da nasumične objave više ne donose rezultat. Za ozbiljan rast potrebni su jasna strategija, dosledan vizuelni identitet i sadržaj prilagođen pravoj publici.',
            'p2' => '<strong>Upravo tu VUG pravi razliku.</strong> Vođenje društvenih mreža jedna je od naših ključnih delatnosti, pa svakom profilu pristupamo planski - analiziramo Vašu publiku, konkurenciju i aktuelne trendove, a zatim kreiramo sadržaj koji zaustavlja skrol i gradi zajednicu oko Vašeg brenda.',
            'p3' => 'Vodimo Instagram, Facebook, TikTok i LinkedIn u celosti - od <span class="lp-mark">mesečnog kalendara objava</span> i dizajna vizuala, preko reels-a i priča, do oglašavanja i komunikacije sa publikom. Svaka aktivnost usmerena je ka jednom cilju: da pratioce pretvorimo u kupce.',
            'p4' => 'Sarađujemo sa brendovima različitih veličina i delatnosti širom Beograda, uz jasno definisane rokove, transparentne cene i redovne mesečne izveštaje. Kao rezultat, dobijate društvene mreže koje ne služe samo za lep utisak, već <strong>donose merljive upite i prodaju</strong>.',
            'meta_title' => 'Vođenje društvenih mreža Beograd | VUG Digital Agency',
            'meta_desc'  => 'Profesionalno vođenje društvenih mreža u Beogradu - strategija, sadržaj, reels i kampanje koje donose upite i prodaju. Besplatne konsultacije i ponuda za 24h.',
            // „za“, ne „u“: nemamo kancelariju u Beogradu (adresa na stranici je pančevačka).
            'badge'      => 'Digitalna agencija za Beograd',
            'checks' => [
                ['tag', 'Strategija i raspored objava', 'Sadržaj usklađen sa ciljevima i navikama Vaše publike'],
                ['palette2', 'Prepoznatljiv vizuelni stil', 'Dosledan izgled feed-a, priča i reels-a koji zaustavlja skrol'],
                ['chat-dots', 'Komunikacija sa pratiocima', 'Brzi odgovori na poruke i komentare u tonu Vašeg brenda'],
                ['cash-coin', 'Meta i TikTok kampanje', 'Oglasi ciljani na publiku koja zaista kupuje'],
                ['graph-up', 'Merljivi rezultati', 'Izveštaj svakog meseca - brojke i plan za naredni period'],
            ],
        ],
        'en' => [
            'name' => 'Belgrade', 'loc' => 'Belgrade', 'gen' => 'Belgrade',
            'intro' => 'Professional social media management in Belgrade, designed to make your brand stand out in a saturated market. VUG combines strategy, high-quality content and targeted campaigns to bring you more followers, enquiries and sales.',
            'sec_h2' => 'How to make your brand recognisable in the Belgrade market',
            'p1' => 'Belgrade is the most competitive market in Serbia, where user attention is won in the first few seconds. A saturated feed and high audience expectations mean that random posts no longer deliver results. Serious growth requires a clear strategy, a consistent visual identity and content tailored to the right audience.',
            'p2' => '<strong>This is exactly where VUG makes the difference.</strong> Social media management is one of our core activities, so we approach every profile with a plan - we analyse your audience, competitors and current trends, then create content that stops the scroll and builds a community around your brand.',
            'p3' => 'We manage Instagram, Facebook, TikTok and LinkedIn end to end - from the <span class="lp-mark">monthly content plan</span> and visual design, through reels and stories, to advertising and audience communication. Every activity is aimed at a single goal: turning followers into customers.',
            'p4' => 'We work with brands of different sizes and industries across Belgrade, with clearly defined deadlines, transparent pricing and regular monthly reports. As a result, you get social channels that aren’t just for a good impression but <strong>deliver measurable enquiries and sales</strong>.',
            'meta_title' => 'Social media management Belgrade | VUG Digital Agency',
            'meta_desc'  => 'Social media management in Belgrade - strategy, content, reels and campaigns that drive enquiries and sales. Free consultation and a quote within 24h.',
            'badge'      => 'Digital agency for Belgrade',
            'checks' => [
                ['tag', 'Strategy and posting schedule', 'Content aligned with your goals and your audience’s habits'],
                ['palette2', 'A recognisable visual style', 'A consistent look across feed, stories and reels that stops the scroll'],
                ['chat-dots', 'Talking with your followers', 'Quick replies to messages and comments in your brand’s voice'],
                ['cash-coin', 'Meta and TikTok campaigns', 'Ads targeted at the audience that actually buys'],
                ['graph-up', 'Measurable results', 'A report every month - the numbers and a plan for what’s next'],
            ],
        ],
    ],
];

/* ── Sadržaj za MARKETING AGENCIJU (jedinstven po gradu) ──
   Razgraničenje (bez kanibalizacije): marketing = plaćeni oglasi (Google Ads,
   Meta, TikTok), Google poslovni profil, SEO, merenje i strategija. Svakodnevni
   sadržaj i komunikacija sa pratiocima pripadaju stranici za društvene mreže,
   a „digitalna agencija“ početnoj. */
$CITY_MARKETING = [
    'pancevo' => [
        'other' => 'beograd', 'region' => 'RS-14',
        'sr' => [
            'name' => 'Pančevo', 'loc' => 'Pančevu', 'gen' => 'Pančeva',
            'intro' => 'VUG Digital Agency je agencija za digitalni marketing koja pomaže kompanijama iz Pančeva i okoline da povećaju vidljivost, privuku nove klijente i unaprede poslovne rezultate. Kroz strateško planiranje i vođenje Google Ads i Meta kampanja, SEO optimizaciju i optimizaciju Google poslovnog profila, razvijamo marketinška rešenja prilagođena ciljevima Vašeg poslovanja.',
            'sec_h2' => 'Zašto je digitalni marketing važan za poslovanje u Pančevu?',
            'p1' => 'Većina potencijalnih klijenata danas pronalazi proizvode i usluge putem Google pretrage, Google mapa i društvenih mreža. Odluke se često donose brzo, a prednost imaju kompanije koje su vidljive, imaju pozitivne recenzije i jasno predstavljenu ponudu.',
            'p2' => '<strong>Digitalni marketing i oglašavanje predstavljaju jednu od naših ključnih delatnosti.</strong> Kampanje usmeravamo ka potencijalnim klijentima iz Pančeva i okoline, uz kontinuirano praćenje ostvarenih poziva, poruka i upita.',
            'p3' => 'Kombinujemo Google Ads kampanje za korisnike koji aktivno pretražuju Vaše usluge, Meta oglašavanje za povećanje prepoznatljivosti brenda i optimizaciju Google poslovnog profila za bolju lokalnu vidljivost. Sve aktivnosti usmeravamo ka ostvarivanju konkretnih poslovnih rezultata.',
            'p4' => 'Pre pokretanja kampanja analiziramo Vaše poslovanje, ciljnu grupu i konkurenciju, a zatim definišemo strategiju i budžet. Kroz redovne mesečne izveštaje pružamo Vam transparentan uvid u rezultate i predloge za dalje unapređenje, kako bi digitalni marketing postao <strong>merljiva i isplativa investicija</strong> u razvoj Vašeg poslovanja.',
            'meta_title' => 'Marketing agencija Pančevo | VUG Digital Agency',
            'meta_desc'  => 'Marketing agencija u Pančevu - Google Ads, Meta oglašavanje, SEO i optimizacija Google profila za više poziva i upita. Besplatne konsultacije i ponuda za 24h.',
            'checks' => [
                ['search', 'Google Ads kampanje', 'Vidljivost kod korisnika koji aktivno pretražuju Vaše usluge'],
                ['cash-coin', 'Meta oglašavanje', 'Kampanje na Facebook-u i Instagramu za Pančevo i okolinu'],
                ['geo-alt', 'Google poslovni profil', 'Optimizovan profil, recenzije i bolja lokalna vidljivost'],
                ['graph-up', 'SEO optimizacija', 'Bolje pozicije sajta na lokalnim pretragama'],
                ['bar-chart', 'Mesečni izveštaji', 'Transparentan uvid u pozive, upite i cenu po kontaktu'],
            ],
        ],
        'en' => [
            'name' => 'Pančevo', 'loc' => 'Pančevo', 'gen' => 'Pančevo',
            'intro' => 'VUG Digital Agency is a digital marketing agency that helps companies in Pančevo and the surrounding area increase their visibility, attract new clients and improve business results. Through strategic planning and management of Google Ads and Meta campaigns, SEO and Google Business Profile optimisation, we develop marketing solutions tailored to the goals of your business.',
            'sec_h2' => 'Why digital marketing matters for businesses in Pančevo',
            'p1' => 'Most potential clients today find products and services through Google Search, Google Maps and social media. Decisions are often made quickly, and the advantage goes to companies that are visible, have positive reviews and a clearly presented offer.',
            'p2' => '<strong>Digital marketing and advertising are among our core activities.</strong> We direct campaigns at potential clients in Pančevo and the surrounding area, with continuous tracking of the calls, messages and enquiries they generate.',
            'p3' => 'We combine Google Ads campaigns for users actively searching for your services, Meta advertising to increase brand awareness, and Google Business Profile optimisation for better local visibility. Every activity is directed towards achieving concrete business results.',
            'p4' => 'Before launching campaigns we analyse your business, target audience and competitors, and then define the strategy and budget. Through regular monthly reports we give you transparent insight into results and recommendations for further improvement, so that digital marketing becomes <strong>a measurable and profitable investment</strong> in the growth of your business.',
            'meta_title' => 'Digital marketing agency Pančevo | VUG Digital Agency',
            'meta_desc'  => 'Marketing agency in Pančevo - Google Ads, Meta ads, SEO and Google profile optimisation for more enquiries. Free consultation and a quote within 24h.',
            'checks' => [
                ['search', 'Google Ads campaigns', 'Visibility with users actively searching for your services'],
                ['cash-coin', 'Meta advertising', 'Facebook and Instagram campaigns for Pančevo and the area'],
                ['geo-alt', 'Google Business Profile', 'An optimised profile, reviews and better local visibility'],
                ['graph-up', 'SEO optimisation', 'Better website rankings in local search'],
                ['bar-chart', 'Monthly reports', 'Transparent insight into calls, enquiries and cost per contact'],
            ],
        ],
    ],
    'beograd' => [
        'other' => 'pancevo', 'region' => 'RS-00',
        'sr' => [
            'name' => 'Beograd', 'loc' => 'Beogradu', 'gen' => 'Beograda',
            'intro' => 'Digitalni marketing za firme u Beogradu zasnovan na podacima, jasnoj strategiji i merljivim rezultatima. VUG Digital Agency pruža usluge planiranja i vođenja Google Ads kampanja, oglašavanja na društvenim mrežama i SEO optimizacije. Kroz kontinuirano praćenje i optimizaciju budžeta, pomažemo Vam da povećate vidljivost, privučete potencijalne klijente i ostvarite maksimalan povraćaj ulaganja.',
            'sec_h2' => 'Kako ulaganje u oglašavanje pretvoriti u rezultate na beogradskom tržištu?',
            'p1' => 'Beogradsko tržište je jedno od najkonkurentnijih u Srbiji: za iste pretrage nadmeću se desetine firmi, a cena klika na Google-u i društvenim mrežama iz godine u godinu raste. U takvom okruženju kampanje koje nisu zasnovane na podacima brzo troše budžet na neodgovarajuću publiku, bez merljivog povraćaja ulaganja.',
            'p2' => '<strong>Zato svaku kampanju započinjemo analizom podataka, a ne kreativnim rešenjem.</strong> Najpre postavljamo merenje: utvrđujemo šta za Vaše poslovanje predstavlja konverziju, kolika je vrednost jednog upita i iz kojih kanala trenutno dolaze klijenti. Na osnovu dobijenih podataka definišemo najefikasnije kanale komunikacije, ciljnu publiku i poruke prilagođene potrebama i ciljevima Vašeg poslovanja.',
            'p3' => 'Vodimo Google Ads, Meta i TikTok kampanje, remarketing usmeren ka korisnicima koji su već posetili Vaš sajt, kao i SEO optimizaciju za pretrage na kojima želite stabilnu, dugoročnu vidljivost. Svi kanali funkcionišu kao deo jedinstvene strategije, pa se uvidi iz jedne kampanje odmah primenjuju i na ostale.',
            'p4' => 'Sarađujemo sa firmama svih veličina u Beogradu, uživo ili online, uz direktnu komunikaciju sa osobom zaduženom za Vaš projekat. Kroz mesečne izveštaje pružamo jasan uvid u budžet, broj upita i cenu po kontaktu, uz konkretne predloge za optimizaciju kampanja i povećanje isplativosti Vašeg ulaganja.',
            'meta_title' => 'Marketing agencija Beograd | VUG Digital Agency',
            'meta_desc'  => 'Digitalni marketing za firme u Beogradu - Google Ads, oglašavanje na društvenim mrežama, SEO i mesečni izveštaji. Besplatne konsultacije i ponuda za 24h.',
            // „za“, ne „u“: nemamo kancelariju u Beogradu (adresa na stranici je pančevačka).
            'badge'      => 'Digitalna agencija za Beograd',
            'checks' => [
                ['bar-chart', 'Merenje od prvog dana', 'Praćenje poziva, upita i kupovina pre pokretanja kampanje'],
                ['search', 'Google Ads i remarketing', 'Vidljivost na pretrazi i ponovno obraćanje posetiocima sajta'],
                ['cash-coin', 'Oglašavanje na društvenim mrežama', 'Meta i TikTok kampanje usmerene na relevantnu publiku'],
                ['graph-up', 'SEO optimizacija', 'Dugoročna vidljivost na konkurentnim pretragama'],
                ['diagram-3', 'Integrisana strategija', 'Google, društvene mreže i sajt usklađeni u jedinstven plan'],
            ],
        ],
        'en' => [
            'name' => 'Belgrade', 'loc' => 'Belgrade', 'gen' => 'Belgrade',
            'intro' => 'Digital marketing for Belgrade businesses, based on data, a clear strategy and measurable results. VUG Digital Agency plans and manages Google Ads campaigns, social media advertising and SEO. Through continuous monitoring and budget optimisation, we help you increase visibility, attract potential clients and achieve the maximum return on your investment.',
            'sec_h2' => 'How to turn advertising spend into results in the Belgrade market',
            'p1' => 'Belgrade is one of the most competitive markets in Serbia: dozens of companies compete for the same searches, and the cost per click on Google and social media rises year after year. In such an environment, campaigns that are not based on data quickly spend the budget on the wrong audience, with no measurable return on investment.',
            'p2' => '<strong>That is why every campaign begins with data analysis rather than a creative idea.</strong> First we set up measurement: we establish what a conversion means for your business, what one enquiry is worth and which channels your clients currently come from. Based on that data, we define the most effective communication channels, target audience and messages tailored to the needs and goals of your business.',
            'p3' => 'We run Google Ads, Meta and TikTok campaigns, remarketing aimed at users who have already visited your website, and SEO for the searches where you want stable, long-term visibility. All channels operate as part of a single strategy, so insights from one campaign are immediately applied to the others.',
            'p4' => 'We work with companies of all sizes in Belgrade, in person or online, with direct communication with the person responsible for your project. Through monthly reports we provide clear insight into budget, number of enquiries and cost per contact, along with concrete recommendations for optimising campaigns and increasing the return on your investment.',
            'meta_title' => 'Digital marketing agency Belgrade | VUG Digital Agency',
            'meta_desc'  => 'Digital marketing for Belgrade businesses - Google Ads, social media ads, SEO and monthly reports. Free consultation and a quote within 24h.',
            'badge'      => 'Digital agency for Belgrade',
            'checks' => [
                ['bar-chart', 'Tracking from day one', 'Calls, enquiries and purchases measured before campaigns launch'],
                ['search', 'Google Ads and remarketing', 'Visibility on search and re-engaging website visitors'],
                ['cash-coin', 'Social media advertising', 'Meta and TikTok campaigns aimed at a relevant audience'],
                ['graph-up', 'SEO optimisation', 'Long-term visibility for competitive searches'],
                ['diagram-3', 'Integrated strategy', 'Google, social media and your website aligned in one plan'],
            ],
        ],
    ],
];

if ($svc === 'social')    $CITY = $CITY_SOCIAL;
if ($svc === 'marketing') $CITY = $CITY_MARKETING;

$cc   = $CITY[$loc];
$c    = $cc[$lang];
$NAME = $c['name'];
$LOCW = $c['loc'];
$GEN  = $c['gen'];

// Zamena tokena {name}/{loc}/{gen} u zajedničkom (ne-gradskom) copy-ju.
$fill = function ($s) use ($NAME, $LOCW, $GEN) {
    return strtr($s, ['{name}' => $NAME, '{loc}' => $LOCW, '{gen}' => $GEN]);
};

/* ── Zajednički copy (isti okvir za sve gradove; jedinstven tekst je u $CITY) ── */
$COPY = [
    'sr' => [
        'crumb_home' => 'Početna',
        'badge'      => 'Digitalna agencija u {loc}',
        'h1'         => 'Izrada web sajta {name}',
        'cta_contact_full' => 'Kontaktirajte nas',
        'cta_home'   => 'Početna',
        'sec_eyebrow'=> 'Zašto VUG',
        'side_h' => 'Naš web sajt <em>uključuje</em>',
        'img_alt'  => 'Izrada modernog web sajta u {loc} - VUG',
        'svc_type' => 'Izrada web sajtova',
        'svc_name' => 'Izrada web sajta {name}',
    ],
    'en' => [
        'crumb_home' => 'Home',
        'badge'      => 'Digital agency in {loc}',
        'h1'         => 'Website development {name}',
        'cta_contact_full' => 'Contact us',
        'cta_home'   => 'Home',
        'sec_eyebrow'=> 'Why VUG',
        'side_h' => 'Our website <em>includes</em>',
        'img_alt'  => 'Modern website development in {loc} - VUG',
        'svc_type' => 'Website development',
        'svc_name' => 'Website development {name}',
    ],
];
/* ── Chrome za VOĐENJE DRUŠTVENIH MREŽA ── */
$COPY_SOCIAL = [
    'sr' => [
        'crumb_home' => 'Početna',
        'badge'      => 'Digitalna agencija u {loc}',
        'h1'         => 'Vođenje društvenih mreža {name}',
        'cta_contact_full' => 'Kontaktirajte nas',
        'cta_home'   => 'Početna',
        'sec_eyebrow'=> 'Zašto VUG',
        'side_h' => 'Vođenje mreža <em>uključuje</em>',
        'img_alt'  => 'Vođenje društvenih mreža u {loc} - VUG',
        'svc_type' => 'Vođenje društvenih mreža',
        'svc_name' => 'Vođenje društvenih mreža {name}',
    ],
    'en' => [
        'crumb_home' => 'Home',
        'badge'      => 'Digital agency in {loc}',
        'h1'         => 'Social media management {name}',
        'cta_contact_full' => 'Contact us',
        'cta_home'   => 'Home',
        'sec_eyebrow'=> 'Why VUG',
        'side_h' => 'Social media management <em>includes</em>',
        'img_alt'  => 'Social media management in {loc} - VUG',
        'svc_type' => 'Social media management',
        'svc_name' => 'Social media management {name}',
    ],
];
/* ── Chrome za MARKETING AGENCIJU ── */
$COPY_MARKETING = [
    'sr' => [
        'crumb_home' => 'Početna',
        'badge'      => 'Digitalna agencija u {loc}',
        'h1'         => 'Marketing agencija {name}',
        'cta_contact_full' => 'Kontaktirajte nas',
        'cta_home'   => 'Početna',
        'sec_eyebrow'=> 'Zašto VUG',
        'side_h' => 'Naš marketing <em>uključuje</em>',
        'img_alt'  => 'Digitalni marketing i oglašavanje u {loc} - VUG',
        'svc_type' => 'Digitalni marketing i oglašavanje',
        'svc_name' => 'Marketing agencija {name}',
    ],
    'en' => [
        'crumb_home' => 'Home',
        'badge'      => 'Digital agency in {loc}',
        'h1'         => 'Marketing agency {name}',
        'cta_contact_full' => 'Contact us',
        'cta_home'   => 'Home',
        'sec_eyebrow'=> 'Why VUG',
        'side_h' => 'Our marketing <em>includes</em>',
        'img_alt'  => 'Digital marketing and advertising in {loc} - VUG',
        'svc_type' => 'Digital marketing and advertising',
        'svc_name' => 'Marketing agency {name}',
    ],
];
if ($svc === 'social')    $COPY = $COPY_SOCIAL;
if ($svc === 'marketing') $COPY = $COPY_MARKETING;

$P = $COPY[$lang];

/* ── Prošireni sadržaj (usluge, proces, delatnosti, cena, FAQ, lokacija) ──
   Živi u php/landing-content.php jer je strukturiran sadržaj, ne UI copy -
   isti princip kao php/projects.php. $X može biti prazan (grad
   ili usluga bez proširenog sadržaja); tada se dodatne sekcije ne renderuju. */
$LC = require __DIR__ . '/php/landing-content.php';
$U  = $LC['ui'][$svc][$lang];
$X  = $LC['city'][$svc][$loc][$lang] ?? [];

// Interni linkovi u sadržaju (tokeni {lp_web_pancevo} / {lp_social_pancevo}, isti
// kao u lang/*.php na početnoj): base-aware putanja iz php/routes.php (EN = engleski URL).
// FAQ JSON-LD ionako skida tagove (strip_tags), pa u markup ide samo tekst.
$lp_tokens = [
    '{lp_web_pancevo}'    => vug_url('web-pancevo', $lang, $base),
    '{lp_social_pancevo}' => vug_url('social-pancevo', $lang, $base),
    // Uslužne stranice bez grada (usluga.php, 2026-11-14)
    '{lp_cena}'           => vug_url('cena', $lang, $base),
    '{lp_firma}'          => vug_url('firma', $lang, $base),
    '{lp_shop}'           => vug_url('shop', $lang, $base),
];
array_walk_recursive($X, function (&$v) use ($lp_tokens) {
    if (is_string($v)) $v = strtr($v, $lp_tokens);
});

/* ── URL-ovi / jezik ── */
$hero_img    = ['web' => 'web-mockup.svg', 'social' => 'social-mockup.svg', 'marketing' => 'marketing-mockup.svg'][$svc];
$url_sr_page = vug_url($route_key, 'sr', $base);                         // base-aware (za linkove)
$url_en_page = vug_url($route_key, 'en', $base);
$abs_sr      = vug_abs($route_key, 'sr', $SITE_URL);                     // apsolutni (canonical)
$abs_en      = vug_abs($route_key, 'en', $SITE_URL);

$canonical  = $lang === 'en' ? $abs_en : $abs_sr;
$href_other = $lang === 'en' ? $url_sr_page : $url_en_page;

// Direktan pristup /landing.php?... -> 301 na čist URL (2026-10-27). Canonical je
// to već pokrivao, ali je /landing.php vraćao 200 za bilo koji (i nepostojeći) loc/svc,
// pa je Google imao dodatne adrese iste stranice. Ostali parametri (utm_*) se prenose.
if (vug_request_path($base) === 'landing.php') {
    header('Location: ' . ($lang === 'en' ? $url_en_page : $url_sr_page) . vug_keep_query(['loc', 'svc', 'lang']), true, 301);
    exit;
}
$home       = $lang === 'en' ? $base . '/en' : ($base === '' ? '/' : $base . '/');
$og_image   = $SITE_URL . '/img/og-image.png';

// Jezički par za hreflang (obe verzije se indeksiraju, pravilo je u partials/head.php).
$hreflang = ['sr' => $abs_sr, 'en' => $abs_en];

/* ── SEO varijable za deljeni head ── */
$meta_title       = $c['meta_title'];
$meta_description = $c['meta_desc'];
$og_image_alt     = $fill($P['img_alt']);
$geo_region       = $cc['region'];
$geo_placename    = $NAME;

/* ── JSON-LD: Service + WebPage + BreadcrumbList ── */
$org_id  = $SITE_URL . '/#organization';
$json_ld = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Service',
            '@id' => $canonical . '#service',
            'serviceType' => $P['svc_type'],
            'name' => $fill($P['svc_name']),
            'description' => $meta_description,
            'url' => $canonical,
            // Pun lokalni profil firme iz php/org.php - isti @id i isti podaci kao
            // na početnoj, pa Google spaja čvorove u jedan entitet.
            'provider' => vug_org_schema($SITE_URL, $lang, $phone_intl),
            'areaServed' => ['@type' => 'City', 'name' => $NAME],
        ],
        [
            // WebPage ispod pokazuje na ovaj čvor preko isPartOf - bez njega
            // referenca visi u vazduhu na svakoj landing stranici.
            '@type' => 'WebSite',
            '@id' => $SITE_URL . '/#website',
            'url' => $SITE_URL . '/',
            'name' => VUG_BRAND_NAME,
            'alternateName' => VUG_BRAND_ALT,
            'inLanguage' => $lang === 'sr' ? 'sr-RS' : 'en',
            'publisher' => ['@id' => $org_id],
        ],
        [
            '@type' => 'WebPage', '@id' => $canonical . '#webpage', 'url' => $canonical,
            'name' => $meta_title, 'description' => $meta_description,
            'inLanguage' => $lang === 'sr' ? 'sr-RS' : 'en',
            'isPartOf' => ['@id' => $SITE_URL . '/#website'], 'about' => ['@id' => $org_id],
            'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $og_image, 'width' => 1200, 'height' => 630],
            'breadcrumb' => ['@id' => $canonical . '#breadcrumb'],
            'dateModified' => date('Y-m-d', @filemtime(__DIR__ . '/php/landing-content.php') ?: time()),
        ],
        [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical . '#breadcrumb',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => $P['crumb_home'], 'item' => $lang === 'en' ? $SITE_URL . '/en' : $SITE_URL . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $fill($P['h1']), 'item' => $canonical],
            ],
        ],
    ],
];

/* ──────────────────────────────────────────────────────────────────────────
   Prošireni structured data - dodaje se SAMO ako grad/usluga ima prošireni
   sadržaj, i to nadogradnjom postojećih čvorova (ne diramo niz iznad).
   Čvorove tražimo po '@type', ne po indeksu - redosled u @graph-u sme da se
   menja, a markup mora da ostane ispravan.
   ────────────────────────────────────────────────────────────────────────── */
foreach ($json_ld['@graph'] as $i => $node) {

    /* FAQPage - pitanja i odgovori koji su STVARNO prikazani na stranici.
       (Google traži da se sadržaj iz markup-a vidi i u HTML-u; sekcija
       "Česta pitanja" ispod renderuje tačno ovaj isti niz.) */
    if (($node['@type'] ?? '') === 'WebPage' && !empty($X['faq'])) {
        $qs = [];
        foreach ($X['faq'] as $f) {
            $qs[] = [
                '@type' => 'Question',
                'name' => $f[1],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    // <strong> iz prikaza ne ide u markup - schema traži čist tekst.
                    'text' => trim(strip_tags($f[2])),
                ],
            ];
        }
        $json_ld['@graph'][$i]['@type'] = ['WebPage', 'FAQPage'];
        $json_ld['@graph'][$i]['mainEntity'] = $qs;
    }

    /* Service - područje rada i katalog podusluga.
       areaServed sme da sadrži SAMO mesta koja se vide na stranici (Google:
       structured data mora da odgovara vidljivom sadržaju). Na stranicama za
       izradu sajta ta mesta nabraja FAQ „Da li radite i za firme iz okoline…“ /
       „…iz svih delova Beograda?“; ostale stranice imaju samo grad + Srbiju. */
    if (($node['@type'] ?? '') === 'Service') {
        if (!empty($X['area_served'])) {
            $places = [];
            foreach ($X['area_served'] as $pl) {
                $places[] = ['@type' => 'Place', 'name' => $pl];
            }
            $json_ld['@graph'][$i]['areaServed'] = $places;
        }
        if (!empty($X['serv'])) {
            $items = [];
            foreach ($X['serv'] as $s) {
                $items[] = [
                    '@type' => 'Offer',
                    'itemOffered' => ['@type' => 'Service', 'name' => $s[1], 'description' => $s[2]],
                ];
            }
            $json_ld['@graph'][$i]['hasOfferCatalog'] = [
                '@type' => 'OfferCatalog',
                'name' => $fill($P['svc_name']),
                'itemListElement' => $items,
            ];
        }
        $json_ld['@graph'][$i]['availableChannel'] = [
            '@type' => 'ServiceChannel',
            'serviceUrl' => $canonical,
            'servicePhone' => ['@type' => 'ContactPoint', 'telephone' => $phone_intl],
            'availableLanguage' => ['Serbian', 'English'],
        ];
    }
}

/* ── Konfiguracija za header/footer partiale ── */
$nav_prefix       = $home;      // sidra vode na sekcije početne (u tekućem jeziku)
$nav_current_lp   = $route_key; // stavka ove stranice u padajućoj listi „Usluge“ dobija aria-current
// Landing stranice SADA imaju kontakt formu (partials/contact.php na dnu), pa
// "Kontakt" u meniju i CTA dugme vode na #contact NA OVOJ stranici - korisnik
// ne mora da menja stranicu da bi poslao upit.
$contact_href     = '#contact';
$cta_href         = '#contact';
$show_lang_toggle = true;

/* ── Stil stranice (hero, kartice, koraci, chip-ovi, cena) - deljen sa usluga.php ── */
require __DIR__ . '/partials/lp-style.php';

// Hero SVG je LCP, a <img> je posle ~85 KB inline CSS-a - preload na vrhu <head>-a (2026-12-29).
$hero_preload = '<link rel="preload" as="image" href="' . $base . '/img/' . $hero_img . '" fetchpriority="high">';
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
?>

<!-- HERO: tekst + slika -->
<header class="lp-hero">
    <div class="lp-hero-glow" aria-hidden="true"></div>
    <div class="container">
        <div class="lp-grid">
            <div>
                <nav class="lp-crumb" aria-label="<?= $lang === 'sr' ? 'Putanja' : 'Breadcrumb' ?>">
                    <a href="<?= $home ?>"><?= htmlspecialchars($P['crumb_home']) ?></a><span class="lp-crumb-sep" aria-hidden="true">/</span>
                    <span><?= htmlspecialchars($fill($P['h1'])) ?></span>
                </nav>
                <div class="lp-badge"><span class="dot"></span> <?= htmlspecialchars($fill($c['badge'] ?? $P['badge'])) ?></div>
                <h1 class="lp-h1"><?= strtr(htmlspecialchars($P['h1']), ['{name}' => '<em>' . htmlspecialchars($NAME) . '</em>']) ?></h1>
                <p class="lp-lead"><?= htmlspecialchars($c['intro']) ?></p>
                <div class="lp-actions">
                    <?php /* Konkretan poziv na akciju (2026-10-22) umesto „Kontakt“ / „Pročitajte više“.
                             Tekstovi su KRATKI namerno: na telefonu dugmad stoje jedno pored drugog
                             (~150px), pa duži tekst („Zatražite besplatnu ponudu“) ne bi stao. */ ?>
                    <a href="#contact" class="btn btn--violet is-magnetic"><?= vug_icon('chat-left-text') ?> <?= htmlspecialchars($t['nav_cta']) ?></a>
                    <a href="tel:+381659377030" class="btn btn--blue is-magnetic"><?= vug_icon('telephone') ?> <?= htmlspecialchars($U['cta_phone']) ?></a>
                </div>
            </div>
            <div class="lp-figure">
                <!-- LCP element prvog ekrana: NE sme loading="lazy"; fetchpriority ga diže na vrh reda. -->
                <img src="<?= $base ?>/img/<?= $hero_img ?>" width="640" height="480" alt="<?= htmlspecialchars($og_image_alt) ?>" fetchpriority="high" decoding="async">
            </div>
        </div>
    </div>
</header>

<!-- TEKST (svetla pozadina za kontrast sa hero-om) -->
<!-- id="tekst" (ne "kontakt") - cilj je dugmeta "Pročitajte više", ne kontakt. -->
<section class="section section--cream" id="tekst" aria-labelledby="tekst-title">
    <div class="container">
        <div class="s-head reveal">
            <div class="s-index"><strong>01</strong><span class="line"></span><span><?= htmlspecialchars($P['sec_eyebrow']) ?></span></div>
            <h2 class="s-title" id="tekst-title"><?= htmlspecialchars($c['sec_h2']) ?> <em>-</em></h2>
        </div>

        <div class="lp-cols reveal">
            <div class="lp-prose">
                <p><?= $c['p1'] ?></p>
                <p><?= $c['p2'] ?></p>
                <p><?= $c['p3'] ?></p>
                <p><?= $c['p4'] ?></p>
            </div>

            <aside class="lp-side">
                <div class="lp-side-h"><span class="lp-side-t"><?= $P['side_h'] ?></span></div>
                <ul class="lp-check">
                    <?php foreach ($c['checks'] as $ch): ?>
                    <li>
                        <span class="lp-ic"><?= vug_icon($ch[0]) ?></span>
                        <span class="lp-ct"><strong><?= htmlspecialchars($ch[1]) ?></strong><small><?= htmlspecialchars($ch[2]) ?></small></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </aside>
        </div>
    </div>
</section>

<?php
/* ══════════════════════════════════════════════════════════════════════════
   PROŠIRENE SEKCIJE (SEO sadržaj po gradu) - renderuju se samo ako u
   php/landing-content.php postoji sadržaj za ovaj grad i uslugu. Svaka
   sekcija se pojavljuje nezavisno, po prisustvu svog ključa, pa novi grad
   ili usluga ne traže izmenu prikaza - samo dopunu sadržaja.

   Ritam pozadina prati početnu (tamno → svetlo → tamno), a POSLEDNJA sekcija
   je uvek svetla, jer je futer već taman.
   ══════════════════════════════════════════════════════════════════════════ */
// Numeracija se nastavlja na sekciju "01" iznad i broji SAMO renderovane sekcije.
// Stoji IZNAD `if`-a jer kontakt sekcija na dnu ide i kad nema $X.
$sn  = 1;
$num = function () use (&$sn) { return str_pad((string)(++$sn), 2, '0', STR_PAD_LEFT); };

if (!empty($X)):

?>

<?php if (!empty($X['serv'])): ?>
<!-- USLUGE -->
<section class="section" id="usluge" aria-labelledby="usluge-title">
    <div class="container">
        <div class="s-head reveal">
            <div class="s-index"><strong><?= $num() ?></strong><span class="line"></span><span><?= htmlspecialchars($U['serv_eyebrow']) ?></span></div>
            <h2 class="s-title" id="usluge-title"><?= $X['serv_h2'] ?></h2>
            <p class="s-lead"><?= $X['serv_lead'] ?></p>
        </div>
        <div class="lp-cards stagger">
            <?php foreach ($X['serv'] as $s): ?>
            <article class="lp-card">
                <span class="lp-card-ic"><?= vug_icon($s[0]) ?></span>
                <h3><?= htmlspecialchars($s[1]) ?></h3>
                <p><?= $s[2] ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($X['proc'])): ?>
<!-- PROCES -->
<section class="section section--light" id="proces" aria-labelledby="proces-title">
    <div class="container">
        <div class="s-head reveal">
            <div class="s-index"><strong><?= $num() ?></strong><span class="line"></span><span><?= htmlspecialchars($U['proc_eyebrow']) ?></span></div>
            <h2 class="s-title" id="proces-title"><?= $X['proc_h2'] ?></h2>
            <p class="s-lead"><?= $X['proc_lead'] ?></p>
        </div>
        <ol class="lp-steps stagger">
            <?php foreach ($X['proc'] as $pi => $st): ?>
            <li class="lp-step">
                <span class="lp-step-rail"><span class="lp-step-n"><?= $pi + 1 ?></span></span>
                <div>
                    <h3><?= htmlspecialchars($st[0]) ?></h3>
                    <p><?= $st[1] ?></p>
                </div>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($X['ind'])): ?>
<!-- DELATNOSTI + POKRIVENA PODRUČJA -->
<section class="section" id="delatnosti" aria-labelledby="delatnosti-title">
    <div class="container">
        <div class="s-head reveal">
            <div class="s-index"><strong><?= $num() ?></strong><span class="line"></span><span><?= htmlspecialchars($U['ind_eyebrow']) ?></span></div>
            <h2 class="s-title" id="delatnosti-title"><?= $X['ind_h2'] ?></h2>
            <p class="s-lead"><?= $X['ind_lead'] ?></p>
        </div>
        <ul class="lp-chips stagger">
            <?php foreach ($X['ind'] as $in): ?>
            <li><?= htmlspecialchars($in) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($X['price'])): ?>
<!-- CENA -->
<section class="section section--cream" id="cena" aria-labelledby="cena-title">
    <div class="container">
        <div class="s-head reveal">
            <div class="s-index"><strong><?= $num() ?></strong><span class="line"></span><span><?= htmlspecialchars($U['price_eyebrow']) ?></span></div>
            <h2 class="s-title" id="cena-title"><?= $X['price_h2'] ?></h2>
            <p class="s-lead"><?= $X['price_lead'] ?></p>
        </div>
        <div class="lp-split">
            <ol class="lp-steps stagger">
                <?php foreach ($X['price'] as $ci => $pf): ?>
                <li class="lp-step">
                    <span class="lp-step-rail"><span class="lp-step-n"><?= $ci + 1 ?></span></span>
                    <div>
                        <h3><?= htmlspecialchars($pf[0]) ?></h3>
                        <p><?= $pf[1] ?></p>
                    </div>
                </li>
                <?php endforeach; ?>
            </ol>
            <aside class="lp-note reveal">
                <h3><?= htmlspecialchars($U['price_note_h']) ?></h3>
                <p><?= $X['price_note'] ?></p>
                <div class="lp-btns">
                    <a href="#contact" class="btn btn--violet is-magnetic"><?= vug_icon('send-fill') ?> <?= htmlspecialchars($U['cta_primary']) ?></a>
                    <a href="tel:+381659377030" class="btn btn--ghost"><?= vug_icon('telephone') ?> <?= htmlspecialchars($U['cta_phone']) ?></a>
                </div>
            </aside>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($X['rev'])):
    // ŠTA KAŽU KLIJENTI - ista sekcija kao na početnoj (partials/testimonials.php):
    // traka sa svim recenzijama. Tamna pozadina zbog ritma (cena cream → ovde
    // tamno → FAQ cream); .t-card ima i tamnu i svetlu varijantu.
    $tst_num   = $num();
    $tst_class  = 'section';
    $tst_izrada = ($svc === 'web');   // „izradio/izradila sajt“ samo na izradi web sajta
    require __DIR__ . '/partials/testimonials.php';
endif; ?>

<?php if (!empty($X['faq'])): ?>
<!-- ČESTA PITANJA - isti markup kao #faq na početnoj; sadržaj je i u FAQPage
     markup-u (JSON-LD iznad), pa Google vidi tačno ono što i korisnik.
     Kad iznad stoji tamna sekcija „Šta kažu klijenti“, FAQ prelazi na cream
     da se dve tamne sekcije ne spoje (ritam: cena cream → recenzije tamno →
     FAQ cream → kontakt svetlo). -->
<section class="section<?= !empty($X['rev']) ? ' section--cream' : '' ?>" id="pitanja" aria-labelledby="pitanja-title">
    <div class="container">
        <div class="s-head s-head--center reveal">
            <div class="s-index" style="justify-content:center;"><strong><?= $num() ?></strong><span class="line"></span><span><?= htmlspecialchars($U['faq_eyebrow']) ?></span></div>
            <h2 class="s-title" id="pitanja-title"><?= $X['faq_h2'] ?></h2>
            <p class="s-lead"><?= $X['faq_lead'] ?></p>
        </div>
        <div class="faq-cards stagger">
            <?php foreach ($X['faq'] as $fi => $f): ?>
            <details class="faq-card"<?= $fi === 0 ? ' open' : '' ?>>
                <summary class="faq-card-summary">
                    <div class="faq-card-head">
                        <span class="faq-card-num"><?= str_pad((string)($fi + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <span class="faq-card-ic"><?= vug_icon($f[0]) ?></span>
                    </div>
                    <h3 class="faq-card-q"><?= htmlspecialchars($f[1]) ?></h3>
                    <span class="faq-card-toggle" aria-hidden="true"></span>
                </summary>
                <p class="faq-card-a"><?= $f[2] ?></p>
            </details>
            <?php endforeach; ?>
        </div>

    </div>
</section>
<?php endif; ?>

<?php if (!empty($X['fp'])):
    // IZDVOJENI PROJEKTI (2026-12-25, samo izrada sajta Pančevo/Beograd): 3 kartice + link
    // ka /projekti, neposredno pre kontakt forme (zahtev korisnika). Tamna podloga zbog
    // ritma: FAQ cream → projekti tamno → kontakt svetlo.
    $fp       = $X['fp'];
    $fp_num   = $num();
    $fp_class = 'section';
    $card_sizes = '(min-width: 1200px) 403px, (min-width: 992px) 31vw, (min-width: 600px) 560px, 92vw';
    require __DIR__ . '/partials/featured-projects.php';
    unset($card_sizes);
endif; ?>

<?php endif; /* !empty($X) */ ?>

<?php
/* KONTAKT - isti markup kao na početnoj, iz partials/contact.php. Forma postoji
   u JEDNOM fajlu; ovde se samo uključuje i dobije sledeći broj sekcije. */
$contact_num = $num();
require __DIR__ . '/partials/contact.php';
?>

<?php require __DIR__ . '/partials/footer.php'; ?>
