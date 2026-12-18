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

    /* Navigasi Pill Kanan-Atas Referensi: (<-) 1 dari 5 (->) */
    .dok-pill-nav-wrap {
        display: flex;
        justify-content: center;
        margin-top: 24px;
        padding: 0 16px;
    }

    .dok-pill-nav {
        display: inline-flex;
        align-items: center;
        gap: 16px;
        padding: 5px;
        border-radius: 999px;
        background: #f2f5f3;
        border: 1px solid #e3ebe6;
    }

    .dok-pill-nav__btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    .dok-pill-nav__btn--prev {
        background: #ffffff;
        color: #111827;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }

    .dok-pill-nav__btn--prev:hover,
    .dok-pill-nav__btn--prev:focus-visible {
        background: #e8f5ee;
        color: #00875A;
        transform: translateY(-1px);
        outline: none;
    }

    .dok-pill-nav__btn--next {
        background: #00875A;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(0, 135, 90, 0.28);
    }

    .dok-pill-nav__btn--next:hover,
    .dok-pill-nav__btn--next:focus-visible {
        background: #066e49;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(0, 135, 90, 0.36);
        outline: none;
    }

    .dok-pill-nav__btn svg {
        width: 16px;
        height: 16px;
        display: block;
    }

    .dok-pill-nav__count {
        font-family: 'Manrope', sans-serif;
        font-size: 13px;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        color: #374151;
        padding: 0 4px;
        user-select: none;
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
        border-radius: 20px;
        overflow: hidden;
        cursor: grab;
        text-decoration: none !important;
        color: inherit !important;
        -webkit-tap-highlight-color: transparent;
    }

    .dok-item.is-center {
        border-radius: 24px;
        cursor: pointer;
    }

    .dok-item__media {
        position: relative;
        width: var(--dok-side-w);
        height: var(--dok-side-h);
        border-radius: 20px;
        overflow: hidden;
        background: #dcd7cf;
        transition: filter 0.55s ease, opacity 0.55s ease, border-radius 0.45s ease;
    }

    .dok-item:not(.is-center) .dok-item__media {
        filter: blur(5px) brightness(0.58) saturate(0.85);
        opacity: 0.95;
    }

    .dok-item.is-center .dok-item__media {
        width: var(--dok-center-w);
        height: var(--dok-center-h);
        border-radius: 24px;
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
        border-radius: inherit;
        background: linear-gradient(to top, rgba(10, 28, 20, 0.82) 0%, rgba(10, 28, 20, 0.30) 42%, transparent 74%);
        pointer-events: none;
        transition: opacity 0.32s ease;
    }

    .dok-item__media img,
    .dok-grid-card__media img {
        width: 100%;
        height: 100%;
        border-radius: inherit;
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
        border-radius: 18px;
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
        padding: 88px 0 92px;
        background: linear-gradient(180deg, #ffffff 0%, #f4f9f6 52%, #ffffff 100%);
        overflow: hidden;
    }

    .stat-showcase__container {
        max-width: 1140px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .stat-showcase__header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 28px;
        margin-bottom: 44px;
    }

    .stat-showcase__header-left {
        max-width: 560px;
    }

    .stat-showcase__title {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(28px, 3.2vw, 38px);
        font-weight: 800;
        line-height: 1.18;
        letter-spacing: -0.025em;
        color: #0e2c1f;
    }

    .stat-showcase__subtitle {
        margin: 0;
        max-width: 400px;
        font-family: 'Manrope', sans-serif;
        font-size: 14.5px;
        line-height: 1.68;
        color: #5a6b63;
    }

    .stat-showcase__grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        min-height: 168px;
        background: #ffffff;
        border: 1px solid rgba(14, 60, 41, 0.09);
        border-radius: 22px;
        padding: 30px 26px 28px;
        box-shadow:
            0 14px 36px -16px rgba(10, 48, 32, 0.09),
            0 2px 6px rgba(10, 48, 32, 0.03);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        transition:
            transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1),
            border-color 0.35s ease;
    }

    .stat-card:hover {
        transform: translateY(-6px);
        border-color: rgba(13, 122, 78, 0.28);
        box-shadow:
            0 24px 48px -18px rgba(10, 58, 38, 0.16),
            0 4px 12px rgba(10, 58, 38, 0.05);
    }

    /* Watermark Icon di Kanan Bawah (gaya sama dengan Jelajahi Kategori KabarLAZ) */
    .stat-card__bg-icon {
        position: absolute;
        right: -12px;
        bottom: -18px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00875A;
        font-size: 136px;
        line-height: 1;
        opacity: 0.10;
        pointer-events: none;
        z-index: 1;
        transform: rotate(-20deg);
        transition: all 0.35s ease;
    }

    .stat-card__bg-icon iconify-icon,
    .stat-card__bg-icon svg {
        display: block;
        width: 1em;
        height: 1em;
    }

    .stat-card__bg-icon img {
        width: 110px;
        height: 110px;
        object-fit: contain;
    }

    .stat-card:hover .stat-card__bg-icon {
        opacity: 0.18;
        transform: rotate(-6deg) scale(1.18);
    }

    .stat-card__body {
        position: relative;
        z-index: 2;
    }

    .stat-card__value {
        display: flex;
        align-items: baseline;
        gap: 2px;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(34px, 3.4vw, 44px);
        font-weight: 800;
        line-height: 1.08;
        letter-spacing: -0.03em;
        color: #0b2b1e;
        font-variant-numeric: tabular-nums;
    }

    .stat-card__suffix {
        color: #fd7f4b;
        font-weight: 800;
    }

    .stat-card__infinity-svg {
        width: 48px;
        height: 26px;
        stroke: #0b2b1e;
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
        margin-top: 5px;
        font-family: 'Manrope', sans-serif;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #4f6259;
        line-height: 1.45;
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

    /* ================= Kisah Penerima Manfaat (Expanding Focus Row) ================= */
    .ptesti-section {
        position: relative;
        z-index: 20;
        background: #ffffff;
        padding: 92px 24px 88px;
        overflow: hidden;
    }

    .ptesti-wrap {
        max-width: 1120px;
        margin: 0 auto;
        text-align: center;
    }

    .ptesti-head {
        text-align: center;
        max-width: 720px;
        margin: 0 auto 48px;
        padding: 0 24px;
    }

    .ptesti-title {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(28px, 3.2vw, 40px);
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -0.025em;
        color: #0b2b1e;
    }

    .ptesti-title__accent {
        font-family: 'Handflair', Georgia, serif;
        font-style: italic;
        font-weight: 500;
        font-size: clamp(58px, 6.2vw, 80px);
        line-height: 0.9;
        margin-left: -14px;
        color: #fd7f4b;
        display: inline-block;
    }

    .ptesti-row {
        display: flex;
        align-items: stretch;
        gap: 18px;
        width: 100%;
    }

    .ptesti-item {
        flex: 1 1 0%;
        min-width: 0;
        display: flex;
        flex-direction: column;
        text-align: left;
        cursor: pointer;
        outline: none;
        filter: blur(4px);
        opacity: 0.72;
        transition:
            flex-grow 0.62s cubic-bezier(0.22, 1, 0.36, 1),
            filter 0.48s ease,
            opacity 0.45s ease;
    }

    .ptesti-item.is-active {
        flex-grow: 2.55;
        filter: blur(0);
        opacity: 1;
    }

    .ptesti-media {
        position: relative;
        width: 100%;
        height: 360px;
        border-radius: 16px;
        overflow: hidden;
        background: #0b2419;
    }

    .ptesti-media::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(
            180deg,
            rgba(6, 20, 14, 0) 45%,
            rgba(6, 20, 14, 0.45) 74%,
            rgba(6, 20, 14, 0.85) 100%
        );
        pointer-events: none;
    }

    .ptesti-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
        transform: scale(1.06);
        transition: transform 0.62s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .ptesti-item.is-active .ptesti-photo {
        transform: scale(1);
    }

    .ptesti-photo-caption {
        position: absolute;
        left: 18px;
        right: 18px;
        bottom: 16px;
        z-index: 2;
    }

    .ptesti-name-on-photo {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: 16px;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.25;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.45);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ptesti-role {
        margin: 3px 0 0;
        font-family: 'Manrope', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.82);
        text-shadow: 0 1px 8px rgba(0, 0, 0, 0.45);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ptesti-meta {
        padding: 14px 2px 0;
        overflow: hidden;
    }

    .ptesti-quote {
        margin: 0;
        min-width: 260px;
        font-family: 'Manrope', sans-serif;
        font-size: 13.5px;
        font-weight: 500;
        line-height: 1.58;
        color: #46574f;
        transition: color 0.3s ease;
    }

    .ptesti-item.is-active .ptesti-quote {
        color: #1c2b24;
    }

    @media (max-width: 767px) {
        .ptesti-section {
            padding: 68px 18px 64px;
        }

        .ptesti-row {
            flex-direction: column;
            gap: 24px;
        }

        .ptesti-item,
        .ptesti-item.is-active {
            flex: none;
            width: 100%;
            filter: none;
            opacity: 1;
        }

        .ptesti-media {
            height: 300px;
        }

        .ptesti-media::after {
            opacity: 1;
        }

        .ptesti-photo {
            filter: none;
            transform: none;
        }

        .ptesti-quote {
            min-width: 0;
            opacity: 1;
            transform: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .ptesti-item,
        .ptesti-photo,
        .ptesti-quote {
            transition: none !important;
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

    /* ================= CTA Kolaborasi (Full-Bleed Banner) ================= */
    .program-cta-section {
        position: relative;
        z-index: 20;
        min-height: 500px;
        display: flex;
        align-items: center;
        padding: 120px 24px;
        background-color: #062115;
        background-size: cover;
        background-position: center;
        overflow: hidden;
        font-family: 'Manrope', sans-serif;
    }

    .program-cta-section::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 1;
        background: linear-gradient(
            95deg,
            rgba(4, 24, 15, 0.86) 0%,
            rgba(4, 24, 15, 0.72) 55%,
            rgba(4, 24, 15, 0.62) 100%
        );
    }

    .program-cta-inner {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1140px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
        align-items: center;
        gap: 48px;
    }

    .program-cta__headline {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(32px, 4vw, 50px);
        font-weight: 700;
        line-height: 1.24;
        letter-spacing: -0.025em;
        color: #ffffff;
    }

    .program-cta__line {
        display: block;
        opacity: 0;
        transform: translateY(18px);
        transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .program-cta__line:nth-child(2) {
        transition-delay: 0.14s;
    }

    .program-cta__headline.is-visible .program-cta__line {
        opacity: 1;
        transform: translateY(0);
    }

    .program-cta__accent-wrap {
        position: relative;
        display: inline-block;
        padding-bottom: 6px;
    }

    @font-face {
        font-family: 'TanFont';
        src: url('{{ asset('website/assets/fonts/tan.otf') }}') format('opentype');
    }

    .program-cta__accent-text {
        position: relative;
        z-index: 1;
        font-family: 'TanFont', serif;
        font-style: italic;
        font-weight: 300;
        font-size: 56px;
        color: #fd7f4b;
        text-shadow: 0 4px 20px rgba(16, 185, 129, 0.35);
    }

    .program-cta__underline {
        position: absolute;
        left: 0;
        bottom: -5px;
        width: 100%;
        height: 15px;
        pointer-events: none;
        overflow: visible;
        filter: drop-shadow(0 4px 10px rgba(255, 255, 255, 0.45));
        transition: filter 0.3s ease;
    }

    .program-cta__underline path {
        stroke-dasharray: 280;
        stroke-dashoffset: 280;
        transition: stroke-dashoffset 0.95s cubic-bezier(0.22, 1, 0.36, 1) 0.32s;
    }

    .program-cta__headline.is-visible .program-cta__underline path {
        stroke-dashoffset: 0;
    }

    .program-cta__headline:hover .program-cta__underline {
        filter: drop-shadow(0 4px 16px rgba(52, 211, 153, 0.75));
    }

    .program-cta__action {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        text-align: right;
        gap: 18px;
    }

    .program-cta__subcopy {
        margin: 0;
        max-width: 400px;
        font-family: 'Manrope', sans-serif;
        font-size: 14.5px;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.86);
    }

    .program-cta__btn-group {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
    }

    .program-cta__btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 50px;
        padding: 9px 22px;
        background: #00875A;
        color: #ffffff !important;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.01em;
        text-decoration: none !important;
        text-align: left;
        border: none;
        border-radius: 999px;
        cursor: pointer;
        box-shadow: 0 14px 28px -10px rgba(0, 135, 90, 0.55);
        transition: background 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease;
    }

    .program-cta__btn:hover {
        background: #079b69;
        transform: translateY(-2px);
        box-shadow: 0 18px 34px -10px rgba(0, 135, 90, 0.65);
    }

    .program-cta__btn--secondary {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.34);
        backdrop-filter: blur(8px);
        box-shadow: 0 10px 24px -12px rgba(0, 0, 0, 0.45);
    }

    .program-cta__btn--secondary:hover {
        background: rgba(255, 255, 255, 0.18);
        border-color: rgba(110, 231, 183, 0.75);
        box-shadow: 0 14px 28px -12px rgba(0, 0, 0, 0.55);
    }

    .program-cta__btn-icon {
        width: 18px;
        height: 18px;
        font-size: 18px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .program-cta__btn--secondary .program-cta__btn-icon {
        color: #6ee7b7;
    }

    .program-cta__btn-meta {
        display: flex;
        flex-direction: column;
        line-height: 1.22;
    }

    .program-cta__btn-kicker {
        font-size: 11px;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.82);
    }

    .program-cta__btn-label {
        font-size: 13.5px;
        font-weight: 700;
        color: #ffffff;
        margin-top: 1px;
    }

    .program-cta__contacts {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: 10px 20px;
        margin-top: 2px;
    }

    .program-cta__contact-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-family: 'Manrope', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.82) !important;
        text-decoration: none !important;
        transition: color 0.2s ease;
    }

    .program-cta__contact-link:hover {
        color: #6ee7b7 !important;
    }

    .program-cta__contact-link .ikon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: auto;
        height: auto;
        font-size: 15px;
        line-height: 1;
        color: #6ee7b7;
        flex-shrink: 0;
    }

    @media (max-width: 767px) {
        .program-cta-section {
            min-height: 0;
            padding: 64px 20px;
        }

        .program-cta-inner {
            grid-template-columns: 1fr;
            gap: 24px;
        }

        .program-cta__action {
            align-items: flex-start;
            text-align: left;
        }

        .program-cta__btn-group {
            justify-content: flex-start;
        }

        .program-cta__contacts {
            justify-content: flex-start;
        }

        .program-cta__subcopy {
            max-width: 100%;
        }
    }
    /* ================= FAQ (Interactive Folder + Sliding Paper) ================= */
    .faq-folder-section {
        position: relative;
        z-index: 10;
        background: white;
        padding: 80px 24px 92px;
    }

    .faq-folder-frame {
        max-width: 1120px;
        margin: 0 auto;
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
            padding: 68px 0 72px;
        }

        .stat-showcase__header {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 32px;
        }

        .stat-showcase__subtitle {
            max-width: 540px;
        }

        .stat-showcase__grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
    }

    @media (max-width: 575px) {
        .stat-showcase__container {
            padding: 0 18px;
        }

        .stat-showcase__grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .stat-card {
            padding: 24px 22px;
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

        @if(count($dokItems) > 1)
            <div class="dok-pill-nav-wrap">
                <div class="dok-pill-nav">
                    <button type="button" class="dok-pill-nav__btn dok-pill-nav__btn--prev" id="dokPrevBtn" aria-label="Geser ke kiri">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 12H5"/><path d="m12 19-7-7 7-7"/>
                        </svg>
                    </button>

                    <span class="dok-pill-nav__count" id="dokPillCount">1 dari {{ count($dokItems) }}</span>

                    <button type="button" class="dok-pill-nav__btn dok-pill-nav__btn--next" id="dokNextBtn" aria-label="Geser ke kanan">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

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
@php
    $statSvgMap = [
        'hand-heart' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M11 14h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16"/><path d="m7 20 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a2 2 0 0 0-2.75-2.91l-4.2 3.9"/><path d="m2 15 6 6"/><path d="M19.5 8.5c.7-.7 1.5-1.6 1.5-2.7A2.73 2.73 0 0 0 16 4a2.78 2.78 0 0 0-5 1.8c0 1.2.8 2 1.5 2.8L16 12Z"/></svg>',
        'mosque'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c-2.8 2.2-5 4.6-5 7.5h10C17 7.6 14.8 5.2 12 3Z"/><path d="M12 2v1"/><path d="M5 10.5h14v9.5H5z"/><path d="M10 20v-4a2 2 0 0 1 4 0v4"/><path d="M3 20h18"/><path d="M3 13.5v6.5"/><path d="M21 13.5v6.5"/><path d="M3 11.5v.01"/><path d="M21 11.5v.01"/></svg>',
        'gift'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/></svg>',
        'sprout'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/></svg>',
        'heart'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>',
        'book'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
        'coins'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="8" r="6"/><path d="M18.09 10.37A6 6 0 1 1 10.34 18"/><path d="M7 6h1v4"/><path d="m16.71 13.88.7.71-2.82 2.82"/></svg>',
        'users'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'sparkles'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>',
        'infinity'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M12 12c-2-2.67-4-4-6-4a4 4 0 1 0 0 8c2 0 4-1.33 6-4Zm0 0c2 2.67 4 4 6 4a4 4 0 0 0 0-8c-2 0-4 1.33-6 4Z"/></svg>',
    ];
@endphp
<section class="stat-showcase" id="statistik">
    <div class="stat-showcase__container">
        <div class="stat-showcase__header">
            <div class="stat-showcase__header-left">
                <h2 class="stat-showcase__title">Statistik Program {{ $pilar['title'] }}</h2>
            </div>
            <p class="stat-showcase__subtitle">
                Jejak kebermanfaatan yang dikelola secara amanah dan berkelanjutan bersama para wakif serta donatur.
            </p>
        </div>

        <div class="stat-showcase__grid">
            @foreach($statistik as $idx => $stat)
                @php
                    $iconVal       = trim($stat->icon ?? '');
                    $isImageIcon   = $iconVal !== '' && strpos($iconVal, '/') !== false;
                    $isHtmlIcon    = strpos($iconVal, '<') !== false;
                    $isIconifyIcon = $iconVal !== '' && strpos($iconVal, ':') !== false && !$isHtmlIcon;

                    $resolvedKey = $emojiToKey[$iconVal] ?? null;
                    if (!$resolvedKey) {
                        $lblLower = strtolower($stat->label_judul ?? '');
                        if (strpos($lblLower, 'wakif') !== false || strpos($lblLower, 'donatur') !== false) {
                            $resolvedKey = 'hand-heart';
                        } elseif (strpos($lblLower, 'program') !== false || strpos($lblLower, 'masjid') !== false) {
                            $resolvedKey = 'mosque';
                        } elseif (strpos($lblLower, 'salur') !== false || strpos($lblLower, 'paket') !== false || strpos($lblLower, 'sembako') !== false) {
                            $resolvedKey = 'gift';
                        } elseif (strpos($lblLower, 'pahala') !== false || strpos($lblLower, 'lanjut') !== false) {
                            $resolvedKey = 'sprout';
                        } elseif (strpos($lblLower, 'yatim') !== false || strpos($lblLower, 'penerima') !== false) {
                            $resolvedKey = 'users';
                        } elseif (strpos($lblLower, 'beasiswa') !== false || strpos($lblLower, 'pendidikan') !== false) {
                            $resolvedKey = 'book';
                        } else {
                            $fallbackOrder = ['hand-heart', 'mosque', 'gift', 'sprout'];
                            $resolvedKey = $fallbackOrder[$idx % count($fallbackOrder)];
                        }
                    }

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
                    <div class="stat-card__bg-icon" aria-hidden="true">
                        @if($isImageIcon)
                            <img src="{{ asset($iconVal) }}" alt="{{ $stat->label_judul }}"/>
                        @elseif($isIconifyIcon)
                            <iconify-icon icon="{{ $iconVal }}"></iconify-icon>
                        @elseif($isHtmlIcon)
                            {!! $iconVal !!}
                        @else
                            {!! $statSvgMap[$resolvedKey] !!}
                        @endif
                    </div>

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

@include('website.partials.program-stack-gallery', [
    'dokItems'     => $dokItems ?? [],
    'programTitle' => $pilar['title'] ?? 'Program',
    'galleryTitle' => 'Galeri Program ' . ($pilar['title'] ?? ''),
])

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
            ['metric' => '1.200+', 'unit' => 'PELAJAR & SANTRI', 'title' => 'Beasiswa & Perlengkapan Sekolah', 'desc' => 'Beasiswa pendidikan dan perlengkapan sekolah telah tersalurkan ke puluhan madrasah serta sekolah mitra di Bandung Raya dan sekitarnya.'],
            ['metric' => '45+',    'unit' => 'MAJELIS & TPQ',    'title' => 'Pembinaan Literasi Qurani', 'desc' => 'Ratusan mushaf Al-Qur\'an baru dan pembinaan literasi Qurani berjalan rutin bersama guru ngaji serta relawan pengajar.'],
            ['metric' => '300+',   'unit' => 'GURU NGAJI',       'title' => 'Apresiasi Pendidik Pelosok', 'desc' => 'Dukungan santunan dan paket sembako rutin menguatkan semangat para pengajar Al-Qur\'an di wilayah terpencil.'],
            ['metric' => 'NYATA',  'unit' => 'BERKELANJUTAN',    'title' => 'Generasi Unggul & Berkarakter', 'desc' => 'Peningkatan prestasi belajar serta kemandirian santri binaan menjadi bukti nyata dampak keberlanjutan Program Budaya.'],
        ],
        'cinta' => [
            ['metric' => '3.500+', 'unit' => 'PAKET PANGAN',     'title' => 'Keluarga Prasejahtera Terbantu', 'desc' => 'Keluarga prasejahtera, lansia, dan janda dhuafa di berbagai titik prioritas telah menerima dukungan pangan pokok secara langsung.'],
            ['metric' => '1.800+', 'unit' => 'WARGA TERLAYANI',  'title' => 'Layanan Kesehatan & Gizi Gratis', 'desc' => 'Pemeriksaan medis, konsultasi dokter, dan pemenuhan gizi anak berhasil menjangkau warga rentan di desa binaan.'],
            ['metric' => '18',     'unit' => 'TITIK BENCANA',    'title' => 'Aksi Cepat Tanggap Bencana', 'desc' => 'Tim relawan sigap menyalurkan logistik darurat dan dapur umum bagi penyintas bencana di Jawa Barat dan sekitarnya.'],
            ['metric' => 'LUAS',   'unit' => 'HINGGA PELOSOK',   'title' => 'Kepedulian yang Menguatkan', 'desc' => 'Jejaring kebaikan Cinta terus menghadirkan senyum harapan bagi anak yatim dan masyarakat yang membutuhkan.'],
        ],
        'senyum' => [
            ['metric' => '250+',   'unit' => 'USAHA MIKRO',      'title' => 'Pelaku Usaha Dhuafa Terbina', 'desc' => 'Pedagang kecil dan pengrajin dhuafa telah mendapatkan pendampingan awal serta pemetaan penguatan usaha keluarga.'],
            ['metric' => '85%',    'unit' => 'TERAMPIL KELOLA',  'title' => 'Manajemen Keuangan Tertata', 'desc' => 'Pelatihan manajemen keuangan dan pemasaran membuat usaha mitra lebih tertata dan siap berkembang.'],
            ['metric' => '180+',   'unit' => 'MODAL PRODUKTIF',  'title' => 'Kapasitas Usaha Meningkat', 'desc' => 'Kapasitas produksi dan omzet harian keluarga binaan meningkat signifikan setelah menerima dukungan sarana usaha.'],
            ['metric' => 'MANDIRI','unit' => 'MENUJU MUZAKKI',   'title' => 'Kemandirian Ekonomi Keluarga', 'desc' => 'Semakin banyak keluarga binaan yang mandiri secara ekonomi dan mulai ikut berbagi manfaat bagi sesama.'],
        ],
        'default' => [
            ['metric' => 'TEPAT',  'unit' => 'SASARAN',          'title' => 'Pemetaan Wilayah & Penerima Manfaat', 'desc' => 'Ratusan titik prioritas berhasil terdata agar setiap amanah donatur tersalurkan tepat sasaran.'],
            ['metric' => 'RIBUAN', 'unit' => 'TERJANGKAU',       'title' => 'Penyaluran Manfaat Langsung', 'desc' => 'Implementasi program di lapangan menghadirkan bantuan nyata bagi masyarakat dhuafa di berbagai daerah.'],
            ['metric' => 'TUMBUH', 'unit' => 'BERKELANJUTAN',    'title' => 'Penguatan Komunitas Lokal', 'desc' => 'Pendampingan berkala bersama mitra lokal menjaga manfaat program tetap tumbuh dalam jangka panjang.'],
            ['metric' => 'AMANAH', 'unit' => 'TRANSPARAN',       'title' => 'Dampak Nyata & Terukur', 'desc' => 'Capaian program terdokumentasi rapi sebagai wujud akuntabilitas kepada seluruh sahabat kebaikan.'],
        ],
    ];
    $timelineItems = [];
    if (!empty($timelines) && $timelines->count()) {
        $timelineItems = $timelines->map(function ($t) {
            return [
                'metric'    => $t->metric,
                'unit'      => $t->unit,
                'title'     => $t->title,
                'desc'      => $t->desc,
                'photo_url' => ($t->photo_url && file_exists(public_path($t->photo_url))) ? asset($t->photo_url) : null,
            ];
        })->all();
    } else {
        $timelineItems = $timelineDummyMap[$timelineSlug] ?? $timelineDummyMap['default'];
    }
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
        $timelineItems[$tIdx]['img'] = !empty($tVal['photo_url']) ? $tVal['photo_url'] : $timelineRealPhotos[$tIdx % count($timelineRealPhotos)];
    }
    $timelineTotal = count($timelineItems);
@endphp
<section class="program-timeline-section" id="timeline">
    <div class="ptl-pin" id="timelinePin">
        <div class="ptl-container">
            <div class="ptl-topbar">
                <p class="ptl-eyebrow">Jejak Dampak Program {{ $pilar['title'] }}</p>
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
                                <span class="ptl-date-big">{{ $tItem['metric'] }}</span>
                                <span class="ptl-date-year">{{ $tItem['unit'] }}</span>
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
            <p class="ptl-eyebrow">Jejak Dampak Program {{ $pilar['title'] }}</p>
        </div>
        <div class="ptl-mobile-list">
            @foreach($timelineItems as $tItem)
                <article class="ptl-mobile-card">
                    <span class="ptl-mobile-dot" aria-hidden="true"></span>
                    <div class="ptl-mobile-date">
                        <span class="ptl-date-big">{{ $tItem['metric'] }}</span>
                        <span class="ptl-date-year">{{ $tItem['unit'] }}</span>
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

<!-- ====== Kisah Penerima Manfaat (Expanding Focus Row) ====== -->
@if(!empty($testimoniList))
@php
    $tCount = count($testimoniList);
    $defaultActive = min(1, $tCount - 1);
@endphp
<section class="ptesti-section" id="testimoni">
    <div class="ptesti-wrap">
        <div class="ptesti-head">
            <h2 class="ptesti-title">
                Kisah Penerima <span class="ptesti-title__accent">Manfaat</span>
            </h2>
        </div>

        <div class="ptesti-row" id="programTestimoniRow">
            @foreach($testimoniList as $tIdx => $tItem)
                <article class="ptesti-item {{ $tIdx === $defaultActive ? 'is-active' : '' }}"
                         data-idx="{{ $tIdx }}"
                         tabindex="0"
                         role="button"
                         aria-label="Lihat kisah {{ $tItem['name'] }}">
                    <div class="ptesti-media">
                        <img class="ptesti-photo"
                             src="{{ asset($tItem['photo']) }}"
                             alt="{{ $tItem['name'] }}"
                             loading="lazy"
                             draggable="false"/>
                        <div class="ptesti-photo-caption">
                            <p class="ptesti-name-on-photo">{{ $tItem['name'] }}</p>
                            <p class="ptesti-role">{{ $tItem['role'] }}</p>
                        </div>
                    </div>
                    <div class="ptesti-meta">
                        <p class="ptesti-quote">&ldquo;{{ $tItem['quote'] }}&rdquo;</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ====== Sponsor Aktivitas (5-Card Fanned Spotlight) ====== -->
@php
    if (!empty($sponsors) && $sponsors->count()) {
        $sponsorItems = $sponsors->map(function ($sp) {
            return [
                'name'  => $sp->name,
                'badge' => $sp->badge ?: 'MITRA PROGRAM',
                'sub'   => $sp->sub ?: '',
                'logo'  => ($sp->logo_url && file_exists(public_path($sp->logo_url)))
                    ? asset($sp->logo_url)
                    : asset('images/payment/bsi.png'),
            ];
        })->all();
    } else {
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
    }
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

<!-- ====== CTA Kolaborasi ====== -->
@php
    $ctaContact = App\Helper::displayContact();
    $ctaTelp = trim((string) ($ctaContact['inst_telp'] ?? '')) ?: '(022) 8730 4000';
    $ctaEmail = trim((string) ($ctaContact['inst_email'] ?? ''));
    $ctaTelHref = 'tel:' . preg_replace('/\s+/', '', $ctaTelp);
    $ctaIgHandle = '@grahadhuafaorg';
    $ctaIgUrl = 'https://instagram.com/grahadhuafaorg';
    $ctaTitleVal = trim((string) ($pilar['title'] ?? 'Program'));
    $ctaPicName = 'PJ ' . $ctaTitleVal;
    $ctaPicPhone = '0812-3456-7890';
    $picWaDigits = preg_replace('/\D+/', '', $ctaPicPhone);
    if (substr($picWaDigits, 0, 1) === '0') {
        $picWaDigits = '62' . substr($picWaDigits, 1);
    }
    $picWaText = rawurlencode('Halo ' . $ctaPicName . ', saya ingin bertanya terkait Program ' . $ctaTitleVal . ' Graha Dhuafa Indonesia.');
    $ctaPicWaUrl = $picWaDigits ? ('https://wa.me/' . $picWaDigits . '?text=' . $picWaText) : '#';
    $ctaMailUrl = $ctaEmail ? ('mailto:' . $ctaEmail . '?subject=' . rawurlencode('Kolaborasi Program ' . $ctaTitleVal)) : '#';
    $ctaBgUrl = !empty($dokItems[0]['src']) ? $dokItems[0]['src'] : asset('website/assets/images/backgrounds/page-header-bg-3.jpeg');
@endphp
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,600;1,700&display=swap">
<section class="program-cta-section"
         id="kolaborasi"
         style="background-image: url('{{ $ctaBgUrl }}');">
    <div class="program-cta-inner">
        <h2 class="program-cta__headline" data-cta-reveal>
            <span class="program-cta__line">Kebaikan besar dimulai</span>
            <span class="program-cta__line">dari
                <span class="program-cta__accent-wrap">
                    <span class="program-cta__accent-text">Satu Uluran Tangan.</span>
                    <svg class="program-cta__underline" viewBox="0 0 260 16" fill="none" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M3 11.5C68 3.5 186 2.5 257 9.5" stroke="#34D399" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                </span>
            </span>
        </h2>

        <div class="program-cta__action">
            <p class="program-cta__subcopy">
                Mari bersinergi bersama Graha Dhuafa Indonesia menghadirkan manfaat yang berkelanjutan.
            </p>

            <div class="program-cta__btn-group">
                <a href="{{ $ctaTelHref }}" class="program-cta__btn">
                    <iconify-icon icon="subway:call" class="program-cta__btn-icon" aria-hidden="true"></iconify-icon>
                    <span class="program-cta__btn-meta">
                        <span class="program-cta__btn-kicker">Kantor Yayasan</span>
                        <span class="program-cta__btn-label">{{ $ctaTelp }}</span>
                    </span>
                </a>

                <a href="{{ $ctaPicWaUrl }}"
                   @if($ctaPicWaUrl !== '#') target="_blank" rel="noopener" @endif
                   class="program-cta__btn program-cta__btn--secondary">
                    <iconify-icon icon="ic:baseline-whatsapp" class="program-cta__btn-icon" aria-hidden="true"></iconify-icon>
                    <span class="program-cta__btn-meta">
                        <span class="program-cta__btn-kicker">{{ $ctaPicName }}</span>
                        <span class="program-cta__btn-label">{{ $ctaPicPhone }}</span>
                    </span>
                </a>
            </div>

            <div class="program-cta__contacts">
                <a href="{{ $ctaIgUrl }}" target="_blank" rel="noopener" class="program-cta__contact-link">
                    <iconify-icon icon="mdi:instagram" class="ikon" aria-hidden="true"></iconify-icon>
                    <span>{{ $ctaIgHandle }}</span>
                </a>
                @if($ctaEmail)
                    <a href="{{ $ctaMailUrl }}" class="program-cta__contact-link">
                        <iconify-icon icon="ic:round-mail" class="ikon" aria-hidden="true"></iconify-icon>
                        <span>{{ $ctaEmail }}</span>
                    </a>
                @endif
            </div>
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

    var ctaHeadlines = document.querySelectorAll('[data-cta-reveal]');
    if (ctaHeadlines.length) {
        if (!('IntersectionObserver' in window)) {
            ctaHeadlines.forEach(function (el) { el.classList.add('is-visible'); });
        } else {
            var ctaIo = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        ctaIo.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.25 });
            ctaHeadlines.forEach(function (el) { ctaIo.observe(el); });
        }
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
    var pillCountEl = document.getElementById('dokPillCount');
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

        var activeMod = ((activeIndex % n) + n) % n;
        if (pillCountEl) {
            pillCountEl.textContent = (activeMod + 1) + ' dari ' + n;
        }
        if (dotsEl) {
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

    /* Tombol Prev & Next + Hint Geser */
    [prevBtn, nextBtn].forEach(function (navBtn) {
        if (!navBtn) return;
        navBtn.addEventListener('pointerdown', function (e) { e.stopPropagation(); });
        navBtn.addEventListener('mouseenter', function () { isHovered = true; });
        navBtn.addEventListener('mouseleave', function () { isHovered = false; });
    });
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

// Kisah Penerima Manfaat (Expanding Focus Row: Autoplay + Pause-on-Hover)
(function () {
    const row = document.getElementById('programTestimoniRow');
    if (!row) return;

    const items = Array.from(row.querySelectorAll('.ptesti-item'));
    const count = items.length;
    if (!count) return;

    let activeIdx = Math.max(0, items.findIndex((el) => el.classList.contains('is-active')));
    let timer = null;
    let isPaused = false;
    let isInView = true;
    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function setActive(idx) {
        activeIdx = (idx + count) % count;
        items.forEach((item, i) => item.classList.toggle('is-active', i === activeIdx));
    }

    function stopAuto() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    function startAuto() {
        stopAuto();
        if (prefersReduced || isPaused || !isInView || count < 2) return;
        timer = setInterval(() => setActive(activeIdx + 1), 4800);
    }

    items.forEach((item, idx) => {
        item.addEventListener('pointerenter', (e) => {
            if (e.pointerType === 'touch') return;
            setActive(idx);
        });
        item.addEventListener('click', () => setActive(idx));
        item.addEventListener('focus', () => setActive(idx));
    });

    row.addEventListener('pointerenter', (e) => {
        if (e.pointerType === 'touch') return;
        isPaused = true;
        stopAuto();
    });
    row.addEventListener('pointerleave', (e) => {
        if (e.pointerType === 'touch') return;
        isPaused = false;
        startAuto();
    });
    row.addEventListener('focusin', () => { isPaused = true; stopAuto(); });
    row.addEventListener('focusout', (e) => {
        if (!e.relatedTarget || !row.contains(e.relatedTarget)) {
            isPaused = false;
            startAuto();
        }
    });

    if ('IntersectionObserver' in window) {
        const obs = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                isInView = entry.isIntersecting;
                if (isInView) startAuto();
                else stopAuto();
            });
        }, { threshold: 0.2 });
        obs.observe(row);
    } else {
        startAuto();
    }
})();
</script>
@endpush
