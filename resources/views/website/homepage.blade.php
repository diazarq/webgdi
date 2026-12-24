@extends('layout.layout')

@section('title', $pageTitle)

@section('style')
<link rel="stylesheet" href="{{ asset('website/assets/css/custom.css') }}">
<style>
    .section-desc p{
        color: #fff;
        margin-bottom: 20px
    }
    .about-one__text > p{
        margin-bottom: 20px
    }

    /* Nonaktifkan sticky header agar tidak menimpa konten saat scroll */
    .stricky-header {
        display: none !important;
    }


    /* Rapikan jarak section informasi/berita: padding bawaan template terlalu besar (120px/90px) */
    .news-one {
        padding: 45px 0 20px;
    }

    .news-one .section-title {
        margin-bottom: 35px;
    }

    /* ============================================================
       GDI Hero Slider — khusus homepage (scope: .gdi-hero)
       ============================================================ */
    .gdi-hero {
        position: relative;
        padding-top: 0; /* Menempel langsung di bawah navbar hijau */
        background: #071a12;
        overflow: hidden;
    }

    .gdi-hero .gdi-hero__swiper,
    .gdi-hero__swiper {
        position: relative;
    }

    .gdi-hero__swiper .swiper-wrapper {
        display: flex;
        align-items: stretch;
    }

    .gdi-hero__swiper .swiper-slide.gdi-hero__slide {
        height: auto !important;
    }

    .gdi-hero__slide {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: center;
        overflow: hidden;
        min-height: clamp(680px, 100vh, 920px);
        background-color: #071a12;
    }

    .gdi-hero__slide .container {
        position: relative;
        z-index: 5;
        display: flex;
        flex-direction: column;
        justify-content: center;
        flex: 1;
        padding-top: 140px;
        padding-bottom: 84px;
    }

    /* Foto hero: cinematic settle (fokus tajam dari slight zoom & blur) */
    .gdi-hero__image {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
        transform: scale(1.12);
        filter: brightness(0.86) blur(2px);
        transition: transform 1800ms cubic-bezier(0.22, 1, 0.36, 1), filter 1200ms ease;
        will-change: transform, filter;
    }

    .gdi-hero .swiper-slide-active .gdi-hero__image {
        transform: scale(1.02);
        filter: brightness(0.95) blur(0);
    }

    /* Overlay halus + efek vignette tipis */
    .gdi-hero__overlay {
        position: absolute;
        inset: 0;
        z-index: 2;
        background:
            radial-gradient(ellipse at 56% 46%, rgba(6, 12, 9, 0.04) 26%, rgba(6, 12, 9, 0.58) 100%),
            linear-gradient(95deg, rgba(8, 15, 11, 0.78) 0%, rgba(8, 15, 11, 0.50) 44%, rgba(8, 15, 11, 0.14) 76%, rgba(8, 15, 11, 0.08) 100%),
            linear-gradient(180deg, rgba(8, 15, 11, 0.28) 0%, rgba(8, 15, 11, 0) 32%, rgba(8, 15, 11, 0.56) 100%);
        pointer-events: none;
    }

    /* Soft dark crossfade di dasar hero menuju #050d09 (menyambung mulus ke Selayang Pandang) */
    .gdi-hero::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 150px;
        z-index: 4;
        background: linear-gradient(180deg, rgba(5, 13, 9, 0) 0%, rgba(5, 13, 9, 0.72) 60%, #050d09 100%);
        pointer-events: none;
    }

    .gdi-hero__content {
        position: relative;
        max-width: 680px;
    }

    /* Judul: kinetic blur-to-sharp reveal per kata */
    .gdi-hero__title {
        margin: 0 0 22px;
        font-size: clamp(36px, 4.6vw, 62px);
        line-height: 1.08;
        font-weight: 600;
        letter-spacing: -0.025em;
        color: #ffffff;
        text-shadow: 0 12px 32px rgba(0, 0, 0, 0.28);
    }

    .gdi-hero__word {
        display: inline-block;
        overflow: hidden;
        vertical-align: bottom;
        padding-bottom: 0.12em;
        margin-bottom: -0.12em;
    }

    .gdi-hero__word > span {
        display: inline-block;
        transform: translate3d(-12px, 38px, 0) scale(0.95);
        filter: blur(8px);
        opacity: 0;
        transition:
            transform 0.72s cubic-bezier(0.16, 1, 0.3, 1),
            filter 0.62s ease,
            opacity 0.55s ease;
        will-change: transform, filter, opacity;
    }

    .gdi-hero .swiper-slide-active .gdi-hero__word > span {
        transform: translate3d(0, 0, 0) scale(1);
        filter: blur(0);
        opacity: 1;
        transition-delay: calc(0.14s + var(--wi, 0) * 55ms);
    }

    /* Deskripsi rata kiri bersih tanpa garis aksen */
    .gdi-hero__desc {
        max-width: 510px;
        margin: 0 0 34px;
        color: rgba(255, 255, 255, 0.90);
        font-size: 16px;
        font-weight: 400;
        line-height: 1.65;
        opacity: 0;
        transform: translate3d(0, 18px, 0);
        transition: opacity 0.65s ease, transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .gdi-hero .swiper-slide-active .gdi-hero__desc {
        opacity: 1;
        transform: translate3d(0, 0, 0);
        transition-delay: 0.44s;
    }

    /* Tombol aksi pill yang lebih besar + efek hover shine & transisi warna */
    .gdi-hero__cta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        opacity: 0;
        transform: translate3d(0, 22px, 0) scale(0.97);
        transition: opacity 0.65s ease, transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .gdi-hero .swiper-slide-active .gdi-hero__cta {
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1);
        transition-delay: 0.60s;
    }

    .gdi-hero__btn {
        position: relative;
        overflow: hidden;
        isolation: isolate;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border-radius: 999px;
        padding: 16px 34px;
        font-size: 15.5px;
        font-weight: 600;
        letter-spacing: 0.015em;
        line-height: 1.2;
        text-decoration: none;
        border: 1.5px solid transparent;
        cursor: pointer;
        transition:
            background-color 0.35s ease,
            border-color 0.35s ease,
            color 0.35s ease,
            box-shadow 0.35s ease,
            transform 0.32s cubic-bezier(0.22, 1, 0.36, 1);
    }

    /* Kilau cahaya (shine sweep) saat hover */
    .gdi-hero__btn::before {
        content: "";
        position: absolute;
        top: 0;
        left: -120%;
        width: 70%;
        height: 100%;
        background: linear-gradient(
            115deg,
            rgba(255, 255, 255, 0) 0%,
            rgba(255, 255, 255, 0.34) 50%,
            rgba(255, 255, 255, 0) 100%
        );
        transform: skewX(-20deg);
        transition: left 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        pointer-events: none;
        z-index: 1;
    }

    .gdi-hero__btn:hover::before {
        left: 145%;
    }

    /* Tombol utama: Hijau GDI → Hover Oranye GDI + glow */
    .gdi-hero__btn--primary {
        background-color: #1a8b4c;
        color: #ffffff;
        box-shadow: 0 10px 24px rgba(26, 139, 76, 0.36);
    }

    .gdi-hero__btn--primary:hover {
        background-color: #ff6b35;
        border-color: #ff8c5a;
        color: #ffffff;
        box-shadow: 0 14px 30px rgba(255, 107, 53, 0.45);
        transform: translateY(-2px) scale(1.02);
    }

    /* Tombol kedua: Outline putih bersih → Hover Oranye GDI (#fe7f4c) */
    .gdi-hero__btn--glass {
        background: transparent;
        border-color: rgba(255, 255, 255, 0.85);
        color: #ffffff;
        box-shadow: none;
    }

    .gdi-hero__btn--glass:hover {
        background: #fe7f4c;
        border-color: #fe7f4c;
        color: #ffffff;
        box-shadow: 0 12px 26px rgba(254, 127, 76, 0.38);
        transform: translateY(-2px) scale(1.02);
    }

    /* Segmented vertical progress bar di sisi kanan hero */
    .gdi-hero__progress {
        position: absolute;
        top: 50%;
        right: 36px;
        z-index: 20;
        transform: translateY(-50%);
    }

    .gdi-hero__pagination {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        margin: 0;
    }

    .gdi-hero__pagination .swiper-pagination-bullet {
        position: relative;
        width: 3px;
        height: 36px;
        margin: 0 !important;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.28);
        opacity: 1;
        overflow: hidden;
        cursor: pointer;
        transition: height 0.35s ease, background-color 0.3s ease;
    }

    .gdi-hero__pagination .swiper-pagination-bullet:hover {
        background: rgba(255, 255, 255, 0.48);
    }

    .gdi-hero__pagination .swiper-pagination-bullet::before {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        background: linear-gradient(180deg, #4ade80 0%, #1a8b4c 100%);
        transform: scaleY(0);
        transform-origin: top center;
    }

    .gdi-hero__pagination .swiper-pagination-bullet-active {
        height: 52px;
        background: rgba(255, 255, 255, 0.34);
    }

    .gdi-hero__pagination .swiper-pagination-bullet-active::before {
        animation: gdiProgressY 6000ms linear forwards;
    }

    @keyframes gdiProgressY {
        from {
            transform: scaleY(0);
        }
        to {
            transform: scaleY(1);
        }
    }

    @keyframes gdiProgressX {
        from {
            transform: scaleX(0);
        }
        to {
            transform: scaleX(1);
        }
    }

    /* Hormati preferensi reduce motion */
    @media (prefers-reduced-motion: reduce) {
        .gdi-hero__image,
        .gdi-hero__word > span,
        .gdi-hero__desc,
        .gdi-hero__cta,
        .gdi-hero__pagination .swiper-pagination-bullet-active::before {
            animation: none !important;
            transition: none !important;
            transform: none !important;
            filter: none !important;
            opacity: 1 !important;
        }
    }

    /* Responsif */
    @media (max-width: 991px) {
        .gdi-hero__slide {
            min-height: clamp(500px, calc(100vh - 110px), 700px);
        }

        .gdi-hero__slide .container {
            padding-top: 72px;
            padding-bottom: 72px;
            padding-right: 48px;
        }

        .gdi-hero__progress {
            right: 18px;
        }
    }

    @media (max-width: 767px) {
        .gdi-hero {
            padding-top: 0;
        }

        .gdi-hero__slide {
            min-height: clamp(580px, 88svh, 760px);
        }

        .gdi-hero__slide .container {
            padding-top: 64px;
            padding-bottom: 84px;
            padding-right: 15px;
        }

        .gdi-hero__overlay {
            background:
                radial-gradient(ellipse at 50% 45%, rgba(6, 12, 9, 0.08) 20%, rgba(6, 12, 9, 0.68) 100%),
                linear-gradient(90deg, rgba(8, 15, 11, 0.82) 0%, rgba(8, 15, 11, 0.58) 65%, rgba(8, 15, 11, 0.28) 100%),
                linear-gradient(180deg, rgba(8, 15, 11, 0.30) 0%, rgba(8, 15, 11, 0.1) 38%, rgba(8, 15, 11, 0.68) 100%);
        }

        .gdi-hero__desc {
            font-size: 14.5px;
            margin-bottom: 24px;
        }

        .gdi-hero__btn {
            padding: 14px 26px;
            font-size: 14.5px;
        }

        /* Di mobile berubah jadi horizontal di bawah tengah */
        .gdi-hero__progress {
            top: auto;
            bottom: 22px;
            right: auto;
            left: 50%;
            transform: translateX(-50%);
        }

        .gdi-hero__pagination {
            flex-direction: row;
            gap: 8px;
        }

        .gdi-hero__pagination .swiper-pagination-bullet {
            width: 28px;
            height: 3px;
            transition: width 0.35s ease, background-color 0.3s ease;
        }

        .gdi-hero__pagination .swiper-pagination-bullet::before {
            background: linear-gradient(90deg, #4ade80 0%, #1a8b4c 100%);
            transform: scaleX(0);
            transform-origin: left center;
        }

        .gdi-hero__pagination .swiper-pagination-bullet-active {
            width: 44px;
            height: 3px;
        }

        .gdi-hero__pagination .swiper-pagination-bullet-active::before {
            animation: gdiProgressX 6000ms linear forwards;
        }
    }

    .ready-one {
        padding: 64px 0;
    }

    .ready-one__inner {
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
    }

    .ready-one__inner::before {
        display: none;
    }

    /* ============================================================
       GDI Selayang Pandang — Editorial Script Overlay + Vignette
       ============================================================ */
    .gdi-about {
        position: relative;
        overflow: hidden;
        min-height: 620px;
        padding: 120px 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #091510;
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
    }

    /* Vignette tipis: sisi kiri foto tetap terang/jelas, sisi kanan lebih gelap untuk teks */
    .gdi-about::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 1;
        background:
            radial-gradient(ellipse at 28% 50%, rgba(7, 16, 12, 0.08) 0%, rgba(5, 12, 9, 0.45) 55%, rgba(3, 8, 6, 0.85) 100%),
            linear-gradient(90deg, rgba(5, 12, 9, 0.12) 0%, rgba(5, 12, 9, 0.35) 40%, rgba(5, 12, 9, 0.78) 72%, rgba(3, 8, 6, 0.88) 100%);
        pointer-events: none;
    }

    /* Soft dark crossfade di atas Selayang Pandang dari #050d09 (tanpa garis potong) */
    .gdi-about::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 150px;
        z-index: 1;
        background: linear-gradient(180deg, #050d09 0%, rgba(5, 13, 9, 0.72) 40%, rgba(5, 13, 9, 0) 100%);
        pointer-events: none;
    }

    .gdi-about .container {
        position: relative;
        z-index: 2;
    }

    .gdi-about__stage {
        position: relative;
        max-width: 600px;
        margin: 0 0 0 auto;
        padding: 58px 24px 66px;
        text-align: right;
    }

    /* Tulisan script besar di belakang teks (z-index: 1) & digeser ke luar sudut */
    .gdi-about__script {
        position: absolute;
        font-family: 'Handflair', cursive;
        font-size: clamp(72px, 9vw, 126px);
        font-weight: 400;
        line-height: 0.9;
        color: #fe7f4c;
        pointer-events: none;
        user-select: none;
        z-index: 1;
        text-shadow: 0 8px 28px rgba(0, 0, 0, 0.42);
        opacity: 0;
        filter: blur(6px);
        transition:
            opacity 0.95s ease,
            filter 0.95s ease,
            transform 1.05s cubic-bezier(0.16, 1, 0.3, 1);
        will-change: transform, opacity, filter;
    }

    .gdi-about__script--top {
        top: -54px;
        left: -64px;
        transform: rotate(-12deg) translate3d(-72px, -18px, 0) scale(0.92);
    }

    .gdi-about__script--bottom {
        bottom: -64px;
        right: -12px;
        transform: rotate(0deg) translate3d(72px, 18px, 0) scale(0.92);
        transition-delay: 0.22s;
    }

    .gdi-about.is-visible .gdi-about__script--top {
        opacity: 0.92;
        filter: blur(0);
        transform: rotate(-7deg) translate3d(0, 0, 0) scale(1);
    }

    .gdi-about.is-visible .gdi-about__script--bottom {
        opacity: 0.92;
        filter: blur(0);
        transform: rotate(-5deg) translate3d(0, 0, 0) scale(1);
    }

    /* Subjudul kecil kapital di kanan atas (selalu di depan script) */
    .gdi-about__kicker {
        position: relative;
        z-index: 3;
        margin: 0 0 24px;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 0.34em;
        text-transform: uppercase;
        color: #ffffff;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.45);
        opacity: 0;
        filter: blur(4px);
        transform: translate3d(28px, 0, 0);
        transition:
            opacity 0.75s ease 0.14s,
            filter 0.75s ease 0.14s,
            letter-spacing 0.9s cubic-bezier(0.16, 1, 0.3, 1) 0.14s,
            transform 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.14s;
        will-change: transform, opacity, filter, letter-spacing;
    }

    /* Paragraf cerita: putih tegas & selalu di depan script */
    .gdi-about__story {
        position: relative;
        z-index: 3;
        margin: 0;
        font-size: 18px;
        font-weight: 400;
        line-height: 1.9;
        color: #ffffff;
        text-align: right;
        text-align-last: right;
        text-shadow: 0 2px 14px rgba(0, 0, 0, 0.50);
        opacity: 0;
        filter: blur(6px);
        transform: translate3d(0, 28px, 0);
        transition:
            opacity 0.85s ease 0.28s,
            filter 0.85s ease 0.28s,
            transform 0.9s cubic-bezier(0.16, 1, 0.3, 1) 0.28s;
        will-change: transform, opacity, filter;
    }

    .gdi-about.is-visible .gdi-about__kicker {
        opacity: 1;
        filter: blur(0);
        letter-spacing: 0.18em;
        transform: translate3d(0, 0, 0);
    }

    .gdi-about.is-visible .gdi-about__story {
        opacity: 1;
        filter: blur(0);
        transform: translate3d(0, 0, 0);
    }

    @media (prefers-reduced-motion: reduce) {
        .gdi-about__script,
        .gdi-about__kicker,
        .gdi-about__story {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
    }

    @media (max-width: 991px) {
        .gdi-about {
            min-height: 520px;
            padding: 96px 0;
        }

        .gdi-about__stage {
            max-width: 560px;
            padding: 40px 12px 48px;
        }

        .gdi-about__script--top {
            top: -18px;
            left: -16px;
        }

        .gdi-about__script--bottom {
            bottom: -30px;
            right: -12px;
        }
    }

    @media (max-width: 575px) {
        .gdi-about {
            min-height: 460px;
            padding: 80px 0;
        }

        .gdi-about__stage {
            padding: 36px 4px 44px;
        }

        .gdi-about__script {
            font-size: 68px;
        }

        .gdi-about__script--top {
            top: -14px;
            left: 0;
        }

        .gdi-about__script--bottom {
            bottom: -24px;
            right: 0;
        }

        .gdi-about__kicker {
            font-size: 12px;
            margin-bottom: 16px;
        }

        .gdi-about__story {
            font-size: 15px;
            line-height: 1.78;
        }
    }
</style>
@endsection

@section('homeSlider')
@php
    $hasSlider = @$slider && count($slider) > 0;
@endphp
<section class="gdi-hero">

    @if($hasSlider)
    <div class="swiper-container thm-swiper__slider gdi-hero__swiper" data-swiper-options='{
        "slidesPerView": 1,
        "loop": true,
        "speed": 900,
        "effect": "fade",
        "fadeEffect": { "crossFade": true },
        "grabCursor": true,
        "keyboard": { "enabled": true },
        "pagination": {
            "el": ".gdi-hero__pagination",
            "type": "bullets",
            "clickable": true
        },
        "navigation": {
            "nextEl": ".gdi-hero__next",
            "prevEl": ".gdi-hero__prev"
        },
        "autoplay": {
            "delay": 6000,
            "disableOnInteraction": false
        }
    }'>
        <div class="swiper-wrapper">
            @foreach($slider as $dt)
                @php
                    $url       = preg_replace('/\\\\/', '/', $dt->image_upload);
                    $btn       = json_decode($dt->button);
                    $words     = array_values(array_filter(preg_split('/\s+/', trim(strip_tags($dt->title ?? '')))));
                    /* Selalu tampilkan teks kecil di bawah judul; pakai kalimat brand GDI jika admin belum mengisi deskripsi */
                    $desc      = trim(strip_tags(@$dt->description)) !== ''
                        ? strip_tags($dt->description)
                        : 'Graha Dhuafa Indonesia senantiasa berkomitmen untuk terus ambil peran dalam menjaga generasi pelanjut. #PeduliMenjagaGenerasi';
                @endphp
                <div class="swiper-slide gdi-hero__slide">
                    <div class="gdi-hero__image" style="background-image: url('{{ $url }}');"></div>
                    <div class="gdi-hero__overlay" aria-hidden="true"></div>

                    <div class="container">
                        <div class="gdi-hero__content">
                            <h2 class="gdi-hero__title">
                                @foreach($words as $i => $word)
                                    <span class="gdi-hero__word" style="--wi: {{ $i }}"><span>{{ $word }}</span></span>
                                @endforeach
                            </h2>

                            <div class="gdi-hero__desc">{{ $desc }}</div>

                            @php
                                $isVolSlide = \Illuminate\Support\Str::contains(strtolower($dt->title ?? ''), ['volunteer', 'relawan']);
                            @endphp

                            <div class="gdi-hero__cta">
                                @if($isVolSlide)
                                    <a href="{{ route('portal.volunteer.register') }}" class="gdi-hero__btn gdi-hero__btn--primary">
                                        Daftar Relawan
                                    </a>
                                    <a href="{{ route('portal.affiliate.register') }}" class="gdi-hero__btn gdi-hero__btn--glass">
                                        Daftar Jadi Mitra
                                    </a>
                                @else
                                    <a href="{{ route('donasi.index') }}" class="gdi-hero__btn gdi-hero__btn--primary">
                                        Donasi Sekarang
                                    </a>
                                    @if($btn && count($btn))
                                    <a href="{{ $btn[0]->url }}" class="gdi-hero__btn gdi-hero__btn--glass">
                                        {{ $btn[0]->text }}
                                    </a>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Segmented vertical progress bar -->
        <div class="gdi-hero__progress">
            <div class="gdi-hero__pagination"></div>
        </div>
    </div>
    @else
    {{-- Fallback (DB belum punya slider): konten persis dari webgdi.sql, swiper tetap jalan --}}
    @php
        $fallbackSlides = [
            [
                'image'    => 'images/slider/slider1.jpeg',
                'subtitle' => 'Yayasan Graha Dhuafa Indonesia',
                'title'    => 'Bangun Peradaban Berakhlak dan Berkarya',
                'desc'     => 'Graha Dhuafa Indonesia senantiasa berkomitmen untuk terus ambil peran dalam menjaga generasi pelanjut. #PeduliMenjagaGenerasi',
                'text'     => 'Tunaikan Sekarang',
                'url'      => '/app/zakat',
            ],
            [
                'image'    => 'images/slider/slider2.jpeg',
                'subtitle' => 'Yayasan Graha Dhuafa Indonesia',
                'title'    => 'Sedekah Anak Yatim Dhuafa Mandiri',
                'desc'     => 'Sedekah terbaik Anda untuk anak yatim dan dhuafa mandiri — dikelola amanah, tepat sasaran, dan berdampak nyata. #PeduliMenjagaGenerasi',
                'text'     => 'Tunaikan Sekarang',
                'url'      => '/app/zakat',
            ],
            [
                'image'    => 'images/slider/slider3.jpeg',
                'subtitle' => 'Yayasan Graha Dhuafa Indonesia',
                'title'    => 'Siapkah diri Anda untuk menjadi volunteer selanjutnya?',
                'desc'     => 'Bergabung menjadi relawan Graha Dhuafa Indonesia dan ambil peran nyata dalam menjaga generasi pelanjut. #PeduliMenjagaGenerasi',
                'text'     => 'Daftar Relawan',
                'url'      => 'volunteer/daftar',
            ],
        ];
    @endphp
    <div class="swiper-container thm-swiper__slider gdi-hero__swiper" data-swiper-options='{
        "slidesPerView": 1,
        "loop": true,
        "speed": 900,
        "effect": "fade",
        "fadeEffect": { "crossFade": true },
        "grabCursor": true,
        "keyboard": { "enabled": true },
        "pagination": {
            "el": ".gdi-hero__pagination",
            "type": "bullets",
            "clickable": true
        },
        "navigation": {
            "nextEl": ".gdi-hero__next",
            "prevEl": ".gdi-hero__prev"
        },
        "autoplay": {
            "delay": 6000,
            "disableOnInteraction": false
        }
    }'>
        <div class="swiper-wrapper">
            @foreach($fallbackSlides as $fd)
                @php
                    $words = array_values(array_filter(preg_split('/\s+/', trim($fd['title']))));
                    $isVolSlide = \Illuminate\Support\Str::contains(strtolower($fd['title'] ?? ''), ['volunteer', 'relawan']);
                @endphp
                <div class="swiper-slide gdi-hero__slide">
                    <div class="gdi-hero__image" style="background-image: url('{{ asset($fd['image']) }}');"></div>
                    <div class="gdi-hero__overlay" aria-hidden="true"></div>

                    <div class="container">
                        <div class="gdi-hero__content">
                            <h2 class="gdi-hero__title">
                                @foreach($words as $i => $word)
                                    <span class="gdi-hero__word" style="--wi: {{ $i }}"><span>{{ $word }}</span></span>
                                @endforeach
                            </h2>

                            @if(trim($fd['desc']) !== '')
                            <div class="gdi-hero__desc">{{ $fd['desc'] }}</div>
                            @endif

                            <div class="gdi-hero__cta">
                                @if($isVolSlide)
                                    <a href="{{ route('portal.volunteer.register') }}" class="gdi-hero__btn gdi-hero__btn--primary">
                                        Daftar Relawan
                                    </a>
                                    <a href="{{ route('portal.affiliate.register') }}" class="gdi-hero__btn gdi-hero__btn--glass">
                                        Daftar Jadi Mitra
                                    </a>
                                    <a href="{{ route('donasi.index') }}" class="gdi-hero__btn gdi-hero__btn--glass">
                                        Donasi
                                    </a>
                                @else
                                    <a href="{{ route('donasi.index') }}" class="gdi-hero__btn gdi-hero__btn--primary">
                                        Donasi Sekarang
                                    </a>
                                    @if(trim($fd['text']) !== '')
                                    <a href="{{ url($fd['url']) }}" class="gdi-hero__btn gdi-hero__btn--glass">
                                        {{ $fd['text'] }}
                                    </a>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Segmented vertical progress bar (selalu tampil) -->
        <div class="gdi-hero__progress">
            <div class="gdi-hero__pagination"></div>
        </div>
    </div>
    @endif
</section>
@endsection

@section('homeProgram')
<!--
<section class="project-two">
    <div class="project-two-shape-1 float-bob-x">
        <img src="{{ asset('website/assets/images/shapes/project-two-shape-1.png') }}" alt="">
    </div>
    <div class="container">
        <div class="section-title text-center">
            <span class="section-title__tagline">Program Yayasan</span>
            <h2 class="section-title__title">Telusuri program donasi</h2>
        </div>
        @if(@$program)
        <div class="row">
            @php
                $no = 0;
            @endphp
            @foreach($program as $pg)
            @php
                $no += 100;
                $percentage = ($pg->donasi / $pg->target_nominal) * 100;
                $days = Helper::totalDays($pg->date_end);
            @endphp
            <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="{{ $no.'ms'}}">
                <div class="project-one__single">
                    <div class="project-one__img-box">
                        <div class="project-one__img">
                            <img src="{{ asset($pg->image_upload) }}" alt="">
                        </div>
                        <div class="project-one__icon">
                            <i class="far fa-heart"></i>
                        </div>
                    </div>
                    <div class="project-one__content">
                        <div class="project-one__tag">
                            <p>{{ $pg->category }}</p>
                        </div>
                        <h3 class="project-one__title" style="height: 70px"><a href="/program/donasi/{{ $pg->slug }}">{{ $pg->title }}</a></h3>
                        <div class="project-one__remaing">
                            <div class="icon">
                                <i class="fa fa-clock"></i>
                            </div>
                            <div class="text">
                                <p>{{ $days >= 0 ? $days.' Hari Lagi' : 'Program Berakhir' }}</p>
                            </div>
                        </div>
                        <div class="progress-levels">
                            <div class="progress-box">
                                <div class="inner count-box">
                                    <div class="text">Target</div>
                                    <div class="bar">
                                        <div class="bar-innner">
                                            <div class="skill-percent">
                                                <span class="count-text" data-speed="3000"
                                                    data-stop="{{ $percentage }}">0</span>
                                                <span class="percent">%</span>
                                            </div>
                                            <div class="bar-fill" data-percent="{{ $percentage }}"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="project-one__goals">
                            <p class="project-one__goals-one" style="text-align: left">Terkumpul:<br/><span>Rp. {{ number_format($pg->donasi) }}</span></p>
                            <p class="project-one__goals-one" style="text-align: right">Target Pencapaian:<br/><span>Rp. {{ number_format($pg->target_nominal) }}</span></p>
                        </div>
                        <br/>
                        <a href="/program/donasi/{{ $pg->slug }}" class="thm-btn">Donasi Sekarang</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>
-->
@include('website.partials.program-unggulan')

    


<section class="program-yayasan">
  <div class="container">
    <!-- Judul -->
    <div class="program-yayasan__title text-center">
      <p class="subtitle">PROGRAM IMPLEMENTASI GRAHA DHUAFA INDONESIA</p>
      <h2>
        Graha Dhuafa Indonesia senantiasa berkomitmen untuk terus ambil peran
        dalam menjaga generasi pelanjut.
        <span class="program-yayasan__hashtag">#PeduliMenjagaGenerasi</span>
      </h2>
    </div>

    <!-- Isi Program (dinamis dari tabel program_implementasi) -->
    <div class="row justify-content-center">
      @php
        /* fallback: kalau DB kosong, tampilkan 3 tile bawaan agar homepage tidak kosong */
        $implList = (@$programImplementasi && count($programImplementasi) > 0) ? $programImplementasi : [
            (object) ['nama_program' => 'Budaya', 'logo_image' => 'images/program-implementasi/budaya.png', 'url_program' => '/budaya'],
            (object) ['nama_program' => 'Cinta',  'logo_image' => 'images/program-implementasi/cinta.png',  'url_program' => '/cinta'],
            (object) ['nama_program' => 'Senyum', 'logo_image' => 'images/program-implementasi/senyum.png', 'url_program' => '/senyum'],
        ];
      @endphp
      @foreach($implList as $impl)
      @php
        /* URL tujuan hanya dari kolom url_program; tile tanpa URL tidak bisa diklik (anti-404).
           Otomatis tambahkan '/' di depan bila admin menulis tanpa slash, URL lengkap dibiarkan apa adanya. */
        $rawUrl  = trim((string) @$impl->url_program);
        $implUrl = $rawUrl !== ''
            ? ((preg_match('#^https?://#i', $rawUrl) || substr($rawUrl, 0, 1) === '/') ? $rawUrl : '/' . $rawUrl)
            : null;
      @endphp
      <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
        <div class="program-card" @if($implUrl) onclick="link('{{ $implUrl }}')" @endif>
          <img src="{{ asset($impl->logo_image ?: 'website/assets/images/custom/' . strtolower($impl->nama_program) . '.png') }}" alt="{{ $impl->nama_program }}"/>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
<style>
.program-yayasan {
  padding: 60px 0;
  text-align: center;
}

.program-yayasan__title .subtitle {
  display: inline-block;
  color: #ff6600; /* warna oranye mirip di ss */
  font-weight: 700;
  font-size: 14px;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  background: rgba(255, 102, 0, 0.08);
  border: 1px solid rgba(255, 102, 0, 0.25);
  padding: 7px 18px;
  border-radius: 999px;
  margin-bottom: 16px;
}

.program-yayasan__title h2 {
  max-width: 760px;
  margin: 0 auto 40px;
  font-size: 26px;
  font-weight: 700;
  color: #1a8b4c; /* hijau utama */
  line-height: 1.55;
}

/* Garis aksen kecil di bawah judul */
.program-yayasan__title h2::after {
  content: "";
  display: block;
  width: 68px;
  height: 4px;
  border-radius: 999px;
  margin: 18px auto 0;
  background: linear-gradient(90deg, #ff8a3d, #1a8b4c);
}

/* Highlight hashtag sebagai aksen oranye */
.program-yayasan__hashtag {
  display: inline-block;
  margin-left: 6px;
  padding: 3px 14px;
  border-radius: 999px;
  background: rgba(255, 102, 0, 0.10);
  color: #ff6600;
  font-weight: 800;
  white-space: nowrap;
}

@media (max-width: 575px) {
  .program-yayasan__title h2 {
    font-size: 21px;
  }

  .program-yayasan__title .subtitle {
    font-size: 12px;
    letter-spacing: 0.1em;
    padding: 6px 14px;
  }
}

.program-card {
  cursor: pointer;
  transition: transform 0.3s ease;
}

.program-card img {
  width: 80%;         /* biar gak full 100% dan lebih proporsional */
  max-width: 280px;   /* batas maksimal biar gak terlalu gede */
  margin: auto;
  display: block;
}

.program-card:hover {
  transform: scale(1.05);
}
</style>



<section class="faq-one">
    <div class="faq-one-bg" ></div>
    <div class="container">
        <div class="section-title text-center">
            <span class="section-title__tagline">Peta Sebaran</span>
            <h2 class="section-title__title">Program Graha Dhuafa</h2>
        </div>
        <div class="row">
            <div class="col-12">
                <img src="{{ asset('website/assets/images/custom/peta_sebaran.svg') }}" width="100%"/>

                <div class="mt-5 text-center">
                    <p>Wilayah Sebaran Manfaat Graha Dhuafa Indonesia</p>
                    <h4>Jakarta, Jawa Barat, Jawa Tengah, Jawa Timur, NTB, NTT,<br/>Sulawesi Barat, Sumatra Barat, Bali, Kalimantan Selatan</h4>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Section: Berdampak Lebih Luas (statistik donasi + peta oranye) --}}
@include('website.partials.peta-dampak')

@include('website.partials.timeline')

@endsection

@section('homeBlog')
<section class="news-one news-two">
    <div class="container">
        <div class="section-title text-center">
            <span class="section-title__tagline">Informasi Yayasan</span>
            <h2 class="section-title__title">Ikuti perkembangan informasi terkait<br/>program dan donasi</h2>
        </div>
        @if(@$blog)
        <div class="row">
            @php 
                $no = 0;
            @endphp
            @foreach($blog as $dt)
            @php 
                $no += 100;
                $tanggal = Helper::dateFormat(date('Y-m-d', strtotime($dt->date_publish)));
            @endphp
            <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="{{ $no.'ms'}}">
                <!--News One Single Start-->
                <div class="news-one__single">
                    <div class="news-one__img-box">
                        <div class="news-one__img">
                            <img src="{{ asset($dt->featured_img) }}" alt="" style="width: 100%; height: 250px; object-fit: cover">
                            <a href="/blog/{{ $dt->slug }}">
                                <span class="news-one__plus"></span>
                            </a>
                        </div>
                        <!--
                        <div class="news-one__date">
                            <p>28</p>
                            <span>july</span>
                        </div>
                        -->
                    </div>
                    <div class="news-one__content">
                        <ul class="news-one__meta list-unstyled">
                            <li>
                                <a href="/"><i class="fas fa-user-circle"></i>by {{ $dt->author }}</a>
                            </li>
                            <li>
                                <a href="/"><i class="fas fa-clock"></i>{{ $tanggal }}</a>
                            </li>
                        </ul>
                        <h3 class="news-one__title"><a href="/blog/{{ $dt->slug }}">{{ $dt->title }}</a></h3>
                        <p>{{ $dt->kategori }}</p>
                        <div class="news-one__bottom">
                            <div class="news-one__button">
                                <a href="/blog/{{ $dt->slug }}">Read more</a>
                            </div>
                            <div class="news-one__arrow">
                                <a href="/blog/{{ $dt->slug }}"><span class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--News One Single Start-->
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

{{-- Section Berita Baru --}}
@include('website.partials.berita')
@endsection








@section('homeAds')
@if(@$ads)
@php
    $btn = json_decode(@$ads->button);
    $image = preg_replace('/\\\\/', '/', @$ads->image_upload);
@endphp
<section class="ready-one">
    <div class="container">
        <div class="ready-one__inner" <?= @$ads->image_upload ? 'style="background-image: url('. $image .'); background-size: cover; background-position: center;"' : '' ?>>
            <div class="ready-one-shape-1 float-bob-x">
                <img src="{{ asset('website/assets/images/shapes/ready-one-shape-1.png') }}" alt="">
            </div>
            <div class="ready-one__big-icon float-bob-y-2">
                <span class="icon-fundraiser"></span>
            </div>
            <div class="ready-one__left">
                <div class="icon">
                    <span class="icon-fundraiser"></span>
                </div>
                <div class="content">
                    <p>{{ @$ads->title }}</p>
                    <h3>{{ @$ads->subtitle }}</h3>
                </div>
            </div>
            @if($btn)
            <div class="ready-one__right">
                <a href="{{ @$btn[0]->url }}" class="thm-btn ready-one__btn">{{ @$btn[0]->text }}</a>
            </div>
            @endif
        </div>
    </div>
</section>
@endif
@endsection

@section('homeCta')
    @include('website.partials.program-cta', [
        'ctaTitle' => 'Graha Dhuafa Indonesia',
        'showPic'  => false,
    ])
@endsection

@section('homeInfo')
@if(@$info)
@php
    $btn2 = json_decode(@$info->button);
    $imageGen = preg_replace('/\\\\/', '/', @$info->image_upload);
@endphp
<section class="every-step">
    <div class="every-step__wrap">
        <div class="every-step__left" style="min-height: 693px">
            <div class="every-step-shape-1 float-bob-x">
                <img src="{{ asset('website/assets/images/shapes/every-step-shape-1.png') }}" alt="">
            </div>
            <div class="every-step__content">
                <div class="section-title text-left">
                    <span class="section-title__tagline">{{ @$info->subtitle }}</span>
                    <h2 class="section-title__title">{{ @$info->title}}</h2>
                </div>
                
                <div class="section-desc">
                    {!! @$info->description !!}
                </div>

                @if($btn2)
                <div>
                    <a href="{{ @$btn2[0]->url }}" class="thm-btn ready-one__btn">{{ @$btn2[0]->text }}</a>
                </div>    
                @endif
            </div>
        </div>
        <div class="every-step__right">
            <div class="every-step__bg"
                style="background-image: url({{$imageGen}});">
            </div>
        </div>
    </div>
</section>
@endif
@endsection

@section('homeAbout')
@if(@$about)
@php
    $imageArr = json_decode($about->image_upload);
    $imgAbout1 = '';
    $imgAbout2 = '';
    if($imageArr){
        foreach($imageArr as $dt){
            if($dt->id == '1'){
                $imgAbout1 = preg_replace('/\\\\/', '/', $dt->path);
            }else{
                $imgAbout2 = preg_replace('/\\\\/', '/', $dt->path);
            }
        }
    }
@endphp
@php
    /* Ringkas deskripsi DB secara utuh per kalimat (tanpa terpotong '...') */
    $rawChunks = preg_split('/<\/(p|blockquote|div)\s*>|<br\s*\/?>/i', (string) @$about->description);
    $cleanBlocks = [];
    foreach ($rawChunks as $chunk) {
        $txt = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($chunk), ENT_QUOTES, 'UTF-8')));
        if ($txt !== '') {
            if (!preg_match('/[.!?]$/u', $txt)) {
                $txt .= '.';
            }
            $cleanBlocks[] = $txt;
        }
    }
    $aboutSummary = implode(' ', $cleanBlocks);
@endphp
<section class="gdi-about" id="gdiAboutSection" @if($imgAbout1) style="background-image: url('{{ asset($imgAbout1) }}');" @endif>
    <div class="container">
        <div class="gdi-about__stage">
            <span class="gdi-about__script gdi-about__script--top" aria-hidden="true">Selayang</span>
            <span class="gdi-about__script gdi-about__script--bottom" aria-hidden="true">Pandang</span>

            @if(trim(strip_tags(@$about->title)) !== '')
            <h2 class="gdi-about__kicker">{{ @$about->title }}</h2>
            @endif

            @if($aboutSummary !== '')
            <p class="gdi-about__story">{{ $aboutSummary }}</p>
            @endif
        </div>
    </div>
</section>
<script>
    (function () {
        const aboutSec = document.getElementById('gdiAboutSection');
        if (!aboutSec) return;
        if (!('IntersectionObserver' in window)) {
            aboutSec.classList.add('is-visible');
            return;
        }
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    aboutSec.classList.add('is-visible');
                } else {
                    aboutSec.classList.remove('is-visible');
                }
            });
        }, { threshold: 0.22 });
        observer.observe(aboutSec);
    })();
</script>
@endif

<script>
    function link(link){
        window.location.href = link
    }
</script>

@endsection

