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
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 40px;
        display: flex;
        align-items: center;
        gap: 48px;
    }

    .wakaf-hero__content {
        flex: 1 1 54%;
        min-width: 0;
    }

    .wakaf-hero__visual {
        flex: 1 1 46%;
        position: relative;
        display: flex;
        justify-content: center;
        padding: 30px 0 10px;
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

    /* ===== Visual kanan: maskot + starburst + balon chat ===== */
    .wakaf-hero__mascot {
        position: relative;
        width: min(470px, 100%);
        text-align: center;
    }

    .wakaf-hero__burst {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 105%;
        height: auto;
        transform: translate(-50%, -52%);
        animation: wakafSpin 26s linear infinite;
    }

    @keyframes wakafSpin {
        from { transform: translate(-50%, -52%) rotate(0deg); }
        to   { transform: translate(-50%, -52%) rotate(360deg); }
    }

    .wakaf-hero__mascot-img {
        position: relative;
        z-index: 1;
        width: 100%;
        display: block;
        filter: drop-shadow(0 22px 26px rgba(20, 58, 44, 0.22));
        animation: wakafFloat 3.8s ease-in-out infinite alternate;
    }

    @keyframes wakafFloat {
        from { transform: translateY(0); }
        to   { transform: translateY(-12px); }
    }

    @media (prefers-reduced-motion: reduce) {
        .wakaf-hero__burst,
        .wakaf-hero__mascot-img {
            animation: none;
        }
    }

    .wakaf-hero__mascot-shadow {
        width: 62%;
        height: 26px;
        margin: 10px auto 0;
        border-radius: 50%;
        background: radial-gradient(50% 50% at 50% 50%, rgba(20, 58, 44, 0.20), transparent 70%);
    }

    .wakaf-hero__bubble {
        position: absolute;
        top: -18px;
        right: -16px;
        z-index: 2;
        max-width: 210px;
        padding: 14px 18px;
        border-radius: 16px;
        background: #14532d;
        color: #ffffff;
        font-size: 14.5px;
        font-weight: 700;
        line-height: 1.55;
        text-align: left;
        box-shadow: 0 16px 30px rgba(20, 58, 44, 0.28);
    }

    .wakaf-hero__bubble::after {
        content: "";
        position: absolute;
        left: 26px;
        bottom: -10px;
        width: 22px;
        height: 12px;
        background: #14532d;
        clip-path: polygon(0 0, 100% 0, 22% 100%);
    }

    .wakaf-hero__sparkle {
        position: absolute;
        z-index: 2;
        display: inline-flex;
        color: #f59e0b;
        pointer-events: none;
    }

    .wakaf-hero__sparkle svg {
        width: 24px;
        height: 24px;
    }

    .wakaf-hero__bubble svg {
        width: 15px;
        height: 15px;
        display: inline-block;
        vertical-align: -2px;
        margin-left: 4px;
        color: #a3e635;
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

    /* ================= Kotak Tujuan / Sasaran / Asnaf ================= */
    .wakaf-about__pillars {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
        margin-top: 26px;
    }

    .wakaf-pillar {
        position: relative;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #e3ede6;
        border-top: 4px solid #1a8b4c;
        border-radius: 16px;
        padding: 30px 26px 28px;
        text-align: left;
        box-shadow: 0 10px 26px rgba(20, 58, 44, 0.10);
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .wakaf-pillar:hover {
        transform: translateY(-6px);
        box-shadow: 0 22px 44px rgba(26, 139, 76, 0.18);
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

    .wakaf-pillar:hover .wakaf-pillar__icon {
        opacity: 0.18;
        transform: rotate(-6deg) scale(1.18);
    }

    .wakaf-pillar__icon svg {
        display: block;
        width: 1em;
        height: 1em;
        stroke: currentColor;
    }

    .wakaf-pillar__title {
        position: relative;
        z-index: 2;
        font-size: 20px;
        font-weight: 800;
        color: #1a8b4c;
        margin-bottom: 10px;
    }

    .wakaf-pillar__desc {
        position: relative;
        z-index: 2;
        font-size: 14.5px;
        line-height: 1.75;
        color: #5b6b66;
        margin-bottom: 0;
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

        .wakaf-hero__bubble {
            right: 0;
        }

        .wakaf-about__grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .wakaf-about__pillars {
            grid-template-columns: 1fr;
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
            <div class="wakaf-hero__mascot">
                <span class="wakaf-hero__bubble">Hai kawan! Yuk salurkan wakaf &amp; hibah terbaikmu! {!! $wakafSvg['sparkle'] !!}</span>

                <svg class="wakaf-hero__burst" viewBox="0 0 120 120" aria-hidden="true">
                    <defs>
                        <linearGradient id="wakafBurstGrad" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#4cc47f"/>
                            <stop offset="1" stop-color="#1a8b4c"/>
                        </linearGradient>
                    </defs>
                    <polygon fill="url(#wakafBurstGrad)" points="118,60 98.6,70.4 110.2,89 88.3,88.3 89,110.2 70.4,98.6 60,118 49.6,98.6 31,110.2 31.7,88.3 9.8,89 21.4,70.4 2,60 21.4,49.6 9.8,31 31.7,31.7 31,9.8 49.6,21.4 60,2 70.4,21.4 89,9.8 88.3,31.7 110.2,31 98.6,49.6"/>
                </svg>

                <img class="wakaf-hero__mascot-img"
                     src="{{ asset('website/assets/images/custom/logo_gdi.png') }}"
                     alt="Logo Graha Dhuafa Indonesia"/>

                <div class="wakaf-hero__mascot-shadow" aria-hidden="true"></div>

                <span class="wakaf-hero__sparkle" style="top: 6%; left: -4%;" aria-hidden="true">{!! $wakafSvg['sparkle'] !!}</span>
                <span class="wakaf-hero__sparkle" style="bottom: 22%; right: -5%;" aria-hidden="true">{!! $wakafSvg['sparkle'] !!}</span>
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

        @php
            /* statistik dari database (admin: Program > Kelola Statistik Program), fallback ke hardcode */
            $statistikItems = @$statistik;
            if (!$statistikItems || $statistikItems->count() == 0) {
                $statistikItems = collect([
                    (object) ['icon' => 'hand-heart', 'angka_nilai' => '1000+', 'label_judul' => 'Wakif & Donatur'],
                    (object) ['icon' => 'mosque',     'angka_nilai' => '3+',    'label_judul' => 'Program Terbantu'],
                    (object) ['icon' => 'gift',       'angka_nilai' => '100+',  'label_judul' => 'Penyaluran Wakaf'],
                    (object) ['icon' => 'sprout',     'angka_nilai' => '∞',     'label_judul' => 'Pahala Berkelanjutan'],
                ]);
            }
            $statFallbackKeys = ['hand-heart', 'mosque', 'gift', 'sprout'];
        @endphp
        <div class="wakaf-about__grid">
            @foreach($statistikItems as $sIdx => $stat)
                @php
                    $iconVal = trim($stat->icon ?? '');
                    $isImageIcon = $iconVal !== '' && strpos($iconVal, '/') !== false;
                    $isHtmlIcon  = strpos($iconVal, '<') !== false;
                    $svgKey = isset($wakafSvg[$iconVal])
                        ? $iconVal
                        : ($wakafEmojiMap[$iconVal] ?? $statFallbackKeys[$sIdx % count($statFallbackKeys)]);
                @endphp
                <div class="wakaf-stat">
                    <span class="wakaf-stat__icon" aria-hidden="true">
                        @if($isImageIcon)
                            <img src="{{ asset($iconVal) }}" alt="{{ $stat->label_judul }}"/>
                        @elseif($isHtmlIcon)
                            {!! $iconVal !!}
                        @else
                            {!! $wakafSvg[$svgKey] !!}
                        @endif
                    </span>
                    <span class="wakaf-stat__value">{{ $stat->angka_nilai }}</span>
                    <span class="wakaf-stat__label">{{ $stat->label_judul }}</span>
                </div>
            @endforeach
        </div>

        {{-- Tujuan / Sasaran / Asnaf: dikelola di admin (form Dokumentasi Program) --}}
        @php
            $tujuanText = @$dokumentasi->tujuan
                ?: 'Menopang operasional serta pengembangan program dakwah & sosial Graha Dhuafa Indonesia agar manfaatnya terus mengalir dan berkelanjutan.';
            $sasaranText = @$dokumentasi->sasaran
                ?: 'Masyarakat dhuafa, anak yatim, serta program dakwah & sosial yang membutuhkan pendanaan secara berkesinambungan.';
            $ashnafText = @$dokumentasi->ashnaf
                ?: 'Fakir, miskin, fisabilillah, dan kelompok berhak lain yang menerima manfaat penyaluran wakaf & hibah secara tepat sasaran.';
        @endphp
        <div class="wakaf-about__pillars">
            <div class="wakaf-pillar">
                <span class="wakaf-pillar__icon" aria-hidden="true">{!! $wakafSvg['target'] !!}</span>
                <h3 class="wakaf-pillar__title">Tujuan</h3>
                <p class="wakaf-pillar__desc">{!! nl2br(e($tujuanText)) !!}</p>
            </div>

            <div class="wakaf-pillar">
                <span class="wakaf-pillar__icon" aria-hidden="true">{!! $wakafSvg['users'] !!}</span>
                <h3 class="wakaf-pillar__title">Sasaran</h3>
                <p class="wakaf-pillar__desc">{!! nl2br(e($sasaranText)) !!}</p>
            </div>

            <div class="wakaf-pillar">
                <span class="wakaf-pillar__icon" aria-hidden="true">{!! $wakafSvg['hand-heart'] !!}</span>
                <h3 class="wakaf-pillar__title">Asnaf</h3>
                <p class="wakaf-pillar__desc">{!! nl2br(e($ashnafText)) !!}</p>
            </div>
        </div>
    </div>
</section>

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
</script>
@endpush
