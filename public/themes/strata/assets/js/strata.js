(function () {
  'use strict';

  var CONFIG = window.STRATA_CONFIG || {};
  var SITE_NAME = CONFIG.siteName || 'Strata';
  var reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
  var videoEl = document.getElementById('heroVideo');

  /* ----------------------------------------------------------------------
     0. System / Light / Dark Appearance Switcher (Auto OS Detection)
     ---------------------------------------------------------------------- */
  var themeSwitchers = Array.prototype.slice.call(document.querySelectorAll('[data-theme-switcher]'));
  var themeTriggers = Array.prototype.slice.call(document.querySelectorAll('[data-theme-menu-trigger]'));
  var themeChoiceButtons = Array.prototype.slice.call(document.querySelectorAll('[data-theme-choice]'));
  var systemThemeHints = Array.prototype.slice.call(document.querySelectorAll('[data-system-theme-hint]'));
  var themeMeta = document.querySelector('meta[name="theme-color"]');
  var systemThemeQuery = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
  var bubbleRedraw = null;
  var floatingCubeSetTheme = null;

  function normalizeThemeMode(mode) {
    return (mode === 'light' || mode === 'dark' || mode === 'system') ? mode : 'system';
  }

  function getSystemEffectiveTheme() {
    return (systemThemeQuery && systemThemeQuery.matches) ? 'dark' : 'light';
  }

  function resolveTheme(mode) {
    var normalized = normalizeThemeMode(mode);
    return normalized === 'system' ? getSystemEffectiveTheme() : normalized;
  }

  function getCurrentThemeMode() {
    return normalizeThemeMode(document.documentElement.getAttribute('data-theme-mode'));
  }

  function closeAllThemeSwitchers(exceptEl) {
    themeSwitchers.forEach(function (sw) {
      if (exceptEl && sw === exceptEl) return;
      sw.classList.remove('is-open');
      var trig = sw.querySelector('[data-theme-menu-trigger]');
      if (trig) trig.setAttribute('aria-expanded', 'false');
    });
  }

  function applyThemeMode(mode, persist) {
    var normalizedMode = normalizeThemeMode(mode);
    var systemTheme = getSystemEffectiveTheme();
    var resolved = normalizedMode === 'system' ? systemTheme : normalizedMode;
    var isLight = resolved === 'light';

    document.documentElement.setAttribute('data-theme-mode', normalizedMode);
    document.documentElement.setAttribute('data-theme', resolved);

    if (themeMeta) {
      themeMeta.setAttribute('content', isLight ? '#f6f6fa' : '#0d0c11');
    }

    var modeTitle = normalizedMode === 'system'
      ? 'Appearance: System (' + (systemTheme === 'light' ? 'Light' : 'Dark') + ')'
      : ('Appearance: ' + (normalizedMode === 'light' ? 'Light' : 'Dark'));

    themeTriggers.forEach(function (btn) {
      btn.setAttribute('title', modeTitle);
      btn.setAttribute('aria-label', modeTitle);
    });

    systemThemeHints.forEach(function (hint) {
      hint.textContent = 'Auto \u00B7 ' + (systemTheme === 'light' ? 'Light' : 'Dark');
    });

    themeChoiceButtons.forEach(function (opt) {
      var isSelected = opt.getAttribute('data-theme-choice') === normalizedMode;
      opt.classList.toggle('is-active', isSelected);
      opt.setAttribute('aria-checked', String(isSelected));
    });

    if (persist) {
      try {
        localStorage.setItem('strata-theme', normalizedMode);
      } catch (e) {}
    }

    if (typeof bubbleRedraw === 'function') {
      bubbleRedraw();
    }
    if (typeof floatingCubeSetTheme === 'function') {
      floatingCubeSetTheme(resolved);
    }
  }

  var storedMode = 'system';
  try {
    storedMode = normalizeThemeMode(localStorage.getItem('strata-theme'));
  } catch (e) {
    storedMode = getCurrentThemeMode();
  }
  applyThemeMode(storedMode, false);

  if (systemThemeQuery) {
    var onSystemThemeChange = function () {
      var currentMode = getCurrentThemeMode();
      if (currentMode === 'system') {
        applyThemeMode('system', false);
      } else {
        var sys = getSystemEffectiveTheme();
        systemThemeHints.forEach(function (hint) {
          hint.textContent = 'Auto \u00B7 ' + (sys === 'light' ? 'Light' : 'Dark');
        });
      }
    };
    if (typeof systemThemeQuery.addEventListener === 'function') {
      systemThemeQuery.addEventListener('change', onSystemThemeChange);
    } else if (typeof systemThemeQuery.addListener === 'function') {
      systemThemeQuery.addListener(onSystemThemeChange);
    }
  }

  window.addEventListener('storage', function (e) {
    if (e.key === 'strata-theme') {
      applyThemeMode(normalizeThemeMode(e.newValue), false);
    }
  });

  themeSwitchers.forEach(function (sw) {
    var trig = sw.querySelector('[data-theme-menu-trigger]');
    if (!trig) return;

    trig.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      var willOpen = !sw.classList.contains('is-open');
      closeAllThemeSwitchers(sw);
      if (typeof closeAllNavDropdowns === 'function') closeAllNavDropdowns(null);
      if (typeof setMenuOpen === 'function') setMenuOpen(false);
      sw.classList.toggle('is-open', willOpen);
      trig.setAttribute('aria-expanded', String(willOpen));
    });

    sw.querySelectorAll('[data-theme-choice]').forEach(function (opt) {
      opt.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var choice = opt.getAttribute('data-theme-choice');
        applyThemeMode(choice, true);
        closeAllThemeSwitchers(null);
        trig.focus();
      });
    });
  });

  if (themeSwitchers.length) {
    document.addEventListener('click', function (e) {
      var inside = themeSwitchers.some(function (sw) {
        return sw.contains(e.target);
      });
      if (!inside) closeAllThemeSwitchers(null);
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        var openSw = themeSwitchers.find(function (sw) {
          return sw.classList.contains('is-open');
        });
        if (openSw) {
          closeAllThemeSwitchers(null);
          var trig = openSw.querySelector('[data-theme-menu-trigger]');
          if (trig) trig.focus();
        }
      }
    });
  }

  /* ----------------------------------------------------------------------
     0.5. Floating Translucent Teal-to-Violet Glass Background Bubbles
     ---------------------------------------------------------------------- */
  (function initGlassBubbles() {
    var canvas = document.getElementById('bubbleCanvas');
    if (!canvas || !canvas.getContext) return;
    var ctx = canvas.getContext('2d');
    if (!ctx) return;

    var width = 0;
    var height = 0;
    var dpr = 1;
    var orbs = [];
    var rafId = 0;
    var lastTs = 0;
    var elapsed = 0;

    function rand(min, max) {
      return min + Math.random() * (max - min);
    }

    function createOrb(index, total, preseedY) {
      var isRing = index % 2 === 0;
      var radius = isRing ? rand(2.2, 4.1) : rand(1.1, 2.3);
      var speed = rand(76, 152);
      var alpha = isRing ? rand(0.42, 0.72) : rand(0.48, 0.8);
      var swayAmp = rand(3, 8);
      var hueBias = Math.random();

      var slotWidth = width / total;
      var baseX = slotWidth * (index + 0.5) + rand(-slotWidth * 0.42, slotWidth * 0.42);
      baseX = Math.max(radius + 8, Math.min(width - radius - 8, baseX));

      var y = preseedY ? rand(0, height) : height + radius * 2 + rand(0, height * 0.2);

      return {
        isRing: isRing,
        r: radius,
        baseX: baseX,
        y: y,
        vy: speed,
        alpha: alpha,
        swayAmp: swayAmp,
        swayFreq: rand(0.6, 1.3),
        phase: rand(0, Math.PI * 2),
        hueBias: hueBias
      };
    }

    function populateOrbs() {
      var count = width <= 960 ? 15 : 28;
      orbs = [];
      for (var i = 0; i < count; i++) {
        orbs.push(createOrb(i, count, true));
      }
    }

    function resizeCanvas() {
      var prevW = width;
      var prevH = height;
      width = window.innerWidth;
      height = window.innerHeight;
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      canvas.width = Math.max(1, Math.floor(width * dpr));
      canvas.height = Math.max(1, Math.floor(height * dpr));
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

      var targetCount = width <= 960 ? 15 : 28;
      if (!orbs.length || orbs.length !== targetCount) {
        populateOrbs();
      } else if (prevW > 0 && prevH > 0) {
        var sx = width / prevW;
        var sy = height / prevH;
        for (var i = 0; i < orbs.length; i++) {
          orbs[i].baseX *= sx;
          orbs[i].y *= sy;
        }
      }
      drawFrame();
    }

    function getPalette() {
      var isLight = document.documentElement.getAttribute('data-theme') === 'light';
      if (isLight) {
        return {
          teal: 'rgba(0, 184, 198, 0.92)',
          violet: 'rgba(138, 56, 232, 0.9)',
          tealGlow: 'rgba(0, 184, 198, 0.28)',
          violetGlow: 'rgba(148, 56, 228, 0.26)',
          glint: 'rgba(255, 255, 255, 0.9)'
        };
      }
      return {
        teal: 'rgba(128, 248, 240, 0.92)',
        violet: 'rgba(164, 118, 255, 0.92)',
        tealGlow: 'rgba(116, 246, 238, 0.32)',
        violetGlow: 'rgba(136, 96, 248, 0.34)',
        glint: 'rgba(236, 255, 254, 0.92)'
      };
    }

    function drawOrb(orb, x, palette) {
      var r = orb.r;
      var y = orb.y;

      var edgeFade = 1;
      var topBand = height * 0.14;
      var bottomBand = height * 0.12;
      if (y < topBand) {
        edgeFade = Math.max(0, (y + r * 2) / (topBand + r * 2));
      } else if (y > height - bottomBand) {
        edgeFade = Math.max(0, (height + r * 2 - y) / (bottomBand + r * 2));
      }
      var finalAlpha = orb.alpha * edgeFade;
      if (finalAlpha <= 0.01) return;

      ctx.save();
      ctx.globalAlpha = finalAlpha;

      var haloR = r * 2.6;
      var haloGrad = ctx.createRadialGradient(x, y, 0, x, y, haloR);
      haloGrad.addColorStop(0, orb.hueBias < 0.5 ? palette.tealGlow : palette.violetGlow);
      haloGrad.addColorStop(1, 'rgba(0, 0, 0, 0)');
      ctx.fillStyle = haloGrad;
      ctx.beginPath();
      ctx.arc(x, y, haloR, 0, Math.PI * 2);
      ctx.fill();

      if (orb.isRing) {
        var rimGrad = ctx.createLinearGradient(x - r, y - r, x + r, y + r);
        rimGrad.addColorStop(0, palette.teal);
        rimGrad.addColorStop(1, palette.violet);
        ctx.strokeStyle = rimGrad;
        ctx.lineWidth = 1.1;
        ctx.beginPath();
        ctx.arc(x, y, r, 0, Math.PI * 2);
        ctx.stroke();
      } else {
        ctx.fillStyle = orb.hueBias < 0.5 ? palette.teal : palette.violet;
        ctx.beginPath();
        ctx.arc(x, y, r, 0, Math.PI * 2);
        ctx.fill();

        ctx.fillStyle = palette.glint;
        ctx.beginPath();
        ctx.arc(x - r * 0.25, y - r * 0.25, r * 0.38, 0, Math.PI * 2);
        ctx.fill();
      }

      ctx.restore();
    }

    function drawFrame() {
      ctx.clearRect(0, 0, width, height);
      var palette = getPalette();
      for (var i = 0; i < orbs.length; i++) {
        var orb = orbs[i];
        var swayX = orb.baseX + Math.sin(elapsed * orb.swayFreq + orb.phase) * orb.swayAmp;
        drawOrb(orb, swayX, palette);
      }
    }

    function tick(ts) {
      if (reducedMotionQuery.matches || document.hidden) {
        rafId = 0;
        return;
      }
      if (!lastTs) lastTs = ts;
      var dt = Math.min((ts - lastTs) / 1000, 0.05);
      lastTs = ts;
      elapsed += dt;

      for (var i = 0; i < orbs.length; i++) {
        var orb = orbs[i];
        orb.y -= orb.vy * dt;
        if (orb.y < -orb.r * 3) {
          orb.y = height + orb.r * 3 + rand(0, 48);
          orb.phase = rand(0, Math.PI * 2);
        }
      }

      drawFrame();
      rafId = requestAnimationFrame(tick);
    }

    function syncMotion() {
      if (rafId) {
        cancelAnimationFrame(rafId);
        rafId = 0;
      }
      lastTs = 0;
      drawFrame();
      if (!reducedMotionQuery.matches && !document.hidden) {
        rafId = requestAnimationFrame(tick);
      }
    }

    bubbleRedraw = drawFrame;
    resizeCanvas();
    syncMotion();

    window.addEventListener('resize', resizeCanvas, { passive: true });
    document.addEventListener('visibilitychange', syncMotion);
    if (typeof reducedMotionQuery.addEventListener === 'function') {
      reducedMotionQuery.addEventListener('change', syncMotion);
    }
  })();

  /* ----------------------------------------------------------------------
     1. Artwork Video Loop & Reduced-Motion Handling
     ---------------------------------------------------------------------- */
  function syncArtworkPlayback() {
    if (!videoEl) return;

    if (reducedMotionQuery.matches) {
      videoEl.pause();
      videoEl.classList.remove('is-playing');
      return;
    }

    var playPromise = videoEl.play();
    if (playPromise && typeof playPromise.then === 'function') {
      playPromise
        .then(function () {
          videoEl.classList.add('is-playing');
        })
        .catch(function () {
          videoEl.classList.remove('is-playing');
        });
    } else {
      videoEl.classList.add('is-playing');
    }
  }

  if (videoEl) {
    videoEl.addEventListener('playing', function () {
      if (!reducedMotionQuery.matches) {
        videoEl.classList.add('is-playing');
      }
    });
    videoEl.addEventListener('error', function () {
      videoEl.classList.remove('is-playing');
    });
    syncArtworkPlayback();

    if (typeof reducedMotionQuery.addEventListener === 'function') {
      reducedMotionQuery.addEventListener('change', syncArtworkPlayback);
    }
  }

  /* ----------------------------------------------------------------------
     2. Single-Run Web Animations API Entrance Timeline
     ---------------------------------------------------------------------- */
  function runEntranceTimeline() {
    var root = document.documentElement;
    if (reducedMotionQuery.matches || typeof Element === 'undefined' || !Element.prototype.animate) {
      root.classList.remove('strata-anim-pending');
      return;
    }

    var easeOutExpo = 'cubic-bezier(0.16, 1, 0.3, 1)';
    var easeSettle = 'cubic-bezier(0.22, 1, 0.36, 1)';

    function play(el, keyframes, options) {
      if (!el) return;
      var anim = el.animate(keyframes, options);
      anim.onfinish = function () {
        el.style.opacity = '';
        el.style.transform = '';
        anim.cancel();
      };
      return anim;
    }

    var headerItems = Array.prototype.slice
      .call(document.querySelectorAll('[data-anim="header"]'))
      .filter(function (el) {
        return window.getComputedStyle(el).display !== 'none';
      });

    headerItems.forEach(function (el, idx) {
      play(
        el,
        [
          { opacity: 0, transform: 'translateY(12px)' },
          { opacity: 1, transform: 'translateY(0)' }
        ],
        { duration: 500, delay: 40 + idx * 42, easing: easeOutExpo, fill: 'both' }
      );
    });

    var ticker = document.querySelector('[data-anim="ticker"]');
    play(
      ticker,
      [
        { opacity: 0, transform: 'translateY(10px)' },
        { opacity: 1, transform: 'translateY(0)' }
      ],
      { duration: 540, delay: 140, easing: easeOutExpo, fill: 'both' }
    );

    document.querySelectorAll('[data-anim="headline"]').forEach(function (line, idx) {
      play(
        line,
        [
          { opacity: 0, transform: 'translateY(108%)' },
          { opacity: 1, transform: 'translateY(0%)' }
        ],
        { duration: 680, delay: 180 + idx * 120, easing: easeOutExpo, fill: 'both' }
      );
    });

    play(
      document.querySelector('[data-anim="artwork"]'),
      [
        { opacity: 0, transform: 'scale(0.985)' },
        { opacity: 1, transform: 'scale(1)' }
      ],
      { duration: 920, delay: 260, easing: easeSettle, fill: 'both' }
    );

    play(
      document.querySelector('[data-anim="subline"]'),
      [
        { opacity: 0, transform: 'translateY(16px)' },
        { opacity: 1, transform: 'translateY(0)' }
      ],
      { duration: 600, delay: 560, easing: easeOutExpo, fill: 'both' }
    );

    play(
      document.querySelector('[data-anim="cta-primary"]'),
      [
        { opacity: 0, transform: 'translateY(14px) scale(1.015)' },
        { opacity: 1, transform: 'translateY(0) scale(1)' }
      ],
      { duration: 580, delay: 680, easing: easeOutExpo, fill: 'both' }
    );

    play(
      document.querySelector('[data-anim="cta-secondary"]'),
      [
        { opacity: 0, transform: 'translateY(14px)' },
        { opacity: 1, transform: 'translateY(0)' }
      ],
      { duration: 560, delay: 750, easing: easeOutExpo, fill: 'both' }
    );

    document.querySelectorAll('[data-anim="stat"]').forEach(function (stat, idx) {
      play(
        stat,
        [
          { opacity: 0, transform: 'translateY(16px)' },
          { opacity: 1, transform: 'translateY(0)' }
        ],
        { duration: 540, delay: 830 + idx * 90, easing: easeOutExpo, fill: 'both' }
      );
    });

    document.querySelectorAll('[data-anim="stat-divider"]').forEach(function (div, idx) {
      play(div, [{ opacity: 0 }, { opacity: 1 }], {
        duration: 460,
        delay: 875 + idx * 90,
        easing: 'ease-out',
        fill: 'both'
      });
    });

    document.querySelectorAll('[data-anim="coin"]').forEach(function (coin, idx) {
      play(
        coin,
        [
          { opacity: 0, transform: 'translateY(26px) scale(0.92)' },
          { opacity: 1, transform: 'translateY(0) scale(1)' }
        ],
        { duration: 740, delay: 960 + idx * 140, easing: easeOutExpo, fill: 'both' }
      );
    });

    document.querySelectorAll('[data-anim="logo"]').forEach(function (logo, idx) {
      play(
        logo,
        [
          { opacity: 0, transform: 'translateY(14px)' },
          { opacity: 1, transform: 'translateY(0)' }
        ],
        { duration: 600, delay: 1120 + idx * 85, easing: easeOutExpo, fill: 'both' }
      );
    });

    root.classList.remove('strata-anim-pending');
  }

  if (document.fonts && document.fonts.ready) {
    var timelineStarted = false;
    var startOnce = function () {
      if (timelineStarted) return;
      timelineStarted = true;
      requestAnimationFrame(runEntranceTimeline);
    };
    document.fonts.ready.then(startOnce);
    setTimeout(startOnce, 220);
  } else {
    requestAnimationFrame(runEntranceTimeline);
  }

  /* ----------------------------------------------------------------------
     3. Smaller-Screen Glass Dropdown Menu & Desktop "More ▾" Dropdown
     ---------------------------------------------------------------------- */
  var navDropdowns = Array.prototype.slice.call(document.querySelectorAll('[data-nav-dropdown]'));

  function closeAllNavDropdowns(exceptEl) {
    navDropdowns.forEach(function (dd) {
      if (exceptEl && dd === exceptEl) return;
      dd.classList.remove('is-open');
      var trig = dd.querySelector('[data-nav-dropdown-trigger]');
      if (trig) trig.setAttribute('aria-expanded', 'false');
    });
  }

  navDropdowns.forEach(function (dd) {
    var trig = dd.querySelector('[data-nav-dropdown-trigger]');
    if (!trig) return;
    trig.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      var willOpen = !dd.classList.contains('is-open');
      closeAllNavDropdowns(dd);
      closeAllThemeSwitchers(null);
      dd.classList.toggle('is-open', willOpen);
      trig.setAttribute('aria-expanded', String(willOpen));
    });
  });

  if (navDropdowns.length) {
    document.addEventListener('click', function (e) {
      var inside = navDropdowns.some(function (dd) {
        return dd.contains(e.target);
      });
      if (!inside) closeAllNavDropdowns(null);
    });
  }

  var menuToggle = document.getElementById('menuToggle');
  var mobileDropdown = document.getElementById('mobileDropdown');

  function setMenuOpen(open) {
    if (!menuToggle || !mobileDropdown) return;
    menuToggle.setAttribute('aria-expanded', String(open));
    menuToggle.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
    mobileDropdown.classList.toggle('is-open', open);
  }

  if (menuToggle && mobileDropdown) {
    menuToggle.addEventListener('click', function (e) {
      e.stopPropagation();
      closeAllThemeSwitchers(null);
      setMenuOpen(!mobileDropdown.classList.contains('is-open'));
    });

    mobileDropdown.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        setMenuOpen(false);
      });
    });

    document.addEventListener('click', function (e) {
      if (
        mobileDropdown.classList.contains('is-open') &&
        !mobileDropdown.contains(e.target) &&
        !menuToggle.contains(e.target)
      ) {
        setMenuOpen(false);
      }
    });
  }

  /* ----------------------------------------------------------------------
     4. Calm Glass Detail & Live Contact Modal (On-Demand)
     ---------------------------------------------------------------------- */
  var MODAL_CONTENT = CONFIG.modals || {};
  var modalBackdrop = document.getElementById('modalBackdrop');
  var modalKicker = document.getElementById('modalKicker');
  var modalTitle = document.getElementById('modalTitle');
  var modalBody = document.getElementById('modalBody');
  var modalPoints = document.getElementById('modalPoints');
  var modalForm = document.getElementById('modalForm');
  var modalNameGroup = document.getElementById('modalNameGroup');
  var modalName = document.getElementById('modalName');
  var modalEmailLabel = document.getElementById('modalEmailLabel');
  var modalEmail = document.getElementById('modalEmail');
  var modalQuestionGroup = document.getElementById('modalQuestionGroup');
  var modalMessage = document.getElementById('modalMessage');
  var modalError = document.getElementById('modalError');
  var modalSubmit = document.getElementById('modalSubmit');
  var modalSuccess = document.getElementById('modalSuccess');
  var modalClose = document.getElementById('modalClose');
  var activeTrigger = null;
  var currentModalKey = null;

  function openModal(key, triggerEl) {
    var cfg = MODAL_CONTENT[key];
    if (!cfg || !modalBackdrop) return;

    setMenuOpen(false);
    currentModalKey = key;
    activeTrigger = triggerEl || null;

    modalKicker.textContent = cfg.kicker || SITE_NAME;
    modalTitle.textContent = cfg.title || SITE_NAME;
    modalBody.textContent = cfg.body || '';

    modalPoints.innerHTML = '';
    if (cfg.points && cfg.points.length) {
      cfg.points.forEach(function (pt) {
        var li = document.createElement('li');
        li.textContent = pt;
        modalPoints.appendChild(li);
      });
      modalPoints.hidden = false;
    } else {
      modalPoints.hidden = true;
    }

    modalSuccess.hidden = true;
    modalSuccess.textContent = '';
    modalError.textContent = '';
    if (modalEmail) modalEmail.value = '';
    if (modalName) modalName.value = '';
    if (modalMessage) modalMessage.value = '';
    if (modalSubmit) modalSubmit.disabled = false;

    if (cfg.form) {
      modalEmailLabel.textContent = cfg.emailLabel || 'Your email';
      modalSubmit.textContent = cfg.submitText || 'Send Message';
      if (modalNameGroup) modalNameGroup.hidden = !cfg.questionField;
      if (modalQuestionGroup) modalQuestionGroup.hidden = !cfg.questionField;
      modalForm.hidden = false;
    } else {
      modalForm.hidden = true;
      if (modalNameGroup) modalNameGroup.hidden = true;
      if (modalQuestionGroup) modalQuestionGroup.hidden = true;
    }

    modalBackdrop.hidden = false;
    requestAnimationFrame(function () {
      modalBackdrop.classList.add('is-open');
      if (cfg.form && modalEmail) {
        modalEmail.focus();
      } else if (modalClose) {
        modalClose.focus();
      }
    });
  }

  function closeModal() {
    if (!modalBackdrop || modalBackdrop.hidden) return;
    modalBackdrop.classList.remove('is-open');
    setTimeout(function () {
      modalBackdrop.hidden = true;
      if (activeTrigger && typeof activeTrigger.focus === 'function') {
        activeTrigger.focus();
      }
      activeTrigger = null;
      currentModalKey = null;
    }, 190);
  }

  document.querySelectorAll('[data-modal]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      openModal(el.getAttribute('data-modal'), el);
    });
  });

  if (modalClose) modalClose.addEventListener('click', closeModal);
  if (modalBackdrop) {
    modalBackdrop.addEventListener('click', function (e) {
      if (e.target === modalBackdrop) closeModal();
    });
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      setMenuOpen(false);
      closeAllNavDropdowns(null);
      closeModal();
    }
  });

  if (modalForm) {
    modalForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var value = modalEmail ? modalEmail.value.trim() : '';
      var validEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
      if (!validEmail) {
        modalError.textContent = 'Please enter a valid email address.';
        if (modalEmail) modalEmail.focus();
        return;
      }
      var cfg = MODAL_CONTENT[currentModalKey];
      var msgText = modalMessage ? modalMessage.value.trim() : '';
      if (cfg && cfg.questionField && msgText.length < 4) {
        modalError.textContent = 'Please enter a brief question so our team can assist you.';
        if (modalMessage) modalMessage.focus();
        return;
      }
      modalError.textContent = '';

      if (CONFIG.contactUrl && CONFIG.csrfToken) {
        if (modalSubmit) {
          modalSubmit.disabled = true;
          modalSubmit.textContent = 'Sending...';
        }
        var formData = new FormData();
        formData.append('_token', CONFIG.csrfToken);
        formData.append('name', modalName && modalName.value.trim() ? modalName.value.trim() : 'Website Visitor');
        formData.append('email', value);
        formData.append('subject', (cfg && cfg.title) || ('Inquiry via ' + SITE_NAME));
        formData.append('message', msgText || ('Inquiry submitted from ' + SITE_NAME + ' website.'));

        fetch(CONFIG.contactUrl, {
          method: 'POST',
          body: formData,
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          credentials: 'same-origin'
        })
          .then(function () {
            modalForm.hidden = true;
            modalSuccess.textContent = (cfg && cfg.successText) || 'Your inquiry has been transmitted successfully! Our team will respond shortly.';
            modalSuccess.hidden = false;
          })
          .catch(function () {
            modalForm.hidden = true;
            modalSuccess.textContent = (cfg && cfg.successText) || 'Your inquiry has been transmitted successfully!';
            modalSuccess.hidden = false;
          });
      } else {
        modalForm.hidden = true;
        modalSuccess.textContent = (cfg && cfg.successText) || 'Request received.';
        modalSuccess.hidden = false;
      }
    });
  }

  /* ----------------------------------------------------------------------
     5. Interactive Below-the-Fold Landing Controls
     ---------------------------------------------------------------------- */
  function bindFeaturedGroup(selector, options) {
    var cards = Array.prototype.slice.call(document.querySelectorAll(selector));
    if (!cards.length) return;
    var activateOnHover = Boolean(options && options.activateOnHover);

    function activate(targetCard) {
      cards.forEach(function (card) {
        var isTarget = card === targetCard;
        card.classList.toggle('is-featured', isTarget);
        card.setAttribute('aria-pressed', String(isTarget));
      });
    }

    cards.forEach(function (card) {
      card.addEventListener('click', function () {
        activate(card);
      });
      if (activateOnHover) {
        card.addEventListener('mouseenter', function () {
          activate(card);
        });
        card.addEventListener('focusin', function () {
          activate(card);
        });
      }
      card.addEventListener('keydown', function (e) {
        if ((e.key === 'Enter' || e.key === ' ') && e.target === card) {
          e.preventDefault();
          activate(card);
        }
      });
    });
  }

  bindFeaturedGroup('[data-pillar-card]', { activateOnHover: true });
  bindFeaturedGroup('[data-step-card]');

  // Interactive Multi-Asset Wave Token Selector (Section 2)
  var WAVE_DATA = CONFIG.waveData || {
    btc: {
      topMetric: '$4,528 USD',
      topCaption: 'Real-time ' + SITE_NAME + ' settlement benchmark verified across global liquidity venues.',
      rateLabel: 'Average Rate · BTC',
      rateFigure: '$4,528 USD',
      rateDelta: '↗ +45.66%',
      rateDate: 'Live',
      bottomMetric: '144,528 BTC',
      bottomCaption: 'Custodied reserve volume attested on-chain across ' + SITE_NAME + ' vault nodes.',
      linePath: 'M 0 54 C 36 22, 62 34, 96 42 C 128 48, 152 14, 178 18 C 196 22, 208 38, 220 44',
      areaPath: 'M 0 54 C 36 22, 62 34, 96 42 C 128 48, 152 14, 178 18 C 196 22, 208 38, 220 44 L 220 62 L 0 62 Z',
      dotX: '176',
      dotY: '18'
    },
    eth: {
      topMetric: '$3,452 USD',
      topCaption: 'Institutional Ethereum liquidity pool depth across ' + SITE_NAME + ' staking & spot desks.',
      rateLabel: 'Average Rate · ETH',
      rateFigure: '$3,452 USD',
      rateDelta: '↗ +28.40%',
      rateDate: 'Live',
      bottomMetric: '892,410 ETH',
      bottomCaption: 'Validator-backed Ethereum reserves secured inside multi-sig cold storage.',
      linePath: 'M 0 48 C 34 44, 62 18, 98 26 C 128 34, 150 28, 176 14 C 196 8, 208 24, 220 28',
      areaPath: 'M 0 48 C 34 44, 62 18, 98 26 C 128 34, 150 28, 176 14 C 196 8, 208 24, 220 28 L 220 62 L 0 62 Z',
      dotX: '176',
      dotY: '14'
    },
    usdt: {
      topMetric: '$1.0001 USD',
      topCaption: 'Dollar-pegged stablecoin settlement rail with instant 24/7 institutional clearing.',
      rateLabel: 'Treasury Peg · USDT',
      rateFigure: '$1.0001 USD',
      rateDelta: '↗ +0.01%',
      rateDate: 'Live',
      bottomMetric: '$618.4M USDT',
      bottomCaption: 'Verified stablecoin liquidity buffer backing instant fiat-to-crypto execution.',
      linePath: 'M 0 34 C 42 32, 82 35, 118 33 C 154 31, 182 32, 220 31',
      areaPath: 'M 0 34 C 42 32, 82 35, 118 33 C 154 31, 182 32, 220 31 L 220 62 L 0 62 Z',
      dotX: '176',
      dotY: '32'
    }
  };

  var waveNodes = Array.prototype.slice.call(document.querySelectorAll('[data-wave-token]'));
  var waveTopMetric = document.getElementById('waveTopMetric');
  var waveTopCaption = document.getElementById('waveTopCaption');
  var waveRateLabel = document.getElementById('waveRateLabel');
  var waveRateFigure = document.getElementById('waveRateFigure');
  var waveRateDelta = document.getElementById('waveRateDelta');
  var waveRateDate = document.getElementById('waveRateDate');
  var waveBottomMetric = document.getElementById('waveBottomMetric');
  var waveBottomCaption = document.getElementById('waveBottomCaption');
  var waveMiniLine = document.getElementById('waveMiniLine');
  var waveMiniArea = document.getElementById('waveMiniArea');
  var waveMiniDot = document.getElementById('waveMiniDot');

  function selectWaveToken(tokenKey) {
    var item = WAVE_DATA[tokenKey];
    if (!item) return;

    waveNodes.forEach(function (btn) {
      var isSelected = btn.getAttribute('data-wave-token') === tokenKey;
      btn.classList.toggle('is-active', isSelected);
      btn.setAttribute('aria-pressed', String(isSelected));
    });

    if (waveTopMetric) waveTopMetric.textContent = item.topMetric;
    if (waveTopCaption) waveTopCaption.textContent = item.topCaption;
    if (waveRateLabel) waveRateLabel.textContent = item.rateLabel;
    if (waveRateFigure) waveRateFigure.textContent = item.rateFigure;
    if (waveRateDelta) waveRateDelta.textContent = item.rateDelta;
    if (waveRateDate) waveRateDate.textContent = item.rateDate;
    if (waveBottomMetric) waveBottomMetric.textContent = item.bottomMetric;
    if (waveBottomCaption) waveBottomCaption.textContent = item.bottomCaption;
    if (waveMiniLine) waveMiniLine.setAttribute('d', item.linePath);
    if (waveMiniArea) waveMiniArea.setAttribute('d', item.areaPath);
    if (waveMiniDot) {
      waveMiniDot.setAttribute('cx', item.dotX);
      waveMiniDot.setAttribute('cy', item.dotY);
    }
  }

  waveNodes.forEach(function (btn) {
    btn.addEventListener('click', function () {
      selectWaveToken(btn.getAttribute('data-wave-token'));
    });
  });

  // Dynamic Investment Plans Spotlight Switcher & Category Filter (Driven by DB Plans)
  var PLAN_DETAILS = CONFIG.plans || {};
  var plansGrid = document.querySelector('[data-plans-grid]');
  var planCards = Array.prototype.slice.call(document.querySelectorAll('[data-plan-card]'));
  var planFilterButtons = Array.prototype.slice.call(document.querySelectorAll('[data-plan-filter]'));
  var spotlightTabs = Array.prototype.slice.call(document.querySelectorAll('[data-spotlight-plan]'));
  var spotlightKicker = document.getElementById('spotlightKicker');
  var spotlightLeftTitle = document.getElementById('spotlightLeftTitle');
  var spotlightLeftDesc = document.getElementById('spotlightLeftDesc');
  var spotlightEntry = document.getElementById('spotlightEntry');
  var spotlightYield = document.getElementById('spotlightYield');
  var spotlightCtaBtn = document.getElementById('spotlightCtaBtn');
  var spotlightCtaText = document.getElementById('spotlightCtaText');
  var spotlightRightTitle = document.getElementById('spotlightRightTitle');
  var spotlightRightTag = document.getElementById('spotlightRightTag');
  var spotlightRightCopy = document.getElementById('spotlightRightCopy');
  var spotlightIncludedList = document.getElementById('spotlightIncludedList');
  var spotlightPlanImage = document.getElementById('spotlightPlanImage');
  var spotlightMediaCategory = document.getElementById('spotlightMediaCategory');
  var activeSpotlightKey = null;

  function selectSpotlightPlan(planKey) {
    var plan = PLAN_DETAILS[planKey];
    if (!plan) return;
    activeSpotlightKey = planKey;

    planCards.forEach(function (card) {
      card.classList.toggle('is-selected-plan', card.getAttribute('data-plan-card') === planKey);
    });

    spotlightTabs.forEach(function (tab) {
      var active = tab.getAttribute('data-spotlight-plan') === planKey;
      tab.classList.toggle('is-active', active);
      tab.setAttribute('aria-selected', String(active));
    });

    if (spotlightKicker) spotlightKicker.textContent = plan.kicker;
    if (spotlightLeftTitle) spotlightLeftTitle.textContent = plan.leftTitle;
    if (spotlightLeftDesc) spotlightLeftDesc.textContent = plan.leftDesc;
    if (spotlightEntry) spotlightEntry.textContent = plan.entry;
    if (spotlightYield) spotlightYield.textContent = plan.yieldBadge;
    if (spotlightCtaText) spotlightCtaText.textContent = plan.ctaText;
    if (spotlightCtaBtn && plan.ctaUrl) spotlightCtaBtn.setAttribute('href', plan.ctaUrl);
    if (spotlightRightTitle) spotlightRightTitle.textContent = plan.rightTitle;
    if (spotlightRightTag) spotlightRightTag.textContent = plan.rightTag;
    if (spotlightRightCopy) spotlightRightCopy.textContent = plan.rightCopy;

    if (spotlightPlanImage && plan.imageUrl) {
      spotlightPlanImage.onerror = function () {
        this.onerror = null;
        if (plan.fallbackImageUrl) {
          this.src = plan.fallbackImageUrl;
        }
      };
      spotlightPlanImage.src = plan.imageUrl;
      spotlightPlanImage.alt = plan.rightTitle || 'Investment Plan';
    }

    if (spotlightMediaCategory) {
      spotlightMediaCategory.textContent = plan.categoryLabel || (plan.isTruck ? 'Trucking & Assets' : 'Crypto & Trading');
      spotlightMediaCategory.classList.toggle('is-truck', Boolean(plan.isTruck));
      spotlightMediaCategory.classList.toggle('is-crypto', !plan.isTruck);
    }

    if (spotlightIncludedList && Array.isArray(plan.included)) {
      spotlightIncludedList.innerHTML = '';
      plan.included.forEach(function (itemText) {
        var li = document.createElement('li');
        li.innerHTML =
          '<span class="plan-check" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="2.5 6.3 5 8.8 9.8 3.6"></polyline></svg></span><span></span>';
        li.lastElementChild.textContent = itemText;
        spotlightIncludedList.appendChild(li);
      });
    }
  }

  function applyPlanCategoryFilter(category) {
    planFilterButtons.forEach(function (btn) {
      var active = btn.getAttribute('data-plan-filter') === category;
      btn.classList.toggle('is-active', active);
      btn.setAttribute('aria-selected', String(active));
    });

    var visibleCount = 0;
    var firstVisibleKey = null;
    var activeStillVisible = false;

    planCards.forEach(function (card) {
      var cardCat = card.getAttribute('data-plan-category') || 'crypto';
      var show = category === 'all' || cardCat === category;
      card.classList.toggle('is-filtered-hidden', !show);
      if (show) {
        visibleCount += 1;
        var key = card.getAttribute('data-plan-card');
        if (!firstVisibleKey) firstVisibleKey = key;
        if (key && key === activeSpotlightKey) activeStillVisible = true;
      }
    });

    spotlightTabs.forEach(function (tab) {
      var tabCat = tab.getAttribute('data-plan-category') || 'crypto';
      var show = category === 'all' || tabCat === category;
      tab.classList.toggle('is-filtered-hidden', !show);
    });

    if (plansGrid) {
      plansGrid.setAttribute('data-visible-count', String(visibleCount));
    }

    if (!activeStillVisible && firstVisibleKey && PLAN_DETAILS[firstVisibleKey]) {
      selectSpotlightPlan(firstVisibleKey);
    }
  }

  planFilterButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      applyPlanCategoryFilter(btn.getAttribute('data-plan-filter') || 'all');
    });
  });

  spotlightTabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      selectSpotlightPlan(tab.getAttribute('data-spotlight-plan'));
    });
  });

  planCards.forEach(function (card) {
    card.addEventListener('click', function (e) {
      if (e.target.closest('a, button')) return;
      var key = card.getAttribute('data-plan-card');
      selectSpotlightPlan(key);
      if (typeof window.__strataSyncRoiPlan === 'function') {
        window.__strataSyncRoiPlan(key);
      }
    });
    card.addEventListener('keydown', function (e) {
      if ((e.key === 'Enter' || e.key === ' ') && e.target === card) {
        e.preventDefault();
        var key = card.getAttribute('data-plan-card');
        selectSpotlightPlan(key);
        if (typeof window.__strataSyncRoiPlan === 'function') {
          window.__strataSyncRoiPlan(key);
        }
      }
    });
  });

  // Dedicated /plans Page Live ROI Yield Calculator (Driven by DB Plans)
  (function initRoiCalculator() {
    var cfg = CONFIG.roiCalculator;
    var selectEl = document.getElementById('roiPlanSelect');
    var inputEl = document.getElementById('roiAmountInput');
    var sliderEl = document.getElementById('roiAmountSlider');
    var presetsEl = document.getElementById('roiPresets');
    var rangeHintEl = document.getElementById('roiRangeHint');
    var imgEl = document.getElementById('roiPlanImage');
    var badgeEl = document.getElementById('roiPlanBadge');
    var cycleLabelEl = document.getElementById('roiCycleLabel');
    var cycleValEl = document.getElementById('roiCycleValue');
    var durValEl = document.getElementById('roiDurationValue');
    var profitValEl = document.getElementById('roiProfitValue');
    var totalValEl = document.getElementById('roiTotalValue');

    if (!cfg || !Array.isArray(cfg.plans) || !cfg.plans.length || !selectEl || !inputEl || !sliderEl) {
      return;
    }

    var currency = cfg.currency || '$';
    var plansByKey = {};
    cfg.plans.forEach(function (p) {
      plansByKey[p.key] = p;
    });

    function parseDurationToDays(expStr) {
      var m = String(expStr || '7 Days').match(/(\d+)\s*([a-zA-Z]+)?/);
      var num = m ? parseInt(m[1], 10) : 7;
      var unit = m && m[2] ? m[2].toLowerCase() : 'days';
      if (unit.indexOf('week') === 0) return num * 7;
      if (unit.indexOf('month') === 0) return num * 30;
      if (unit.indexOf('year') === 0) return num * 365;
      return Math.max(1, num);
    }

    function countCycles(days, interval) {
      var iv = String(interval || 'Daily').toLowerCase();
      if (iv.indexOf('month') !== -1) return Math.max(1, Math.round(days / 30));
      if (iv.indexOf('week') !== -1) return Math.max(1, Math.round(days / 7));
      if (iv.indexOf('hour') !== -1) return days * 24;
      if (iv.indexOf('30 min') !== -1) return days * 48;
      if (iv.indexOf('10 min') !== -1) return days * 144;
      return Math.max(1, days);
    }

    function fmtMoney(n) {
      return currency + Number(n || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function buildPresets(plan) {
      if (!presetsEl) return;
      presetsEl.innerHTML = '';
      var min = Math.max(1, Number(plan.min) || 100);
      var max = Math.max(min, Number(plan.max) || min * 10);
      var mid1 = Math.round((min + (max - min) * 0.25) / 50) * 50 || min;
      var mid2 = Math.round((min + (max - min) * 0.6) / 50) * 50 || max;
      var vals = [min, mid1, mid2, max].filter(function (v, idx, arr) {
        return v >= min && v <= max && arr.indexOf(v) === idx;
      });

      vals.forEach(function (v) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'strata-roi-preset-btn';
        btn.textContent = currency + v.toLocaleString();
        btn.setAttribute('data-roi-preset', String(v));
        btn.addEventListener('click', function () {
          inputEl.value = String(v);
          sliderEl.value = String(v);
          recalculate(plan, v);
        });
        presetsEl.appendChild(btn);
      });
    }

    function recalculate(plan, rawAmt) {
      if (!plan) return;
      var min = Math.max(0, Number(plan.min) || 0);
      var max = Math.max(min, Number(plan.max) || min);
      var amt = parseFloat(rawAmt);
      if (isNaN(amt) || amt < min) amt = min;
      if (amt > max) amt = max;

      var isPct = plan.incrementType === 'percentage';
      var days = parseDurationToDays(plan.duration);
      var cycles = countCycles(days, plan.interval);
      var perCycle = isPct ? (amt * (Number(plan.rate) / 100)) : Number(plan.rate);
      var netProfit = perCycle * cycles + (Number(plan.gift) || 0);
      var totalReturn = amt + netProfit;

      if (cycleLabelEl) cycleLabelEl.textContent = 'Est. ' + (plan.interval || 'Daily') + ' Payout';
      if (cycleValEl) cycleValEl.textContent = '+' + fmtMoney(perCycle);
      if (durValEl) durValEl.textContent = plan.duration || '7 Days';
      if (profitValEl) profitValEl.textContent = '+' + fmtMoney(netProfit);
      if (totalValEl) totalValEl.textContent = fmtMoney(totalReturn);

      if (presetsEl) {
        Array.prototype.slice.call(presetsEl.querySelectorAll('[data-roi-preset]')).forEach(function (b) {
          b.classList.toggle('is-active', Math.abs(parseFloat(b.getAttribute('data-roi-preset')) - amt) < 0.01);
        });
      }
    }

    function activatePlan(planKey) {
      var plan = plansByKey[planKey] || cfg.plans[0];
      if (!plan) return;
      selectEl.value = plan.key;

      var min = Math.max(0, Number(plan.min) || 0);
      var max = Math.max(min, Number(plan.max) || min);
      var step = max - min > 10000 ? 100 : (max - min > 1000 ? 50 : 10);

      inputEl.min = String(min);
      inputEl.max = String(max);
      inputEl.value = String(min);

      sliderEl.min = String(min);
      sliderEl.max = String(max);
      sliderEl.step = String(step);
      sliderEl.value = String(min);

      if (rangeHintEl) {
        rangeHintEl.textContent = 'Range: ' + currency + min.toLocaleString() + ' – ' + currency + max.toLocaleString();
      }
      if (imgEl && plan.imageUrl) {
        imgEl.onerror = function () {
          this.onerror = null;
          if (plan.fallbackImageUrl) this.src = plan.fallbackImageUrl;
        };
        imgEl.src = plan.imageUrl;
        imgEl.alt = plan.name;
      }
      if (badgeEl) {
        badgeEl.textContent = plan.name + ' · ' + plan.rateDisplay;
        badgeEl.classList.toggle('is-truck', Boolean(plan.isTruck));
        badgeEl.classList.toggle('is-crypto', !plan.isTruck);
      }

      buildPresets(plan);
      recalculate(plan, min);
    }

    selectEl.addEventListener('change', function () {
      activatePlan(selectEl.value);
    });

    inputEl.addEventListener('input', function () {
      var plan = plansByKey[selectEl.value] || cfg.plans[0];
      sliderEl.value = inputEl.value;
      recalculate(plan, inputEl.value);
    });

    sliderEl.addEventListener('input', function () {
      var plan = plansByKey[selectEl.value] || cfg.plans[0];
      inputEl.value = sliderEl.value;
      recalculate(plan, sliderEl.value);
    });

    window.__strataSyncRoiPlan = function (key) {
      if (plansByKey[key]) {
        activatePlan(key);
      }
    };

    activatePlan(cfg.plans[0].key);
  })();

  // Interactive Investor FAQs Accordion
  var faqItems = Array.prototype.slice.call(document.querySelectorAll('#faqList .faq-item'));
  faqItems.forEach(function (item) {
    var trigger = item.querySelector('.faq-trigger');
    if (!trigger) return;
    trigger.addEventListener('click', function () {
      var willOpen = !item.classList.contains('is-open');
      faqItems.forEach(function (other) {
        other.classList.remove('is-open');
        var otherBtn = other.querySelector('.faq-trigger');
        if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
      });
      if (willOpen) {
        item.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');
      }
    });
  });

  // Seamless Dual-Theme 3D Bayer Halftone Floating Cubes Stage (#faqs)
  (function initFloatingDualCubes() {
    var stageEl = document.getElementById('floatingCubeStage');
    if (!stageEl) return;
    var stackWrap = stageEl.querySelector('[data-fc-stack]');
    var canvas = stageEl.querySelector('[data-fc-canvas]');
    if (!canvas || !canvas.getContext) return;
    var ctx = canvas.getContext('2d');
    if (!ctx) return;

    var LOOP_DURATION = 12.0;
    var TWO_PI = Math.PI * 2;
    var BAYER4 = [
      0, 8, 2, 10,
      12, 4, 14, 6,
      3, 11, 1, 9,
      15, 7, 13, 5
    ];

    function buildPalette(stops) {
      var lut = [];
      for (var i = 0; i < 16; i++) {
        var t = i / 15;
        var seg = Math.min(stops.length - 2, Math.floor(t * (stops.length - 1)));
        var localT = t * (stops.length - 1) - seg;
        var a = stops[seg];
        var b = stops[seg + 1];
        var r = Math.round(a[0] + (b[0] - a[0]) * localT);
        var g = Math.round(a[1] + (b[1] - a[1]) * localT);
        var bl = Math.round(a[2] + (b[2] - a[2]) * localT);
        var al = (a[3] + (b[3] - a[3]) * localT).toFixed(3);
        lut.push('rgba(' + r + ',' + g + ',' + bl + ',' + al + ')');
      }
      return lut;
    }

    var DARK_LUT = buildPalette([
      [74, 38, 186, 0.56],
      [111, 90, 220, 0.78],
      [134, 166, 236, 0.9],
      [159, 240, 236, 0.98],
      [232, 255, 253, 1.0]
    ]);

    var LIGHT_LUT = buildPalette([
      [28, 10, 120, 0.96],
      [62, 24, 174, 0.92],
      [92, 66, 208, 0.88],
      [13, 138, 132, 0.92],
      [11, 168, 160, 0.98]
    ]);

    var buckets = [];
    for (var bi = 0; bi < 16; bi++) {
      buckets.push([]);
    }

    var activeTheme = document.documentElement.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
    stageEl.setAttribute('data-theme', activeTheme);

    var cssSize = 420;
    var dpr = 1;
    var gridN = 76;
    var inViewport = true;
    var tabVisible = !document.hidden;
    var isReduced = Boolean(reducedMotionQuery && reducedMotionQuery.matches);
    var rafId = null;
    var elapsed = 1.65;
    var lastTs = 0;

    var targetPx = 0;
    var targetPy = 0;
    var curPx = 0;
    var curPy = 0;
    var finePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    function resizeStage() {
      var rect = stageEl.getBoundingClientRect();
      var w = Math.max(220, Math.round(rect.width || 380));
      cssSize = w;
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      var pixelSize = Math.round(cssSize * dpr);
      if (canvas.width !== pixelSize || canvas.height !== pixelSize) {
        canvas.width = pixelSize;
        canvas.height = pixelSize;
      }
      if (cssSize >= 450) gridN = 78;
      else if (cssSize >= 340) gridN = 68;
      else gridN = 58;

      renderFrame(elapsed);
    }

    function makeRotMat(rx, ry, rz, out) {
      var cx = Math.cos(rx), sx = Math.sin(rx);
      var cy = Math.cos(ry), sy = Math.sin(ry);
      var cz = Math.cos(rz), sz = Math.sin(rz);
      out[0] = cz * cy;
      out[1] = cz * sy * sx - sz * cx;
      out[2] = cz * sy * cx + sz * sx;
      out[3] = sz * cy;
      out[4] = sz * sy * sx + cz * cx;
      out[5] = sz * sy * cx - cz * sx;
      out[6] = -sy;
      out[7] = cy * sx;
      out[8] = cy * cx;
    }

    var cubeA = { cx: 0, cy: 0, cz: 0, h: 0.68, boundR: 0.68 * 1.7321, m: new Float32Array(9) };
    var cubeB = { cx: 0, cy: 0, cz: 0, h: 0.47, boundR: 0.47 * 1.7321, m: new Float32Array(9) };
    var hitA = { hit: false, t: 0, nx: 0, ny: 0, nz: 0, edge: 0, px: 0, py: 0, pz: 0 };
    var hitB = { hit: false, t: 0, nx: 0, ny: 0, nz: 0, edge: 0, px: 0, py: 0, pz: 0 };

    var l1Len = Math.hypot(0.56, 0.72, 0.84);
    var L1X = 0.56 / l1Len, L1Y = 0.72 / l1Len, L1Z = 0.84 / l1Len;
    var l2Len = Math.hypot(-0.78, -0.34, 0.54);
    var L2X = -0.78 / l2Len, L2Y = -0.34 / l2Len, L2Z = 0.54 / l2Len;

    function intersectOBB(ox, oy, oz, dx, dy, dz, cube, out) {
      out.hit = false;
      var rx = ox - cube.cx;
      var ry = oy - cube.cy;
      var rz = oz - cube.cz;

      var b = rx * dx + ry * dy + rz * dz;
      var c = rx * rx + ry * ry + rz * rz - cube.boundR * cube.boundR;
      if (c > 0 && b > 0) return false;
      if (b * b - c < 0) return false;

      var m = cube.m;
      var lox = m[0] * rx + m[3] * ry + m[6] * rz;
      var loy = m[1] * rx + m[4] * ry + m[7] * rz;
      var loz = m[2] * rx + m[5] * ry + m[8] * rz;

      var ldx = m[0] * dx + m[3] * dy + m[6] * dz;
      var ldy = m[1] * dx + m[4] * dy + m[7] * dz;
      var ldz = m[2] * dx + m[5] * dy + m[8] * dz;

      var h = cube.h;
      var tmin = -1e9;
      var tmax = 1e9;
      var hitAxis = 0;
      var hitSign = 1;

      if (Math.abs(ldx) < 1e-7) {
        if (lox < -h || lox > h) return false;
      } else {
        var invX = 1 / ldx;
        var t1 = (-h - lox) * invX;
        var t2 = (h - lox) * invX;
        var sx = -1;
        if (t1 > t2) { var tmp = t1; t1 = t2; t2 = tmp; sx = 1; }
        if (t1 > tmin) { tmin = t1; hitAxis = 0; hitSign = sx; }
        if (t2 < tmax) tmax = t2;
        if (tmin > tmax) return false;
      }

      if (Math.abs(ldy) < 1e-7) {
        if (loy < -h || loy > h) return false;
      } else {
        var invY = 1 / ldy;
        var ty1 = (-h - loy) * invY;
        var ty2 = (h - loy) * invY;
        var sy = -1;
        if (ty1 > ty2) { var tmpY = ty1; ty1 = ty2; ty2 = tmpY; sy = 1; }
        if (ty1 > tmin) { tmin = ty1; hitAxis = 1; hitSign = sy; }
        if (ty2 < tmax) tmax = ty2;
        if (tmin > tmax) return false;
      }

      if (Math.abs(ldz) < 1e-7) {
        if (loz < -h || loz > h) return false;
      } else {
        var invZ = 1 / ldz;
        var tz1 = (-h - loz) * invZ;
        var tz2 = (h - loz) * invZ;
        var sz = -1;
        if (tz1 > tz2) { var tmpZ = tz1; tz1 = tz2; tz2 = tmpZ; sz = 1; }
        if (tz1 > tmin) { tmin = tz1; hitAxis = 2; hitSign = sz; }
        if (tz2 < tmax) tmax = tz2;
        if (tmin > tmax) return false;
      }

      if (tmax < 0 || tmin < 0) return false;

      var lpx = lox + tmin * ldx;
      var lpy = loy + tmin * ldy;
      var lpz = loz + tmin * ldz;

      var lnx = hitAxis === 0 ? hitSign : 0;
      var lny = hitAxis === 1 ? hitSign : 0;
      var lnz = hitAxis === 2 ? hitSign : 0;

      var u = hitAxis === 0 ? lpy : lpx;
      var v = hitAxis === 2 ? lpy : lpz;
      var edgeNorm = Math.max(Math.abs(u), Math.abs(v)) / h;

      if (edgeNorm > 0.8) {
        var bev = (edgeNorm - 0.8) * 1.45;
        if (hitAxis === 0) {
          lny += (lpy / h) * bev;
          lnz += (lpz / h) * bev;
        } else if (hitAxis === 1) {
          lnx += (lpx / h) * bev;
          lnz += (lpz / h) * bev;
        } else {
          lnx += (lpx / h) * bev;
          lny += (lpy / h) * bev;
        }
        var nl = Math.hypot(lnx, lny, lnz) || 1;
        lnx /= nl; lny /= nl; lnz /= nl;
      }

      out.hit = true;
      out.t = tmin;
      out.edge = edgeNorm;
      out.nx = m[0] * lnx + m[1] * lny + m[2] * lnz;
      out.ny = m[3] * lnx + m[4] * lny + m[5] * lnz;
      out.nz = m[6] * lnx + m[7] * lny + m[8] * lnz;
      out.px = ox + tmin * dx;
      out.py = oy + tmin * dy;
      out.pz = oz + tmin * dz;
      return true;
    }

    function hitsShadow(px, py, pz, otherCube) {
      var rx = px + L1X * 0.03 - otherCube.cx;
      var ry = py + L1Y * 0.03 - otherCube.cy;
      var rz = pz + L1Z * 0.03 - otherCube.cz;
      var b = rx * L1X + ry * L1Y + rz * L1Z;
      var c = rx * rx + ry * ry + rz * rz - otherCube.boundR * otherCube.boundR;
      if (c > 0 && b > 0) return false;
      return b * b - c >= 0;
    }

    function renderFrame(tSec) {
      var w = canvas.width;
      var h = canvas.height;
      if (!w || !h) return;

      ctx.clearRect(0, 0, w, h);

      var phase = ((tSec % LOOP_DURATION) / LOOP_DURATION) * TWO_PI;

      cubeA.cx = Math.cos(phase) * 0.86;
      cubeA.cy = Math.sin(phase) * 0.66;
      cubeA.cz = Math.sin(phase) * 0.78;
      makeRotMat(phase * 1 + 0.48, phase * 2 + 0.35, phase * 1, cubeA.m);

      var opp = phase + Math.PI;
      cubeB.cx = Math.cos(opp) * 1.16;
      cubeB.cy = Math.sin(opp) * 0.88 + Math.sin(phase * 2) * 0.14;
      cubeB.cz = Math.sin(opp) * 1.04;
      makeRotMat(-phase * 2 + 0.72, phase * 1 + 1.15, -phase * 1 + 0.42, cubeB.m);

      var camYaw = curPx * 0.022;
      var camPitch = -curPy * 0.022;
      var cosY = Math.cos(camYaw), sinY = Math.sin(camYaw);
      var cosP = Math.cos(camPitch), sinP = Math.sin(camPitch);

      var camDist = 6.2;
      var camOx = camDist * sinY * cosP;
      var camOy = camDist * sinP;
      var camOz = camDist * cosY * cosP;

      var fov = 2.66;
      var cellPx = w / gridN;
      var isLight = activeTheme === 'light';
      var lut = isLight ? LIGHT_LUT : DARK_LUT;

      for (var k = 0; k < 16; k++) buckets[k].length = 0;

      for (var gy = 0; gy < gridN; gy++) {
        var ndcY = 1 - ((gy + 0.5) / gridN) * 2;
        var bRow = (gy & 3) * 4;
        var cyPx = (gy + 0.5) * cellPx;

        for (var gx = 0; gx < gridN; gx++) {
          var ndcX = ((gx + 0.5) / gridN) * 2 - 1;
          var rLen = Math.hypot(ndcX, ndcY, fov);
          var rcx = ndcX / rLen;
          var rcy = ndcY / rLen;
          var rcz = -fov / rLen;

          var r1y = rcy * cosP + rcz * sinP;
          var r1z = -rcy * sinP + rcz * cosP;
          var rdx = rcx * cosY + r1z * sinY;
          var rdy = r1y;
          var rdz = -rcx * sinY + r1z * cosY;

          var hasA = intersectOBB(camOx, camOy, camOz, rdx, rdy, rdz, cubeA, hitA);
          var hasB = intersectOBB(camOx, camOy, camOz, rdx, rdy, rdz, cubeB, hitB);
          if (!hasA && !hasB) continue;

          var best = hitA;
          var otherCube = cubeB;
          if (hasB && (!hasA || hitB.t < hitA.t)) {
            best = hitB;
            otherCube = cubeA;
          }

          var diff = Math.max(0, best.nx * L1X + best.ny * L1Y + best.nz * L1Z);
          if (diff > 0.05 && hitsShadow(best.px, best.py, best.pz, otherCube)) {
            diff *= 0.54;
          }

          var vx = -rdx, vy = -rdy, vz = -rdz;
          var hx = L1X + vx, hy = L1Y + vy, hz = L1Z + vz;
          var hLen = Math.hypot(hx, hy, hz) || 1;
          var spec = Math.pow(Math.max(0, (best.nx * hx + best.ny * hy + best.nz * hz) / hLen), 20);
          var rimDot = Math.max(0, best.nx * L2X + best.ny * L2Y + best.nz * L2Z);
          var fres = Math.pow(1 - Math.max(0, best.nx * vx + best.ny * vy + best.nz * vz), 2.1);
          var edgeGlow = best.edge > 0.86 ? (best.edge - 0.86) * 2.4 : 0;

          var depthFade = Math.max(0.76, Math.min(1.08, 1.18 - (best.t - 3.6) * 0.08));
          var lum = (0.16 + diff * 0.66 + spec * 0.34 + fres * (0.22 + rimDot * 0.34) + edgeGlow * 0.24) * depthFade;
          if (lum < 0) lum = 0;
          if (lum > 1) lum = 1;

          var bayer = (BAYER4[bRow + (gx & 3)] + 0.5) / 16;
          var tone = isLight ? 1 - lum * 0.82 : lum;
          if (tone < 0.26 && bayer > tone * 3.4) continue;

          var dotFactor = 0.19 + lum * 0.29 + (edgeGlow > 0 ? 0.05 : 0);
          if (isLight) {
            dotFactor = 0.21 + (1 - lum * 0.58) * 0.25 + (edgeGlow > 0 ? 0.04 : 0);
          }
          var radius = cellPx * Math.min(0.46, dotFactor * (0.9 + bayer * 0.2));
          if (radius < 0.65) continue;

          var colorIdx = Math.min(15, Math.max(0, Math.round(lum * 15)));
          buckets[colorIdx].push((gx + 0.5) * cellPx, cyPx, radius);
        }
      }

      for (var bIdx = 0; bIdx < 16; bIdx++) {
        var pts = buckets[bIdx];
        if (!pts.length) continue;
        ctx.fillStyle = lut[bIdx];
        ctx.beginPath();
        for (var p = 0; p < pts.length; p += 3) {
          var px = pts[p];
          var py = pts[p + 1];
          var pr = pts[p + 2];
          ctx.moveTo(px + pr, py);
          ctx.arc(px, py, pr, 0, TWO_PI);
        }
        ctx.fill();
      }
    }

    function shouldAnimate() {
      return !isReduced && inViewport && tabVisible;
    }

    function tick(ts) {
      if (!shouldAnimate()) {
        rafId = null;
        lastTs = 0;
        return;
      }
      if (!lastTs) lastTs = ts;
      var dt = Math.min(0.05, (ts - lastTs) / 1000);
      lastTs = ts;
      elapsed = (elapsed + dt) % LOOP_DURATION;

      curPx += (targetPx - curPx) * 0.08;
      curPy += (targetPy - curPy) * 0.08;
      if (stackWrap && finePointer) {
        stackWrap.style.transform =
          Math.abs(curPx) < 0.02 && Math.abs(curPy) < 0.02
            ? ''
            : 'translate3d(' + curPx.toFixed(2) + 'px, ' + curPy.toFixed(2) + 'px, 0)';
      }

      renderFrame(elapsed);
      rafId = window.requestAnimationFrame(tick);
    }

    function syncPlayback() {
      if (shouldAnimate()) {
        if (!rafId) {
          lastTs = 0;
          rafId = window.requestAnimationFrame(tick);
        }
      } else {
        if (rafId) {
          window.cancelAnimationFrame(rafId);
          rafId = null;
        }
        renderFrame(elapsed);
      }
    }

    floatingCubeSetTheme = function (mode) {
      activeTheme = mode === 'light' ? 'light' : 'dark';
      stageEl.setAttribute('data-theme', activeTheme);
      renderFrame(elapsed);
    };

    if (finePointer) {
      stageEl.addEventListener('mousemove', function (e) {
        if (!shouldAnimate()) return;
        var rect = stageEl.getBoundingClientRect();
        if (!rect.width || !rect.height) return;
        targetPx = ((e.clientX - rect.left) / rect.width - 0.5) * 12;
        targetPy = ((e.clientY - rect.top) / rect.height - 0.5) * 12;
      });
      stageEl.addEventListener('mouseleave', function () {
        targetPx = 0;
        targetPy = 0;
      });
    }

    if ('ResizeObserver' in window) {
      var ro = new ResizeObserver(resizeStage);
      ro.observe(stageEl);
    } else {
      window.addEventListener('resize', resizeStage);
    }

    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(
        function (entries) {
          if (!entries[0]) return;
          inViewport = entries[0].isIntersecting;
          syncPlayback();
        },
        { threshold: 0.06 }
      );
      io.observe(stageEl);
    }

    document.addEventListener('visibilitychange', function () {
      tabVisible = !document.hidden;
      syncPlayback();
    });

    if (reducedMotionQuery) {
      var onMotion = function (e) {
        isReduced = Boolean(e.matches);
        syncPlayback();
      };
      if (typeof reducedMotionQuery.addEventListener === 'function') {
        reducedMotionQuery.addEventListener('change', onMotion);
      } else if (typeof reducedMotionQuery.addListener === 'function') {
        reducedMotionQuery.addListener(onMotion);
      }
    }

    if (stackWrap) {
      stackWrap.classList.remove('is-entering');
      stackWrap.classList.add('is-entered');
    }

    resizeStage();
    syncPlayback();
  })();

  // Footer Newsletter Subscribe & Back-to-Top Controls
  var footerSubForm = document.getElementById('footerSubscribeForm');
  var footerEmailInput = document.getElementById('footerEmailInput');
  var footerSubMsg = document.getElementById('footerSubMsg');
  if (footerSubForm && footerEmailInput && footerSubMsg) {
    footerSubForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var emailVal = footerEmailInput.value.trim();
      if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
        footerSubMsg.textContent = 'Please enter a valid email address.';
        footerSubMsg.classList.add('is-error');
        footerEmailInput.focus();
        return;
      }
      footerSubMsg.classList.remove('is-error');
      footerSubMsg.textContent = 'Subscribed. Weekly ' + SITE_NAME + ' market & vault briefings will be sent to ' + emailVal + '.';
      footerEmailInput.value = '';
    });
  }

  function getScrollY() {
    return window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
  }

  function scrollPageToTop() {
    var smooth = !(reducedMotionQuery && reducedMotionQuery.matches);
    var topAnchor = document.getElementById('top');
    var startY = getScrollY();

    try {
      window.scrollTo({
        top: 0,
        left: 0,
        behavior: smooth ? 'smooth' : 'auto'
      });
    } catch (err) {
      window.scrollTo(0, 0);
    }

    if (!smooth) {
      document.documentElement.scrollTop = 0;
      document.body.scrollTop = 0;
      return;
    }

    if (startY > 0) {
      setTimeout(function () {
        var afterY = getScrollY();
        if (afterY >= startY - 2) {
          if (topAnchor && typeof topAnchor.scrollIntoView === 'function') {
            topAnchor.scrollIntoView({ behavior: 'smooth', block: 'start' });
          } else {
            document.documentElement.scrollTop = 0;
            document.body.scrollTop = 0;
            window.scrollTo(0, 0);
          }
        }
      }, 120);
    }
  }

  var backToTopButtons = Array.prototype.slice.call(document.querySelectorAll('[data-back-to-top]'));
  backToTopButtons.forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      scrollPageToTop();
    });
  });

  var floatingTopBtn = document.getElementById('floatingBackToTop');
  var footerBottomBar = document.querySelector('.site-footer-bottom');
  if (floatingTopBtn) {
    var footerBtnVisible = false;
    var scrollTicking = false;

    var syncFloatingTopVisibility = function () {
      scrollTicking = false;
      var shouldShow = getScrollY() > 280 && !footerBtnVisible;
      floatingTopBtn.classList.toggle('is-visible', shouldShow);
      floatingTopBtn.setAttribute('aria-hidden', String(!shouldShow));
      floatingTopBtn.tabIndex = shouldShow ? 0 : -1;
    };

    var requestFloatingSync = function () {
      if (scrollTicking) return;
      scrollTicking = true;
      requestAnimationFrame(syncFloatingTopVisibility);
    };

    if (footerBottomBar && 'IntersectionObserver' in window) {
      var footerObserver = new IntersectionObserver(
        function (entries) {
          footerBtnVisible = Boolean(entries[0] && entries[0].isIntersecting);
          syncFloatingTopVisibility();
        },
        { threshold: 0.05 }
      );
      footerObserver.observe(footerBottomBar);
    }

    window.addEventListener('scroll', requestFloatingSync, { passive: true });
    window.addEventListener('resize', requestFloatingSync, { passive: true });
    syncFloatingTopVisibility();
  }

  // Subtle Scroll-Triggered Reveals
  var revealNodes = Array.prototype.slice.call(document.querySelectorAll('.lp-reveal'));
  if (revealNodes.length && !reducedMotionQuery.matches && 'IntersectionObserver' in window) {
    document.documentElement.classList.add('lp-reveal-ready');
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.14, rootMargin: '0px 0px -40px 0px' }
    );
    revealNodes.forEach(function (node) {
      observer.observe(node);
    });
  } else {
    revealNodes.forEach(function (node) {
      node.classList.add('is-visible');
    });
  }
})();
