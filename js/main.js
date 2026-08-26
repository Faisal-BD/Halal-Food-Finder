'use strict';

document.addEventListener('DOMContentLoaded', function () {

    /* ── Navbar scroll shadow ── */
    const navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', function () {
            navbar.classList.toggle('scrolled', window.scrollY > 10);
        }, { passive: true });
    }

    /* ── Theme toggle (light / dark) ──
       The active theme is applied pre-paint by an inline <head> script to
       avoid a flash; here we just handle switching + persistence. */
    const root = document.documentElement;
    function applyTheme(theme) {
        root.classList.add('theme-transition');
        root.setAttribute('data-theme', theme);
        try { localStorage.setItem('theme', theme); } catch (e) {}
        // Keep the browser UI colour in step with the theme.
        const meta = document.querySelector('meta[name="theme-color"]');
        if (meta) meta.setAttribute('content', theme === 'dark' ? '#0a0f16' : '#12876a');
        window.setTimeout(function () { root.classList.remove('theme-transition'); }, 320);
    }
    function toggleTheme() {
        const current = root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
        applyTheme(current === 'dark' ? 'light' : 'dark');
    }
    document.querySelectorAll('#themeToggle, #themeToggleMobile').forEach(function (btn) {
        btn.addEventListener('click', toggleTheme);
    });

    /* ── Back to top ── */
    const backToTop = document.getElementById('backToTop');
    if (backToTop) {
        window.addEventListener('scroll', function () {
            backToTop.classList.toggle('show', window.scrollY > 400);
        }, { passive: true });
        backToTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* ── Mobile drawer ── */
    const hamburger = document.getElementById('hamburgerBtn');
    const drawer    = document.getElementById('mobileDrawer');
    const overlay   = document.getElementById('drawerOverlay');

    function openDrawer() {
        if (!drawer) return;
        drawer.classList.add('open');
        hamburger.setAttribute('aria-expanded', 'true');
        hamburger.innerHTML = '&#10005;';
        document.body.style.overflow = 'hidden';
    }

    function closeDrawer() {
        if (!drawer) return;
        drawer.classList.remove('open');
        hamburger.setAttribute('aria-expanded', 'false');
        hamburger.innerHTML = '&#9776;';
        document.body.style.overflow = '';
    }

    if (hamburger) hamburger.addEventListener('click', function () {
        drawer.classList.contains('open') ? closeDrawer() : openDrawer();
    });

    if (overlay) overlay.addEventListener('click', closeDrawer);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeDrawer();
    });

    /* ── Auto-dismiss alerts ── */
    document.querySelectorAll('.alert').forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s ease, max-height 0.5s ease';
            alert.style.opacity = '0';
            alert.style.maxHeight = '0';
            alert.style.overflow = 'hidden';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    /* ── Intersection Observer: fade-up animations ── */
    const fadeEls = document.querySelectorAll('.fade-up');
    if (fadeEls.length && 'IntersectionObserver' in window) {
        const io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        fadeEls.forEach(el => io.observe(el));
    } else {
        fadeEls.forEach(el => el.classList.add('visible'));
    }

    /* ── Card stagger animation ── */
    const cards = document.querySelectorAll('.card');
    if ('IntersectionObserver' in window) {
        const cardIO = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry, idx) {
                if (entry.isIntersecting) {
                    entry.target.style.transitionDelay = (idx * 0.05) + 's';
                    entry.target.classList.add('visible');
                    cardIO.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });

        cards.forEach(function (card) {
            card.classList.add('fade-up');
            cardIO.observe(card);
        });
    }

    /* ── Stat counter animation ── */
    const statNums = document.querySelectorAll('.stat-num');
    if (statNums.length && 'IntersectionObserver' in window) {
        const statIO = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = parseInt(el.textContent, 10);
                    if (isNaN(target) || target === 0) return;
                    let current = 0;
                    const duration = 900;
                    const step = target / (duration / 16);
                    const timer = setInterval(function () {
                        current = Math.min(current + step, target);
                        el.textContent = Math.round(current);
                        if (current >= target) clearInterval(timer);
                    }, 16);
                    statIO.unobserve(el);
                }
            });
        }, { threshold: 0.5 });

        statNums.forEach(el => statIO.observe(el));
    }

    /* ── File input label update ── */
    const fileInput  = document.getElementById('imageInput');
    const fileNameEl = document.getElementById('fileName');
    if (fileInput && fileNameEl) {
        fileInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const name = this.files[0].name;
                const size = (this.files[0].size / 1024 / 1024).toFixed(1);
                fileNameEl.textContent = name + ' (' + size + ' MB)';
                fileNameEl.style.color = 'var(--green)';

                // File size guard (5 MB)
                if (this.files[0].size > 5 * 1024 * 1024) {
                    fileNameEl.textContent = '⚠️ File too large! Max 5MB.';
                    fileNameEl.style.color = '#dc2626';
                    this.value = '';
                }
            }
        });
    }

    /* ── Search bar: clear city when country cleared ── */
    const searchForm = document.querySelector('.search-bar-form, .hero-search');
    if (searchForm) {
        const inputs = searchForm.querySelectorAll('input, select');
        inputs.forEach(function (inp) {
            inp.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') searchForm.closest('form').submit();
            });
        });
    }

    /* ── Confirm delete buttons ── */
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            if (!confirm(el.dataset.confirm || 'Are you sure?')) e.preventDefault();
        });
    });

    /* ── Lazy-load images fallback ── */
    if (!('loading' in HTMLImageElement.prototype)) {
        document.querySelectorAll('img[loading="lazy"]').forEach(function (img) {
            img.src = img.dataset.src || img.src;
        });
    }

});
