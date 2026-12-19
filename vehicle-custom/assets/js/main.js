/**
 * MotorValidate — Main JavaScript
 * GSAP animations (ported from the new design) + WordPress/WooCommerce wiring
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

  function setButtonLoading(btn, loading, loadingText) {
    if (!btn) return;
    if (loading) {
      btn.dataset.originalText = btn.dataset.originalText || btn.textContent;
      if (loadingText) btn.textContent = loadingText;
      btn.disabled = true;
      btn.style.opacity = '0.7';
    } else {
      if (btn.dataset.originalText) btn.textContent = btn.dataset.originalText;
      btn.disabled = false;
      btn.style.opacity = '';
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

  function addToCartAndRedirect(regNumber, btn) {
    if (typeof vehicleAjax === 'undefined') return;

    ajaxPost('vehicle_add_to_cart', {
      nonce: vehicleAjax.addToCartNonce,
      reg_number: regNumber
    }, function (response) {
      if (response.success && response.data && response.data.checkoutUrl) {
        window.location.href = response.data.checkoutUrl;
      } else {
        setButtonLoading(btn, false);
        var msg = (response.data && response.data.message) ? response.data.message : 'Could not add to cart.';
        alert(msg);
      }
    });
  }

  document.addEventListener('DOMContentLoaded', function () {

    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
      gsap.registerPlugin(ScrollTrigger);
    }

    /* ═══ PRELOADER ═══ */
    var preloader = document.getElementById('preloader');
    if (preloader) {
      var hidePreloader = function () {
        preloader.classList.add('loaded');
        setTimeout(function () {
          preloader.style.display = 'none';
        }, 600);
      };
      if (document.readyState === 'complete') {
        setTimeout(hidePreloader, 500);
      } else {
        window.addEventListener('load', function () {
          setTimeout(hidePreloader, 500);
        });
      }
      setTimeout(hidePreloader, 3000);
    }

    /* ═══ HEADER SCROLL ═══ */
    var header = document.querySelector('.site-header');
    if (header) {
      var onScroll = function () {
        header.classList.toggle('scrolled', window.scrollY > 60);
      };
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    }

    /* ═══ MOBILE NAV ═══ */
    var toggle = document.querySelector('.nav-toggle');
    var navLinks = document.querySelector('.nav-links');
    var overlay = document.querySelector('.nav-overlay');
    if (toggle && navLinks) {
      toggle.addEventListener('click', function () {
        navLinks.classList.toggle('open');
        if (overlay) overlay.classList.toggle('open');
      });
      if (overlay) {
        overlay.addEventListener('click', function () {
          navLinks.classList.remove('open');
          overlay.classList.remove('open');
        });
      }
      navLinks.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
          navLinks.classList.remove('open');
          if (overlay) overlay.classList.remove('open');
        });
      });
    }

    /* ═══ REGISTRATION LOOKUP (Hero) ═══ */
    var regInput = document.querySelector('.reg-input-wrap input');
    var regBtn = document.querySelector('.reg-lookup-btn');

    if (regInput) {
      var savedReg = getCookie('vehicle_reg_number');
      if (savedReg && regInput.value === '') {
        regInput.value = savedReg.toUpperCase().replace(/[^A-Z0-9 ]/g, '');
      }
      regInput.addEventListener('input', function () {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9 ]/g, '');
      });
    }

    if (regBtn && regInput) {
      var submitReg = function () {
        var val = regInput.value.trim();
        if (val.length < 2) {
          regInput.style.borderColor = '#ef4444';
          regInput.focus();
          return;
        }
        regInput.style.borderColor = '';
        setCookie('vehicle_reg_number', val, 1);

        if (typeof vehicleAjax !== 'undefined' && vehicleAjax.isLoggedIn) {
          setButtonLoading(regBtn, true, 'Checking…');
          addToCartAndRedirect(val, regBtn);
        } else if (typeof vehicleAjax !== 'undefined') {
          window.location.href = vehicleAjax.signupUrl;
        }
      };
      regBtn.addEventListener('click', submitReg);
      regInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          submitReg();
        }
      });
    }

    /* ═══ CHECKOUT: auto-uppercase the Vehicle Registration field ═══ */
    var checkoutRegInput = document.getElementById('billing_vehicle_reg');
    if (checkoutRegInput) {
      checkoutRegInput.addEventListener('input', function () {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9 ]/g, '');
      });
    }

    /* ═══ CONTACT FORM ═══ */
    var contactForm = document.getElementById('vehicle-contact-form');
    if (contactForm && typeof vehicleAjax !== 'undefined') {
      contactForm.addEventListener('submit', function (e) {
        e.preventDefault();

        var firstName = (contactForm.querySelector('#contact-first-name') || {}).value || '';
        var lastName = (contactForm.querySelector('#contact-last-name') || {}).value || '';
        var email = (contactForm.querySelector('#contact-email') || {}).value || '';
        var subject = (contactForm.querySelector('#contact-subject') || {}).value || 'Website Enquiry';
        var message = (contactForm.querySelector('#contact-message') || {}).value || '';
        var name = (firstName + ' ' + lastName).trim();

        clearFormMessage('contactMessage');

        if (!name || !email.trim() || !message.trim()) {
          showFormMessage('contactMessage', 'Please fill in all required fields.', 'error');
          return;
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.trim())) {
          showFormMessage('contactMessage', 'Please enter a valid email address.', 'error');
          return;
        }

        var submitBtn = document.getElementById('contactSubmit');
        setButtonLoading(submitBtn, true, 'Sending…');

        ajaxPost('vehicle_contact', {
          nonce: vehicleAjax.contactNonce,
          name: name,
          email: email.trim(),
          subject: subject,
          message: message.trim()
        }, function (response) {
          setButtonLoading(submitBtn, false);
          if (response.success) {
            showFormMessage('contactMessage', response.data.message, 'success');
            contactForm.reset();
          } else {
            var msg = (response.data && response.data.message) ? response.data.message : 'Could not send message. Please try again.';
            showFormMessage('contactMessage', msg, 'error');
          }
        });
      });
    }

    /* ═══ FAQ ACCORDION ═══ */
    var faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(function (item) {
      var btn = item.querySelector('.faq-question');
      var answer = item.querySelector('.faq-answer');
      if (!btn || !answer) return;
      btn.addEventListener('click', function () {
        var isOpen = item.classList.contains('open');
        faqItems.forEach(function (i) {
          i.classList.remove('open');
          var a = i.querySelector('.faq-answer');
          if (a) a.style.maxHeight = '0';
        });
        if (!isOpen) {
          item.classList.add('open');
          answer.style.maxHeight = answer.scrollHeight + 'px';
        }
      });
    });

    /* ═══ STATS COUNTER ═══ */
    var statNums = document.querySelectorAll('.stat-num');
    statNums.forEach(function (el) {
      var target = parseInt(el.dataset.count || el.textContent.replace(/\D/g, ''), 10);
      var suffix = el.dataset.suffix || '';
      var prefix = el.dataset.prefix || '';
      if (isNaN(target) || typeof ScrollTrigger === 'undefined') return;
      ScrollTrigger.create({
        trigger: el,
        start: 'top 85%',
        once: true,
        onEnter: function () {
          gsap.from(el, {
            textContent: 0,
            duration: 1.6,
            ease: 'power2.out',
            snap: { textContent: 1 },
            onUpdate: function () {
              el.textContent = prefix + Math.round(parseFloat(el.textContent)) + suffix;
            }
          });
          el.textContent = prefix + target + suffix;
        }
      });
    });

    /* ═══ SCROLL TO TOP ═══ */
    var scrollBtn = document.querySelector('.scroll-top');
    if (scrollBtn) {
      window.addEventListener('scroll', function () {
        scrollBtn.classList.toggle('visible', window.scrollY > 500);
      }, { passive: true });
      scrollBtn.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }

    /* ═══ FINANCING CALCULATOR (static illustration, client-side only) ═══ */
    var calcFields = document.querySelectorAll('#calc-price, #calc-deposit, #calc-term, #calc-rate');
    if (calcFields.length) {
      var calculate = function () {
        var price = parseFloat(document.getElementById('calc-price').value) || 0;
        var deposit = parseFloat(document.getElementById('calc-deposit').value) || 0;
        var term = parseInt(document.getElementById('calc-term').value, 10) || 36;
        var rate = parseFloat(document.getElementById('calc-rate').value) || 4.9;

        var principal = price - deposit;
        var monthlyRate = rate / 100 / 12;
        var monthly = 0;

        if (monthlyRate > 0 && principal > 0) {
          monthly = principal * (monthlyRate * Math.pow(1 + monthlyRate, term)) / (Math.pow(1 + monthlyRate, term) - 1);
        } else if (principal > 0) {
          monthly = principal / term;
        }

        var total = monthly * term;
        var interest = total - principal;

        var monthlyEl = document.getElementById('calc-monthly');
        var totalEl = document.getElementById('calc-total');
        var interestEl = document.getElementById('calc-interest');

        if (monthlyEl) monthlyEl.textContent = '£' + monthly.toFixed(2);
        if (totalEl) totalEl.textContent = 'Total payable £' + total.toFixed(2);
        if (interestEl) interestEl.textContent = 'Interest £' + interest.toFixed(2);
      };
      calcFields.forEach(function (f) { f.addEventListener('input', calculate); });
      calculate();
    }

    /* ═══ GSAP ANIMATIONS ═══ */
    if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;

    var heroTl = gsap.timeline({ delay: 0.3 });
    if (document.querySelector('.hero-eyebrow')) {
      heroTl
        .from('.hero-eyebrow', { y: 20, autoAlpha: 0, duration: 0.6, ease: 'power3.out' })
        .from('.hero h1', { y: 30, autoAlpha: 0, duration: 0.8, ease: 'power3.out' }, '-=0.3')
        .from('.hero-sub', { y: 20, autoAlpha: 0, duration: 0.6, ease: 'power3.out' }, '-=0.4')
        .from('.reg-lookup', { y: 20, autoAlpha: 0, duration: 0.6, ease: 'power3.out' }, '-=0.3')
        .from('.hero-meta-item', { y: 15, autoAlpha: 0, duration: 0.5, stagger: 0.1, ease: 'power3.out' }, '-=0.2')
        .from('.hero-showcase-img', { x: 60, autoAlpha: 0, duration: 1, ease: 'power3.out' }, '-=0.8')
        .from('.hero-info-card', { y: 30, autoAlpha: 0, duration: 0.6, stagger: 0.2, ease: 'power3.out' }, '-=0.4');
    }

    if (document.querySelector('.page-hero-content')) {
      gsap.timeline({ delay: 0.2 })
        .from('.page-breadcrumb', { y: 10, autoAlpha: 0, duration: 0.5, ease: 'power3.out' })
        .from('.page-hero h1', { y: 20, autoAlpha: 0, duration: 0.7, ease: 'power3.out' }, '-=0.3')
        .from('.page-hero p', { y: 15, autoAlpha: 0, duration: 0.5, ease: 'power3.out' }, '-=0.3');
    }

    if (document.querySelector('.auth-card')) {
      gsap.timeline({ delay: 0.1 })
        .from('.auth-brand-panel', { autoAlpha: 0, duration: 0.6, ease: 'power3.out' })
        .from('.auth-form-panel > *', { y: 20, autoAlpha: 0, duration: 0.5, stagger: 0.06, ease: 'power3.out' }, '-=0.3');
    }

    document.querySelectorAll('.reveal').forEach(function (el) {
      gsap.to(el, { y: 0, autoAlpha: 1, duration: 0.8, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 85%', toggleActions: 'play none none none' } });
    });
    document.querySelectorAll('.reveal-left').forEach(function (el) {
      gsap.to(el, { x: 0, autoAlpha: 1, duration: 0.8, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 85%', toggleActions: 'play none none none' } });
    });
    document.querySelectorAll('.reveal-right').forEach(function (el) {
      gsap.to(el, { x: 0, autoAlpha: 1, duration: 0.8, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 85%', toggleActions: 'play none none none' } });
    });
    document.querySelectorAll('.reveal-scale').forEach(function (el) {
      gsap.to(el, { scale: 1, autoAlpha: 1, duration: 0.8, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 85%', toggleActions: 'play none none none' } });
    });

    var coverageCards = document.querySelectorAll('.coverage-card');
    if (coverageCards.length) {
      gsap.from(coverageCards, { y: 40, autoAlpha: 0, duration: 0.6, stagger: 0.1, ease: 'power3.out', scrollTrigger: { trigger: '.coverage-grid', start: 'top 80%' } });
    }

    var stepCards = document.querySelectorAll('.step-card');
    if (stepCards.length) {
      gsap.from(stepCards, { y: 30, autoAlpha: 0, duration: 0.6, stagger: 0.12, ease: 'power3.out', scrollTrigger: { trigger: '.steps-row', start: 'top 80%' } });
    }

    var whyChoosePoints = document.querySelectorAll('.why-choose-point');
    if (whyChoosePoints.length) {
      gsap.from(whyChoosePoints, { x: -30, autoAlpha: 0, duration: 0.6, stagger: 0.15, ease: 'power3.out', scrollTrigger: { trigger: '.why-choose-points', start: 'top 80%' } });
    }

    var whyChooseStats = document.querySelectorAll('.why-choose-stat');
    if (whyChooseStats.length) {
      gsap.from(whyChooseStats, { y: 30, autoAlpha: 0, duration: 0.6, stagger: 0.12, ease: 'power3.out', scrollTrigger: { trigger: '.why-choose-stats', start: 'top 85%' } });
    }

    var docItems = document.querySelectorAll('.document-list-item');
    if (docItems.length) {
      gsap.from(docItems, { x: -20, autoAlpha: 0, duration: 0.5, stagger: 0.08, ease: 'power3.out', scrollTrigger: { trigger: '.document-list', start: 'top 80%' } });
    }

    if (document.querySelectorAll('.brand-item').length) {
      gsap.from('.brands-header', { y: 30, autoAlpha: 0, duration: 0.7, ease: 'power3.out', scrollTrigger: { trigger: '.brands', start: 'top 80%' } });
    }

    var pricingBox = document.querySelector('.pricing-box');
    if (pricingBox) {
      gsap.from(pricingBox, { y: 40, autoAlpha: 0, duration: 0.8, ease: 'power3.out', scrollTrigger: { trigger: '.pricing', start: 'top 75%' } });
    }

    var useSteps = document.querySelectorAll('.use-step');
    if (useSteps.length) {
      gsap.from(useSteps, { x: 30, autoAlpha: 0, duration: 0.6, stagger: 0.12, ease: 'power3.out', scrollTrigger: { trigger: '.use-steps', start: 'top 80%' } });
    }

    var processSteps = document.querySelectorAll('.process-step');
    if (processSteps.length) {
      gsap.from(processSteps, { y: 30, autoAlpha: 0, duration: 0.6, stagger: 0.15, ease: 'power3.out', scrollTrigger: { trigger: '.process-steps', start: 'top 80%' } });
    }

    var valueCards = document.querySelectorAll('.value-card');
    if (valueCards.length) {
      gsap.from(valueCards, { y: 30, autoAlpha: 0, duration: 0.6, stagger: 0.1, ease: 'power3.out', scrollTrigger: { trigger: '.values-grid', start: 'top 80%' } });
    }

    var orderRows = document.querySelectorAll('.account-order-row');
    if (orderRows.length) {
      gsap.from(orderRows, { y: 15, autoAlpha: 0, duration: 0.4, stagger: 0.06, ease: 'power3.out' });
    }

    var heroShowcase = document.querySelector('.hero-car-showcase');
    if (heroShowcase) {
      gsap.to(heroShowcase, {
        y: -30,
        scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: 1.5 }
      });
    }
  });
})();
