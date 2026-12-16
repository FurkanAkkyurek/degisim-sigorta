/* =========================================================
   Değişim Sigorta — site.js  v1.0.0
   Yükleyici · kelime açılışı · eğilen panel · nabız atan
   noktalar · kendini çizen ipek çizgiler · rulo rakamlar
   ========================================================= */
(() => {
  'use strict';
  const d = document, b = d.body, html = d.documentElement;
  const azHareket = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const dokunmatik = matchMedia('(hover: none)').matches;
  const dpr = Math.min(window.devicePixelRatio || 1, 2);
  const $$ = (s, k = d) => [...k.querySelectorAll(s)];

  /* ---------- 1. Kelimeleri böl ---------- */
  $$('[data-kelime], .slayt-baslik').forEach(el => {
    let i = 0;
    const bol = node => {
      [...node.childNodes].forEach(n => {
        if (n.nodeType === 3) {
          const frag = d.createDocumentFragment();
          n.textContent.split(/(\s+)/).forEach(p => {
            if (!p) return;
            if (/^\s+$/.test(p)) { frag.appendChild(d.createTextNode(' ')); return; }
            const k = d.createElement('span'); k.className = 'k';
            const s = d.createElement('span'); s.textContent = p; s.style.setProperty('--i', i++);
            k.appendChild(s); frag.appendChild(k);
          });
          n.replaceWith(frag);
        } else if (n.nodeType === 1) bol(n);
      });
    };
    bol(el);
  });

  /* ---------- 2. Rulo rakamlar (odometre) ---------- */
  $$('[data-rulo]').forEach(el => {
    const metin = el.dataset.rulo; el.textContent = ''; el.classList.add('rulo');
    el.setAttribute('aria-label', metin);
    let i = 0;
    [...metin].forEach(ch => {
      if (/\d/.test(ch)) {
        const h = d.createElement('span'); h.className = 'rulo-h'; h.setAttribute('aria-hidden', 'true');
        const s = d.createElement('span'); s.style.setProperty('--i', i++);
        const tur = 2 + (i % 2);
        for (let t = 0; t < tur; t++) for (let n = 0; n < 10; n++) { const x = d.createElement('b'); x.textContent = n; s.appendChild(x); }
        const son = d.createElement('b'); son.textContent = ch; s.appendChild(son);
        s.dataset.adim = tur * 10;
        h.appendChild(s); el.appendChild(h);
      } else {
        const s = d.createElement('span'); s.className = 'rulo-b'; s.setAttribute('aria-hidden', 'true'); s.textContent = ch; el.appendChild(s);
      }
    });
  });
  const ruloCevir = el => $$('.rulo-h>span', el).forEach(s => { s.style.transform = `translateY(-${s.dataset.adim * 1.05}em)`; });


  /* ---------- 4. Kaydırınca belirme ---------- */
  $$('.mini-takvim i').forEach((x, n) => x.style.setProperty('--i', n));
  const io = new IntersectionObserver(es => es.forEach(e => {
    if (!e.isIntersecting) return;
    const el = e.target; el.classList.add('gorundu'); io.unobserve(el);
    if (el.matches('[data-rulo]')) ruloCevir(el);
    $$('[data-rulo]', el).forEach(ruloCevir);
  }), { threshold: .18, rootMargin: '0px 0px -6% 0px' });
  const izle = () => $$('[data-belir],[data-kelime],[data-rulo]').forEach(el => { if (!el.closest('.giris-metin,.sayfa-bas-ic') ) io.observe(el); });

  /* ---------- 5. Yükleyici → sahne ---------- */
  const basla = () => {
    b.classList.add('hazir');
    $$('.giris-metin [data-kelime], .sayfa-bas-ic [data-kelime]').forEach(el => setTimeout(() => el.classList.add('gorundu'), 250));
    $$('.sayfa-bas-ic [data-rulo]').forEach(el => setTimeout(() => ruloCevir(el), 300));
    window.__sliderBasla && window.__sliderBasla();
    izle();
  };
  let ilk = true;
  try { ilk = !sessionStorage.getItem('ds_ziyaret'); sessionStorage.setItem('ds_ziyaret', '1'); } catch (e) {}
  if (!ilk || azHareket) { b.classList.add('ziyaret'); requestAnimationFrame(() => requestAnimationFrame(basla)); }
  else {
    let oldu = false; const git = () => { if (!oldu) { oldu = true; setTimeout(basla, 300); } };
    if (d.readyState === 'complete') setTimeout(git, 900); else { addEventListener('load', () => setTimeout(git, 700)); setTimeout(git, 2600); }
  }

  /* ---------- 6. Üst bar ---------- */
  const ust = d.querySelector('[data-ust]'), fab = d.querySelector('.fab-ara');
  let sonY = 0;
  const kaydir = () => {
    const y = scrollY;
    ust.classList.toggle('kaydi', y > 40);
    if (!html.classList.contains('menu-acik')) ust.classList.toggle('gizli', y > 500 && y > sonY + 2);
    if (y < sonY - 2) ust.classList.remove('gizli');
    fab && fab.classList.toggle('gorunur', y > 600);
    sonY = y;
  };
  addEventListener('scroll', kaydir, { passive: true }); kaydir();

  const ac = d.querySelector('[data-menu-ac]');
  ac && ac.addEventListener('click', () => {
    const acik = html.classList.toggle('menu-acik');
    ac.setAttribute('aria-expanded', acik); b.style.overflow = acik ? 'hidden' : '';
  });

  /* ---------- 8. Görünür olanı canlandır (ortak döngü) ---------- */
  const canlilar = new Set();
  const gorunurIO = new IntersectionObserver(es => es.forEach(e => { e.target.__c && (e.target.__c.gorunur = e.isIntersecting); }), { rootMargin: '80px' });
  const kaydet = (el, c) => { el.__c = c; c.gorunur = false; canlilar.add(c); gorunurIO.observe(el); };
  let t0 = performance.now();
  const dongu = t => {
    const s = (t - t0) / 1000;
    canlilar.forEach(c => { if (c.gorunur) c.ciz(s); });
    requestAnimationFrame(dongu);
  };

  /* ---------- 9. Kendini çizen ipek çizgiler ---------- */
  const NS = 'http://www.w3.org/2000/svg';
  let gid = 0;
  $$('svg[data-ipek]').forEach(svg => {
    const [, , W, H] = svg.getAttribute('viewBox').split(' ').map(Number);
    const id = 'ipekG' + (gid++);
    svg.innerHTML = `<defs><linearGradient id="${id}" x1="0" x2="1" y1="0" y2="0"><stop offset="0" stop-color="#9fbaff" stop-opacity="0"/><stop offset=".35" stop-color="#b9ccff" stop-opacity=".55"/><stop offset=".7" stop-color="#e3ff9a" stop-opacity=".35"/><stop offset="1" stop-color="#9fbaff" stop-opacity="0"/></linearGradient></defs>`;
    const N = innerWidth < 700 ? 9 : 16, yollar = [];
    for (let n = 0; n < N; n++) {
      const p = d.createElementNS(NS, 'path');
      p.setAttribute('stroke', `url(#${id})`); p.setAttribute('fill', 'none');
      p.setAttribute('stroke-width', n % 4 === 0 ? 1.4 : .8); p.setAttribute('vector-effect', 'non-scaling-stroke');
      svg.appendChild(p);
      yollar.push({ p, k: n / (N - 1), f: .6 + Math.random() * .8, ph: Math.random() * 6.28 });
    }
    const egri = (o, s) => {
      const y0 = H * (.48 + o.k * .38), a = H * .16, w = s * .18 * o.f + o.ph;
      const y1 = y0 - a * Math.sin(w) - o.k * H * .22, y2 = y0 + a * Math.cos(w * .8) - H * .25, y3 = y0 - H * (.15 + o.k * .2);
      return `M${-W * .05} ${y0.toFixed(1)} C${(W * .3).toFixed(1)} ${y1.toFixed(1)} ${(W * .62).toFixed(1)} ${y2.toFixed(1)} ${(W * 1.05).toFixed(1)} ${y3.toFixed(1)}`;
    };
    yollar.forEach(o => {
      o.p.setAttribute('d', egri(o, 0));
      const L = o.p.getTotalLength();
      o.p.style.strokeDasharray = L; o.p.style.strokeDashoffset = L;
      o.p.style.transition = `stroke-dashoffset ${2.4 + o.k * 1.6}s cubic-bezier(.2,.7,.1,1) ${.3 + o.k * .6}s`;
    });
    const ciz = () => yollar.forEach(o => { o.p.style.strokeDashoffset = 0; });
    const tetik = new IntersectionObserver(es => { if (es[0].isIntersecting) { b.classList.contains('hazir') ? ciz() : setTimeout(ciz, 1400); tetik.disconnect(); } });
    tetik.observe(svg);
    if (!azHareket) kaydet(svg, { ciz: s => yollar.forEach(o => o.p.setAttribute('d', egri(o, s))) });
  });

  /* ---------- 10. Giriş slider'ı ---------- */
  const slider = d.querySelector('[data-slider]');
  if (slider) {
    const slaytlar = $$('[data-slayt]', slider), cubuklar = $$('[data-git]', slider);
    const SURE = 7000; let simdi = 0, zaman = null, durdu = false;
    slider.style.setProperty('--sure', SURE + 'ms');
    const git = n => {
      n = (n + slaytlar.length) % slaytlar.length; if (n === simdi && slaytlar[n].classList.contains('aktif')) return;
      const eski = slaytlar[simdi];
      eski.classList.remove('aktif'); eski.classList.add('cikan');
      setTimeout(() => eski.classList.remove('cikan'), 1350);
      slaytlar[n].classList.add('aktif');
      cubuklar.forEach((c, k) => { c.classList.remove('aktif'); c.classList.toggle('gecti', k < n); });
      void cubuklar[n].offsetWidth; cubuklar[n].classList.add('aktif');
      simdi = n; ucanHedefle(); kur();
    };
    const kur = () => { clearTimeout(zaman); if (!durdu && !azHareket) zaman = setTimeout(() => git(simdi + 1), SURE); };
    cubuklar.forEach((c, k) => c.addEventListener('click', () => git(k)));
    slider.querySelector('[data-onceki]').addEventListener('click', () => git(simdi - 1));
    slider.querySelector('[data-sonraki]').addEventListener('click', () => git(simdi + 1));
    if (!dokunmatik) {
      slider.addEventListener('mouseenter', () => { durdu = true; slider.classList.add('durdu'); clearTimeout(zaman); });
      slider.addEventListener('mouseleave', () => { durdu = false; slider.classList.remove('durdu'); kur(); });
    }
    let x0 = null;
    slider.addEventListener('touchstart', e => { x0 = e.touches[0].clientX; }, { passive: true });
    slider.addEventListener('touchend', e => { if (x0 === null) return; const dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 50) git(simdi + (dx < 0 ? 1 : -1)); x0 = null; });
    addEventListener('keydown', e => { if (scrollY > innerHeight) return; if (e.key === 'ArrowRight') git(simdi + 1); if (e.key === 'ArrowLeft') git(simdi - 1); });

    /* ---------- 11. Uçuşan sigorta türleri ---------- */
    const alan = slider.querySelector('[data-ucanlar]'), ucanlar = $$('[data-ucan]', alan);
    const tohum = n => { const x = Math.sin(n * 91.7 + 13.3) * 43758.5; return x - Math.floor(x); };
    let W = 0, H = 0, fare = { x: 0, y: 0 }, fareH = { x: 0, y: 0 };
    const olc = () => { const r = alan.getBoundingClientRect(); W = r.width; H = r.height; ucanlar.forEach(u => { u.__w = u.offsetWidth; u.__h = u.offsetHeight; }); };
    const veri = ucanlar.map((u, k) => ({
      u, z: .72 + tohum(k + 1) * .46, ph: tohum(k + 7) * 6.28, hz: .35 + tohum(k + 3) * .35,
      x: 1.4, y: tohum(k + 5), tx: 0, ty: 0,
    }));
    let tur = 0;
    function ucanHedefle() {
      const one = (slaytlar[simdi].dataset.one || '').split(',');
      tur++;
      const onde = veri.filter(v => one.includes(v.u.dataset.ucan)), arka = veri.filter(v => !one.includes(v.u.dataset.ucan));
      // öne çıkanlar ortada bir yay üzerinde, diğerleri çevreye dağılır
      onde.forEach((v, k) => { const a = (k + .5) / onde.length; v.tx = .18 + a * .5; v.ty = .28 + Math.sin(a * Math.PI) * .22 + (k % 2) * .08; v.z = 1.12; });
      const slot = [];
      for (let k = 0; k < arka.length; k++) { const a = (k / arka.length) * 6.283 + tur * .9; slot.push([.5 + Math.cos(a) * .46, .5 + Math.sin(a) * .44]); }
      arka.forEach((v, k) => { const [sx, sy] = slot[k]; v.tx = Math.min(.92, Math.max(0, sx + (tohum(k + tur * 3) - .5) * .12)); v.ty = Math.min(.95, Math.max(.02, sy + (tohum(k * 5 + tur) - .5) * .1)); v.z = .7 + tohum(k + tur * 7) * .3; });
      ucanlar.forEach(u => u.classList.toggle('one', one.includes(u.dataset.ucan)));
    }
    window.__ucanHedefle = ucanHedefle;
    if (!dokunmatik) slider.addEventListener('mousemove', e => { fare.x = e.clientX / innerWidth - .5; fare.y = e.clientY / innerHeight - .5; });
    addEventListener('resize', olc); olc(); ucanHedefle();
    kaydet(alan, { ciz: s => {
      if (!b.classList.contains('hazir')) return;
      fareH.x += (fare.x - fareH.x) * .05; fareH.y += (fare.y - fareH.y) * .05;
      veri.forEach((v, k) => {
        const hiz = azHareket ? 1 : .035;
        v.x += (v.tx - v.x) * hiz; v.y += (v.ty - v.y) * hiz; v.zs = (v.zs ?? v.z) + (v.z - (v.zs ?? v.z)) * .05;
        const sal = azHareket ? 0 : 1;
        const px = v.x * (W - v.u.__w) + Math.sin(s * v.hz + v.ph) * 16 * sal - fareH.x * 60 * v.zs;
        const py = v.y * (H - v.u.__h) + Math.cos(s * v.hz * .8 + v.ph) * 12 * sal - fareH.y * 40 * v.zs;
        const rot = Math.sin(s * v.hz * .6 + v.ph) * 3 * sal;
        v.u.style.transform = `translate3d(${px.toFixed(1)}px,${py.toFixed(1)}px,0) rotate(${rot.toFixed(2)}deg) scale(${v.zs.toFixed(3)})`;
        v.u.style.setProperty('--op', Math.min(1, .45 + (v.zs - .7) * 1.4).toFixed(2));
        v.u.style.zIndex = Math.round(v.zs * 100);
      });
    } });
    window.__sliderBasla = () => { cubuklar[0].classList.add('aktif'); kur(); };
  }

  /* ---------- 12. Paralaks ---------- */
  const paralakslar = $$('[data-paralaks]'), iz = d.querySelector('[data-foto-iz]');
  const paralaks = () => {
    const vh = innerHeight;
    paralakslar.forEach(img => {
      const r = img.parentElement.getBoundingClientRect(); if (r.bottom < 0 || r.top > vh) return;
      const p = (r.top + r.height / 2 - vh / 2) / vh; img.style.setProperty('--py', (-8 - p * 8).toFixed(2) + '%');
    });
    if (iz) {
      const r = iz.parentElement.getBoundingClientRect(); if (r.bottom > 0 && r.top < vh) {
        const p = 1 - (r.top + r.height) / (vh + r.height), fazla = Math.max(0, iz.scrollWidth - innerWidth);
        iz.style.transform = `translate3d(${(-p * fazla).toFixed(1)}px,0,0)`;
      }
    }
  };
  if (!azHareket) { addEventListener('scroll', () => requestAnimationFrame(paralaks), { passive: true }); paralaks(); }

  requestAnimationFrame(dongu);

  /* ---------- 13. Harita ---------- */
  const harita = d.querySelector('[data-harita]');
  if (harita) {
    const lat = +harita.dataset.lat, lng = +harita.dataset.lng;
    const yedek = () => { if (harita.querySelector('iframe')) return; const f = d.createElement('iframe'); f.loading = 'lazy'; f.title = 'Harita'; f.src = `https://maps.google.com/maps?q=${lat},${lng}&z=17&output=embed`; harita.querySelector('.harita-alan').replaceWith(f); };
    const kur = (deneme = 0) => {
      if (!window.L) { if (deneme > 30) return yedek(); return setTimeout(() => kur(deneme + 1), 150); }
      const m = L.map('harita', { zoomControl: false, scrollWheelZoom: false, attributionControl: true }).setView([lat, lng], 17);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© OpenStreetMap' }).addTo(m);
      L.control.zoom({ position: 'topright' }).addTo(m);
      const isaret = d.querySelector('.isaret').outerHTML;
      L.marker([lat, lng], { icon: L.divIcon({ className: '', html: `<div class="pin"><span class="pin-halka"></span><div class="pin-ic">${isaret}</div></div>`, iconSize: [46, 46], iconAnchor: [23, 50] }) }).addTo(m);
      if (innerWidth < 620) m.panBy([0, -40]);
    };
    kur();
  }
})();
