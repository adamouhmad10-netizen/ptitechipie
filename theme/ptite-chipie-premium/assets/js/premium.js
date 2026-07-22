/**
 * P'tite Chipie — interactions du redesign premium.
 * Dépendances : Swiper (global), GSAP (global). Chaque module s'initialise
 * uniquement si ses éléments existent ; aucune pollution du namespace global.
 */
(function () {
  'use strict';

  if (window.__ptcPremiumInit) { return; }
  window.__ptcPremiumInit = true;

  var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  function ready(fn) {
    if (document.readyState !== 'loading') { fn(); }
    else { document.addEventListener('DOMContentLoaded', fn, { once: true }); }
  }

  /* ---------------------------------------------------------------- header */
  function initStickyHeader() {
    var header = document.querySelector('.ptc-header');
    if (!header) { return; }
    var last = false;
    function onScroll() {
      var sticky = window.scrollY > 40;
      if (sticky !== last) {
        last = sticky;
        header.classList.toggle('is-sticky', sticky);
      }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* Clavier localisé : les flèches ne pilotent un carrousel que lorsque le
     focus est à l'intérieur (évite qu'un seul appui déplace tous les
     carrousels visibles à l'écran). */
  function scopedKeyboard(container, swiper) {
    if (!container.hasAttribute('tabindex')) { container.setAttribute('tabindex', '0'); }
    container.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { e.preventDefault(); swiper.slideNext(); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); swiper.slidePrev(); }
    });
  }

  /* --------------------------------------------------- utilitaires focus */
  function trapFocus(container, e) {
    var focusables = container.querySelectorAll(
      'a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])'
    );
    if (!focusables.length) { return; }
    var first = focusables[0];
    var lastEl = focusables[focusables.length - 1];
    if (e.shiftKey && document.activeElement === first) {
      e.preventDefault(); lastEl.focus();
    } else if (!e.shiftKey && document.activeElement === lastEl) {
      e.preventDefault(); first.focus();
    }
  }

  function makeToggler(opts) {
    var root = document.querySelector(opts.root);
    if (!root) { return; }
    var openers = document.querySelectorAll(opts.opener);
    var closers = root.querySelectorAll(opts.closer);
    var lastFocus = null;

    function open() {
      lastFocus = document.activeElement;
      root.classList.add('is-open');
      root.removeAttribute('aria-hidden');
      openers.forEach(function (b) { b.setAttribute('aria-expanded', 'true'); });
      var target = root.querySelector(opts.focusTarget) || root;
      window.setTimeout(function () { target.focus(); }, 60);
      document.addEventListener('keydown', onKey);
    }
    function close() {
      root.classList.remove('is-open');
      root.setAttribute('aria-hidden', 'true');
      openers.forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
      document.removeEventListener('keydown', onKey);
      if (lastFocus) { lastFocus.focus(); }
    }
    function onKey(e) {
      if (e.key === 'Escape') { close(); }
      if (e.key === 'Tab') { trapFocus(root, e); }
    }
    openers.forEach(function (b) {
      b.addEventListener('click', function (e) { e.preventDefault(); open(); });
    });
    closers.forEach(function (b) { b.addEventListener('click', close); });
    root.setAttribute('aria-hidden', 'true');
  }

  /* ------------------------------------------------------------ révélation */
  function initReveal() {
    var items = document.querySelectorAll('.ptc-reveal');
    if (!items.length) { return; }
    if (reducedMotion.matches || !('IntersectionObserver' in window)) {
      items.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    items.forEach(function (el) { io.observe(el); });
  }

  /* ----------------------------------------------------------------- héro */
  function initHero() {
    var el = document.querySelector('.ptc-hero .swiper');
    if (!el || typeof window.Swiper === 'undefined') { return; }
    var counterCurrent = document.querySelector('.ptc-hero__counter [data-current]');
    var slideCount = el.querySelectorAll('.swiper-slide').length;
    var autoplay = reducedMotion.matches ? false : {
      delay: 6000,
      disableOnInteraction: false,
      pauseOnMouseEnter: true
    };

    var swiper = new window.Swiper(el, {
      loop: slideCount > 1,
      speed: reducedMotion.matches ? 250 : 950,
      effect: 'fade',
      fadeEffect: { crossFade: true },
      autoplay: autoplay,
      navigation: {
        nextEl: '.ptc-hero__next',
        prevEl: '.ptc-hero__prev'
      },
      a11y: {
        prevSlideMessage: 'Diapositive précédente',
        nextSlideMessage: 'Diapositive suivante',
        paginationBulletMessage: 'Aller à la diapositive {{index}}'
      },
      on: {
        slideChange: function (s) {
          if (counterCurrent) {
            counterCurrent.textContent = String(s.realIndex + 1).padStart(2, '0');
          }
        }
      }
    });
    scopedKeyboard(el, swiper);

    /* Pause quand l'onglet est inactif ou le héro hors écran */
    if (swiper.autoplay) {
      document.addEventListener('visibilitychange', function () {
        if (!swiper.autoplay) { return; }
        if (document.hidden) { swiper.autoplay.stop(); }
        else if (!reducedMotion.matches) { swiper.autoplay.start(); }
      });
      if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (!swiper.autoplay) { return; }
            if (entry.isIntersecting && !document.hidden && !reducedMotion.matches) { swiper.autoplay.start(); }
            else { swiper.autoplay.stop(); }
          });
        }, { threshold: 0.15 });
        io.observe(el);
      }
      /* Pause au survol et au focus clavier sur toute la section
         (les contrôles sont hors de l'élément .swiper) */
      var heroSection = el.closest('.ptc-hero') || el;
      heroSection.addEventListener('mouseenter', function () { if (swiper.autoplay) { swiper.autoplay.stop(); } });
      heroSection.addEventListener('mouseleave', function () {
        if (swiper.autoplay && !reducedMotion.matches && !document.hidden) { swiper.autoplay.start(); }
      });
      heroSection.addEventListener('focusin', function () { if (swiper.autoplay) { swiper.autoplay.stop(); } });
      heroSection.addEventListener('focusout', function () {
        if (swiper.autoplay && !reducedMotion.matches && !document.hidden) { swiper.autoplay.start(); }
      });
    }
  }

  /* ----------------------------------------------- carrousel savons (GSAP) */
  function initSoaps() {
    var section = document.querySelector('.ptc-soaps');
    var el = section && section.querySelector('.swiper');
    if (!section || !el || typeof window.Swiper === 'undefined') { return; }

    var counterCurrent = section.querySelector('.ptc-soaps__counter [data-current]');
    var slides = el.querySelectorAll('.swiper-slide');
    var hasGsap = typeof window.gsap !== 'undefined' && !reducedMotion.matches;
    var tl = null;

    function setBackground(index) {
      var slide = slides[index];
      if (!slide) { return; }
      var color = slide.getAttribute('data-color');
      if (color) { section.style.backgroundColor = color; }
    }

    function animateIn(swiper, direction) {
      if (!hasGsap) { return; }
      var slide = swiper.slides[swiper.activeIndex];
      if (!slide) { return; }
      var product = slide.querySelector('.ptc-soaps__product');
      var word = slide.querySelector('.ptc-soaps__word span');
      var decors = slide.querySelectorAll('.ptc-soaps__decor');
      var panel = slide.querySelector('.ptc-soaps__panel');
      var fromX = direction === 'prev' ? -1 : 1;

      if (tl) { tl.kill(); }
      tl = window.gsap.timeline({ defaults: { ease: 'power3.out' } });
      if (product) {
        tl.fromTo(product,
          { x: 90 * fromX, rotation: 3.5 * fromX, scale: 0.94, opacity: 0 },
          { x: 0, rotation: 0, scale: 1, opacity: 1, duration: 0.85 }, 0);
      }
      if (word) {
        tl.fromTo(word,
          { clipPath: 'inset(0 ' + (fromX > 0 ? '0 0 100%' : '100% 0 0') + ')', opacity: 0.6 },
          { clipPath: 'inset(0 0 0 0)', opacity: 1, duration: 0.9 }, 0.05);
      }
      if (decors.length) {
        tl.fromTo(decors,
          { x: 40 * fromX, opacity: 0 },
          { x: 0, opacity: 0.85, duration: 1.05, stagger: 0.08 }, 0.1);
      }
      if (panel) {
        tl.fromTo(panel, { y: 22, opacity: 0 }, { y: 0, opacity: 1, duration: 0.6 }, 0.2);
      }
    }

    var prevIndex = 0;
    var swiper = new window.Swiper(el, {
      slidesPerView: 1,
      speed: reducedMotion.matches ? 250 : 700,
      grabCursor: true,
      longSwipesRatio: 0.2,
      threshold: 5,
      navigation: {
        nextEl: '.ptc-soaps__next',
        prevEl: '.ptc-soaps__prev'
      },
      a11y: {
        prevSlideMessage: 'Savon précédent',
        nextSlideMessage: 'Savon suivant',
        slideLabelMessage: 'Savon {{index}} sur {{slidesLength}}'
      },
      on: {
        init: function (s) { setBackground(s.activeIndex); },
        slideChange: function (s) {
          setBackground(s.activeIndex);
          if (counterCurrent) {
            counterCurrent.textContent = String(s.activeIndex + 1).padStart(2, '0');
          }
          animateIn(s, s.activeIndex > prevIndex ? 'next' : 'prev');
          prevIndex = s.activeIndex;
        }
      }
    });
    scopedKeyboard(el, swiper);

    /* Nettoyage GSAP si la section sort longtemps de l'écran */
    if ('IntersectionObserver' in window && hasGsap) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting && tl) { tl.progress(1); }
        });
      }, { threshold: 0 });
      io.observe(section);
    }
    return swiper;
  }

  /* ------------------------------------------------------------ accordéons */
  function initAccordions() {
    var accs = document.querySelectorAll('.ptc-acc');
    accs.forEach(function (acc) {
      var buttons = acc.querySelectorAll('.ptc-acc__btn');
      buttons.forEach(function (btn) {
        var panel = document.getElementById(btn.getAttribute('aria-controls') || '');
        if (!panel) { return; }
        var expanded = btn.getAttribute('aria-expanded') === 'true';
        if (!expanded) { panel.hidden = true; }
        else { panel.style.height = 'auto'; }

        btn.addEventListener('click', function () {
          var isOpen = btn.getAttribute('aria-expanded') === 'true';
          if (isOpen) {
            btn.setAttribute('aria-expanded', 'false');
            panel.style.height = panel.scrollHeight + 'px';
            requestAnimationFrame(function () { panel.style.height = '0px'; });
            panel.addEventListener('transitionend', function onEnd() {
              panel.hidden = true;
              panel.removeEventListener('transitionend', onEnd);
            });
          } else {
            btn.setAttribute('aria-expanded', 'true');
            panel.hidden = false;
            panel.style.height = '0px';
            requestAnimationFrame(function () { panel.style.height = panel.scrollHeight + 'px'; });
            panel.addEventListener('transitionend', function onEnd() {
              panel.style.height = 'auto';
              panel.removeEventListener('transitionend', onEnd);
            });
          }
        });
      });
    });
  }

  /* -------------------------------------------------------------- galerie */
  function initGallery() {
    var gallery = document.querySelector('.ptc-gallery');
    if (!gallery) { return; }
    var mainEl = gallery.querySelector('.ptc-gallery__main .swiper');
    var thumbs = gallery.querySelectorAll('.ptc-gallery__thumbs button');
    var slideCount = mainEl ? mainEl.querySelectorAll('.swiper-slide').length : 0;
    var swiper = null;

    if (mainEl && typeof window.Swiper !== 'undefined' && slideCount > 0) {
      var config = {
        slidesPerView: 1,
        speed: reducedMotion.matches ? 200 : 500,
        a11y: {
          prevSlideMessage: 'Image précédente',
          nextSlideMessage: 'Image suivante'
        },
        on: {
          slideChange: function (s) {
            thumbs.forEach(function (t, i) {
              t.classList.toggle('is-active', i === s.activeIndex);
              t.setAttribute('aria-current', i === s.activeIndex ? 'true' : 'false');
            });
          }
        }
      };
      if (slideCount > 1) {
        config.navigation = { nextEl: '.ptc-gallery__next', prevEl: '.ptc-gallery__prev' };
      }
      swiper = new window.Swiper(mainEl, config);
      if (slideCount > 1) { scopedKeyboard(mainEl, swiper); }
      thumbs.forEach(function (t, i) {
        t.addEventListener('click', function () { swiper.slideTo(i); });
      });
    }

    /* Zoom au clic/clavier */
    if (mainEl) {
      mainEl.querySelectorAll('.swiper-slide').forEach(function (slide) {
        var img = slide.querySelector('img');
        if (!img) { return; }
        function toggleZoom() { slide.classList.toggle('is-zoomed'); }
        img.addEventListener('click', toggleZoom);
        img.setAttribute('tabindex', '0');
        img.setAttribute('role', 'button');
        img.setAttribute('aria-label', 'Agrandir l’image du produit');
        img.addEventListener('keydown', function (e) {
          if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggleZoom(); }
        });
      });
    }
  }

  /* -------------------------------------------------------------- quantité */
  function initQuantity() {
    document.querySelectorAll('.ptc-qty').forEach(function (qty) {
      var input = qty.querySelector('input[type="number"], input[name="quantity"]');
      var minus = qty.querySelector('[data-qty="minus"]');
      var plus = qty.querySelector('[data-qty="plus"]');
      if (!input) { return; }
      var min = parseInt(input.getAttribute('min') || '1', 10);
      var max = parseInt(input.getAttribute('max') || '9999', 10) || 9999;
      function step(delta) {
        var val = parseInt(input.value, 10);
        if (isNaN(val)) { val = min; }
        val = Math.min(max, Math.max(min, val + delta));
        input.value = String(val);
        input.dispatchEvent(new Event('change', { bubbles: true }));
      }
      if (minus) { minus.addEventListener('click', function () { step(-1); }); }
      if (plus) { plus.addEventListener('click', function () { step(1); }); }
      input.addEventListener('change', function () {
        var val = parseInt(input.value, 10);
        if (isNaN(val) || val < min) { input.value = String(min); }
        if (val > max) { input.value = String(max); }
      });
    });

    /* Anti double-soumission du bouton d'achat */
    document.querySelectorAll('form.ptc-cart-form').forEach(function (form) {
      form.addEventListener('submit', function () {
        var btn = form.querySelector('.ptc-btn--add');
        if (btn) {
          btn.classList.add('is-busy');
          window.setTimeout(function () { btn.classList.remove('is-busy'); }, 4000);
        }
      });
    });
  }

  /* -------------------------------------------------- barre d'achat mobile */
  function initStickyBuy() {
    var bar = document.querySelector('.ptc-stickybuy');
    var anchor = document.querySelector('.ptc-buy');
    if (!bar || !anchor || !('IntersectionObserver' in window)) { return; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        bar.classList.toggle('is-visible', !entry.isIntersecting && entry.boundingClientRect.top < 0);
      });
    }, { threshold: 0 });
    io.observe(anchor);
  }

  /* ------------------------------------------------------------ newsletter */
  function initNewsletter() {
    var form = document.querySelector('.ptc-newsletter form');
    if (!form) { return; }
    var input = form.querySelector('input[type="email"]');
    var error = document.querySelector('.ptc-newsletter__error');
    form.addEventListener('submit', function (e) {
      if (!input) { return; }
      var value = input.value.trim();
      var valid = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value);
      if (!valid) {
        e.preventDefault();
        if (error) {
          error.textContent = 'Veuillez saisir une adresse e-mail valide.';
          error.classList.add('is-visible');
        }
        input.setAttribute('aria-invalid', 'true');
        input.focus();
      } else {
        if (error) { error.classList.remove('is-visible'); }
        input.removeAttribute('aria-invalid');
      }
    });
  }

  /* ------------------------------------------------------------- démarrage */
  ready(function () {
    /* Empêche le glisser natif des images dans les carrousels */
    document.querySelectorAll('.swiper img').forEach(function (img) {
      img.setAttribute('draggable', 'false');
    });

    var inits = [
      initStickyHeader,
      function () {
        makeToggler({
          root: '.ptc-search-overlay',
          opener: '[data-ptc-open-search]',
          closer: '[data-ptc-close-search]',
          focusTarget: 'input[type="search"]'
        });
      },
      function () {
        makeToggler({
          root: '.ptc-drawer',
          opener: '[data-ptc-open-drawer]',
          closer: '[data-ptc-close-drawer], .ptc-drawer__scrim',
          focusTarget: '.ptc-drawer__close'
        });
      },
      initReveal,
      initHero,
      initSoaps,
      initAccordions,
      initGallery,
      initQuantity,
      initStickyBuy,
      initNewsletter
    ];
    inits.forEach(function (fn) {
      try { fn(); }
      catch (e) {
        if (window.console && console.warn) { console.warn('[ptc] init ignorée :', e); }
      }
    });

    document.querySelectorAll('[data-ptc-year]').forEach(function (year) {
      year.textContent = String(new Date().getFullYear());
    });
  });
})();
