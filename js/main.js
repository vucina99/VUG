/* VUG — studio agency animations */
(function () {
    'use strict';

    const isCoarse = window.matchMedia('(hover: none)').matches || window.innerWidth < 992;
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ===== Pristanak za kolačiće (2026-12-28) =====
    // Izbor je kolačić vug_consent (granted|denied, 6 meseci). GA i Clarity učitava
    // window.vugLoadAnalytics iz partials/head.php - samo posle „Prihvatam“.
    // Google mapa NE zavisi od pristanka (odluka korisnika 2026-12-28).
    (function () {
        const box = document.getElementById('consent');
        const setChoice = (v) => {
            document.cookie = 'vug_consent=' + v + '; max-age=' + (60 * 60 * 24 * 182) + '; path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
        };
        const readChoice = () => (document.cookie.match(/(?:^|; )vug_consent=(granted|denied)(?:;|$)/) || [])[1] || null;
        // Brisanje analitičkih kolačića pri povlačenju pristanka (domen sajta i nadređeni domen).
        // Samo tačni nazivi (GA4: _ga, _ga_<ID>, _gid, _gat*; Clarity: _clck, _clsk).
        const clearAnalytics = () => {
            const host = location.hostname.replace(/^www\./, '');
            document.cookie.split('; ').forEach((c) => {
                const name = c.split('=')[0];
                if (/^(_ga|_ga_[A-Za-z0-9]+|_gid|_gat[A-Za-z0-9_]*|_clck|_clsk)$/.test(name)) {
                    ['', '; domain=' + host, '; domain=.' + host].forEach((d) => {
                        document.cookie = name + '=; max-age=0; path=/' + d;
                    });
                }
            });
        };
        // Fokus ide u baner samo kad ga posetilac sam otvori (futer), ne pri učitavanju stranice;
        // posle izbora se vraća na dugme kojim je otvoren.
        let opener = null;
        const show = (from) => {
            if (!box) return;
            box.hidden = false;
            if (from) { opener = from; box.querySelector('.consent-btn')?.focus({ preventScroll: true }); }
        };
        const hide = () => {
            if (box) box.hidden = true;
            if (opener && document.contains(opener)) opener.focus({ preventScroll: true });
            opener = null;
        };

        if (!window.vugConsent) show();

        // Izbor napravljen u drugom tabu važi i ovde (povlačenje → čist start bez analitike).
        const syncChoice = () => {
            const now = readChoice();
            if (now === window.vugConsent) return;
            if (window.vugConsent === 'granted' && now !== 'granted') { location.reload(); return; }
            window.vugConsent = now;
            if (now && box) box.hidden = true;
            if (now === 'granted' && typeof window.vugLoadAnalytics === 'function') window.vugLoadAnalytics();
        };
        document.addEventListener('visibilitychange', () => { if (document.visibilityState === 'visible') syncChoice(); });
        window.addEventListener('pageshow', (e) => { if (e.persisted) syncChoice(); });

        document.addEventListener('click', (e) => {
            const openBtn = e.target.closest('.js-consent-open');
            if (openBtn) { show(openBtn); return; }
            if (e.target.closest('.js-consent-accept')) {
                setChoice('granted');
                const was = window.vugConsent;
                window.vugConsent = 'granted';
                hide();
                if (was !== 'granted' && typeof window.vugLoadAnalytics === 'function') window.vugLoadAnalytics();
                return;
            }
            if (e.target.closest('.js-consent-reject')) {
                const was = window.vugConsent;
                setChoice('denied');
                window.vugConsent = 'denied';
                hide();
                // Skripte koje su već učitane ne mogu da se „isključe“ - čist start bez njih.
                if (was === 'granted') { clearAnalytics(); location.reload(); }
            }
        });
    })();

    // ===== NAV scroll state + back to top =====
    const nav = document.getElementById('nav');
    const toTop = document.querySelector('.to-top');
    const onScroll = () => {
        if (nav) nav.classList.toggle('is-scrolled', window.scrollY > 20);
        if (toTop) toTop.classList.toggle('is-visible', window.scrollY > 700);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    // Prvo merenje u rAF, ne odmah: čitanje scrollY dok skript još radi primora
    // browser na sinhroni layout cele strane (Lighthouse „forced reflow“, ~275 ms
    // na sporom telefonu). U rAF-u čita već izračunat layout.
    requestAnimationFrame(onScroll);

    // ===== Mobile menu =====
    const navToggle = document.getElementById('navToggle');
    const navMobile = document.getElementById('navMobile');
    if (navToggle && navMobile && nav) {
        const closeMenu = () => {
            navToggle.classList.remove('is-open');
            navMobile.classList.remove('is-open');
            nav.classList.remove('is-open');
            navToggle.setAttribute('aria-expanded', 'false');
            navMobile.setAttribute('aria-hidden', 'true');
            // „Usluge“ (<details>) se zatvara zajedno sa menijem - sledeći put je opet zatvoren
            navMobile.querySelectorAll('details[open]').forEach(d => { d.open = false; });
        };
        navToggle.addEventListener('click', () => {
            const isOpen = navToggle.classList.toggle('is-open');
            navMobile.classList.toggle('is-open', isOpen);
            nav.classList.toggle('is-open', isOpen);
            navToggle.setAttribute('aria-expanded', String(isOpen));
            navMobile.setAttribute('aria-hidden', String(!isOpen));
            if (!isOpen) navMobile.querySelectorAll('details[open]').forEach(d => { d.open = false; });
        });
        navMobile.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMenu));
        // Esc zatvara otvoren meni i vraća fokus na dugme (tastatura / čitač ekrana).
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && navMobile.classList.contains('is-open')) {
                closeMenu();
                navToggle.focus();
            }
        });
    }

    // ===== Padajuća lista „Usluge“ =====
    // Na mišu je čist CSS (:hover / :focus-within). Na ekranima bez hover-a
    // (tablet u širokom režimu, gde je desktop meni vidljiv) prvi dodir na
    // „Usluge“ samo otvori listu, drugi vodi na #services; dodir van liste je zatvara.
    const navDd = document.getElementById('navDd');
    if (navDd && window.matchMedia('(hover: none)').matches) {
        const trigger = navDd.querySelector('.nav-dd-trigger');
        trigger.addEventListener('click', (e) => {
            if (!navDd.classList.contains('is-open')) {
                e.preventDefault(); // smooth scroll ispod preskače već obrađen klik
                navDd.classList.add('is-open');
            }
        });
        document.addEventListener('click', (e) => {
            if (!navDd.contains(e.target)) navDd.classList.remove('is-open');
        });
    }
    // Esc zatvara listu otvorenu tastaturom (fokus izlazi iz liste)
    if (navDd) {
        navDd.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                navDd.classList.remove('is-open');
                if (document.activeElement) document.activeElement.blur();
            }
        });
    }

    // ===== Reveal on scroll =====
    // Posle ulaska (najduže kašnjenje .5-.72s + trajanje .6-.8s) .stagger dobija .is-revealed,
    // pa hover kartica više ne čeka stagger kašnjenje (do pola sekunde, 2026-12-29).
    const reveal = (el, io) => {
        el.classList.add('in-view');
        io.unobserve(el);
        if (el.classList.contains('stagger')) setTimeout(() => el.classList.add('is-revealed'), 1500);
    };
    if ('IntersectionObserver' in window) {
        const revealIO = new IntersectionObserver((entries) => {
            entries.forEach(en => { if (en.isIntersecting) reveal(en.target, revealIO); });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
        // Mreže projekata su na telefonu visoke i do ~5800px, pa prag od 10% nikad (ili kasno) ne bude
        // dostignut - kartice kreću čim gornja ivica mreže priđe ekranu (2026-12-29, Codex).
        const gridIO = new IntersectionObserver((entries) => {
            entries.forEach(en => { if (en.isIntersecting) reveal(en.target, gridIO); });
        }, { threshold: 0, rootMargin: '0px 0px 150px 0px' });
        document.querySelectorAll('.reveal, .stagger').forEach(el => {
            (el.matches('.pf-grid.stagger') ? gridIO : revealIO).observe(el);
        });

        // Split text — animate when in view (kasnije pokrene)
        const splitIO = new IntersectionObserver((entries) => {
            entries.forEach(en => {
                if (en.isIntersecting) {
                    en.target.classList.add('is-in');
                    splitIO.unobserve(en.target);
                }
            });
        }, { threshold: 0.1 });
        // Hero split vec ima is-in u markup-u za odmah-pri-load animaciju
        document.querySelectorAll('.split:not(.is-in)').forEach(el => splitIO.observe(el));
    } else {
        document.querySelectorAll('.reveal, .stagger').forEach(el => el.classList.add('in-view', 'is-revealed'));
        document.querySelectorAll('.split').forEach(el => el.classList.add('is-in'));
    }

    // ===== Counter animation =====
    const counters = document.querySelectorAll('.counter');
    if (counters.length && 'IntersectionObserver' in window) {
        const animate = (el) => {
            const target = parseInt(el.dataset.target, 10) || 0;
            const suffix = el.dataset.suffix || '';
            const duration = 1800;
            const start = performance.now();
            const tick = (now) => {
                // Clamp na [0,1]: prvi rAF timestamp ume da bude MANJI od start-a,
                // pa bi bez ovoga jedan frejm ispisao negativan broj (npr. "-2%").
                const p = Math.min(Math.max((now - start) / duration, 0), 1);
                const eased = 1 - Math.pow(1 - p, 4);
                el.textContent = Math.floor(target * eased) + suffix;
                if (p < 1) requestAnimationFrame(tick);
                else el.textContent = target + suffix;
            };
            requestAnimationFrame(tick);
        };
        const cIO = new IntersectionObserver((entries) => {
            entries.forEach(en => {
                if (en.isIntersecting) { animate(en.target); cIO.unobserve(en.target); }
            });
        }, { threshold: 0.4 });
        counters.forEach(c => cIO.observe(c));
    }

    // ===== Smooth scroll =====
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', (e) => {
            if (e.defaultPrevented) return; // npr. prvi dodir na „Usluge“ samo otvori listu
            const href = a.getAttribute('href');
            if (href.length > 1) {
                const tgt = document.querySelector(href);
                if (tgt) {
                    e.preventDefault();
                    tgt.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });

    // ===== Active section in nav =====
    const sections = document.querySelectorAll('section[id], header[id]');
    const navLinks = document.querySelectorAll('.nav-link, .nav-mobile a');
    if (sections.length && navLinks.length && 'IntersectionObserver' in window) {
        const setActive = (id) => {
            navLinks.forEach(l => {
                // Stavke koje NISU sidra (npr. "Projekti" -> /projekti) preskačemo:
                // njihovo "active" stanje postavlja PHP ($nav_active u header.php).
                const h = l.getAttribute('href') || '';
                if (h.charAt(0) !== '#') return;
                l.classList.toggle('active', h === '#' + id);
            });
        };
        const sIO = new IntersectionObserver((entries) => {
            entries.forEach(en => { if (en.isIntersecting) setActive(en.target.id); });
        }, { rootMargin: '-40% 0px -55% 0px' });
        sections.forEach(s => sIO.observe(s));
    }

    // ===== Custom cursor (desktop only) =====
    if (!isCoarse && !reduced) {
        const cursor = document.getElementById('cursor');
        const ring = document.getElementById('cursorRing');
        if (cursor && ring) {
            let mx = window.innerWidth / 2, my = window.innerHeight / 2;
            let rx = mx, ry = my;
            window.addEventListener('mousemove', (e) => {
                mx = e.clientX; my = e.clientY;
                cursor.style.left = mx + 'px';
                cursor.style.top = my + 'px';
            });
            // Ring sa lerp pratnjom (smoothing)
            const tick = () => {
                rx += (mx - rx) * 0.18;
                ry += (my - ry) * 0.18;
                ring.style.left = rx + 'px';
                ring.style.top = ry + 'px';
                requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);

            // Hover-stanje za interaktivne elemente
            const hoverables = 'a, button, .svc, .t-card, .faq-summary, .feat, .ref, [data-cursor="hover"]';
            document.querySelectorAll(hoverables).forEach(el => {
                el.addEventListener('mouseenter', () => {
                    cursor.classList.add('is-hover');
                    ring.classList.add('is-hover');
                });
                el.addEventListener('mouseleave', () => {
                    cursor.classList.remove('is-hover');
                    ring.classList.remove('is-hover');
                });
            });

            // Sakrij kad mis izadje iz prozora
            document.addEventListener('mouseleave', () => {
                cursor.style.opacity = '0';
                ring.style.opacity = '0';
            });
            document.addEventListener('mouseenter', () => {
                cursor.style.opacity = '1';
                ring.style.opacity = '1';
            });
        }
    }

    // ===== Magnetic buttons =====
    if (!isCoarse && !reduced) {
        document.querySelectorAll('.is-magnetic').forEach(btn => {
            const strength = 0.35;
            btn.addEventListener('mousemove', (e) => {
                const r = btn.getBoundingClientRect();
                const x = (e.clientX - (r.left + r.width / 2)) * strength;
                const y = (e.clientY - (r.top + r.height / 2)) * strength;
                btn.style.transform = `translate(${x}px, ${y}px)`;
            });
            btn.addEventListener('mouseleave', () => {
                btn.style.transform = '';
            });
        });
    }

    // ===== Hero glow follows mouse =====
    const heroGlow = document.getElementById('heroGlow');
    const hero = document.querySelector('.hero');
    if (heroGlow && hero && !reduced) {
        const updateGlow = (e) => {
            const r = hero.getBoundingClientRect();
            const x = (e.touches ? e.touches[0].clientX : e.clientX) - r.left;
            const y = (e.touches ? e.touches[0].clientY : e.clientY) - r.top;
            heroGlow.style.transform = `translate(${x - 250}px, ${y - 250}px)`;
        };
        hero.addEventListener('mousemove', updateGlow);
        // Inicijalno centrirano (u rAF-u, iz istog razloga kao onScroll gore)
        requestAnimationFrame(() => {
            heroGlow.style.transform = `translate(${hero.offsetWidth / 2 - 250}px, ${hero.offsetHeight / 2 - 250}px)`;
        });
    }

    // ===== Testimonials interactive slider (auto-scroll + drag + pause) =====
    const tMarquee = document.querySelector('.t-marquee');
    const tTrack = tMarquee ? tMarquee.querySelector('.t-marquee-track') : null;
    if (tMarquee && tTrack && !reduced) {
        // Kartice su u HTML-u samo jednom (bez duplog teksta u izvoru stranice);
        // drugi primerak za beskonačnu petlju pravi se ovde, skriven od čitača ekrana.
        Array.from(tTrack.children).forEach(card => {
            const clone = card.cloneNode(true);
            clone.setAttribute('aria-hidden', 'true');
            tTrack.appendChild(clone);
        });

        const SPEED = 50;          // px / sec auto-scroll
        const RESUME_AFTER = 4500; // ms pauze posle korisnicke interakcije
        let paused = false;
        let resumeTimer = null;
        let isDragging = false;
        let dragStartX = 0;
        let scrollStart = 0;
        let dragMoved = false;
        let lastT = performance.now();

        // Dugme za pauzu (WCAG 2.2.2): korisnikova pauza važi dok je ponovo ne pokrene.
        const tPause = document.getElementById('tPause');
        let userPaused = false;
        if (tPause) {
            tPause.hidden = false;
            tPause.addEventListener('click', () => {
                userPaused = !userPaused;
                tPause.setAttribute('aria-pressed', String(userPaused));
                tPause.setAttribute('aria-label', userPaused ? tPause.dataset.labelPlay : tPause.dataset.labelPause);
            });
        }

        const pauseScroll = () => {
            paused = true;
            clearTimeout(resumeTimer);
            resumeTimer = setTimeout(() => { paused = false; }, RESUME_AFTER);
        };

        // Polovina širine traka (kartice su renderovane 2x). Meri se samo kad se
        // traka promeni (ResizeObserver), ne u svakom frejmu - čitanje scrollWidth
        // u rAF petlji je ranije forsiralo layout 60x u sekundi.
        let half = 0;
        const measure = () => { half = tTrack.scrollWidth / 2; };
        if ('ResizeObserver' in window) new ResizeObserver(measure).observe(tTrack);
        else { measure(); window.addEventListener('resize', measure, { passive: true }); }

        let rafId = 0;
        let running = false;
        const tick = (now) => {
            // Clamp: posle povratka na tab/ekran dt bi bio ogroman i traka bi skočila.
            const dt = Math.min((now - lastT) / 1000, 0.1);
            lastT = now;
            if (!paused && !userPaused && !isDragging && half > 0) {
                tMarquee.scrollLeft += SPEED * dt;
            }
            // Seamless loop — 2x renderovane kartice, vracamo se na pola kad predjemo
            if (half > 0 && tMarquee.scrollLeft >= half) {
                tMarquee.scrollLeft -= half;
            } else if (tMarquee.scrollLeft < 0) {
                tMarquee.scrollLeft += half;
            }
            rafId = requestAnimationFrame(tick);
        };
        const start = () => {
            if (running) return;
            running = true;
            lastT = performance.now();
            rafId = requestAnimationFrame(tick);
        };
        const stop = () => { running = false; cancelAnimationFrame(rafId); };
        // Petlja radi SAMO dok je traka na ekranu - ranije je radila stalno i
        // trošila glavnu nit (lošiji INP) i dok je korisnik na drugom delu strane.
        if ('IntersectionObserver' in window) {
            new IntersectionObserver((entries) => {
                entries.forEach(en => (en.isIntersecting ? start() : stop()));
            }).observe(tMarquee);
        } else {
            start();
        }

        // Pauziraj na bilo koju interakciju
        tMarquee.addEventListener('touchstart', pauseScroll, { passive: true });
        tMarquee.addEventListener('wheel', pauseScroll, { passive: true });

        // Desktop drag-to-scroll
        tMarquee.addEventListener('mousedown', (e) => {
            isDragging = true;
            dragStartX = e.clientX;
            scrollStart = tMarquee.scrollLeft;
            dragMoved = false;
            tMarquee.classList.add('is-dragging');
            pauseScroll();
            e.preventDefault();
        });
        window.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            const dx = e.clientX - dragStartX;
            if (Math.abs(dx) > 4) dragMoved = true;
            tMarquee.scrollLeft = scrollStart - dx;
        });
        const endDrag = () => {
            if (!isDragging) return;
            isDragging = false;
            tMarquee.classList.remove('is-dragging');
            // Posle drag-a ostani pauziran
            pauseScroll();
        };
        window.addEventListener('mouseup', endDrag);
        window.addEventListener('mouseleave', endDrag);

        // Klik na karticu (samo ako nije bilo drag-a) — pauziraj
        tMarquee.addEventListener('click', (e) => {
            if (dragMoved) {
                e.preventDefault();
                e.stopPropagation();
                dragMoved = false;
                return;
            }
            pauseScroll();
        }, true);
    }

    // ===== Service card spotlight (radial gradient prati mis) =====
    if (!isCoarse && !reduced) {
        document.querySelectorAll('.js-svc').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const r = card.getBoundingClientRect();
                const x = ((e.clientX - r.left) / r.width) * 100;
                const y = ((e.clientY - r.top) / r.height) * 100;
                card.style.setProperty('--mx', x + '%');
                card.style.setProperty('--my', y + '%');
            });
        });
    }

    // PORTFOLIO: filter kategorija je uklonjen 2026-08-05 (mreža prikazuje sve
    // projekte odjednom) — ne vraćati JS filter niti brojač #pfCount.

    // ===== Traka napretka skrolovanja (sve stranice; markup je u partials/header.php) =====
    const scrollProgress = document.getElementById('scrollProgress');
    if (scrollProgress) {
        const updateProgress = () => {
            const max = document.documentElement.scrollHeight - window.innerHeight;
            const p = max > 0 ? Math.min(window.scrollY / max, 1) : 0;
            scrollProgress.style.transform = 'scaleX(' + p + ')';
        };
        window.addEventListener('scroll', updateProgress, { passive: true });
        window.addEventListener('resize', updateProgress, { passive: true });
        // load + hashchange: kad se na stranicu dođe sa sidrom u URL-u (npr. /#contact),
        // skok na sidro se odigra pre nego što ovaj skript izmeri poziciju, pa bez
        // ovoga traka ostane prazna dok korisnik ne skroluje.
        window.addEventListener('load', updateProgress);
        window.addEventListener('hashchange', updateProgress);
        requestAnimationFrame(updateProgress);
    }

    // ===== PROJEKAT: lightbox za galeriju =====
    const lb = document.getElementById('lightbox');
    if (lb) {
        const shots = Array.from(document.querySelectorAll('.js-lb'));
        const lbImg = document.getElementById('lbImg');
        const lbCap = document.getElementById('lbCap');
        let idx = 0;
        let lastFocus = null;

        const show = (i) => {
            idx = (i + shots.length) % shots.length;
            const b = shots[idx];
            lbImg.src = b.dataset.src;
            lbImg.alt = b.dataset.cap || '';
            lbCap.textContent = b.dataset.cap || '';
            // Široki snimci (case study): na telefonu u punoj visini, sa vodoravnim pomeranjem
            lb.classList.toggle('lb--pan', 'pan' in b.dataset);
            lb.scrollLeft = 0;
        };
        const open = (i) => {
            // dugme koje je otvorilo pregled (Safari ga na klik ne fokusira)
            lastFocus = shots[i];
            show(i);
            lb.hidden = false;
            lb.classList.add('is-open');
            document.body.style.overflow = 'hidden';
            document.getElementById('lbClose').focus();
        };
        const close = () => {
            lb.classList.remove('is-open');
            lb.hidden = true;
            document.body.style.overflow = '';
            if (lastFocus) lastFocus.focus();
        };

        shots.forEach((b, i) => b.addEventListener('click', () => open(i)));
        document.getElementById('lbClose').addEventListener('click', close);
        document.getElementById('lbPrev').addEventListener('click', () => show(idx - 1));
        document.getElementById('lbNext').addEventListener('click', () => show(idx + 1));
        // Klik na pozadinu (ne na sliku/dugmad) zatvara
        lb.addEventListener('click', (e) => { if (e.target === lb) close(); });
        document.addEventListener('keydown', (e) => {
            if (!lb.classList.contains('is-open')) return;
            // aria-modal: Tab / Shift+Tab kruže samo kroz dugmad pregleda
            if (e.key === 'Tab') {
                const btns = Array.from(lb.querySelectorAll('button'));
                const at = btns.indexOf(document.activeElement);
                e.preventDefault();
                btns[(at + (e.shiftKey ? -1 : 1) + btns.length) % btns.length].focus();
                return;
            }
            if (e.key === 'Escape') close();
            else if (e.key === 'ArrowLeft') show(idx - 1);
            else if (e.key === 'ArrowRight') show(idx + 1);
        });
    }

    // ===== CASE STUDY: slajder „Još projekata“ (strelice skroluju za jednu karticu) =====
    const vtSlider = document.getElementById('vtSlider');
    if (vtSlider) {
        const prev = document.querySelector('.js-vt-prev');
        const next = document.querySelector('.js-vt-next');
        const step = () => {
            const first = vtSlider.firstElementChild;
            return first ? first.getBoundingClientRect().width + parseFloat(getComputedStyle(vtSlider).columnGap || 0) : vtSlider.clientWidth;
        };
        const sync = () => {
            const max = vtSlider.scrollWidth - vtSlider.clientWidth - 2;
            prev.disabled = vtSlider.scrollLeft <= 2;
            next.disabled = vtSlider.scrollLeft >= max;
        };
        prev.addEventListener('click', () => vtSlider.scrollBy({ left: -step(), behavior: reduced ? 'auto' : 'smooth' }));
        next.addEventListener('click', () => vtSlider.scrollBy({ left: step(), behavior: reduced ? 'auto' : 'smooth' }));
        vtSlider.addEventListener('scroll', () => requestAnimationFrame(sync), { passive: true });
        window.addEventListener('resize', () => requestAnimationFrame(sync), { passive: true });
        requestAnimationFrame(sync);

        // Prevlačenje mišem (prst i touchpad već skroluju sami). Dok traje, snap je
        // isključen; na puštanje slajder staje na najbližu karticu. Klik posle
        // prevlačenja se poništava, da kartica (link) ne otvori projekat.
        let drag = null;
        let dragged = false;
        vtSlider.addEventListener('dragstart', (e) => e.preventDefault());
        vtSlider.addEventListener('pointerdown', (e) => {
            if (e.pointerType !== 'mouse' || e.button !== 0) return;
            drag = { x: e.clientX, left: vtSlider.scrollLeft, id: e.pointerId, moving: false };
            dragged = false;
        });
        vtSlider.addEventListener('pointermove', (e) => {
            if (!drag || e.pointerId !== drag.id) return;
            // taster je pušten van slajdera pre praga (pointerup tada ne stiže)
            if (!(e.buttons & 1)) { endDrag(e); return; }
            const dx = e.clientX - drag.x;
            if (!drag.moving) {
                if (Math.abs(dx) < 6) return;
                drag.moving = true;
                dragged = true;
                vtSlider.setPointerCapture(drag.id);
                vtSlider.style.scrollSnapType = 'none';
                vtSlider.style.scrollBehavior = 'auto';
                vtSlider.classList.add('is-dragging');
            }
            drag.dx = dx;
            vtSlider.scrollLeft = drag.left - dx;
        });
        function endDrag(e) {
            if (!drag || e.pointerId !== drag.id) return;
            const moved = drag.moving;
            const dx = drag.dx || 0;
            drag = null;
            if (!moved) return;
            vtSlider.classList.remove('is-dragging');
            // klik (ako stigne) dolazi odmah posle pointerup-a; posle toga se zabrana briše,
            // da ne proguta sledeći pravi klik (npr. sa tastature ili prstom)
            if (e.type === 'pointercancel') dragged = false;
            else setTimeout(() => { dragged = false; }, 0);
            // posle 50px ide na sledeću karticu u smeru prevlačenja, inače na najbližu
            const s = step();
            const raw = vtSlider.scrollLeft / s;
            const idx = Math.abs(dx) > 50 ? (dx < 0 ? Math.ceil(raw) : Math.floor(raw)) : Math.round(raw);
            const max = vtSlider.scrollWidth - vtSlider.clientWidth;
            const target = Math.min(max, Math.max(0, idx * s));
            vtSlider.style.scrollSnapType = '';
            vtSlider.style.scrollBehavior = '';
            vtSlider.scrollTo({ left: target, behavior: reduced ? 'auto' : 'smooth' });
        }
        vtSlider.addEventListener('pointerup', endDrag);
        vtSlider.addEventListener('pointercancel', endDrag);
        vtSlider.addEventListener('lostpointercapture', endDrag);
        vtSlider.addEventListener('click', (e) => {
            // e.detail === 0: klik sa tastature (Enter na kartici) se nikad ne poništava
            if (!dragged || e.detail === 0) return;
            dragged = false;
            e.preventDefault();
            e.stopPropagation();
        }, true);
    }

    // ===== Loader na karticama projekata (2026-12-25) =====
    // Spinner se pojavljuje tek ako slika kasni duže od 180 ms (iz keša ništa ne treperi).
    // Lenje slike (slajder „Još projekata“) pokreću tajmer tek kad kartica uđe u ekran.
    // Mora da stoji PRE kontakt forme: stranice projekata nemaju formu (early return).
    document.querySelectorAll('.pf-media img').forEach((img) => {
        if (img.complete) return;
        const media = img.parentElement;
        let timer = 0;
        const done = () => { clearTimeout(timer); media.classList.remove('is-loading'); };
        img.addEventListener('load', done, { once: true });
        img.addEventListener('error', done, { once: true });
        const arm = () => {
            if (!img.complete) timer = setTimeout(() => { if (!img.complete) media.classList.add('is-loading'); }, 180);
        };
        if (img.loading === 'lazy' && 'IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                if (entries[0].isIntersecting) { io.disconnect(); arm(); }
            });
            io.observe(media);
        } else {
            arm();
        }
    });

    // ===== Contact form validation =====
    const form = document.getElementById('contactForm');
    if (!form) return;

    const messagesNode = document.getElementById('formMessages');
    const messages = messagesNode ? JSON.parse(messagesNode.textContent) : {};
    const feedback = document.getElementById('formFeedback');
    const submitBtn = document.getElementById('submitBtn');

    // reCAPTCHA v3 — key i akcija dolaze iz data-atributa forme (partials/contact.php).
    // Ako key nije podešen, preskačemo (forma radi bez captche, npr. na lokalu).
    const recaptchaKey = form.dataset.recaptchaKey || '';
    const recaptchaAction = form.dataset.recaptchaAction || 'contact';

    // Lenjo učitavanje reCAPTCHA skripte — tek kad korisnik krene da koristi formu,
    // umesto na svakom učitavanju stranice (performanse: ~250KB van kritičnog puta).
    let recaptchaPromise = null;
    const loadRecaptcha = () => {
        if (recaptchaPromise) return recaptchaPromise;
        if (!recaptchaKey) { recaptchaPromise = Promise.resolve(false); return recaptchaPromise; }
        recaptchaPromise = new Promise((resolve) => {
            const s = document.createElement('script');
            s.src = 'https://www.google.com/recaptcha/api.js?render=' + encodeURIComponent(recaptchaKey);
            s.async = true;
            s.onload = () => resolve(true);
            s.onerror = () => resolve(false);
            // Ako Google skripta ne stigne za 8 s, forma ide dalje bez tokena
            // (server tada odbija ili prihvata po svojim pravilima) - dugme ne sme da visi.
            setTimeout(() => resolve(false), 8000);
            document.head.appendChild(s);
        });
        return recaptchaPromise;
    };
    // Okidači: prvi fokus u formu ili prvi klik/tap na nju.
    form.addEventListener('focusin', loadRecaptcha, { once: true });
    form.addEventListener('pointerdown', loadRecaptcha, { once: true });

    // Vrati svež token ili '' ako captcha nije aktivna / se ne učita na vreme.
    const getRecaptchaToken = async () => {
        if (!recaptchaKey) return '';
        await loadRecaptcha(); // ako korisnik posalje bez prethodne interakcije
        if (typeof grecaptcha === 'undefined' || !grecaptcha.execute) return '';
        return new Promise((resolve) => {
            setTimeout(() => resolve(''), 8000); // grecaptcha.ready/execute ponekad ne odgovori
            grecaptcha.ready(() => {
                grecaptcha.execute(recaptchaKey, { action: recaptchaAction })
                    .then(resolve)
                    .catch(() => resolve(''));
            });
        });
    };

    const fields = {
        name: form.querySelector('[name="name"]'),
        email: form.querySelector('[name="email"]'),
        subject: form.querySelector('[name="subject"]'),
        message: form.querySelector('[name="message"]')
    };
    const emailRe = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    const MSG_MAX = 3000;

    const setError = (name, errKey) => {
        const input = fields[name];
        const row = input.closest('.form-row');
        const err = row.querySelector('.form-error');
        // Čitač ekrana: polje je povezano sa porukom o grešci (aria-describedby) i nosi aria-invalid.
        if (err) {
            if (!err.id) err.id = 'err-' + name;
            input.setAttribute('aria-describedby', err.id);
        }
        input.setAttribute('aria-invalid', errKey ? 'true' : 'false');
        if (errKey) {
            row.classList.add('has-error');
            if (err) err.textContent = messages[errKey] || '';
        } else {
            row.classList.remove('has-error');
            if (err) err.textContent = '';
        }
    };

    const validateField = (name) => {
        const v = (fields[name].value || '').trim();
        if (name === 'name' && v.length < 2) { setError('name', 'err_name'); return false; }
        if (name === 'email' && (!emailRe.test(v) || v.length > 120)) { setError('email', 'err_email'); return false; }
        if (name === 'subject' && v.length < 3) { setError('subject', 'err_subject'); return false; }
        if (name === 'message') {
            if (fields.message.value.length > MSG_MAX) { setError('message', 'err_message_max'); return false; }
            if (v.length < 3) { setError('message', 'err_message'); return false; }
        }
        setError(name, null);
        return true;
    };

    Object.keys(fields).forEach(name => {
        fields[name].addEventListener('blur', () => validateField(name));
        fields[name].addEventListener('input', () => {
            if (fields[name].closest('.form-row').classList.contains('has-error')) validateField(name);
        });
    });

    // Živi brojač karaktera za poruku — pocrveni čim se pređe maksimum (bez čekanja na slanje)
    const msgCounter = form.querySelector('.form-counter[data-for="message"]');
    const updateMsgCounter = () => {
        if (!msgCounter) return;
        const len = fields.message.value.length;
        msgCounter.textContent = len + ' / ' + MSG_MAX;
        msgCounter.classList.toggle('over', len > MSG_MAX);
        if (len > MSG_MAX || fields.message.closest('.form-row').classList.contains('has-error')) {
            validateField('message');
        }
    };
    if (msgCounter) {
        fields.message.addEventListener('input', updateMsgCounter);
        updateMsgCounter();
    }

    const showFeedback = (kind, text) => {
        feedback.className = 'form-feedback ' + kind;
        feedback.textContent = text;
        if (kind === 'success') feedback.scrollIntoView({ behavior: 'smooth', block: 'center' });
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        feedback.className = 'form-feedback';
        feedback.textContent = '';

        if (form.elements['website'] && form.elements['website'].value) {
            showFeedback('success', messages.success);
            form.reset();
            return;
        }

        const results = Object.keys(fields).map(validateField);
        if (results.some(r => !r)) {
            const firstErr = form.querySelector('.has-error input, .has-error textarea');
            if (firstErr) firstErr.focus();
            return;
        }

        submitBtn.classList.add('btn--loading');
        submitBtn.disabled = true;

        try {
            const fd = new FormData(form);
            const token = await getRecaptchaToken();
            if (token) fd.append('recaptcha_token', token);
            // Server koji ne odgovori 20 s prekida se (AbortController), dugme se vraća,
            // a uneti tekst ostaje u formi za ponovni pokušaj.
            const ctrl = new AbortController();
            const abortTimer = setTimeout(() => ctrl.abort(), 20000);
            let resp, data;
            try {
                resp = await fetch(form.action, {
                    method: 'POST', body: fd, signal: ctrl.signal,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                // I telo odgovora se čita pod istim tajmerom (server može da pošalje
                // zaglavlja pa da stane).
                try { data = await resp.json(); } catch (_) { data = null; }
            } finally {
                clearTimeout(abortTimer);
            }

            if (resp.ok && data && data.ok) {
                showFeedback('success', data.message || messages.success);
                form.reset();
                Object.keys(fields).forEach(n => setError(n, null));
                updateMsgCounter();
            } else if (data && data.errors) {
                Object.entries(data.errors).forEach(([name, errKey]) => {
                    if (fields[name]) setError(name, errKey);
                });
                showFeedback('error', data.message || messages.error);
                const firstErr = form.querySelector('.has-error input, .has-error textarea');
                if (firstErr) firstErr.focus();
            } else {
                showFeedback('error', (data && data.message) || messages.error);
            }
        } catch (err) {
            showFeedback('error', messages.error);
        } finally {
            submitBtn.classList.remove('btn--loading');
            submitBtn.disabled = false;
        }
    });
})();