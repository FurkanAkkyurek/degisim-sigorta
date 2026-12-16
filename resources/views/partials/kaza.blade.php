{{-- Kaza animasyonu: iki araç çarpışır, dörtlüler yanar, telefon çalar, Değişim Sigorta yetişir --}}
<div class="kaza" aria-hidden="true">
    <svg viewBox="0 0 640 320" class="kaza-svg">
        <defs>
            <linearGradient id="kzYol" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#2b3345"/><stop offset="1" stop-color="#1c2232"/></linearGradient>
            <radialGradient id="kzPatla"><stop offset="0" stop-color="#fff6c8"/><stop offset=".5" stop-color="#ffb347"/><stop offset="1" stop-color="#ff6a3d" stop-opacity="0"/></radialGradient>
        </defs>
        <rect x="0" y="196" width="640" height="96" rx="14" fill="url(#kzYol)"/>
        <g class="kz-serit"><rect x="0" y="241" width="40" height="5" rx="2" fill="#f3dca8"/><rect x="80" y="241" width="40" height="5" rx="2" fill="#f3dca8"/><rect x="160" y="241" width="40" height="5" rx="2" fill="#f3dca8"/><rect x="240" y="241" width="40" height="5" rx="2" fill="#f3dca8"/><rect x="320" y="241" width="40" height="5" rx="2" fill="#f3dca8"/><rect x="400" y="241" width="40" height="5" rx="2" fill="#f3dca8"/><rect x="480" y="241" width="40" height="5" rx="2" fill="#f3dca8"/><rect x="560" y="241" width="40" height="5" rx="2" fill="#f3dca8"/><rect x="640" y="241" width="40" height="5" rx="2" fill="#f3dca8"/></g>
        {{-- sarı araç --}}
        <g class="kz-arac kz-a">
            <path d="M10 214c0-12 8-18 20-20l26-4 20-22c4-4 9-6 15-6h52c7 0 12 3 16 8l18 22 22 4c10 2 16 8 16 18v14H10z" fill="#e3b65e"/>
            <path d="M82 190l15-18c2-2 4-3 7-3h22v21zM134 169h18c3 0 5 1 7 3l13 18h-38z" fill="#20304f"/>
            <rect x="196" y="206" width="12" height="7" rx="2" fill="#fff4c2"/>
            <g class="kz-dortlu"><rect x="10" y="206" width="9" height="7" rx="2" fill="#ff8a1f"/><rect x="196" y="214" width="10" height="5" rx="2" fill="#ff8a1f"/></g>
            <g class="kz-teker"><circle cx="58" cy="228" r="16" fill="#151a26"/><circle cx="58" cy="228" r="6" fill="#9aa3b5"/><rect x="56" y="214" width="4" height="28" fill="#2b3345"/></g>
            <g class="kz-teker kz-t2"><circle cx="164" cy="228" r="16" fill="#151a26"/><circle cx="164" cy="228" r="6" fill="#9aa3b5"/><rect x="162" y="214" width="4" height="28" fill="#2b3345"/></g>
        </g>
        {{-- kırmızı araç --}}
        <g class="kz-arac kz-b">
            <path d="M630 214c0-12-8-18-20-20l-26-4-20-22c-4-4-9-6-15-6h-52c-7 0-12 3-16 8l-18 22-22 4c-10 2-16 8-16 18v14h205z" fill="#d24b4b"/>
            <path d="M558 190l-15-18c-2-2-4-3-7-3h-22v21zM506 169h-18c-3 0-5 1-7 3l-13 18h38z" fill="#20304f"/>
            <rect x="432" y="206" width="12" height="7" rx="2" fill="#fff4c2"/>
            <g class="kz-dortlu"><rect x="621" y="206" width="9" height="7" rx="2" fill="#ff8a1f"/><rect x="434" y="214" width="10" height="5" rx="2" fill="#ff8a1f"/></g>
            <g class="kz-teker"><circle cx="582" cy="228" r="16" fill="#151a26"/><circle cx="582" cy="228" r="6" fill="#9aa3b5"/><rect x="580" y="214" width="4" height="28" fill="#2b3345"/></g>
            <g class="kz-teker"><circle cx="476" cy="228" r="16" fill="#151a26"/><circle cx="476" cy="228" r="6" fill="#9aa3b5"/><rect x="474" y="214" width="4" height="28" fill="#2b3345"/></g>
        </g>
        {{-- çarpma --}}
        <g class="kz-patlama"><circle cx="320" cy="196" r="54" fill="url(#kzPatla)"/><path d="M320 150l9 30 30-14-18 27 32 8-32 9 18 26-30-14-9 30-9-30-30 14 18-26-32-9 32-8-18-27 30 14z" fill="#fff1b8"/></g>
        <g class="kz-cizgi"><path d="M300 150l-12-22M340 150l12-22M320 140v-26" stroke="#fff1b8" stroke-width="4" stroke-linecap="round"/></g>
        {{-- telefon balonu --}}
        <g class="kz-telefon">
            <rect x="214" y="22" width="212" height="58" rx="29" fill="#fff"/>
            <circle cx="244" cy="51" r="18" fill="#0b2a6b"/>
            <path d="M237 44h4l2 5-2 1a8 8 0 0 0 4 4l1-2 5 2v4a2 2 0 0 1-2 2 12 12 0 0 1-12-12 2 2 0 0 1 2-2" fill="none" stroke="#e3b65e" stroke-width="2"/>
            <text x="272" y="47" font-size="13" font-weight="600" fill="#0a1430" font-family="Geist,sans-serif">444 88 49</text>
            <text x="272" y="65" font-size="11" fill="#5b6787" font-family="Geist,sans-serif">aranıyor…</text>
        </g>
        {{-- kalkan --}}
        <g class="kz-kalkan">
            <rect x="184" y="16" width="272" height="70" rx="35" fill="#0b2a6b"/>
            <path d="M226 32l18 6v12c0 11-8 19-18 23-10-4-18-12-18-23V38z" fill="#e3b65e"/>
            <path d="M219 51l5 5 10-10" fill="none" stroke="#0b2a6b" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <text x="258" y="47" font-size="14" font-weight="600" fill="#fff" font-family="Geist,sans-serif">Değişim Sigorta</text>
            <text x="258" y="66" font-size="12" fill="#f3dca8" font-family="Geist,sans-serif">yanınızda, dosyayı açtık</text>
        </g>
    </svg>
</div>
