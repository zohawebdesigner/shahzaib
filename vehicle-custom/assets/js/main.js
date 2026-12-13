/**
 * Vehicle Report UK — Main JavaScript
 * GSAP animations, navigation, preloader, interactions
 */

(function () {
    'use strict';

    /* ── Preloader ── */
    function initPreloader() {
        const preloader = document.getElementById('preloader');
        if (!preloader) return;

        const hide = function () {
            preloader.classList.add('is-hidden');
            document.body.style.overflow = '';
            setTimeout(function () {
                preloader.style.display = 'none';
                initAnimations();
            }, 400);
        };

        document.body.style.overflow = 'hidden';

        if (document.readyState === 'complete') {
            setTimeout(hide, 600);
        } else {
            window.addEventListener('load', function () {
                setTimeout(hide, 600);
            });
        }
    }

    /* ── Sticky Header ── */
    function initHeader() {
        var header = document.getElementById('siteHeader');
        if (!header) return;

        var scrolled = false;

        function onScroll() {
            var isScrolled = window.scrollY > 20;
            if (isScrolled !== scrolled) {
                scrolled = isScrolled;
                header.classList.toggle('is-scrolled', scrolled);
            }
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* ── Mobile Menu ── */
    function initMobileMenu() {
        var toggle = document.getElementById('navToggle');
        var menu = document.getElementById('mobileMenu');
        if (!toggle || !menu) return;

        toggle.addEventListener('click', function () {
            var isOpen = menu.classList.contains('is-open');
            toggle.classList.toggle('is-active', !isOpen);
            menu.classList.toggle('is-open', !isOpen);
            toggle.setAttribute('aria-expanded', !isOpen);
            document.body.style.overflow = isOpen ? '' : 'hidden';
        });

        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                toggle.classList.remove('is-active');
                menu.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            });
        });
    }

    /* ── Password Toggle ── */
    function initPasswordToggles() {
        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var targetId = this.getAttribute('data-toggle-password');
                var input = document.getElementById(targetId);
                if (!input) return;

                var isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';

                var eyeOpen = this.querySelector('.eye-open');
                var eyeClosed = this.querySelector('.eye-closed');
                if (eyeOpen && eyeClosed) {
                    eyeOpen.style.display = isPassword ? 'none' : '';
                    eyeClosed.style.display = isPassword ? '' : 'none';
                }
            });
        });
    }

    /* ── Registration Input ── */
    function initPlateInput() {
        var plateInput = document.querySelector('.plate-input__field');
        if (!plateInput) return;

        plateInput.addEventListener('input', function () {
            this.value = this.value.toUpperCase().replace(/[^A-Z0-9 ]/g, '');
        });

        var heroBtn = document.querySelector('.hero__btn');
        if (heroBtn) {
            heroBtn.addEventListener('click', function () {
                var val = plateInput.value.trim();
                if (val.length >= 2) {
                    // placeholder: integrate with WooCommerce product + reg param
                    console.log('Vehicle check requested for:', val);
                }
            });
        }
    }

    /* ── Smooth scroll for anchor links ── */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                var targetId = this.getAttribute('href');
                if (targetId === '#') return;
                var target = document.querySelector(targetId);
                if (!target) return;

                e.preventDefault();
                var headerHeight = document.getElementById('siteHeader')
                    ? document.getElementById('siteHeader').offsetHeight
                    : 0;
                var targetPos = target.getBoundingClientRect().top + window.scrollY - headerHeight;

                window.scrollTo({
                    top: targetPos,
                    behavior: 'smooth'
                });
            });
        });
    }

    /* ═══ GSAP Animations ═══ */
    function initAnimations() {
        if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;

        gsap.registerPlugin(ScrollTrigger);

        gsap.defaults({
            ease: 'power3.out',
            duration: 0.8
        });

        /* ── Hero Entrance ── */
        var heroTl = gsap.timeline({ delay: 0.1 });

        heroTl
            .from('.hero__badge', {
                y: 20,
                opacity: 0,
                duration: 0.6
            })
            .from('.hero__title', {
                y: 40,
                opacity: 0,
                duration: 0.8
            }, '-=0.3')
            .from('.hero__subtitle', {
                y: 30,
                opacity: 0,
                duration: 0.7
            }, '-=0.4')
            .from('.hero__search', {
                y: 20,
                opacity: 0,
                duration: 0.6
            }, '-=0.3')
            .from('.hero__trust-item', {
                y: 15,
                opacity: 0,
                stagger: 0.1,
                duration: 0.5
            }, '-=0.2')
            .from('.hero__card', {
                y: 40,
                opacity: 0,
                scale: 0.96,
                duration: 1,
                ease: 'power2.out'
            }, '-=0.6');

        /* ── Scroll-triggered fade-ups ── */
        gsap.utils.toArray('[data-anim="fade-up"]').forEach(function (el) {
            gsap.from(el, {
                scrollTrigger: {
                    trigger: el,
                    start: 'top 88%',
                    toggleActions: 'play none none none'
                },
                y: 40,
                opacity: 0,
                duration: 0.8,
                ease: 'power3.out'
            });
        });

        /* ── Section Headers ── */
        gsap.utils.toArray('.section-header').forEach(function (header) {
            var tl = gsap.timeline({
                scrollTrigger: {
                    trigger: header,
                    start: 'top 85%',
                    toggleActions: 'play none none none'
                }
            });

            var label = header.querySelector('.section-label');
            var title = header.querySelector('.section-title');
            var subtitle = header.querySelector('.section-subtitle');

            if (label) tl.from(label, { y: 20, opacity: 0, duration: 0.5 });
            if (title) tl.from(title, { y: 30, opacity: 0, duration: 0.6 }, '-=0.2');
            if (subtitle) tl.from(subtitle, { y: 20, opacity: 0, duration: 0.5 }, '-=0.2');
        });

        /* ── Steps ── */
        gsap.utils.toArray('.step').forEach(function (step, i) {
            gsap.from(step, {
                scrollTrigger: {
                    trigger: step,
                    start: 'top 85%',
                    toggleActions: 'play none none none'
                },
                y: 30,
                opacity: 0,
                duration: 0.7,
                delay: i * 0.15
            });
        });

        /* ── Trust Cards ── */
        gsap.utils.toArray('.trust__card').forEach(function (card, i) {
            gsap.from(card, {
                scrollTrigger: {
                    trigger: card,
                    start: 'top 88%',
                    toggleActions: 'play none none none'
                },
                y: 30,
                opacity: 0,
                duration: 0.7,
                delay: i * 0.1
            });
        });

        /* ── CTA Section ── */
        gsap.utils.toArray('.cta-section__inner').forEach(function (el) {
            gsap.from(el, {
                scrollTrigger: {
                    trigger: el,
                    start: 'top 85%',
                    toggleActions: 'play none none none'
                },
                y: 40,
                opacity: 0,
                scale: 0.98,
                duration: 0.9,
                ease: 'power2.out'
            });
        });

        /* ── Page Hero ── */
        var pageHero = document.querySelector('.page-hero');
        if (pageHero) {
            var phTl = gsap.timeline({ delay: 0.1 });
            var phLabel = pageHero.querySelector('.section-label');
            var phTitle = pageHero.querySelector('.page-hero__title');
            var phSub = pageHero.querySelector('.page-hero__subtitle');

            if (phLabel) phTl.from(phLabel, { y: 20, opacity: 0, duration: 0.5 });
            if (phTitle) phTl.from(phTitle, { y: 30, opacity: 0, duration: 0.7 }, '-=0.2');
            if (phSub) phTl.from(phSub, { y: 20, opacity: 0, duration: 0.5 }, '-=0.2');
        }

        /* ── Auth Card ── */
        var authCard = document.querySelector('.auth-card');
        if (authCard) {
            gsap.from(authCard, {
                y: 30,
                opacity: 0,
                scale: 0.98,
                duration: 0.8,
                delay: 0.1,
                ease: 'power3.out'
            });
        }

        /* ── Hero Card subtle float ── */
        var heroCard = document.querySelector('.hero__card');
        if (heroCard) {
            gsap.to(heroCard, {
                y: -8,
                duration: 3,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut'
            });
        }
    }


    /* ── Initialise ── */
    document.addEventListener('DOMContentLoaded', function () {
        initPreloader();
        initHeader();
        initMobileMenu();
        initPasswordToggles();
        initPlateInput();
        initSmoothScroll();
    });
})();
