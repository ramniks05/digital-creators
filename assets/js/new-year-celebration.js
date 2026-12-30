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
  var celebrateLabel = document.getElementById('dc-ny-celebrate-label');
  var titleEl = document.getElementById('dc-ny-title');
  var subEl = document.getElementById('dc-ny-sub');
  var countdownEl = document.getElementById('dc-ny-countdown');
  var celebrateAnnounced = false;

  var confettiActive = false;
  var particles = [];
  var ctx = canvas && canvas.getContext ? canvas.getContext('2d') : null;
  var confettiStopTimer = null;
  var confettiColors = ['#fd7e14', '#fbbf24', '#25d366', '#38bdf8', '#e879f9', '#f472b6', '#fff'];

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
    stopConfetti();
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
    if (celebrateBtn) {
      celebrateBtn.classList.remove('is-firing');
    }
  }

  function addParticle(opts) {
    particles.push(opts);
  }

  function spawnFromCannon(originX, angle, count) {
    var w = window.innerWidth;
    var h = window.innerHeight;
    var startY = h + 4;
    var speed = 11 + Math.random() * 4;
    for (var i = 0; i < count; i++) {
      var a = angle + (Math.random() - 0.5) * 0.45;
      var v = speed * (0.75 + Math.random() * 0.5);
      addParticle({
        x: originX + (Math.random() - 0.5) * 24,
        y: startY,
        vx: Math.cos(a) * v,
        vy: Math.sin(a) * v,
        w: 5 + Math.random() * 4,
        h: 3 + Math.random() * 5,
        rot: Math.random() * Math.PI,
        vr: (Math.random() - 0.5) * 0.25,
        color: confettiColors[Math.floor(Math.random() * confettiColors.length)],
        life: 1,
        shape: Math.random() > 0.35 ? 'rect' : 'circle',
        drag: 0.992,
      });
    }
  }

  function spawnRain(count) {
    var w = window.innerWidth;
    for (var i = 0; i < count; i++) {
      addParticle({
        x: Math.random() * w,
        y: -8 - Math.random() * 40,
        vx: (Math.random() - 0.5) * 2,
        vy: 2 + Math.random() * 3,
        w: 4 + Math.random() * 3,
        h: 6 + Math.random() * 4,
        rot: Math.random() * Math.PI,
        vr: (Math.random() - 0.5) * 0.15,
        color: confettiColors[Math.floor(Math.random() * confettiColors.length)],
        life: 1,
        shape: 'rect',
        drag: 0.998,
      });
    }
  }

  function launchConfetti() {
    if (!ctx || prefersReducedMotion || !canvas) {
      return;
    }
    resizeCanvas();
    canvas.hidden = false;
    confettiActive = true;
    if (confettiStopTimer) {
      window.clearTimeout(confettiStopTimer);
    }
    if (celebrateBtn) {
      celebrateBtn.classList.add('is-firing');
    }

    var w = window.innerWidth;
    spawnFromCannon(w * 0.12, -Math.PI * 0.42, 42);
    spawnFromCannon(w * 0.88, -Math.PI * 0.58, 42);

    window.setTimeout(function () {
      if (confettiActive) {
        spawnRain(28);
      }
    }, 350);

    confettiStopTimer = window.setTimeout(stopConfetti, 5200);
    requestAnimationFrame(tickConfetti);
  }

  function drawParticle(p) {
    ctx.save();
    ctx.translate(p.x, p.y);
    ctx.rotate(p.rot);
    ctx.globalAlpha = Math.min(1, Math.max(0, p.life));
    ctx.fillStyle = p.color;
    if (p.shape === 'circle') {
      ctx.beginPath();
      ctx.arc(0, 0, p.w * 0.45, 0, Math.PI * 2);
      ctx.fill();
    } else {
      ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
    }
    ctx.restore();
  }

  function tickConfetti() {
    if (!confettiActive || !ctx || !canvas) {
      return;
    }
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    var h = canvas.height;
    var alive = 0;
    for (var i = 0; i < particles.length; i++) {
      var p = particles[i];
      p.x += p.vx;
      p.y += p.vy;
      p.vx *= p.drag || 0.99;
      p.vy *= p.drag || 0.99;
      p.vy += 0.22;
      p.rot += p.vr;
      p.life -= 0.008;
      if (p.life <= 0 || p.y > h + 40) {
        continue;
      }
      alive++;
      drawParticle(p);
    }
    particles = particles.filter(function (p) {
      return p.life > 0 && p.y <= h + 40;
    });
    if (alive > 0 && confettiActive) {
      requestAnimationFrame(tickConfetti);
    } else if (confettiActive) {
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
    if (celebrateLabel) {
      celebrateLabel.textContent = 'Celebrate';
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
  }

  var autoOpenDone = false;
  function tryAutoOpenPopup() {
    if (autoOpenDone) {
      return;
    }
    autoOpenDone = true;
    if (popupClosedThisSession()) {
      return;
    }
    window.setTimeout(openPopup, 700);
  }

  document.getElementById('dc-ny-close')?.addEventListener('click', closePopup);
  celebrateBtn?.addEventListener('click', launchConfetti);

  window.addEventListener('resize', function () {
    if (confettiActive) {
      resizeCanvas();
    }
  });

  updateCountdown();
  window.setInterval(updateCountdown, 1000);

  if (!popupClosedThisSession()) {
    if (document.readyState === 'complete') {
      tryAutoOpenPopup();
    } else {
      window.addEventListener('load', tryAutoOpenPopup);
    }
    document.addEventListener('dc:page-ready', tryAutoOpenPopup);
  }
})();