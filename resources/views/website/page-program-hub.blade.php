@extends('layout.layout-page', ['active' => $active ?? [], 'hidePageHeader' => true])

@section('title', $pageTitle ?? 'Program — Graha Dhuafa Indonesia')

@section('style')
<style>
    html {
        scroll-behavior: smooth;
    }

    /* Navbar solid hijau GDI */
    .main-header-two {
        position: relative;
        background: linear-gradient(135deg, #04231a 0%, #06301f 50%, #0a4a2e 100%);
    }

    /* Sembunyikan lingkaran custom-cursor bawaan template */
    .custom-cursor__cursor,
    .custom-cursor__cursor-two {
        display: none !important;
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }

    .phub {
        background: #ffffff;
        color: #0f291e;
        font-family: 'Manrope', sans-serif;
    }

    .phub-container {
        max-width: 1140px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .phub-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #00875A;
        margin-bottom: 14px;
    }

    /* ==========================================================================
       2. SHOWCASE PILAR UTAMA (BUDAYA, CINTA, SENYUM)
       ========================================================================== */
    .phub-section {
        padding: 84px 0;
    }

    .phub-section--soft {
        background: #f7faf8;
        border-top: 1px solid #ebf2ee;
        border-bottom: 1px solid #ebf2ee;
    }

    .phub-sec-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 44px;
    }

    .phub-sec-head--center {
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 12px;
        max-width: 680px;
        margin: 0 auto 48px;
    }

    .phub-sec-head--center .phub-sec-sub {
        max-width: 560px;
        margin: 0 auto;
    }

    .phub-sec-title {
        margin: 0;
        font-size: clamp(26px, 3vw, 36px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.02em;
        color: #0b2419;
    }

    .phub-sec-sub {
        margin: 0;
        max-width: 420px;
        font-size: 14.5px;
        line-height: 1.68;
        color: #5a6b63;
    }

    .phub-pilars-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }

    .phub-pilar-card {
        position: relative;
        display: flex;
        flex-direction: column;
        background: #ffffff;
        border: 1px solid #e4ede8;
        border-radius: 24px;
        padding: 32px 28px 28px;
        box-shadow: 0 14px 36px -18px rgba(10, 48, 32, 0.10);
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease, border-color 0.35s ease;
        overflow: hidden;
    }

    .phub-pilar-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--pilar-accent, #00875A);
    }

    .phub-pilar-card:hover {
        transform: translateY(-7px);
        border-color: rgba(0, 135, 90, 0.25);
        box-shadow: 0 28px 54px -20px rgba(10, 48, 32, 0.18);
    }

    .phub-pilar-card__top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 22px;
    }

    .phub-pilar-card__logo {
        width: 82px;
        height: 82px;
        border-radius: 50%;
        background: #f8fbf9;
        border: 1px solid #e6efe9;
        padding: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 10px 24px -12px rgba(10, 48, 32, 0.16);
    }

    .phub-pilar-card__logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .phub-pilar-card__num {
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: #b7c8bf;
        font-variant-numeric: tabular-nums;
    }

    .phub-pilar-card__title {
        margin: 0 0 6px;
        font-size: 26px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #0b2419;
    }

    .phub-pilar-card__tagline {
        margin: 0 0 14px;
        font-size: 14px;
        font-weight: 700;
        color: var(--pilar-accent, #00875A);
        line-height: 1.45;
    }

    .phub-pilar-card__desc {
        margin: 0 0 22px;
        font-size: 14.5px;
        line-height: 1.72;
        color: #53655d;
    }

    .phub-pilar-card__list {
        list-style: none;
        padding: 18px 0 0;
        margin: 0 0 26px;
        border-top: 1px solid #edf3ef;
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .phub-pilar-card__list li {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 13.5px;
        font-weight: 600;
        color: #2c4037;
    }

    .phub-pilar-card__list svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
        color: var(--pilar-accent, #00875A);
    }

    .phub-pilar-card__cta {
        margin-top: auto;
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        padding: 13px 18px;
        border-radius: 14px;
        background: #f4f9f6;
        color: #0d3b29 !important;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none !important;
        transition: background 0.25s ease, color 0.25s ease;
    }

    .phub-pilar-card__cta svg {
        width: 18px;
        height: 18px;
        transition: transform 0.25s ease;
    }

    .phub-pilar-card:hover .phub-pilar-card__cta {
        background: #00875A;
        color: #ffffff !important;
    }

    .phub-pilar-card:hover .phub-pilar-card__cta svg {
        transform: translateX(4px);
    }

    /* ==========================================================================
       3. RINGKASAN DAMPAK PROGRAM (ANIMATED COUNTER)
       ========================================================================== */
    .phub-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }

    .phub-stat-card {
        background: #ffffff;
        border: 1px solid #e4ede8;
        border-radius: 20px;
        padding: 28px 24px 26px;
        box-shadow: 0 12px 32px -16px rgba(10, 48, 32, 0.08);
        transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .phub-stat-card:hover {
        transform: translateY(-5px);
        border-color: rgba(0, 135, 90, 0.28);
        box-shadow: 0 20px 42px -16px rgba(10, 48, 32, 0.14);
    }

    .phub-stat-card__top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
    }

    .phub-stat-card__icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(0, 135, 90, 0.09);
        border: 1px solid rgba(0, 135, 90, 0.14);
        color: #00875A;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.25s ease, color 0.25s ease;
    }

    .phub-stat-card:hover .phub-stat-card__icon {
        background: #00875A;
        color: #ffffff;
    }

    .phub-stat-card__icon svg {
        width: 22px;
        height: 22px;
    }

    .phub-stat-card__idx {
        font-size: 12px;
        font-weight: 700;
        color: #c2d1c9;
        font-variant-numeric: tabular-nums;
    }

    .phub-stat-card__val {
        display: flex;
        align-items: baseline;
        gap: 2px;
        font-size: clamp(32px, 3.2vw, 42px);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.03em;
        color: #0b2419;
        font-variant-numeric: tabular-nums;
    }

    .phub-stat-card__suffix {
        color: #fd7f4b;
    }

    .phub-stat-card__line {
        height: 1px;
        background: #eaf1ed;
        margin: 16px 0 12px;
    }

    .phub-stat-card__label {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: #51635b;
    }

    /* ==========================================================================
       4. SOROTAN DOKUMENTASI LINTAS PILAR (EDITORIAL SMOOTH GALLERY ANIMATION)
       ========================================================================== */
    .phub-gallery-section {
        background: #ffffff;
        padding: 88px 0 96px;
        overflow: hidden;
    }

    .phub-filter-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-bottom: 24px;
    }

    .phub-filter-tab {
        appearance: none;
        padding: 8px 20px;
        border-radius: 999px;
        border: 1px solid #dce8e1;
        background: #ffffff;
        color: #42554d;
        font-family: 'Manrope', sans-serif;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.22s ease;
    }

    .phub-filter-tab:hover {
        border-color: #00875A;
        color: #00875A;
    }

    .phub-filter-tab.is-active {
        background: #00875A;
        border-color: #00875A;
        color: #ffffff;
    }

    /* Full-bleed white editorial stage + giant faint GALLERY watermark behind */
    .phub-gal-stage {
        position: relative;
        width: 100%;
        padding: 44px 0 36px;
        overflow: hidden;
        user-select: none;
        touch-action: pan-y;
    }

    .phub-gal-watermark {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate3d(-50%, -62%, 0);
        z-index: 1;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(74px, 14vw, 198px);
        font-weight: 700;
        letter-spacing: 0.1em;
        line-height: 1;
        color: rgba(11, 36, 25, 0.06);
        white-space: nowrap;
        pointer-events: none;
        will-change: transform;
    }

    .phub-gal-viewport {
        position: relative;
        z-index: 2;
        width: 100%;
        overflow: hidden;
        cursor: grab;
    }

    .phub-gal-viewport.is-dragging {
        cursor: grabbing;
    }

    .phub-gal-track {
        display: flex;
        align-items: center;
        gap: 34px;
        padding: 16px 0;
        will-change: transform;
        transition: opacity 0.28s ease;
    }

    .phub-gal-track.is-switching {
        opacity: 0;
    }

    /* Variasi rasio & ukuran editorial seperti referensi (Landscape, Portrait, Compact, Large Wide) */
    .phub-gal-item {
        position: relative;
        flex: 0 0 auto;
        overflow: hidden;
        background: #eef2ef;
        border-radius: 2px;
        box-shadow: 0 16px 40px -22px rgba(10, 34, 24, 0.28);
        text-decoration: none !important;
        transition: box-shadow 0.4s ease;
        will-change: transform;
    }

    .phub-gal-item--0 {
        width: 300px;
        height: 196px;
        margin-top: 18px;
    }

    .phub-gal-item--1 {
        width: 236px;
        height: 344px;
        margin-top: 0;
    }

    .phub-gal-item--2 {
        width: 224px;
        height: 204px;
        margin-top: 26px;
    }

    .phub-gal-item--3 {
        width: 392px;
        height: 326px;
        margin-top: -8px;
    }

    .phub-gal-item:hover {
        box-shadow: 0 28px 56px -20px rgba(10, 34, 24, 0.36);
    }

    .phub-gal-item__img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        pointer-events: none;
        transform: scale(1.12);
        transition: filter 0.45s ease;
        will-change: transform;
    }

    .phub-gal-item__overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(4, 30, 20, 0.82) 0%, rgba(4, 30, 20, 0.16) 44%, transparent 72%);
        opacity: 0;
        transition: opacity 0.35s ease;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 18px 20px;
        pointer-events: none;
    }

    .phub-gal-item:hover .phub-gal-item__overlay {
        opacity: 1;
    }

    .phub-gal-item__tag {
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #7ef0c0;
        margin-bottom: 4px;
        transform: translateY(8px);
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .phub-gal-item__title {
        margin: 0;
        color: #ffffff;
        font-size: 15.5px;
        font-weight: 700;
        line-height: 1.35;
        transform: translateY(10px);
        transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .phub-gal-item:hover .phub-gal-item__tag,
    .phub-gal-item:hover .phub-gal-item__title {
        transform: translateY(0);
    }

    /* Kontrol minimalis di bawah galeri */
    .phub-gal-controls {
        margin-top: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
    }

    .phub-gal-nav {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 1px solid #d7e5dd;
        background: #ffffff;
        color: #143a2c;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.22s ease, border-color 0.22s ease, color 0.22s ease, transform 0.22s ease;
    }

    .phub-gal-nav:hover {
        background: #00875A;
        border-color: #00875A;
        color: #ffffff;
        transform: translateY(-2px);
    }

    .phub-gal-nav svg {
        width: 18px;
        height: 18px;
    }

    .phub-gal-hint {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #7b8d84;
    }

    @media (max-width: 767.98px) {
        .phub-gal-track {
            gap: 20px;
        }
        .phub-gal-item--0 { width: 230px; height: 156px; margin-top: 12px; }
        .phub-gal-item--1 { width: 186px; height: 266px; margin-top: 0; }
        .phub-gal-item--2 { width: 178px; height: 164px; margin-top: 16px; }
        .phub-gal-item--3 { width: 280px; height: 236px; margin-top: -4px; }
        .phub-gal-item__overlay { opacity: 1; }
        .phub-gal-item__tag,
        .phub-gal-item__title { transform: none; }
    }

    /* Lightbox sederhana untuk foto tanpa link khusus */
    .phub-lightbox {
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(6, 26, 18, 0.86);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }

    .phub-lightbox.is-open {
        display: flex;
    }

    .phub-lightbox__box {
        position: relative;
        max-width: 720px;
        width: 100%;
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 30px 70px rgba(0, 0, 0, 0.45);
    }

    .phub-lightbox__close {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 3;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: none;
        background: rgba(6, 26, 18, 0.72);
        color: #ffffff;
        font-size: 18px;
        line-height: 1;
        cursor: pointer;
    }

    .phub-lightbox__img {
        width: 100%;
        max-height: 68vh;
        object-fit: cover;
        display: block;
    }

    .phub-lightbox__meta {
        padding: 16px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .phub-lightbox__title {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        color: #0b2419;
    }

    .phub-lightbox__tag {
        font-size: 12px;
        font-weight: 700;
        color: #00875A;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    /* ==========================================================================
       RESPONSIVE
       ========================================================================== */
    @media (max-width: 991.98px) {
        .phub-hero {
            padding: 64px 0 60px;
        }

        .phub-hero__grid {
            grid-template-columns: 1fr;
            gap: 36px;
        }

        .phub-sec-head {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 32px;
        }

        .phub-pilars-grid {
            grid-template-columns: 1fr;
        }

        .phub-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .phub-docs-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .phub-section {
            padding: 64px 0;
        }

        .phub-hero__logos {
            gap: 10px;
        }

        .phub-mini-pilar {
            padding: 16px 8px 14px;
        }

        .phub-mini-pilar__img {
            width: 58px;
            height: 58px;
            padding: 8px;
        }

        .phub-stats-grid,
        .phub-docs-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('pageGeneral')
@php
    $hubSvg = [
        'hand-heart' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M11 14h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16"/><path d="m7 20 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a2 2 0 0 0-2.75-2.91l-4.2 3.9"/><path d="m2 15 6 6"/><path d="M19.5 8.5c.7-.7 1.5-1.6 1.5-2.7A2.73 2.73 0 0 0 16 4a2.78 2.78 0 0 0-5 1.8c0 1.2.8 2 1.5 2.8L16 12Z"/></svg>',
        'mosque'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c-2.8 2.2-5 4.6-5 7.5h10C17 7.6 14.8 5.2 12 3Z"/><path d="M12 2v1"/><path d="M5 10.5h14v9.5H5z"/><path d="M10 20v-4a2 2 0 0 1 4 0v4"/><path d="M3 20h18"/></svg>',
        'gift'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/></svg>',
        'sprout'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/></svg>',
    ];

    $emojiToSvgKey = [
        '🤲' => 'hand-heart', '🙏' => 'hand-heart',
        '🕌' => 'mosque',     '🕋' => 'mosque', '🏫' => 'mosque',
        '🎁' => 'gift',       '💰' => 'gift',
        '🌱' => 'sprout',     '✨' => 'sprout', '∞' => 'sprout',
    ];
    $statOrderKeys = ['hand-heart', 'mosque', 'gift', 'sprout'];
@endphp

<div class="phub">
    <!-- 1. HERO BANNER (Komponen Reusable Sama dengan Halaman Program) -->
    <x-program-hero
        :background="asset('website/assets/images/backgrounds/page-header-bg-3.jpeg')"
        :logo="asset('website/assets/images/custom/logo_gdi.png')"
        title="Program"
        subtitle="Menebar Manfaat Nyata Melalui Pilar Kebaikan"
        description="LAZ Graha Dhuafa Indonesia menyalurkan zakat, infak, sedekah, dan wakaf secara terarah melalui program pemberdayaan peradaban, pembinaan generasi Qur'ani, serta kepedulian sosial kemanusiaan."
        accent="#eab308"
        scroll-target="#pilar-program"
    />

    <!-- 2. SHOWCASE 3 PILAR UTAMA (BUDAYA, CINTA, SENYUM) -->
    <section class="phub-section" id="pilar-program">
        <div class="phub-container">
            <div class="phub-sec-head phub-sec-head--center">
                <h2 class="phub-sec-title">Program Implementasi Graha Dhuafa Indonesia</h2>
                <p class="phub-sec-sub">
                    Setiap pilar dirancang untuk menjawab kebutuhan umat secara berkelanjutan, dari pendidikan hingga kemanusiaan.
                </p>
            </div>

            <div class="phub-pilars-grid">
                @foreach($pilars as $pIdx => $p)
                    <article class="phub-pilar-card" style="--pilar-accent: {{ $p['accent'] }};">
                        <div class="phub-pilar-card__top">
                            <span class="phub-pilar-card__logo">
                                <img src="{{ $p['logo'] }}" alt="Logo {{ $p['title'] }}"/>
                            </span>
                            <span class="phub-pilar-card__num">{{ str_pad($pIdx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <h3 class="phub-pilar-card__title">{{ $p['title'] }}</h3>
                        <p class="phub-pilar-card__tagline">{{ $p['tagline'] }}</p>
                        <p class="phub-pilar-card__desc">{{ $p['description'] }}</p>

                        @if(!empty($p['highlights']))
                            <ul class="phub-pilar-card__list">
                                @foreach($p['highlights'] as $hl)
                                    <li>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="20 6 9 17 4 12"/>
                                        </svg>
                                        <span>{{ $hl }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <a href="{{ $p['url'] }}" class="phub-pilar-card__cta">
                            <span>Jelajahi Program {{ $p['title'] }}</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. RINGKASAN DAMPAK PROGRAM (ANIMATED COUNTER) -->
    @if(!empty($impactStats))
    <section class="phub-section phub-section--soft" id="dampak-program">
        <div class="phub-container">
            <div class="phub-sec-head phub-sec-head--center">
                <h2 class="phub-sec-title">Ringkasan Dampak Program</h2>
                <p class="phub-sec-sub">
                    Akumulasi amanah dari para muzakki, wakif, dan donatur yang terus mengalirkan manfaat bagi masyarakat dhuafa.
                </p>
            </div>

            <div class="phub-stats-grid">
                @foreach($impactStats as $sIdx => $st)
                    @php
                        $iconRaw = $st['icon'] ?? '';
                        $svgKey = isset($hubSvg[$iconRaw])
                            ? $iconRaw
                            : ($emojiToSvgKey[$iconRaw] ?? $statOrderKeys[$sIdx % count($statOrderKeys)]);

                        $valStr = $st['value'];
                        $hasNum = preg_match('/^([^\d]*?)([\d.,]+)(.*)$/u', $valStr, $m) === 1;
                        $prefix = $hasNum ? $m[1] : '';
                        $digits = $hasNum ? preg_replace('/[^\d]/', '', $m[2]) : '';
                        $suffix = $hasNum ? $m[3] : '';
                        $targetInt = $digits !== '' ? (int) $digits : 0;
                    @endphp
                    <div class="phub-stat-card">
                        <div class="phub-stat-card__top">
                            <span class="phub-stat-card__icon" aria-hidden="true">{!! $hubSvg[$svgKey] !!}</span>
                            <span class="phub-stat-card__idx">{{ str_pad($sIdx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="phub-stat-card__val" aria-label="{{ $valStr }}">
                            @if($hasNum && $targetInt > 0)
                                @if($prefix !== '')<span>{{ $prefix }}</span>@endif<span data-phub-counter="{{ $targetInt }}">1</span>@if($suffix !== '')<span class="phub-stat-card__suffix">{{ $suffix }}</span>@endif
                            @else
                                <span>{{ $valStr }}</span>
                            @endif
                        </div>
                        <div class="phub-stat-card__line" aria-hidden="true"></div>
                        <span class="phub-stat-card__label">{{ $st['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 4. SOROTAN DOKUMENTASI LINTAS PILAR (SMOOTH EDITORIAL GALLERY ANIMATION) -->
    @if(!empty($allDocs))
    <section class="phub-gallery-section" id="sorotan-dokumentasi" data-phub-docs='@json($allDocs)'>
        <div class="phub-container">
            <div class="phub-sec-head phub-sec-head--center">
                <h2 class="phub-sec-title">Sorotan Kegiatan Lintas Pilar</h2>
                <p class="phub-sec-sub">
                    Saring berdasarkan pilar untuk melihat dokumentasi penyaluran dan kegiatan program di lapangan.
                </p>
            </div>

            <div class="phub-filter-bar" role="tablist" aria-label="Filter pilar dokumentasi">
                <button type="button" class="phub-filter-tab is-active" data-phub-filter="all">Semua</button>
                @foreach($pilars as $p)
                    <button type="button" class="phub-filter-tab" data-phub-filter="{{ $p['slug'] }}">{{ $p['title'] }}</button>
                @endforeach
            </div>
        </div>

        <div class="phub-gal-stage" id="phubGalStage">
            <div class="phub-gal-watermark" id="phubGalWatermark" aria-hidden="true">GALLERY</div>
            <div class="phub-gal-viewport" id="phubGalViewport">
                <div class="phub-gal-track" id="phubGalTrack"></div>
            </div>
        </div>

        <div class="phub-gal-controls">
            <button type="button" class="phub-gal-nav" id="phubGalPrev" aria-label="Geser kiri">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </button>
            <span class="phub-gal-hint">Geser atau klik foto</span>
            <button type="button" class="phub-gal-nav" id="phubGalNext" aria-label="Geser kanan">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </button>
        </div>
    </section>

    <div class="phub-lightbox" id="phubLightbox" aria-hidden="true">
        <div class="phub-lightbox__box" role="dialog" aria-modal="true" aria-labelledby="phubLbTitle">
            <button type="button" class="phub-lightbox__close" id="phubLbClose" aria-label="Tutup">&times;</button>
            <img class="phub-lightbox__img" id="phubLbImg" src="" alt=""/>
            <div class="phub-lightbox__meta">
                <h4 class="phub-lightbox__title" id="phubLbTitle"></h4>
                <span class="phub-lightbox__tag" id="phubLbTag"></span>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('script')
<script>
(function () {
    /* 1. Animasi Counter Angka Dampak saat Scroll */
    var statSec = document.getElementById('dampak-program');
    if (statSec) {
        var counters = statSec.querySelectorAll('[data-phub-counter]');
        var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var started = false;

        function runCounters() {
            if (started) return;
            started = true;
            counters.forEach(function (el) {
                var target = parseInt(el.getAttribute('data-phub-counter'), 10) || 0;
                if (reduced || target <= 1) {
                    el.textContent = String(target);
                    return;
                }
                var duration = target >= 500 ? 1700 : (target >= 50 ? 1350 : 1000);
                var startTime = null;
                function step(ts) {
                    if (!startTime) startTime = ts;
                    var p = Math.min((ts - startTime) / duration, 1);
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
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        runCounters();
                        io.disconnect();
                    }
                });
            }, { threshold: 0.25 });
            io.observe(statSec);
        } else {
            runCounters();
        }
    }

    /* 2. Smooth Editorial Gallery Animation (Infinite Glide + Drag Inertia + Inner Image Parallax + Velocity Skew) */
    var galSection = document.getElementById('sorotan-dokumentasi');
    var viewport = document.getElementById('phubGalViewport');
    var track = document.getElementById('phubGalTrack');
    var watermark = document.getElementById('phubGalWatermark');
    var prevBtn = document.getElementById('phubGalPrev');
    var nextBtn = document.getElementById('phubGalNext');
    var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-phub-filter]'));

    var lb = document.getElementById('phubLightbox');
    var lbImg = document.getElementById('phubLbImg');
    var lbTitle = document.getElementById('phubLbTitle');
    var lbTag = document.getElementById('phubLbTag');
    var lbClose = document.getElementById('phubLbClose');

    function closeLb() {
        if (!lb) return;
        lb.classList.remove('is-open');
        lb.setAttribute('aria-hidden', 'true');
    }
    if (lbClose) lbClose.addEventListener('click', closeLb);
    if (lb) lb.addEventListener('click', function (e) { if (e.target === lb) closeLb(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeLb(); });

    if (galSection && viewport && track) {
        var allDocs = [];
        try { allDocs = JSON.parse(galSection.getAttribute('data-phub-docs') || '[]') || []; } catch (e) {}

        var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var currentDocs = allDocs.slice();
        var itemEls = [];
        var imgEls = [];

        var targetX = 0;
        var currentX = 0;
        var loopWidth = 0;
        var isHovered = false;
        var isDragging = false;
        var dragMoved = false;
        var dragStartX = 0;
        var dragBaseX = 0;
        var isVisible = true;

        function esc(s) {
            return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }

        function measureLoop() {
            var setCount = currentDocs.length;
            if (!setCount || !track.children.length) {
                loopWidth = 0;
                return;
            }
            var firstOfSecondSet = track.children[setCount];
            var firstOfFirstSet = track.children[0];
            if (firstOfSecondSet && firstOfFirstSet) {
                loopWidth = firstOfSecondSet.offsetLeft - firstOfFirstSet.offsetLeft;
            }
        }

        function renderTrack(filterKey) {
            currentDocs = filterKey === 'all'
                ? allDocs.slice()
                : allDocs.filter(function (d) { return d.pilar_slug === filterKey; });

            if (!currentDocs.length) currentDocs = allDocs.slice();

            /* Duplikasi 3 set agar infinite horizontal loop mulus ke kiri & kanan */
            var copies = currentDocs.length <= 3 ? 5 : 3;
            var html = '';
            for (var c = 0; c < copies; c++) {
                for (var i = 0; i < currentDocs.length; i++) {
                    var doc = currentDocs[i];
                    var sizeIdx = (c * currentDocs.length + i) % 4;
                    html += '<div class="phub-gal-item phub-gal-item--' + sizeIdx + '" role="button" tabindex="0"'
                        + ' data-gal-idx="' + i + '">'
                        + '<img class="phub-gal-item__img" src="' + esc(doc.src) + '" alt="' + esc(doc.caption) + '" draggable="false" loading="lazy"/>'
                        + '<div class="phub-gal-item__overlay">'
                        + '<span class="phub-gal-item__tag">' + esc(doc.pilar_title) + '</span>'
                        + '<p class="phub-gal-item__title">' + esc(doc.caption) + '</p>'
                        + '</div></div>';
                }
            }

            track.innerHTML = html;
            itemEls = Array.prototype.slice.call(track.querySelectorAll('.phub-gal-item'));
            imgEls = Array.prototype.slice.call(track.querySelectorAll('.phub-gal-item__img'));

            measureLoop();
            currentX = targetX = -loopWidth;
            track.style.transform = 'translate3d(' + currentX.toFixed(2) + 'px, 0, 0)';
        }

        function openDoc(idx) {
            var doc = currentDocs[idx];
            if (!doc) return;
            if (doc.url) {
                window.location.href = doc.url;
                return;
            }
            if (!lb) return;
            lbImg.src = doc.src || '';
            lbTitle.textContent = doc.caption || '';
            lbTag.textContent = doc.pilar_title || '';
            lb.classList.add('is-open');
            lb.setAttribute('aria-hidden', 'false');
        }

        function tick() {
            window.requestAnimationFrame(tick);
            if (!isVisible || !loopWidth) return;

            /* Auto-glide halus saat tidak di-hover / drag */
            if (!prefersReduced && !isHovered && !isDragging && (!lb || !lb.classList.contains('is-open'))) {
                targetX -= 0.55;
            }

            /* Lerp inersia super halus */
            var diff = targetX - currentX;
            currentX += diff * 0.075;

            /* Wrap infinite loop tanpa lompatan */
            if (currentX <= -loopWidth * 2) {
                currentX += loopWidth;
                targetX += loopWidth;
            } else if (currentX > -loopWidth * 0.35) {
                currentX -= loopWidth;
                targetX -= loopWidth;
            }

            /* Skew halus mengikuti kecepatan geser (velocity skew) */
            var skew = prefersReduced ? 0 : Math.max(-3.2, Math.min(3.2, diff * 0.028));
            track.style.transform = 'translate3d(' + currentX.toFixed(2) + 'px, 0, 0) skewX(' + skew.toFixed(2) + 'deg)';

            /* Parallax halus pada watermark GALLERY di belakang */
            if (watermark && !prefersReduced) {
                var wmShift = ((currentX % loopWidth) / Math.max(loopWidth, 1)) * 70;
                watermark.style.transform = 'translate3d(calc(-50% + ' + wmShift.toFixed(1) + 'px), -62%, 0)';
            }

            /* Inner-image parallax di dalam setiap bingkai foto */
            if (!prefersReduced && imgEls.length) {
                var vw = window.innerWidth || 1200;
                for (var i = 0; i < itemEls.length; i++) {
                    var rect = itemEls[i].getBoundingClientRect();
                    if (rect.right < -80 || rect.left > vw + 80) continue;
                    var norm = ((rect.left + rect.width * 0.5) / vw) - 0.5;
                    var imgShift = Math.max(-18, Math.min(18, -norm * 28));
                    imgEls[i].style.transform = 'translate3d(' + imgShift.toFixed(1) + 'px, 0, 0) scale(1.14)';
                }
            }
        }

        /* Drag & Click */
        viewport.addEventListener('pointerdown', function (e) {
            if (e.pointerType === 'mouse' && e.button !== 0) return;
            isDragging = true;
            dragMoved = false;
            dragStartX = e.clientX;
            dragBaseX = targetX;
            viewport.classList.add('is-dragging');
        });

        window.addEventListener('pointermove', function (e) {
            if (!isDragging) return;
            var dx = e.clientX - dragStartX;
            if (Math.abs(dx) > 6) dragMoved = true;
            targetX = dragBaseX + dx * 1.25;
        }, { passive: true });

        window.addEventListener('pointerup', function () {
            if (!isDragging) return;
            isDragging = false;
            viewport.classList.remove('is-dragging');
        });

        track.addEventListener('click', function (e) {
            if (dragMoved) {
                dragMoved = false;
                return;
            }
            var card = e.target.closest('.phub-gal-item');
            if (!card) return;
            var idx = parseInt(card.getAttribute('data-gal-idx'), 10);
            if (!isNaN(idx)) openDoc(idx);
        });

        viewport.addEventListener('mouseenter', function () { isHovered = true; });
        viewport.addEventListener('mouseleave', function () { isHovered = false; });

        if (prevBtn) prevBtn.addEventListener('click', function () { targetX += 340; });
        if (nextBtn) nextBtn.addEventListener('click', function () { targetX -= 340; });

        /* Filter Tabs */
        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var key = tab.getAttribute('data-phub-filter');
                tabs.forEach(function (t) { t.classList.toggle('is-active', t === tab); });
                track.classList.add('is-switching');
                setTimeout(function () {
                    renderTrack(key);
                    track.classList.remove('is-switching');
                }, 180);
            });
        });

        if ('IntersectionObserver' in window) {
            var galIo = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) { isVisible = entry.isIntersecting; });
            }, { threshold: 0 });
            galIo.observe(galSection);
        }

        window.addEventListener('resize', measureLoop, { passive: true });

        renderTrack('all');
        window.requestAnimationFrame(tick);
    }
})();
</script>
@endpush
