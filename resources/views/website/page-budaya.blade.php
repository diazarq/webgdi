@extends('layout.layout-page', ['active' => [], 'hidePageHeader' => true])

@section('title', $pageTitle)

@section('style')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@1,300;1,400;1,500&family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
<style>
    html {
        scroll-behavior: smooth;
    }

    /* Navbar: jangan menumpuk konten hero di halaman ini */
    .main-header-two {
        position: relative;
        background: linear-gradient(135deg, #04231a 0%, #06301f 50%, #0a4a2e 100%);
    }

    /* ================= Section umum & Hero Stacked Card ================= */
    .program-hero {
        position: relative;
        z-index: 1;
        transform-origin: center top;
        will-change: transform, opacity;
    }

    .site-footer {
        position: relative;
        z-index: 10;
    }

    /* ================= Dokumentasi Editorial Showcase ================= */
    .dok-editorial {
        --dok-side-w: 270px;
        --dok-side-h: 275px;
        --dok-center-w: 600px;
        --dok-center-h: 420px;
        --dok-gap: 18px;
        position: relative;
        z-index: 10;
        background: white;
        padding: 76px 0 84px;
        border-radius: 28px 28px 0 0;
        box-shadow: 0 -20px 28px -20px rgba(4, 35, 26, 0.30);
        overflow: hidden;
        user-select: none;
    }

    /* Giant Two-Tone Editorial Typography */
    .dok-editorial__display-wrap {
        position: relative;
        z-index: 1;
        text-align: center;
        padding: 0 24px;
        pointer-events: none;
    }

    .dok-editorial__display {
        display: inline-block;
        position: relative;
        margin: 0 0 0.38em;
        font-size: clamp(36px, 7.5vw, 122px);
        line-height: 0.94;
        font-weight: 400;
        white-space: nowrap;
        letter-spacing: -0.025em;
    }

      @font-face {
        font-family: 'Handflair';
        src: url('{{ asset("website/assets/fonts/Handflair.ttf") }}?v={{ time() }}') format('truetype');
        font-weight: normal;
        font-style: normal;
    }

    .dok-editorial__word-serif {
        position: relative;
        z-index: 1;
        font-weight: 800;
        color: #3f3d3a;
    }

    .dok-editorial__word-script {
        display: inline-block;
        position: relative;
        z-index: 2;
        top: 0.42em;
        margin-left: -56px;
        font-family: 'Handflair', 'Playfair Display', Georgia, serif;
        font-style: italic;
        font-weight: 500;
        font-size: 1.14em;
        color: #fd7f4b;
        letter-spacing: -0.01em;
        margin-bottom: 80px;
    }

    /* Sub-header Bar (Centered: Section Title) */
    .dok-subbar {
        position: relative;
        z-index: 5;
        max-width: 1420px;
        margin: 18px auto 28px;
        padding: 0 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 20px;
        pointer-events: none;
    }

    .dok-subbar__left,
    .dok-subbar__right {
        pointer-events: auto;
    }

    .dok-subbar__title {
        font-family: 'Manrope', sans-serif;
        font-size: 18px;
        font-weight: 500;
        color: #353330;
        margin: 0 0 6px;
        letter-spacing: -0.01em;
        line-height: 1.3;
    }

    .dok-filter-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: none;
        border: none;
        padding: 0;
        font-family: 'Manrope', sans-serif;
        font-size: 12.5px;
        font-weight: 400;
        color: #6e6a63;
        cursor: pointer;
        transition: color 0.2s ease;
    }

    .dok-filter-btn:hover,
    .dok-filter-btn.is-open {
        color: #262422;
    }

    .dok-filter-btn svg {
        width: 14px;
        height: 14px;
        stroke: currentColor;
    }

    /* Collapsible Filter Pills */
    .dok-filter-drawer {
        position: relative;
        z-index: 6;
        max-width: 1420px;
        margin: -16px auto 24px;
        padding: 0 48px;
        display: none;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .dok-filter-drawer.is-open {
        display: flex;
    }

    .dok-filter-pill {
        appearance: none;
        border: 1px solid rgba(53, 51, 48, 0.2);
        background: rgba(145, 255, 0, 0.45);
        color: #4a4743;
        font-family: 'Manrope', sans-serif;
        font-size: 12px;
        font-weight: 500;
        padding: 5px 14px;
        border-radius: 999px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .dok-filter-pill:hover {
        background: rgba(255, 255, 255, 0.85);
        color: #1f1e1c;
    }

    .dok-filter-pill.is-active {
        background: #353330;
        border-color: #353330;
        color: #ffffff;
    }

    /* Right View Switcher: Carousel | Cards */
    .dok-subbar__right {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .dok-view-tab {
        appearance: none;
        background: none;
        border: none;
        border-bottom: 1.5px solid transparent;
        padding: 0 0 3px;
        font-family: 'Manrope', sans-serif;
        font-size: 13px;
        font-weight: 400;
        color: #8f8a83;
        cursor: pointer;
        transition: color 0.22s ease, border-color 0.22s ease;
    }

    .dok-view-tab:hover {
        color: #353330;
    }

    .dok-view-tab.is-active {
        color: #2b2927;
        font-weight: 500;
        border-bottom-color: #2b2927;
    }

    /* Center-Spotlight Carousel Viewport */
    .dok-carousel-viewport {
        position: relative;
        z-index: 3;
        width: 100%;
        max-width: calc(var(--dok-center-w) + (var(--dok-side-w) * 4) + (var(--dok-gap) * 4));
        margin-left: auto;
        margin-right: auto;
        padding-top: 16px;
        margin-top: 0;
        overflow: hidden;
        pointer-events: none;
    }

    .dok-carousel-viewport::before,
    .dok-carousel-viewport::after {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        width: clamp(18px, 2.5vw, 44px);
        z-index: 4;
        pointer-events: none;
    }

    .dok-carousel-viewport::before {
        left: 0;
        background: linear-gradient(to right, #ffffff 0%, rgba(255, 255, 255, 0) 100%);
    }

    .dok-carousel-viewport::after {
        right: 0;
        background: linear-gradient(to left, #ffffff 0%, rgba(255, 255, 255, 0) 100%);
    }

    .dok-carousel-viewport[hidden] {
        display: none !important;
    }

    .dok-carousel-track {
        display: flex;
        align-items: flex-end;
        gap: var(--dok-gap);
        height: var(--dok-center-h);
        will-change: transform;
        pointer-events: auto;
        cursor: grab;
    }

    .dok-carousel-track.is-dragging {
        cursor: grabbing;
    }

    .dok-item {
        flex: 0 0 auto;
        display: flex;
        flex-direction: column;
        cursor: grab;
        text-decoration: none !important;
        color: inherit !important;
        -webkit-tap-highlight-color: transparent;
    }

    .dok-item.is-center {
        cursor: pointer;
    }

    .dok-item__media {
        position: relative;
        width: var(--dok-side-w);
        height: var(--dok-side-h);
        overflow: hidden;
        background: #dcd7cf;
        transition: filter 0.55s ease, opacity 0.55s ease;
    }

    .dok-item:not(.is-center) .dok-item__media {
        filter: blur(5px) brightness(0.58) saturate(0.85);
        opacity: 0.95;
    }

    .dok-item.is-center .dok-item__media {
        width: var(--dok-center-w);
        height: var(--dok-center-h);
        box-shadow: none;
        filter: blur(0) brightness(1);
        opacity: 1;
    }

    .dok-item.is-far {
        pointer-events: none;
    }

    .dok-item.is-far .dok-item__media {
        opacity: 0 !important;
    }

    .dok-item__media::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 1;
        background: linear-gradient(to top, rgba(10, 28, 20, 0.82) 0%, rgba(10, 28, 20, 0.30) 42%, transparent 74%);
        pointer-events: none;
        transition: opacity 0.32s ease;
    }

    .dok-item__media img,
    .dok-grid-card__media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
        pointer-events: none;
        transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1), filter 0.45s ease;
    }

    .dok-item.is-center:hover .dok-item__media img,
    .dok-grid-card:hover .dok-grid-card__media img {
        transform: scale(1.06);
    }

    /* Teks Kegiatan di Dalam Gambar (Hilang Saat Hover) */
    .dok-item__overlay-text {
        position: absolute;
        left: 14px;
        right: 14px;
        bottom: 14px;
        z-index: 2;
        pointer-events: none;
        transition:
            opacity 0.3s ease,
            transform 0.32s cubic-bezier(0.22, 1, 0.36, 1),
            left 0.4s ease,
            right 0.4s ease,
            bottom 0.4s ease;
    }

    .dok-item.is-center .dok-item__overlay-text {
        left: 22px;
        right: 22px;
        bottom: 22px;
    }

    .dok-item__tag {
        display: inline-block;
        font-family: 'Manrope', sans-serif;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.82);
        background: rgba(255, 115, 51, 1);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        padding: 3px 9px;
        border-radius: 999px;
        margin-bottom: 6px;
    }

    .dok-item__caption {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.32;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.35);
        transition: font-size 0.4s ease;
    }

    .dok-item.is-center .dok-item__caption {
        font-size: 20px;
    }

    /* Lapisan Hover: Berubah Jadi Icon Membuka Detail */
    .dok-item__hover-detail {
        position: absolute;
        inset: 0;
        z-index: 3;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: rgba(8, 34, 23, 0.52);
        backdrop-filter: blur(3px);
        -webkit-backdrop-filter: blur(3px);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.32s ease;
    }

    .dok-item__open-btn {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
        transform: scale(0.82);
        transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1), background 0.25s ease;
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.22);
    }

    .dok-item.is-center .dok-item__open-btn {
        width: 58px;
        height: 58px;
    }

    .dok-item__open-btn iconify-icon {
        font-size: 21px;
        line-height: 1;
        display: inline-flex;
    }

    .dok-item.is-center .dok-item__open-btn iconify-icon {
        font-size: 24px;
    }

    .dok-item__open-label {
        font-family: 'Manrope', sans-serif;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #ffffff;
        transform: translateY(6px);
        transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1);
    }

    /* Efek Saat Di-hover: Hanya untuk kartu tengah (highlight) & grid card */
    .dok-item.is-center:hover .dok-item__overlay-text,
    .dok-grid-card:hover .dok-item__overlay-text {
        opacity: 0;
        transform: translateY(10px);
    }

    .dok-item.is-center:hover .dok-item__hover-detail,
    .dok-grid-card:hover .dok-item__hover-detail {
        opacity: 1;
        pointer-events: auto;
    }

    .dok-item.is-center:hover .dok-item__open-btn,
    .dok-grid-card:hover .dok-item__open-btn {
        transform: scale(1);
    }

    .dok-item__open-btn:hover {
        background: rgba(255, 255, 255, 0.32);
    }

    .dok-item.is-center:hover .dok-item__open-label,
    .dok-grid-card:hover .dok-item__open-label {
        transform: translateY(0);
    }

    /* Navigasi Carousel (Prev / Dots / Next) */
    .dok-controls {
        position: relative;
        z-index: 5;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 16px;
        margin-top: 28px;
    }

    .dok-nav-btn {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 1px solid #d1e7dd;
        background: #ffffff;
        color: #06301f;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(6, 48, 31, 0.06);
        transition: all 0.25s ease;
    }

    .dok-nav-btn:hover {
        background: #00875A;
        border-color: #00875A;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(0, 135, 90, 0.22);
    }

    .dok-dots {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .dok-dot {
        width: 9px;
        height: 9px;
        border-radius: 999px;
        border: none;
        padding: 0;
        background: #cbd5e1;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .dok-dot:hover {
        background: #6ee7b7;
    }

    .dok-dot.is-active {
        width: 28px;
        background: linear-gradient(90deg, #06301f, #00875A);
    }

    /* Cards Grid Mode */
    .dok-cards-grid {
        position: relative;
        z-index: 4;
        max-width: 1320px;
        margin: 12px auto 0;
        padding: 0 48px;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 28px 20px;
    }

    .dok-cards-grid[hidden] {
        display: none !important;
    }

    .dok-grid-card {
        display: flex;
        flex-direction: column;
        text-decoration: none !important;
        color: inherit !important;
        cursor: pointer;
    }

    .dok-grid-card__media {
        position: relative;
        width: 100%;
        aspect-ratio: 4 / 5;
        overflow: hidden;
        background: #dcd7cf;
    }

    .dok-grid-card__media::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 1;
        background: linear-gradient(to top, rgba(10, 28, 20, 0.82) 0%, rgba(10, 28, 20, 0.30) 42%, transparent 74%);
        pointer-events: none;
    }

    /* Editorial Lightbox Preview */
    .dok-lightbox {
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(24, 23, 21, 0.86);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }

    .dok-lightbox.is-open {
        display: flex;
    }

    .dok-lightbox__dialog {
        position: relative;
        max-width: 680px;
        width: 100%;
        background: #ebe7e0;
        padding: 18px 18px 20px;
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.45);
    }

    .dok-lightbox__close {
        position: absolute;
        top: -42px;
        right: 0;
        background: none;
        border: none;
        color: #ffffff;
        font-family: 'Manrope', sans-serif;
        font-size: 13px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        cursor: pointer;
        padding: 6px 4px;
    }

    .dok-lightbox__img {
        width: 100%;
        max-height: 72vh;
        object-fit: contain;
        display: block;
        background: #dedad2;
    }

    .dok-lightbox__meta {
        padding-top: 14px;
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 12px;
    }

    .dok-lightbox__title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 20px;
        color: #2b2927;
        margin: 0;
    }

    .dok-lightbox__tag {
        font-family: 'Manrope', sans-serif;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #5c5852;
    }

    @media (max-width: 1199px) {
        .dok-editorial {
            --dok-side-w: 225px;
            --dok-side-h: 240px;
            --dok-center-w: 500px;
            --dok-center-h: 350px;
            --dok-gap: 14px;
        }

        .dok-cards-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 991px) {
        .dok-editorial {
            --dok-side-w: 190px;
            --dok-side-h: 210px;
            --dok-center-w: 420px;
            --dok-center-h: 300px;
            --dok-gap: 12px;
            padding: 58px 0 64px;
        }

        .dok-subbar,
        .dok-filter-drawer,
        .dok-cards-grid {
            padding: 0 24px;
        }

        .dok-subbar {
            margin: 14px auto 22px;
        }

        .dok-cards-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767px) {
        .dok-editorial {
            --dok-side-w: 150px;
            --dok-side-h: 168px;
            --dok-center-w: 310px;
            --dok-center-h: 225px;
            --dok-gap: 10px;
            padding: 48px 0 56px;
        }

        .dok-editorial__display {
            font-size: clamp(32px, 9.2vw, 52px);
        }

        .dok-subbar {
            margin: 12px auto 18px;
            padding: 0 18px;
            align-items: center;
        }

        .dok-filter-drawer {
            margin: -120px auto 125px;
            padding: 0 18px;
        }

        .dok-editorial.is-cards-mode .dok-subbar {
            margin-bottom: 22px;
        }

        .dok-editorial.is-cards-mode .dok-filter-drawer {
            margin: -10px auto 20px;
        }

        .dok-subbar__title {
            font-size: 15px;
        }

        .dok-cards-grid {
            padding: 0 18px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px 12px;
        }
    }

    /* ================= Statistik (Opsi B: Centered Editorial Heading) ================= */
    .stat-showcase {
        position: relative;
        padding: 88px 0 96px;
        background: #f6f7f6;
        overflow: hidden;
    }

    .stat-showcase__container {
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 24px;
        position: relative;
    }

    .stat-showcase__head {
        text-align: center;
        margin-bottom: 44px;
    }

    .stat-showcase__title {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(28px, 3.2vw, 40px);
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -0.025em;
        color: #0b2b1e;
    }

    .stat-showcase__title-accent {
        font-family: 'Handflair', Georgia, serif;
        font-style: italic;
        font-weight: 500;
        font-size: clamp(58px, 6.2vw, 80px);
        line-height: 0.9;
        margin-left: -18px;
        color: #fd7f4b;
        display: inline-block;
    }

    .stat-showcase__grid {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        min-height: 295px;
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.04);
        border-radius: 14px;
        padding: 24px 24px 28px;
        box-shadow: 0 12px 32px -18px rgba(15, 42, 30, 0.12);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition:
            transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .stat-card::after {
        content: "";
        position: absolute;
        left: -12%;
        right: -12%;
        bottom: -28px;
        height: 112px;
        border-radius: 50%;
        background: var(--stat-glow, rgba(110, 231, 183, 0.62));
        filter: blur(26px);
        pointer-events: none;
        z-index: 0;
        transition: transform 0.35s ease, opacity 0.35s ease;
    }

    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 24px 44px -18px rgba(15, 42, 30, 0.18);
    }

    .stat-card:hover::after {
        transform: translateY(-6px) scale(1.06);
    }

    .stat-card:nth-child(4n+1) { --stat-glow: rgba(110, 231, 183, 0.62); }
    .stat-card:nth-child(4n+2) { --stat-glow: rgba(134, 239, 172, 0.68); }
    .stat-card:nth-child(4n+3) { --stat-glow: rgba(253, 186, 116, 0.68); }
    .stat-card:nth-child(4n+4) { --stat-glow: rgba(253, 224, 71, 0.54); }

    .stat-card__index {
        position: relative;
        z-index: 2;
        font-family: 'Manrope', sans-serif;
        font-size: 12.5px;
        font-weight: 600;
        letter-spacing: 0.06em;
        color: #3f4a45;
    }

    .stat-card__body {
        position: relative;
        z-index: 2;
        margin-top: auto;
    }

    .stat-card__value {
        display: flex;
        align-items: baseline;
        gap: 2px;
        font-family: 'Cormorant Garamond', 'Playfair Display', Georgia, serif;
        font-style: italic;
        font-weight: 400;
        font-size: clamp(46px, 4.4vw, 62px);
        line-height: 1;
        letter-spacing: -0.02em;
        color: #111827;
        font-variant-numeric: tabular-nums;
    }

    .stat-card__suffix {
        color: #111827;
        font-weight: 400;
    }

    .stat-card__infinity-svg {
        width: 54px;
        height: 28px;
        stroke: #111827;
        display: inline-block;
        vertical-align: middle;
    }

    .stat-card__infinity-svg path {
        stroke-dasharray: 180;
        stroke-dashoffset: 180;
        transition: stroke-dashoffset 1.6s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .stat-card.is-counted .stat-card__infinity-svg path {
        stroke-dashoffset: 0;
    }

    .stat-card__label {
        display: block;
        margin-top: 8px;
        font-family: 'Manrope', sans-serif;
        font-size: 13.5px;
        font-weight: 500;
        color: #1f2937;
        line-height: 1.4;
    }

    /* ================= Manfaat (Editorial Showcase) ================= */
    .manfaat-showcase {
        position: relative;
        z-index: 10;
        background: #ffffff;
        padding: 96px 0;
    }

    .manfaat-showcase__head {
        text-align: center;
        max-width: 720px;
        margin: 0 auto 56px;
        padding: 0 24px;
    }

    .manfaat-showcase__title {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(28px, 3.2vw, 40px);
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -0.025em;
        color: #0b2b1e;
    }

    .manfaat-showcase__title-accent {
        font-family: 'Handflair', Georgia, serif;
        font-style: italic;
        font-weight: 500;
        font-size: 80px;
        margin-left: -24px;
        color: #fd7f4b;
    }

    .manfaat-showcase__grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(240px, 320px) minmax(0, 1fr);
        align-items: center;
        gap: 36px 44px;
        max-width: 1120px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .manfaat-showcase__col {
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 44px;
    }

    .manfaat-item {
        text-align: center;
    }

    .manfaat-item__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        color: #00875A;
        margin-bottom: 12px;
        line-height: 1;
    }

    .manfaat-item__title {
        font-family: 'Manrope', sans-serif;
        font-size: 16.5px;
        font-weight: 700;
        color: #0b2b1e;
        margin: 0 0 8px;
    }

    .manfaat-item__desc {
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        line-height: 1.65;
        color: #52635b;
        max-width: 310px;
        margin: 0 auto;
    }

    .manfaat-showcase__center {
        max-width: 300px;
        margin: 0 auto;
    }

    .manfaat-showcase__center img {
        width: 100%;
        height: auto;
        display: block;
        mix-blend-mode: multiply;
    }

    @media (max-width: 991px) {
        .manfaat-showcase {
            padding: 72px 0;
        }

        .manfaat-showcase__grid {
            grid-template-columns: 1fr;
            gap: 36px;
        }

        .manfaat-showcase__center {
            order: -1;
            max-width: 240px;
        }

        .manfaat-showcase__col {
            gap: 32px;
        }
    }

    /* ================= Timeline Kegiatan Program (Cinematic Scroll-Pinned) ================= */
    .program-timeline-section {
        position: relative;
        z-index: 10;
        background: #ffffff;
    }

    .ptl-pin {
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 36px 0;
    }

    .ptl-container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 32px;
    }

    .ptl-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
    }

    .ptl-eyebrow {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #00875A;
    }

    .ptl-stage {
        display: grid;
        grid-template-columns: 32px minmax(0, 0.92fr) minmax(0, 1.08fr);
        gap: 36px;
        align-items: center;
    }

    .ptl-vrail {
        position: relative;
        height: 320px;
        width: 2px;
        background: #e2ece6;
        margin: 0 auto;
    }

    .ptl-vrail__fill {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 0%;
        background: #00875A;
    }

    .ptl-vrail__dot {
        position: absolute;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #ffffff;
        border: 2px solid #b8cbc1;
        transition: all 0.3s ease;
    }

    .ptl-vrail__dot.is-passed {
        border-color: #00875A;
    }

    .ptl-vrail__dot.is-active {
        border-color: #00875A;
        background: #00875A;
        box-shadow: 0 0 0 5px rgba(0, 135, 90, 0.18);
    }

    .ptl-date-mask {
        position: relative;
        overflow: hidden;
        height: clamp(104px, 12.2vw, 174px);
        margin-bottom: 18px;
    }

    .ptl-date-item {
        position: absolute;
        top: 0;
        left: 0;
        display: inline-flex;
        flex-direction: column;
        align-items: flex-end;
        justify-content: center;
        height: 100%;
    }

    .ptl-date-big {
        font-family: 'Manrope', sans-serif;
        font-size: clamp(60px, 8.8vw, 130px);
        font-weight: 800;
        line-height: 0.9;
        letter-spacing: -0.05em;
        color: #0b2419;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .ptl-date-year {
        font-family: 'Manrope', sans-serif;
        font-size: clamp(13px, 1.3vw, 17px);
        font-weight: 800;
        letter-spacing: 0.08em;
        color: #00875A;
        margin-top: 6px;
        padding-bottom: 0;
        line-height: 1;
        font-variant-numeric: tabular-nums;
    }

    .ptl-copy-stack {
        position: relative;
        min-height: 152px;
    }

    .ptl-copy-item {
        position: absolute;
        inset: 0;
        font-family: 'Manrope', sans-serif;
    }

    .ptl-act-title {
        margin: 0 0 8px;
        font-size: 17px;
        font-weight: 800;
        color: #0b2419;
        line-height: 1.35;
    }

    .ptl-act-desc {
        margin: 0;
        font-size: 13.5px;
        line-height: 1.68;
        color: #5a6b63;
        max-width: 400px;
    }

    .ptl-media-wrap {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: min(100%, calc(min(68vh, 470px) * 0.8));
        margin: 0 auto;
    }

    .ptl-backdrop-glow {
        position: absolute;
        inset: -24%;
        z-index: 0;
        pointer-events: none;
        border-radius: 50%;
        background: radial-gradient(circle at 50% 42%, rgba(0, 168, 107, 0.34) 0%, rgba(16, 185, 129, 0.18) 38%, rgba(245, 200, 110, 0.16) 60%, rgba(255, 255, 255, 0) 78%);
        filter: blur(40px);
        animation: ptlHaloBreath 6s ease-in-out infinite;
    }

    @keyframes ptlHaloBreath {
        0%, 100% { transform: scale(1); opacity: 0.85; }
        50% { transform: scale(1.07); opacity: 1; }
    }

    .ptl-backdrop-beam {
        position: absolute;
        inset: -26%;
        z-index: 1;
        pointer-events: none;
        border-radius: 50%;
        background:
            radial-gradient(ellipse at 32% 28%, rgba(245, 205, 120, 0.34) 0%, rgba(255, 255, 255, 0) 56%),
            radial-gradient(ellipse at 72% 68%, rgba(0, 135, 90, 0.28) 0%, rgba(255, 255, 255, 0) 58%);
        filter: blur(34px);
        will-change: transform;
    }

    .ptl-media-frame {
        position: relative;
        z-index: 2;
        width: 100%;
        max-height: min(68vh, 470px);
        aspect-ratio: 4 / 5;
        border-radius: 999px 999px 0 0;
        overflow: hidden;
        background: transparent;
        box-shadow: 0 28px 60px -28px rgba(11, 36, 25, 0.28);
    }

    .ptl-media-slide {
        position: absolute;
        inset: 0;
        overflow: hidden;
    }

    .ptl-media-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        will-change: transform, filter;
    }

    .ptl-mobile-stack {
        display: none;
    }

    @media (max-width: 991px) {
        .ptl-pin {
            display: none;
        }

        .ptl-mobile-stack {
            display: block;
            padding: 64px 20px;
            max-width: 680px;
            margin: 0 auto;
        }

        .ptl-mobile-head {
            margin-bottom: 32px;
        }

        .ptl-mobile-list {
            position: relative;
            padding-left: 28px;
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        .ptl-mobile-list::before {
            content: "";
            position: absolute;
            top: 14px;
            bottom: 14px;
            left: 6px;
            width: 2px;
            background: linear-gradient(180deg, #00875A 0%, #dce6e0 100%);
        }

        .ptl-mobile-card {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .ptl-mobile-dot {
            position: absolute;
            left: -28px;
            top: 12px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #00875A;
            border: 3px solid #ffffff;
            box-shadow: 0 0 0 2px rgba(0, 135, 90, 0.25);
        }

        .ptl-mobile-date {
            display: inline-flex;
            flex-direction: column;
            align-items: flex-end;
            width: fit-content;
        }

        .ptl-mobile-date .ptl-date-big {
            font-size: 44px;
        }

        .ptl-mobile-date .ptl-date-year {
            margin-top: 4px;
            padding-bottom: 0;
        }

        .ptl-mobile-photo {
            width: 100%;
            max-width: 340px;
            aspect-ratio: 4 / 5;
            border-radius: 999px 999px 0 0;
            overflow: hidden;
            margin-top: 6px;
        }

        .ptl-mobile-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
    }

    /* ================= Kisah Penerima Manfaat (Arched Wall -> Spotlight Detail) ================= */
    .ptesti-section {
        position: relative;
        z-index: 25;
        background: #ffffff;
        padding: 92px 24px 76px;
        overflow: hidden;
    }

    .ptesti-wrap {
        max-width: 1180px;
        margin: 0 auto;
        position: relative;
    }

    .ptesti-stage {
        position: relative;
        min-height: 400px;
    }

    .ptesti-wall {
        position: relative;
        transition: opacity 0.45s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        transform-origin: center center;
    }

    .ptesti-stage.is-detail-open .ptesti-wall {
        position: absolute;
        inset: 0;
        opacity: 0;
        transform: scale(0.94);
        pointer-events: none;
        visibility: hidden;
    }

    .ptesti-arch-grid {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: flex-end;
        gap: 22px;
        padding: 28px 8px 18px;
        perspective: 1100px;
        flex-wrap: wrap;
    }

    .ptesti-tile {
        position: relative;
        width: 176px;
        height: 222px;
        border: 0;
        padding: 0;
        border-radius: 18px;
        overflow: hidden;
        cursor: pointer;
        background: #eef4f0;
        box-shadow: 0 18px 36px -18px rgba(15, 45, 29, 0.25);
        transform: translateY(var(--arch-y, 0px)) translateZ(0);
        transition: transform 0.48s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.48s cubic-bezier(0.22, 1, 0.36, 1),
                    filter 0.35s ease;
        outline: none;
    }

    .ptesti-tile::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(16, 42, 28, 0.02) 45%, rgba(16, 42, 28, 0.72) 100%);
        opacity: 0.72;
        transition: opacity 0.35s ease;
        z-index: 1;
    }

    .ptesti-tile img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
        transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .ptesti-tile__cap {
        position: absolute;
        left: 12px;
        right: 12px;
        bottom: 12px;
        z-index: 2;
        text-align: left;
        color: #ffffff;
        transition: transform 0.35s ease;
    }

    .ptesti-tile__prog {
        display: block;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #9de8b8;
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ptesti-tile__name {
        display: block;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.25;
        color: #ffffff;
    }

    .ptesti-tile:hover,
    .ptesti-tile:focus-visible {
        transform: translateY(calc(var(--arch-y, 0px) - 10px)) rotateY(-10deg) scale(1.05);
        box-shadow: 0 26px 48px -16px rgba(17, 74, 41, 0.34);
        z-index: 5;
    }

    .ptesti-tile:hover img,
    .ptesti-tile:focus-visible img {
        transform: scale(1.07);
    }

    .ptesti-tile:hover::before,
    .ptesti-tile:focus-visible::before {
        opacity: 0.9;
    }

    .ptesti-arch-grid:hover .ptesti-tile:not(:hover):not(:focus-visible) {
        filter: saturate(0.82);
    }

    .ptesti-wall__center {
        max-width: 660px;
        margin: 0 auto 42px;
        text-align: center;
        position: relative;
        z-index: 3;
    }

    .ptesti-title {
        font-family: 'Manrope', sans-serif;
        font-size: clamp(28px, 3.2vw, 40px);
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -0.025em;
        color: #0b2b1e;
        margin: 0;
    }

    .ptesti-title__accent {
        font-family: 'Handflair', Georgia, serif;
        font-style: italic;
        font-weight: 500;
        font-size: clamp(58px, 6.2vw, 80px);
        line-height: 0.9;
        margin-left: -18px;
        color: #fd7f4b;
        display: inline-block;
    }

    /* -------- Detail View (Image 2: No borders/lines + Circular Animated Photo) -------- */
    .ptesti-detail {
        position: absolute;
        inset: 0;
        opacity: 0;
        transform: translateY(22px) scale(0.97);
        pointer-events: none;
        visibility: hidden;
        transition: opacity 0.48s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.52s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .ptesti-stage.is-detail-open .ptesti-detail {
        position: relative;
        opacity: 1;
        transform: translateY(0) scale(1);
        pointer-events: auto;
        visibility: visible;
    }

    .ptesti-detail__topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 34px;
        flex-wrap: wrap;
    }

    .ptesti-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        border-radius: 999px;
        border: 0;
        background: #f1f6f2;
        color: #166534;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.24s ease, transform 0.24s ease;
    }

    .ptesti-back-btn:hover,
    .ptesti-back-btn:focus-visible {
        background: #dcfce7;
        transform: translateX(-2px);
        outline: none;
    }

    .ptesti-nav-btns {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .ptesti-nav-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 0;
        background: #f3f4f6;
        color: #1f2937;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.24s ease, color 0.24s ease, transform 0.24s ease;
    }

    .ptesti-nav-btn:hover,
    .ptesti-nav-btn:focus-visible {
        background: #15803d;
        color: #ffffff;
        transform: scale(1.06);
        outline: none;
    }

    .ptesti-detail__grid {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(240px, 0.85fr);
        gap: 48px;
        align-items: center;
        background: linear-gradient(135deg, #f8fbf9 0%, #ffffff 100%);
        border-radius: 28px;
        padding: 44px 48px;
    }

    .ptesti-detail__prog-title {
        margin: 0 0 16px;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(19px, 2vw, 24px);
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #0b2b1e;
        line-height: 1.25;
    }

    .ptesti-detail__quote {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: clamp(20px, 2.35vw, 29px);
        font-weight: 500;
        line-height: 1.48;
        letter-spacing: -0.015em;
        color: #17211b;
        margin: 0 0 32px;
        transition: opacity 0.28s ease, transform 0.28s ease;
    }

    .ptesti-detail__meta-row {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .ptesti-detail__name {
        font-size: 14px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #111827;
        margin: 0 0 4px;
    }

    .ptesti-detail__role {
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #6b7280;
        margin: 0;
    }

    .ptesti-detail__link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #15803d;
        text-decoration: none;
        padding: 8px 16px;
        border-radius: 999px;
        background: #ecfdf3;
        transition: background 0.25s ease, transform 0.25s ease;
    }

    .ptesti-detail__link:hover,
    .ptesti-detail__link:focus-visible {
        background: #dcfce7;
        color: #166534;
        transform: translateX(3px);
    }

    .ptesti-detail__visual {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .ptesti-detail__orbit {
        position: relative;
        width: 268px;
        height: 268px;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: ptestiFloat 6s ease-in-out infinite;
    }

    .ptesti-detail__photo-wrap {
        position: relative;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        overflow: hidden;
        box-shadow: 0 24px 48px -18px rgba(17, 74, 41, 0.32);
        background: #e5efe8;
    }

    .ptesti-detail__photo {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        object-position: center top;
        display: block;
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.3s ease;
    }

    .ptesti-detail.is-switching .ptesti-detail__photo {
        opacity: 0.35;
        transform: scale(0.92);
    }

    .ptesti-detail.is-switching .ptesti-detail__quote {
        opacity: 0.4;
        transform: translateY(6px);
    }

    .ptesti-thumbs {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-top: 26px;
        flex-wrap: wrap;
    }

    .ptesti-thumb {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 6px 14px 6px 6px;
        border-radius: 999px;
        border: 0;
        background: #f3f6f4;
        color: #374151;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.25s ease, color 0.25s ease, transform 0.25s ease;
    }

    .ptesti-thumb img {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        object-fit: cover;
        object-position: center top;
    }

    .ptesti-thumb.is-active,
    .ptesti-thumb:hover {
        background: #15803d;
        color: #ffffff;
        transform: translateY(-2px);
    }

    @keyframes ptestiFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }

    @media (max-width: 991px) {
        .ptesti-tile {
            width: 146px;
            height: 188px;
        }
        .ptesti-title__accent {
            margin-left: -10px;
        }
        .ptesti-detail__grid {
            grid-template-columns: 1fr;
            padding: 32px 26px;
            gap: 32px;
            text-align: left;
        }
        .ptesti-detail__visual {
            order: -1;
        }
        .ptesti-detail__orbit {
            width: 210px;
            height: 210px;
        }
        .ptesti-detail__photo-wrap {
            width: 186px;
            height: 186px;
        }
    }

    @media (max-width: 575px) {
        .ptesti-section {
            padding: 64px 16px 56px;
        }
        .ptesti-arch-grid {
            gap: 12px;
        }
        .ptesti-tile {
            width: 112px;
            height: 148px;
            border-radius: 14px;
            --arch-y: 0px !important;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .ptesti-detail__orbit {
            animation: none;
        }
        .ptesti-tile,
        .ptesti-wall,
        .ptesti-detail {
            transition: none;
        }
    }

    /* ================= Sponsor Aktivitas (5-Card Fanned Spotlight) ================= */
    .sponsor-fan-section {
        position: relative;
        z-index: 25;
        background: #ffffff;
        padding: 88px 24px 76px;
        overflow: hidden;
    }

    .sponsor-fan__wrap {
        max-width: 1080px;
        margin: 0 auto;
        text-align: center;
        position: relative;
    }

    .sponsor-fan__head {
        position: relative;
        z-index: 4;
        margin-bottom: 26px;
    }

    .sponsor-fan__kicker {
        display: block;
        font-family: 'Playfair Display', Georgia, serif;
        font-style: italic;
        font-size: clamp(20px, 2.2vw, 28px);
        font-weight: 500;
        color: #164e36;
        line-height: 1.2;
        margin-bottom: 4px;
    }

    .sponsor-fan__title {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(28px, 3.4vw, 44px);
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #0b2419;
        line-height: 1.12;
    }

    .sp-acc-track {
        display: flex;
        align-items: center;
        gap: 16px;
        width: 100%;
        height: 180px;
        margin-top: 28px;
    }

    .sp-acc-item {
        position: relative;
        flex: 1 1 0%;
        min-width: 0;
        height: 100%;
        background: transparent;
        border: none;
        border-radius: 0;
        box-shadow: none;
        padding: 16px 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        overflow: visible;
        cursor: pointer;
        outline: none;
        transition: flex-grow 0.62s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .sp-acc-item.is-active {
        flex-grow: 2.6;
        background: transparent;
        border: none;
        box-shadow: none;
    }

    .sp-acc-logo-wrap {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 8px;
    }

    .sp-acc-logo {
        max-width: 88%;
        max-height: 62px;
        width: auto;
        height: auto;
        object-fit: contain;
        pointer-events: none;
        display: block;
        filter: grayscale(100%) opacity(0.36);
        transform: scale(0.84);
        transition: filter 0.45s ease, transform 0.55s cubic-bezier(0.22, 1, 0.36, 1), max-height 0.45s ease;
    }

    .sp-acc-item.is-active .sp-acc-logo {
        max-height: 108px;
        filter: grayscale(0%) opacity(1) drop-shadow(0 14px 26px rgba(6, 52, 32, 0.12));
        transform: scale(1.06);
    }

    @media (max-width: 767px) {
        .sponsor-fan-section {
            padding: 64px 18px 56px;
        }

        .sp-acc-track {
            flex-direction: column;
            height: auto;
            gap: 8px;
        }

        .sp-acc-item {
            flex: none;
            width: 100%;
            height: 64px;
            padding: 10px 14px;
            transition: height 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .sp-acc-item.is-active {
            flex: none;
            height: 112px;
        }

        .sp-acc-logo {
            max-height: 40px;
        }

        .sp-acc-item.is-active .sp-acc-logo {
            max-height: 64px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sp-acc-item,
        .sp-acc-logo {
            transition: none !important;
        }
    }

    /* ================= CTA Kolaborasi (Editorial Halftone Hands) ================= */
    .program-cta-section {
        position: relative;
        z-index: 30;
        background: #ffffff;
        padding: 64px 24px 96px;
    }

    .program-cta-frame {
        position: relative;
        max-width: 1120px;
        margin: 0 auto;
        padding: 0;
    }

    .program-cta__visual {
        position: relative;
        width: 100%;
        max-width: 680px;
        margin: 0 auto 56px;
        overflow: hidden;
    }

    .program-cta__img {
        display: block;
        width: 100%;
        height: auto;
        mix-blend-mode: multiply;
        transition: transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
        will-change: transform;
    }

    .program-cta-frame:hover .program-cta__img {
        transform: scale(1.025);
    }

    .program-cta__bottom {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
        align-items: end;
        gap: 40px;
    }

    .program-cta__headline {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(28px, 3.6vw, 44px);
        font-weight: 700;
        line-height: 1.22;
        letter-spacing: -0.025em;
        color: #0b2419;
    }

    .program-cta__headline-accent {
        font-family: 'Cormorant Garamond', 'Playfair Display', Georgia, serif;
        font-style: italic;
        font-weight: 500;
        font-size: 1.18em;
        letter-spacing: -0.01em;
        color: #00875A;
    }

    .program-cta__action {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        text-align: right;
        gap: 20px;
    }

    .program-cta__subcopy {
        margin: 0;
        max-width: 340px;
        font-family: 'Manrope', sans-serif;
        font-size: 14.5px;
        line-height: 1.6;
        color: #5a6b63;
    }

    .program-cta__btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 14px 28px;
        background: #0b2419;
        color: #ffffff !important;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.01em;
        text-decoration: none !important;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        transition: background 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease;
    }

    .program-cta__btn-chev {
        font-size: 18px;
        transition: transform 0.25s ease;
    }

    .cta-dropdown.is-open .program-cta__btn-chev {
        transform: rotate(180deg);
    }

    .program-cta__btn:hover {
        background: #00875A;
        transform: translateY(-2px);
        box-shadow: 0 12px 24px -10px rgba(0, 135, 90, 0.45);
    }

    @media (max-width: 767px) {
        .program-cta-section {
            padding: 48px 20px 72px;
        }

        .program-cta__visual {
            margin-bottom: 36px;
        }

        .program-cta__bottom {
            grid-template-columns: 1fr;
            gap: 28px;
        }

        .program-cta__action {
            align-items: flex-start;
            text-align: left;
        }

        .program-cta__subcopy {
            max-width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .program-cta__img {
            transform: none !important;
            transition: none !important;
        }
    }

    /* ================= Dropdown Kontak Kolaborasi ================= */
    .cta-dropdown {
        position: relative;
        display: inline-flex;
        flex-direction: column;
        align-items: flex-end;
    }

    .cta-dropdown__panel {
        position: absolute;
        top: calc(100% + 12px);
        right: 0;
        z-index: 40;
        width: 370px;
        max-width: calc(100vw - 40px);
        background: #ffffff;
        border: 1px solid #d9e5de;
        border-radius: 20px;
        padding: 20px 22px 18px;
        box-shadow: 0 22px 48px -14px rgba(11, 36, 25, 0.18);
        text-align: left;
        font-family: 'Manrope', sans-serif;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-8px) scale(0.98);
        transform-origin: top right;
        transition: opacity 0.22s ease, transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.22s ease;
    }

    .cta-dropdown.is-open .cta-dropdown__panel {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }

    .cta-dropdown__title {
        margin: 0 0 12px;
        font-size: 14.5px;
        font-weight: 700;
        color: #0b2419;
    }

    .cta-dropdown__list {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .cta-dropdown__item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 0;
    }

    .cta-dropdown__link {
        flex: 1;
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none !important;
        color: #0b2419;
        transition: color 0.2s ease;
    }

    .cta-dropdown__link:hover {
        color: #00875A;
    }

    .cta-dropdown__icon {
        font-size: 19px;
        color: #00875A;
        flex-shrink: 0;
    }

    .cta-dropdown__meta {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .cta-dropdown__label {
        font-size: 11.5px;
        font-weight: 600;
        color: #6a7c73;
    }

    .cta-dropdown__val {
        font-size: 14px;
        font-weight: 700;
        color: inherit;
        overflow-wrap: anywhere;
    }

    .cta-dropdown__copy {
        border: none;
        background: transparent;
        padding: 4px 6px;
        font-family: 'Manrope', sans-serif;
        font-size: 12px;
        font-weight: 700;
        color: #5a6b63;
        cursor: pointer;
        flex-shrink: 0;
        transition: color 0.2s ease;
    }

    .cta-dropdown__copy:hover,
    .cta-dropdown__copy.is-copied {
        color: #00875A;
    }

    .cta-dropdown__addr {
        margin-top: 8px;
        padding-top: 10px;
        border-top: 1px solid #edf3ef;
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 12.5px;
        line-height: 1.5;
        color: #5a6b63;
    }

    .cta-dropdown__addr iconify-icon {
        font-size: 17px;
        color: #00875A;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .cta-dropdown__footer {
        margin-top: 16px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 14px;
    }

    .cta-dropdown__cancel {
        border: none;
        background: transparent;
        padding: 8px 10px;
        font-family: 'Manrope', sans-serif;
        font-size: 13.5px;
        font-weight: 600;
        color: #4f6259;
        cursor: pointer;
        transition: color 0.2s ease;
    }

    .cta-dropdown__cancel:hover {
        color: #0b2419;
    }

    .cta-dropdown__primary {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 18px;
        border-radius: 10px;
        background: #00875A;
        color: #ffffff !important;
        font-family: 'Manrope', sans-serif;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none !important;
        transition: background 0.2s ease, transform 0.2s ease;
    }

    .cta-dropdown__primary:hover {
        background: #066d4a;
        transform: translateY(-1px);
    }

    @media (max-width: 767px) {
        .cta-dropdown {
            align-items: flex-start;
        }

        .cta-dropdown__panel {
            right: auto;
            left: 0;
            transform-origin: top left;
        }
    }

    /* ================= FAQ (Interactive Folder + Sliding Paper) ================= */
    .faq-folder-section {
        position: relative;
        z-index: 10;
        padding: 80px 24px 92px;
    }

    .faq-folder-frame {
        max-width: 1120px;
        margin: 0 auto;
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 22px;
        padding: 64px 56px;
        display: grid;
        grid-template-columns: 280px minmax(0, 1fr);
        gap: 56px;
        align-items: start;
    }

    .faq-folder-heading {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(30px, 3.2vw, 40px);
        font-weight: 800;
        line-height: 1.18;
        color: black;
        letter-spacing: -0.025em;
    }

    .faq-folder-heading__muted {
        display: block;
        color: black;
    }

    .faq-folder-heading__bright {
        display: block;
        font-family: 'Handflair';
        color: #fd7f4b;
        margin-top: 20px;
        font-size: 76px;
        font-weight: 500;
    }

    .faq-folder-list {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .faq-folder__tab {
        width: 86px;
        height: 14px;
        background: rgba(51, 177, 95, 1);
        border: 1.5px solid rgba(28, 128, 63, 1);
        border-bottom: none;
        border-radius: 10px 10px 0 0;
        margin-left: 1px;
    }

    .faq-folder__shell {
        position: relative;
        background: rgba(44, 160, 84, 1);
        border: 1.5px solid rgba(28, 128, 63, 1);
        border-radius: 0 14px 14px 14px;
        padding: 10px 0 0;
    }

    .faq-folder__paper-wrap {
        margin: 0 14px -10px;
        display: grid;
        grid-template-rows: 0fr;
        transition:
            grid-template-rows 0.45s cubic-bezier(0.22, 1, 0.36, 1),
            transform 0.28s ease;
    }

    .faq-folder:not(.is-open):hover .faq-folder__paper-wrap {
        transform: translateY(-7px);
    }

    .faq-folder.is-open .faq-folder__paper-wrap {
        grid-template-rows: 1fr;
        transform: translateY(0);
    }

    .faq-folder__paper {
        background: #ffffff;
        border: 1.5px solid rgba(28, 128, 63, 1);
        border-bottom: none;
        border-radius: 10px 10px 0 0;
        min-height: 12px;
        overflow: hidden;
    }

    .faq-folder__answer {
        padding: 24px 26px 30px;
        font-family: 'Manrope', sans-serif;
        font-size: 16px;
        line-height: 1.65;
        color: #0b2b1e;
        font-weight: 500;
    }

    .faq-folder__front {
        position: relative;
        z-index: 2;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 20px 24px;
        background: rgba(51, 177, 95, 1);
        border: none;
        border-top: 1.5px solid rgba(28, 128, 63, 1);
        border-radius: 12px;
        font-family: 'Manrope', sans-serif;
        font-size: 15.5px;
        font-weight: 700;
        color: #ffffff;
        text-align: left;
        cursor: pointer;
        transition: background 0.22s ease;
    }

    .faq-folder__front:hover {
        background: rgba(64, 192, 108, 1);
    }

    .faq-folder__plus {
        flex-shrink: 0;
        font-size: 20px;
        line-height: 1;
        color: #ffffff;
        transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .faq-folder.is-open .faq-folder__plus {
        transform: rotate(-180deg);
    }

    @media (max-width: 991px) {
        .faq-folder-section {
            padding: 56px 16px 68px;
        }

        .faq-folder-frame {
            grid-template-columns: 1fr;
            padding: 36px 22px;
            gap: 32px;
        }
    }

    @media (max-width: 991px) {
        .stat-showcase {
            padding: 68px 0 76px;
        }

        .stat-showcase__title-accent {
            margin-left: -10px;
        }

        .stat-showcase__grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            min-height: 230px;
        }

        .budaya-manfaat {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575px) {
        .stat-showcase {
            padding: 56px 0 64px;
        }

        .stat-showcase__container {
            padding: 0 18px;
        }

        .stat-showcase__grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .stat-card {
            min-height: 200px;
            padding: 20px 20px 24px;
        }
    }
</style>
@endsection

@section('breadcrumb')
<h2>Program {{ $pilar['title'] }}</h2>
@endsection

@section('pageGeneral')

<!-- ====== Hero Program (Komponen Reusable) ====== -->
@php
    /* fallback ke data default per program bila data hero belum diisi di admin */
    $heroLogo        = @$landing->logo_image ? asset($landing->logo_image) : asset($pilar['logo']);
    $heroTitle       = @$landing->title ?: $pilar['title'];
    $heroTagline     = @$landing->tagline ?: $pilar['tagline'];
    $heroDescription = @$landing->description ?: $pilar['description'];
    $heroBackground  = @$landing->background_image ? asset($landing->background_image) : asset($pilar['background']);
    $heroAccent      = $pilar['accent'] ?? '#eab308';
@endphp

<x-program-hero
    :background="$heroBackground"
    :logo="$heroLogo"
    :title="$heroTitle"
    :subtitle="$heroTagline"
    :description="$heroDescription"
    :accent="$heroAccent"
    scroll-target="#galeri"
/>

<!-- ====== Dokumentasi Kegiatan (Editorial Showcase) ====== -->
@php
    $currentCleanUrl = rtrim(url()->current(), '/');
    $dokItems = collect($dokumentasi)->map(function ($g) use ($currentCleanUrl) {
        $rawUrl = !empty($g['url']) ? trim($g['url']) : '';
        $cleanTarget = $rawUrl !== '' ? rtrim($rawUrl, '/') : '';
        $hasDistinctUrl = $cleanTarget !== '' && $cleanTarget !== $currentCleanUrl;

        return [
            'src'      => $g['src'] ?? '',
            'alt'      => $g['alt'] ?? ($g['caption'] ?? 'Dokumentasi Kegiatan'),
            'caption'  => $g['caption'] ?? 'Dokumentasi Kegiatan',
            'tag'      => $g['tag'] ?? 'Program',
            'url'      => $hasDistinctUrl ? $rawUrl : '',
        ];
    })->values()->all();

    $dokTags = collect($dokItems)->pluck('tag')->filter()->unique()->values()->all();
@endphp

<section class="dok-editorial" id="galeri" data-dok-items='@json($dokItems)'>
    <!-- Giant Two-Tone Editorial Display Heading -->
    <div class="dok-editorial__display-wrap">
        <h2 class="dok-editorial__display">
            <span class="dok-editorial__word-serif">Program</span><span class="dok-editorial__word-script">{{ $heroTitle }}</span>
        </h2>
    </div>

    @if(count($dokItems))
        <!-- Mode 1: Full-Bleed Center-Spotlight Carousel -->
        <div class="dok-carousel-viewport" id="dokCarouselViewport">
            <div class="dok-carousel-track" id="dokCarouselTrack"></div>
        </div>

        <!-- Mode 2: Editorial Cards Grid -->
        <div class="dok-cards-grid" id="dokCardsGrid" hidden>
            @foreach($dokItems as $idx => $g)
                @if($g['url'] !== '')
                    <a class="dok-grid-card" href="{{ $g['url'] }}" data-dok-card-tag="{{ $g['tag'] }}" data-dok-card-title="{{ $g['caption'] }}">
                @else
                    <div class="dok-grid-card" tabindex="0" role="button"
                         data-dok-lightbox-src="{{ $g['src'] }}"
                         data-dok-lightbox-title="{{ $g['caption'] }}"
                         data-dok-lightbox-tag="{{ $g['tag'] }}"
                         data-dok-card-tag="{{ $g['tag'] }}"
                         data-dok-card-title="{{ $g['caption'] }}">
                @endif
                    <div class="dok-grid-card__media">
                        <img src="{{ $g['src'] }}" alt="{{ $g['alt'] }}" loading="lazy"/>
                        <div class="dok-item__overlay-text">
                            <span class="dok-item__tag">{{ $g['tag'] }}</span>
                            <span class="dok-item__caption">{{ $g['caption'] }}</span>
                        </div>
                        <div class="dok-item__hover-detail" aria-hidden="true">
                            <span class="dok-item__open-btn">
                                @if($g['url'] !== '')
                                    <iconify-icon icon="proicons:open"></iconify-icon>
                                @else
                                    <iconify-icon icon="material-symbols:open-in-full-rounded"></iconify-icon>
                                @endif
                            </span>
                            <span class="dok-item__open-label">Lihat Detail</span>
                        </div>
                    </div>
                @if($g['url'] !== '')
                    </a>
                @else
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <p style="text-align:center; color:#6b7280; margin: 24px 0 0; font-size:15px;">
            Belum ada dokumentasi kegiatan untuk program ini.
        </p>
    @endif

    <!-- Lightbox Modal for Photos without Separate Page URL -->
    <div class="dok-lightbox" id="dokLightbox" aria-hidden="true">
        <div class="dok-lightbox__dialog" role="dialog" aria-modal="true" aria-labelledby="dokLightboxTitle">
            <button type="button" class="dok-lightbox__close" id="dokLightboxClose">Tutup ✕</button>
            <img class="dok-lightbox__img" id="dokLightboxImg" src="" alt=""/>
            <div class="dok-lightbox__meta">
                <h4 class="dok-lightbox__title" id="dokLightboxTitle"></h4>
                <span class="dok-lightbox__tag" id="dokLightboxTag"></span>
            </div>
        </div>
    </div>
</section>

<!-- ====== Statistik Program ====== -->
@if($statistik->count())
<section class="stat-showcase" id="statistik" aria-label="Statistik Program {{ $pilar['title'] }}">
    <div class="stat-showcase__container">
        <div class="stat-showcase__head">
            <h2 class="stat-showcase__title">
                Statistik Program <span class="stat-showcase__title-accent">{{ $pilar['title'] }}</span>
            </h2>
        </div>

        <div class="stat-showcase__grid">
            @foreach($statistik as $idx => $stat)
                @php
                    $rawValue = trim((string) $stat->angka_nilai);
                    $hasNumber = preg_match('/^([^\d]*?)([\d.,]+)(.*)$/u', $rawValue, $numParts) === 1;
                    $prefix = $hasNumber ? $numParts[1] : '';
                    $digitsOnly = $hasNumber ? preg_replace('/[^\d]/', '', $numParts[2]) : '';
                    $useDotSep = $hasNumber && strpos($numParts[2], '.') !== false;
                    $suffix = $hasNumber ? $numParts[3] : '';
                    $targetInt = $digitsOnly !== '' ? (int) $digitsOnly : 0;
                    $isInfinity = !$hasNumber && ($rawValue === '∞' || stripos($rawValue, 'tak terhingga') !== false);
                @endphp
                <div class="stat-card" data-stat-card>
                    <span class="stat-card__index">{{ sprintf('{ %02d }', $idx + 1) }}</span>

                    <div class="stat-card__body">
                        <div class="stat-card__value" aria-label="{{ $rawValue }}">
                            @if($hasNumber && $targetInt > 0)
                                @if($prefix !== '')<span>{{ $prefix }}</span>@endif<span
                                    data-stat-counter="{{ $targetInt }}"
                                    data-stat-sep="{{ $useDotSep ? 'dot' : 'none' }}">1</span>@if($suffix !== '')<span class="stat-card__suffix">{{ $suffix }}</span>@endif
                            @elseif($isInfinity)
                                <svg class="stat-card__infinity-svg" viewBox="0 0 48 24" fill="none" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M24 12c-4.2-5.5-8.2-8-12.5-8a8 8 0 1 0 0 16c4.3 0 8.3-2.5 12.5-8Zm0 0c4.2 5.5 8.2 8 12.5 8a8 8 0 0 0 0-16c-4.3 0-8.3 2.5-12.5 8Z"/>
                                </svg>
                            @else
                                <span>{{ $rawValue }}</span>
                            @endif
                        </div>
                        <span class="stat-card__label">{{ $stat->label_judul }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ====== Manfaat Program ====== -->
@if(count($manfaat))
@php
    $manfaatIcons = [
        'lucide:heart-handshake',
        'lucide:book-open',
        'lucide:sparkles',
        'lucide:shield-check',
        'lucide:sprout',
        'lucide:users',
    ];
    $halfCount    = (int) ceil(count($manfaat) / 2);
    $leftManfaat  = array_slice($manfaat, 0, $halfCount);
    $rightManfaat = array_slice($manfaat, $halfCount);
@endphp
<section class="manfaat-showcase" id="manfaat">
    <div class="manfaat-showcase__head">
        <h2 class="manfaat-showcase__title">
            Manfaat Program <span class="manfaat-showcase__title-accent">{{ $pilar['title'] }}</span>
        </h2>
    </div>

    <div class="manfaat-showcase__grid">
        <div class="manfaat-showcase__col">
            @foreach($leftManfaat as $i => $m)
                <div class="manfaat-item">
                    <span class="manfaat-item__icon" aria-hidden="true">
                        <iconify-icon icon="{{ !empty($m['icon']) ? $m['icon'] : $manfaatIcons[$i % count($manfaatIcons)] }}"></iconify-icon>
                    </span>
                    <h3 class="manfaat-item__title">{{ $m['title'] }}</h3>
                    <p class="manfaat-item__desc">{{ $m['desc'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="manfaat-showcase__center">
            <img src="{{ asset('website/assets/images/custom/manfaat-illustration.png') }}"
                 alt="Ilustrasi Manfaat Program {{ $pilar['title'] }}"
                 loading="lazy"/>
        </div>

        <div class="manfaat-showcase__col">
            @foreach($rightManfaat as $j => $m)
                <div class="manfaat-item">
                    <span class="manfaat-item__icon" aria-hidden="true">
                        <iconify-icon icon="{{ !empty($m['icon']) ? $m['icon'] : $manfaatIcons[($halfCount + $j) % count($manfaatIcons)] }}"></iconify-icon>
                    </span>
                    <h3 class="manfaat-item__title">{{ $m['title'] }}</h3>
                    <p class="manfaat-item__desc">{{ $m['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ====== Timeline Kegiatan Program ====== -->
@php
    $timelineSlug = strtolower((string) ($pilar['slug'] ?? 'default'));
    $timelineDummyMap = [
        'budaya' => [
            ['date' => '12 MAR', 'year' => '2026', 'time' => '08.30 WIB · Bandung', 'img' => asset('website/assets/images/custom/timeline-cine-1.jpg'), 'title' => 'Penyaluran Beasiswa & Perlengkapan Sekolah', 'desc' => 'Distribusi paket perlengkapan belajar dan dukungan biaya pendidikan bagi pelajar yatim dan dhuafa binaan di wilayah Bandung Raya.'],
            ['date' => '25 APR', 'year' => '2026', 'time' => '09.00 WIB · Pesantren Mitra', 'img' => asset('website/assets/images/custom/timeline-cine-2.jpg'), 'title' => 'Pembinaan Karakter & Literasi Qurani', 'desc' => 'Kelas pendampingan adab, tahsin Al-Quran, serta penguatan minat baca bersama mentor dan relawan pengajar Graha Dhuafa Indonesia.'],
            ['date' => '18 MEI', 'year' => '2026', 'time' => '13.00 WIB · Aula GDI', 'img' => asset('website/assets/images/custom/timeline-cine-3.jpg'), 'title' => 'Pelatihan Keterampilan & Bahasa Remaja', 'desc' => 'Lokakarya keterampilan digital dasar dan komunikasi untuk membekali santri serta pelajar agar lebih siap dan percaya diri.'],
            ['date' => '09 JUN', 'year' => '2026', 'time' => '10.00 WIB · Bandung', 'img' => asset('website/assets/images/custom/timeline-cine-4.jpg'), 'title' => 'Evaluasi & Apresiasi Prestasi Binaan', 'desc' => 'Monitoring perkembangan belajar penerima manfaat sekaligus pemberian apresiasi bagi pelajar berprestasi di akhir semester.'],
        ],
        'cinta' => [
            ['date' => '10 MAR', 'year' => '2026', 'time' => '08.00 WIB · Jawa Barat', 'img' => asset('website/assets/images/custom/timeline-cine-1.jpg'), 'title' => 'Penyaluran Paket Sembako Keluarga Prasejahtera', 'desc' => 'Pengantaran paket kebutuhan pangan pokok secara langsung kepada keluarga rentan, lansia, dan janda dhuafa di titik prioritas.'],
            ['date' => '22 APR', 'year' => '2026', 'time' => '09.00 WIB · Balai Warga', 'img' => asset('website/assets/images/custom/timeline-cine-2.jpg'), 'title' => 'Layanan Kesehatan & Cek Gizi Gratis', 'desc' => 'Pemeriksaan kesehatan umum, konsultasi medis, serta pembagian vitamin bagi warga dhuafa bersama tenaga medis mitra.'],
            ['date' => '15 MEI', 'year' => '2026', 'time' => 'Siaga 24 Jam · Lapangan', 'img' => asset('website/assets/images/custom/timeline-cine-3.jpg'), 'title' => 'Aksi Tanggap Bencana & Dapur Umum', 'desc' => 'Kesiapsiagaan tim relawan dalam menyalurkan logistik darurat dan makanan siap saji di lokasi terdampak bencana.'],
            ['date' => '28 JUN', 'year' => '2026', 'time' => '10.00 WIB · Aula GDI', 'img' => asset('website/assets/images/custom/timeline-cine-4.jpg'), 'title' => 'Santunan Yatim & Penguatan Komunitas', 'desc' => 'Silaturahmi dan penyaluran santunan rutin sekaligus pemetaan kebutuhan lanjutan bersama tokoh masyarakat setempat.'],
        ],
        'senyum' => [
            ['date' => '14 MAR', 'year' => '2026', 'time' => '09.00 WIB · Lapangan', 'img' => asset('website/assets/images/custom/timeline-cine-1.jpg'), 'title' => 'Asesmen & Seleksi Calon Penerima Manfaat', 'desc' => 'Pendataan dan verifikasi lapangan bagi pelaku usaha mikro dhuafa yang memiliki potensi berkembang secara berkelanjutan.'],
            ['date' => '27 APR', 'year' => '2026', 'time' => '13.30 WIB · Aula GDI', 'img' => asset('website/assets/images/custom/timeline-cine-2.jpg'), 'title' => 'Pelatihan Manajemen Usaha & Keuangan', 'desc' => 'Pembekalan pembukuan sederhana, pengelolaan modal, dan strategi pemasaran produk agar usaha lebih tertata.'],
            ['date' => '20 MEI', 'year' => '2026', 'time' => '09.30 WIB · Bandung', 'img' => asset('website/assets/images/custom/timeline-cine-3.jpg'), 'title' => 'Penyaluran Modal & Peralatan Usaha', 'desc' => 'Penyerahan bantuan modal produktif serta sarana penunjang usaha untuk meningkatkan kapasitas produksi mitra binaan.'],
            ['date' => '16 JUN', 'year' => '2026', 'time' => '10.00 WIB · Lokasi Mitra', 'img' => asset('website/assets/images/custom/timeline-cine-4.jpg'), 'title' => 'Pendampingan & Evaluasi Kemandirian', 'desc' => 'Kunjungan berkala untuk memantau perkembangan omzet dan mendampingi mitra menuju kemandirian ekonomi keluarga.'],
        ],
        'default' => [
            ['date' => '12 MAR', 'year' => '2026', 'time' => '08.30 WIB · Lapangan', 'img' => asset('website/assets/images/custom/timeline-cine-1.jpg'), 'title' => 'Perencanaan & Pemetaan Penerima Manfaat', 'desc' => 'Survei lapangan dan verifikasi kebutuhan masyarakat agar penyaluran program tepat sasaran dan berdampak nyata.'],
            ['date' => '25 APR', 'year' => '2026', 'time' => '09.00 WIB · Lokasi Program', 'img' => asset('website/assets/images/custom/timeline-cine-2.jpg'), 'title' => 'Pelaksanaan & Penyaluran Program Tahap I', 'desc' => 'Implementasi kegiatan utama di lapangan bersama tim relawan, mitra, dan tokoh masyarakat setempat.'],
            ['date' => '18 MEI', 'year' => '2026', 'time' => '13.00 WIB · Komunitas', 'img' => asset('website/assets/images/custom/timeline-cine-3.jpg'), 'title' => 'Pendampingan & Penguatan Berkala', 'desc' => 'Pemantauan rutin serta pembinaan lanjutan untuk memastikan manfaat program terus dirasakan secara berkelanjutan.'],
            ['date' => '09 JUN', 'year' => '2026', 'time' => '10.00 WIB · Bandung', 'img' => asset('website/assets/images/custom/timeline-cine-4.jpg'), 'title' => 'Evaluasi Dampak & Laporan Transparansi', 'desc' => 'Penyusunan laporan capaian program dan dokumentasi dampak kebaikan untuk para donatur dan mitra kolaborasi.'],
        ],
    ];
    $timelineItems = $timelineDummyMap[$timelineSlug] ?? $timelineDummyMap['default'];
    $timelineRealPhotos = collect($dokItems ?? [])->pluck('src')->filter()->values()->all();
    if (empty($timelineRealPhotos)) {
        $timelineRealPhotos = [
            asset('website/assets/images/backgrounds/page-header-bg-3.jpeg'),
            asset('website/assets/images/backgrounds/page-header-bg-2.jpg'),
            asset('website/assets/images/backgrounds/banner2.jpeg'),
            asset('website/assets/images/backgrounds/page-header-bg.jpg'),
        ];
    }
    foreach ($timelineItems as $tIdx => $tVal) {
        $timelineItems[$tIdx]['img'] = $timelineRealPhotos[$tIdx % count($timelineRealPhotos)];
    }
    $timelineTotal = count($timelineItems);
@endphp
<section class="program-timeline-section" id="timeline">
    <div class="ptl-pin" id="timelinePin">
        <div class="ptl-container">
            <div class="ptl-topbar">
                <p class="ptl-eyebrow">Rencana Aksi Program {{ $pilar['title'] }}</p>
            </div>

            <div class="ptl-stage">
                <div class="ptl-vrail">
                    <div class="ptl-vrail__fill" id="timelineVFill"></div>
                    @foreach($timelineItems as $tIdx => $tItem)
                        @php
                            $dotTop = $timelineTotal > 1 ? ($tIdx / ($timelineTotal - 1)) * 100 : 0;
                        @endphp
                        <span class="ptl-vrail__dot {{ $tIdx === 0 ? 'is-active is-passed' : '' }}"
                              style="top: {{ $dotTop }}%;"
                              data-vdot="{{ $tIdx }}"></span>
                    @endforeach
                </div>

                <div>
                    <div class="ptl-date-mask">
                        @foreach($timelineItems as $tIdx => $tItem)
                            <div class="ptl-date-item" data-ptl-date="{{ $tIdx }}">
                                <span class="ptl-date-big">{{ $tItem['date'] }}</span>
                                <span class="ptl-date-year">{{ $tItem['year'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="ptl-copy-stack">
                        @foreach($timelineItems as $tIdx => $tItem)
                            <div class="ptl-copy-item" data-ptl-copy="{{ $tIdx }}">
                                <h3 class="ptl-act-title">{{ $tItem['title'] }}</h3>
                                <p class="ptl-act-desc">{{ $tItem['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="ptl-media-wrap">
                    <span class="ptl-backdrop-glow" aria-hidden="true"></span>
                    <span class="ptl-backdrop-beam" aria-hidden="true"></span>
                    <div class="ptl-media-frame">
                        @foreach($timelineItems as $tIdx => $tItem)
                            <div class="ptl-media-slide" data-ptl-media="{{ $tIdx }}" style="z-index: {{ $tIdx + 1 }};">
                                <img src="{{ $tItem['img'] }}" alt="{{ $tItem['title'] }}" loading="lazy"/>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="ptl-mobile-stack">
        <div class="ptl-mobile-head">
            <p class="ptl-eyebrow">Rencana Aksi Program {{ $pilar['title'] }}</p>
        </div>
        <div class="ptl-mobile-list">
            @foreach($timelineItems as $tItem)
                <article class="ptl-mobile-card">
                    <span class="ptl-mobile-dot" aria-hidden="true"></span>
                    <div class="ptl-mobile-date">
                        <span class="ptl-date-big">{{ $tItem['date'] }}</span>
                        <span class="ptl-date-year">{{ $tItem['year'] }}</span>
                    </div>
                    <h3 class="ptl-act-title">{{ $tItem['title'] }}</h3>
                    <p class="ptl-act-desc">{{ $tItem['desc'] }}</p>
                    <div class="ptl-mobile-photo">
                        <img src="{{ $tItem['img'] }}" alt="{{ $tItem['title'] }}" loading="lazy"/>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- ====== Kisah Penerima Manfaat (Arched Wall -> Spotlight Detail) ====== -->
@if(!empty($testimoniList))
@php
    $tCount = count($testimoniList);
    $firstTesti = $testimoniList[0];
    $archOffsets = match ($tCount) {
        5 => [-8, -26, 0, -26, -8],
        4 => [-6, -24, -24, -6],
        3 => [-18, 0, -18],
        default => array_fill(0, $tCount, 0),
    };
@endphp
<section class="ptesti-section" id="testimoni">
    <div class="ptesti-wrap">
        <div class="ptesti-stage" id="programTestimoniStage" data-total="{{ $tCount }}">
            <!-- Stage 1: Arched Staggered Wall (Image 1) -->
            <div class="ptesti-wall" id="ptestiWall">
                <div class="ptesti-wall__center">
                    <h2 class="ptesti-title">Kisah Penerima <span class="ptesti-title__accent">Manfaat</span></h2>
                </div>

                <div class="ptesti-arch-grid">
                    @foreach($testimoniList as $tIdx => $tItem)
                        <button type="button"
                                class="ptesti-tile"
                                style="--arch-y: {{ $archOffsets[$tIdx] ?? 0 }}px;"
                                data-idx="{{ $tIdx }}"
                                data-program="{{ $tItem['program_name'] }}"
                                data-quote="{{ $tItem['quote'] }}"
                                data-name="{{ $tItem['name'] }}"
                                data-role="{{ $tItem['role'] }}"
                                data-photo="{{ asset($tItem['photo']) }}"
                                data-url="{{ $tItem['url'] }}"
                                aria-label="Baca kisah {{ $tItem['name'] }} dari {{ $tItem['program_name'] }}">
                            <img src="{{ asset($tItem['photo']) }}" alt="{{ $tItem['name'] }}" loading="lazy" draggable="false"/>
                            <span class="ptesti-tile__cap">
                                <span class="ptesti-tile__prog">{{ $tItem['program_name'] }}</span>
                                <span class="ptesti-tile__name">{{ $tItem['name'] }}</span>
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Stage 2: Clean Spotlight Detail (Image 2: No lines + Circular Animated Photo) -->
            <div class="ptesti-detail" id="ptestiDetail" aria-hidden="true">
                <div class="ptesti-detail__topbar">
                    <button type="button" class="ptesti-back-btn" id="ptestiBackBtn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        <span>Kembali ke Semua Kisah</span>
                    </button>

                    <div class="ptesti-nav-btns">
                        <button type="button" class="ptesti-nav-btn" id="ptestiPrevBtn" aria-label="Kisah sebelumnya">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </button>
                        <button type="button" class="ptesti-nav-btn" id="ptestiNextBtn" aria-label="Kisah berikutnya">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="ptesti-detail__grid">
                    <div>
                        <h3 class="ptesti-detail__prog-title" id="ptestiDetailProg">{{ $firstTesti['program_name'] }}</h3>
                        <blockquote class="ptesti-detail__quote" id="ptestiDetailQuote">
                            &ldquo;{{ $firstTesti['quote'] }}&rdquo;
                        </blockquote>
                        <div class="ptesti-detail__meta-row">
                            <div>
                                <p class="ptesti-detail__name" id="ptestiDetailName">{{ $firstTesti['name'] }}</p>
                                <p class="ptesti-detail__role" id="ptestiDetailRole">{{ $firstTesti['role'] }}</p>
                            </div>
                            <a href="{{ $firstTesti['url'] }}" class="ptesti-detail__link" id="ptestiDetailLink">
                                <span>Lihat Program</span>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="ptesti-detail__visual">
                        <div class="ptesti-detail__orbit">
                            <div class="ptesti-detail__photo-wrap">
                                <img src="{{ asset($firstTesti['photo']) }}"
                                     alt="{{ $firstTesti['name'] }}"
                                     class="ptesti-detail__photo"
                                     id="ptestiDetailPhoto"/>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="ptesti-thumbs" id="ptestiThumbs">
                    @foreach($testimoniList as $tIdx => $tItem)
                        <button type="button"
                                class="ptesti-thumb {{ $tIdx === 0 ? 'is-active' : '' }}"
                                data-idx="{{ $tIdx }}">
                            <img src="{{ asset($tItem['photo']) }}" alt="{{ $tItem['name'] }}" loading="lazy"/>
                            <span>{{ $tItem['program_name'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- ====== CTA Kolaborasi ====== -->
@php
    $ctaContact = App\Helper::displayContact();
    $ctaTelp = trim((string) ($ctaContact['inst_telp'] ?? ''));
    $ctaEmail = trim((string) ($ctaContact['inst_email'] ?? ''));
    $ctaAddr = trim((string) ($ctaContact['inst_addr'] ?? ''));
    $waDigits = preg_replace('/\D+/', '', $ctaTelp);
    if (substr($waDigits, 0, 1) === '0') {
        $waDigits = '62' . substr($waDigits, 1);
    }
    $waText = rawurlencode('Halo Tim Graha Dhuafa Indonesia, saya ingin berkolaborasi pada Program ' . ($pilar['title'] ?? '') . '.');
    $ctaWaUrl = $waDigits ? ('https://wa.me/' . $waDigits . '?text=' . $waText) : '#';
    $ctaMailUrl = $ctaEmail ? ('mailto:' . $ctaEmail . '?subject=' . rawurlencode('Kolaborasi Program ' . ($pilar['title'] ?? ''))) : '#';
@endphp
<section class="program-cta-section" id="kolaborasi">
    <div class="program-cta-frame">
        <div class="program-cta__visual">
            <img class="program-cta__img"
                 src="{{ asset('website/assets/images/custom/cta-helping-halftone.png') }}"
                 alt="Ilustrasi saling membantu Graha Dhuafa Indonesia"
                 loading="lazy"/>
        </div>

        <div class="program-cta__bottom">
            <h2 class="program-cta__headline">
                <span class="program-cta__headline-accent">Kebaikan besar</span> dimulai<br/>dari satu uluran tangan.
            </h2>

            <div class="program-cta__action">
                <p class="program-cta__subcopy">
                    Mari bersinergi bersama Graha Dhuafa Indonesia menghadirkan manfaat yang berkelanjutan.
                </p>
                <div class="cta-dropdown" id="collabDropdown">
                    <button type="button"
                            class="program-cta__btn"
                            id="collabDropdownBtn"
                            aria-expanded="false"
                            aria-controls="collabDropdownPanel">
                        <span>Ajukan Kolaborasi</span>
                        <iconify-icon icon="mdi:chevron-down" class="program-cta__btn-chev" aria-hidden="true"></iconify-icon>
                    </button>

                    <div class="cta-dropdown__panel" id="collabDropdownPanel" role="region" aria-label="Informasi kontak kemitraan">
                        <p class="cta-dropdown__title">Hubungi Kami Melalui: </p>

                        <div class="cta-dropdown__list">
                            @if($ctaTelp)
                                <div class="cta-dropdown__item">
                                    <a href="{{ $ctaWaUrl }}" target="_blank" rel="noopener" class="cta-dropdown__link">
                                        <iconify-icon icon="mdi:whatsapp" class="cta-dropdown__icon" aria-hidden="true"></iconify-icon>
                                        <span class="cta-dropdown__meta">
                                            <span class="cta-dropdown__label">WhatsApp Resmi</span>
                                            <span class="cta-dropdown__val">{{ $ctaTelp }}</span>
                                        </span>
                                    </a>
                                    <button type="button" class="cta-dropdown__copy" data-copy="{{ $ctaTelp }}">Salin</button>
                                </div>
                            @endif

                            @if($ctaEmail)
                                <div class="cta-dropdown__item">
                                    <a href="{{ $ctaMailUrl }}" class="cta-dropdown__link">
                                        <iconify-icon icon="mdi:email-outline" class="cta-dropdown__icon" aria-hidden="true"></iconify-icon>
                                        <span class="cta-dropdown__meta">
                                            <span class="cta-dropdown__label">Email Resmi</span>
                                            <span class="cta-dropdown__val">{{ $ctaEmail }}</span>
                                        </span>
                                    </a>
                                    <button type="button" class="cta-dropdown__copy" data-copy="{{ $ctaEmail }}">Salin</button>
                                </div>
                            @endif
                        </div>


                        <div class="cta-dropdown__footer">
                            <button type="button" class="cta-dropdown__cancel" id="collabDropdownClose">Tutup</button>
                            @if($ctaTelp)
                                <a href="{{ $ctaWaUrl }}" target="_blank" rel="noopener" class="cta-dropdown__primary">Chat WhatsApp</a>
                            @elseif($ctaEmail)
                                <a href="{{ $ctaMailUrl }}" class="cta-dropdown__primary">Kirim Email</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ====== FAQ Program ====== -->
@if(count($faq))
<section class="faq-folder-section" id="faq">
    <div class="faq-folder-frame">
        <h2 class="faq-folder-heading">
            <span class="faq-folder-heading__muted">Pertanyaan</span>
            <span class="faq-folder-heading__muted">Seputar</span>
            <span class="faq-folder-heading__bright">{{ $pilar['title'] }}.</span>
        </h2>

        <div class="faq-folder-list" id="budayaFaqList">
            @foreach($faq as $i => $q)
                <div class="faq-folder">
                    <div class="faq-folder__tab" aria-hidden="true"></div>
                    <div class="faq-folder__shell">
                        <div class="faq-folder__paper-wrap">
                            <div class="faq-folder__paper">
                                <div class="faq-folder__answer">{{ $q['answer'] }}</div>
                            </div>
                        </div>
                        <button type="button" class="faq-folder__front" aria-expanded="false">
                            <span>{{ $q['question'] }}</span>
                            <iconify-icon icon="material-symbols:top-panel-open" class="faq-folder__plus"></iconify-icon>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ====== Sponsor Aktivitas (5-Card Fanned Spotlight) ====== -->
@php
    $sponsorItems = [
        [
            'name'  => 'Bank Syariah Indonesia',
            'badge' => 'MITRA SYARIAH',
            'sub'   => 'Dukungan Perbankan Syariah',
            'logo'  => asset('images/payment/bsi.png'),
        ],
        [
            'name'  => 'Bank Muamalat',
            'badge' => 'SPONSOR UTAMA',
            'sub'   => 'Mitra Penghimpunan ZIS',
            'logo'  => asset('images/payment/muamalat.png'),
        ],
        [
            'name'  => 'Bank Mandiri',
            'badge' => 'MITRA KOLABORASI',
            'sub'   => 'Sponsor Aktivitas Program',
            'logo'  => asset('images/payment/Mandiri.svg'),
        ],
        [
            'name'  => 'Bank BCA',
            'badge' => 'MITRA PENYALURAN',
            'sub'   => 'Dukungan Layanan Donasi',
            'logo'  => asset('images/payment/bca.png'),
        ],
        [
            'name'  => 'Bank BNI',
            'badge' => 'MITRA KEBAIKAN',
            'sub'   => 'Sinergi Program Sosial',
            'logo'  => asset('images/payment/bni.png'),
        ],
    ];
@endphp
<section class="sponsor-fan-section" id="sponsor">
    <div class="sponsor-fan__wrap">
        <div class="sponsor-fan__head">
            <span class="sponsor-fan__kicker">Didukung Oleh</span>
            <h2 class="sponsor-fan__title">Sponsor Kami</h2>
        </div>

        <div class="sp-acc-track" id="sponsorAccordion">
            @foreach($sponsorItems as $sIdx => $sp)
                <div class="sp-acc-item {{ $sIdx === 0 ? 'is-active' : '' }}"
                     data-sp-idx="{{ $sIdx }}"
                     tabindex="0"
                     role="button"
                     aria-label="Sponsor {{ $sp['name'] }}">
                    <div class="sp-acc-logo-wrap">
                        <img class="sp-acc-logo" src="{{ $sp['logo'] }}" alt="Logo {{ $sp['name'] }}" loading="lazy" draggable="false"/>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection

@push('script')
<script>
(function () {
    var faqList = document.getElementById('budayaFaqList');
    if (faqList) {
        faqList.addEventListener('click', function (e) {
            var btn = e.target.closest('.faq-folder__front');
            if (!btn) return;
            var folder = btn.closest('.faq-folder');
            var willOpen = !folder.classList.contains('is-open');
            faqList.querySelectorAll('.faq-folder.is-open').forEach(function (item) {
                item.classList.remove('is-open');
                var b = item.querySelector('.faq-folder__front');
                if (b) b.setAttribute('aria-expanded', 'false');
            });
            if (willOpen) {
                folder.classList.add('is-open');
                btn.setAttribute('aria-expanded', 'true');
            }
        });
    }

    var collabDropdown = document.getElementById('collabDropdown');
    var collabDropdownBtn = document.getElementById('collabDropdownBtn');
    if (collabDropdown && collabDropdownBtn) {
        var collabCloseBtn = document.getElementById('collabDropdownClose');

        function setDropdownOpen(isOpen) {
            collabDropdown.classList.toggle('is-open', isOpen);
            collabDropdownBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }

        collabDropdownBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            setDropdownOpen(!collabDropdown.classList.contains('is-open'));
        });

        if (collabCloseBtn) {
            collabCloseBtn.addEventListener('click', function () {
                setDropdownOpen(false);
            });
        }

        document.addEventListener('click', function (e) {
            if (!collabDropdown.contains(e.target)) {
                setDropdownOpen(false);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && collabDropdown.classList.contains('is-open')) {
                setDropdownOpen(false);
            }
        });

        collabDropdown.querySelectorAll('[data-copy]').forEach(function (copyBtn) {
            copyBtn.addEventListener('click', function () {
                var val = copyBtn.getAttribute('data-copy');
                if (!val) return;
                var done = function () {
                    copyBtn.textContent = 'Tersalin!';
                    copyBtn.classList.add('is-copied');
                    setTimeout(function () {
                        copyBtn.textContent = 'Salin';
                        copyBtn.classList.remove('is-copied');
                    }, 1800);
                };
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(val).then(done).catch(done);
                } else {
                    var ta = document.createElement('textarea');
                    ta.value = val;
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    try { document.execCommand('copy'); } catch (err) {}
                    document.body.removeChild(ta);
                    done();
                }
            });
        });
    }
})();
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>
<script>
(function () {
    /* ===== Stacked Card Scroll Animation + Smooth Inertia ("Mahal") ===== */
    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var heroEl = document.querySelector('[data-program-hero]');
    var galeriEl = document.getElementById('galeri');

    if (!prefersReduced && window.gsap && window.ScrollTrigger) {
        gsap.registerPlugin(ScrollTrigger);

        if (window.Lenis) {
            document.documentElement.style.scrollBehavior = 'auto';
            var lenis = new Lenis({
                duration: 1.45,
                easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); },
                smoothWheel: true,
                wheelMultiplier: 0.85
            });
            lenis.on('scroll', ScrollTrigger.update);
            gsap.ticker.add(function (time) {
                lenis.raf(time * 1000);
            });
            gsap.ticker.lagSmoothing(0);
        }

        if (heroEl && galeriEl) {
            ScrollTrigger.create({
                trigger: heroEl,
                start: 'top top',
                end: function () {
                    return '+=' + galeriEl.offsetHeight;
                },
                pin: true,
                pinSpacing: false,
                invalidateOnRefresh: true
            });

            gsap.to(heroEl, {
                scale: 0.93,
                opacity: 0.45,
                ease: 'none',
                scrollTrigger: {
                    trigger: galeriEl,
                    start: 'top bottom',
                    end: 'top top',
                    scrub: 1.4,
                    invalidateOnRefresh: true
                }
            });

            window.addEventListener('load', function () {
                ScrollTrigger.refresh();
            });
        }

        var timelinePin = document.getElementById('timelinePin');
        if (timelinePin) {
            var ptlDates = timelinePin.querySelectorAll('[data-ptl-date]');
            var ptlCopies = timelinePin.querySelectorAll('[data-ptl-copy]');
            var ptlMedias = timelinePin.querySelectorAll('[data-ptl-media]');
            var ptlVFill = document.getElementById('timelineVFill');
            var ptlDots = timelinePin.querySelectorAll('[data-vdot]');
            var ptlCount = ptlDates.length;

            if (ptlCount > 1) {
                var mm = gsap.matchMedia();
                mm.add('(min-width: 992px)', function () {
                    ptlDates.forEach(function (el, i) {
                        gsap.set(el, { yPercent: i === 0 ? 0 : 105, opacity: i === 0 ? 1 : 0 });
                    });
                    ptlCopies.forEach(function (el, i) {
                        gsap.set(el, { y: i === 0 ? 0 : 22, opacity: i === 0 ? 1 : 0 });
                    });
                    ptlMedias.forEach(function (el, i) {
                        var img = el.querySelector('img');
                        gsap.set(el, {
                            clipPath: i === 0 ? 'circle(130% at 50% 42%)' : 'circle(0% at 50% 42%)',
                            opacity: i === 0 ? 1 : 0,
                            y: 0
                        });
                        if (img) {
                            gsap.set(img, {
                                scale: i === 0 ? 1.03 : 1.18,
                                filter: i === 0 ? 'saturate(1) brightness(1)' : 'saturate(0.15) brightness(0.88)'
                            });
                        }
                    });
                    if (ptlVFill) gsap.set(ptlVFill, { height: '0%' });

                    var tl = gsap.timeline({
                        scrollTrigger: {
                            trigger: timelinePin,
                            start: 'top top',
                            end: function () {
                                return '+=' + Math.round(window.innerHeight * (ptlCount - 1) * 0.95);
                            },
                            pin: true,
                            scrub: 0.85,
                            anticipatePin: 1,
                            invalidateOnRefresh: true,
                            onUpdate: function (self) {
                                var idx = Math.min(ptlCount - 1, Math.round(self.progress * (ptlCount - 1)));
                                ptlDots.forEach(function (dot, i) {
                                    dot.classList.toggle('is-active', i === idx);
                                    dot.classList.toggle('is-passed', i <= idx);
                                });
                            }
                        }
                    });

                    for (var i = 0; i < ptlCount - 1; i++) {
                        var stepLabel = 'step' + i;
                        tl.addLabel(stepLabel, i);

                        tl.to(ptlDates[i], { yPercent: -105, opacity: 0, duration: 0.65, ease: 'power2.inOut' }, stepLabel);
                        tl.to(ptlDates[i + 1], { yPercent: 0, opacity: 1, duration: 0.65, ease: 'power2.out' }, stepLabel + '+=0.15');

                        tl.to(ptlCopies[i], { y: -18, opacity: 0, duration: 0.45, ease: 'power2.in' }, stepLabel);
                        tl.to(ptlCopies[i + 1], { y: 0, opacity: 1, duration: 0.55, ease: 'power2.out' }, stepLabel + '+=0.22');

                        tl.to(ptlMedias[i], { opacity: 0.35, duration: 0.7, ease: 'power2.inOut' }, stepLabel);
                        tl.to(ptlMedias[i + 1], { clipPath: 'circle(130% at 50% 42%)', opacity: 1, duration: 0.9, ease: 'power3.inOut' }, stepLabel);
                        var nextImg = ptlMedias[i + 1].querySelector('img');
                        if (nextImg) {
                            tl.to(nextImg, { scale: 1.0, filter: 'saturate(1) brightness(1)', duration: 1.0, ease: 'power2.out' }, stepLabel);
                        }

                        if (ptlVFill) {
                            tl.to(ptlVFill, { height: (((i + 1) / (ptlCount - 1)) * 100) + '%', duration: 0.85, ease: 'none' }, stepLabel);
                        }
                    }

                    var ptlBeam = timelinePin.querySelector('.ptl-backdrop-beam');
                    if (ptlBeam) {
                        tl.to(ptlBeam, { rotation: 32, scale: 1.08, duration: Math.max(1, ptlCount - 1), ease: 'none' }, 0);
                    }
                });
            }
        }
    }
})();
</script>
<script>
(function () {
    var section = document.getElementById('galeri');
    if (!section || !window.gsap) return;

    var items = [];
    try { items = JSON.parse(section.getAttribute('data-dok-items') || '[]') || []; } catch (e) {}
    if (!items.length) return;

    var viewport = document.getElementById('dokCarouselViewport');
    var track = document.getElementById('dokCarouselTrack');
    var controlsEl = document.getElementById('dokControls');
    var prevBtn = document.getElementById('dokPrevBtn');
    var nextBtn = document.getElementById('dokNextBtn');
    var dotsEl = document.getElementById('dokDots');
    var lightbox = document.getElementById('dokLightbox');
    var lightboxImg = document.getElementById('dokLightboxImg');
    var lightboxTitle = document.getElementById('dokLightboxTitle');
    var lightboxTag = document.getElementById('dokLightboxTag');
    var lightboxClose = document.getElementById('dokLightboxClose');

    var n = items.length;
    var copies = Math.max(7, Math.ceil(25 / n));
    if (copies % 2 === 0) copies += 1;

    var activeIndex = Math.floor(copies / 2) * n;
    var currentX = 0;
    var isHovered = false;
    var isDragging = false;
    var pointerDown = false;
    var startX = 0;
    var deltaX = 0;
    var clickedCard = null;
    var clickedOpenBtn = null;
    var autoCall = null;

    var esc = function (s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    };

    var metrics = function () {
        var cs = getComputedStyle(section);
        return {
            sideW: parseFloat(cs.getPropertyValue('--dok-side-w')) || 270,
            sideH: parseFloat(cs.getPropertyValue('--dok-side-h')) || 275,
            centerW: parseFloat(cs.getPropertyValue('--dok-center-w')) || 600,
            centerH: parseFloat(cs.getPropertyValue('--dok-center-h')) || 420,
            gap: parseFloat(cs.getPropertyValue('--dok-gap')) || 18,
            viewW: viewport.clientWidth || window.innerWidth
        };
    };

    var targetX = function (idx) {
        var m = metrics();
        return (m.viewW / 2) - (idx * (m.sideW + m.gap) + m.centerW / 2);
    };

    /* Render track items */
    var html = '';
    for (var i = 0; i < copies * n; i++) {
        var it = items[i % n];
        var icon = it.url ? 'proicons:open' : 'material-symbols:open-in-full-rounded';
        html += '<div class="dok-item" data-dok-idx="' + i + '" role="button" tabindex="0">'
            + '<div class="dok-item__media">'
            + '<img src="' + esc(it.src) + '" alt="' + esc(it.alt) + '" draggable="false"/>'
            + '<div class="dok-item__overlay-text">'
            + '<span class="dok-item__tag">' + esc(it.tag) + '</span>'
            + '<span class="dok-item__caption">' + esc(it.caption) + '</span>'
            + '</div>'
            + '<div class="dok-item__hover-detail" aria-hidden="true">'
            + '<span class="dok-item__open-btn" data-dok-open-detail="1" title="Lihat Detail"><iconify-icon icon="' + icon + '"></iconify-icon></span>'
            + '<span class="dok-item__open-label">Lihat Detail</span>'
            + '</div>'
            + '</div></div>';
    }
    track.innerHTML = html;

    if (dotsEl) {
        var dotsHtml = '';
        for (var d = 0; d < n; d++) {
            dotsHtml += '<button type="button" class="dok-dot" data-dok-dot="' + d + '" aria-label="Slide ' + (d + 1) + '"></button>';
        }
        dotsEl.innerHTML = dotsHtml;
        dotsEl.addEventListener('click', function (e) {
            var dot = e.target.closest('[data-dok-dot]');
            if (!dot) return;
            var targetMod = parseInt(dot.getAttribute('data-dok-dot'), 10);
            var curMod = ((activeIndex % n) + n) % n;
            goTo(activeIndex + (targetMod - curMod), false);
            scheduleAuto();
        });
    }

    function goTo(newIdx, instant) {
        var nodes = track.children;
        activeIndex = Math.max(0, Math.min(nodes.length - 1, newIdx));
        currentX = targetX(activeIndex);
        var m = metrics();
        var dur = instant ? 0 : 0.7;

        if (dotsEl) {
            var activeMod = ((activeIndex % n) + n) % n;
            var dotBtns = dotsEl.children;
            for (var di = 0; di < dotBtns.length; di++) {
                dotBtns[di].classList.toggle('is-active', di === activeMod);
            }
        }

        gsap.killTweensOf(track);
        gsap.to(track, {
            x: currentX,
            duration: dur,
            ease: 'power3.out',
            onComplete: function () {
                var minSafe = 2 * n;
                var maxSafe = (copies - 2) * n - 1;
                if (!instant && (activeIndex < minSafe || activeIndex > maxSafe)) {
                    var mid = Math.floor(copies / 2) * n + (((activeIndex % n) + n) % n);
                    goTo(mid, true);
                }
            }
        });

        for (var i = 0; i < nodes.length; i++) {
            var isC = i === activeIndex;
            nodes[i].classList.toggle('is-center', isC);
            nodes[i].classList.toggle('is-far', Math.abs(i - activeIndex) > 2);
            gsap.to(nodes[i].firstElementChild, {
                width: isC ? m.centerW : m.sideW,
                height: isC ? m.centerH : m.sideH,
                duration: dur,
                ease: 'power3.out',
                overwrite: 'auto'
            });
        }
    }

    function openItem(idx) {
        var it = items[((idx % n) + n) % n];
        if (!it) return;
        if (it.url) { window.location.href = it.url; return; }
        lightboxImg.src = it.src || '';
        lightboxTitle.textContent = it.caption || '';
        lightboxTag.textContent = it.tag || '';
        lightbox.classList.add('is-open');
    }

    function scheduleAuto() {
        if (autoCall) autoCall.kill();
        autoCall = gsap.delayedCall(3.2, function () {
            if (!document.hidden && !isHovered && !pointerDown && !lightbox.classList.contains('is-open')) {
                goTo(activeIndex + 1, false);
            }
            scheduleAuto();
        });
    }

    /* Drag & Click */
    track.addEventListener('pointerdown', function (e) {
        if (e.pointerType === 'mouse' && e.button !== 0) return;
        pointerDown = true; isDragging = false; startX = e.clientX; deltaX = 0;
        clickedCard = e.target.closest('.dok-item');
        clickedOpenBtn = e.target.closest('[data-dok-open-detail]');
    });

    window.addEventListener('pointermove', function (e) {
        if (!pointerDown) return;
        deltaX = e.clientX - startX;
        if (!isDragging && Math.abs(deltaX) > 8) {
            isDragging = true;
            track.classList.add('is-dragging');
            gsap.killTweensOf(track);
        }
        if (isDragging) gsap.set(track, { x: currentX + deltaX });
    });

    window.addEventListener('pointerup', function () {
        if (!pointerDown) return;
        pointerDown = false;
        if (isDragging) {
            track.classList.remove('is-dragging');
            var m = metrics();
            var steps = Math.abs(deltaX) > 36 ? Math.round(-deltaX / (m.sideW + m.gap)) || (deltaX < 0 ? 1 : -1) : 0;
            goTo(activeIndex + steps, false);
            isDragging = false;
        } else if (clickedCard) {
            var idx = parseInt(clickedCard.getAttribute('data-dok-idx'), 10);
            if (idx === activeIndex) openItem(idx);
            else { goTo(idx, false); scheduleAuto(); }
        }
        clickedCard = clickedOpenBtn = null;
    });

    /* Tombol Prev & Next */
    if (prevBtn) prevBtn.addEventListener('click', function () { goTo(activeIndex - 1, false); scheduleAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { goTo(activeIndex + 1, false); scheduleAuto(); });

    /* Hover Pause hanya di atas kartu tengah atau kontrol navigasi */
    track.addEventListener('mouseover', function (e) { if (e.target.closest('.dok-item.is-center .dok-item__media')) isHovered = true; });
    track.addEventListener('mouseout', function (e) {
        if (!e.relatedTarget || !e.relatedTarget.closest || !e.relatedTarget.closest('.dok-item.is-center .dok-item__media')) isHovered = false;
    });
    if (controlsEl) {
        controlsEl.addEventListener('mouseenter', function () { isHovered = true; });
        controlsEl.addEventListener('mouseleave', function () { isHovered = false; });
    }

    /* Lightbox & Resize */
    if (lightboxClose) lightboxClose.addEventListener('click', function () { lightbox.classList.remove('is-open'); });
    if (lightbox) lightbox.addEventListener('click', function (e) { if (e.target === lightbox) lightbox.classList.remove('is-open'); });
    window.addEventListener('resize', function () { goTo(activeIndex, true); });

    goTo(activeIndex, true);
    scheduleAuto();
})();

/* ====== Animasi Angka Statistik (Berjalan dari 1 sampai target saat di-scroll) ====== */
(function () {
    var statSection = document.getElementById('statistik');
    if (!statSection) return;

    var cards = statSection.querySelectorAll('[data-stat-card]');
    var counters = statSection.querySelectorAll('[data-stat-counter]');
    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var hasAnimated = false;

    function formatNumber(num, sepMode) {
        var n = Math.round(num);
        if (sepMode === 'dot') {
            return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
        return String(n);
    }

    function runCounters() {
        if (hasAnimated) return;
        hasAnimated = true;

        cards.forEach(function (card, idx) {
            setTimeout(function () {
                card.classList.add('is-counted');
            }, idx * 110);
        });

        if (!prefersReduced && window.gsap) {
            gsap.fromTo(cards,
                { opacity: 0, y: 24 },
                { opacity: 1, y: 0, duration: 0.7, stagger: 0.1, ease: 'power3.out', clearProps: 'transform' }
            );
        }

        counters.forEach(function (el) {
            var target = parseInt(el.getAttribute('data-stat-counter'), 10) || 0;
            var sepMode = el.getAttribute('data-stat-sep') || 'none';

            if (prefersReduced || target <= 1) {
                el.textContent = formatNumber(target, sepMode);
                return;
            }

            var startVal = 1;
            var durationMs = target >= 500 ? 1850 : (target >= 50 ? 1500 : 1100);
            var startTime = null;

            el.textContent = formatNumber(startVal, sepMode);

            function step(timestamp) {
                if (!startTime) startTime = timestamp;
                var progress = Math.min((timestamp - startTime) / durationMs, 1);
                /* Easing easeOutExpo agar cepat di awal dan mulus melambat menjelang angka akhir */
                var eased = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
                var current = startVal + (target - startVal) * eased;

                el.textContent = formatNumber(current, sepMode);

                if (progress < 1) {
                    window.requestAnimationFrame(step);
                } else {
                    el.textContent = formatNumber(target, sepMode);
                }
            }

            window.requestAnimationFrame(step);
        });
    }

    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    runCounters();
                    io.disconnect();
                }
            });
        }, { threshold: 0.25 });
        io.observe(statSection);
    } else {
        runCounters();
    }
})();

/* ====== Sponsor Expanding Accordion: Autoplay + Pause-on-Hover ====== */
(function () {
    var track = document.getElementById('sponsorAccordion');
    if (!track) return;

    var items = Array.prototype.slice.call(track.querySelectorAll('.sp-acc-item'));
    var count = items.length;
    if (!count) return;

    var activeIdx = 0;
    var timer = null;
    var isPaused = false;
    var isInView = true;
    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function setActive(idx) {
        activeIdx = (idx + count) % count;
        items.forEach(function (item, i) {
            item.classList.toggle('is-active', i === activeIdx);
        });
    }

    function stopAutoplay() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    function startAutoplay() {
        stopAutoplay();
        if (prefersReduced || isPaused || !isInView) return;
        timer = setInterval(function () {
            setActive(activeIdx + 1);
        }, 3600);
    }

    items.forEach(function (item, idx) {
        item.addEventListener('pointerenter', function (e) {
            if (e.pointerType === 'touch') return;
            setActive(idx);
        });

        item.addEventListener('click', function () {
            setActive(idx);
        });

        item.addEventListener('focus', function () {
            setActive(idx);
        });
    });

    track.addEventListener('pointerenter', function (e) {
        if (e.pointerType === 'touch') return;
        isPaused = true;
        track.classList.add('is-paused');
        stopAutoplay();
    });

    track.addEventListener('pointerleave', function (e) {
        if (e.pointerType === 'touch') return;
        isPaused = false;
        track.classList.remove('is-paused');
        startAutoplay();
    });

    track.addEventListener('focusin', function () {
        isPaused = true;
        track.classList.add('is-paused');
        stopAutoplay();
    });

    track.addEventListener('focusout', function (e) {
        if (!e.relatedTarget || !track.contains(e.relatedTarget)) {
            isPaused = false;
            track.classList.remove('is-paused');
            startAutoplay();
        }
    });

    if ('IntersectionObserver' in window) {
        var obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                isInView = entry.isIntersecting;
                if (isInView) {
                    startAutoplay();
                } else {
                    stopAutoplay();
                }
            });
        }, { threshold: 0.2 });
        obs.observe(track);
    } else {
        startAutoplay();
    }
})();

// Kisah Penerima Manfaat (Arched Wall -> Spotlight Detail)
(function () {
    const stage = document.getElementById('programTestimoniStage');
    if (!stage) return;

    const tiles = Array.from(stage.querySelectorAll('.ptesti-tile'));
    const thumbs = Array.from(stage.querySelectorAll('.ptesti-thumb'));
    const detailEl = document.getElementById('ptestiDetail');
    const wallEl = document.getElementById('ptestiWall');
    const backBtn = document.getElementById('ptestiBackBtn');
    const prevBtn = document.getElementById('ptestiPrevBtn');
    const nextBtn = document.getElementById('ptestiNextBtn');

    const progEl = document.getElementById('ptestiDetailProg');
    const quoteEl = document.getElementById('ptestiDetailQuote');
    const nameEl = document.getElementById('ptestiDetailName');
    const roleEl = document.getElementById('ptestiDetailRole');
    const photoEl = document.getElementById('ptestiDetailPhoto');
    const linkEl = document.getElementById('ptestiDetailLink');

    if (!tiles.length || !detailEl) return;

    const items = tiles.map((btn) => ({
        program: btn.getAttribute('data-program') || '',
        quote: btn.getAttribute('data-quote') || '',
        name: btn.getAttribute('data-name') || '',
        role: btn.getAttribute('data-role') || '',
        photo: btn.getAttribute('data-photo') || '',
        url: btn.getAttribute('data-url') || '#'
    }));

    let currentIdx = 0;
    let switchTimer = null;

    function renderDetail(idx, animateSwitch) {
        currentIdx = (idx + items.length) % items.length;
        const item = items[currentIdx];

        const applyData = () => {
            if (progEl) progEl.textContent = item.program;
            if (quoteEl) quoteEl.innerHTML = '&ldquo;' + item.quote + '&rdquo;';
            if (nameEl) nameEl.textContent = item.name;
            if (roleEl) roleEl.textContent = item.role;
            if (photoEl) {
                photoEl.src = item.photo;
                photoEl.alt = item.name;
            }
            if (linkEl) linkEl.href = item.url;
        };

        thumbs.forEach((btn, i) => btn.classList.toggle('is-active', i === currentIdx));

        if (animateSwitch) {
            clearTimeout(switchTimer);
            detailEl.classList.add('is-switching');
            switchTimer = setTimeout(() => {
                applyData();
                detailEl.classList.remove('is-switching');
            }, 170);
        } else {
            applyData();
        }
    }

    function openDetail(idx) {
        const wasOpen = stage.classList.contains('is-detail-open');
        renderDetail(idx, wasOpen);
        stage.classList.add('is-detail-open');
        detailEl.setAttribute('aria-hidden', 'false');
        if (wallEl) wallEl.setAttribute('aria-hidden', 'true');
        stage.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function closeDetail() {
        stage.classList.remove('is-detail-open');
        detailEl.setAttribute('aria-hidden', 'true');
        if (wallEl) wallEl.setAttribute('aria-hidden', 'false');
    }

    tiles.forEach((btn, idx) => {
        btn.addEventListener('click', () => openDetail(idx));
    });

    thumbs.forEach((btn, idx) => {
        btn.addEventListener('click', () => renderDetail(idx, true));
    });

    if (backBtn) {
        backBtn.addEventListener('click', closeDetail);
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => renderDetail(currentIdx - 1, true));
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', () => renderDetail(currentIdx + 1, true));
    }

    document.addEventListener('keydown', (e) => {
        if (!stage.classList.contains('is-detail-open')) return;
        if (e.key === 'Escape') {
            closeDetail();
        } else if (e.key === 'ArrowRight') {
            renderDetail(currentIdx + 1, true);
        } else if (e.key === 'ArrowLeft') {
            renderDetail(currentIdx - 1, true);
        }
    });
})();
</script>
@endpush
