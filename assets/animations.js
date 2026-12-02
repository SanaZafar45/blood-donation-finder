/* =========================================================
   3D + Animation engine — drop-in for all portfolio projects
   No dependencies. Auto-detects cards, forms, sections.
   ========================================================= */
(function () {
  'use strict';

  /* ---- 1. Cursor spotlight (desktop only) ---- */
  if (window.matchMedia('(pointer: fine)').matches) {
    const glow = document.createElement('div');
    glow.className = 'cursor-glow';
    document.body.appendChild(glow);
    document.addEventListener('mousemove', (e) => {
      glow.style.transform = `translate(${e.clientX}px, ${e.clientY}px)`;
    });
  }

  /* ---- 2. 3D tilt on cards ---- */
  const tiltTargets = document.querySelectorAll(
    '.card, .menu-card, .order-card, .qr-card, .flip-card, [data-tilt]'
  );
  tiltTargets.forEach((el) => {
    el.style.transformStyle = 'preserve-3d';
    el.style.willChange = 'transform';
    el.addEventListener('mousemove', (e) => {
      const r = el.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - 0.5;
      const y = (e.clientY - r.top) / r.height - 0.5;
      el.style.transform =
        `perspective(1000px) rotateY(${x * 10}deg) rotateX(${-y * 10}deg) translateZ(6px)`;
    });
    el.addEventListener('mouseleave', () => {
      el.style.transform = '';
    });
  });

  /* ---- 3. Scroll reveal ---- */
  const revealTargets = document.querySelectorAll(
    '.hero, section, .card, .table-wrap, .form, .menu-card, .order-card, .qr-card, .final-cta, [data-reveal]'
  );
  const revealObs = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('revealed');
        revealObs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.08 });
  revealTargets.forEach((el, i) => {
    el.classList.add('reveal');
    el.style.transitionDelay = `${Math.min(i * 55, 450)}ms`;
    revealObs.observe(el);
  });

  /* ---- 4. Counter animation ---- */
  document.querySelectorAll('[data-counter]').forEach((el) => {
    const target = parseInt(el.dataset.counter, 10) || 0;
    let current = 0;
    const step = target / 60;
    const obs = new IntersectionObserver((entries) => {
      if (!entries[0].isIntersecting) return;
      obs.disconnect();
      const tick = () => {
        current = Math.min(current + step, target);
        el.textContent = Math.floor(current);
        if (current < target) requestAnimationFrame(tick);
      };
      tick();
    });
    obs.observe(el);
  });

  /* ---- 5. Page fade-in ---- */
  document.body.style.opacity = '0';
  document.body.style.transition = 'opacity .55s ease';
  window.addEventListener('load', () => { document.body.style.opacity = '1'; });
})();