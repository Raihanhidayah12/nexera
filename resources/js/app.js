import './bootstrap';

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Smooth scroll for in-page anchors
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
        const id = anchor.getAttribute('href');
        if (!id || id === '#') return;
        const target = document.querySelector(id);
        if (!target) return;
        e.preventDefault();
        target.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'start' });
    });
});

// Scroll reveal
const revealObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                revealObserver.unobserve(entry.target);
            }
        });
    },
    { threshold: 0.1, rootMargin: '0px 0px -32px 0px' }
);

document.querySelectorAll('[data-reveal]').forEach((el) => {
    if (prefersReducedMotion) {
        el.classList.add('is-visible');
        return;
    }
    revealObserver.observe(el);
});

// Animated stat counters
const animateCounter = (el, target, suffix = '') => {
    const duration = 1400;
    const start = performance.now();
    const isPercent = suffix === '%';

    const tick = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - (1 - progress) ** 3;
        const value = Math.round(eased * target);
        el.textContent = `${value}${suffix}`;
        if (progress < 1) requestAnimationFrame(tick);
    };

    requestAnimationFrame(tick);
};

document.querySelectorAll('[data-counter]').forEach((el) => {
    const target = parseInt(el.getAttribute('data-counter'), 10);
    const suffix = el.getAttribute('data-counter-suffix') || '';
    if (Number.isNaN(target)) return;

    if (prefersReducedMotion) {
        el.textContent = `${target}${suffix}`;
        return;
    }

    const counterObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounter(el, target, suffix);
                    counterObserver.unobserve(el);
                }
            });
        },
        { threshold: 0.5 }
    );
    counterObserver.observe(el);
});

// Navbar scroll state
const navbarShell = document.querySelector('[data-navbar-shell]');
if (navbarShell) {
    const onScroll = () => {
        navbarShell.classList.toggle('is-scrolled', window.scrollY > 24);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

// Full-screen mobile menu
const mobileToggle = document.querySelector('[data-mobile-toggle]');
const mobileDrawer = document.querySelector('[data-mobile-drawer]');
const mobileBackdrop = document.querySelector('[data-mobile-backdrop]');
const mobileClose = document.querySelector('[data-mobile-close]');

const setMobileNav = (open) => {
    if (!mobileDrawer || !mobileToggle) return;
    mobileDrawer.classList.toggle('is-open', open);
    mobileBackdrop?.classList.toggle('is-open', open);
    mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.style.overflow = open ? 'hidden' : '';
};

if (mobileToggle && mobileDrawer) {
    mobileToggle.addEventListener('click', () => {
        setMobileNav(!mobileDrawer.classList.contains('is-open'));
    });

    mobileClose?.addEventListener('click', () => setMobileNav(false));
    mobileBackdrop?.addEventListener('click', () => setMobileNav(false));

    mobileDrawer.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMobileNav(false));
    });
}

// Active nav link on scroll
const sections = document.querySelectorAll('section[id]');
const navLinks = document.querySelectorAll('[data-nav-link]');

if (sections.length && navLinks.length) {
    const setActiveNav = () => {
        let current = '';
        const offset = 120;
        sections.forEach((section) => {
            if (window.scrollY >= section.offsetTop - offset) {
                current = section.id;
            }
        });
        navLinks.forEach((link) => {
            const href = link.getAttribute('href')?.slice(1);
            link.classList.toggle('is-active', href === current);
        });
    };
    setActiveNav();
    window.addEventListener('scroll', setActiveNav, { passive: true });
}

// Project filter with fade
const projectFilters = document.getElementById('project-filters');
const projectGrid = document.getElementById('project-grid');

if (projectFilters && projectGrid) {
    const filterButtons = projectFilters.querySelectorAll('[data-filter]');
    const projectCards = projectGrid.querySelectorAll('.project-card');
    const liveRegion = document.getElementById('project-filter-status');

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const filterValue = button.getAttribute('data-filter');
            if (!filterValue) return;

            filterButtons.forEach((btn) => btn.classList.remove('is-active'));
            button.classList.add('is-active');

            projectGrid.classList.add('is-filtering');

            let visible = 0;
            projectCards.forEach((card) => {
                const category = card.getAttribute('data-category');
                const show = filterValue === 'all' || category === filterValue;
                card.classList.toggle('is-filtered-out', !show);
                if (show) visible += 1;
            });

            if (liveRegion) {
                liveRegion.textContent = `Menampilkan ${visible} proyek`;
            }

            setTimeout(() => projectGrid.classList.remove('is-filtering'), 450);
        });
    });
}

// Hero mesh parallax
const heroMesh = document.querySelector('[data-hero-mesh]');
if (heroMesh && !prefersReducedMotion) {
    window.addEventListener(
        'scroll',
        () => {
            const y = window.scrollY * 0.15;
            heroMesh.style.transform = `translateY(${y}px)`;
        },
        { passive: true }
    );
}
