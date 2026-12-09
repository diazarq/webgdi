@extends('layout.layout-page', ['active' => [], 'hidePageHeader' => true])

@section('title', $pageTitle)

@section('style')
<style>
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

    /* Sticky Stacking: khusus Hero (bagian awal) ditimpa pelan oleh "Apa itu Wakaf & Hibah?" */
    section.wakaf-stack-panel {
        position: sticky;
        top: var(--sticky-top, 0px);
        z-index: 10;
        will-change: transform;
    }

    section.wakaf-stack-panel .wakaf-hero__inner {
        will-change: transform, opacity;
        transform-origin: center center;
    }

    section.wakaf-stack-panel::after {
        content: "";
        position: absolute;
        inset: 0;
        background: #041f15;
        opacity: var(--panel-dim, 0);
        pointer-events: none;
        z-index: 9;
    }

    section.wakaf-stack-overlap {
        position: relative;
        z-index: 20;
        border-radius: 36px 36px 0 0;
        box-shadow: 0 -28px 68px rgba(4, 35, 26, 0.16);
        will-change: transform;
    }

    .wakaf-section {
        position: relative;
        z-index: 20;
        background-color: #ffffff;
    }

    .site-footer {
        position: relative;
        z-index: 20;
    }

    @media (max-width: 767px) {
        section.wakaf-stack-overlap {
            border-radius: 24px 24px 0 0;
            box-shadow: 0 -16px 38px rgba(4, 35, 26, 0.14);
        }
    }

    /* Navbar hijau solid mengikuti tema */
    .main-header-two {
        position: relative;
        background: linear-gradient(135deg, #04231a 0%, #06301f 50%, #0a4a2e 100%);
    }

    /* ================= Hero (gaya cerah ala landing kampanye) ================= */
    .wakaf-hero {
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

    .wakaf-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(0, 135, 90, 0.10) 1.2px, transparent 1.2px);
        background-size: 26px 26px;
        pointer-events: none;
        z-index: 0;
    }

    .wakaf-hero__inner {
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

    .wakaf-hero__content {
        flex: 1 1 50%;
        min-width: 0;
    }

    .wakaf-hero__visual {
        flex: 1 1 50%;
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px 0 10px;
    }

    /* Brand hijau ala tulisan tangan + kilau */
    .wakaf-hero__brand {
        position: relative;
        display: inline-block;
        transform: rotate(-2deg);
        font-size: clamp(38px, 4.2vw, 54px);
        font-weight: 800;
        font-style: italic;
        line-height: 1.05;
        letter-spacing: 0.01em;
        color: #1a8b4c;
        text-shadow: 2px 2px 0 rgba(45, 212, 167, 0.25);
        margin-bottom: 18px;
    }

    .wakaf-hero__brand-sparkle {
        position: absolute;
        top: -12px;
        right: -28px;
        display: inline-flex;
        color: #f59e0b;
        transform: rotate(12deg);
    }

    .wakaf-hero__brand-sparkle svg {
        width: 22px;
        height: 22px;
    }

    /* Pill tagline hijau muda (italic) */
    .wakaf-hero__tagline {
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

    .wakaf-hero__tagline svg {
        width: 19px;
        height: 19px;
        flex-shrink: 0;
        color: #1a8b4c;
    }

    /* Judul besar: baris kedua hijau dengan garis bergelombang */
    .wakaf-hero__title {
        font-size: clamp(38px, 4.8vw, 60px);
        font-weight: 800;
        line-height: 1.12;
        color: #20242b;
        margin-bottom: 22px;
    }

    .wakaf-hero__title-accent {
        position: relative;
        display: inline-block;
        color: #1a8b4c;
    }

    .wakaf-hero__squiggle {
        position: absolute;
        left: 0;
        bottom: -14px;
        width: 100%;
        height: 12px;
    }

    .wakaf-hero__desc {
        font-size: 17.5px;
        line-height: 1.8;
        color: #46534c;
        max-width: 520px;
        margin-bottom: 26px;
    }

    /* Chip pill ber-emoji */
    .wakaf-hero__chips {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        max-width: 520px;
    }

    .wakaf-chip {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 10px 18px;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid #e3e9e5;
        box-shadow: 0 3px 10px rgba(20, 58, 44, 0.07);
        font-size: 14.5px;
        font-weight: 600;
        color: #26332c;
    }

    .wakaf-chip svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        color: #1a8b4c;
    }

    .wakaf-hero__cta {
        margin-top: 30px;
    }

    /* ===== Visual kanan: ilustrasi animasi Wakaf & Hibah tanpa bingkai ===== */
    .wakaf-hero__showcase {
        position: relative;
        width: min(580px, 100%);
        margin: 0 auto;
    }

    .wh-scene {
        position: relative;
        width: min(580px, 100%);
        margin: 0 auto;
        background: transparent;
        border: none;
        will-change: transform;
        animation: wakafFloat 4.6s ease-in-out infinite alternate;
    }

    .wh-svg {
        width: 100%;
        height: auto;
        display: block;
        overflow: visible;
    }

    .wakaf-hero__float-shadow {
        width: 68%;
        height: 22px;
        margin: -6px auto 0;
        border-radius: 50%;
        background: radial-gradient(50% 50% at 50% 50%, rgba(11, 79, 38, 0.20), transparent 72%);
        animation: whShadowPulse 4.6s ease-in-out infinite alternate;
    }

    .wh-ripple-1 {
        transform-box: fill-box;
        transform-origin: center;
        animation: whRipple 4.6s ease-out infinite;
    }

    .wh-ripple-2 {
        transform-box: fill-box;
        transform-origin: center;
        animation: whRipple 4.6s ease-out -2.3s infinite;
    }

    .wh-dome-glow {
        transform-box: fill-box;
        transform-origin: center;
        animation: whGlowPulse 3.6s ease-in-out infinite alternate;
    }

    .wh-tree-sway {
        transform-origin: 128px 282px;
        animation: whTreeSway 4s ease-in-out infinite alternate;
    }

    .wh-scroll-float {
        animation: whFloatItem 3.6s ease-in-out infinite alternate;
    }

    .wh-gift-bob {
        animation: whBoxBob 3.4s ease-in-out -1.2s infinite alternate;
    }

    .wh-heart-beat {
        transform-box: fill-box;
        transform-origin: center;
        animation: whHeartBeat 2s ease-in-out infinite;
    }

    .wh-sparkle-1 {
        transform-box: fill-box;
        transform-origin: center;
        animation: whSparkleRise 4s ease-in-out infinite;
    }

    .wh-sparkle-2 {
        transform-box: fill-box;
        transform-origin: center;
        animation: whSparkleRise 4.6s ease-in-out -1.6s infinite;
    }

    .wh-sparkle-3 {
        transform-box: fill-box;
        transform-origin: center;
        animation: whSparkleRise 4.2s ease-in-out -2.8s infinite;
    }

    @keyframes wakafFloat {
        from { transform: translate3d(0, 0, 0); }
        to   { transform: translate3d(0, -11px, 0); }
    }

    @keyframes whShadowPulse {
        from { transform: scaleX(1); opacity: 0.9; }
        to   { transform: scaleX(0.86); opacity: 0.52; }
    }

    @keyframes whRipple {
        0%   { transform: scale(0.76); opacity: 0.44; }
        100% { transform: scale(1.26); opacity: 0; }
    }

    @keyframes whGlowPulse {
        from { transform: scale(0.94); opacity: 0.65; }
        to   { transform: scale(1.08); opacity: 1; }
    }

    @keyframes whTreeSway {
        from { transform: rotate(-2.5deg); }
        to   { transform: rotate(2.5deg); }
    }

    @keyframes whFloatItem {
        from { transform: translateY(3px) rotate(-1deg); }
        to   { transform: translateY(-7px) rotate(1deg); }
    }

    @keyframes whBoxBob {
        from { transform: translateY(2px) rotate(1deg); }
        to   { transform: translateY(-7px) rotate(-1.2deg); }
    }

    @keyframes whHeartBeat {
        0%, 100% { transform: scale(1); }
        22%      { transform: scale(1.1); }
        44%      { transform: scale(1.01); }
        66%      { transform: scale(1.07); }
    }

    @keyframes whSparkleRise {
        0%, 100% { transform: translateY(2px) scale(0.82); opacity: 0.45; }
        50%      { transform: translateY(-8px) scale(1.12); opacity: 1; }
    }

    @media (prefers-reduced-motion: reduce) {
        .wh-scene,
        .wh-scene *,
        .wakaf-hero__float-shadow {
            animation: none !important;
        }
    }

    .wakaf-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 17px 38px;
        border-radius: 999px;
        font-size: 16px;
        font-weight: 700;
        text-decoration: none !important;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .wakaf-btn svg {
        width: 20px;
        height: 20px;
        transition: transform 0.25s ease;
    }

    .wakaf-btn--primary {
        background: linear-gradient(90deg, #ff8a3d, #ff6600);
        color: #ffffff !important;
        box-shadow: 0 14px 34px rgba(255, 102, 0, 0.35);
    }

    .wakaf-btn--primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 44px rgba(255, 102, 0, 0.45);
        color: #ffffff !important;
    }

    .wakaf-btn--primary:hover svg {
        transform: translateX(4px);
    }

    .wakaf-btn--green {
        background: linear-gradient(135deg, #0f7a3d, #1a8b4c);
        color: #ffffff !important;
        box-shadow: 0 14px 34px rgba(15, 122, 61, 0.30);
    }

    .wakaf-btn--green:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 44px rgba(15, 122, 61, 0.40);
        color: #ffffff !important;
    }

    .wakaf-btn--green:hover svg {
        transform: translateX(4px);
    }

    /* ================= Tentang program ================= */
    .wakaf-about {
        position: relative;
        z-index: 1;
        padding: 80px 0 90px;
        text-align: center;
        background-color: #f7f6f1;
        color: #1f2a24;
    }

    .wakaf-about::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(0, 135, 90, 0.07) 1.2px, transparent 1.2px);
        background-size: 26px 26px;
        pointer-events: none;
    }

    .wakaf-about__inner {
        position: relative;
        z-index: 1;
        max-width: 1080px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .wakaf-about__tagline {
        display: block;
        color: #2f7d3b;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .wakaf-about__title {
        font-size: clamp(30px, 4vw, 44px);
        font-weight: 800;
        color: #20242b;
        margin-bottom: 18px;
    }

    .wakaf-about__desc {
        font-size: 16.5px;
        line-height: 1.85;
        color: #46534c;
        max-width: 620px;
        margin: 0 auto 44px;
    }

    .wakaf-about__grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 22px;
    }

    .wakaf-stat {
        position: relative;
        overflow: hidden;
        background: #ffffff;
        border-radius: 16px;
        padding: 30px 24px 26px;
        text-align: left;
        min-height: 148px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        border: 1px solid #e7efe9;
        box-shadow: 0 10px 26px rgba(20, 58, 44, 0.10);
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .wakaf-stat:hover {
        transform: translateY(-6px);
        border-color: rgba(13, 122, 78, 0.28);
        box-shadow: 0 22px 44px rgba(26, 139, 76, 0.18);
    }

    .wakaf-stat__icon {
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

    .wakaf-stat:hover .wakaf-stat__icon {
        opacity: 0.18;
        transform: rotate(-6deg) scale(1.18);
    }

    .wakaf-stat__icon svg {
        display: block;
        width: 1em;
        height: 1em;
        stroke: currentColor;
    }

    .wakaf-stat__icon img {
        height: 96px;
        width: 96px;
        object-fit: contain;
    }

    .wakaf-stat__value {
        position: relative;
        z-index: 2;
        display: block;
        font-size: 36px;
        font-weight: 800;
        color: #0b2b1e;
        line-height: 1.15;
        margin-bottom: 8px;
    }

    .wakaf-stat__label {
        position: relative;
        z-index: 2;
        display: block;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #5b6b66;
    }

    /* ================= Kotak Tujuan / Sasaran / Asnaf (Konsep 1: Horizontal Expanding) ================= */
    .wakaf-about__pillars {
        display: flex;
        align-items: stretch;
        gap: 20px;
        margin-top: 10px;
    }

    .wakaf-pillar {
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

    .wakaf-about__pillars:hover .wakaf-pillar:not(:hover) {
        flex: 0.68 1 0;
        opacity: 0.84;
    }

    .wakaf-pillar:hover,
    .wakaf-pillar:focus-visible,
    .wakaf-pillar.is-open {
        flex: 2.75 1 0 !important;
        opacity: 1 !important;
        transform: translateY(-4px);
        border-color: rgba(0, 135, 90, 0.34);
        background: linear-gradient(135deg, #ffffff 0%, #f4fbf7 100%);
        box-shadow: 0 24px 48px -18px rgba(10, 58, 38, 0.18);
    }

    .wakaf-pillar__icon {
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

    .wakaf-pillar:hover .wakaf-pillar__icon,
    .wakaf-pillar:focus-visible .wakaf-pillar__icon,
    .wakaf-pillar.is-open .wakaf-pillar__icon {
        opacity: 0.18;
        transform: rotate(-6deg) scale(1.18);
    }

    .wakaf-pillar__icon svg {
        display: block;
        width: 1em;
        height: 1em;
        stroke: currentColor;
    }

    .wakaf-pillar__lead {
        position: relative;
        z-index: 2;
        flex: 0 0 auto;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .wakaf-pillar__num {
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.14em;
        color: #9db8aa;
        margin-bottom: 10px;
    }

    .wakaf-pillar__title {
        font-size: 24px;
        font-weight: 800;
        color: #0b2b1e;
        margin: 0;
        white-space: nowrap;
        transition: color 0.3s ease;
    }

    .wakaf-pillar:hover .wakaf-pillar__title,
    .wakaf-pillar:focus-visible .wakaf-pillar__title,
    .wakaf-pillar.is-open .wakaf-pillar__title {
        color: #00875A;
    }

    .wakaf-pillar__hint {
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

    .wakaf-pillar__hint svg {
        width: 14px;
        height: 14px;
    }

    .wakaf-pillar:hover .wakaf-pillar__hint,
    .wakaf-pillar:focus-visible .wakaf-pillar__hint,
    .wakaf-pillar.is-open .wakaf-pillar__hint {
        opacity: 0;
        transform: translateX(6px);
    }

    .wakaf-pillar__reveal {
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

    .wakaf-pillar:hover .wakaf-pillar__reveal,
    .wakaf-pillar:focus-visible .wakaf-pillar__reveal,
    .wakaf-pillar.is-open .wakaf-pillar__reveal {
        max-width: 440px;
        opacity: 1;
        transform: translateX(0);
        padding-left: 24px;
        margin-left: 24px;
        border-left-color: #cde6d8;
    }

    .wakaf-pillar__desc {
        min-width: 260px;
        max-width: 390px;
        font-size: 14.5px;
        line-height: 1.75;
        color: #4a5d54;
        margin: 0;
    }

    /* ================= Section umum ================= */
    .wakaf-section {
        padding: 80px 0;
    }

    .wakaf-section--alt {
        background: #f6fbf8;
    }

    .wakaf-section__head {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 46px;
    }

    .wakaf-section__tagline {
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

    .wakaf-section__title {
        font-size: 30px;
        font-weight: 800;
        color: #143a2c;
        line-height: 1.35;
    }

    .wakaf-section__title::after {
        content: "";
        display: block;
        width: 68px;
        height: 4px;
        border-radius: 999px;
        margin: 16px auto 0;
        background: linear-gradient(90deg, #ff8a3d, #1a8b4c);
    }

    /* ================= Manfaat ================= */
    .wakaf-manfaat {
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 15px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 26px;
    }

    .wakaf-manfaat-card {
        position: relative;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #e5eef0;
        border-radius: 18px;
        padding: 32px 28px;
        box-shadow: 0 8px 24px rgba(20, 58, 44, 0.06);
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .wakaf-manfaat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 22px 44px rgba(26, 139, 76, 0.16);
        border-color: #bfe8d4;
    }

    .wakaf-manfaat-card__icon {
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

    .wakaf-manfaat-card:hover .wakaf-manfaat-card__icon {
        opacity: 0.18;
        transform: rotate(-6deg) scale(1.18);
    }

    .wakaf-manfaat-card__icon svg {
        display: block;
        width: 1em;
        height: 1em;
    }

    .wakaf-manfaat-card__title {
        position: relative;
        z-index: 2;
        font-size: 19px;
        font-weight: 700;
        color: #143a2c;
        margin-bottom: 10px;
    }

    .wakaf-manfaat-card__desc {
        position: relative;
        z-index: 2;
        font-size: 14.5px;
        color: #5b6b66;
        line-height: 1.75;
        margin-bottom: 0;
    }

    /* ================= Galeri Stack Card Carousel ================= */
    .wakaf-gallery-section {
        overflow: hidden;
    }

    .wakaf-stack-wrap {
        max-width: 960px;
        margin: 0 auto;
        padding: 0 24px;
        position: relative;
    }

    .wakaf-stack {
        position: relative;
        width: 100%;
        max-width: 680px;
        height: 420px;
        margin: 0 auto;
        perspective: 1200px;
        touch-action: pan-y;
        user-select: none;
    }

    .wakaf-stack__card {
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

    .wakaf-stack__card:active {
        cursor: grabbing;
    }

    .wakaf-stack__card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        pointer-events: none;
    }

    .wakaf-stack__card::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to top,
            rgba(4, 34, 22, 0.84) 0%,
            rgba(4, 34, 22, 0.28) 38%,
            transparent 68%
        );
        pointer-events: none;
    }

    .wakaf-stack__caption {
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

    .wakaf-stack__counter {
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

    /* Posisi Stack Card */
    .wakaf-stack__card[data-pos="0"] {
        z-index: 5;
        opacity: 1;
        filter: brightness(1);
        transform: translate3d(0, 0, 0) scale(1) rotate(0deg);
        box-shadow: 0 28px 64px -18px rgba(10, 48, 32, 0.34);
    }

    .wakaf-stack__card[data-pos="1"] {
        z-index: 4;
        opacity: 0.92;
        filter: brightness(0.84);
        transform: translate3d(62px, 16px, 0) scale(0.92) rotate(3.4deg);
        cursor: pointer;
    }

    .wakaf-stack__card[data-pos="-1"] {
        z-index: 4;
        opacity: 0.92;
        filter: brightness(0.84);
        transform: translate3d(-62px, 16px, 0) scale(0.92) rotate(-3.4deg);
        cursor: pointer;
    }

    .wakaf-stack__card[data-pos="2"] {
        z-index: 3;
        opacity: 0.65;
        filter: brightness(0.72);
        transform: translate3d(104px, 30px, 0) scale(0.84) rotate(6deg);
        cursor: pointer;
    }

    .wakaf-stack__card[data-pos="-2"] {
        z-index: 3;
        opacity: 0.65;
        filter: brightness(0.72);
        transform: translate3d(-104px, 30px, 0) scale(0.84) rotate(-6deg);
        cursor: pointer;
    }

    .wakaf-stack__card[data-pos="hidden"] {
        z-index: 1;
        opacity: 0;
        pointer-events: none;
        transform: translate3d(0, 32px, 0) scale(0.8);
    }

    /* Kontrol Carousel */
    .wakaf-stack__controls {
        margin-top: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 18px;
    }

    .wakaf-stack__btn {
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

    .wakaf-stack__btn:hover {
        background: #00875A;
        border-color: #00875A;
        color: #ffffff;
        transform: translateY(-2px);
    }

    .wakaf-stack__btn svg {
        width: 20px;
        height: 20px;
    }

    .wakaf-stack__dots {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .wakaf-stack__dot {
        width: 8px;
        height: 8px;
        padding: 0;
        border: none;
        border-radius: 999px;
        background: rgba(20, 58, 44, 0.22);
        cursor: pointer;
        transition: width 0.3s ease, background 0.3s ease;
    }

    .wakaf-stack__dot.is-active {
        width: 28px;
        background: #00875A;
    }

    /* ================= CTA bawah ================= */
    .wakaf-cta {
        max-width: 1180px;
        margin: 0 auto;
        padding: 54px 40px;
        border-radius: 26px;
        text-align: center;
        color: #ffffff;
        background:
            radial-gradient(600px 300px at 15% 0%, rgba(45, 212, 167, 0.25), transparent 60%),
            radial-gradient(500px 260px at 90% 100%, rgba(255, 138, 61, 0.20), transparent 55%),
            linear-gradient(135deg, #04231a 0%, #06301f 45%, #0a4a2e 100%);
        box-shadow: 0 30px 70px rgba(4, 35, 26, 0.35);
    }

    .wakaf-cta h2 {
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 14px;
    }

    .wakaf-cta p {
        font-size: 16.5px;
        color: rgba(255, 255, 255, 0.85);
        max-width: 560px;
        margin: 0 auto 28px;
    }

    /* ================= Responsive ================= */
    @media (max-width: 991px) {
        .wakaf-hero {
            padding: 60px 0 70px;
        }

        .wakaf-hero__inner {
            flex-direction: column;
            align-items: stretch;
            gap: 44px;
            padding: 0 20px;
        }

        .wakaf-hero__desc,
        .wakaf-hero__chips {
            max-width: none;
        }

        .wakaf-about__grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .wakaf-about__pillars {
            flex-direction: column;
            gap: 14px;
        }

        .wakaf-about__pillars:hover .wakaf-pillar:not(:hover) {
            flex: 1 1 0;
            opacity: 1;
        }

        .wakaf-pillar {
            min-height: 0;
            flex-direction: column;
            align-items: flex-start;
            padding: 24px 22px;
        }

        .wakaf-pillar:hover,
        .wakaf-pillar:focus-visible,
        .wakaf-pillar.is-open {
            flex: 1 1 0 !important;
        }

        .wakaf-pillar__reveal {
            max-width: none;
            width: 100%;
            max-height: 0;
            padding-left: 0 !important;
            margin-left: 0 !important;
            border-left: none !important;
            transform: translateY(8px);
            transition: max-height 0.42s ease, opacity 0.3s ease, transform 0.35s ease, margin-top 0.35s ease;
        }

        .wakaf-pillar:hover .wakaf-pillar__reveal,
        .wakaf-pillar:focus-visible .wakaf-pillar__reveal,
        .wakaf-pillar.is-open .wakaf-pillar__reveal {
            max-width: none;
            max-height: 220px;
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1.5px solid #cde6d8;
            transform: translateY(0);
        }

        .wakaf-pillar__desc {
            min-width: 0;
            max-width: none;
        }

        .wakaf-manfaat {
            grid-template-columns: 1fr;
        }

        .wakaf-stack {
            height: 360px;
            max-width: 560px;
        }

        .wakaf-stack__card[data-pos="1"] {
            transform: translate3d(36px, 14px, 0) scale(0.93) rotate(2.6deg);
        }

        .wakaf-stack__card[data-pos="-1"] {
            transform: translate3d(-36px, 14px, 0) scale(0.93) rotate(-2.6deg);
        }

        .wakaf-stack__card[data-pos="2"],
        .wakaf-stack__card[data-pos="-2"] {
            opacity: 0;
            pointer-events: none;
        }

        .wakaf-cta {
            margin: 0 20px;
            padding: 40px 24px;
        }
    }

    @media (max-width: 575px) {
        .wakaf-about__grid {
            grid-template-columns: 1fr;
        }

        .wakaf-stack {
            height: 290px;
        }

        .wakaf-stack__caption {
            left: 18px;
            right: 18px;
            bottom: 16px;
            font-size: 16px;
        }

        .wakaf-stack__card[data-pos="1"] {
            transform: translate3d(20px, 10px, 0) scale(0.94) rotate(2deg);
        }

        .wakaf-stack__card[data-pos="-1"] {
            transform: translate3d(-20px, 10px, 0) scale(0.94) rotate(-2deg);
        }
    }
</style>
@endsection

@section('breadcrumb')
<h2>Wakaf &amp; Hibah</h2>
@endsection

@section('pageGeneral')

<!-- ====== Hero Wakaf & Hibah ====== -->
@php
    /* data hero dari database (admin: Program > Hero Landing), fallback ke hardcode */
    $heroBadge       = @$landing->badge_text ?: 'Wakaf & Hibah';
    $rawHeroTagline  = @$landing->tagline ?: 'Pahala Mengalir, Manfaat Berkelanjutan';
    $heroTagline     = trim(preg_replace('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}\x{FE0F}]/u', '', $rawHeroTagline));
    $heroTitle       = @$landing->title ?: 'Salurkan Wakaf & Hibah';
    $heroDescription = @$landing->description ?: "Salurkan wakaf dan hibah terbaik Anda untuk menopang operasional serta\npengembangan program dakwah & sosial Graha Dhuafa Indonesia.\nPahalanya mengalir, manfaatnya berkelanjutan.";

    /* Peta ikon vektor SVG untuk menggantikan seluruh emoji */
    $wakafSvg = [
        'sparkle'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>',
        'sprout'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/></svg>',
        'scroll'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
        'shield'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>',
        'mosque'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c-2.8 2.2-5 4.6-5 7.5h10C17 7.6 14.8 5.2 12 3Z"/><path d="M12 2v1"/><path d="M5 10.5h14v9.5H5z"/><path d="M10 20v-4a2 2 0 0 1 4 0v4"/><path d="M3 20h18"/><path d="M3 13.5v6.5"/><path d="M21 13.5v6.5"/></svg>',
        'building'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-4h6v4"/><path d="M9 10h.01"/><path d="M15 10h.01"/><path d="M9 14h.01"/><path d="M15 14h.01"/></svg>',
        'hand-heart' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M11 14h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16"/><path d="m7 20 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a2 2 0 0 0-2.75-2.91l-4.2 3.9"/><path d="m2 15 6 6"/><path d="M19.5 8.5c.7-.7 1.5-1.6 1.5-2.7A2.73 2.73 0 0 0 16 4a2.78 2.78 0 0 0-5 1.8c0 1.2.8 2 1.5 2.8L16 12Z"/></svg>',
        'gift'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/></svg>',
        'target'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>',
        'users'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'heart'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>',
        'book'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
        'coins'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="8" r="6"/><path d="M18.09 10.37A6 6 0 1 1 10.34 18"/><path d="M7 6h1v4"/></svg>',
    ];

    $wakafEmojiMap = [
        '🤲' => 'hand-heart',
        '🙏' => 'hand-heart',
        '🕌' => 'mosque',
        '🕋' => 'mosque',
        '🏫' => 'building',
        '🎁' => 'gift',
        '🌱' => 'sprout',
        '❤️' => 'heart',
        '❤'  => 'heart',
        '💚' => 'heart',
        '📚' => 'book',
        '💰' => 'coins',
        '🤝' => 'shield',
        '✨' => 'sparkle',
        '⭐' => 'sparkle',
        '🎯' => 'target',
        '👥' => 'users',
    ];
@endphp
<section class="wakaf-hero wakaf-stack-panel" data-wakaf-hero-sticky>
    <div class="wakaf-hero__inner">
        <div class="wakaf-hero__content">
            <div class="wakaf-hero__brand">
                {{ $heroBadge }}
                <span class="wakaf-hero__brand-sparkle" aria-hidden="true">{!! $wakafSvg['sparkle'] !!}</span>
            </div>

            <h1 class="wakaf-hero__title">
                {{ $heroTitle }}
                <span class="wakaf-hero__title-accent">
                    Terbaik Anda
                    <svg class="wakaf-hero__squiggle" viewBox="0 0 220 14" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M3 9 Q 16 3 29 9 T 55 9 T 81 9 T 107 9 T 133 9 T 159 9 T 185 9 T 211 9"
                              fill="none" stroke="#2eaf5e" stroke-width="5" stroke-linecap="round"/>
                    </svg>
                </span>
            </h1>

            <p class="wakaf-hero__desc">
                {!! nl2br(e($heroDescription)) !!}
            </p>
        </div>

        <div class="wakaf-hero__visual">
            <div class="wakaf-hero__showcase">
                <div class="wh-scene" role="img" aria-label="Ilustrasi animasi Wakaf dan Hibah aset amal jariyah berkelanjutan">
                    <svg class="wh-svg" viewBox="0 0 460 390" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <radialGradient id="whAura" cx="50%" cy="48%" r="48%">
                                <stop offset="0%" stop-color="#10b981" stop-opacity="0.22"/>
                                <stop offset="62%" stop-color="#fbbf24" stop-opacity="0.10"/>
                                <stop offset="100%" stop-color="#10b981" stop-opacity="0"/>
                            </radialGradient>
                            <linearGradient id="whDomeGrad" x1="184" y1="88" x2="276" y2="178" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#10b981"/>
                                <stop offset="100%" stop-color="#065f46"/>
                            </linearGradient>
                            <linearGradient id="whWallGrad" x1="164" y1="176" x2="296" y2="288" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#fffdf7"/>
                                <stop offset="100%" stop-color="#eef5ef"/>
                            </linearGradient>
                            <linearGradient id="whHandSkin" x1="94" y1="286" x2="366" y2="348" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#f6cfa0"/>
                                <stop offset="100%" stop-color="#e5ae73"/>
                            </linearGradient>
                        </defs>

                        <!-- Aura & Lingkaran Keberkahan Jariyah -->
                        <ellipse cx="230" cy="194" rx="186" ry="152" fill="url(#whAura)"/>
                        <circle class="wh-ripple-1" cx="230" cy="176" r="96" stroke="#10b981" stroke-width="1.5" stroke-dasharray="6 8" opacity="0.35"/>
                        <circle class="wh-ripple-2" cx="230" cy="176" r="96" stroke="#f59e0b" stroke-width="1.4" stroke-dasharray="4 10" opacity="0.28"/>

                        <!-- Pulau Hijau Wakaf -->
                        <ellipse cx="230" cy="306" rx="146" ry="22" fill="#dcfce7"/>
                        <ellipse cx="230" cy="302" rx="118" ry="12" fill="#bbf7d0"/>

                        <!-- Dua Tangan Penopang Wakaf & Hibah dari Bawah -->
                        <g>
                            <path d="M88 320 C114 307 148 306 180 317 L218 326 C227 329 225 342 213 342 H142 C116 342 96 336 86 328 Z" fill="url(#whHandSkin)" stroke="#ffffff" stroke-width="2.5"/>
                            <path d="M372 320 C346 307 312 306 280 317 L242 326 C233 329 235 342 247 342 H318 C344 342 364 336 374 328 Z" fill="url(#whHandSkin)" stroke="#ffffff" stroke-width="2.5"/>
                        </g>

                        <!-- Pohon Amal Jariyah Bergoyang Lembut di Kiri -->
                        <g class="wh-tree-sway">
                            <rect x="124" y="246" width="8" height="44" rx="4" fill="#92400e"/>
                            <circle cx="128" cy="232" r="24" fill="#16a34a"/>
                            <circle cx="114" cy="240" r="16" fill="#22c55e"/>
                            <circle cx="142" cy="240" r="16" fill="#0d9488"/>
                            <circle cx="128" cy="218" r="15" fill="#4ade80"/>
                        </g>

                        <!-- Bangunan Masjid & Pusat Sosial Wakaf -->
                        <g>
                            <!-- Menara Kiri & Kanan -->
                            <rect x="150" y="166" width="22" height="122" rx="6" fill="url(#whWallGrad)" stroke="#0d7a4e" stroke-width="2.2"/>
                            <path d="M148 168 Q161 142 174 168 Z" fill="url(#whDomeGrad)"/>
                            <rect x="288" y="166" width="22" height="122" rx="6" fill="url(#whWallGrad)" stroke="#0d7a4e" stroke-width="2.2"/>
                            <path d="M286 168 Q299 142 312 168 Z" fill="url(#whDomeGrad)"/>

                            <!-- Kubah Utama -->
                            <path d="M174 176 C174 122 204 102 230 98 C256 102 286 122 286 176 Z" fill="url(#whDomeGrad)" stroke="#ffffff" stroke-width="2.5"/>
                            <!-- Tiang & Bulan Sabit Emas Berkilau -->
                            <g class="wh-dome-glow">
                                <line x1="230" y1="74" x2="230" y2="98" stroke="#f59e0b" stroke-width="3.2" stroke-linecap="round"/>
                                <path d="M235 66 C228 66 224 72 225 78 C226 84 231 87 237 85 C232 84 229 80 229 75 C229 70 232 67 235 66 Z" fill="#fbbf24"/>
                                <circle cx="238" cy="74" r="2.6" fill="#fbbf24"/>
                            </g>

                            <!-- Badan Utama Bangunan Wakaf -->
                            <rect x="168" y="174" width="124" height="114" rx="12" fill="url(#whWallGrad)" stroke="#0d7a4e" stroke-width="2.5"/>
                            <!-- Lis Hijau Atas -->
                            <rect x="164" y="170" width="132" height="12" rx="6" fill="#0d7a4e"/>

                            <!-- Pintu Lengkung -->
                            <path d="M210 288 V232 C210 218 250 218 250 232 V288 Z" fill="#065f46"/>
                            <path d="M216 288 V234 C216 224 244 224 244 234 V288 Z" fill="#10b981" opacity="0.85"/>
                            <!-- Jendela Samping -->
                            <rect x="182" y="206" width="16" height="26" rx="8" fill="#d1fae5" stroke="#0d7a4e" stroke-width="2"/>
                            <rect x="262" y="206" width="16" height="26" rx="8" fill="#d1fae5" stroke="#0d7a4e" stroke-width="2"/>
                            <!-- Anak Tangga -->
                            <rect x="196" y="286" width="68" height="8" rx="4" fill="#d1fae5"/>
                        </g>

                        <!-- Kartu Akta / Piagam Wakaf Mengambang di Kiri Atas -->
                        <g class="wh-scroll-float">
                            <rect x="78" y="110" width="84" height="66" rx="14" fill="#ffffff" stroke="#10b981" stroke-width="2.5"/>
                            <path d="M94 128 H144 M94 140 H138 M94 152 H122" stroke="#0d7a4e" stroke-width="2.8" stroke-linecap="round"/>
                            <circle cx="144" cy="154" r="10" fill="#fbbf24" stroke="#ffffff" stroke-width="2"/>
                            <path d="M140 162 L144 173 L148 162" fill="#f59e0b"/>
                        </g>

                        <!-- Kotak Kado Hibah & Hati Berdetak di Kanan -->
                        <g class="wh-gift-bob">
                            <rect x="304" y="176" width="76" height="68" rx="14" fill="#ea580c" stroke="#ffffff" stroke-width="2.8"/>
                            <rect x="336" y="176" width="12" height="68" fill="#fef3c7"/>
                            <rect x="304" y="204" width="76" height="12" fill="#fef3c7"/>
                            <path d="M342 176 C330 158 314 168 329 176 M342 176 C354 158 370 168 355 176" stroke="#fef3c7" stroke-width="3.2" stroke-linecap="round"/>

                            <circle cx="364" cy="126" r="22" fill="#ffffff" stroke="#bbf7d0" stroke-width="2.2"/>
                            <path class="wh-heart-beat" d="M364 137 C364 137 351 129 351 121 C351 116 355 113 359 113 C361.5 113 363.2 114.4 364 116 C364.8 114.4 366.5 113 369 113 C373 113 377 116 377 121 C377 129 364 137 364 137 Z" fill="#0d7a4e"/>
                        </g>

                        <!-- Kilau Pahala Mengalir -->
                        <g fill="#f59e0b">
                            <path class="wh-sparkle-1" d="M180 78 l2.5 -7 l2.5 7 l7 2.5 l-7 2.5 l-2.5 7 l-2.5 -7 l-7 -2.5 z"/>
                            <path class="wh-sparkle-2" d="M292 84 l2.2 -6 l2.2 6 l6 2.2 l-6 2.2 l-2.2 6 l-2.2 -6 l-6 -2.2 z" fill="#10b981"/>
                            <path class="wh-sparkle-3" d="M230 42 l2 -5.5 l2 5.5 l5.5 2 l-5.5 2 l-2 5.5 l-2 -5.5 l-5.5 -2 z"/>
                        </g>
                    </svg>
                </div>
                <div class="wakaf-hero__float-shadow" aria-hidden="true"></div>
            </div>
        </div>
    </div>
</section>

<!-- ====== Tentang Program ====== -->
<section class="wakaf-about wakaf-stack-overlap" data-wakaf-about-overlap>
    <div class="wakaf-about__inner">
        <span class="wakaf-about__tagline">Tentang Program</span>

        <h2 class="wakaf-about__title">Apa itu Wakaf &amp; Hibah?</h2>

        <p class="wakaf-about__desc">
            <strong>Wakaf &amp; Hibah Graha Dhuafa Indonesia</strong> adalah program
            pendanaan untuk menopang operasional serta pengembangan program dakwah
            dan sosial. Setiap penyaluran dikelola secara amanah dan transparan,
            sehingga manfaatnya nyata dan pahalanya terus mengalir.
        </p>

        {{-- Tujuan / Sasaran / Asnaf: dikelola di admin (form Dokumentasi Program) --}}
        @php
            $tujuanText = @$dokumentasi->tujuan
                ?: 'Menopang operasional serta pengembangan program dakwah & sosial Graha Dhuafa Indonesia agar manfaatnya terus mengalir dan berkelanjutan.';
            $sasaranText = @$dokumentasi->sasaran
                ?: 'Masyarakat dhuafa, anak yatim, serta program dakwah & sosial yang membutuhkan pendanaan secara berkesinambungan.';
            $ashnafText = @$dokumentasi->ashnaf
                ?: 'Fakir, miskin, fisabilillah, dan kelompok berhak lain yang menerima manfaat penyaluran wakaf & hibah secara tepat sasaran.';
            $wakafPillars = [
                ['num' => '01', 'icon' => 'target',     'title' => 'Tujuan',  'desc' => $tujuanText],
                ['num' => '02', 'icon' => 'users',      'title' => 'Sasaran', 'desc' => $sasaranText],
                ['num' => '03', 'icon' => 'hand-heart', 'title' => 'Asnaf',   'desc' => $ashnafText],
            ];
        @endphp
        <div class="wakaf-about__pillars" id="wakafPillars">
            @foreach($wakafPillars as $wp)
                <div class="wakaf-pillar" tabindex="0" role="button" aria-expanded="false">
                    <span class="wakaf-pillar__icon" aria-hidden="true">{!! $wakafSvg[$wp['icon']] !!}</span>
                    <div class="wakaf-pillar__lead">
                        <span class="wakaf-pillar__num">{{ $wp['num'] }}</span>
                        <h3 class="wakaf-pillar__title">{{ $wp['title'] }}</h3>
                        <span class="wakaf-pillar__hint" aria-hidden="true">
                            Selengkapnya
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                            </svg>
                        </span>
                    </div>
                    <div class="wakaf-pillar__reveal">
                        <p class="wakaf-pillar__desc">{!! nl2br(e($wp['desc'])) !!}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('website.partials.subprogram-timeline', ['timelineTitle' => 'Wakaf & Hibah'])

{{-- ====== Manfaat Wakaf & Hibah ====== --}}
<section class="wakaf-section" id="manfaat">
    <div class="wakaf-section__head">
        <h2 class="wakaf-section__title">Keutamaan Wakaf &amp; Hibah</h2>
    </div>

    <div class="wakaf-manfaat">
        @php
            $manfaatIcons = [
                '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
                '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
                '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
            ];
        @endphp
        @foreach($manfaat as $i => $m)
            <div class="wakaf-manfaat-card">
                <span class="wakaf-manfaat-card__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        {!! $manfaatIcons[$i % count($manfaatIcons)] !!}
                    </svg>
                </span>
                <h3 class="wakaf-manfaat-card__title">{{ $m['title'] }}</h3>
                <p class="wakaf-manfaat-card__desc">{{ $m['desc'] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- ====== Galeri Penyaluran Wakaf & Hibah (Stack Card Carousel, 1 Teks per Foto) ====== --}}
@if(count($galeri))
<section class="wakaf-section wakaf-section--alt wakaf-gallery-section" id="galeri">
    <div class="wakaf-section__head">
        <h2 class="wakaf-section__title">Galeri Penyaluran Wakaf &amp; Hibah</h2>
    </div>

    <div class="wakaf-stack-wrap" id="wakafStackCarousel">
        <div class="wakaf-stack" data-wakaf-stack>
            @foreach($galeri as $gIdx => $g)
                @php
                    $singleText = !empty($g['judul']) ? $g['judul'] : ($g['caption'] ?? '');
                @endphp
                <div class="wakaf-stack__card" data-stack-index="{{ $gIdx }}" data-pos="hidden">
                    <img src="{{ $g['src'] }}" alt="{{ $singleText ?: ($g['alt'] ?? 'Galeri Wakaf & Hibah') }}" draggable="false"/>
                    <span class="wakaf-stack__counter">{{ str_pad($gIdx + 1, 2, '0', STR_PAD_LEFT) }} / {{ str_pad(count($galeri), 2, '0', STR_PAD_LEFT) }}</span>
                    @if($singleText !== '')
                        <p class="wakaf-stack__caption">{{ $singleText }}</p>
                    @endif
                </div>
            @endforeach
        </div>

        @if(count($galeri) > 1)
        <div class="wakaf-stack__controls">
            <button type="button" class="wakaf-stack__btn" data-stack-prev aria-label="Foto sebelumnya">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </button>

            <div class="wakaf-stack__dots" role="tablist" aria-label="Navigasi galeri">
                @foreach($galeri as $gIdx => $g)
                    <button type="button"
                            class="wakaf-stack__dot {{ $gIdx === 0 ? 'is-active' : '' }}"
                            data-stack-dot="{{ $gIdx }}"
                            aria-label="Foto {{ $gIdx + 1 }}"></button>
                @endforeach
            </div>

            <button type="button" class="wakaf-stack__btn" data-stack-next aria-label="Foto berikutnya">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </button>
        </div>
        @endif
    </div>
</section>
@endif

@include('website.partials.subprogram-gallery-compare', ['galeri' => $galeri ?? [], 'galleryTitle' => 'Wakaf & Hibah'])
@include('website.partials.subprogram-testimoni', ['testimoni' => $testimoni ?? null])
@include('website.partials.subprogram-faq', ['faq' => $faq ?? [], 'faqTitle' => 'Wakaf & Hibah'])
@include('website.partials.program-cta', ['ctaTitle' => 'Wakaf & Hibah'])

@endsection

@push('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script>
(function () {
    var root = document.getElementById('wakafStackCarousel');
    if (!root) return;

    var stack = root.querySelector('[data-wakaf-stack]');
    var cards = Array.prototype.slice.call(root.querySelectorAll('.wakaf-stack__card'));
    var dots = Array.prototype.slice.call(root.querySelectorAll('[data-stack-dot]'));
    var prevBtn = root.querySelector('[data-stack-prev]');
    var nextBtn = root.querySelector('[data-stack-next]');
    var total = cards.length;
    if (!total) return;

    var active = 0;
    var timer = null;
    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function getOffset(index) {
        var diff = (index - active + total) % total;
        if (diff > total / 2) {
            diff -= total;
        }
        return diff;
    }

    function render() {
        cards.forEach(function (card, idx) {
            var offset = getOffset(idx);
            if (offset === 0) {
                card.setAttribute('data-pos', '0');
            } else if (offset === 1) {
                card.setAttribute('data-pos', '1');
            } else if (offset === -1) {
                card.setAttribute('data-pos', '-1');
            } else if (offset === 2) {
                card.setAttribute('data-pos', '2');
            } else if (offset === -2) {
                card.setAttribute('data-pos', '-2');
            } else {
                card.setAttribute('data-pos', 'hidden');
            }
        });

        dots.forEach(function (dot, idx) {
            dot.classList.toggle('is-active', idx === active);
        });
    }

    function goTo(idx) {
        active = (idx % total + total) % total;
        render();
    }

    function startAuto() {
        if (prefersReduced || total <= 1) return;
        stopAuto();
        timer = setInterval(function () {
            goTo(active + 1);
        }, 4500);
    }

    function stopAuto() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { goTo(active - 1); startAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { goTo(active + 1); startAuto(); });

    dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            var idx = parseInt(dot.getAttribute('data-stack-dot'), 10) || 0;
            goTo(idx);
            startAuto();
        });
    });

    cards.forEach(function (card, idx) {
        card.addEventListener('click', function () {
            if (idx !== active) {
                goTo(idx);
                startAuto();
            }
        });
    });

    /* Drag / Swipe horizontal */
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
            if (dx <= -45) {
                goTo(active + 1);
            } else if (dx >= 45) {
                goTo(active - 1);
            }
            startAuto();
        });

        root.addEventListener('mouseenter', stopAuto);
        root.addEventListener('mouseleave', startAuto);
    }

    render();
    startAuto();
})();

/* ====== Sticky Stacking: Hero tetap diam, "Apa itu Wakaf & Hibah?" naik menimpa pelan (GSAP ScrollTrigger scrub: 2.2) ====== */
(function () {
    var hero = document.querySelector('[data-wakaf-hero-sticky]');
    var heroInner = hero ? hero.querySelector('.wakaf-hero__inner') : null;
    var about = document.querySelector('[data-wakaf-about-overlap]');
    if (!hero || !about) return;

    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function recalcStickyTop() {
        var vh = window.innerHeight || document.documentElement.clientHeight;
        var h = hero.offsetHeight;
        var topVal = h > vh ? (vh - h) : 0;
        hero.style.setProperty('--sticky-top', topVal + 'px');
    }

    recalcStickyTop();
    window.addEventListener('resize', recalcStickyTop, { passive: true });
    window.addEventListener('load', recalcStickyTop);

    if (prefersReduced || typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') {
        return;
    }

    gsap.registerPlugin(ScrollTrigger);

    /* 1. Konten Hero pelan-pelan mundur (mengecil & meredup) dengan scrub 2.2 detik saat ditimpa */
    if (heroInner) {
        gsap.to(heroInner, {
            scale: 0.93,
            y: -36,
            opacity: 0.65,
            ease: 'none',
            scrollTrigger: {
                trigger: about,
                start: 'top bottom',
                end: 'top 10%',
                scrub: 2.2
            }
        });
    }

    gsap.to(hero, {
        '--panel-dim': 0.22,
        ease: 'none',
        scrollTrigger: {
            trigger: about,
            start: 'top bottom',
            end: 'top 10%',
            scrub: 2.2
        }
    });

    /* 2. Section "Apa itu Wakaf & Hibah?" meluncur naik pelan (scrub 2.2 detik) menimpa Hero */
    gsap.fromTo(about,
        { y: 120 },
        {
            y: 0,
            ease: 'none',
            scrollTrigger: {
                trigger: about,
                start: 'top bottom',
                end: 'top 12%',
                scrub: 2.2
            }
        }
    );
})();

/* Konsep 1 Tujuan / Sasaran / Asnaf: dukungan tap/klik & keyboard */
(function () {
    var wrap = document.getElementById('wakafPillars');
    if (!wrap) return;
    var cards = wrap.querySelectorAll('.wakaf-pillar');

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
        card.addEventListener('click', function () {
            toggleCard(card);
        });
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
