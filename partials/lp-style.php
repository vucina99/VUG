<?php
/**
 * Stil landing i uslužnih stranica (landing.php, usluga.php) - hero, sekcija
 * „Zašto VUG“, kartice, koraci, chip-ovi, cena + napomena.
 *
 * Ide u $extra_head (inline <style>), a ne u css/style.css, jer ga koriste
 * SAMO ove stranice - početna i ostale ne treba da plaćaju ove kilobajte.
 * Izdvojeno iz landing.php 2026-11-14, kad su dodate uslužne stranice
 * (cena, sajt za firmu, internet prodavnica), da se CSS ne kopira.
 *
 * Postavlja $extra_head (stranica posle toga sme da doda svoj <style> sa .=).
 */
$extra_head = <<<'HTML'
    <style>
        .lp-hero{position:relative;padding:calc(var(--nav-h) + 60px) 0 60px;overflow:hidden;}
        .lp-hero-glow{position:absolute;top:-15%;left:60%;width:min(760px,85vw);height:520px;
            background:radial-gradient(closest-side,rgba(93,211,245,.18),rgba(79,70,152,.10) 55%,transparent 70%);
            filter:blur(20px);pointer-events:none;z-index:0;}
        .lp-hero .container{position:relative;z-index:1;}
        .lp-grid{display:grid;grid-template-columns:1.05fr .95fr;gap:clamp(28px,5vw,64px);align-items:center;}
        @media(max-width:860px){.lp-grid{grid-template-columns:1fr;}}
        /* Putanja: --txt-soft (0.7), ne --txt-muted (0.45 = ~4:1) sa opacity .6 - PageSpeed je prijavio kontrast
           ispod WCAG AA za 13px tekst (2026-12-29). Kosa crta je rgba .55 (~5:1, kao tekst futera). */
        .lp-crumb{display:flex;flex-wrap:wrap;gap:8px;align-items:center;font-size:13px;color:var(--txt-soft);
            font-family:var(--ff-mono);margin-bottom:20px;}
        .lp-crumb a{color:var(--txt-soft);} .lp-crumb a:hover{color:var(--mint);} .lp-crumb .lp-crumb-sep{color:rgba(236,233,245,.55);}
        .lp-badge{display:inline-flex;align-items:center;gap:9px;padding:7px 15px;border:1px solid var(--line-strong);
            border-radius:100px;font-size:13px;font-weight:600;color:var(--txt-soft);margin-bottom:22px;}
        .lp-badge .dot{width:8px;height:8px;border-radius:50%;background:var(--mint);box-shadow:0 0 12px var(--mint);}
        .lp-h1{font-size:clamp(34px,5.4vw,64px);line-height:1.03;letter-spacing:-.035em;font-weight:800;color:var(--txt);}
        .lp-h1 em{font-style:normal;
            background:linear-gradient(120deg,var(--mint),var(--cyan) 55%,var(--soft));
            -webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;color:transparent;
            padding-bottom:.1em;}
        .lp-lead{font-size:clamp(16px,1.5vw,19px);line-height:1.65;color:var(--txt-soft);max-width:56ch;margin:22px 0 30px;}
        .lp-actions{display:flex;flex-wrap:wrap;gap:14px;align-items:center;}
        /* Hero slika je LCP: BEZ .reveal (opacity:0 dok main.js ne doda .in-view - LCP je
           tako čekao JS, 2026-10-06). Ulazak je samo translate (hero-rise iz critical.css),
           opacity ostaje 1, pa je slika vidljiva od prvog frejma. */
        .lp-figure{animation:hero-rise .8s .1s var(--ease) both;}
        @media(prefers-reduced-motion:reduce){.lp-figure{animation:none;}}
        .lp-figure img{width:100%;height:auto;display:block;}
        .lp-cols{display:grid;grid-template-columns:1.15fr .85fr;gap:clamp(28px,5vw,64px);align-items:start;}
        @media(max-width:860px){.lp-cols{grid-template-columns:1fr;}}
        .lp-prose p{color:var(--txt-soft);line-height:1.85;font-size:clamp(16px,1.4vw,18px);margin-top:20px;}
        .lp-prose p:first-child{margin-top:0;}
        .lp-prose strong{color:var(--txt);font-weight:700;}
        .lp-mark{color:var(--violet);font-weight:800;white-space:nowrap;}
        /* Dva brend dugmeta (nav, hero, tekst) */
        .btn--violet{background:var(--violet);color:#fff;}
        .btn--violet .vi{color:#fff;}
        .btn--violet:hover{background:var(--violet-2);transform:translateY(-2px);}
        .btn--violet:hover .vi{transform:translateX(4px);}
        .btn--cyan{background:linear-gradient(135deg,var(--cyan),var(--mint));color:var(--deep);}
        .btn--cyan .vi{color:var(--deep);}
        .btn--cyan:hover{transform:translateY(-2px);filter:brightness(1.05);}
        /* #3275b4 umesto --blue (#3b82c4): beli tekst na --blue ima kontrast 4.06:1, ispod WCAG AA 4.5:1 */
        .btn--blue{background:#3275b4;color:#fff;}
        .btn--blue .vi{color:#fff;}
        .btn--blue:hover{transform:translateY(-2px);filter:brightness(1.08);}
        .btn--blue:hover .vi{transform:translateX(4px);}
        .nav-back{display:inline-flex;align-items:center;}
        .lp-cta-line{margin-top:34px;display:flex;flex-wrap:wrap;gap:14px;align-items:center;}
        /* Mobilni: dva dugmeta po 50% širine, jedan pored drugog */
        @media(max-width:575.98px){
            .lp-actions,.lp-cta-line{gap:10px;flex-wrap:nowrap;}
            .lp-actions .btn,.lp-cta-line .btn{flex:1 1 0;min-width:0;justify-content:center;padding:13px 10px;font-size:14px;}
            .lp-cta-line{margin-top:38px;margin-bottom:12px;}
        }
        .lp-side{background:#fff;border:1px solid var(--line);border-radius:22px;overflow:hidden;
            box-shadow:0 24px 60px rgba(42,28,74,.10);}
        .lp-side-h{text-align:center;padding:18px 20px;
            background:linear-gradient(135deg,var(--bg-2) 0%,var(--deep) 55%,var(--violet) 100%);}
        .lp-side-t{font-family:var(--ff);font-weight:800;font-size:19px;letter-spacing:-.02em;color:#fff;}
        .lp-side-t em{font-style:normal;color:#fff;}
        .lp-check{list-style:none;margin:0;padding:4px 26px 20px;}
        .lp-check li{display:flex;gap:15px;align-items:center;padding:17px 0;border-top:1px solid var(--line);}
        .lp-check li:first-child{border-top:0;}
        .lp-check .lp-ic{width:44px;height:44px;flex-shrink:0;border-radius:13px;display:grid;place-items:center;
            background:linear-gradient(135deg,rgba(79,70,152,.12),rgba(93,211,245,.16));
            border:1px solid rgba(79,70,152,.16);color:var(--violet);}
        .lp-check .lp-ic .vi{width:21px;height:21px;}
        .lp-check .lp-ct{display:flex;flex-direction:column;gap:3px;}
        .lp-check .lp-ct strong{font-weight:700;color:var(--txt);font-size:16px;line-height:1.3;letter-spacing:-.01em;}
        .lp-check .lp-ct small{font-weight:500;color:var(--txt-soft);font-size:13px;line-height:1.45;}
    </style>
HTML;

/* ── Stil proširenih sekcija (usluge / proces / delatnosti / cena / lokacija) ──
   Stoji u $extra_head, a ne u css/style.css, jer se koristi SAMO na landing
   stranicama - ostale stranice ne treba da plaćaju ove kilobajte. Svaka
   komponenta ima i svetlu varijantu (.section--light / .section--cream), jer
   se sekcije smenjuju tamno → svetlo kao na početnoj; na svetlom se akcent
   --mint/--cyan menja u --violet/--blue, isto kao kod .svc i .step. */
$extra_head .= <<<'HTML'
    <style>
        /* Kartice usluga */
        .lp-cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:clamp(16px,2vw,26px);}
        @media(max-width:1024px){.lp-cards{grid-template-columns:repeat(2,minmax(0,1fr));}}
        @media(max-width:640px){.lp-cards{grid-template-columns:1fr;}}
        .lp-card{padding:clamp(24px,2.4vw,34px);border:1px solid var(--line);border-radius:20px;
            background:rgba(255,255,255,.03);
            transition:transform .45s var(--ease),border-color .35s,background .35s,box-shadow .35s,opacity .6s;}
        .lp-card:hover{transform:translateY(-4px);border-color:var(--line-strong);}
        .lp-card-ic{width:46px;height:46px;border-radius:13px;display:grid;place-items:center;margin-bottom:18px;
            background:linear-gradient(135deg,rgba(93,211,245,.16),rgba(79,70,152,.20));
            border:1px solid var(--line-strong);color:var(--mint);}
        .lp-card-ic .vi{width:21px;height:21px;}
        .lp-card h3{font-size:clamp(17px,1.5vw,19px);font-weight:700;letter-spacing:-.018em;color:var(--txt);margin-bottom:10px;}
        .lp-card p{font-size:15px;line-height:1.7;color:var(--txt-soft);}
        .section--light .lp-card,.section--cream .lp-card{background:#fff;box-shadow:0 1px 2px rgba(42,28,74,.04);}
        .section--light .lp-card:hover,.section--cream .lp-card:hover{box-shadow:0 18px 44px rgba(42,28,74,.09);}
        .section--light .lp-card-ic,.section--cream .lp-card-ic{
            background:rgba(79,70,152,.08);border-color:rgba(79,70,152,.18);color:var(--violet);}

        /* Koraci (proces i faktori cene) - vertikalna linija sa tačkama.
           Krug sa brojem i njegov hover su NAMERNO isti kao .step-dot na početnoj
           (bg swap + scale + glow + isprekidan prsten), samo manji. Brojevi idu
           1,2,3 - bez vodeće nule, jer ih ovde ima najviše pet. */
        .lp-steps{list-style:none;margin:0;padding:0;max-width:900px;}
        .lp-step{position:relative;display:grid;grid-template-columns:62px 1fr;gap:24px;padding-bottom:34px;
            align-items:center;transition:transform .6s var(--ease),opacity .6s;}
        .lp-step:last-child{padding-bottom:0;}
        .lp-step-rail{position:relative;align-self:stretch;display:flex;align-items:center;justify-content:center;}
        .lp-step-rail::before{content:'';position:absolute;left:50%;transform:translateX(-50%);
            top:0;bottom:-34px;width:1px;background:var(--line-strong);}
        .lp-step:first-child .lp-step-rail::before{top:50%;}
        .lp-step:last-child .lp-step-rail::before{bottom:50%;}
        .lp-step-n{position:relative;z-index:1;width:62px;height:62px;border-radius:50%;
            display:flex;align-items:center;justify-content:center;
            font-family:var(--ff-mono);font-size:20px;font-weight:700;color:var(--mint);
            background:var(--bg-2);border:1px solid var(--line-strong);
            transition:background .35s,border-color .35s,color .35s,transform .5s var(--ease),box-shadow .35s;}
        .lp-step-n::before{content:'';position:absolute;inset:-4px;border-radius:50%;
            border:1px dashed rgba(207,251,246,.18);opacity:0;transition:opacity .35s;}
        /* Na tamnoj podlozi krug je stalno u „hover“ izgledu (mint, glow, isprekidan prsten) -
           taman krug se gubio na tamnoj pozadini (zahtev 2026-12-25). Hover samo podiže. */
        .lp-step-n{background:var(--mint);color:var(--deep);border-color:var(--mint);box-shadow:0 0 32px rgba(207,251,246,.28);}
        .lp-step-n::before{opacity:1;}
        .lp-step:hover .lp-step-n{transform:scale(1.08);box-shadow:0 0 40px rgba(207,251,246,.4);}
        .lp-step h3{font-size:clamp(17px,1.5vw,19px);font-weight:700;letter-spacing:-.018em;color:var(--txt);margin:0 0 8px;}
        .lp-step p{font-size:15.5px;line-height:1.75;color:var(--txt-soft);}
        .section--light .lp-step-n,.section--cream .lp-step-n{background:var(--deep);color:var(--mint);border-color:var(--line-strong);box-shadow:none;}
        .section--light .lp-step-n::before,.section--cream .lp-step-n::before{opacity:0;}
        .section--light .lp-step:hover .lp-step-n::before,.section--cream .lp-step:hover .lp-step-n::before{opacity:1;}
        .section--light .lp-step:hover .lp-step-n,.section--cream .lp-step:hover .lp-step-n{
            background:var(--mint);color:var(--deep);border-color:var(--deep);box-shadow:0 0 40px rgba(79,70,152,.35);}
        .section--light .lp-step:hover .lp-step-n::before,.section--cream .lp-step:hover .lp-step-n::before{
            border-color:rgba(79,70,152,.3);}

        /* Delatnosti - chip-ovi. Hover je isti jezik kao krug sa brojem
           (.lp-step-n): akcentna pozadina, taman tekst, blago podizanje i glow. */
        .lp-chips{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:10px;}
        .lp-chips li{display:inline-flex;align-items:center;gap:9px;padding:11px 18px;border-radius:100px;
            border:1px solid var(--line-strong);background:rgba(255,255,255,.03);
            font-size:14.5px;font-weight:600;color:var(--txt-soft);cursor:default;
            transition:background .35s,border-color .35s,color .35s,transform .5s var(--ease),box-shadow .35s,opacity .6s;}
        .lp-chips li::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--mint);flex-shrink:0;
            transition:background .35s,transform .35s var(--ease);}
        .lp-chips li:hover{background:var(--mint);border-color:var(--mint);color:var(--deep);
            transform:translateY(-2px);box-shadow:0 0 30px rgba(207,251,246,.30);}
        .lp-chips li:hover::before{background:var(--deep);transform:scale(1.25);}
        .section--light .lp-chips li,.section--cream .lp-chips li{background:rgba(79,70,152,.05);border-color:rgba(79,70,152,.18);}
        .section--light .lp-chips li::before,.section--cream .lp-chips li::before{background:var(--violet);}
        .section--light .lp-chips li:hover,.section--cream .lp-chips li:hover{
            background:var(--mint);border-color:var(--deep);color:var(--deep);box-shadow:0 0 30px rgba(79,70,152,.30);}
        .section--light .lp-chips li:hover::before,.section--cream .lp-chips li:hover::before{background:var(--deep);}

        /* Cena - koraci + izdvojena napomena */
        .lp-split{display:grid;grid-template-columns:1.2fr .8fr;gap:clamp(28px,4vw,56px);align-items:start;}
        @media(max-width:900px){.lp-split{grid-template-columns:1fr;}}
        /* Ne koristi position:sticky - kartica stoji na mestu dok se skroluje. */
        .lp-note{padding:clamp(26px,2.6vw,36px);border:1px solid var(--line);border-radius:22px;
            background:rgba(255,255,255,.03);}
        .lp-note h3{font-size:clamp(18px,1.6vw,21px);font-weight:700;letter-spacing:-.02em;color:var(--txt);margin-bottom:14px;}
        .lp-note p{font-size:15.5px;line-height:1.75;color:var(--txt-soft);margin-bottom:24px;}
        .section--light .lp-note,.section--cream .lp-note{background:#fff;box-shadow:0 20px 50px rgba(42,28,74,.09);}
        .lp-note p a{color:var(--mint);text-decoration:underline;text-underline-offset:3px;}
        .section--light .lp-note p a,.section--cream .lp-note p a{color:var(--violet);}
        .lp-btns{display:flex;flex-wrap:wrap;gap:12px;}
        .lp-btns .btn{flex:1 1 auto;}
        .section--light .btn--ghost:hover,.section--cream .btn--ghost:hover{border-color:var(--violet);color:var(--violet);}

    </style>
HTML;
