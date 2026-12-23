(() => {
  const REPO = 'alonsoggdev/stagedesk';
  const $ = (s) => document.querySelector(s);
  const $$ = (s) => [...document.querySelectorAll(s)];
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const clamp = (v) => Math.min(1, Math.max(0, v));

  // Aparición al entrar en pantalla.
  const io = new IntersectionObserver((es) => es.forEach((e) => {
    if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
  }), { threshold: 0.12 });
  $$('.reveal').forEach((el) => io.observe(el));

  // Elementos del escenario.
  const bars = $('#bars');
  for (let i = 0; i < 60; i++) {
    const b = document.createElement('i');
    b.style.height = `${30 + Math.abs(Math.sin(i * 1.7) * 40) + (i > 30 && i < 46 ? 28 : 0)}%`;
    bars.append(b);
  }
  const faders = $('#faders');
  for (let i = 0; i < 8; i++) faders.append(document.createElement('i'));
  const tracks = $('#tracks');
  for (let i = 1; i <= 6; i++) {
    tracks.insertAdjacentHTML('beforeend', `<div><span>Canal 0${i}</span><b style="animation-delay:-${i * 0.07}s"></b></div>`);
  }
  const moveFaders = () => [...faders.children].forEach((f) => f.style.setProperty('--y', `${18 + Math.random() * 55}%`));
  moveFaders();
  if (!reduced) setInterval(moveFaders, 1400);

  // Paso activo del recorrido.
  const stage = $('#stage');
  const steps = $$('.step');
  const setStep = (li) => {
    steps.forEach((s) => s.classList.toggle('active', s === li));
    stage.dataset.step = li.dataset.step;
    $('#stageTag').textContent = li.dataset.tag;
  };
  setStep(steps[0]);

  // Reloj y forma de onda del escenario.
  if (!reduced) {
    const t0 = performance.now();
    setInterval(() => {
      const t = (performance.now() - t0) / 1000;
      $('#stageClock').textContent = `${Math.floor(t / 60) % 10}:${(t % 60).toFixed(1).padStart(4, '0')}`;
      const n = Math.floor((t * 6) % bars.children.length);
      [...bars.children].forEach((b, i) => b.classList.toggle('done', i <= n));
    }, 100);
  }

  // Onda de fondo de la portada.
  const canvas = $('#wave');
  const ctx = canvas.getContext('2d');
  let heroVisible = true;
  const draw = (time) => {
    const w = canvas.clientWidth, h = canvas.clientHeight, dpr = Math.min(devicePixelRatio || 1, 2);
    if (canvas.width !== Math.round(w * dpr)) { canvas.width = Math.round(w * dpr); canvas.height = Math.round(h * dpr); }
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    ctx.clearRect(0, 0, w, h);
    const t = time / 1000, mid = h * 0.42, head = ((t * 0.06) % 1) * w;
    for (let x = 0; x < w; x += 7) {
      const a = Math.abs(Math.sin(x * 0.013 + t * 1.3) * Math.sin(x * 0.047 - t * 0.7)) + 0.12 * Math.abs(Math.sin(x * 0.3));
      const bh = 8 + a * h * 0.2;
      ctx.fillStyle = x < head ? '#ffa62b' : '#2b3441';
      ctx.fillRect(x, mid - bh / 2, 3, bh);
    }
    ctx.fillStyle = '#e7eaef';
    ctx.fillRect(head, mid - h * 0.16, 2, h * 0.32);
  };
  new IntersectionObserver(([e]) => { heroVisible = e.isIntersecting; }).observe(canvas);
  const loop = (time) => { if (heroVisible) draw(time); requestAnimationFrame(loop); };
  if (reduced) draw(4000); else requestAnimationFrame(loop);

  // Efectos ligados al scroll.
  const gallery = $('.gallery'), track = $('#track'), shot = $('#heroShot'), marquee = $('#marquee');
  marquee.innerHTML += marquee.innerHTML + marquee.innerHTML;
  const canPin = () => !reduced && innerWidth > 860 && innerHeight > 560;
  let queued = false;
  const update = () => {
    queued = false;
    const y = scrollY, vh = innerHeight;
    $('#progress').style.transform = `scaleX(${clamp(y / (document.documentElement.scrollHeight - vh))})`;

    // El paso activo es el que cruza la zona de lectura.
    const line = vh * (innerWidth > 860 ? 0.5 : 0.8);
    const current = steps.filter((s) => s.getBoundingClientRect().top < line).pop() || steps[0];
    if (!current.classList.contains('active')) setStep(current);

    if (reduced) return;
    const p = clamp(y / (vh * 0.8));
    shot.style.setProperty('--tilt', `${(1 - p) * 22}deg`);
    shot.style.setProperty('--zoom', 0.9 + p * 0.1);
    marquee.style.transform = `translateX(${-(y * 0.35) % (marquee.scrollWidth / 3)}px)`;

    if (gallery.classList.contains('pinned')) {
      const r = gallery.getBoundingClientRect();
      const q = clamp(-r.top / (r.height - vh));
      track.style.transform = `translateX(${-q * Math.max(0, track.scrollWidth - innerWidth)}px)`;
    }
  };
  const request = () => { if (!queued) { queued = true; requestAnimationFrame(update); } };
  const layout = () => {
    gallery.classList.toggle('pinned', canPin());
    if (!canPin()) track.style.transform = '';
    request();
  };
  addEventListener('scroll', request, { passive: true });
  addEventListener('resize', layout);
  layout();

  // Brillo que sigue al cursor en las tarjetas.
  $$('.card').forEach((c) => c.addEventListener('pointermove', (e) => {
    const r = c.getBoundingClientRect();
    c.style.setProperty('--mx', `${e.clientX - r.left}px`);
    c.style.setProperty('--my', `${e.clientY - r.top}px`);
  }));

  // Destaca el sistema del visitante.
  const ua = navigator.userAgent;
  const os = /Android/.test(ua) ? 'android' : /Windows/.test(ua) ? 'win' : /Macintosh/.test(ua) ? 'mac' : null;
  if (os) $(`.dl[data-os="${os}"]`).classList.add('mine');

  // Versiones publicadas (si GitHub no responde, quedan los enlaces fijos a la última).
  const newer = (a, b) => a.localeCompare(b, undefined, { numeric: true }) >= 0;
  fetch(`https://api.github.com/repos/${REPO}/releases?per_page=100`)
    .then((r) => (r.ok ? r.json() : Promise.reject(r.status)))
    .then((all) => {
      const list = all.filter((r) => !r.draft && !r.prerelease);
      if (!list.length) return;
      const latest = list[0].tag_name.replace(/^v/, '');
      $('#latest').textContent = `v${latest}`;
      $$('.since').forEach((el) => { el.hidden = newer(latest, el.dataset.since); });
      const ul = $('#releases');
      ul.textContent = '';
      list.forEach((rel) => {
        const li = document.createElement('li');
        const tag = document.createElement('span');
        tag.textContent = rel.tag_name;
        const date = document.createElement('span');
        date.className = 'muted';
        date.textContent = new Date(rel.published_at).toLocaleDateString('es-ES');
        li.append(tag, date);
        rel.assets.filter((a) => /\.(dmg|zip|exe|apk)$/.test(a.name)).forEach((a) => {
          const link = document.createElement('a');
          link.href = a.browser_download_url;
          link.textContent = a.name.replace(/^stagedeck-/i, '');
          li.append(link);
        });
        ul.append(li);
      });
    })
    .catch(() => {});
})();
