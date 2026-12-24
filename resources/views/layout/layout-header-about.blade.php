@php
    $isHome = request()->is('/');
@endphp
<div class="gdi-header-shell {{ $isHome ? 'gdi-header-shell--home' : '' }}" id="gdiHeaderShell">
@if(App\Helper::getThemeSetting('show_topbar', true))
<div class="main-header-two__top">
    <div class="main-header-two__top-inner">
        <div class="main-header-two__top-left">
            @php
                $contact = App\Helper::displayContact();
            @endphp
            <ul class="list-unstyled main-header-two__contact-list">
                @if($contact['inst_addr'])
                <li>
                    <div class="icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="text">
                        <p>{{$contact['inst_addr']}}</p>
                    </div>
                </li>
                @endif

                @if($contact['inst_email'])
                <li>
                    <div class="icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="text">
                        <p><a href="mailto:{{ $contact['inst_email'] }}">{{ $contact['inst_email'] }}</a></p>
                    </div>
                </li>
                @endif
            </ul>
        </div>
        <div class="main-header-two__top-right">
            @php
                $socialMedia = App\Helper::displaySocialMedia();
            @endphp

            @if($socialMedia)
            <div class="main-header-two__social">
                @foreach($socialMedia as $sm)
                    <a href="{{ $sm->url }}"><i class="{{ $sm->classname }}"></i></a>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endif
<div class="gdi-nav-placeholder" id="gdiNavPlaceholder">
    <nav class="main-menu main-menu-two" id="gdiMainNav">
        <div class="main-menu-two__wrapper">
            <div class="main-menu-two__wrapper-inner d-flex justify-content-between align-items-center">
                <!-- Logo Graha Dhuafa Indonesia -->
                <div class="main-menu-two__left">
                    <div class="main-menu-two__logo">
                        <a href="{{ url('/') }}" class="gdi-logo-link" aria-label="Graha Dhuafa Indonesia">
                            <img src="{{ asset('website/assets/images/custom/logo_gdi_long.png') }}" alt="Graha Dhuafa Indonesia">
                        </a>
                    </div>
                </div>
                <!-- Menu nav + tombol Zakat Sekarang -->
                <div class="main-menu-two__main-menu-box d-flex align-items-center">
                    @include('layout.layout-menu')
                </div>
            </div>
        </div>
    </nav>
</div>
</div>

<style>
    /* === LAZ GDI Custom: unifikasi warna header, topbar & sidebar hijau === */
    .main-header-two__top,
    .main-menu-two,
    .stricky-header.main-menu-two,
    .mobile-nav__content {
        background-color: #00875A;
    }

    @font-face {
        font-family: 'Handflair';
        src: url('{{ asset("website/assets/fonts/Handflair.ttf") }}?v={{ time() }}') format('truetype');
        font-weight: normal;
        font-style: normal;
    }
    @font-face {
        font-family: 'Black';
        src: url('{{ asset("website/assets/fonts/Overlays.otf") }}?v={{ time() }}') format('opentype');
        font-weight: normal;
        font-style: normal;
    }


    .main-menu .main-menu__list > li > ul > li > a .font-handflair,
    .mobile-nav__content .font-handflair,
    .font-handflair {
        font-family: 'Black', cursive !important;
        font-size: 16px !important;    
        font-weight: normal !important;   
        display: inline-block;
        margin-left: 6px;
        color: #00875A;
    }

    .page-header__inner h2 .font-banner,
    .page-header h2 .font-banner {
        font-family: 'Handflair', cursive !important;
        font-size: 50px !important;       
        font-weight: normal !important;
        color: #ffffff !important;
        display: inline-block;
        margin-left: -12px;
        color: #fc804c !important;
        vertical-align: middle;
    }

        .mobile-nav__content .font-handflair {
        color: #ffffff !important;  
        font-size: 16px !important;  
        margin-left: -1px !important;
    }

    .mobile-nav__content .main-menu__list li a {
        justify-content: flex-start !important;
        gap: 6px !important;
    }
    .mobile-nav__content .main-menu__list li a button {
        margin-left: auto !important;
    }

    /* === LAZ GDI Custom: Konsep 2 — Transparent-to-Solid Full-Width Navbar === */
    .main-header-two {
        position: relative;
        z-index: 999;
    }

    /* Nonaktifkan clone stricky-header bawaan template agar tidak tumpang tindih */
    .stricky-header {
        display: none !important;
    }

    .main-header-two__top-inner {
        padding: 5px 40px;
    }

    .gdi-header-shell--home {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        z-index: 999;
        background: linear-gradient(180deg, rgba(6, 22, 15, 0.56) 0%, rgba(6, 22, 15, 0.22) 65%, rgba(6, 22, 15, 0) 100%);
    }

    .gdi-header-shell--home .main-header-two__top {
        background-color: transparent !important;
        border-bottom: none;
    }

    .gdi-nav-placeholder {
        position: relative;
        width: 100%;
        background-color: #00875A;
    }

    .gdi-header-shell--home .gdi-nav-placeholder {
        background-color: transparent;
    }

    .main-menu-two {
        position: relative;
        width: 100%;
        background-color: transparent !important;
    }

    .main-menu-two__wrapper {
        width: 100%;
        display: block;
    }

    /* Hapus garis putih tipis 1px bawaan qrowd.css */
    .main-menu-two__wrapper::before {
        display: none !important;
        content: none !important;
    }

    .main-menu-two__wrapper-inner {
        width: 100%;
        padding: 10px 40px;
        background-color: #00875A;
        border: none;
        box-shadow: none;
        transition:
            padding 0.35s cubic-bezier(0.22, 1, 0.36, 1),
            background-color 0.35s ease,
            box-shadow 0.35s ease;
    }

    /* Di homepage saat di atas hero: transparan menyatu */
    .gdi-header-shell--home .main-menu-two__wrapper-inner {
        background-color: transparent;
        box-shadow: none;
    }

    /* Logo penuh proporsional */
    .main-menu-two__logo {
        padding: 4px 0;
        display: flex;
        align-items: center;
    }

    .gdi-logo-link {
        display: inline-flex;
        align-items: center;
    }

    .gdi-logo-link img {
        display: block;
        height: 48px !important;
        width: auto !important;
        transition: height 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .main-menu-two .main-menu__list > li,
    .stricky-header .main-menu__list > li {
        padding-top: 8px;
        padding-bottom: 8px;
        transition: padding 0.35s ease;
    }

    .main-menu-two .main-menu__list > li > a {
        font-size: 15.5px;
        font-weight: 600;
        transition: color 0.25s ease;
    }

    .main-menu-two .main-menu__list > li + li,
    .stricky-header .main-menu__list > li + li {
        margin-left: 30px;
    }

    /* Highlight menu: garis tipis oranye 2px HANYA saat aktif / dibuka / diklik */
    .main-menu-two .main-menu__list > li > a::before {
        content: "" !important;
        position: absolute !important;
        left: 0 !important;
        right: 0 !important;
        bottom: -2px !important;
        top: auto !important;
        height: 2px !important;
        border-radius: 999px !important;
        background-color: #fe7f4c !important;
        transform: scaleX(0) !important;
        transform-origin: center !important;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1) !important;
    }

    .main-menu-two .main-menu__list > li:hover > a::before {
        transform: scaleX(0) !important;
    }

    .main-menu-two .main-menu__list > li.current > a::before,
    .main-menu-two .main-menu__list > li > a:active::before,
    .main-menu-two .main-menu__list > li > a:focus-visible::before {
        transform: scaleX(1) !important;
    }

    /* Dropdown tanpa border radius */
    .main-menu-two .main-menu__list > li > ul.shadow-box {
        border-radius: 0 !important;
        overflow: hidden;
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.16);
    }

    /* Tombol CTA Zakat Sekarang: warna asli tema (#fe7f4c) */
    .main-menu-two .main-menu__list > li.button {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        display: flex;
        align-items: center;
    }

    .main-menu-two .main-menu__list > li.button .thm-btn {
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 44px;
        line-height: 44px;
        border-radius: 999px !important;
        background-color: #fe7f4c !important;
        color: #ffffff !important;
        padding: 0 26px !important;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.01em;
        box-shadow: 0 4px 14px rgba(254, 127, 76, 0.28);
        transition:
            background-color 0.32s ease,
            box-shadow 0.32s ease,
            transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
            height 0.35s ease,
            line-height 0.35s ease;
    }

    .main-menu-two .main-menu__list > li.button .thm-btn::before {
        content: "";
        position: absolute;
        top: 0;
        left: -120%;
        width: 70%;
        height: 100%;
        background: linear-gradient(
            115deg,
            rgba(255, 255, 255, 0) 0%,
            rgba(255, 255, 255, 0.28) 50%,
            rgba(255, 255, 255, 0) 100%
        );
        transform: skewX(-20deg);
        transition: left 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        pointer-events: none;
    }

    .main-menu-two .main-menu__list > li.button .thm-btn:hover {
        background-color: #f06d38 !important;
        color: #ffffff !important;
        box-shadow: 0 10px 24px rgba(254, 127, 76, 0.38);
        transform: translateY(-1px);
    }

    .main-menu-two .main-menu__list > li.button .thm-btn:hover::before {
        left: 145%;
    }

    .main-menu-two__main-menu-box {
        margin-left: auto;
        display: flex;
        align-items: center;
    }

    /* === State Saat Di-scroll: Full-Width Solid Hijau GDI === */
    @if(App\Helper::getThemeSetting('sticky_navbar', true))
    .main-menu-two.is-scrolled {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 999;
    }

    .main-menu-two.is-scrolled .main-menu-two__wrapper-inner,
    .gdi-header-shell--home .main-menu-two.is-scrolled .main-menu-two__wrapper-inner {
        padding: 12px 40px;
        background-color: rgba(0, 135, 90, 0.96);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        box-shadow: 0 8px 26px rgba(0, 35, 22, 0.22);
    }

    .main-menu-two.is-scrolled .gdi-logo-link img {
        height: 48px !important;
    }

    .main-menu-two.is-scrolled .main-menu__list > li {
        padding-top: 8px;
        padding-bottom: 8px;
    }

    .main-menu-two.is-scrolled .main-menu__list > li.button .thm-btn {
        height: 44px;
        line-height: 44px;
    }

    @media (max-width: 991px) {
        .main-menu-two__wrapper-inner,
        .main-menu-two.is-scrolled .main-menu-two__wrapper-inner,
        .gdi-header-shell--home .main-menu-two.is-scrolled .main-menu-two__wrapper-inner {
            padding: 8px 20px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .main-menu-two__wrapper-inner,
        .gdi-logo-link img,
        .main-menu-two .main-menu__list > li,
        .main-menu-two .main-menu__list > li.button .thm-btn {
            transition: none !important;
        }
    }
    @endif
</style>

@if(App\Helper::getThemeSetting('sticky_navbar', true))
<script>
    (function () {
        const nav = document.getElementById('gdiMainNav');
        const placeholder = document.getElementById('gdiNavPlaceholder');
        const topEl = document.querySelector('.main-header-two__top');
        const isHome = document.getElementById('gdiHeaderShell')?.classList.contains('gdi-header-shell--home');
        if (!nav || !placeholder) return;

        let isScrolled = false;
        let baseHeight = nav.offsetHeight;

        function updatePlaceholder() {
            if (!isScrolled) {
                baseHeight = nav.offsetHeight;
            }
            placeholder.style.height = (isScrolled && !isHome) ? baseHeight + 'px' : '';
        }

        function onScroll() {
            const threshold = topEl ? Math.max(topEl.offsetHeight, 36) : 40;
            const shouldScroll = window.scrollY > threshold;

            if (shouldScroll !== isScrolled) {
                if (shouldScroll) {
                    baseHeight = nav.offsetHeight;
                    if (!isHome) {
                        placeholder.style.height = baseHeight + 'px';
                    }
                    nav.classList.add('is-scrolled');
                } else {
                    nav.classList.remove('is-scrolled');
                    placeholder.style.height = '';
                }
                isScrolled = shouldScroll;
            }
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', updatePlaceholder, { passive: true });
        onScroll();
    })();
</script>
@endif
