@extends('layout.layout-page', ['active' => [], 'hidePageHeader' => true])

@section('title', $pageTitle ?? 'Peace Qurban — Graha Dhuafa Indonesia')

@section('style')
<style>
    @font-face {
        font-family: 'Handflair';
        src: url('{{ asset("website/assets/fonts/Handflair.ttf") }}') format('truetype');
    }

    @font-face {
        font-family: 'TanFont';
        src: url('{{ asset("website/assets/fonts/tan.otf") }}') format('opentype');
    }
    html {
        scroll-behavior: smooth;
    }

    /* Pastikan ancestor tidak memblokir position: sticky */
    .page-wrapper {
        overflow-x: clip !important;
        overflow-y: visible !important;
        background-color: #faf8f1;
    }

    /* Sembunyikan lingkaran custom-cursor bawaan template */
    .custom-cursor__cursor,
    .custom-cursor__cursor-two {
        display: none !important;
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }

    /* Navbar hijau solid mengikuti tema */
    .main-header-two {
        position: relative;
        background: linear-gradient(135deg, #04231a 0%, #06301f 50%, #0a4a2e 100%);
    }

    /* Sticky Stacking: khusus Hero ditimpa pelan oleh "Apa itu Peace Qurban?" */
    section.pq-stack-panel {
        position: sticky;
        top: var(--sticky-top, 0px);
        z-index: 10;
        will-change: transform;
    }

    section.pq-stack-panel .pq-hero__inner {
        will-change: transform, opacity;
        transform-origin: center center;
    }

    section.pq-stack-panel::after {
        content: "";
        position: absolute;
        inset: 0;
        background: #041f15;
        opacity: var(--panel-dim, 0);
        pointer-events: none;
        z-index: 9;
    }

    section.pq-stack-overlap {
        position: relative;
        z-index: 20;
        border-radius: 36px 36px 0 0;
        box-shadow: 0 -28px 68px rgba(4, 35, 26, 0.16);
        will-change: transform;
    }

    .pq-section {
        position: relative;
        z-index: 20;
        padding: 84px 0;
        background-color: #ffffff;
    }

    .pq-section--alt {
        background-color: #f6fbf8;
    }

    .site-footer {
        position: relative;
        z-index: 20;
    }

    /* ================= 1. HERO PEACE QURBAN ================= */
    .pq-hero {
        position: relative;
        z-index: 1;
        overflow: hidden;
        min-height: calc(100vh - 96px);
        display: flex;
        align-items: center;
        padding: 64px 0 80px;
        background-color: #faf8f1;
        color: #1f2a24;
    }

    .pq-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(0, 135, 90, 0.09) 1.2px, transparent 1.2px);
        background-size: 26px 26px;
        pointer-events: none;
        z-index: 0;
    }

    .pq-hero__inner {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 40px;
        display: flex;
        align-items: center;
        gap: 48px;
    }

    .pq-hero__content {
        flex: 1 1 50%;
        min-width: 0;
    }

    .pq-hero__visual {
        flex: 1 1 50%;
        position: relative;
        display: flex;
        justify-content: center;
        padding: 20px 0 10px;
    }

    .pq-hero__brand {
        position: relative;
        display: inline-block;
        transform: rotate(-1.5deg);
        font-family: var(--pq-brand-font, 'Handflair', cursive);
        font-size: clamp(28px, 3vw, 38px);
        font-weight: 400;
        font-style: normal;
        line-height: 1.15;
        letter-spacing: 0.01em;
        color: var(--pq-accent-color, #1a8b4c);
        margin-bottom: 14px;
    }

    .pq-hero__brand-sparkle {
        position: absolute;
        top: -12px;
        right: -28px;
        display: inline-flex;
        color: var(--pq-sparkle-color, #f59e0b);
        transform: rotate(12deg);
    }

    .pq-hero__brand-sparkle svg {
        width: 22px;
        height: 22px;
    }

    .pq-hero__tagline {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 10px 22px;
        border-radius: 12px;
        background: #eef5ea;
        border: 1px solid #dcead8;
        color: #2f7d3b;
        font-size: 17px;
        font-weight: 700;
        font-style: italic;
        margin-bottom: 20px;
    }

    .pq-hero__tagline svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        color: #1a8b4c;
    }

    .pq-hero__title {
        font-size: clamp(38px, 4.8vw, 60px);
        font-weight: 800;
        line-height: 1.12;
        color: #20242b;
        margin-bottom: 22px;
    }

    .pq-hero__title-accent {
        position: relative;
        display: inline-block;
        color: var(--pq-accent-color, #1a8b4c);
    }

    .pq-hero__squiggle {
        position: absolute;
        left: 0;
        bottom: -14px;
        width: 100%;
        height: 12px;
    }

    .pq-hero__desc {
        font-size: 17.5px;
        line-height: 1.8;
        color: #46534c;
        max-width: 520px;
        margin-bottom: 26px;
    }

    .pq-hero__chips {
        display: flex;
        flex-wrap: wrap;
        gap: 11px;
        max-width: 540px;
    }

    .pq-chip {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 10px 18px;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid #e3e9e5;
        box-shadow: 0 3px 10px rgba(20, 58, 44, 0.07);
        font-size: 14px;
        font-weight: 600;
        color: #26332c;
    }

    .pq-chip svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        color: #1a8b4c;
    }

    .pq-hero__cta {
        margin-top: 30px;
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
    }

    .pq-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 16px 34px;
        border-radius: 999px;
        font-size: 15.5px;
        font-weight: 700;
        text-decoration: none !important;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .pq-btn svg {
        width: 19px;
        height: 19px;
        transition: transform 0.25s ease;
    }

    .pq-btn--green {
        background: linear-gradient(135deg, #0f7a3d, #1a8b4c);
        color: #ffffff !important;
        box-shadow: 0 14px 34px rgba(15, 122, 61, 0.30);
    }

    .pq-btn--green:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 44px rgba(15, 122, 61, 0.40);
        color: #ffffff !important;
    }

    .pq-btn--green:hover svg {
        transform: translateX(4px);
    }

    /* Visual Kanan: Ilustrasi Animasi Sapi & Domba Tanpa Bingkai (Mengambang Natural) */
    .pq-hero__showcase {
        position: relative;
        width: min(580px, 100%);
    }

    .pq-qurban-scene {
        position: relative;
        background: transparent;
        border: none;
        box-shadow: none;
        overflow: visible;
        will-change: transform;
        animation: pqSceneFloat 4.6s ease-in-out infinite alternate;
    }

    @keyframes pqSceneFloat {
        from { transform: translate3d(0, 0, 0); }
        to   { transform: translate3d(0, -10px, 0); }
    }

    .pq-qurban-ground-shadow {
        width: 74%;
        height: 24px;
        margin: -6px auto 0;
        border-radius: 50%;
        background: radial-gradient(50% 50% at 50% 50%, rgba(11, 79, 38, 0.20), transparent 72%);
        animation: pqGroundShadow 4.6s ease-in-out infinite alternate;
    }

    @keyframes pqGroundShadow {
        from { transform: scale(1); opacity: 0.9; }
        to   { transform: scale(0.88); opacity: 0.55; }
    }

    .pq-qurban-svg {
        width: 100%;
        height: auto;
        display: block;
        overflow: visible;
    }

    /* Animasi 60fps Suasana Qurban (Sapi, Domba, Awan, Rumput, Lentera) */
    .pq-cloud-1 {
        animation: pqCloudDrift 16s ease-in-out infinite alternate;
    }
    .pq-cloud-2 {
        animation: pqCloudDrift 21s ease-in-out -5s infinite alternate-reverse;
    }
    .pq-sun-glow {
        transform-origin: 365px 86px;
        animation: pqSunPulse 5s ease-in-out infinite alternate;
    }
    .pq-lantern {
        transform-origin: 72px 0px;
        animation: pqLanternSwing 4.6s ease-in-out infinite alternate;
    }

    /* Animasi Sapi */
    .pq-cow-body {
        transform-origin: 185px 295px;
        animation: pqCowBreathe 3.6s ease-in-out infinite alternate;
    }
    .pq-cow-head {
        transform-origin: 238px 236px;
        animation: pqCowNod 4.2s ease-in-out infinite alternate;
    }
    .pq-cow-tail {
        transform-origin: 104px 258px;
        animation: pqTailWag 2.1s ease-in-out infinite alternate;
    }
    .pq-cow-ear {
        transform-origin: 245px 212px;
        animation: pqEarTwitch 3.4s ease-in-out infinite;
    }

    /* Animasi Domba */
    .pq-sheep-group {
        transform-origin: 342px 338px;
        animation: pqSheepBounce 3.2s ease-in-out infinite alternate;
    }
    .pq-sheep-head {
        transform-origin: 304px 286px;
        animation: pqSheepNod 3.8s ease-in-out -1s infinite alternate;
    }
    .pq-sheep-ear {
        transform-origin: 312px 274px;
        animation: pqEarTwitch 2.9s ease-in-out -0.8s infinite;
    }
    .pq-eye-blink {
        transform-box: fill-box;
        transform-origin: center;
        animation: pqBlink 4.6s ease-in-out infinite;
    }
    .pq-grass {
        transform-box: fill-box;
        transform-origin: bottom center;
        animation: pqGrassSway 3.5s ease-in-out infinite alternate;
    }

    @keyframes pqCloudDrift {
        from { transform: translate3d(-12px, 0, 0); }
        to   { transform: translate3d(18px, 0, 0); }
    }
    @keyframes pqSunPulse {
        from { transform: scale(0.95); opacity: 0.72; }
        to   { transform: scale(1.08); opacity: 1; }
    }
    @keyframes pqLanternSwing {
        from { transform: rotate(-4deg); }
        to   { transform: rotate(4deg); }
    }
    @keyframes pqCowBreathe {
        from { transform: translate3d(0, 0, 0) scaleY(1); }
        to   { transform: translate3d(0, -3px, 0) scaleY(1.015); }
    }
    @keyframes pqCowNod {
        0%, 100% { transform: rotate(-3deg); }
        50%      { transform: rotate(5deg); }
    }
    @keyframes pqTailWag {
        from { transform: rotate(-14deg); }
        to   { transform: rotate(16deg); }
    }
    @keyframes pqEarTwitch {
        0%, 84%, 100% { transform: rotate(0deg); }
        88%           { transform: rotate(-14deg); }
        93%           { transform: rotate(6deg); }
    }
    @keyframes pqSheepBounce {
        from { transform: translate3d(0, 0, 0); }
        to   { transform: translate3d(0, -6px, 0); }
    }
    @keyframes pqSheepNod {
        from { transform: rotate(-5deg); }
        to   { transform: rotate(6deg); }
    }
    @keyframes pqBlink {
        0%, 92%, 100% { transform: scaleY(1); }
        96%           { transform: scaleY(0.12); }
    }
    @keyframes pqGrassSway {
        from { transform: skewX(-4deg); }
        to   { transform: skewX(5deg); }
    }

    @media (prefers-reduced-motion: reduce) {
        .pq-qurban-scene, .pq-qurban-ground-shadow,
        .pq-cloud-1, .pq-cloud-2, .pq-sun-glow, .pq-lantern,
        .pq-cow-body, .pq-cow-head, .pq-cow-tail, .pq-cow-ear,
        .pq-sheep-group, .pq-sheep-head, .pq-sheep-ear,
        .pq-eye-blink, .pq-grass {
            animation: none !important;
        }
    }

    /* ================= 2. TENTANG PEACE QURBAN (OVERLAP) ================= */
    .pq-about {
        position: relative;
        padding: 84px 0 92px;
        text-align: center;
        background-color: #f7f6f1;
        color: #1f2a24;
    }

    .pq-about__inner {
        position: relative;
        z-index: 1;
        max-width: 1080px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .pq-about__tagline {
        display: block;
        color: #2f7d3b;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .pq-about__title {
        font-size: clamp(30px, 4vw, 44px);
        font-weight: 800;
        color: #20242b;
        margin-bottom: 18px;
    }

    .pq-about__desc {
        font-size: 16.5px;
        line-height: 1.85;
        color: #46534c;
        max-width: 680px;
        margin: 0 auto 44px;
    }

    .pq-about__grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 22px;
    }

    .pq-stat {
        position: relative;
        overflow: hidden;
        background: #ffffff;
        border-radius: 18px;
        padding: 30px 24px 26px;
        text-align: left;
        min-height: 148px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: 0 10px 26px rgba(20, 58, 44, 0.08);
        border: 1px solid #e7efe9;
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .pq-stat:hover {
        transform: translateY(-6px);
        border-color: rgba(13, 122, 78, 0.28);
        box-shadow: 0 22px 44px rgba(26, 139, 76, 0.16);
    }

    .pq-stat__icon {
        position: absolute;
        right: -12px;
        bottom: -18px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00875A;
        font-size: 122px;
        line-height: 1;
        opacity: 0.10;
        pointer-events: none;
        z-index: 1;
        transform: rotate(-20deg);
        transition: transform 0.35s ease, opacity 0.35s ease;
    }

    .pq-stat:hover .pq-stat__icon {
        opacity: 0.18;
        transform: rotate(-6deg) scale(1.18);
    }

    .pq-stat__icon svg {
        display: block;
        width: 1em;
        height: 1em;
    }

    .pq-stat__value {
        position: relative;
        z-index: 2;
        display: block;
        font-size: 36px;
        font-weight: 800;
        color: #0b2b1e;
        line-height: 1.15;
        margin-bottom: 8px;
        font-variant-numeric: tabular-nums;
    }

    .pq-stat__label {
        position: relative;
        z-index: 2;
        display: block;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #5b6b66;
    }

    /* Tujuan / Sasaran / Asnaf (Konsep 1: Horizontal Expanding) */
    .pq-about__pillars {
        display: flex;
        align-items: stretch;
        gap: 20px;
        margin-top: 10px;
    }

    .pq-pillar {
        position: relative;
        overflow: hidden;
        flex: 1 1 0;
        min-width: 0;
        min-height: 206px;
        background: #ffffff;
        border: 1px solid #dfece4;
        border-radius: 20px;
        padding: 30px 28px;
        display: flex;
        align-items: center;
        text-align: left;
        cursor: pointer;
        box-shadow: 0 12px 30px -16px rgba(20, 58, 44, 0.12);
        transition:
            flex 0.55s cubic-bezier(0.22, 1, 0.36, 1),
            transform 0.35s ease,
            box-shadow 0.35s ease,
            border-color 0.32s ease,
            opacity 0.32s ease;
        outline: none;
    }

    .pq-about__pillars:hover .pq-pillar:not(:hover) {
        flex: 0.68 1 0;
        opacity: 0.84;
    }

    .pq-pillar:hover,
    .pq-pillar:focus-visible,
    .pq-pillar.is-open {
        flex: 2.75 1 0 !important;
        opacity: 1 !important;
        transform: translateY(-4px);
        border-color: rgba(0, 135, 90, 0.34);
        background: linear-gradient(135deg, #ffffff 0%, #f4fbf7 100%);
        box-shadow: 0 24px 48px -18px rgba(10, 58, 38, 0.18);
    }

    .pq-pillar__icon {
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

    .pq-pillar:hover .pq-pillar__icon,
    .pq-pillar:focus-visible .pq-pillar__icon,
    .pq-pillar.is-open .pq-pillar__icon {
        opacity: 0.18;
        transform: rotate(-6deg) scale(1.18);
    }

    .pq-pillar__icon svg {
        display: block;
        width: 1em;
        height: 1em;
    }

    .pq-pillar__lead {
        position: relative;
        z-index: 2;
        flex: 0 0 auto;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .pq-pillar__num {
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.14em;
        color: #9db8aa;
        margin-bottom: 10px;
    }

    .pq-pillar__title {
        font-size: 24px;
        font-weight: 800;
        color: #0b2b1e;
        margin: 0;
        white-space: nowrap;
        transition: color 0.3s ease;
    }

    .pq-pillar:hover .pq-pillar__title,
    .pq-pillar:focus-visible .pq-pillar__title,
    .pq-pillar.is-open .pq-pillar__title {
        color: #00875A;
    }

    .pq-pillar__hint {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 12px;
        font-size: 12px;
        font-weight: 700;
        color: #0d7a4e;
        opacity: 0.72;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }

    .pq-pillar__hint svg {
        width: 14px;
        height: 14px;
    }

    .pq-pillar:hover .pq-pillar__hint,
    .pq-pillar:focus-visible .pq-pillar__hint,
    .pq-pillar.is-open .pq-pillar__hint {
        opacity: 0;
        transform: translateX(6px);
    }

    .pq-pillar__reveal {
        position: relative;
        z-index: 2;
        max-width: 0;
        opacity: 0;
        overflow: hidden;
        padding-left: 0;
        margin-left: 0;
        border-left: 1.5px solid transparent;
        transform: translateX(14px);
        transition:
            max-width 0.55s cubic-bezier(0.22, 1, 0.36, 1),
            opacity 0.34s ease 0.08s,
            transform 0.44s cubic-bezier(0.22, 1, 0.36, 1) 0.05s,
            padding-left 0.45s ease,
            margin-left 0.45s ease,
            border-color 0.35s ease;
    }

    .pq-pillar:hover .pq-pillar__reveal,
    .pq-pillar:focus-visible .pq-pillar__reveal,
    .pq-pillar.is-open .pq-pillar__reveal {
        max-width: 440px;
        opacity: 1;
        transform: translateX(0);
        padding-left: 24px;
        margin-left: 24px;
        border-left-color: #cde6d8;
    }

    .pq-pillar__desc {
        min-width: 260px;
        max-width: 390px;
        font-size: 14.5px;
        line-height: 1.75;
        color: #4a5d54;
        margin: 0;
    }

    /* ================= 3. TAHAPAN & AKSI NYATA (SESUAI PROFIL LAZ GDI) ================= */
    .pq-section__head {
        text-align: center;
        max-width: 680px;
        margin: 0 auto 48px;
        padding: 0 20px;
    }

    .pq-section__tagline {
        display: inline-block;
        color: #ff6600;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        background: rgba(255, 102, 0, 0.08);
        border: 1px solid rgba(255, 102, 0, 0.25);
        padding: 7px 18px;
        border-radius: 999px;
        margin-bottom: 14px;
    }

    .pq-section__title {
        font-size: clamp(26px, 3vw, 34px);
        font-weight: 800;
        color: #143a2c;
        line-height: 1.3;
    }

    .pq-section__title::after {
        content: "";
        display: block;
        width: 68px;
        height: 4px;
        border-radius: 999px;
        margin: 16px auto 0;
        background: linear-gradient(90deg, #ff8a3d, #1a8b4c);
    }

    .pq-steps {
        max-width: 1140px;
        margin: 0 auto;
        padding: 0 20px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .pq-step-card {
        position: relative;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #e4ede8;
        border-radius: 20px;
        padding: 32px 28px;
        box-shadow: 0 12px 30px -16px rgba(20, 58, 44, 0.12);
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .pq-step-card:hover {
        transform: translateY(-6px);
        border-color: #bfe8d4;
        box-shadow: 0 22px 44px -16px rgba(26, 139, 76, 0.18);
    }

    .pq-step-card__head {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        margin-bottom: 14px;
    }

    .pq-step-card__icon {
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

    .pq-step-card:hover .pq-step-card__icon {
        opacity: 0.18;
        transform: rotate(-6deg) scale(1.18);
    }

    .pq-step-card__icon svg {
        display: block;
        width: 1em;
        height: 1em;
    }

    .pq-step-card__num {
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: #9cb5a8;
    }

    .pq-step-card__title {
        position: relative;
        z-index: 2;
        font-size: 19px;
        font-weight: 800;
        color: #143a2c;
        line-height: 1.35;
        margin-bottom: 10px;
    }

    .pq-step-card__desc {
        position: relative;
        z-index: 2;
        font-size: 14.5px;
        color: #5b6b66;
        line-height: 1.75;
        margin: 0;
    }

    /* ================= 4. GALERI STACK CARD CAROUSEL ================= */
    .pq-gallery-section {
        overflow: hidden;
    }

    .pq-stack-wrap {
        max-width: 960px;
        margin: 0 auto;
        padding: 0 24px;
        position: relative;
    }

    .pq-stack {
        position: relative;
        width: 100%;
        max-width: 680px;
        height: 420px;
        margin: 0 auto;
        perspective: 1200px;
        touch-action: pan-y;
        user-select: none;
    }

    .pq-stack__card {
        position: absolute;
        inset: 0;
        border-radius: 24px;
        overflow: hidden;
        background: #0d2b1f;
        border: 1px solid rgba(255, 255, 255, 0.65);
        box-shadow: 0 22px 54px -16px rgba(10, 48, 32, 0.28);
        transform-origin: center center;
        transition:
            transform 0.58s cubic-bezier(0.22, 1, 0.36, 1),
            opacity 0.45s ease,
            filter 0.45s ease,
            box-shadow 0.45s ease;
        cursor: grab;
        will-change: transform, opacity;
    }

    .pq-stack__card:active {
        cursor: grabbing;
    }

    .pq-stack__card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        pointer-events: none;
    }

    .pq-stack__card::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(4, 34, 22, 0.84) 0%, rgba(4, 34, 22, 0.28) 38%, transparent 68%);
        pointer-events: none;
    }

    .pq-stack__caption {
        position: absolute;
        left: 28px;
        right: 28px;
        bottom: 24px;
        z-index: 2;
        margin: 0;
        color: #ffffff;
        font-size: 20px;
        font-weight: 700;
        line-height: 1.35;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.45);
        pointer-events: none;
    }

    .pq-stack__counter {
        position: absolute;
        top: 18px;
        right: 20px;
        z-index: 2;
        padding: 5px 13px;
        border-radius: 999px;
        background: rgba(4, 34, 22, 0.56);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        color: rgba(255, 255, 255, 0.94);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.08em;
        font-variant-numeric: tabular-nums;
        pointer-events: none;
    }

    .pq-stack__card[data-pos="0"] {
        z-index: 5;
        opacity: 1;
        filter: brightness(1);
        transform: translate3d(0, 0, 0) scale(1) rotate(0deg);
        box-shadow: 0 28px 64px -18px rgba(10, 48, 32, 0.34);
    }

    .pq-stack__card[data-pos="1"] {
        z-index: 4;
        opacity: 0.92;
        filter: brightness(0.84);
        transform: translate3d(62px, 16px, 0) scale(0.92) rotate(3.4deg);
        cursor: pointer;
    }

    .pq-stack__card[data-pos="-1"] {
        z-index: 4;
        opacity: 0.92;
        filter: brightness(0.84);
        transform: translate3d(-62px, 16px, 0) scale(0.92) rotate(-3.4deg);
        cursor: pointer;
    }

    .pq-stack__card[data-pos="2"] {
        z-index: 3;
        opacity: 0.65;
        filter: brightness(0.72);
        transform: translate3d(104px, 30px, 0) scale(0.84) rotate(6deg);
        cursor: pointer;
    }

    .pq-stack__card[data-pos="-2"] {
        z-index: 3;
        opacity: 0.65;
        filter: brightness(0.72);
        transform: translate3d(-104px, 30px, 0) scale(0.84) rotate(-6deg);
        cursor: pointer;
    }

    .pq-stack__card[data-pos="hidden"] {
        z-index: 1;
        opacity: 0;
        pointer-events: none;
        transform: translate3d(0, 32px, 0) scale(0.8);
    }

    .pq-stack__controls {
        margin-top: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 18px;
    }

    .pq-stack__btn {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 1px solid rgba(26, 139, 76, 0.25);
        background: #ffffff;
        color: #143a2c;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 6px 18px rgba(20, 58, 44, 0.08);
        transition: background 0.22s ease, color 0.22s ease, transform 0.22s ease, border-color 0.22s ease;
    }

    .pq-stack__btn:hover {
        background: #00875A;
        border-color: #00875A;
        color: #ffffff;
        transform: translateY(-2px);
    }

    .pq-stack__btn svg {
        width: 20px;
        height: 20px;
    }

    .pq-stack__dots {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .pq-stack__dot {
        width: 8px;
        height: 8px;
        padding: 0;
        border: none;
        border-radius: 999px;
        background: rgba(20, 58, 44, 0.22);
        cursor: pointer;
        transition: width 0.3s ease, background 0.3s ease;
    }

    .pq-stack__dot.is-active {
        width: 28px;
        background: #00875A;
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 991px) {
        .pq-hero {
            padding: 60px 0 70px;
        }

        .pq-hero__inner {
            flex-direction: column;
            align-items: stretch;
            gap: 40px;
            padding: 0 20px;
        }

        .pq-hero__desc,
        .pq-hero__chips {
            max-width: none;
        }

        .pq-hero__float-pill {
            right: 8px;
        }

        .pq-about__grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .pq-about__pillars {
            flex-direction: column;
            gap: 14px;
        }

        .pq-about__pillars:hover .pq-pillar:not(:hover) {
            flex: 1 1 0;
            opacity: 1;
        }

        .pq-pillar {
            min-height: 0;
            flex-direction: column;
            align-items: flex-start;
            padding: 24px 22px;
        }

        .pq-pillar:hover,
        .pq-pillar:focus-visible,
        .pq-pillar.is-open {
            flex: 1 1 0 !important;
        }

        .pq-pillar__reveal {
            max-width: none;
            width: 100%;
            max-height: 0;
            padding-left: 0 !important;
            margin-left: 0 !important;
            border-left: none !important;
            transform: translateY(8px);
            transition: max-height 0.42s ease, opacity 0.3s ease, transform 0.35s ease, margin-top 0.35s ease;
        }

        .pq-pillar:hover .pq-pillar__reveal,
        .pq-pillar:focus-visible .pq-pillar__reveal,
        .pq-pillar.is-open .pq-pillar__reveal {
            max-width: none;
            max-height: 220px;
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1.5px solid #cde6d8;
            transform: translateY(0);
        }

        .pq-pillar__desc {
            min-width: 0;
            max-width: none;
        }

        .pq-steps {
            grid-template-columns: 1fr;
        }

        .pq-stack {
            height: 360px;
            max-width: 560px;
        }

        .pq-stack__card[data-pos="1"] {
            transform: translate3d(36px, 14px, 0) scale(0.93) rotate(2.6deg);
        }

        .pq-stack__card[data-pos="-1"] {
            transform: translate3d(-36px, 14px, 0) scale(0.93) rotate(-2.6deg);
        }
    }

    @media (max-width: 575px) {
        .pq-about__grid {
            grid-template-columns: 1fr;
        }

        section.pq-stack-overlap {
            border-radius: 24px 24px 0 0;
        }

        .pq-stack {
            height: 290px;
        }

        .pq-stack__caption {
            left: 18px;
            right: 18px;
            bottom: 16px;
            font-size: 16px;
        }

        .pq-stack__card[data-pos="1"] {
            transform: translate3d(20px, 10px, 0) scale(0.94) rotate(2deg);
        }

        .pq-stack__card[data-pos="-1"] {
            transform: translate3d(-20px, 10px, 0) scale(0.94) rotate(-2deg);
        }
    }
</style>
@endsection

@section('pageGeneral')
@php
    $heroTagline = @$landing->tagline ?: 'Makanan Qurban Siap Saji untuk Seluruh Indonesia';
    $heroTitle = @$landing->title ?: 'Program Pengolahan Hewan Qurban';
    $heroDescription = @$landing->description ?: 'Program pengolahan hewan qurban menjadi makanan siap saji (Rendang & Bakso) yang higienis dan tahan lama untuk didistribusikan kepada masyarakat dhuafa di Kota Bandung hingga pelosok seluruh Indonesia.';

    $pqSvg = [
        'utensils'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>',
        'shield'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>',
        'globe'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
        'package'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>',
        'map-pin'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        'hand-heart' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M11 14h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16"/><path d="m7 20 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a2 2 0 0 0-2.75-2.91l-4.2 3.9"/><path d="m2 15 6 6"/><path d="M19.5 8.5c.7-.7 1.5-1.6 1.5-2.7A2.73 2.73 0 0 0 16 4a2.78 2.78 0 0 0-5 1.8c0 1.2.8 2 1.5 2.8L16 12Z"/></svg>',
        'target'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>',
        'users'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'truck'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
    ];

    $pqHeroThemes = [
        ['accent' => '#1a8b4c', 'shadow' => 'rgba(45, 212, 167, 0.26)', 'sparkle' => '#f59e0b', 'font' => "'Handflair', cursive"],
        ['accent' => '#e05a2b', 'shadow' => 'rgba(253, 127, 75, 0.25)', 'sparkle' => '#1a8b4c', 'font' => "'TanFont', serif"],
        ['accent' => '#0d7490', 'shadow' => 'rgba(45, 212, 191, 0.26)', 'sparkle' => '#f59e0b', 'font' => "'Handflair', cursive"],
        ['accent' => '#b45309', 'shadow' => 'rgba(245, 158, 11, 0.28)', 'sparkle' => '#1a8b4c', 'font' => "'TanFont', serif"],
        ['accent' => '#3730a3', 'shadow' => 'rgba(129, 140, 248, 0.25)', 'sparkle' => '#f59e0b', 'font' => "'Handflair', cursive"],
        ['accent' => '#be185d', 'shadow' => 'rgba(244, 114, 182, 0.25)', 'sparkle' => '#f59e0b', 'font' => "'TanFont', serif"],
        ['accent' => '#166534', 'shadow' => 'rgba(74, 222, 128, 0.26)', 'sparkle' => '#e05a2b', 'font' => "'Handflair', cursive"],
    ];
    $pqHeroTheme = $pqHeroThemes[array_rand($pqHeroThemes)];
@endphp

<!-- 1. HERO PEACE QURBAN (STICKY PANEL) -->
<section class="pq-hero pq-stack-panel" data-pq-hero-sticky style="--pq-accent-color: {{ $pqHeroTheme['accent'] }}; --pq-accent-shadow: {{ $pqHeroTheme['shadow'] }}; --pq-sparkle-color: {{ $pqHeroTheme['sparkle'] }}; --pq-brand-font: {{ $pqHeroTheme['font'] }};">
    <div class="pq-hero__inner">
        <div class="pq-hero__content">
            <div class="pq-hero__brand">
                Peace Qurban
                <span class="pq-hero__brand-sparkle" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
                </span>
            </div>

            <h1 class="pq-hero__title">
                {{ $heroTitle }}
                <span class="pq-hero__title-accent">
                    Siap Saji
                    <svg class="pq-hero__squiggle" viewBox="0 0 220 14" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M3 9 Q 16 3 29 9 T 55 9 T 81 9 T 107 9 T 133 9 T 159 9 T 185 9 T 211 9"
                              fill="none" stroke="{{ $pqHeroTheme['accent'] }}" stroke-width="5" stroke-linecap="round"/>
                    </svg>
                </span>
            </h1>

            <p class="pq-hero__desc">{{ $heroDescription }}</p>
        </div>

        <div class="pq-hero__visual">
            <div class="pq-hero__showcase">
                <div class="pq-qurban-scene" aria-label="Ilustrasi animasi sapi dan domba suasana Idul Adha Peace Qurban">
                    <svg class="pq-qurban-svg" viewBox="0 0 460 390" fill="none" xmlns="http://www.w3.org/2000/svg" role="img">
                        <defs>
                            <linearGradient id="pqAuraBlob" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#dcfce7" stop-opacity="0.92"/>
                                <stop offset="100%" stop-color="#fef3c7" stop-opacity="0.72"/>
                            </linearGradient>
                            <linearGradient id="pqIslandTop" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#34b36d"/>
                                <stop offset="100%" stop-color="#15803d"/>
                            </linearGradient>
                            <linearGradient id="pqIslandEdge" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#166534"/>
                                <stop offset="100%" stop-color="#0b4624"/>
                            </linearGradient>
                            <radialGradient id="pqSun" cx="50%" cy="50%" r="50%">
                                <stop offset="0%" stop-color="#fde047" stop-opacity="0.9"/>
                                <stop offset="65%" stop-color="#facc15" stop-opacity="0.28"/>
                                <stop offset="100%" stop-color="#facc15" stop-opacity="0"/>
                            </radialGradient>
                        </defs>

                        <!-- Aura Organik Lembut di Belakang (Tanpa Bingkai Kotak) -->
                        <path d="M98 258 C56 206 72 114 134 78 C196 42 292 48 352 94 C412 140 426 226 382 284 C338 342 140 310 98 258 Z" fill="url(#pqAuraBlob)"/>

                        <!-- Matahari Hangat -->
                        <circle class="pq-sun-glow" cx="358" cy="88" r="50" fill="url(#pqSun)"/>
                        <circle cx="358" cy="88" r="22" fill="#fbbf24"/>

                        <!-- Bulan Sabit & Bintang Idul Adha Mengambang -->
                        <g class="pq-lantern">
                            <path d="M88 64 C76 64 68 74 68 86 C68 97 77 106 89 106 C82 102 79 95 79 86 C79 77 84 69 92 65 C90.7 64.3 89.4 64 88 64 Z" fill="#f59e0b"/>
                            <circle cx="98" cy="84" r="3.2" fill="#f59e0b"/>
                        </g>

                        <!-- Awan Lembut Mengambang -->
                        <g class="pq-cloud-1" opacity="0.92">
                            <path d="M128 112h52a13 13 0 0 0 0-26 18 18 0 0 0-34-4 13 13 0 0 0-18 13 9 9 0 0 0 0 17Z" fill="#ffffff"/>
                        </g>
                        <g class="pq-cloud-2" opacity="0.85">
                            <path d="M250 76h42a10 10 0 0 0 0-20 14 14 0 0 0-26-3 10 10 0 0 0-16 10 7 7 0 0 0 0 13Z" fill="#ffffff"/>
                        </g>

                        <!-- Siluet Kubah & Menara Masjid Halus di Latar -->
                        <g opacity="0.22" fill="#0d6e40">
                            <rect x="200" y="182" width="11" height="58" rx="2"/>
                            <path d="M205.5 166l6.5 16h-13l6.5-16Z"/>
                            <rect x="294" y="182" width="11" height="58" rx="2"/>
                            <path d="M299.5 166l6.5 16h-13l6.5-16Z"/>
                            <path d="M253 166c-18 11-28 24-28 40h56c0-16-10-29-28-40Z"/>
                            <rect x="218" y="206" width="70" height="40"/>
                        </g>

                        <!-- Pulau Rumput Mengambang (Pengganti Bingkai) -->
                        <ellipse cx="236" cy="346" rx="188" ry="30" fill="url(#pqIslandEdge)"/>
                        <ellipse cx="236" cy="336" rx="190" ry="32" fill="url(#pqIslandTop)"/>

                        <!-- Rumput Kecil Bergoyang -->
                        <g class="pq-grass" stroke="#86efac" stroke-width="3" stroke-linecap="round" opacity="0.8">
                            <path d="M74 336 Q70 322 64 316"/>
                            <path d="M79 336 Q81 320 85 313"/>
                            <path d="M392 338 Q388 324 382 318"/>
                            <path d="M397 338 Q400 322 406 316"/>
                        </g>

                        <!-- Bayangan Sapi & Domba di Atas Pulau Rumput -->
                        <ellipse cx="174" cy="338" rx="76" ry="12" fill="#083d1f" opacity="0.34"/>
                        <ellipse cx="336" cy="348" rx="56" ry="10" fill="#083d1f" opacity="0.36"/>

                        <!-- ================= SAPI QURBAN (ANIMASI) ================= -->
                        <g class="pq-cow-body">
                            <g class="pq-cow-tail">
                                <path d="M104 252 Q82 266 86 294" stroke="#ffffff" stroke-width="6" stroke-linecap="round" fill="none"/>
                                <ellipse cx="86" cy="298" rx="6" ry="9" fill="#5c4033"/>
                            </g>

                            <rect x="120" y="282" width="16" height="54" rx="7" fill="#e2e8f0"/>
                            <rect x="120" y="324" width="16" height="12" rx="4" fill="#3e2723"/>
                            <rect x="204" y="282" width="16" height="54" rx="7" fill="#e2e8f0"/>
                            <rect x="204" y="324" width="16" height="12" rx="4" fill="#3e2723"/>

                            <rect x="140" y="286" width="17" height="52" rx="7" fill="#ffffff"/>
                            <rect x="140" y="326" width="17" height="12" rx="4" fill="#4e342e"/>
                            <rect x="222" y="286" width="17" height="52" rx="7" fill="#ffffff"/>
                            <rect x="222" y="326" width="17" height="12" rx="4" fill="#4e342e"/>

                            <rect x="102" y="220" width="144" height="82" rx="38" fill="#ffffff"/>
                            <path d="M130 220 C152 220 160 244 144 256 C130 266 110 254 110 236 C110 226 120 220 130 220 Z" fill="#6d4c41"/>
                            <ellipse cx="194" cy="262" rx="22" ry="16" fill="#6d4c41"/>
                            <circle cx="166" cy="280" r="10" fill="#6d4c41"/>

                            <path d="M220 230 Q236 254 224 276" stroke="#0b6e41" stroke-width="10" stroke-linecap="round" fill="none"/>
                            <circle cx="229" cy="270" r="6" fill="#fbbf24"/>

                            <g class="pq-cow-head">
                                <path d="M234 204 Q224 182 236 176 Q240 190 244 200 Z" fill="#e7d3b0"/>
                                <path d="M266 204 Q276 182 264 176 Q260 190 256 200 Z" fill="#e7d3b0"/>
                                <ellipse class="pq-cow-ear" cx="226" cy="212" rx="14" ry="7" transform="rotate(-18 226 212)" fill="#6d4c41"/>
                                <ellipse cx="274" cy="212" rx="14" ry="7" transform="rotate(18 274 212)" fill="#6d4c41"/>
                                <rect x="226" y="196" width="48" height="54" rx="22" fill="#ffffff"/>
                                <path d="M226 212 C226 200 238 196 250 196 L250 220 C240 222 226 220 226 212 Z" fill="#6d4c41"/>
                                <circle class="pq-eye-blink" cx="240" cy="220" r="4" fill="#1e293b"/>
                                <circle class="pq-eye-blink" cx="260" cy="220" r="4" fill="#1e293b"/>
                                <circle cx="241.3" cy="218.7" r="1.2" fill="#ffffff"/>
                                <circle cx="261.3" cy="218.7" r="1.2" fill="#ffffff"/>
                                <rect x="227" y="230" width="46" height="26" rx="13" fill="#fbcfe8"/>
                                <circle cx="241" cy="242" r="2.6" fill="#9d174d" opacity="0.65"/>
                                <circle cx="259" cy="242" r="2.6" fill="#9d174d" opacity="0.65"/>
                            </g>
                        </g>

                        <!-- ================= DOMBA QURBAN (ANIMASI) ================= -->
                        <g class="pq-sheep-group">
                            <rect x="310" y="310" width="10" height="36" rx="5" fill="#475569"/>
                            <rect x="358" y="310" width="10" height="36" rx="5" fill="#475569"/>
                            <rect x="322" y="314" width="11" height="35" rx="5" fill="#334155"/>
                            <rect x="346" y="314" width="11" height="35" rx="5" fill="#334155"/>

                            <circle cx="382" cy="290" r="9" fill="#f1f5f9"/>

                            <g fill="#ffffff">
                                <circle cx="316" cy="286" r="22"/>
                                <circle cx="340" cy="276" r="25"/>
                                <circle cx="364" cy="288" r="22"/>
                                <circle cx="352" cy="306" r="20"/>
                                <circle cx="326" cy="306" r="21"/>
                                <circle cx="340" cy="294" r="24"/>
                            </g>
                            <path d="M312 312 Q340 326 370 310" stroke="#e2e8f0" stroke-width="4" stroke-linecap="round" fill="none"/>
                            <path d="M302 290 Q314 302 326 292" stroke="#16a34a" stroke-width="6" stroke-linecap="round" fill="none"/>

                            <g class="pq-sheep-head">
                                <ellipse class="pq-sheep-ear" cx="312" cy="266" rx="11" ry="6" transform="rotate(-24 312 266)" fill="#334155"/>
                                <ellipse cx="276" cy="270" rx="11" ry="6" transform="rotate(24 276 270)" fill="#334155"/>
                                <rect x="276" y="260" width="36" height="42" rx="18" fill="#334155"/>
                                <circle cx="288" cy="260" r="8" fill="#ffffff"/>
                                <circle cx="298" cy="258" r="9" fill="#ffffff"/>
                                <circle cx="306" cy="262" r="7" fill="#ffffff"/>
                                <path d="M280 260 Q272 250 280 248" stroke="#e7d3b0" stroke-width="4" stroke-linecap="round" fill="none"/>
                                <circle class="pq-eye-blink" cx="287" cy="278" r="3.4" fill="#ffffff"/>
                                <circle class="pq-eye-blink" cx="301" cy="278" r="3.4" fill="#ffffff"/>
                                <circle cx="286.5" cy="278" r="1.8" fill="#0f172a"/>
                                <circle cx="300.5" cy="278" r="1.8" fill="#0f172a"/>
                                <path d="M290 290 Q294 294 298 290" stroke="#cbd5e1" stroke-width="2" stroke-linecap="round" fill="none"/>
                            </g>
                        </g>
                    </svg>
                </div>
                <div class="pq-qurban-ground-shadow" aria-hidden="true"></div>
            </div>
        </div>
    </div>
</section>

<!-- 2. TENTANG PROGRAM (NAIK MENIMPA HERO) -->
<section class="pq-about pq-stack-overlap" data-pq-about-overlap>
    <div class="pq-about__inner">
        <span class="pq-about__tagline">Tentang Program</span>
        <h2 class="pq-about__title">Apa itu Peace Qurban?</h2>
        <p class="pq-about__desc">
            <strong>Peace Qurban LAZ Graha Dhuafa Indonesia</strong> adalah program pengolahan hewan qurban menjadi
            <strong>makanan siap saji berupa Rendang dan Bakso</strong> yang higienis serta tahan lama. Inovasi ini
            memastikan manfaat daging qurban dapat menjangkau masyarakat dhuafa di Kota Bandung hingga wilayah pelosok
            Indonesia seperti <strong>NTT, NTB, dan Merauke</strong> secara merata.
        </p>

        @php
            $tujuanText = @$dokumentasi->tujuan
                ?: 'Mengoptimalkan manfaat daging qurban melalui pengolahan menjadi makanan siap saji (Rendang & Bakso) agar bergizi, tahan lama, dan merata hingga ke pelosok negeri.';
            $sasaranText = @$dokumentasi->sasaran
                ?: 'Masyarakat dhuafa, anak yatim, keluarga prasejahtera di Kota Bandung, luar Kota Bandung, hingga wilayah 3T dan terdampak bencana seperti NTT, NTB, dan Merauke.';
            $ashnafText = @$dokumentasi->ashnaf
                ?: 'Fakir, miskin, dan saudara dhuafa di daerah yang jarang menikmati daging qurban, disalurkan secara amanah dan tepat sasaran.';
            $pqPillars = [
                ['num' => '01', 'icon' => 'target',     'title' => 'Tujuan',  'desc' => $tujuanText],
                ['num' => '02', 'icon' => 'users',      'title' => 'Sasaran', 'desc' => $sasaranText],
                ['num' => '03', 'icon' => 'hand-heart', 'title' => 'Asnaf',   'desc' => $ashnafText],
            ];
        @endphp
        <div class="pq-about__pillars" id="pqPillars">
            @foreach($pqPillars as $pqp)
                <div class="pq-pillar" tabindex="0" role="button" aria-expanded="false">
                    <span class="pq-pillar__icon" aria-hidden="true">{!! $pqSvg[$pqp['icon']] !!}</span>
                    <div class="pq-pillar__lead">
                        <span class="pq-pillar__num">{{ $pqp['num'] }}</span>
                        <h3 class="pq-pillar__title">{{ $pqp['title'] }}</h3>
                        <span class="pq-pillar__hint" aria-hidden="true">
                            Selengkapnya
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                            </svg>
                        </span>
                    </div>
                    <div class="pq-pillar__reveal">
                        <p class="pq-pillar__desc">{!! nl2br(e($pqp['desc'])) !!}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('website.partials.subprogram-timeline', ['timelineTitle' => 'Peace Qurban'])

<!-- 3. TAHAPAN & AKSI NYATA PEACE QURBAN (SESUAI PROFIL LAZ GDI HAL. 09) -->
<section class="pq-section" id="tahapan">
    <div class="pq-section__head">
        <h2 class="pq-section__title">Aksi Nyata Peace Qurban</h2>
    </div>

    <div class="pq-steps">
        <div class="pq-step-card">
            <span class="pq-step-card__icon" aria-hidden="true">{!! $pqSvg['shield'] !!}</span>
            <div class="pq-step-card__head">
                <span class="pq-step-card__num">01</span>
            </div>
            <h3 class="pq-step-card__title">Menghimpun Hewan dan Penyembelihan</h3>
            <p class="pq-step-card__desc">
                Penghimpunan hewan qurban dari para shohibul qurban yang sehat dan memenuhi syarat, dilanjutkan proses penyembelihan sesuai syariat Islam secara higienis.
            </p>
        </div>

        <div class="pq-step-card">
            <span class="pq-step-card__icon" aria-hidden="true">{!! $pqSvg['utensils'] !!}</span>
            <div class="pq-step-card__head">
                <span class="pq-step-card__num">02</span>
            </div>
            <h3 class="pq-step-card__title">Aksi Berbagi Rendang dan Bakso di Kota Bandung</h3>
            <p class="pq-step-card__desc">
                Pengolahan daging qurban menjadi rendang dan bakso siap saji yang praktis, lezat, dan bergizi untuk langsung dibagikan kepada masyarakat dhuafa di Kota Bandung.
            </p>
        </div>

        <div class="pq-step-card">
            <span class="pq-step-card__icon" aria-hidden="true">{!! $pqSvg['truck'] !!}</span>
            <div class="pq-step-card__head">
                <span class="pq-step-card__num">03</span>
            </div>
            <h3 class="pq-step-card__title">Aksi Berbagi Rendang dan Bakso ke Luar Kota Bandung</h3>
            <p class="pq-step-card__desc">
                Distribusi makanan siap saji tahan lama menjangkau masyarakat dhuafa di luar Kota Bandung hingga pelosok Indonesia seperti NTT, NTB, dan Merauke.
            </p>
        </div>
    </div>
</section>

<!-- 4. GALERI PENYALURAN PEACE QURBAN (STACK CARD CAROUSEL, 1 TEKS PER FOTO) -->
@if(!empty($galeri))
<section class="pq-section pq-section--alt pq-gallery-section" id="galeri">
    <div class="pq-section__head">
        <h2 class="pq-section__title">Galeri Penyaluran Peace Qurban</h2>
    </div>

    <div class="pq-stack-wrap" id="pqStackCarousel">
        <div class="pq-stack" data-pq-stack>
            @foreach($galeri as $gIdx => $g)
                @php
                    $singleText = !empty($g['judul']) ? $g['judul'] : ($g['caption'] ?? '');
                @endphp
                <div class="pq-stack__card" data-stack-index="{{ $gIdx }}" data-pos="hidden">
                    <img src="{{ $g['src'] }}" alt="{{ $singleText ?: ($g['alt'] ?? 'Galeri Peace Qurban') }}" draggable="false"/>
                    <span class="pq-stack__counter">{{ str_pad($gIdx + 1, 2, '0', STR_PAD_LEFT) }} / {{ str_pad(count($galeri), 2, '0', STR_PAD_LEFT) }}</span>
                    @if($singleText !== '')
                        <p class="pq-stack__caption">{{ $singleText }}</p>
                    @endif
                </div>
            @endforeach
        </div>

        @if(count($galeri) > 1)
        <div class="pq-stack__controls">
            <button type="button" class="pq-stack__btn" data-stack-prev aria-label="Foto sebelumnya">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </button>

            <div class="pq-stack__dots" role="tablist" aria-label="Navigasi galeri">
                @foreach($galeri as $gIdx => $g)
                    <button type="button"
                            class="pq-stack__dot {{ $gIdx === 0 ? 'is-active' : '' }}"
                            data-stack-dot="{{ $gIdx }}"
                            aria-label="Foto {{ $gIdx + 1 }}"></button>
                @endforeach
            </div>

            <button type="button" class="pq-stack__btn" data-stack-next aria-label="Foto berikutnya">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </button>
        </div>
        @endif
    </div>
</section>
@endif

@include('website.partials.subprogram-gallery-compare', ['galeri' => $galeri ?? [], 'galleryTitle' => 'Peace Qurban'])
@include('website.partials.subprogram-testimoni', ['testimoni' => $testimoni ?? null])
@include('website.partials.subprogram-faq', ['faq' => $faq ?? [], 'faqTitle' => 'Peace Qurban'])
@include('website.partials.program-cta', ['ctaTitle' => 'Peace Qurban'])

@endsection

@push('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script>
(function () {
    /* 1. Sticky Stacking Hero -> Tentang Peace Qurban (scrub 2.2s) */
    var hero = document.querySelector('[data-pq-hero-sticky]');
    var heroInner = hero ? hero.querySelector('.pq-hero__inner') : null;
    var about = document.querySelector('[data-pq-about-overlap]');
    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (hero && about) {
        function recalcTop() {
            var vh = window.innerHeight || document.documentElement.clientHeight;
            var h = hero.offsetHeight;
            hero.style.setProperty('--sticky-top', (h > vh ? (vh - h) : 0) + 'px');
        }
        recalcTop();
        window.addEventListener('resize', recalcTop, { passive: true });
        window.addEventListener('load', recalcTop);

        if (!prefersReduced && window.gsap && window.ScrollTrigger) {
            gsap.registerPlugin(ScrollTrigger);
            if (heroInner) {
                gsap.to(heroInner, {
                    scale: 0.93, y: -36, opacity: 0.65, ease: 'none',
                    scrollTrigger: { trigger: about, start: 'top bottom', end: 'top 10%', scrub: 2.2 }
                });
            }
            gsap.to(hero, {
                '--panel-dim': 0.22, ease: 'none',
                scrollTrigger: { trigger: about, start: 'top bottom', end: 'top 10%', scrub: 2.2 }
            });
            gsap.fromTo(about, { y: 120 }, {
                y: 0, ease: 'none',
                scrollTrigger: { trigger: about, start: 'top bottom', end: 'top 12%', scrub: 2.2 }
            });
        }
    }

    /* 2. Animasi Angka Statistik Saat Scroll */
    var statsGrid = document.getElementById('pqStatsGrid');
    if (statsGrid) {
        var counters = statsGrid.querySelectorAll('[data-pq-counter]');
        var counted = false;
        function runCount() {
            if (counted) return;
            counted = true;
            counters.forEach(function (el) {
                var target = parseInt(el.getAttribute('data-pq-counter'), 10) || 0;
                if (prefersReduced || target <= 1) { el.textContent = String(target); return; }
                var dur = target >= 100 ? 1500 : 1000;
                var startT = null;
                function step(ts) {
                    if (!startT) startT = ts;
                    var p = Math.min((ts - startT) / dur, 1);
                    var eased = p === 1 ? 1 : 1 - Math.pow(2, -10 * p);
                    el.textContent = String(Math.round(1 + (target - 1) * eased));
                    if (p < 1) window.requestAnimationFrame(step);
                    else el.textContent = String(target);
                }
                window.requestAnimationFrame(step);
            });
        }
        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) { if (e.isIntersecting) { runCount(); io.disconnect(); } });
            }, { threshold: 0.25 });
            io.observe(statsGrid);
        } else {
            runCount();
        }
    }

    /* 3. Stack Card Gallery Carousel */
    var root = document.getElementById('pqStackCarousel');
    if (!root) return;
    var stack = root.querySelector('[data-pq-stack]');
    var cards = Array.prototype.slice.call(root.querySelectorAll('.pq-stack__card'));
    var dots = Array.prototype.slice.call(root.querySelectorAll('[data-stack-dot]'));
    var prevBtn = root.querySelector('[data-stack-prev]');
    var nextBtn = root.querySelector('[data-stack-next]');
    var total = cards.length;
    if (!total) return;

    var active = 0;
    var timer = null;

    function getOffset(index) {
        var diff = (index - active + total) % total;
        if (diff > total / 2) diff -= total;
        return diff;
    }

    function render() {
        cards.forEach(function (card, idx) {
            var offset = getOffset(idx);
            if (offset === 0) card.setAttribute('data-pos', '0');
            else if (offset === 1) card.setAttribute('data-pos', '1');
            else if (offset === -1) card.setAttribute('data-pos', '-1');
            else if (offset === 2) card.setAttribute('data-pos', '2');
            else if (offset === -2) card.setAttribute('data-pos', '-2');
            else card.setAttribute('data-pos', 'hidden');
        });
        dots.forEach(function (d, idx) { d.classList.toggle('is-active', idx === active); });
    }

    function goTo(idx) {
        active = (idx % total + total) % total;
        render();
    }

    function startAuto() {
        if (prefersReduced || total <= 1) return;
        stopAuto();
        timer = setInterval(function () { goTo(active + 1); }, 4500);
    }

    function stopAuto() {
        if (timer) { clearInterval(timer); timer = null; }
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { goTo(active - 1); startAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { goTo(active + 1); startAuto(); });
    dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            goTo(parseInt(dot.getAttribute('data-stack-dot'), 10) || 0);
            startAuto();
        });
    });
    cards.forEach(function (card, idx) {
        card.addEventListener('click', function () {
            if (idx !== active) { goTo(idx); startAuto(); }
        });
    });

    var startX = 0;
    var dragging = false;
    if (stack && total > 1) {
        stack.addEventListener('pointerdown', function (e) {
            if (e.pointerType === 'mouse' && e.button !== 0) return;
            dragging = true;
            startX = e.clientX;
            stopAuto();
        });
        window.addEventListener('pointerup', function (e) {
            if (!dragging) return;
            dragging = false;
            var dx = e.clientX - startX;
            if (dx <= -45) goTo(active + 1);
            else if (dx >= 45) goTo(active - 1);
            startAuto();
        });
        root.addEventListener('mouseenter', stopAuto);
        root.addEventListener('mouseleave', startAuto);
    }

    render();
    startAuto();
})();

/* Konsep 1 Tujuan / Sasaran / Asnaf: dukungan tap/klik & keyboard */
(function () {
    var wrap = document.getElementById('pqPillars');
    if (!wrap) return;
    var cards = wrap.querySelectorAll('.pq-pillar');

    function toggleCard(card) {
        var willOpen = !card.classList.contains('is-open');
        cards.forEach(function (c) {
            c.classList.remove('is-open');
            c.setAttribute('aria-expanded', 'false');
        });
        if (willOpen) {
            card.classList.add('is-open');
            card.setAttribute('aria-expanded', 'true');
        }
    }

    cards.forEach(function (card) {
        card.addEventListener('click', function () { toggleCard(card); });
        card.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleCard(card);
            }
        });
    });
})();
</script>
@endpush
