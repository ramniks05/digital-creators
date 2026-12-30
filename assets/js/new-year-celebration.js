(function () {
  'use strict';

  var root = document.getElementById('dc-ny-root');
  if (!root) {
    return;
  }

  var SESSION_POPUP_CLOSED = 'dc_ny2027_popup_closed';
  var targetIso = root.getAttribute('data-target') || '';
  var year = root.getAttribute('data-year') || '2027';
  var targetMs = Date.parse(targetIso);
  if (!targetMs) {
    return;
  }

  var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var modal = document.getElementById('dc-ny-modal');
  var canvas = document.getElementById('dc-ny-confetti');
  var celebrateBtn = document.getElementById('dc-ny-celebrate');
  var titleEl = document.getElementById('dc-ny-title');
  var subEl = document.getElementById('dc-ny-sub');
  var countdownEl = document.getElementById('dc-ny-countdown');
  var headerChip = document.getElementById('dc-ny-header-chip');
  var headerChipMobile = document.getElementById('dc-ny-header-chip-mobile');
  var celebrateAnnounced = false;

  var confettiActive = false;
  var particles = [];
  var ctx = canvas && canvas.getContext ? canvas.getContext('2d') : null;
  var confettiStopTimer = null;

  root.hidden = false;
  root.removeAttribute('aria-hidden');

  function pad(n) {
    return n < 10 ? '0' + n : String(n);
  }

  function popupClosedThisSession() {
    try {
      return sessionStorage.getItem(SESSION_POPUP_CLOSED) === '1';
    } catch (e) {
      return false;
    }
  }

  function openPopup() {
    if (!modal) {
      return;
    }
    modal.hidden = false;
    modal.classList.add('is-open');
    document.body.classList.add('overflow-hidden');
  }

  function closePopup() {
    if (!modal) {
      return;
    }
    modal.hidden = true;
    modal.classList.remove('is-open');
    document.body.classList.remove('overflow-hidden');
    try {
      sessionStorage.setItem(SESSION_POPUP_CLOSED, '1');
    } catch (e) {}
    showHeaderChips(true);
    stopConfetti();
  }

  function showHeaderChips(show) {
    [headerChip, headerChipMobile].forEach(function (el) {
      if (!el) {
        return;
      }
      if (show) {
        el.classList.remove('hidden');
      } else {
        el.classList.add('hidden');
      }
    });
  }

  function headerLabel(parts) {
    if (root.getAttribute('data-phase') === 'celebrate') {
      return 'Happy ' + year;
    }
    return parts.d + 'd ' + parts.h + ':' + parts.m + ':' + parts.s;
  }

  function resizeCanvas() {
    if (!canvas) {
      return;
    }
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
  }

  function stopConfetti() {
    particles = [];
    confettiActive = false;
    if (confettiStopTimer) {
      window.clearTimeout(confettiStopTimer);
      confettiStopTimer = null;
    }
    if (ctx && canvas) {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
    }
    if (canvas) {
      canvas.hidden = true;
    }
  }

  function spawnBurst(count) {
    if (!ctx || prefersReducedMotion || !canvas) {
      return;
    }
    stopConfetti();
    canvas.hidden = false;
    resizeCanvas();
    var colors = ['#fd7e14', '#25d366', '#128c7e', '#fbbf24', '#e879f9', '#38bdf8'];
    for (var i = 0; i < count; i++) {
      particles.push({
        x: window.innerWidth * (0.2 + Math.random() * 0.6),
        y: window.innerHeight * 0.28,
        vx: (Math.random() - 0.5) * 9,
        vy: Math.random() * -11 - 3,
        w: 4 + Math.random() * 5,
        h: 5 + Math.random() * 7,
        rot: Math.random() * Math.PI,
        vr: (Math.random() - 0.5) * 0.2,
        color: colors[Math.floor(Math.random() * colors.length)],
        life: 1,
      });
    }
    confettiActive = true;
    confettiStopTimer = window.setTimeout(stopConfetti, 4500);
    requestAnimationFrame(tickConfetti);
  }

  function tickConfetti() {
    if (!confettiActive || !ctx || !canvas) {
      return;
    }
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    var alive = 0;
    for (var i = 0; i < particles.length; i++) {
      var p = particles[i];
      p.x += p.vx;
      p.y += p.vy;
      p.vy += 0.2;
      p.rot += p.vr;
      p.life -= 0.012;
      if (p.life <= 0) {
        continue;
      }
      alive++;
      ctx.save();
      ctx.translate(p.x, p.y);
      ctx.rotate(p.rot);
      ctx.globalAlpha = Math.min(1, p.life + 0.15);
      ctx.fillStyle = p.color;
      ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
      ctx.restore();
    }
    particles = particles.filter(function (p) {
      return p.life > 0;
    });
    if (alive > 0 && confettiActive) {
      requestAnimationFrame(tickConfetti);
    } else {
      stopConfetti();
    }
  }

  function enterCelebrateMode() {
    if (celebrateAnnounced) {
      return;
    }
    celebrateAnnounced = true;
    root.setAttribute('data-phase', 'celebrate');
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
      celebrateBtn.textContent = 'Celebrate with confetti';
    }
    var card = document.querySelector('.dc-ny-modal-card');
    if (card) {
      card.classList.add('is-celebrate');
    }
  }

  function updateCountdown() {
    var now = Date.now();
    var diff = targetMs - now;
    if (diff <= 0) {
      enterCelebrateMode();
      var label = headerLabel({ d: 0, h: '00', m: '00', s: '00' });
      if (headerChip) {
        headerChip.textContent = label;
      }
      if (headerChipMobile) {
        headerChipMobile.textContent = label;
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

    var parts = { d: days, h: pad(hrs), m: pad(mins), s: pad(sec) };
    var dEl = document.getElementById('dc-ny-days');
    var hEl = document.getElementById('dc-ny-hours');
    var mEl = document.getElementById('dc-ny-mins');
    var sEl = document.getElementById('dc-ny-secs');
    if (dEl && dEl.textContent !== pad(days)) {
      dEl.textContent = pad(days);
    }
    if (hEl && hEl.textContent !== parts.h) {
      hEl.textContent = parts.h;
    }
    if (mEl && mEl.textContent !== parts.m) {
      mEl.textContent = parts.m;
    }
    if (sEl && sEl.textContent !== parts.s) {
      sEl.textContent = parts.s;
    }

    var label = headerLabel(parts);
    if (headerChip) {
      headerChip.textContent = label;
    }
    if (headerChipMobile) {
      headerChipMobile.textContent = label;
    }
  }

  var autoOpenDone = false;
  function tryAutoOpenPopup() {
    if (autoOpenDone) {
      return;
    }
    autoOpenDone = true;
    if (popupClosedThisSession()) {
      showHeaderChips(true);
      return;
    }
    showHeaderChips(false);
    window.setTimeout(openPopup, 700);
  }

  document.getElementById('dc-ny-close')?.addEventListener('click', closePopup);
  celebrateBtn?.addEventListener('click', function () {
    spawnBurst(90);
  });

  window.addEventListener('resize', function () {
    if (confettiActive) {
      resizeCanvas();
    }
  });

  updateCountdown();
  window.setInterval(updateCountdown, 1000);

  if (popupClosedThisSession()) {
    showHeaderChips(true);
  } else {
    if (document.readyState === 'complete') {
      tryAutoOpenPopup();
    } else {
      window.addEventListener('load', tryAutoOpenPopup);
    }
    document.addEventListener('dc:page-ready', tryAutoOpenPopup);
  }
})();