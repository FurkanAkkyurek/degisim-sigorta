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
    const t = e.target; io.unobserve(t);
    if (t.__perde) { t.__perde.forEach(p => p.classList.add('gorundu')); if (!t.matches('[data-belir],[data-kelime],[data-rulo]')) return; }
    const el = t; el.classList.add('gorundu');
    if (el.matches('[data-rulo]')) ruloCevir(el);
    $$('[data-rulo]', el).forEach(ruloCevir);
  }), { threshold: .04, rootMargin: '0px 0px 8% 0px' });
  const izle = () => $$('[data-belir],[data-kelime],[data-rulo],[data-perde]').forEach(el => {
    if (el.closest('.giris-metin,.sayfa-bas-ic')) return;
    // perdeli öğe kendini kırptığı için görünürlüğü üst öğesinden izlenir
    if (el.matches('[data-perde]') && el.parentElement) { const u = el.parentElement; (u.__perde = u.__perde || []).push(el); io.observe(u); return; }
    io.observe(el);
  });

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
  const menuAyarla = acik => { html.classList.toggle('menu-acik', acik); ac && ac.setAttribute('aria-expanded', acik); b.style.overflow = acik ? 'hidden' : ''; };
  ac && ac.addEventListener('click', () => menuAyarla(!html.classList.contains('menu-acik')));
  addEventListener('keydown', e => { if (e.key === 'Escape') menuAyarla(false); });
  $$('[data-mobil-menu] a').forEach(a => a.addEventListener('click', () => menuAyarla(false)));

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
    const SURE = +(slider.dataset.sure || 2000); let simdi = 0, zaman = null, durdu = false;
    slider.style.setProperty('--sure', SURE + 'ms');
    const git = n => {
      n = (n + slaytlar.length) % slaytlar.length; if (n === simdi && slaytlar[n].classList.contains('aktif')) return;
      const eski = slaytlar[simdi];
      eski.classList.remove('aktif'); eski.classList.add('cikan');
      setTimeout(() => eski.classList.remove('cikan'), 900);
      slaytlar[n].classList.add('aktif');
      cubuklar.forEach((c, k) => { c.classList.remove('aktif'); c.classList.toggle('gecti', k < n); });
      void cubuklar[n].offsetWidth; cubuklar[n].classList.add('aktif');
      simdi = n; ucanHedefle(); kur();
    };
    // Kare tabanlı zamanlayıcı: fare slider'ın üstündeyken de akar, sekme gizliyken bekler
    let basT = performance.now(), basladi = false;
    const kur = () => { basT = performance.now(); };
    const tik = t => {
      if (basladi && !d.hidden && !azHareket && t - basT >= SURE) git(simdi + 1);
      requestAnimationFrame(tik);
    };
    requestAnimationFrame(tik);
    d.addEventListener('visibilitychange', () => { if (!d.hidden) { kur(); const a = cubuklar[simdi]; a.classList.remove('aktif'); void a.offsetWidth; a.classList.add('aktif'); } });
    cubuklar.forEach((c, k) => c.addEventListener('click', () => git(k)));
    slider.querySelector('[data-onceki]').addEventListener('click', () => git(simdi - 1));
    slider.querySelector('[data-sonraki]').addEventListener('click', () => git(simdi + 1));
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
    const mobil = () => innerWidth < 860;
    kaydet(alan, { ciz: s => {
      if (!b.classList.contains('hazir')) return;
      fareH.x += (fare.x - fareH.x) * .05; fareH.y += (fare.y - fareH.y) * .05;
      if (mobil()) {
        // Mobil: etiketler yazının altındaki bantta iki sıra halinde sağdan sola süzülür
        const sira = [[], []];
        veri.forEach((v, k) => sira[k % 2].push(v));
        sira.forEach((liste, r) => {
          let toplam = 0; liste.forEach(v => { toplam += (v.u.__w || 120) + 12; });
          const genis = Math.max(toplam, W + 200);
          let x = 0;
          liste.forEach(v => {
            const w = (v.u.__w || 120) + 12;
            let px = (x - s * (r ? 22 : 30) + (r ? 60 : 0)) % genis; if (px < 0) px += genis; px -= 180;
            const py = r * 44 + Math.sin(s * 1.4 + v.ph) * 3;
            const on = v.u.classList.contains('one');
            v.u.style.transform = `translate3d(${px.toFixed(1)}px,${py.toFixed(1)}px,0) scale(${on ? 1.04 : .94})`;
            v.u.style.setProperty('--op', on ? 1 : .82);
            v.u.style.zIndex = on ? 5 : 1;
            x += w;
          });
        });
        return;
      }
      veri.forEach(v => {
        const hiz = azHareket ? 1 : .06;
        v.x += (v.tx - v.x) * hiz; v.y += (v.ty - v.y) * hiz; v.zs = (v.zs ?? v.z) + (v.z - (v.zs ?? v.z)) * .08;
        const sal = azHareket ? 0 : 1;
        const px = v.x * (W - v.u.__w) + Math.sin(s * v.hz + v.ph) * 16 * sal - fareH.x * 60 * v.zs;
        const py = v.y * (H - v.u.__h) + Math.cos(s * v.hz * .8 + v.ph) * 12 * sal - fareH.y * 40 * v.zs;
        const rot = Math.sin(s * v.hz * .6 + v.ph) * 3 * sal;
        v.u.style.transform = `translate3d(${px.toFixed(1)}px,${py.toFixed(1)}px,0) rotate(${rot.toFixed(2)}deg) scale(${v.zs.toFixed(3)})`;
        v.u.style.setProperty('--op', Math.min(1, .62 + (v.zs - .7) * 1.1).toFixed(2));
        v.u.style.zIndex = Math.round(v.zs * 100);
      });
    } });
    window.__sliderBasla = () => { cubuklar[0].classList.add('aktif'); basladi = true; kur(); };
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
      const ik = ad => (d.querySelector(`[data-ikon-sablon="${ad}"]`) || {}).innerHTML || '';
      const yor = harita.dataset.yorunge ? `<span class="pin-radar"></span><div class="pin-yorunge"><span>${ik('car')}</span><span>${ik('house')}</span><span>${ik('heart')}</span><span>${ik('shop')}</span></div>` : '';
      L.marker([lat, lng], { icon: L.divIcon({ className: '', html: `${yor}<div class="pin"><span class="pin-halka"></span><div class="pin-ic">${isaret}</div></div><span class="harita-balon">${harita.dataset.balon || ''}</span>`, iconSize: [46, 46], iconAnchor: [23, 50] }), zIndexOffset: 100 }).addTo(m);
      if (innerWidth < 620) m.panBy([0, -40]);
      // Pinin etrafında dolaşan küçük araç
      if (harita.dataset.yorunge && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const arac = L.marker([lat, lng], { icon: L.divIcon({ className: '', html: `<span class="harita-arac">${ik('car')}</span>`, iconSize: [30, 30], iconAnchor: [15, 15] }), interactive: false }).addTo(m);
        const R = .0016, t0 = performance.now();
        const don = t => { const a = (t - t0) / 6000 * 6.283; arac.setLatLng([lat + Math.sin(a) * R * .8, lng + Math.cos(a) * R]); requestAnimationFrame(don); };
        requestAnimationFrame(don);
        // Görünür olunca şehirden ofise doğru uç
        m.setView([lat, lng], 14);
        new IntersectionObserver((es, o) => { if (es[0].isIntersecting) { m.flyTo([lat, lng], 17, { duration: 2.2 }); o.disconnect(); } }, { threshold: .4 }).observe(harita);
      }
    };
    kur();
  }
})();

/* =========================================================
   v1.2 — form, sekmeler, nöron ağı, kaset rafı, oyun
   ========================================================= */
(() => {
  'use strict';
  const d = document, $$ = (s, k = d) => [...k.querySelectorAll(s)];
  const azHareket = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const dokunmatik = matchMedia('(hover: none)').matches;
  const dpr = Math.min(window.devicePixelRatio || 1, 2);
  const sorgu = new URLSearchParams(location.search);
  if (!CanvasRenderingContext2D.prototype.roundRect) CanvasRenderingContext2D.prototype.roundRect = function (x, y, w, h) { this.rect(x, y, w, h); };

  /* ---------- Teklif formu: branş seçimi, ön doldurma, aynı sayfaya kaydırma ---------- */
  const form = d.querySelector('[data-teklif-form]');
  const bransSec = brans => {
    if (!form || !brans) return;
    const liste = form.querySelector('[data-brans-liste]');
    if (![...liste.options].some(o => o.value === brans)) return;
    liste.value = brans;
    $$('[data-brans-sec]', form).forEach(btn => { const on = btn.dataset.bransSec === brans; btn.classList.toggle('secili', on); btn.setAttribute('aria-pressed', on); });
  };
  const formaGit = brans => {
    bransSec(brans);
    form.scrollIntoView({ behavior: azHareket ? 'auto' : 'smooth', block: 'center' });
    form.classList.remove('vurgu'); void form.offsetWidth; form.classList.add('vurgu');
    setTimeout(() => { const ad = form.querySelector('input[name="ad"]'); ad && ad.focus({ preventScroll: true }); }, 650);
  };
  if (form) {
    $$('[data-brans-sec]', form).forEach(btn => btn.addEventListener('click', () => bransSec(btn.dataset.bransSec)));
    form.querySelector('[data-brans-liste]').addEventListener('change', e => bransSec(e.target.value));
    if (sorgu.get('brans')) bransSec(sorgu.get('brans'));
    const kod = sorgu.get('kod') || (() => { try { return sessionStorage.getItem('ds_kod'); } catch (e) { return null; } })();
    if (kod && /^[A-Z0-9-]{4,24}$/.test(kod)) {
      const alan = form.querySelector('[data-kod-alan]'); alan.hidden = false;
      form.querySelector('[data-kod-input]').value = kod;
    }
    // Aynı sayfadaki teklif bağlantıları forma kaydırır ve branşı aktarır
    d.addEventListener('click', e => {
      const a = e.target.closest('a'); if (!a) return;
      const href = a.getAttribute('href') || '';
      if (!/#teklif$/.test(href) && !a.dataset.brans) return;
      if (a.dataset.brans && !/#teklif$/.test(href)) return;
      e.preventDefault();
      formaGit(a.dataset.brans || new URL(a.href, location.href).searchParams.get('brans'));
    });
    if (location.hash === '#teklif') setTimeout(() => formaGit(sorgu.get('brans')), 400);
  }

  /* ---------- Hasar sekmeleri ---------- */
  $$('[data-sekmeler]').forEach(k => {
    const dug = $$('[data-sekme]', k);
    dug.forEach(btn => btn.addEventListener('click', () => {
      dug.forEach(x => { x.classList.toggle('secili', x === btn); x.setAttribute('aria-selected', x === btn); });
      $$('[data-sekme-icerik]', k).forEach(p => {
        const on = p.dataset.sekmeIcerik === btn.dataset.sekme; p.hidden = !on;
        if (on) $$('li', p).forEach((li, n) => { li.style.animation = 'none'; void li.offsetWidth; li.style.animation = ''; li.style.setProperty('--n', n); });
      });
    }));
    $$('[data-sekme-icerik] li', k).forEach((li, n) => li.style.setProperty('--n', n % 6));
  });

  /* ---------- Adım çizgisi kaydırmayla dolar ---------- */
  const adimlar = d.querySelector('[data-adimlar]');
  if (adimlar) {
    const g = () => { const r = adimlar.getBoundingClientRect(); const p = Math.min(1, Math.max(0, (innerHeight * .75 - r.top) / r.height)); adimlar.style.setProperty('--ilerle', p.toFixed(3)); };
    addEventListener('scroll', g, { passive: true }); g();
  }

  /* ---------- Kart eğimi ve mıknatıslı düğmeler (masaüstü) ---------- */
  if (!dokunmatik && !azHareket) {
    $$('[data-egim]').forEach(k => {
      k.addEventListener('mousemove', e => {
        const r = k.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
        k.style.transform = `translateY(-6px) rotateX(${(-y * 5).toFixed(2)}deg) rotateY(${(x * 6).toFixed(2)}deg)`;
      });
      k.addEventListener('mouseleave', () => { k.style.transform = ''; });
    });
    $$('[data-miknatis]').forEach(m => {
      m.addEventListener('mousemove', e => { const r = m.getBoundingClientRect(); m.style.transform = `translate(${((e.clientX - r.left - r.width / 2) * .25).toFixed(1)}px,${((e.clientY - r.top - r.height / 2) * .35).toFixed(1)}px)`; });
      m.addEventListener('mouseleave', () => { m.style.transform = ''; });
    });
  }

  /* ---------- Ortak görünürlük ---------- */
  const gorunur = (el, fn) => new IntersectionObserver(es => fn(es[0].isIntersecting), { rootMargin: '100px' }).observe(el);

  /* ---------- Nöron ağı: ortada Değişim Sigorta, dallarda hizmetler ---------- */
  $$('[data-noron]').forEach(kok => {
    const cv = kok.querySelector('[data-noron-tuval]'), c = cv.getContext('2d');
    const dugumler = $$('[data-dugum]', kok);
    let W, H, cx, cy, acik = false, t0 = performance.now(), sonDarbe = 0, secili = -1;
    const rnd = (a, b) => a + Math.random() * (b - a);
    const dallar = [], kivilcim = [], darbeler = [];
    const RENK = ['#e3b65e', '#ff9b4a', '#b48cff', '#f3dca8'];
    const kur = () => {
      const r = kok.getBoundingClientRect(); W = r.width; H = r.height; cx = W / 2; cy = H / 2;
      cv.width = W * dpr; cv.height = H * dpr; c.setTransform(dpr, 0, 0, dpr, 0, 0);
      const dar = W < 620, n = dugumler.length;
      dugumler.forEach((el, i) => {
        const a = -Math.PI / 2 + i / n * Math.PI * 2;
        const rx = dar ? W * .36 : Math.min(W * .4, 520), ry = dar ? H * .42 : H * .4;
        el.__x = cx + Math.cos(a) * rx * (dar && i % 2 ? .78 : 1);
        el.__y = cy + Math.sin(a) * ry * (dar && i % 2 ? .82 : 1);
        el.__ph = i * 1.7;
      });
      dallar.length = 0;
      dugumler.forEach((el, i) => {
        const dx = el.__x - cx, dy = el.__y - cy, L = Math.hypot(dx, dy), nx = -dy / L, ny = dx / L;
        const ikizler = [];
        for (let k = 0; k < 3; k++) ikizler.push({ t: rnd(.25, .75), uz: rnd(30, 90), aci: rnd(-.9, .9), ph: rnd(0, 6) });
        dallar.push({ el, i, nx, ny, L, bk: rnd(-.25, .25), ph: rnd(0, 6), ikizler });
      });
      for (let k = 0; k < 18; k++) dallar.push({ serbest: true, a: rnd(0, 6.28), L: rnd(60, Math.min(W, H) * .32), ph: rnd(0, 6), bk: rnd(-.4, .4) });
      kivilcim.length = 0;
      for (let k = 0; k < (dar ? 40 : 80); k++) kivilcim.push({ x: rnd(0, W), y: rnd(0, H), r: rnd(.6, 2.2), ph: rnd(0, 6), hz: rnd(.3, 1.2), vx: rnd(-6, 6), vy: rnd(-6, 6) });
    };
    // Bir dalın t konumundaki noktası (kontrol noktası zamanla salınır)
    const nokta = (dal, t, s) => {
      if (dal.serbest) {
        const ex = cx + Math.cos(dal.a) * dal.L, ey = cy + Math.sin(dal.a) * dal.L;
        const kx = cx + Math.cos(dal.a + dal.bk + Math.sin(s * .6 + dal.ph) * .15) * dal.L * .55, ky = cy + Math.sin(dal.a + dal.bk + Math.sin(s * .6 + dal.ph) * .15) * dal.L * .55;
        const u = 1 - t; return [u * u * cx + 2 * u * t * kx + t * t * ex, u * u * cy + 2 * u * t * ky + t * t * ey];
      }
      const ex = dal.el.__x + Math.sin(s * .8 + dal.el.__ph) * 6, ey = dal.el.__y + Math.cos(s * .7 + dal.el.__ph) * 5;
      const sal = (dal.bk + Math.sin(s * .55 + dal.ph) * .12) * dal.L;
      const mx = (cx + ex) / 2 + dal.nx * sal, my = (cy + ey) / 2 + dal.ny * sal;
      const u = 1 - t; return [u * u * cx + 2 * u * t * mx + t * t * ex, u * u * cy + 2 * u * t * my + t * t * ey];
    };
    const yolCiz = (dal, s, adim = 24) => { c.beginPath(); for (let k = 0; k <= adim; k++) { const [x, y] = nokta(dal, k / adim, s); k ? c.lineTo(x, y) : c.moveTo(x, y); } c.stroke(); };
    const ciz = now => {
      if (!acik) return requestAnimationFrame(ciz);
      const s = (now - t0) / 1000;
      c.clearRect(0, 0, W, H);
      // kıvılcımlar
      kivilcim.forEach(k => {
        k.x += k.vx * .016; k.y += k.vy * .016; if (k.x < 0) k.x = W; if (k.x > W) k.x = 0; if (k.y < 0) k.y = H; if (k.y > H) k.y = 0;
        c.globalAlpha = .25 + .45 * (.5 + .5 * Math.sin(s * k.hz * 3 + k.ph));
        c.fillStyle = '#7fe9ff'; c.beginPath(); c.arc(k.x, k.y, k.r, 0, 6.283); c.fill();
      });
      c.globalCompositeOperation = 'lighter';
      // dallar
      dallar.forEach(dal => {
        const yan = !dal.serbest && dal.i === secili;
        c.strokeStyle = yan ? 'rgba(227,182,94,.18)' : 'rgba(80,140,255,.10)'; c.lineWidth = yan ? 7 : 5; yolCiz(dal, s, 18);
        c.strokeStyle = yan ? 'rgba(243,220,168,.95)' : dal.serbest ? 'rgba(110,170,255,.35)' : 'rgba(120,180,255,.65)'; c.lineWidth = dal.serbest ? .8 : yan ? 1.8 : 1.2; yolCiz(dal, s);
        if (!dal.serbest) dal.ikizler.forEach(k => {
          const [x, y] = nokta(dal, k.t, s), [x2, y2] = nokta(dal, Math.min(1, k.t + .02), s);
          const a = Math.atan2(y2 - y, x2 - x) + k.aci + Math.sin(s * .9 + k.ph) * .2;
          c.strokeStyle = 'rgba(110,170,255,.4)'; c.lineWidth = .7; c.beginPath(); c.moveTo(x, y);
          c.quadraticCurveTo(x + Math.cos(a) * k.uz * .6, y + Math.sin(a) * k.uz * .6, x + Math.cos(a + .3) * k.uz, y + Math.sin(a + .3) * k.uz); c.stroke();
        });
      });
      // darbeler (sinir uyarıları)
      if (!azHareket && now - sonDarbe > (secili >= 0 ? 90 : 220)) {
        sonDarbe = now;
        const hedef = secili >= 0 && Math.random() < .7 ? dallar[secili] : dallar[Math.floor(Math.random() * dugumler.length)];
        darbeler.push({ dal: hedef, t: 0, hiz: rnd(.45, .8), renk: RENK[Math.floor(Math.random() * RENK.length)], ters: Math.random() < .25 });
      }
      for (let k = darbeler.length - 1; k >= 0; k--) {
        const p = darbeler[k]; p.t += p.hiz * .016;
        if (p.t >= 1) { if (!p.ters) { p.dal.el.classList.add('yanik'); setTimeout(() => p.dal.el.classList.remove('yanik'), 260); } darbeler.splice(k, 1); continue; }
        const tt = p.ters ? 1 - p.t : p.t, [x, y] = nokta(p.dal, tt, s);
        const g = c.createRadialGradient(x, y, 0, x, y, 14); g.addColorStop(0, p.renk); g.addColorStop(1, 'rgba(0,0,0,0)');
        c.globalAlpha = 1; c.fillStyle = g; c.beginPath(); c.arc(x, y, 14, 0, 6.283); c.fill();
        c.fillStyle = '#fff'; c.beginPath(); c.arc(x, y, 1.8, 0, 6.283); c.fill();
      }
      // çekirdek
      const nabiz = .5 + .5 * Math.sin(s * 2.2), R = Math.min(W, H) * (W < 620 ? .13 : .1);
      let g = c.createRadialGradient(cx, cy, 0, cx, cy, R * 2.6); g.addColorStop(0, 'rgba(90,150,255,.55)'); g.addColorStop(1, 'rgba(0,0,0,0)');
      c.globalAlpha = .7 + .3 * nabiz; c.fillStyle = g; c.beginPath(); c.arc(cx, cy, R * 2.6, 0, 6.283); c.fill();
      g = c.createRadialGradient(cx - R * .3, cy - R * .3, R * .1, cx, cy, R); g.addColorStop(0, '#bfe0ff'); g.addColorStop(.45, '#3d7bff'); g.addColorStop(1, 'rgba(20,60,200,.15)');
      c.globalAlpha = 1; c.fillStyle = g; c.beginPath(); c.arc(cx, cy, R, 0, 6.283); c.fill();
      c.strokeStyle = 'rgba(200,230,255,.5)'; c.lineWidth = 1;
      for (let k = 0; k < 3; k++) { c.beginPath(); c.ellipse(cx, cy, R * (1.15 + k * .22 + nabiz * .04), R * (.9 + k * .18), s * (.3 + k * .15) + k, 0, 6.283); c.stroke(); }
      c.globalCompositeOperation = 'source-over'; c.globalAlpha = 1;
      // düğüm etiketleri
      dugumler.forEach(el => {
        const ew = el.offsetWidth, m = 8;
        let x = el.__x + Math.sin(s * .8 + el.__ph) * 6; const y = el.__y + Math.cos(s * .7 + el.__ph) * 5;
        x = Math.max(ew / 2 + m, Math.min(W - ew / 2 - m, x)); // etiket ekrandan taşmasın
        el.style.transform = `translate3d(${(x - ew / 2).toFixed(1)}px,${(y - el.offsetHeight / 2).toFixed(1)}px,0)`;
      });
      requestAnimationFrame(ciz);
    };
    dugumler.forEach((el, i) => { el.addEventListener('mouseenter', () => { secili = i; }); el.addEventListener('mouseleave', () => { secili = -1; }); el.addEventListener('focus', () => { secili = i; }); el.addEventListener('blur', () => { secili = -1; }); });
    kur(); addEventListener('resize', () => { clearTimeout(kok.__r); kok.__r = setTimeout(kur, 150); });
    gorunur(kok, v => { acik = v; });
    requestAnimationFrame(ciz);
  });

  /* ---------- Kaset rafı ---------- */
  $$('[data-raf]').forEach(kok => {
    const sahne = kok.querySelector('[data-raf-sahne]'), kasetler = $$('[data-kaset]', sahne);
    const detaylar = $$('[data-raf-detay]', kok), zaman = $$('[data-raf-git]', kok);
    let idx = 0, oto = null, el = false;
    const yerles = () => {
      const dar = innerWidth < 620, kapak = dar ? 230 : 310, sirt = dar ? 54 : 78, ara = dar ? 7 : 12;
      kasetler.forEach((k, i) => {
        let o = i - idx; const n = kasetler.length;
        if (o > n / 2) o -= n; if (o < -n / 2) o += n;
        const m = Math.abs(o), yon = Math.sign(o);
        const x = m === 0 ? 0 : yon * (kapak / 2 + ara + (m - 1) * (sirt + ara) + sirt / 2) * (1 - m * .015);
        const z = -Math.pow(m, 1.35) * 28, ry = -yon * Math.min(m * 9, 46), y = m * m * 1.2;
        k.style.transform = `translate3d(${x.toFixed(1)}px,${y.toFixed(1)}px,${z.toFixed(1)}px) rotateY(${ry}deg)`;
        k.style.zIndex = 50 - m; k.style.filter = m > 4 ? `brightness(${1 - (m - 4) * .12})` : '';
        k.classList.toggle('orta', m === 0);
        k.setAttribute('aria-current', m === 0 ? 'true' : 'false');
      });
      const s = kasetler[idx].dataset.kaset;
      detaylar.forEach(dt => { dt.hidden = dt.dataset.rafDetay !== s; });
      zaman.forEach((z, i) => z.classList.toggle('aktif', i === idx));
    };
    const git = n => { idx = (n + kasetler.length) % kasetler.length; yerles(); };
    const otoKur = () => { clearInterval(oto); if (!azHareket) oto = setInterval(() => { if (el) git(idx + 1); }, 3500); };
    kasetler.forEach((k, i) => k.addEventListener('click', () => { if (k.__surukledi) return; git(i); otoKur(); }));
    zaman.forEach((z, i) => z.addEventListener('click', () => { git(i); otoKur(); }));
    kok.querySelector('[data-raf-onceki]').addEventListener('click', () => { git(idx - 1); otoKur(); });
    kok.querySelector('[data-raf-sonraki]').addEventListener('click', () => { git(idx + 1); otoKur(); });
    let x0 = null, adim = 0;
    sahne.addEventListener('pointerdown', e => { x0 = e.clientX; adim = 0; sahne.classList.add('suruk'); kasetler.forEach(k => { k.__surukledi = false; }); });
    addEventListener('pointermove', e => { if (x0 === null) return; const dx = e.clientX - x0; const yeni = Math.trunc(-dx / 60); if (yeni !== adim) { git(idx + (yeni - adim)); adim = yeni; kasetler.forEach(k => { k.__surukledi = true; }); } });
    addEventListener('pointerup', () => { if (x0 !== null) { x0 = null; sahne.classList.remove('suruk'); otoKur(); } });
    let tekerSon = 0;
    sahne.addEventListener('wheel', e => { if (Math.abs(e.deltaX) < Math.abs(e.deltaY)) return; e.preventDefault(); const t = performance.now(); if (t - tekerSon < 220) return; tekerSon = t; git(idx + (e.deltaX > 0 ? 1 : -1)); otoKur(); }, { passive: false });
    addEventListener('keydown', e => { if (!el) return; if (e.key === 'ArrowRight') git(idx + 1); if (e.key === 'ArrowLeft') git(idx - 1); });
    sahne.addEventListener('mouseenter', () => clearInterval(oto)); sahne.addEventListener('mouseleave', otoKur);
    gorunur(kok, v => { el = v; });
    yerles(); addEventListener('resize', yerles); otoKur();
  });

  /* ---------- Oyun: trafikte engellerden kaç, bitişe ulaş ---------- */
  $$('[data-oyun]').forEach(kok => {
    const cv = kok.querySelector('[data-oyun-tuval]'), c = cv.getContext('2d');
    const W = 420, H = 640; cv.width = W * dpr; cv.height = H * dpr; c.setTransform(dpr, 0, 0, dpr, 0, 0);
    const SURE = +kok.dataset.sure || 40, ONEK = kok.dataset.onek || 'DEGISIM';
    const perde = kok.querySelector('[data-oyun-perde]'), ilerleme = kok.querySelector('[data-oyun-ilerleme]'), sayac = kok.querySelector('[data-oyun-sayac]');
    const ekran = ad => { perde.classList.remove('gizli'); $$('[data-ekran]', perde).forEach(e => { e.hidden = e.dataset.ekran !== ad; }); };
    const YOL_X = 70, YOL_W = 280, SERIT = YOL_W / 3, serX = n => YOL_X + SERIT * n + SERIT / 2;
    let durum = 'bekle', oyuncu, engeller, gecen, hiz, sonUret, serit, sars, parcacik, son;
    const sifirla = () => { oyuncu = { serit: 1, x: serX(1), y: H - 110, w: 46, h: 82 }; engeller = []; gecen = 0; hiz = 250; sonUret = 0; serit = 0; sars = 0; parcacik = []; };
    const RENKLER = ['#d24b4b', '#6d95ff', '#f3f3f3', '#3cb371', '#9b59b6'];
    const uret = () => {
      const p = gecen / SURE; if (p > .9) return;
      const bos = Math.floor(Math.random() * 3);
      const sayi = p > .35 && Math.random() < .45 ? 2 : 1;
      const seritler = [0, 1, 2].filter(n => n !== bos).sort(() => Math.random() - .5).slice(0, sayi);
      seritler.forEach(n => {
        const tur = Math.random(); let e;
        if (tur < .6) e = { tip: 'arac', w: 48, h: 86, renk: RENKLER[Math.floor(Math.random() * RENKLER.length)], hizEk: Math.random() * 60 };
        else if (tur < .82) e = { tip: 'duba', w: 26, h: 34, hizEk: 0 };
        else e = { tip: 'cukur', w: 58, h: 34, hizEk: 0 };
        e.x = serX(n); e.y = -e.h - Math.random() * 40; engeller.push(e);
      });
    };
    const arac = (x, y, w, h, renk, oyuncuMu) => {
      c.save(); c.translate(x, y);
      c.fillStyle = 'rgba(0,0,0,.25)'; c.beginPath(); c.roundRect(-w / 2 + 4, -h / 2 + 6, w, h, 10); c.fill();
      c.fillStyle = renk; c.beginPath(); c.roundRect(-w / 2, -h / 2, w, h, 11); c.fill();
      c.fillStyle = 'rgba(20,30,50,.75)';
      const on = oyuncuMu ? -h / 2 + 16 : h / 2 - 34;
      c.beginPath(); c.roundRect(-w / 2 + 6, on, w - 12, 18, 5); c.fill();
      c.beginPath(); c.roundRect(-w / 2 + 7, oyuncuMu ? h / 2 - 26 : -h / 2 + 12, w - 14, 12, 4); c.fill();
      c.fillStyle = oyuncuMu ? '#fff6c8' : '#ffdf8a';
      const fy = oyuncuMu ? -h / 2 + 2 : h / 2 - 6;
      c.fillRect(-w / 2 + 5, fy, 9, 4); c.fillRect(w / 2 - 14, fy, 9, 4);
      if (oyuncuMu) { c.fillStyle = '#0b2a6b'; c.font = '600 9px Geist, sans-serif'; c.textAlign = 'center'; c.fillText('DS', 0, 8); }
      c.restore();
    };
    const ciz = () => {
      // çim ve ağaçlar
      c.fillStyle = '#3d7a3a'; c.fillRect(0, 0, W, H);
      c.fillStyle = '#356d33';
      for (let y = -80; y < H + 80; y += 80) { const yy = (y + serit * .9) % (H + 80); c.fillRect(0, yy, YOL_X - 10, 40); c.fillRect(YOL_X + YOL_W + 10, yy + 40, W, 40); }
      c.fillStyle = '#2d5e2b';
      for (let k = 0; k < 6; k++) { const yy = ((k * 130 + serit) % (H + 100)) - 50; c.beginPath(); c.arc(28, yy, 16, 0, 6.283); c.fill(); c.beginPath(); c.arc(W - 28, yy + 60, 18, 0, 6.283); c.fill(); }
      // yol
      c.fillStyle = '#2b3243'; c.fillRect(YOL_X, 0, YOL_W, H);
      c.fillStyle = '#e8e8e8'; c.fillRect(YOL_X, 0, 4, H); c.fillRect(YOL_X + YOL_W - 4, 0, 4, H);
      c.fillStyle = '#f3dca8';
      for (let n = 1; n < 3; n++) for (let y = -60; y < H; y += 60) c.fillRect(YOL_X + SERIT * n - 2, (y + serit) % (H + 60) - 30, 4, 30);
      // bitiş çizgisi
      const p = gecen / SURE;
      if (p > .93) {
        const fy = (p - .93) / .07 * (oyuncu.y + 40) - 40;
        for (let k = 0; k < 14; k++) for (let r = 0; r < 2; r++) { c.fillStyle = (k + r) % 2 ? '#111' : '#fff'; c.fillRect(YOL_X + k * (YOL_W / 14), fy + r * 10, YOL_W / 14, 10); }
      }
      // engeller
      engeller.forEach(e => {
        if (e.tip === 'arac') arac(e.x, e.y, e.w, e.h, e.renk, false);
        else if (e.tip === 'duba') {
          c.fillStyle = '#ff8a1f'; c.beginPath(); c.moveTo(e.x, e.y - e.h / 2); c.lineTo(e.x + e.w / 2, e.y + e.h / 2); c.lineTo(e.x - e.w / 2, e.y + e.h / 2); c.closePath(); c.fill();
          c.fillStyle = '#fff'; c.fillRect(e.x - e.w / 4, e.y, e.w / 2, 5);
        } else { c.fillStyle = '#1c2130'; c.beginPath(); c.ellipse(e.x, e.y, e.w / 2, e.h / 2, 0, 0, 6.283); c.fill(); c.strokeStyle = '#3b4258'; c.lineWidth = 3; c.stroke(); }
      });
      arac(oyuncu.x, oyuncu.y, oyuncu.w, oyuncu.h, '#e3b65e', true);
      parcacik.forEach(q => { c.globalAlpha = Math.max(0, q.o); c.fillStyle = q.r; c.beginPath(); c.arc(q.x, q.y, q.s, 0, 6.283); c.fill(); }); c.globalAlpha = 1;
    };
    const kod = () => { const h = 'ABCDEFGHJKLMNPRSTUVYZ23456789'; let k = ''; for (let i = 0; i < 4; i++) k += h[Math.floor(Math.random() * h.length)]; return `${ONEK}-${k}`; };
    const bitir = kazandi => {
      durum = kazandi ? 'bitti' : 'carpti';
      if (kazandi) {
        const k = kod(); try { sessionStorage.setItem('ds_kod', k); } catch (e) {}
        kok.querySelector('[data-oyun-kod]').textContent = k;
        const a = kok.querySelector('[data-oyun-teklif]'); const u = new URL(a.href, location.href); u.searchParams.set('kod', k); a.href = u.pathname + u.search + u.hash;
        ekran('kazan');
      } else {
        kok.querySelector('[data-oyun-sonuc]').textContent = (document.documentElement.lang === 'en' ? `You made it ${Math.floor(gecen / SURE * 100)}% of the way.` : `Yolun %${Math.floor(gecen / SURE * 100)} kadarını geçtin.`);
        for (let k = 0; k < 26; k++) parcacik.push({ x: oyuncu.x, y: oyuncu.y - 30, vx: (Math.random() - .5) * 320, vy: (Math.random() - .8) * 320, s: 2 + Math.random() * 4, o: 1, r: Math.random() < .5 ? '#ffb347' : '#e3b65e' });
        sars = 14; setTimeout(() => ekran('kaybet'), 650);
      }
    };
    const dongu = t => {
      const dt = Math.min(.033, (t - son) / 1000 || 0); son = t;
      if (durum === 'oyna') {
        gecen += dt; hiz = 250 + Math.min(1, gecen / SURE) * 260; serit = (serit + hiz * dt) % 60000;
        sonUret += dt; const ara = Math.max(.42, 1.1 - gecen / SURE * .7);
        if (sonUret > ara) { sonUret = 0; uret(); }
        oyuncu.x += (serX(oyuncu.serit) - oyuncu.x) * Math.min(1, dt * 14);
        engeller.forEach(e => { e.y += (hiz + (e.tip === 'arac' ? 70 + e.hizEk : 0)) * dt; });
        engeller = engeller.filter(e => e.y < H + 120);
        const o = oyuncu;
        if (engeller.some(e => Math.abs(e.x - o.x) < (e.w + o.w) / 2 - 8 && Math.abs(e.y - o.y) < (e.h + o.h) / 2 - 10)) bitir(false);
        const p = Math.min(1, gecen / SURE); ilerleme.style.width = (p * 100).toFixed(1) + '%'; sayac.textContent = Math.floor(p * 100) + '%';
        if (p >= 1) bitir(true);
      }
      parcacik.forEach(q => { q.x += q.vx * dt; q.y += q.vy * dt; q.vy += 500 * dt; q.o -= dt * 1.2; });
      parcacik = parcacik.filter(q => q.o > 0);
      c.save(); if (sars > 0) { c.translate((Math.random() - .5) * sars, (Math.random() - .5) * sars); sars *= .88; if (sars < .5) sars = 0; }
      ciz(); c.restore();
      requestAnimationFrame(dongu);
    };
    const basla = () => { sifirla(); durum = 'oyna'; perde.classList.add('gizli'); cv.focus && cv.focus(); };
    const yon = n => { if (durum === 'oyna') oyuncu.serit = Math.max(0, Math.min(2, oyuncu.serit + n)); };
    $$('[data-oyun-basla]', kok).forEach(bt => bt.addEventListener('click', basla));
    kok.querySelector('[data-oyun-sol]').addEventListener('click', () => yon(-1));
    kok.querySelector('[data-oyun-sag]').addEventListener('click', () => yon(1));
    addEventListener('keydown', e => {
      if (['ArrowLeft', 'a', 'A'].includes(e.key)) { yon(-1); if (durum === 'oyna') e.preventDefault(); }
      if (['ArrowRight', 'd', 'D'].includes(e.key)) { yon(1); if (durum === 'oyna') e.preventDefault(); }
      if ((e.key === ' ' || e.key === 'Enter') && durum !== 'oyna' && kok.matches(':hover, :focus-within')) basla();
    });
    let tx = null;
    cv.addEventListener('pointerdown', e => { tx = e.clientX; });
    cv.addEventListener('pointerup', e => {
      if (tx === null) return; const dx = e.clientX - tx; tx = null;
      if (Math.abs(dx) > 30) yon(dx > 0 ? 1 : -1);
      else { const r = cv.getBoundingClientRect(); yon(e.clientX - r.left < r.width / 2 ? -1 : 1); }
    });
    d.addEventListener('visibilitychange', () => { son = performance.now(); });
    sifirla(); son = performance.now(); requestAnimationFrame(dongu);
  });
})();

/* =========================================================
   v1.3 — menü işareti, şemsiye imleç, destek düğmesi,
   karşılaştırma, yorum, SSS, açık/kapalı rozeti
   ========================================================= */
(() => {
  'use strict';
  const d = document, $$ = (s, k = d) => [...k.querySelectorAll(s)];
  const azHareket = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fareli = matchMedia('(hover: hover) and (pointer: fine)').matches;

  /* ---------- Menüde kayan işaret ---------- */
  const menu = d.querySelector('[data-menu]');
  if (menu) {
    const isaret = menu.querySelector('.menu-isaret');
    const git = el => { const r = el.getBoundingClientRect(), m = menu.getBoundingClientRect(); isaret.style.width = r.width + 'px'; isaret.style.transform = `translateX(${r.left - m.left}px)`; isaret.style.opacity = 1; };
    $$(':scope > a, :scope > .menu-acilir > a', menu).forEach(a => a.addEventListener('mouseenter', () => git(a)));
    menu.addEventListener('mouseleave', () => { isaret.style.opacity = 0; });
  }

  /* ---------- Şemsiye imleç ve yağmur ---------- */
  const imlec = d.querySelector('[data-imlec]'), yag = d.querySelector('[data-yagmur]');
  if (imlec && fareli && !azHareket) {
    const semsiye = imlec.querySelector('.imlec-semsiye');
    const c = yag.getContext('2d'), dpr = Math.min(devicePixelRatio || 1, 2);
    let W, H, x = -100, y = -100, sx = x, sy = y, onceX = x, aci = 0, damla = [], sicra = [], sonD = 0, hareket = 0;
    const olc = () => { W = innerWidth; H = innerHeight; yag.width = W * dpr; yag.height = H * dpr; c.setTransform(dpr, 0, 0, dpr, 0, 0); };
    olc(); addEventListener('resize', olc);
    addEventListener('mousemove', e => {
      x = e.clientX; y = e.clientY; hareket = performance.now();
      const el = e.target;
      imlec.classList.toggle('uzerinde', !!el.closest('a,button,[role=tab],summary,label'));
      imlec.classList.toggle('gizli', !!el.closest('input,textarea,select,canvas,.leaflet-container'));
      imlec.classList.toggle('koyu', !!el.closest('.slider,.cta,.noron-bolum,.alt,.kampanya-tanitim,.bolum-lacivert,.sayfa-bas,.ofis-kart,.oyun-bolum,.hizli'));
    }, { passive: true });
    d.addEventListener('mouseleave', () => { x = y = -100; });
    const ciz = t => {
      sx += (x - sx) * .18; sy += (y - sy) * .18;
      const hiz = sx - onceX; onceX = sx; aci += (Math.max(-28, Math.min(28, hiz * 2.2)) - aci) * .15;
      imlec.querySelector('.imlec-nokta').style.transform = `translate(${x}px,${y}px)`;
      semsiye.style.transform = `translate(${sx}px,${sy}px) rotate(${aci.toFixed(1)}deg)`;
      // imleç hareket ederken şemsiyenin üstüne yağmur damlaları düşer, şemsiyeye çarpınca sıçrar
      c.clearRect(0, 0, W, H);
      if (t - hareket < 1200 && t - sonD > 70 && x > 0) {
        sonD = t;
        damla.push({ x: sx + (Math.random() - .5) * 46, y: sy - 140 - Math.random() * 60, v: 6 + Math.random() * 3 });
      }
      c.strokeStyle = 'rgba(109,149,255,.7)'; c.lineWidth = 1.4; c.lineCap = 'round';
      for (let i = damla.length - 1; i >= 0; i--) {
        const q = damla[i]; q.y += q.v;
        const ust = sy - 40 + Math.abs(q.x - sx) * .35;
        if (Math.abs(q.x - sx) < 22 && q.y >= ust) {
          for (let k = 0; k < 3; k++) sicra.push({ x: q.x, y: ust, vx: (q.x < sx ? -1 : 1) * (1 + Math.random() * 2), vy: -1.5 - Math.random() * 1.5, o: 1 });
          damla.splice(i, 1); continue;
        }
        if (q.y > sy + 60) { damla.splice(i, 1); continue; }
        c.beginPath(); c.moveTo(q.x, q.y); c.lineTo(q.x, q.y + 9); c.stroke();
      }
      c.fillStyle = 'rgba(109,149,255,.85)';
      for (let i = sicra.length - 1; i >= 0; i--) {
        const p = sicra[i]; p.x += p.vx; p.y += p.vy; p.vy += .25; p.o -= .05;
        if (p.o <= 0) { sicra.splice(i, 1); continue; }
        c.globalAlpha = p.o; c.beginPath(); c.arc(p.x, p.y, 1.6, 0, 6.283); c.fill();
      }
      c.globalAlpha = 1;
      requestAnimationFrame(ciz);
    };
    requestAnimationFrame(ciz);
  }

  /* ---------- Destek düğmesi ve yukarı çık ---------- */
  const fab = d.querySelector('[data-fab]');
  if (fab) {
    const dest = fab.querySelector('[data-destek]'), yuk = fab.querySelector('[data-yukari]');
    dest.addEventListener('click', () => { const a = fab.classList.toggle('acik'); dest.setAttribute('aria-expanded', a); });
    d.addEventListener('click', e => { if (!fab.contains(e.target)) { fab.classList.remove('acik'); dest.setAttribute('aria-expanded', false); } });
    yuk.addEventListener('click', () => scrollTo({ top: 0, behavior: azHareket ? 'auto' : 'smooth' }));
    const g = () => yuk.classList.toggle('gorunur', scrollY > 700);
    addEventListener('scroll', g, { passive: true }); g();
  }

  /* ---------- Karşılaştırma animasyonu ---------- */
  $$('[data-kiyas]').forEach(k => {
    const satir = $$('[data-kiyas-satir]', k), etiket = k.querySelector('[data-kiyas-brans]');
    const branslar = document.documentElement.lang === 'en' ? ['Comprehensive car', 'Traffic', 'DASK', 'Home', 'Health'] : ['Kasko', 'Trafik', 'DASK', 'Konut', 'Sağlık'];
    let tur = 0, gor = false;
    new IntersectionObserver(es => { gor = es[0].isIntersecting; }).observe(k);
    const karistir = () => {
      if (!gor && tur) return;
      etiket.textContent = branslar[tur % branslar.length]; tur++;
      const v = satir.map(() => 35 + Math.random() * 60);
      const sira = v.map((x, i) => i).sort((a, b) => v[a] - v[b]);
      satir.forEach((li, i) => {
        li.querySelector('.kp-cubuk i').style.setProperty('--w', v[i].toFixed(0) + '%');
        li.style.transform = `translateY(${(sira.indexOf(i) - i) * 50}px)`;
        li.classList.toggle('en-iyi', sira[0] === i);
      });
    };
    karistir(); if (!azHareket) setInterval(karistir, 2800);
  });

  /* ---------- Yorum taslağı yazılır, QR kodu ---------- */
  $$('[data-yazi]').forEach(p => {
    const metin = p.dataset.yazi; let i = 0, bekle = 0;
    if (azHareket) { p.textContent = metin; return; }
    setInterval(() => {
      if (bekle > 0) { bekle--; return; }
      i++; if (i > metin.length) { bekle = 40; i = 0; }
      p.textContent = metin.slice(0, i);
    }, 55);
  });
  const qrKur = () => $$('[data-qr]').forEach(el => { if (window.QRCode && !el.firstChild) new QRCode(el, { text: el.dataset.qr, width: 160, height: 160, colorDark: '#0b2a6b', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M }); });
  if (d.querySelector('[data-qr]')) {
    const sc = d.createElement('script'); sc.src = 'https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js'; sc.onload = qrKur; d.head.appendChild(sc);
  }

  /* ---------- SSS: arama, kategori, akordeon ---------- */
  $$('[data-sss]').forEach(k => {
    const ogeler = $$('[data-sss-oge]', k), ara = k.querySelector('[data-sss-ara]'), yok = k.querySelector('[data-sss-yok]');
    let kat = '';
    const tr = s => s.toLocaleLowerCase('tr');
    const suz = () => {
      const q = tr(ara.value.trim()); let n = 0;
      ogeler.forEach(o => { const ok = (!kat || o.dataset.kat === kat) && (!q || tr(o.textContent).includes(q)); o.hidden = !ok; if (ok) n++; });
      yok.hidden = n > 0;
    };
    ara.addEventListener('input', suz);
    $$('[data-sss-kat]', k).forEach(b => b.addEventListener('click', () => { kat = b.dataset.sssKat; $$('[data-sss-kat]', k).forEach(x => x.classList.toggle('secili', x === b)); suz(); }));
    ogeler.forEach(o => {
      const btn = o.querySelector('.sss-soru');
      btn.addEventListener('click', () => {
        const acik = !o.classList.contains('acik');
        ogeler.forEach(x => { x.classList.remove('acik'); x.querySelector('.sss-soru').setAttribute('aria-expanded', false); });
        o.classList.toggle('acik', acik); btn.setAttribute('aria-expanded', acik);
      });
    });
    if (ogeler[0]) { ogeler[0].classList.add('acik'); ogeler[0].querySelector('.sss-soru').setAttribute('aria-expanded', true); }
  });

  /* ---------- Şu an açık mı? ---------- */
  $$('[data-acik-durum]').forEach(el => {
    let kural = {}; try { kural = JSON.parse(el.dataset.saatler || '{}'); } catch (e) {}
    const yaz = () => {
      const s = new Date(new Date().toLocaleString('en-US', { timeZone: 'Europe/Istanbul' }));
      const gun = s.getDay() || 7, dk = s.getHours() * 60 + s.getMinutes(), k = kural[gun];
      const sa = v => { const [h, m] = v.split(':'); return +h * 60 + +m; };
      const acik = k && dk >= sa(k[0]) && dk < sa(k[1]);
      el.classList.toggle('acik', !!acik); el.classList.toggle('kapali', !acik);
      const en = d.documentElement.lang === 'en';
      el.querySelector('b').textContent = acik ? (en ? `Open now · until ${k[1]}` : `Şu an açık · ${k[1]}'e kadar`) : (en ? 'Closed now · call or WhatsApp us' : 'Şu an kapalı · WhatsApp\'tan yazabilirsiniz');
      $$('[data-gun-satir]').forEach(r => { const i = +r.dataset.gunSatir; r.classList.toggle('bugun', (i === 0 && gun <= 5) || (i === 1 && gun === 6) || (i === 2 && gun === 7)); });
    };
    yaz(); setInterval(yaz, 60000);
  });
})();

/* ---------- v1.3: rehber, süreç, kontrol listesi ---------- */
(() => {
  const d = document, $$ = (s, k = d) => [...k.querySelectorAll(s)];
  $$('[data-rehber]').forEach(k => {
    const dug = $$('[data-rehber-durum]', k), satir = $$('[data-rehber-brans]', k), ozet = k.querySelector('[data-rehber-ozet]');
    const guncelle = () => {
      const oner = {};
      dug.filter(b => b.getAttribute('aria-pressed') === 'true').forEach(b => { let o = {}; try { o = JSON.parse(b.dataset.oner); } catch (e) {} Object.entries(o).forEach(([s, n]) => { oner[s] = oner[s] || n; }); });
      const sayi = Object.keys(oner).length;
      k.classList.toggle('secimli', sayi > 0);
      satir.forEach(li => { const s = li.dataset.rehberBrans; li.classList.toggle('oneri', !!oner[s]); li.querySelector('[data-rehber-neden]').textContent = oner[s] || ''; });
      // önerilenleri listenin başına taşı
      const liste = satir[0].parentElement;
      [...satir].sort((a, b) => (oner[b.dataset.rehberBrans] ? 1 : 0) - (oner[a.dataset.rehberBrans] ? 1 : 0)).forEach(li => liste.appendChild(li));
      ozet.hidden = !sayi; k.querySelector('[data-rehber-sayi]').textContent = sayi;
      const ilk = Object.keys(oner)[0]; const a = k.querySelector('[data-rehber-teklif]');
      if (ilk) { a.dataset.brans = ilk; a.href = a.href.split('?')[0].split('#')[0] + '?brans=' + ilk + '#teklif'; }
    };
    dug.forEach(b => b.addEventListener('click', () => { b.setAttribute('aria-pressed', b.getAttribute('aria-pressed') !== 'true'); guncelle(); }));
  });
  $$('[data-canta]').forEach(l => {
    let kayit = {}; try { kayit = JSON.parse(localStorage.getItem('ds_canta') || '{}'); } catch (e) {}
    $$('[data-canta-oge]', l).forEach(c => {
      c.checked = !!kayit[c.dataset.cantaOge];
      c.addEventListener('change', () => { kayit[c.dataset.cantaOge] = c.checked; try { localStorage.setItem('ds_canta', JSON.stringify(kayit)); } catch (e) {} });
    });
  });
})();

/* ---------- dil geçişi (TR/EN) ---------- */
(() => {
  const kok = document.documentElement.dataset.kok || '/';
  const yol = location.pathname, en = document.documentElement.lang === 'en';
  const goreli = yol.startsWith(kok) ? yol.slice(kok.length) : yol.replace(/^\//, '');
  const tr = en ? goreli.replace(/^en(\/|$)/, '') : goreli;
  document.querySelectorAll('.dil-sec a').forEach(a => {
    a.href = kok + (a.lang === 'en' ? 'en/' + tr : tr) + location.search + location.hash;
    a.classList.toggle('secili', (a.lang === 'en') === en);
  });
})();

/* ---------- v1.5 Teklif formu: ruhsat / poliçe fotoğrafı ekleme ---------- */
(() => {
  const en = document.documentElement.lang === 'en';
  const EN_FAZLA = 3, BOYUT = 8 * 1024 * 1024;
  document.querySelectorAll('[data-foto-alan]').forEach(alan => {
    const input = alan.querySelector('[data-foto-input]'), kutu = alan.querySelector('[data-foto-kutu]');
    const liste = alan.querySelector('[data-foto-liste]'), uyari = alan.querySelector('[data-foto-uyari]');
    if (!input || typeof DataTransfer === 'undefined') return;
    let dosyalar = [];
    const uyar = m => { uyari.textContent = m || ''; uyari.hidden = !m; };
    const esitle = () => {
      const dt = new DataTransfer(); dosyalar.forEach(f => dt.items.add(f)); input.files = dt.files;
      liste.innerHTML = '';
      dosyalar.forEach((f, i) => {
        const k = document.createElement('div'); k.className = 'foto-oge';
        if (f.type.startsWith('image/')) {
          const img = document.createElement('img'); img.alt = ''; img.src = URL.createObjectURL(f);
          img.onload = () => URL.revokeObjectURL(img.src); k.appendChild(img);
        } else {
          const s = document.createElement('span'); s.className = 'foto-pdf'; s.textContent = 'PDF'; k.appendChild(s);
        }
        const ad = document.createElement('small'); ad.textContent = f.name; k.appendChild(ad);
        const sil = document.createElement('button'); sil.type = 'button'; sil.className = 'foto-sil';
        sil.setAttribute('aria-label', (en ? 'Remove ' : 'Kaldır: ') + f.name); sil.textContent = '×';
        sil.addEventListener('click', () => { dosyalar.splice(i, 1); uyar(''); esitle(); });
        k.appendChild(sil); liste.appendChild(k);
      });
      kutu.classList.toggle('dolu', dosyalar.length > 0);
      kutu.hidden = dosyalar.length >= EN_FAZLA;
    };
    const ekle = yeni => {
      let m = '';
      [...yeni].forEach(f => {
        if (!/^image\//.test(f.type) && f.type !== 'application/pdf' && !/\.(heic|heif)$/i.test(f.name)) { m = en ? 'Only photos or PDF files can be added.' : 'Yalnızca fotoğraf ya da PDF ekleyebilirsiniz.'; return; }
        if (f.size > BOYUT) { m = en ? 'Each file can be up to 8 MB.' : 'Her dosya en fazla 8 MB olabilir.'; return; }
        if (dosyalar.length >= EN_FAZLA) { m = en ? 'You can add up to 3 files.' : 'En fazla 3 dosya ekleyebilirsiniz.'; return; }
        dosyalar.push(f);
      });
      uyar(m); esitle();
    };
    input.addEventListener('change', () => { const f = [...input.files]; ekle(f.filter(x => !dosyalar.includes(x))); });
    ['dragenter', 'dragover'].forEach(t => kutu.addEventListener(t, e => { e.preventDefault(); kutu.classList.add('surukle'); }));
    ['dragleave', 'drop'].forEach(t => kutu.addEventListener(t, e => { e.preventDefault(); kutu.classList.remove('surukle'); }));
    kutu.addEventListener('drop', e => ekle(e.dataTransfer.files));
  });
})();
