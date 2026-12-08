(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  var header = document.getElementById('site-header');
  function onScroll() {
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 12);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* Mobile nav drawer — class-based (no HTML hidden attribute) */
  var toggle = document.getElementById('nav-toggle');
  var closeBtn = document.getElementById('nav-close');
  var drawer = document.getElementById('mobile-nav-drawer');
  var panel = document.getElementById('mobile-nav-panel') || document.getElementById('main-nav');
  var backdrop = document.getElementById('nav-backdrop');

  function isNavOpen() {
    return document.body.classList.contains('nav-open');
  }

  function setNavOpen(open) {
    open = !!open;
    document.body.classList.toggle('nav-open', open);
    if (toggle) {
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    }
    if (drawer) {
      drawer.classList.toggle('is-open', open);
      drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    }
    document.body.style.overflow = open ? 'hidden' : '';
  }

  if (toggle && drawer) {
    toggle.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      setNavOpen(!isNavOpen());
    });
  }
  if (closeBtn) {
    closeBtn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      setNavOpen(false);
    });
  }
  if (backdrop) {
    backdrop.addEventListener('click', function () { setNavOpen(false); });
  }
  if (panel) {
    panel.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () { setNavOpen(false); });
    });
  }
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') setNavOpen(false);
  });

  /* Hero video: respect reduced motion */
  var heroVideo = document.querySelector('.hero__video');
  if (heroVideo) {
    if (reduceMotion) {
      heroVideo.pause();
      heroVideo.removeAttribute('autoplay');
      heroVideo.style.display = 'none';
    } else {
      var playPromise = heroVideo.play();
      if (playPromise && typeof playPromise.catch === 'function') {
        playPromise.catch(function () { /* autoplay blocked */ });
      }
    }
  }

  /* FAQ accordion */
  document.querySelectorAll('[data-accordion]').forEach(function (list) {
    list.querySelectorAll('.faq-trigger').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var expanded = btn.getAttribute('aria-expanded') === 'true';
        var panelId = btn.getAttribute('aria-controls');
        var faqPanel = panelId ? document.getElementById(panelId) : null;
        list.querySelectorAll('.faq-trigger').forEach(function (other) {
          if (other !== btn) {
            other.setAttribute('aria-expanded', 'false');
            var oid = other.getAttribute('aria-controls');
            var op = oid ? document.getElementById(oid) : null;
            if (op) op.hidden = true;
          }
        });
        btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        if (faqPanel) faqPanel.hidden = expanded;
      });
    });
  });

  /* Scroll reveal */
  if (!reduceMotion && 'IntersectionObserver' in window) {
    var reveals = document.querySelectorAll('[data-reveal]');
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    reveals.forEach(function (el) { io.observe(el); });
  } else {
    document.querySelectorAll('[data-reveal]').forEach(function (el) {
      el.classList.add('is-visible');
    });
  }

  if (/book-consultation(\.php)?\/?$/i.test(window.location.pathname)) {
    document.body.classList.add('on-booking-page', 'has-sticky-cta');
  } else if (window.matchMedia('(max-width: 720px)').matches) {
    document.body.classList.add('has-sticky-cta');
  }

  document.querySelectorAll('input, textarea, select').forEach(function (el) {
    el.addEventListener('focus', function () {
      document.body.classList.add('on-form-focus');
    });
    el.addEventListener('blur', function () {
      setTimeout(function () {
        if (!document.activeElement || !/INPUT|TEXTAREA|SELECT/.test(document.activeElement.tagName)) {
          document.body.classList.remove('on-form-focus');
        }
      }, 100);
    });
  });
})();
