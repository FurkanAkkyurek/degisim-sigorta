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
  $$('[data-kelime]').forEach(el => {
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

  /* ---------- 3. Sayaç ---------- */
  const say = el => {
    const hedef = +el.dataset.sayac, t0 = performance.now(), sure = 1800;
    const adim = t => { const p = Math.min((t - t0) / sure, 1); el.textContent = Math.round(hedef * (1 - Math.pow(1 - p, 4))); if (p < 1) requestAnimationFrame(adim); };
    requestAnimationFrame(adim);
  };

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
    $$('[data-sayac]').forEach(el => setTimeout(() => say(el), 1300));
    const panel = d.querySelector('[data-panel]');
    if (panel) setTimeout(() => panel.classList.add('oturdu'), 1900);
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

  /* ---------- 7. Eğilen panel: fareyle hafif 3B ---------- */
  const sahne = d.querySelector('[data-panel-sahne]');
  if (sahne && !dokunmatik && !azHareket) {
    const p = sahne.querySelector('[data-panel]');
    sahne.addEventListener('mousemove', e => {
      if (!p.classList.contains('oturdu')) return;
      const r = sahne.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
      p.style.setProperty('--ry', ((x - .5) * 7).toFixed(2) + 'deg');
      p.style.setProperty('--rx', ((.5 - y) * 6).toFixed(2) + 'deg');
      p.style.setProperty('--mx', (x * 100).toFixed(1) + '%'); p.style.setProperty('--my', (y * 100).toFixed(1) + '%');
    });
    sahne.addEventListener('mouseleave', () => { p.style.setProperty('--rx', '0deg'); p.style.setProperty('--ry', '0deg'); });
  }
  const yol = d.querySelector('.grafik-yol');
  if (yol) yol.style.setProperty('--uz', Math.ceil(yol.getTotalLength()));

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

  /* ---------- 10. Nabız atan noktalar (halftone) ---------- */
  const IKON = {
    car:    c => { c.beginPath(); c.roundRect(12, 46, 76, 22, 9); c.fill(); c.beginPath(); c.moveTo(26, 47); c.lineTo(36, 30); c.lineTo(64, 30); c.lineTo(76, 47); c.closePath(); c.fill(); c.globalCompositeOperation = 'destination-out'; c.beginPath(); c.arc(30, 68, 10, 0, 7); c.arc(70, 68, 10, 0, 7); c.fill(); c.globalCompositeOperation = 'source-over'; c.beginPath(); c.arc(30, 68, 7, 0, 7); c.fill(); c.beginPath(); c.arc(70, 68, 7, 0, 7); c.fill(); },
    shield: c => { c.beginPath(); c.moveTo(50, 12); c.lineTo(80, 22); c.bezierCurveTo(80, 52, 70, 74, 50, 88); c.bezierCurveTo(30, 74, 20, 52, 20, 22); c.closePath(); c.fill(); c.globalCompositeOperation = 'destination-out'; c.lineWidth = 8; c.lineCap = 'round'; c.beginPath(); c.moveTo(36, 50); c.lineTo(46, 60); c.lineTo(65, 39); c.stroke(); c.globalCompositeOperation = 'source-over'; },
    house:  c => { c.beginPath(); c.moveTo(50, 14); c.lineTo(88, 46); c.lineTo(80, 46); c.lineTo(80, 84); c.lineTo(20, 84); c.lineTo(20, 46); c.lineTo(12, 46); c.closePath(); c.fill(); c.globalCompositeOperation = 'destination-out'; c.beginPath(); c.roundRect(42, 58, 16, 26, 3); c.fill(); c.globalCompositeOperation = 'source-over'; },
    quake:  c => { IKON.house(c); c.globalCompositeOperation = 'destination-out'; c.lineWidth = 5; c.beginPath(); c.moveTo(52, 16); c.lineTo(44, 34); c.lineTo(56, 44); c.lineTo(46, 58); c.stroke(); c.globalCompositeOperation = 'source-over'; c.lineWidth = 4; c.lineJoin = 'round'; c.beginPath(); c.moveTo(4, 94); c.lineTo(22, 94); c.lineTo(30, 86); c.lineTo(40, 99); c.lineTo(50, 84); c.lineTo(60, 99); c.lineTo(70, 88); c.lineTo(78, 94); c.lineTo(96, 94); c.stroke(); },
    heart:  c => { c.beginPath(); c.moveTo(50, 86); c.bezierCurveTo(10, 60, 10, 24, 32, 20); c.bezierCurveTo(42, 18, 48, 24, 50, 30); c.bezierCurveTo(52, 24, 58, 18, 68, 20); c.bezierCurveTo(90, 24, 90, 60, 50, 86); c.fill(); c.globalCompositeOperation = 'destination-out'; c.fillRect(46, 34, 8, 28); c.fillRect(36, 44, 28, 8); c.globalCompositeOperation = 'source-over'; },
    family: c => { [[28, 26, 10, 14, 40, 28, 48], [72, 26, 10, 58, 40, 28, 48], [50, 54, 7, 42, 64, 16, 24]].forEach(([x, y, r, bx, by, bw, bh]) => { c.beginPath(); c.arc(x, y, r, 0, 7); c.fill(); c.beginPath(); c.roundRect(bx, by, bw, bh, [12, 12, 3, 3]); c.fill(); }); },
    shop:   c => { c.fillRect(18, 44, 64, 42); c.beginPath(); c.moveTo(12, 30); c.lineTo(22, 14); c.lineTo(78, 14); c.lineTo(88, 30); c.lineTo(88, 40); c.lineTo(12, 40); c.closePath(); c.fill(); c.globalCompositeOperation = 'destination-out'; for (let x = 24; x < 88; x += 19) c.fillRect(x, 14, 4, 26); c.fillRect(28, 54, 20, 32); c.fillRect(56, 54, 18, 16); c.globalCompositeOperation = 'source-over'; },
    crane:  c => { c.fillRect(30, 10, 8, 80); c.fillRect(10, 18, 80, 7); c.fillRect(16, 84, 36, 8); c.lineWidth = 2.5; c.beginPath(); c.moveTo(34, 8); c.lineTo(12, 22); c.moveTo(34, 8); c.lineTo(86, 20); c.moveTo(78, 25); c.lineTo(78, 52); c.stroke(); c.fillRect(70, 52, 16, 14); c.fillRect(56, 70, 34, 20); },
    truck:  c => { c.fillRect(8, 30, 54, 40); c.beginPath(); c.moveTo(64, 40); c.lineTo(80, 40); c.lineTo(92, 56); c.lineTo(92, 70); c.lineTo(64, 70); c.closePath(); c.fill(); c.globalCompositeOperation = 'destination-out'; c.beginPath(); c.arc(26, 72, 10, 0, 7); c.arc(78, 72, 10, 0, 7); c.fill(); c.fillRect(70, 45, 10, 10); c.globalCompositeOperation = 'source-over'; c.beginPath(); c.arc(26, 72, 7, 0, 7); c.fill(); c.beginPath(); c.arc(78, 72, 7, 0, 7); c.fill(); },
  };
  if (!CanvasRenderingContext2D.prototype.roundRect) CanvasRenderingContext2D.prototype.roundRect = function (x, y, w, h) { this.rect(x, y, w, h); };

  const noktaKur = cv => {
    const ikon = IKON[cv.dataset.noktalar]; if (!ikon) return;
    const c = cv.getContext('2d'); let W, H, noktalar = [], fare = null, guc = 0;
    const olc = () => {
      const r = cv.getBoundingClientRect(); W = r.width; H = r.height; if (!W) return;
      cv.width = W * dpr; cv.height = H * dpr; c.setTransform(dpr, 0, 0, dpr, 0, 0);
      const boy = Math.min(W, H) * .62, ox = (W - boy) / 2 + (cv.classList.contains('noktalar-foto') ? -W * .25 : 0), oy = (H - boy) / 2;
      const o = d.createElement('canvas'); o.width = W; o.height = H; const oc = o.getContext('2d');
      oc.fillStyle = oc.strokeStyle = '#fff'; oc.translate(ox, oy); oc.scale(boy / 100, boy / 100); ikon(oc);
      const veri = oc.getImageData(0, 0, W, H).data, aralik = Math.max(6, Math.round(Math.min(W, H) / 26));
      noktalar = [];
      for (let y = aralik / 2; y < H; y += aralik) for (let x = aralik / 2; x < W; x += aralik) {
        const a = veri[(Math.floor(y) * Math.floor(W) + Math.floor(x)) * 4 + 3] / 255;
        noktalar.push({ x, y, a, m: Math.hypot(x - W / 2, y - H / 2) });
      }
      cv.__aralik = aralik;
    };
    olc(); addEventListener('resize', olc);
    const ana = cv.closest('.kart,.brans-foto') || cv;
    if (!dokunmatik) {
      ana.addEventListener('mousemove', e => { const r = cv.getBoundingClientRect(); fare = { x: e.clientX - r.left, y: e.clientY - r.top }; });
      ana.addEventListener('mouseleave', () => { fare = null; });
    }
    kaydet(cv, { ciz: s => {
      if (!noktalar.length) return;
      guc += ((fare ? 1 : 0) - guc) * .08;
      c.clearRect(0, 0, W, H);
      const R = cv.__aralik * .5;
      for (const n of noktalar) {
        const dalga = .5 + .5 * Math.sin(s * 2.2 - n.m * .045);
        let r = n.a > .4 ? R * (.55 + .45 * dalga) : R * .13 * (.4 + dalga);
        let al = n.a > .4 ? .95 : .22 + .12 * dalga;
        if (guc > .01 && fare) { const u = Math.hypot(n.x - fare.x, n.y - fare.y), etki = Math.max(0, 1 - u / 90) * guc; r += R * .45 * etki; al = Math.min(1, al + etki * .6); }
        c.globalAlpha = al; c.fillStyle = '#fff';
        c.beginPath(); c.arc(n.x, n.y, Math.max(.4, r), 0, 6.283); c.fill();
      }
      c.globalAlpha = 1;
    } });
  };
  $$('canvas[data-noktalar]').forEach(noktaKur);

  /* giriş zeminindeki geniş nokta alanı */
  $$('canvas[data-alan-noktalar]').forEach(cv => {
    const c = cv.getContext('2d'); let W, H;
    const olc = () => { W = cv.offsetWidth; H = cv.offsetHeight; cv.width = W * dpr; cv.height = H * dpr; c.setTransform(dpr, 0, 0, dpr, 0, 0); };
    olc(); addEventListener('resize', olc);
    const A = 22;
    kaydet(cv, { ciz: s => {
      c.clearRect(0, 0, W, H); c.fillStyle = '#b9ccff';
      const mx = W * .78, my = H * .2;
      for (let y = A / 2; y < H; y += A) for (let x = A / 2; x < W; x += A) {
        const u = Math.hypot(x - mx, y - my) / Math.max(W, H);
        const sol = Math.max(0, 1 - u * 1.9); if (sol <= 0) continue;
        const dalga = .5 + .5 * Math.sin(s * 1.6 - u * 22);
        c.globalAlpha = sol * (.18 + .5 * dalga);
        c.beginPath(); c.arc(x, y, .6 + 1.5 * dalga * sol, 0, 6.283); c.fill();
      }
      c.globalAlpha = 1;
    } });
  });

  /* ---------- 11. Paralaks ve fotoğraf şeridi ---------- */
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

  /* ---------- 12. Harita ---------- */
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
