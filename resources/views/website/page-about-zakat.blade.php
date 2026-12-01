@extends('layout.layout-page')

@section('title', 'Tentang Zakat | Yayasan Graha Dhuafa Indonesia')

@section('style')
<style>
    /* Sembunyikan lingkaran custom-cursor bawaan template */
    .custom-cursor__cursor,
    .custom-cursor__cursor-two {
        display: none !important;
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }

    .about-zakat-section {
        background-color: #ffffff;
        padding: 72px 0 88px;
        font-family: 'Manrope', sans-serif;
        color: #143a2c;
    }

    .az-container {
        max-width: 1160px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .gdi-accent-bar {
        width: 40px;
        height: 4px;
        background: #00875A;
        border-radius: 999px;
        margin-bottom: 14px;
    }

    /* ================= BAGIAN 1: APA ITU ZAKAT? ================= */
    .az-intro {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
        gap: 56px;
        align-items: center;
        margin-bottom: 84px;
    }

    .az-intro__title {
        font-size: clamp(28px, 3vw, 38px);
        font-weight: 800;
        color: #0b2b1e;
        letter-spacing: -0.025em;
        line-height: 1.2;
        margin: 0 0 18px;
    }

    .az-intro__p {
        font-size: 15.5px;
        line-height: 1.82;
        color: #4a5d54;
        margin: 0 0 16px;
    }

    .az-quote {
        margin-top: 24px;
        padding: 20px 24px;
        background: #f4faf6;
        border: 1px solid #d5eee0;
        border-left: 4px solid #00875A;
        border-radius: 16px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        transition: background-color 0.25s ease, border-color 0.25s ease;
    }

    .az-quote:hover {
        background-color: #ecfdf5;
        border-color: #86efac;
        border-left-color: #00875A;
    }

    .az-quote__icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        background-color: #00875A;
        color: #ffffff;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .az-quote__icon svg {
        width: 20px;
        height: 20px;
    }

    .az-quote__text {
        margin: 0 0 8px;
        font-style: italic;
        color: #143a2c;
        font-weight: 500;
        font-size: 15px;
        line-height: 1.65;
    }

    .az-quote__cite {
        font-weight: 800;
        color: #00875A;
        font-size: 13.5px;
        display: inline-block;
    }

    /* Visual Kanan: Animasi Zakat Ngambang Tanpa Bingkai & Tanpa Grid */
    .az-intro__visual {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .az-zakat-scene {
        position: relative;
        width: min(460px, 100%);
        margin: 0 auto;
        background: transparent;
        border: none;
        box-shadow: none;
        will-change: transform;
        animation: azSceneFloat 4.6s ease-in-out infinite alternate;
    }

    .az-zakat-svg {
        width: 100%;
        height: auto;
        display: block;
        overflow: visible;
    }

    .az-zakat-shadow {
        width: 62%;
        height: 22px;
        margin: -6px auto 0;
        border-radius: 50%;
        background: radial-gradient(50% 50% at 50% 50%, rgba(11, 79, 38, 0.16), transparent 72%);
        animation: azShadowPulse 4.6s ease-in-out infinite alternate;
    }

    .az-box-bob {
        transform-origin: 230px 250px;
        animation: azBoxBob 3.8s ease-in-out infinite alternate;
    }

    .az-coin-main {
        transform-box: fill-box;
        transform-origin: center;
        animation: azCoinFloat 3.1s ease-in-out infinite alternate;
    }

    .az-coin-1 {
        transform-box: fill-box;
        transform-origin: center;
        animation: azMiniFloat 3.6s ease-in-out -0.8s infinite alternate;
    }

    .az-coin-2 {
        transform-box: fill-box;
        transform-origin: center;
        animation: azMiniFloat 4.1s ease-in-out -2.1s infinite alternate;
    }

    .az-heart-beat {
        transform-box: fill-box;
        transform-origin: center;
        animation: azHeartBeat 2.2s ease-in-out infinite;
    }

    .az-sparkle-1 {
        transform-box: fill-box;
        transform-origin: center;
        animation: azSparkleRise 3.8s ease-in-out infinite;
    }

    .az-sparkle-2 {
        transform-box: fill-box;
        transform-origin: center;
        animation: azSparkleRise 4.4s ease-in-out -1.5s infinite;
    }

    .az-sparkle-3 {
        transform-box: fill-box;
        transform-origin: center;
        animation: azSparkleRise 4.0s ease-in-out -2.7s infinite;
    }

    @keyframes azSceneFloat {
        from { transform: translate3d(0, 0, 0); }
        to   { transform: translate3d(0, -11px, 0); }
    }

    @keyframes azShadowPulse {
        from { transform: scaleX(1); opacity: 0.9; }
        to   { transform: scaleX(0.86); opacity: 0.55; }
    }

    @keyframes azBoxBob {
        from { transform: translateY(2px) rotate(-0.8deg); }
        to   { transform: translateY(-4px) rotate(0.8deg); }
    }

    @keyframes azCoinFloat {
        from { transform: translateY(4px) scale(1); }
        to   { transform: translateY(-9px) scale(1.04); }
    }

    @keyframes azMiniFloat {
        from { transform: translateY(3px) rotate(-6deg); }
        to   { transform: translateY(-8px) rotate(6deg); }
    }

    @keyframes azHeartBeat {
        0%, 100% { transform: scale(1); }
        25%      { transform: scale(1.1); }
        45%      { transform: scale(1.02); }
        65%      { transform: scale(1.08); }
    }

    @keyframes azSparkleRise {
        0%, 100% { transform: translateY(2px) scale(0.82); opacity: 0.45; }
        50%      { transform: translateY(-8px) scale(1.12); opacity: 1; }
    }

    @media (prefers-reduced-motion: reduce) {
        .az-zakat-scene,
        .az-zakat-scene *,
        .az-zakat-shadow {
            animation: none !important;
        }
    }

    /* ================= BAGIAN 2: JENIS-JENIS ZAKAT ================= */
    .az-types {
        margin-bottom: 64px;
    }

    .az-types__head {
        margin-bottom: 36px;
    }

    .az-types__title {
        font-size: clamp(26px, 2.8vw, 34px);
        font-weight: 800;
        color: #0b2b1e;
        letter-spacing: -0.02em;
        margin: 0 0 8px;
    }

    .az-types__subtitle {
        font-size: 15px;
        line-height: 1.65;
        color: #556860;
        margin: 0;
    }

    .az-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
    }

    .az-card {
        position: relative;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #e4ede8;
        border-radius: 20px;
        padding: 28px 24px 30px;
        box-shadow: 0 12px 32px -18px rgba(10, 48, 32, 0.09);
        transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.32s ease,
                    box-shadow 0.32s ease;
        display: flex;
        flex-direction: column;
    }

    .az-card:hover {
        transform: translateY(-6px);
        border-color: rgba(0, 135, 90, 0.28);
        box-shadow: 0 22px 44px -16px rgba(10, 58, 38, 0.16);
    }

    .az-card__num {
        position: relative;
        z-index: 2;
        font-size: 12px;
        font-weight: 800;
        color: #b7c9c0;
        letter-spacing: 0.08em;
        margin-bottom: 14px;
        font-variant-numeric: tabular-nums;
    }

    .az-card__title {
        position: relative;
        z-index: 2;
        font-size: 18.5px;
        font-weight: 800;
        color: #0b2b1e;
        margin: 0 0 10px;
    }

    .az-card__desc {
        position: relative;
        z-index: 2;
        font-size: 14px;
        line-height: 1.72;
        color: #51635b;
        margin: 0;
    }

    .az-card__bg-icon {
        position: absolute;
        right: -14px;
        bottom: -20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00875A;
        font-size: 132px;
        line-height: 1;
        opacity: 0.10;
        pointer-events: none;
        z-index: 1;
        transform: rotate(-20deg);
        transition: transform 0.35s ease, opacity 0.35s ease;
    }

    .az-card__bg-icon svg {
        display: block;
        width: 1em;
        height: 1em;
    }

    .az-card:hover .az-card__bg-icon {
        opacity: 0.18;
        transform: rotate(-6deg) scale(1.18);
    }

    /* ================= BAGIAN 3: BANNER CTA ================= */
    .zakat-cta-banner {
        position: relative;
        border-radius: 24px;
        padding: 44px 48px;
        overflow: hidden;
        color: #ffffff;
        background: linear-gradient(135deg, #064e3b 0%, #0d7a4e 55%, #15803d 100%);
        border: 1px solid #065f46;
        box-shadow: 0 18px 40px -12px rgba(6, 78, 59, 0.32);
    }

    .zakat-cta-silhouette {
        position: absolute;
        bottom: 0;
        left: 0;
        opacity: 0.9;
        pointer-events: none;
    }

    .zakat-cta__inner {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 28px;
    }

    .zakat-cta__title {
        font-size: clamp(22px, 2.4vw, 28px);
        font-weight: 800;
        color: #ffffff;
        margin: 0 0 8px;
    }

    .zakat-cta__desc {
        margin: 0;
        color: rgba(255, 255, 255, 0.88);
        font-size: 15px;
        max-width: 600px;
        line-height: 1.68;
    }

    .zakat-btn-cta {
        background-color: #FF6B35;
        color: #ffffff !important;
        font-weight: 700;
        font-size: 15.5px;
        padding: 14px 30px;
        border-radius: 999px;
        border: none;
        transition: transform 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        white-space: nowrap;
        text-decoration: none;
        box-shadow: 0 8px 22px rgba(255, 107, 53, 0.38);
    }

    .zakat-btn-cta:hover {
        background-color: #e85924;
        color: #ffffff !important;
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(255, 107, 53, 0.52);
    }

    .zakat-btn-cta svg {
        width: 18px;
        height: 18px;
        transition: transform 0.25s ease;
    }

    .zakat-btn-cta:hover svg {
        transform: translateX(4px);
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 991px) {
        .az-intro {
            grid-template-columns: 1fr;
            gap: 40px;
            margin-bottom: 64px;
        }

        .az-cards-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .zakat-cta__inner {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    @media (max-width: 575px) {
        .about-zakat-section {
            padding: 52px 0 68px;
        }

        .az-cards-grid {
            grid-template-columns: 1fr;
        }

        .zakat-cta-banner {
            padding: 32px 24px;
        }
    }
</style>
@endsection

@section('breadcrumb')
<h2>Tentang Zakat</h2>
@endsection

@section('content')
<section class="about-zakat-section">
    <div class="az-container">

        <!-- ================= BAGIAN 1: APA ITU ZAKAT? ================= -->
        <div class="az-intro">
            <div class="az-intro__content">
                <div class="gdi-accent-bar"></div>
                <h2 class="az-intro__title">Apa itu Zakat?</h2>

                <p class="az-intro__p">
                    Zakat adalah salah satu rukun Islam yang agung dan wajib ditunaikan oleh setiap Muslim yang telah memenuhi syarat kemampuan (mencapai nishab dan haul). Secara bahasa, zakat bermakna <em>menyucikan</em>, <em>membersihkan</em>, <em>menumbuhkan</em>, serta <em>mengalirkan keberkahan</em>. Penunaian zakat merupakan wujud nyata kepedulian sosial, keadilan ekonomi, dan upaya membersihkan harta dari hak-hak kaum dhuafa yang Allah SWT titipkan pada rezeki kita.
                </p>

                <p class="az-intro__p">
                    Dengan berzakat, kita tidak hanya membantu meringankan beban saudara-saudara kita yang membutuhkan, tetapi juga meraih ketenteraman batin, menyucikan jiwa dari sifat kikir, serta mengundang keberkahan dan keberlimpahan rezeki yang berlipat ganda dalam kehidupan dunia maupun akhirat.
                </p>

                <!-- Quote Ayat Al-Qur'an -->
                <div class="az-quote">
                    <div class="az-quote__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                        </svg>
                    </div>
                    <div>
                        <blockquote class="az-quote__text">
                            "Ambillah zakat dari sebagian harta mereka, dengan zakat itu kamu membersihkan dan menyucikan mereka dan mendoalah untuk mereka. Sesungguhnya doa kamu itu (menjadi) ketenteraman jiwa bagi mereka."
                        </blockquote>
                        <span class="az-quote__cite">(QS. At-Taubah : 103)</span>
                    </div>
                </div>
            </div>

            <!-- Visual Animasi Zakat Ngambang Tanpa Bingkai & Tanpa Grid -->
            <div class="az-intro__visual">
                <div class="az-zakat-scene" role="img" aria-label="Ilustrasi animasi zakat mengambang yang menyucikan harta dan menebar keberkahan">
                    <svg class="az-zakat-svg" viewBox="0 0 460 390" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <radialGradient id="azAura" cx="50%" cy="50%" r="48%">
                                <stop offset="0%" stop-color="#10b981" stop-opacity="0.22"/>
                                <stop offset="62%" stop-color="#fbbf24" stop-opacity="0.10"/>
                                <stop offset="100%" stop-color="#10b981" stop-opacity="0"/>
                            </radialGradient>
                            <linearGradient id="azBoxFront" x1="154" y1="186" x2="306" y2="306" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#10b981"/>
                                <stop offset="100%" stop-color="#065f46"/>
                            </linearGradient>
                            <linearGradient id="azBoxLid" x1="146" y1="164" x2="314" y2="196" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#0d9488"/>
                                <stop offset="100%" stop-color="#047857"/>
                            </linearGradient>
                            <linearGradient id="azGoldCoin" x1="194" y1="68" x2="266" y2="148" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#fef08a"/>
                                <stop offset="50%" stop-color="#fbbf24"/>
                                <stop offset="100%" stop-color="#d97706"/>
                            </linearGradient>
                            <linearGradient id="azHandSkin" x1="100" y1="280" x2="360" y2="345" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#f6cfa0"/>
                                <stop offset="100%" stop-color="#e5ae73"/>
                            </linearGradient>
                        </defs>

                        <!-- Aura Lembut Di Belakang (Tanpa Grid) -->
                        <ellipse cx="230" cy="198" rx="184" ry="152" fill="url(#azAura)"/>

                        <!-- Tangkai Gandum / Fitrah Dekoratif di Kiri & Kanan -->
                        <g opacity="0.92">
                            <path d="M126 286 C114 252 112 222 122 192" stroke="#15803d" stroke-width="3" stroke-linecap="round"/>
                            <ellipse cx="111" cy="240" rx="10" ry="5" transform="rotate(-30 111 240)" fill="#22c55e"/>
                            <ellipse cx="127" cy="226" rx="10" ry="5" transform="rotate(28 127 226)" fill="#16a34a"/>
                            <ellipse cx="115" cy="212" rx="9" ry="4.5" transform="rotate(-24 115 212)" fill="#4ade80"/>
                            <ellipse cx="125" cy="196" rx="8" ry="4" transform="rotate(15 125 196)" fill="#22c55e"/>
                        </g>

                        <!-- Dua Tangan Penopang Zakat -->
                        <g>
                            <!-- Lengan / Telapak Tangan Kiri -->
                            <path d="M84 316 C110 302 146 300 178 312 L216 322 C226 325 224 338 212 338 H140 C114 338 94 332 82 324 Z" fill="url(#azHandSkin)" stroke="#ffffff" stroke-width="2.5"/>
                            <!-- Lengan / Telapak Tangan Kanan -->
                            <path d="M376 316 C350 302 314 300 282 312 L244 322 C234 325 236 338 248 338 H320 C346 338 366 332 378 324 Z" fill="url(#azHandSkin)" stroke="#ffffff" stroke-width="2.5"/>
                        </g>

                        <!-- Kotak Amanah Zakat Mengambang -->
                        <g class="az-box-bob">
                            <!-- Badan Kotak -->
                            <rect x="156" y="188" width="148" height="114" rx="20" fill="url(#azBoxFront)" stroke="#ffffff" stroke-width="3"/>
                            <!-- Tutup Atas Kotak -->
                            <rect x="146" y="168" width="168" height="28" rx="11" fill="url(#azBoxLid)" stroke="#ffffff" stroke-width="2.5"/>
                            <!-- Celah Koin Zakat -->
                            <rect x="200" y="176" width="60" height="7" rx="3.5" fill="#042f2e"/>
                            <!-- Pita Emas Vertikal -->
                            <rect x="220" y="196" width="20" height="106" fill="#fbbf24" opacity="0.9"/>

                            <!-- Emblem Lingkaran Putih + Bulan Sabit & Bintang -->
                            <circle cx="230" cy="245" r="28" fill="#ffffff"/>
                            <path d="M236 229 C226 230 220 238 221 247 C222 256 230 262 240 260 C233 259 229 253 229 245 C229 238 232 232 236 229 Z" fill="#00875A"/>
                            <path d="M242 236 L243.8 240.2 L248.2 240.6 L244.8 243.5 L245.8 247.8 L242 245.4 L238.2 247.8 L239.2 243.5 L235.8 240.6 L240.2 240.2 Z" fill="#f59e0b"/>
                        </g>

                        <!-- Koin Zakat Utama 2.5% Mengambang di Atas Celah -->
                        <g class="az-coin-main">
                            <circle cx="230" cy="108" r="40" fill="url(#azGoldCoin)" stroke="#ffffff" stroke-width="3.5"/>
                            <circle cx="230" cy="108" r="31" stroke="#fef9c3" stroke-width="2" stroke-dasharray="4 4"/>
                            <text x="230" y="114" text-anchor="middle" font-family="Manrope, sans-serif" font-size="20" font-weight="800" fill="#78350f">2.5%</text>
                        </g>

                        <!-- Koin Mini Emas Mengambang di Kiri -->
                        <g class="az-coin-1">
                            <circle cx="116" cy="138" r="20" fill="url(#azGoldCoin)" stroke="#ffffff" stroke-width="2.5"/>
                            <circle cx="116" cy="138" r="13" stroke="#fef9c3" stroke-width="1.5"/>
                            <path d="M116 131 V145 M111 136 L116 131 L121 136" stroke="#78350f" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>

                        <!-- Koin & Hati Kepedulian Mengambang di Kanan -->
                        <g class="az-coin-2">
                            <circle cx="344" cy="144" r="24" fill="#ffffff" stroke="#bbf7d0" stroke-width="2.5"/>
                            <path class="az-heart-beat" d="M344 156 C344 156 330 147 330 138 C330 133 334 129 338.5 129 C341.2 129 343.1 130.6 344 132.5 C344.9 130.6 346.8 129 349.5 129 C354 129 358 133 358 138 C358 147 344 156 344 156 Z" fill="#ea580c"/>
                        </g>

                        <!-- Kartu Mini Zakat Fitrah / Keberkahan di Kanan Bawah -->
                        <g class="az-coin-1">
                            <rect x="318" y="220" width="64" height="44" rx="12" fill="#ffffff" stroke="#d1fae5" stroke-width="2"/>
                            <circle cx="337" cy="242" r="10" fill="#ecfdf5"/>
                            <path d="M337 236 V248 M332 242 H342" stroke="#00875A" stroke-width="2.2" stroke-linecap="round"/>
                            <rect x="353" y="236" width="19" height="5" rx="2.5" fill="#10b981"/>
                            <rect x="353" y="245" width="14" height="4" rx="2" fill="#cbd5e1"/>
                        </g>

                        <!-- Kilau Keberkahan Mengambang -->
                        <g fill="#f59e0b">
                            <path class="az-sparkle-1" d="M168 78 l2.5 -7 l2.5 7 l7 2.5 l-7 2.5 l-2.5 7 l-2.5 -7 l-7 -2.5 z"/>
                            <path class="az-sparkle-2" d="M294 84 l2.2 -6 l2.2 6 l6 2.2 l-6 2.2 l-2.2 6 l-2.2 -6 l-6 -2.2 z" fill="#10b981"/>
                            <path class="az-sparkle-3" d="M230 44 l2 -5.5 l2 5.5 l5.5 2 l-5.5 2 l-2 5.5 l-2 -5.5 l-5.5 -2 z"/>
                        </g>
                    </svg>
                </div>
                <div class="az-zakat-shadow" aria-hidden="true"></div>
            </div>
        </div>

        <!-- ================= BAGIAN 2: JENIS-JENIS ZAKAT ================= -->
        <div class="az-types">
            <div class="az-types__head">
                <div class="gdi-accent-bar"></div>
                <h3 class="az-types__title">Jenis-Jenis Zakat</h3>
                <p class="az-types__subtitle">Kenali empat kategori utama zakat yang wajib ditunaikan sesuai ketentuan syariat.</p>
            </div>

            <div class="az-cards-grid">
                <!-- 1. Zakat Fitrah -->
                <div class="az-card">
                    <span class="az-card__bg-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 20h10"/>
                            <path d="M10 20c5.5-2.5.8-6.4 3-10"/>
                            <path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/>
                            <path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/>
                        </svg>
                    </span>
                    <span class="az-card__num">01</span>
                    <h4 class="az-card__title">Zakat Fitrah</h4>
                    <p class="az-card__desc">
                        Zakat jiwa yang wajib dikeluarkan oleh setiap Muslim pada bulan suci Ramadan hingga sebelum salat Idulfitri untuk menyucikan diri dan membahagiakan kaum dhuafa.
                    </p>
                </div>

                <!-- 2. Zakat Maal -->
                <div class="az-card">
                    <span class="az-card__bg-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="8" cy="8" r="6"/>
                            <path d="M18.09 10.37A6 6 0 1 1 10.34 18"/>
                            <path d="M7 6h1v4"/>
                            <path d="m16.71 13.88.7.71-2.82 2.82"/>
                        </svg>
                    </span>
                    <span class="az-card__num">02</span>
                    <h4 class="az-card__title">Zakat Maal</h4>
                    <p class="az-card__desc">
                        Zakat yang dikeluarkan dari kepemilikan harta simpanan seperti uang, emas, perak, surat berharga, atau hasil usaha yang telah mencapai nishab dan haul selama satu tahun.
                    </p>
                </div>

                <!-- 3. Zakat Ternak -->
                <div class="az-card">
                    <span class="az-card__bg-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 11c0-3 2.5-5 6-5h4c2.5 0 4.5 1.2 5.2 3.2L21 10l-1.2 3.2c-.4 1-.9 1.8-1.8 2.3V20h-2.5v-3.5H8.5V20H6v-4.2C4.7 14.8 4 13 4 11Z"/>
                            <path d="M5 7.5 3.5 5"/>
                            <path d="M18.5 7 20 4.8"/>
                            <circle cx="17" cy="10.5" r="0.8" fill="currentColor" stroke="none"/>
                        </svg>
                    </span>
                    <span class="az-card__num">03</span>
                    <h4 class="az-card__title">Zakat Ternak</h4>
                    <p class="az-card__desc">
                        Zakat yang wajib dikeluarkan dari hasil pemeliharaan hewan ternak seperti sapi, kerbau, kambing, dan domba yang digembalakan dan telah mencapai ketentuan nishab syariat.
                    </p>
                </div>

                <!-- 4. Zakat Pertanian -->
                <div class="az-card">
                    <span class="az-card__bg-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 22 16 8"/>
                            <path d="M3.47 12.53 5 11l1.53 1.53a3.5 3.5 0 0 1 0 4.94L5 19l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z"/>
                            <path d="M7.47 8.53 9 7l1.53 1.53a3.5 3.5 0 0 1 0 4.94L9 15l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z"/>
                            <path d="M11.47 4.53 13 3l1.53 1.53a3.5 3.5 0 0 1 0 4.94L13 11l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z"/>
                            <path d="M20 2h2v2a4 4 0 0 1-4 4h-2V6a4 4 0 0 1 4-4Z"/>
                            <path d="M11.47 17.47 13 19l-1.53 1.53a3.5 3.5 0 0 1-4.94 0L5 19l1.53-1.53a3.5 3.5 0 0 1 4.94 0Z"/>
                            <path d="M15.47 13.47 17 15l-1.53 1.53a3.5 3.5 0 0 1-4.94 0L9 15l1.53-1.53a3.5 3.5 0 0 1 4.94 0Z"/>
                            <path d="M19.47 9.47 21 11l-1.53 1.53a3.5 3.5 0 0 1-4.94 0L13 11l1.53-1.53a3.5 3.5 0 0 1 4.94 0Z"/>
                        </svg>
                    </span>
                    <span class="az-card__num">04</span>
                    <h4 class="az-card__title">Zakat Pertanian</h4>
                    <p class="az-card__desc">
                        Zakat yang ditunaikan setiap kali masa panen dari hasil pertanian biji-bijian, padi, dan buah-buahan yang mencapai nishab 5 wasaq (sekitar 653 kg gabah).
                    </p>
                </div>
            </div>
        </div>

        <!-- ================= BAGIAN 3: BANNER CTA MARI TUNAIKAN ZAKAT ================= -->
        <div class="zakat-cta-banner">
            <div class="zakat-cta-silhouette" aria-hidden="true">
                <svg width="240" height="140" viewBox="0 0 220 130" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M110 10C100 30 75 40 75 80H145C145 40 120 30 110 10Z" fill="rgba(255, 255, 255, 0.12)"/>
                    <path d="M50 40C42 55 25 65 25 95H75C75 65 58 55 50 40Z" fill="rgba(255, 255, 255, 0.08)"/>
                    <path d="M170 40C162 55 145 65 145 95H195C195 65 178 55 170 40Z" fill="rgba(255, 255, 255, 0.08)"/>
                    <rect x="0" y="80" width="220" height="50" fill="rgba(255, 255, 255, 0.06)"/>
                </svg>
            </div>

            <div class="zakat-cta__inner">
                <div>
                    <h3 class="zakat-cta__title">Mari Tunaikan Zakat Sekarang!</h3>
                    <p class="zakat-cta__desc">
                        Salurkan zakat Anda secara amanah, tepat sasaran, dan berdampak nyata melalui Graha Dhuafa Indonesia untuk membantu lebih banyak saudara kita yang membutuhkan.
                    </p>
                </div>
                <div>
                    <a href="{{ url('app/zakat') }}" class="zakat-btn-cta">
                        Zakat Sekarang
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
