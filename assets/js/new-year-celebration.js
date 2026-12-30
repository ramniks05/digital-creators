(function () {
  'use strict';

  var root = document.getElementById('dc-ny-root');
  if (!root) {
    return;
  }

  var STORAGE_DISMISS = 'dc_ny2027_dismiss_until';
  var STORAGE_MIN = 'dc_ny2027_minimized';
  var targetIso = root.getAttribute('data-target') || '';
  var year = root.getAttribute('data-year') || '2027';
  var targetMs = Date.parse(targetIso);
  if (!targetMs) {
    return;
  }

  var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var panel = document.getElementById('dc-ny-panel');
  var fab = document.getElementById('dc-ny-fab');
  var canvas = document.getElementById('dc-ny-confetti');
  var celebrateBtn = document.getElementById('dc-ny-celebrate');
  var titleEl = document.getElementById('dc-ny-title');
  var subEl = document.getElementById('dc-ny-sub');
  var countdownEl = document.getElementById('dc-ny-countdown');

  function isDismissed() {
    try {
      var until = parseInt(localStorage.getItem(STORAGE_DISMISS) || '0', 10);
      return until > Date.now();
    } catch (e) {
      return false;
    }
  }

  function dismissForDay() {
    try {
      localStorage.setItem(STORAGE_DISMISS, String(Date.now() + 86400000));
    } catch (e) {}
    hideAll();
  }

  function hideAll() {
    root.hidden = true;
    root.setAttribute('aria-hidden', 'true');
  }

  function showWidget() {
    if (isDismissed()) {
      return;
    }
    root.hidden = false;
    root.removeAttribute('aria-hidden');
    var minimized = false;
    try {
      minimized = localStorage.getItem(STORAGE_MIN) === '1';
    } catch (e) {}
    setMinimized(minimized);
  }

  function setMinimized(min) {
    if (!panel || !fab) {
      return;
    }
    if (min) {
      panel.classList.add('is-minimized');
      fab.hidden = false;
    } else {
      panel.classList.remove('is-minimized');
      fab.hidden = true;
    }
    try {
      localStorage.setItem(STORAGE_MIN, min ? '1' : '0');
    } catch (e) {}
  }

  /* ---- Confetti (lightweight canvas) ---- */
  var confettiActive = false;
  var particles = [];
  var ctx = canvas && canvas.getContext ? canvas.getContext('2d') : null;

  function resizeCanvas() {
    if (!canvas) {
      return;
    }
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
  }

  function spawnBurst(count) {
    if (!ctx || prefersReducedMotion) {
      return;
    }
    var colors = ['#fd7e14', '#25d366', '#128c7e', '#fbbf24', '#e879f9', '#38bdf8', '#ffffff'];
    for (var i = 0; i < count; i++) {
      particles.push({
        x: window.innerWidth * (0.35 + Math.random() * 0.3),
        y: window.innerHeight * 0.35,
        vx: (Math.random() - 0.5) * 10,
        vy: Math.random() * -12 - 4,
        w: 4 + Math.random() * 6,
        h: 6 + Math.random() * 8,
        rot: Math.random() * Math.PI,
        vr: (Math.random() - 0.5) * 0.25,
        color: colors[Math.floor(Math.random() * colors.length)],
        life: 1,
      });
    }
    if (!confettiActive) {
      confettiActive = true;
      tickConfetti();
    }
  }

  function tickConfetti() {
    if (!ctx || !canvas) {
      confettiActive = false;
      return;
    }
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    var alive = 0;
    for (var i = 0; i < particles.length; i++) {
      var p = particles[i];
      p.x += p.vx;
      p.y += p.vy;
      p.vy += 0.22;
      p.rot += p.vr;
      p.life -= 0.008;
      if (p.life <= 0) {
        continue;
      }
      alive++;
      ctx.save();
      ctx.translate(p.x, p.y);
      ctx.rotate(p.rot);
      ctx.globalAlpha = Math.min(1, p.life + 0.2);
      ctx.fillStyle = p.color;
      ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
      ctx.restore();
    }
    particles = particles.filter(function (p) {
      return p.life > 0;
    });
    if (alive > 0) {
      requestAnimationFrame(tickConfetti);
    } else {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      confettiActive = false;
    }
  }

  function pad(n) {
    return n < 10 ? '0' + n : String(n);
  }

  function enterCelebrateMode() {
    if (titleEl) {
      titleEl.textContent = 'Happy New Year ' + year + '!';
    }
    if (subEl) {
      subEl.textContent = 'Wishing you growth, bold projects, and meaningful connections.';
    }
    if (countdownEl) {
      countdownEl.hidden = true;
    }
    if (celebrateBtn) {
      celebrateBtn.textContent = 'Celebrate again';
    }
    root.setAttribute('data-phase', 'celebrate');
    panel && panel.classList.add('is-celebrate');
    spawnBurst(120);
  }

  function updateCountdown() {
    var now = Date.now();
    var diff = targetMs - now;
    if (diff <= 0) {
      if (root.getAttribute('data-phase') !== 'celebrate') {
        enterCelebrateMode();
      }
      return;
    }
    var sec = Math.floor(diff / 1000);
    var days = Math.floor(sec / 86400);
    sec -= days * 86400;
    var hrs = Math.floor(sec / 3600);
    sec -= hrs * 3600;
    var mins = Math.floor(sec / 60);
    sec -= mins * 60;
    var dEl = document.getElementById('dc-ny-days');
    var hEl = document.getElementById('dc-ny-hours');
    var mEl = document.getElementById('dc-ny-mins');
    var sEl = document.getElementById('dc-ny-secs');
    if (dEl) {
      dEl.textContent = pad(days);
    }
    if (hEl) {
      hEl.textContent = pad(hrs);
    }
    if (mEl) {
      mEl.textContent = pad(mins);
    }
    if (sEl) {
      sEl.textContent = pad(sec);
    }
    var fabLabel = document.getElementById('dc-ny-fab-label');
    if (fabLabel && days < 2) {
      fabLabel.textContent = pad(hrs) + ':' + pad(mins);
    }
  }

  function onCelebrateClick() {
    spawnBurst(100);
  }

  document.getElementById('dc-ny-close')?.addEventListener('click', dismissForDay);
  document.getElementById('dc-ny-minimize')?.addEventListener('click', function () {
    setMinimized(true);
  });
  fab?.addEventListener('click', function () {
    setMinimized(false);
  });
  celebrateBtn?.addEventListener('click', onCelebrateClick);

  window.addEventListener('resize', resizeCanvas);
  resizeCanvas();
  updateCountdown();
  setInterval(updateCountdown, 1000);
  showWidget();

  function maybeAutoConfetti() {
    if (prefersReducedMotion) {
      return;
    }
    try {
      if (sessionStorage.getItem('dc_ny2027_auto_confetti')) {
        return;
      }
      sessionStorage.setItem('dc_ny2027_auto_confetti', '1');
    } catch (e) {}
    var phase = root.getAttribute('data-phase');
    var diff = targetMs - Date.now();
    if (phase === 'celebrate' || (diff > 0 && diff < 172800000)) {
      window.setTimeout(function () {
        spawnBurst(80);
      }, 600);
    }
  }

  document.addEventListener('dc:page-ready', maybeAutoConfetti);
  if (document.readyState === 'complete') {
    window.setTimeout(maybeAutoConfetti, 2500);
  } else {
    window.addEventListener('load', function () {
      window.setTimeout(maybeAutoConfetti, 2500);
    });
  }
})();