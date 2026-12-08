(function () {
  'use strict';

  var viewport = document.getElementById('reels-viewport');
  var track = document.getElementById('reels-track');
  if (!viewport || !track) return;

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var cards = Array.prototype.slice.call(track.querySelectorAll('.reel-card'));
  var prevBtn = document.getElementById('reels-prev');
  var nextBtn = document.getElementById('reels-next');
  var dotsWrap = document.getElementById('reels-dots');
  var autoTimer = null;
  var paused = false;

  function cardStep() {
    var card = cards[0];
    if (!card) return 280;
    var styles = window.getComputedStyle(track);
    var gap = parseFloat(styles.columnGap || styles.gap || '16') || 16;
    return card.getBoundingClientRect().width + gap;
  }

  function maxScroll() {
    return Math.max(0, viewport.scrollWidth - viewport.clientWidth - 4);
  }

  function scrollByCards(dir) {
    var step = cardStep();
    var next = viewport.scrollLeft + dir * step;
    if (next > maxScroll() - 8) {
      viewport.scrollTo({ left: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
      return;
    }
    if (next < 0) {
      viewport.scrollTo({ left: maxScroll(), behavior: reduceMotion ? 'auto' : 'smooth' });
      return;
    }
    viewport.scrollBy({ left: dir * step, behavior: reduceMotion ? 'auto' : 'smooth' });
  }

  if (prevBtn) prevBtn.addEventListener('click', function () { scrollByCards(-1); restartAuto(); });
  if (nextBtn) nextBtn.addEventListener('click', function () { scrollByCards(1); restartAuto(); });

  if (dotsWrap && cards.length) {
    cards.forEach(function (_, i) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'reels-dot';
      b.setAttribute('aria-label', 'Go to reel ' + (i + 1));
      b.addEventListener('click', function () {
        viewport.scrollTo({ left: cards[i].offsetLeft - 8, behavior: reduceMotion ? 'auto' : 'smooth' });
        restartAuto();
      });
      dotsWrap.appendChild(b);
    });
  }

  function updateDots() {
    if (!dotsWrap) return;
    var step = cardStep() || 1;
    var idx = Math.round(viewport.scrollLeft / step);
    dotsWrap.querySelectorAll('.reels-dot').forEach(function (d, i) {
      d.classList.toggle('is-active', i === idx);
    });
  }
  viewport.addEventListener('scroll', updateDots, { passive: true });
  updateDots();

  function startAuto() {
    stopAuto();
    if (reduceMotion || cards.length < 2) return;
    autoTimer = window.setInterval(function () {
      if (!paused) scrollByCards(1);
    }, 3800);
  }
  function stopAuto() {
    if (autoTimer) {
      clearInterval(autoTimer);
      autoTimer = null;
    }
  }
  function restartAuto() {
    stopAuto();
    startAuto();
  }

  viewport.addEventListener('mouseenter', function () { paused = true; });
  viewport.addEventListener('mouseleave', function () { paused = false; });
  viewport.addEventListener('touchstart', function () { paused = true; }, { passive: true });
  viewport.addEventListener('touchend', function () {
    window.setTimeout(function () { paused = false; }, 2500);
  }, { passive: true });

  // Pause auto-slide when tab hidden
  document.addEventListener('visibilitychange', function () {
    paused = document.hidden;
  });

  startAuto();

  function ensureSrc(video) {
    if (!video.getAttribute('src')) {
      var src = video.getAttribute('data-src');
      if (src) {
        video.src = src;
        video.load();
      }
    }
  }

  function playVideo(video) {
    if (reduceMotion) return;
    ensureSrc(video);
    var p = video.play();
    if (p && typeof p.catch === 'function') p.catch(function () {});
  }

  function pauseVideo(video) {
    if (!video.paused) video.pause();
  }

  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        var video = entry.target.querySelector('.reel-video');
        if (!video) return;
        if (entry.isIntersecting && entry.intersectionRatio >= 0.45) {
          playVideo(video);
          entry.target.classList.add('is-active');
        } else {
          pauseVideo(video);
          entry.target.classList.remove('is-active');
        }
      });
    }, { root: null, threshold: [0.35, 0.55, 0.75] });
    cards.forEach(function (card) { io.observe(card); });
  }

  track.addEventListener('click', function (e) {
    var btn = e.target.closest('.reel-sound');
    var card = e.target.closest('.reel-card');
    if (!card) return;
    var video = card.querySelector('.reel-video');
    if (!video) return;

    if (btn) {
      var muted = !video.muted;
      video.muted = muted;
      btn.setAttribute('aria-pressed', muted ? 'false' : 'true');
      var mutedIcon = btn.querySelector('.reel-sound__muted');
      var onIcon = btn.querySelector('.reel-sound__on');
      if (mutedIcon) mutedIcon.hidden = !muted;
      if (onIcon) onIcon.hidden = muted;
      if (!muted) playVideo(video);
      return;
    }

    if (e.target.closest('.reel-frame')) {
      ensureSrc(video);
      if (video.paused) playVideo(video);
    }
  });
})();
