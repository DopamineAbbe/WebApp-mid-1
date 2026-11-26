(() => {
  const rm = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const $ = (s) => [...document.querySelectorAll(s)];
  const nav = document.querySelector('.nav'), bar = document.getElementById('progress'), j = document.querySelector('.journey');

  // keep the scroll position after a button or checkbox reloads the page
  const KEY = 'bt-scroll';
  const save = () => sessionStorage.setItem(KEY, JSON.stringify({ y: scrollY, p: location.pathname }));
  document.addEventListener('submit', (e) => { if (!e.target.action.includes('/logout')) save(); });
  document.addEventListener('change', (e) => { if (e.target.form && !e.target.form.action.includes('/logout')) save(); });
  const saved = JSON.parse(sessionStorage.getItem(KEY) || 'null');
  sessionStorage.removeItem(KEY);
  const restoring = !!saved && saved.p === location.pathname;
  if (restoring) scrollTo(0, saved.y);

  // scroll reveal with stagger
  if (!restoring) $('.card, .rail li, .check, h1').forEach((el, i) => { if (!el.closest('.nav')) { el.classList.add('reveal'); el.style.setProperty('--d', (i % 6) * 70 + 'ms'); } });
  const countUp = (el) => { const to = +el.dataset.to, t0 = performance.now(); (function f(t) { const p = Math.min(1, (t - t0) / 1400); el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(f); })(t0); };
  const io = new IntersectionObserver((es) => es.forEach((e) => {
    if (!e.isIntersecting) return;
    e.target.classList.add('in');
    if (e.target.classList.contains('count')) countUp(e.target);
    io.unobserve(e.target);
  }), { threshold: .15 });
  $('.reveal, .jstep, .count').forEach((el) => io.observe(el));

  // progress bars fill in
  if (!restoring) $('.bar i').forEach((i) => { const w = i.style.width; i.style.width = '0'; requestAnimationFrame(() => requestAnimationFrame(() => (i.style.width = w))); });

  // scroll: top progress bar, shrinking nav, parallax, journey line
  let tick = false;
  const onScroll = () => {
    const y = scrollY, h = document.documentElement.scrollHeight - innerHeight;
    bar.style.transform = `scaleX(${h > 0 ? y / h : 0})`;
    nav.classList.toggle('scrolled', y > 20);
    if (!rm) $('[data-speed]').forEach((el) => (el.style.transform = `translateY(${y * el.dataset.speed}px)`));
    if (j) { const r = j.getBoundingClientRect(); j.style.setProperty('--p', Math.min(1, Math.max(0, (innerHeight * .65 - r.top) / r.height))); }
    tick = false;
  };
  addEventListener('scroll', () => { if (!tick) { tick = true; requestAnimationFrame(onScroll); } }, { passive: true });
  onScroll();

  // 3D tilt on cards
  if (!rm) $('a.card, .tilt').forEach((c) => {
    c.addEventListener('pointermove', (e) => { const r = c.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5; c.style.transform = `perspective(700px) rotateX(${-y * 7}deg) rotateY(${x * 7}deg) translateY(-3px)`; });
    c.addEventListener('pointerleave', () => (c.style.transform = ''));
  });
})();
