/**
 * main.js — Portfolio Nova Style  v3.0
 * Randrianary Todisoa Fikasana
 */

'use strict';

(function () {

    /* ============================================================
       MACHINE À ÉCRIRE — Boucle infinie fluide (taper / effacer)
       ============================================================ */
    let typewriterStarted = false;

    function initTypewriter() {
        if (typewriterStarted) return;

        const titleEl = document.querySelector('.hero__title');
        if (!titleEl) return;

        const text = titleEl.textContent.trim();
        if (!text) return;

        typewriterStarted = true;

        const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        titleEl.innerHTML = '';

        const wrap = document.createElement('span');
        wrap.className = 'typewriter-wrap';

        const span = document.createElement('span');
        span.className = 'typewriter-text';
        span.setAttribute('aria-label', text);

        wrap.appendChild(span);
        titleEl.appendChild(wrap);

        if (reduceMotion) {
            span.textContent = text;
            span.classList.add('typing-done');
            return;
        }

        let charIdx    = 0;
        let isDeleting = false;

        const typeSpeed   = 55;
        const deleteSpeed = 28;
        const pauseEnd    = 2000;
        const pauseStart  = 400;

        function tick() {
            if (!isDeleting) {
                charIdx++;
                span.textContent = text.slice(0, charIdx);

                if (charIdx >= text.length) {
                    isDeleting = true;
                    setTimeout(tick, pauseEnd);
                    return;
                }
                setTimeout(tick, typeSpeed);
            } else {
                charIdx--;
                span.textContent = text.slice(0, charIdx);

                if (charIdx <= 0) {
                    isDeleting = false;
                    setTimeout(tick, pauseStart);
                    return;
                }
                setTimeout(tick, deleteSpeed);
            }
        }

        setTimeout(tick, 600);
    }

    /* ============================================================
       NAVIGATION — Sticky + scrolled
       ============================================================ */
    const nav        = document.getElementById('mainNav');
    const navLinks   = document.querySelectorAll('.nav__link[data-section]');
    const sections   = document.querySelectorAll('section[id]');
    const navToggle  = document.getElementById('navToggle');
    const navMenu    = document.getElementById('navMenu');
    const navOverlay = document.getElementById('navOverlay');
    const navProgress= document.getElementById('navProgress');
    const defaultPageTitle = document.title;
    let activePageTitle = defaultPageTitle;

    function handleNav() {
        if (!nav) return;
        nav.classList.toggle('scrolled', window.scrollY > 50);
    }

    /* ============================================================
       SECTION ACTIVE
       ============================================================ */
    function updateSection() {
        if (!sections.length) return;
        let current = '';
        let activeSection = null;
        const pos   = window.scrollY + window.innerHeight * 0.38;
        sections.forEach(s => {
            if (pos >= s.offsetTop && pos < s.offsetTop + s.offsetHeight) {
                current = s.id;
                activeSection = s;
            }
        });
        navLinks.forEach(l => l.classList.toggle('active', l.dataset.section === current));

        if (activeSection) {
            const sectionTitle = activeSection.dataset.pageTitle;
            const nextTitle = sectionTitle
                ? `${sectionTitle} — ${defaultPageTitle}`
                : defaultPageTitle;
            if (nextTitle !== activePageTitle) {
                activePageTitle = nextTitle;
                if (!document.hidden) document.title = activePageTitle;
            }
        }
    }

    /* ============================================================
       MENU MOBILE
       ============================================================ */
    function openMenu() {
        if (!navMenu) return;
        navMenu.classList.add('open');
        navToggle?.classList.add('open');
        navOverlay?.classList.add('visible');
        navToggle?.setAttribute('aria-expanded', 'true');
        navToggle?.setAttribute('aria-label', 'Fermer le menu');
        document.body.style.overflow = 'hidden';
    }
    function closeMenu() {
        if (!navMenu) return;
        navMenu.classList.remove('open');
        navToggle?.classList.remove('open');
        navOverlay?.classList.remove('visible');
        navToggle?.setAttribute('aria-expanded', 'false');
        navToggle?.setAttribute('aria-label', 'Ouvrir le menu');
        document.body.style.overflow = '';
    }

    navToggle?.addEventListener('click', () =>
        navMenu?.classList.contains('open') ? closeMenu() : openMenu()
    );
    navOverlay?.addEventListener('click', closeMenu);
    navLinks.forEach(l => l.addEventListener('click', closeMenu));
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && navMenu?.classList.contains('open')) closeMenu();
    });

    /* ============================================================
       SMOOTH SCROLL
       ============================================================ */
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', function(e) {
            const href   = this.getAttribute('href');
            if (href === '#') return;
            const target = document.querySelector(href);
            if (!target) return;
            e.preventDefault();
            const offset = (nav?.offsetHeight ?? 70) + 16;
            window.scrollTo({
                top:      Math.max(0, target.getBoundingClientRect().top + window.scrollY - offset),
                behavior: 'smooth'
            });
        });
    });

    /* ============================================================
       BACK TO TOP
       ============================================================ */
    const backToTop = document.getElementById('backToTop');
    function handleBackToTop() {
        backToTop?.classList.toggle('visible', window.scrollY > 450);
    }
    backToTop?.addEventListener('click', e => {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    /* ============================================================
       BARRE DE LECTURE
       ============================================================ */
    const progressBar = document.getElementById('reading-progress');
    function updateProgress() {
        if (!progressBar) return;
        const h   = document.documentElement.scrollHeight - window.innerHeight;
        const pct = h > 0 ? Math.min(100, (window.scrollY / h) * 100) : 0;
        progressBar.style.width = pct + '%';
    }

    /* ============================================================
       NAV PROGRESS BAR
       ============================================================ */
    function updateNavProgress() {
        if (!navProgress) return;
        const h   = document.documentElement.scrollHeight - window.innerHeight;
        const pct = h > 0 ? Math.min(100, (window.scrollY / h) * 100) : 0;
        navProgress.style.width = pct + '%';
    }

    /* ============================================================
       ANIMATIONS AU SCROLL — avec stagger automatique sur grilles
       ============================================================ */
    function setupAnimations() {
        const els = document.querySelectorAll('[data-animate]');
        if (!els.length) return;

        // Stagger automatique sur les éléments enfants de grilles
        document.querySelectorAll(
            '.skills__nova-grid, .projects__grid, .languages__list, .values__grid'
        ).forEach(grid => {
            const cards = grid.querySelectorAll(
                '.skill-nova-card, .project-card, .language-card, .value-card'
            );
            cards.forEach((card, i) => {
                if (!card.hasAttribute('data-animate')) {
                    card.setAttribute('data-animate', 'fade-up');
                }
                if (!card.hasAttribute('data-delay')) {
                    card.setAttribute('data-delay', String(Math.min(i * 80, 480)));
                }
            });
        });

        if (!('IntersectionObserver' in window)) {
            document.querySelectorAll('[data-animate]').forEach(el => {
                el.style.opacity = '1';
                el.style.transform = 'none';
            });
            return;
        }

        const obs = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    const delay = parseInt(e.target.dataset.delay || '0', 10);
                    if (delay > 0) {
                        setTimeout(() => e.target.classList.add('animated'), delay);
                    } else {
                        e.target.classList.add('animated');
                    }
                    obs.unobserve(e.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

        document.querySelectorAll('[data-animate]').forEach(el => obs.observe(el));
    }

    /* ============================================================
       COMPTEURS HERO
       ============================================================ */
    function animateCounters() {
        document.querySelectorAll('.hero__stat-number[data-count]').forEach(el => {
            const target = parseInt(el.dataset.count, 10);
            const suffix = el.querySelector('.stat-suffix');
            const sfx    = suffix ? suffix.outerHTML : '';
            let cur = 0;
            const steps = 30;
            const increment = Math.max(1, Math.ceil(target / steps));
            const timer = setInterval(() => {
                cur = Math.min(cur + increment, target);
                el.innerHTML = cur + sfx;
                if (cur >= target) { el.innerHTML = target + sfx; clearInterval(timer); }
            }, 1200 / steps);
        });
    }

    function setupCounters() {
        const stats = document.querySelector('.hero__stats');
        if (!stats) return;
        if (!('IntersectionObserver' in window)) { animateCounters(); return; }
        const obs = new IntersectionObserver(entries => {
            if (entries[0].isIntersecting) {
                setTimeout(animateCounters, 300);
                obs.disconnect();
            }
        }, { threshold: 0.5 });
        obs.observe(stats);
    }

    /* ============================================================
       COPIER EMAIL
       ============================================================ */
    function setupCopyEmail() {
        document.querySelectorAll('.copy-email-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const email = btn.dataset.email;
                if (!email) return;
                try {
                    await navigator.clipboard.writeText(email);
                    btn.classList.add('copied');
                    const tip = btn.querySelector('.copy-tooltip');
                    if (tip) tip.textContent = '✓ Copié !';
                    setTimeout(() => {
                        btn.classList.remove('copied');
                        if (tip) tip.textContent = 'Copié !';
                    }, 2500);
                } catch {
                    const inp = document.createElement('input');
                    inp.value = email;
                    document.body.appendChild(inp);
                    inp.select();
                    document.execCommand('copy');
                    document.body.removeChild(inp);
                    btn.classList.add('copied');
                    setTimeout(() => btn.classList.remove('copied'), 2500);
                }
            });
        });
    }

    /* ============================================================
       TILT 3D — Cartes projets
       ============================================================ */
    function setupCardTilt() {
        document.querySelectorAll('.project-card').forEach(card => {
            card.addEventListener('mousemove', e => {
                const r = card.getBoundingClientRect();
                const x = (e.clientX - r.left) / r.width  - 0.5;
                const y = (e.clientY - r.top)  / r.height - 0.5;
                card.style.transform = `translateY(-6px) rotateY(${x*4}deg) rotateX(${-y*3}deg)`;
            });
            card.addEventListener('mouseleave', () => { card.style.transform = ''; });
        });
    }

    /* ============================================================
       PARALLAX PORTRAIT
       ============================================================ */
    function setupParallax() {
        const portrait = document.querySelector('.hero__portrait');
        if (!portrait) return;
        window.addEventListener('scroll', () => {
            if (window.scrollY < window.innerHeight)
                portrait.style.transform = `translateY(${window.scrollY * 0.07}px)`;
        }, { passive: true });
    }

    /* ============================================================
       MESSAGE ONGLET INACTIF
       ============================================================ */
    function setupTabMessage() {
        let hidden = false;
        document.addEventListener('visibilitychange', () => {
            if (document.hidden && !hidden) {
                document.title = '👋 Revenez, je suis disponible !';
                hidden = true;
            } else if (!document.hidden && hidden) {
                document.title = activePageTitle;
                hidden = false;
            }
        });
    }

    /* ============================================================
       FAQ ACCORDÉON — Style Nova
       ============================================================ */
    function setupFaq() {
        const items = document.querySelectorAll('.faq__item');
        if (!items.length) return;

        items.forEach(item => {
            const btn    = item.querySelector('.faq__question');
            const answer = item.querySelector('.faq__answer');
            if (!btn || !answer) return;

            btn.addEventListener('click', () => {
                const isOpen = item.classList.contains('open');

                // Fermer tous les autres
                items.forEach(other => {
                    if (other !== item) {
                        other.classList.remove('open');
                        const otherBtn = other.querySelector('.faq__question');
                        if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                    }
                });

                // Toggle celui-ci
                item.classList.toggle('open', !isOpen);
                btn.setAttribute('aria-expanded', String(!isOpen));
            });
        });
    }

    /* ============================================================
       CSRF
       ============================================================ */
    function injectCsrf() {
        const el = document.getElementById('csrfToken');
        if (el && window.APP?.csrfToken) el.value = window.APP.csrfToken;
    }

    /* ============================================================
       LAZY IMAGES — Chargement différé + fade-in
       ============================================================ */
    function setupLazyImages() {
        document.querySelectorAll('img').forEach(img => {
            if (img.complete) {
                img.classList.add('loaded');
            } else {
                img.addEventListener('load', () => img.classList.add('loaded'), { once: true });
            }
        });
    }

    /* ============================================================
       FILTRES PROJETS & LIGHTBOX
       ============================================================ */
    function setupProjectFilters() {
        const buttons = document.querySelectorAll('.projects__filters .filter-btn');
        const cards   = document.querySelectorAll('.projects__grid .project-card');
        if (!buttons.length || !cards.length) return;

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter;
                buttons.forEach(b => {
                    const active = b === btn;
                    b.classList.toggle('active', active);
                    b.setAttribute('aria-pressed', String(active));
                });

                cards.forEach(card => {
                    const match = filter === 'all' || card.dataset.category === filter;
                    card.classList.toggle('is-hidden', !match);
                });
            });
        });
    }

    function setupLightbox() {
        const modal    = document.getElementById('projectLightbox');
        const imgEl    = document.getElementById('lightboxImg');
        const titleEl  = document.getElementById('lightboxTitle');
        const closeBtn = document.getElementById('lightboxClose');
        const backdrop = document.getElementById('lightboxBackdrop');
        if (!modal || !imgEl) return;

        function openLightbox(src, title) {
            imgEl.src = src;
            imgEl.alt = title || '';
            if (titleEl) titleEl.textContent = title || '';
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            closeBtn?.focus();
        }

        function closeLightbox() {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            imgEl.src = '';
        }

        document.querySelectorAll('[data-lightbox-src]').forEach(el => {
            el.addEventListener('click', () => {
                openLightbox(el.dataset.lightboxSrc, el.dataset.lightboxTitle);
            });
        });

        closeBtn?.addEventListener('click', closeLightbox);
        backdrop?.addEventListener('click', closeLightbox);
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && modal.classList.contains('open')) {
                closeLightbox();
            }
        });
    }

    function setupProjectModal() {
        const dataEl   = document.getElementById('projectsData');
        const modal    = document.getElementById('projectDetailModal');
        if (!dataEl || !modal) return;

        let projects = [];
        try {
            projects = JSON.parse(dataEl.textContent || '[]');
        } catch {
            return;
        }

        const byId = new Map(projects.map(p => [p.id, p]));
        const closeBtn     = document.getElementById('projectModalClose');
        const backdrop     = document.getElementById('projectModalBackdrop');
        const mediaEl      = document.getElementById('projectModalMedia');
        const catEl        = document.getElementById('projectModalCategory');
        const titleEl      = document.getElementById('projectModalTitle');
        const roleEl       = document.getElementById('projectModalRole');
        const descEl       = document.getElementById('projectModalDesc');
        const featuresWrap = document.getElementById('projectModalFeaturesWrap');
        const featuresEl   = document.getElementById('projectModalFeatures');
        const techWrap     = document.getElementById('projectModalTechWrap');
        const techEl       = document.getElementById('projectModalTech');
        const objWrap      = document.getElementById('projectModalObjectiveWrap');
        const objEl        = document.getElementById('projectModalObjective');
        const actionsEl    = document.getElementById('projectModalActions');

        function openModal(project) {
            if (!project) return;

            // Média (image ou icône placeholder)
            mediaEl.innerHTML = '';
            if (project.image_url) {
                const img = document.createElement('img');
                img.src = project.image_url;
                img.alt = project.name || '';
                img.className = 'loaded';
                mediaEl.appendChild(img);
            } else {
                const ph = document.createElement('div');
                ph.className = 'project-modal__placeholder';
                const icon = document.createElement('i');
                icon.className = project.icon || 'fas fa-code';
                icon.setAttribute('aria-hidden', 'true');
                ph.appendChild(icon);
                mediaEl.appendChild(ph);
            }

            catEl.textContent   = project.category || '';
            titleEl.textContent = project.name || '';
            roleEl.textContent  = project.role || '';

            // Présentation complète
            descEl.innerHTML = '';
            const paragraphs = Array.isArray(project.full_description) && project.full_description.length
                ? project.full_description
                : [project.description || ''];
            paragraphs.forEach(text => {
                const p = document.createElement('p');
                p.textContent = text;
                descEl.appendChild(p);
            });

            // Fonctionnalités
            featuresEl.innerHTML = '';
            const features = Array.isArray(project.features) ? project.features : [];
            featuresWrap.style.display = features.length ? '' : 'none';
            features.forEach(item => {
                const li = document.createElement('li');
                li.textContent = item;
                featuresEl.appendChild(li);
            });

            // Technologies
            techEl.innerHTML = '';
            const techs = Array.isArray(project.technologies) ? project.technologies : [];
            techWrap.style.display = techs.length ? '' : 'none';
            techs.forEach(t => {
                const span = document.createElement('span');
                span.className = 'tech-tag';
                span.textContent = t;
                techEl.appendChild(span);
            });

            // Objectif
            if (project.objective) {
                objWrap.style.display = '';
                objEl.textContent = project.objective;
            } else {
                objWrap.style.display = 'none';
            }

            // Liens d'action
            actionsEl.innerHTML = '';
            if (project.github_url) {
                const a = document.createElement('a');
                a.href = project.github_url;
                a.target = '_blank';
                a.rel = 'noopener noreferrer';
                a.className = 'btn btn-primary';
                a.innerHTML = '<i class="fab fa-github" aria-hidden="true"></i> Voir sur GitHub';
                actionsEl.appendChild(a);
            }
            if (project.demo_url) {
                const a = document.createElement('a');
                a.href = project.demo_url;
                a.target = '_blank';
                a.rel = 'noopener noreferrer';
                a.className = 'btn btn-outline';
                a.innerHTML = '<i class="fas fa-external-link-alt" aria-hidden="true"></i> Voir la démo';
                actionsEl.appendChild(a);
            }

            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            closeBtn?.focus();
        }

        function closeModal() {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        document.querySelectorAll('.project-card__more-btn[data-project-id]').forEach(btn => {
            btn.addEventListener('click', () => {
                openModal(byId.get(btn.dataset.projectId));
            });
        });

        closeBtn?.addEventListener('click', closeModal);
        backdrop?.addEventListener('click', closeModal);
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && modal.classList.contains('open')) {
                closeModal();
            }
        });
    }

    /* ============================================================
       ANNÉE COPYRIGHT
       ============================================================ */
    function updateYear() {
        const el = document.getElementById('footerYear');
        if (el) el.textContent = new Date().getFullYear();
    }

    /* ============================================================
       SCROLL GROUPÉ
       ============================================================ */
    let ticking = false;
    function onScroll() {
        if (!ticking) {
            requestAnimationFrame(() => {
                handleNav();
                updateSection();
                handleBackToTop();
                updateProgress();
                updateNavProgress();
                ticking = false;
            });
            ticking = true;
        }
    }

    /* ============================================================
       INIT
       ============================================================ */
    function init() {
        handleNav();
        updateSection();
        handleBackToTop();
        updateProgress();
        updateNavProgress();
        setupAnimations();
        setupCounters();
        setupFaq();
        setupCopyEmail();
        setupCardTilt();
        setupParallax();
        setupTabMessage();
        injectCsrf();
        updateYear();
        setupLazyImages();
        setupProjectFilters();
        setupLightbox();
        setupProjectModal();
        initTypewriter();

        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', updateSection, { passive: true });
    }

    document.readyState === 'loading'
        ? document.addEventListener('DOMContentLoaded', init)
        : init();

})();
