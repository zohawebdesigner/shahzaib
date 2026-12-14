/**
 * Vehicle Report UK — Main JavaScript
 * GSAP animations, navigation, preloader, forms, interactions
 */

(function () {
    'use strict';

    /* ═══ UTILITIES ═══ */

    function setCookie(name, value, days) {
        var d = new Date();
        d.setTime(d.getTime() + days * 24 * 60 * 60 * 1000);
        document.cookie = name + '=' + encodeURIComponent(value) + ';expires=' + d.toUTCString() + ';path=/;SameSite=Lax';
    }

    function getCookie(name) {
        var match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
        return match ? decodeURIComponent(match[2]) : '';
    }

    function deleteCookie(name) {
        document.cookie = name + '=;expires=Thu, 01 Jan 1970 00:00:00 UTC;path=/;SameSite=Lax';
    }

    function showFormMessage(containerId, message, type) {
        var el = document.getElementById(containerId);
        if (!el) return;
        el.textContent = message;
        el.className = 'form-message form-message--' + type + ' form-message--visible';
    }

    function clearFormMessage(containerId) {
        var el = document.getElementById(containerId);
        if (!el) return;
        el.textContent = '';
        el.className = 'form-message';
    }

    function setButtonLoading(btn, loading) {
        if (!btn) return;
        if (loading) {
            btn.classList.add('btn--loading');
            btn.disabled = true;
        } else {
            btn.classList.remove('btn--loading');
            btn.disabled = false;
        }
    }

    function ajaxPost(action, data, callback) {
        if (typeof vehicleAjax === 'undefined') return;

        var formData = new FormData();
        formData.append('action', action);
        for (var key in data) {
            if (data.hasOwnProperty(key)) {
                formData.append(key, data[key]);
            }
        }

        var xhr = new XMLHttpRequest();
        xhr.open('POST', vehicleAjax.ajaxUrl, true);
        xhr.onload = function () {
            var response;
            try {
                response = JSON.parse(xhr.responseText);
            } catch (e) {
                response = { success: false, data: { message: 'An unexpected error occurred. Please try again.' } };
            }
            callback(response);
        };
        xhr.onerror = function () {
            callback({ success: false, data: { message: 'Network error. Please check your connection and try again.' } });
        };
        xhr.send(formData);
    }

    function addToCartAndRedirect(regNumber) {
        if (typeof vehicleAjax === 'undefined') return;

        ajaxPost('vehicle_add_to_cart', {
            nonce: vehicleAjax.addToCartNonce,
            reg_number: regNumber
        }, function (response) {
            if (response.success && response.data && response.data.checkoutUrl) {
                window.location.href = response.data.checkoutUrl;
            } else {
                var msg = (response.data && response.data.message) ? response.data.message : 'Could not add to cart.';
                alert(msg);
            }
        });
    }


    /* ═══ PRELOADER ═══ */
    function initPreloader() {
        var preloader = document.getElementById('preloader');
        if (!preloader) return;

        var hide = function () {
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


    /* ═══ STICKY HEADER ═══ */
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


    /* ═══ MOBILE MENU ═══ */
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


    /* ═══ PASSWORD TOGGLE ═══ */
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


    /* ═══ REGISTRATION PLATE INPUT (Hero) ═══ */
    function initPlateInput() {
        var plateInput = document.querySelector('.plate-input__field');
        if (!plateInput) return;

        plateInput.addEventListener('input', function () {
            this.value = this.value.toUpperCase().replace(/[^A-Z0-9 ]/g, '');
        });

        var heroBtn = document.querySelector('.hero__btn');
        if (!heroBtn) return;

        heroBtn.addEventListener('click', function () {
            var val = plateInput.value.trim();

            if (val.length < 2) {
                plateInput.classList.add('form-input--error');
                plateInput.focus();
                return;
            }

            plateInput.classList.remove('form-input--error');
            setCookie('vehicle_reg_number', val, 1);

            if (typeof vehicleAjax !== 'undefined' && vehicleAjax.isLoggedIn) {
                setButtonLoading(heroBtn, true);
                addToCartAndRedirect(val);
            } else if (typeof vehicleAjax !== 'undefined') {
                window.location.href = vehicleAjax.loginUrl;
            }
        });

        plateInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                heroBtn.click();
            }
        });
    }


    /* ═══ SIGNUP FORM ═══ */
    function initSignupForm() {
        var form = document.getElementById('vehicle-signup-form');
        if (!form || typeof vehicleAjax === 'undefined') return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var firstName = form.querySelector('#first_name').value.trim();
            var lastName = form.querySelector('#last_name').value.trim();
            var username = form.querySelector('#user_login').value.trim();
            var email = form.querySelector('#user_email').value.trim();
            var password = form.querySelector('#user_pass').value;
            var passwordConfirm = form.querySelector('#user_pass_confirm').value;
            var terms = form.querySelector('#terms');

            clearFormMessage('signupMessage');

            // Client-side validation
            if (!firstName || !lastName || !username || !email || !password || !passwordConfirm) {
                showFormMessage('signupMessage', 'Please fill in all fields.', 'error');
                return;
            }

            if (username.length < 3) {
                showFormMessage('signupMessage', 'Username must be at least 3 characters.', 'error');
                return;
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showFormMessage('signupMessage', 'Please enter a valid email address.', 'error');
                return;
            }

            if (password.length < 8) {
                showFormMessage('signupMessage', 'Password must be at least 8 characters.', 'error');
                return;
            }

            if (password !== passwordConfirm) {
                showFormMessage('signupMessage', 'Passwords do not match.', 'error');
                return;
            }

            if (terms && !terms.checked) {
                showFormMessage('signupMessage', 'You must agree to the Terms of Service.', 'error');
                return;
            }

            var submitBtn = document.getElementById('signupSubmit');
            setButtonLoading(submitBtn, true);

            ajaxPost('vehicle_signup', {
                nonce: vehicleAjax.signupNonce,
                first_name: firstName,
                last_name: lastName,
                username: username,
                email: email,
                password: password,
                password_confirm: passwordConfirm
            }, function (response) {
                setButtonLoading(submitBtn, false);

                if (response.success) {
                    showFormMessage('signupMessage', response.data.message, 'success');

                    var regCookie = getCookie('vehicle_reg_number');
                    if (regCookie) {
                        setTimeout(function () {
                            addToCartAndRedirect(regCookie);
                        }, 500);
                    } else {
                        var redirect = (response.data && response.data.redirect) ? response.data.redirect : vehicleAjax.homeUrl;
                        setTimeout(function () {
                            window.location.href = redirect;
                        }, 800);
                    }
                } else {
                    var msg = (response.data && response.data.message) ? response.data.message : 'Registration failed. Please try again.';
                    showFormMessage('signupMessage', msg, 'error');
                }
            });
        });
    }


    /* ═══ LOGIN FORM ═══ */
    function initLoginForm() {
        var form = document.getElementById('vehicle-login-form');
        if (!form || typeof vehicleAjax === 'undefined') return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var login = form.querySelector('#user_login').value.trim();
            var password = form.querySelector('#user_pass').value;
            var remember = form.querySelector('#rememberme');

            clearFormMessage('loginMessage');

            if (!login || !password) {
                showFormMessage('loginMessage', 'Please enter your username or email and password.', 'error');
                return;
            }

            var submitBtn = document.getElementById('loginSubmit');
            setButtonLoading(submitBtn, true);

            ajaxPost('vehicle_login', {
                nonce: vehicleAjax.loginNonce,
                login: login,
                password: password,
                remember: remember && remember.checked ? '1' : ''
            }, function (response) {
                setButtonLoading(submitBtn, false);

                if (response.success) {
                    showFormMessage('loginMessage', response.data.message, 'success');

                    var regCookie = getCookie('vehicle_reg_number');
                    if (regCookie) {
                        setTimeout(function () {
                            addToCartAndRedirect(regCookie);
                        }, 500);
                    } else {
                        var redirect = (response.data && response.data.redirect) ? response.data.redirect : vehicleAjax.homeUrl;
                        setTimeout(function () {
                            window.location.href = redirect;
                        }, 800);
                    }
                } else {
                    var msg = (response.data && response.data.message) ? response.data.message : 'Login failed. Please try again.';
                    showFormMessage('loginMessage', msg, 'error');
                }
            });
        });
    }


    /* ═══ FORGOT PASSWORD FORM ═══ */
    function initForgotForm() {
        var form = document.getElementById('vehicle-forgot-form');
        if (!form || typeof vehicleAjax === 'undefined') return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var email = form.querySelector('#user_email').value.trim();

            clearFormMessage('forgotMessage');

            if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showFormMessage('forgotMessage', 'Please enter a valid email address.', 'error');
                return;
            }

            var submitBtn = document.getElementById('forgotSubmit');
            setButtonLoading(submitBtn, true);

            ajaxPost('vehicle_forgot_password', {
                nonce: vehicleAjax.forgotNonce,
                email: email
            }, function (response) {
                setButtonLoading(submitBtn, false);

                if (response.success) {
                    showFormMessage('forgotMessage', response.data.message, 'success');
                    form.reset();
                } else {
                    var msg = (response.data && response.data.message) ? response.data.message : 'Something went wrong. Please try again.';
                    showFormMessage('forgotMessage', msg, 'error');
                }
            });
        });
    }


    /* ═══ CONTACT FORM ═══ */
    function initContactForm() {
        var form = document.getElementById('vehicle-contact-form');
        if (!form || typeof vehicleAjax === 'undefined') return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var name = form.querySelector('#contact-name').value.trim();
            var email = form.querySelector('#contact-email').value.trim();
            var subject = form.querySelector('#contact-subject').value.trim();
            var message = form.querySelector('#contact-message').value.trim();

            clearFormMessage('contactMessage');

            if (!name || !email || !message) {
                showFormMessage('contactMessage', 'Please fill in all required fields.', 'error');
                return;
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showFormMessage('contactMessage', 'Please enter a valid email address.', 'error');
                return;
            }

            var submitBtn = document.getElementById('contactSubmit');
            setButtonLoading(submitBtn, true);

            ajaxPost('vehicle_contact', {
                nonce: vehicleAjax.contactNonce,
                name: name,
                email: email,
                subject: subject,
                message: message
            }, function (response) {
                setButtonLoading(submitBtn, false);

                if (response.success) {
                    showFormMessage('contactMessage', response.data.message, 'success');
                    form.reset();
                } else {
                    var msg = (response.data && response.data.message) ? response.data.message : 'Could not send message. Please try again.';
                    showFormMessage('contactMessage', msg, 'error');
                }
            });
        });
    }


    /* ═══ SMOOTH SCROLL ═══ */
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


    /* ═══ GSAP ANIMATIONS ═══ */
    function initAnimations() {
        if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;

        gsap.registerPlugin(ScrollTrigger);

        gsap.defaults({
            ease: 'power3.out',
            duration: 0.8
        });

        /* Hero Entrance */
        var heroTl = gsap.timeline({ delay: 0.1 });

        heroTl
            .from('.hero__badge', { y: 20, opacity: 0, duration: 0.6 })
            .from('.hero__title', { y: 40, opacity: 0, duration: 0.8 }, '-=0.3')
            .from('.hero__subtitle', { y: 30, opacity: 0, duration: 0.7 }, '-=0.4')
            .from('.hero__search', { y: 20, opacity: 0, duration: 0.6 }, '-=0.3')
            .from('.hero__trust-item', { y: 15, opacity: 0, stagger: 0.1, duration: 0.5 }, '-=0.2')
            .from('.hero__card', { y: 40, opacity: 0, scale: 0.96, duration: 1, ease: 'power2.out' }, '-=0.6');

        /* Scroll-triggered fade-ups */
        gsap.utils.toArray('[data-anim="fade-up"]').forEach(function (el) {
            gsap.from(el, {
                scrollTrigger: { trigger: el, start: 'top 88%', toggleActions: 'play none none none' },
                y: 40, opacity: 0, duration: 0.8, ease: 'power3.out'
            });
        });

        /* Section Headers */
        gsap.utils.toArray('.section-header').forEach(function (header) {
            var tl = gsap.timeline({
                scrollTrigger: { trigger: header, start: 'top 85%', toggleActions: 'play none none none' }
            });

            var label = header.querySelector('.section-label');
            var title = header.querySelector('.section-title');
            var subtitle = header.querySelector('.section-subtitle');

            if (label) tl.from(label, { y: 20, opacity: 0, duration: 0.5 });
            if (title) tl.from(title, { y: 30, opacity: 0, duration: 0.6 }, '-=0.2');
            if (subtitle) tl.from(subtitle, { y: 20, opacity: 0, duration: 0.5 }, '-=0.2');
        });

        /* Steps */
        gsap.utils.toArray('.step').forEach(function (step, i) {
            gsap.from(step, {
                scrollTrigger: { trigger: step, start: 'top 85%', toggleActions: 'play none none none' },
                y: 30, opacity: 0, duration: 0.7, delay: i * 0.15
            });
        });

        /* Trust Cards */
        gsap.utils.toArray('.trust__card').forEach(function (card, i) {
            gsap.from(card, {
                scrollTrigger: { trigger: card, start: 'top 88%', toggleActions: 'play none none none' },
                y: 30, opacity: 0, duration: 0.7, delay: i * 0.1
            });
        });

        /* CTA Section */
        gsap.utils.toArray('.cta-section__inner').forEach(function (el) {
            gsap.from(el, {
                scrollTrigger: { trigger: el, start: 'top 85%', toggleActions: 'play none none none' },
                y: 40, opacity: 0, scale: 0.98, duration: 0.9, ease: 'power2.out'
            });
        });

        /* Page Hero */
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

        /* Auth Card */
        var authCard = document.querySelector('.auth-card');
        if (authCard) {
            gsap.from(authCard, {
                y: 30, opacity: 0, scale: 0.98, duration: 0.8, delay: 0.1, ease: 'power3.out'
            });
        }

        /* Hero Card subtle float */
        var heroCard = document.querySelector('.hero__card');
        if (heroCard) {
            gsap.to(heroCard, {
                y: -8, duration: 3, repeat: -1, yoyo: true, ease: 'sine.inOut'
            });
        }
    }


    /* ═══ INITIALISE ═══ */
    document.addEventListener('DOMContentLoaded', function () {
        initPreloader();
        initHeader();
        initMobileMenu();
        initPasswordToggles();
        initPlateInput();
        initSmoothScroll();
        initSignupForm();
        initLoginForm();
        initForgotForm();
        initContactForm();
    });
})();
