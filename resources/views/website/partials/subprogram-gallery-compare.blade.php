@if(!empty($galeri) && count($galeri))
@php
    $galleryLabel = trim((string) ($galleryTitle ?? 'Program')) ?: 'Program';
    $normGaleri = [];
    foreach ($galeri as $item) {
        if (empty($item['src'])) {
            continue;
        }
        $caption = !empty($item['judul'])
            ? $item['judul']
            : (!empty($item['caption'])
                ? $item['caption']
                : (!empty($item['alt']) ? $item['alt'] : 'Dokumentasi ' . $galleryLabel));
        $sub = !empty($item['sub']) ? $item['sub'] : $galleryLabel . ' • LAZ Graha Dhuafa Indonesia';
        $normGaleri[] = [
            'src'     => $item['src'],
            'caption' => $caption,
            'sub'     => $sub,
        ];
    }

    $baseCount = count($normGaleri);
    $archItems = [];
    $bentoItems = [];

    if ($baseCount > 0) {
        for ($i = 0; $i < 5; $i++) {
            $archItems[] = $normGaleri[$i % $baseCount];
        }

        for ($i = 0; $i < 9; $i++) {
            $bentoItems[] = $normGaleri[$i % $baseCount];
        }
    }
@endphp

@if($baseCount > 0)
<style>
    /* ================= Galeri Polaroid Arch Exhibition Showcase ================= */
    .sgc-exhibition-section {
        position: relative;
        z-index: 20;
        background: #f5f6f7;
        border-top: 1px solid #e5ebe7;
        padding: 96px 16px 108px;
        overflow: hidden;
        font-family: 'Manrope', sans-serif;
    }

    .sgc-exhibition__wrap {
        max-width: 1440px;
        width: 100%;
        margin: 0 auto;
        padding: 0 28px;
    }

    .sgc-arch-stage {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        align-items: start;
        gap: clamp(18px, 2.2vw, 32px);
        padding: 20px 0 96px;
    }

    .sgc-polaroid {
        display: block;
        width: 100%;
        min-width: 0;
        background: #ffffff;
        border: 0;
        border-radius: 4px;
        padding: 13px 13px 20px;
        box-shadow: 0 18px 36px -18px rgba(15, 23, 42, 0.22);
        text-align: left;
        cursor: pointer;
        transition: transform 0.42s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.42s ease;
    }

    .sgc-polaroid[data-arch="0"] {
        transform: translateY(58px) rotate(-12deg);
    }

    .sgc-polaroid[data-arch="1"] {
        transform: translateY(18px) rotate(-6deg);
    }

    .sgc-polaroid[data-arch="2"] {
        transform: translateY(0) rotate(0deg);
        z-index: 2;
    }

    .sgc-polaroid[data-arch="3"] {
        transform: translateY(18px) rotate(6deg);
    }

    .sgc-polaroid[data-arch="4"] {
        transform: translateY(58px) rotate(12deg);
    }

    .sgc-polaroid:hover {
        box-shadow: 0 26px 48px -18px rgba(15, 23, 42, 0.28);
        z-index: 5;
    }

    .sgc-polaroid[data-arch="0"]:hover { transform: translateY(48px) rotate(-10deg) scale(1.03); }
    .sgc-polaroid[data-arch="1"]:hover { transform: translateY(10px) rotate(-4deg) scale(1.03); }
    .sgc-polaroid[data-arch="2"]:hover { transform: translateY(-8px) rotate(0deg) scale(1.03); }
    .sgc-polaroid[data-arch="3"]:hover { transform: translateY(10px) rotate(4deg) scale(1.03); }
    .sgc-polaroid[data-arch="4"]:hover { transform: translateY(48px) rotate(10deg) scale(1.03); }

    .sgc-polaroid__img-wrap {
        display: block;
        width: 100%;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        background: #e9ecea;
        margin-bottom: 16px;
    }

    .sgc-polaroid__img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .sgc-polaroid__title {
        display: block;
        font-family: 'Manrope', sans-serif;
        font-size: 13.5px;
        font-weight: 700;
        line-height: 1.38;
        color: #111827;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 5px;
    }

    .sgc-polaroid__sub {
        display: block;
        font-family: 'Manrope', sans-serif;
        font-size: 11.5px;
        font-weight: 500;
        line-height: 1.35;
        color: #6b7280;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sgc-arch-center {
        position: relative;
        z-index: 3;
        max-width: 560px;
        margin: 44px auto 0;
        padding: 0 12px;
        text-align: center;
    }

    .sgc-arch-title {
        margin: 0 0 18px;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(28px, 3.4vw, 44px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.03em;
        color: #0e1111;
    }

    .sgc-arch-sub {
        margin: 0 auto 30px;
        max-width: 480px;
        font-size: 14.5px;
        line-height: 1.7;
        color: #4b5563;
    }

    .sgc-arch-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 13px 24px;
        border: 0;
        border-radius: 4px;
        background: #0d0f10;
        color: #ffffff;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 12px 24px -12px rgba(0, 0, 0, 0.45);
        transition: background 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease;
    }

    .sgc-arch-btn:hover,
    .sgc-arch-btn:focus-visible {
        background: #0b5d3b;
        transform: translateY(-2px);
        box-shadow: 0 16px 30px -12px rgba(11, 93, 59, 0.4);
        outline: none;
    }

    /* ================= Gallery Popup Modal (3-Row Editorial Asymmetric Bento Grid) ================= */
    .sgc-modal {
        position: fixed;
        inset: 0;
        z-index: 9990;
        background: rgba(11, 20, 15, 0.72);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 28px 20px;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.28s ease, visibility 0.28s ease;
    }

    .sgc-modal.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .sgc-modal__sheet {
        position: relative;
        width: 100%;
        max-width: 1200px;
        max-height: 90vh;
        overflow-y: auto;
        background: #f6f6f3;
        border-radius: 16px;
        padding: 36px 36px 44px;
        box-shadow: 0 32px 72px -18px rgba(0, 0, 0, 0.45);
        transform: translateY(18px) scale(0.98);
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .sgc-modal.is-open .sgc-modal__sheet {
        transform: translateY(0) scale(1);
    }

    .sgc-modal__topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 28px;
    }

    .sgc-bento__eyebrow {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .sgc-bento__line {
        display: inline-block;
        width: 34px;
        height: 1.5px;
        background: #161816;
        flex-shrink: 0;
    }

    .sgc-bento__heading {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(24px, 2.8vw, 34px);
        font-weight: 300;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #161816;
        line-height: 1.1;
    }

    .sgc-modal__close {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 1px solid #d7dcd7;
        background: #ffffff;
        color: #161816;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.22s ease, color 0.22s ease, transform 0.22s ease;
    }

    .sgc-modal__close:hover,
    .sgc-modal__close:focus-visible {
        background: #0d0f10;
        border-color: #0d0f10;
        color: #ffffff;
        transform: rotate(90deg);
        outline: none;
    }

    .sgc-bento__rows {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .sgc-bento__row {
        display: grid;
        gap: 16px;
    }

    .sgc-bento__row--1 {
        grid-template-columns: 1fr 1.65fr 1.25fr;
    }

    .sgc-bento__row--2 {
        grid-template-columns: 1.45fr 1.15fr 0.95fr;
    }

    .sgc-bento__row--3 {
        grid-template-columns: 1.15fr 1.55fr 1.2fr;
    }

    .sgc-bento__card {
        position: relative;
        height: 270px;
        border-radius: 2px;
        overflow: hidden;
        background: #e9ebe6;
        cursor: pointer;
        border: 0;
        padding: 0;
        text-align: left;
        display: block;
        width: 100%;
    }

    .sgc-bento__card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .sgc-bento__card:hover img {
        transform: scale(1.04);
    }

    .sgc-bento__scrim {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 46%;
        background: linear-gradient(180deg, rgba(16, 22, 18, 0) 0%, rgba(16, 22, 18, 0.64) 100%);
        backdrop-filter: blur(1px);
        -webkit-backdrop-filter: blur(1px);
        pointer-events: none;
    }

    .sgc-bento__caption {
        position: absolute;
        left: 16px;
        right: 16px;
        bottom: 14px;
        z-index: 2;
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: 13.5px;
        font-weight: 400;
        line-height: 1.4;
        color: #ffffff;
        text-shadow: 0 1px 6px rgba(0, 0, 0, 0.25);
    }

    /* Individual Image Zoom Lightbox (above modal) */
    .sgc-lightbox {
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(11, 20, 15, 0.86);
        backdrop-filter: blur(6px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.25s ease, visibility 0.25s ease;
    }

    .sgc-lightbox.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .sgc-lightbox__dialog {
        position: relative;
        max-width: 860px;
        width: 100%;
        background: #ffffff;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 28px 64px -18px rgba(0, 0, 0, 0.55);
    }

    .sgc-lightbox__close {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 0;
        background: rgba(12, 18, 15, 0.72);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .sgc-lightbox__img {
        width: 100%;
        max-height: 72vh;
        object-fit: cover;
        display: block;
    }

    .sgc-lightbox__cap {
        margin: 0;
        padding: 18px 22px;
        font-family: 'Manrope', sans-serif;
        font-size: 15px;
        font-weight: 600;
        color: #0b2b1e;
    }

    @media (max-width: 991px) {
        .sgc-exhibition__wrap {
            padding: 0 16px;
        }

        .sgc-arch-stage {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            padding-bottom: 40px;
        }

        .sgc-polaroid[data-arch="0"],
        .sgc-polaroid[data-arch="4"] {
            display: none;
        }

        .sgc-polaroid[data-arch="1"] { transform: translateY(16px) rotate(-6deg); }
        .sgc-polaroid[data-arch="2"] { transform: translateY(0) rotate(0deg); }
        .sgc-polaroid[data-arch="3"] { transform: translateY(16px) rotate(6deg); }

        .sgc-arch-center {
            margin-top: 24px;
        }

        .sgc-modal__sheet {
            padding: 26px 22px 32px;
        }

        .sgc-bento__row--1,
        .sgc-bento__row--2,
        .sgc-bento__row--3 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .sgc-bento__card {
            height: 230px;
        }
    }

    @media (max-width: 575px) {
        .sgc-exhibition-section {
            padding: 64px 16px 72px;
        }

        .sgc-exhibition__wrap {
            padding: 0;
        }

        .sgc-arch-stage {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            padding-bottom: 24px;
        }

        .sgc-polaroid {
            transform: none !important;
        }

        .sgc-polaroid[data-arch="0"] {
            display: block;
        }

        .sgc-polaroid[data-arch="4"] {
            display: none;
        }

        .sgc-modal {
            padding: 14px 10px;
        }

        .sgc-modal__sheet {
            padding: 20px 16px 24px;
            border-radius: 12px;
        }

        .sgc-bento__row--1,
        .sgc-bento__row--2,
        .sgc-bento__row--3 {
            grid-template-columns: 1fr;
        }

        .sgc-bento__card {
            height: 220px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sgc-polaroid,
        .sgc-modal,
        .sgc-modal__sheet,
        .sgc-bento__card img {
            transition: none !important;
        }
    }
</style>

{{-- Polaroid Arch Exhibition Showcase -> Klik View Gallery untuk buka Popup 3 Baris --}}
<section class="sgc-exhibition-section" id="galeri-exhibition" aria-label="Pameran Galeri {{ $galleryLabel }}">
    <div class="sgc-exhibition__wrap">
        <div class="sgc-arch-stage">
            @foreach($archItems as $aIdx => $aItem)
                <button type="button"
                        class="sgc-polaroid"
                        data-arch="{{ $aIdx }}"
                        data-sgc-open-modal
                        aria-label="Lihat galeri {{ $aItem['caption'] }}">
                    <span class="sgc-polaroid__img-wrap">
                        <img src="{{ $aItem['src'] }}" alt="{{ $aItem['caption'] }}" loading="lazy"/>
                    </span>
                    <span class="sgc-polaroid__title">{{ $aItem['caption'] }}</span>
                    <span class="sgc-polaroid__sub">{{ $aItem['sub'] }}</span>
                </button>
            @endforeach
        </div>

        <div class="sgc-arch-center">
            <h2 class="sgc-arch-title">Jejak Kebaikan<br/>Program {{ $galleryLabel }}</h2>
            <p class="sgc-arch-sub">
                Dokumentasi nyata penyaluran amanah bersama LAZ Graha Dhuafa Indonesia.
            </p>
            <button type="button" class="sgc-arch-btn" id="sgcOpenGalleryModal" data-sgc-open-modal>
                <span>View Gallery</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="7" y1="17" x2="17" y2="7"/>
                    <polyline points="7 7 17 7 17 17"/>
                </svg>
            </button>
        </div>
    </div>
</section>

{{-- Popup Modal: 3-Row Editorial Asymmetric Bento Grid --}}
<div class="sgc-modal" id="sgcGalleryModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="sgcModalHeading">
    <div class="sgc-modal__sheet">
        <div class="sgc-modal__topbar">
            <div class="sgc-bento__eyebrow">
                <span class="sgc-bento__line" aria-hidden="true"></span>
                <h2 class="sgc-bento__heading" id="sgcModalHeading">GALERI</h2>
            </div>

            <button type="button" class="sgc-modal__close" id="sgcCloseGalleryModal" aria-label="Tutup galeri">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <div class="sgc-bento__rows">
            @for($rowIdx = 0; $rowIdx < 3; $rowIdx++)
                <div class="sgc-bento__row sgc-bento__row--{{ $rowIdx + 1 }}">
                    @for($colIdx = 0; $colIdx < 3; $colIdx++)
                        @php $bItem = $bentoItems[$rowIdx * 3 + $colIdx]; @endphp
                        <button type="button"
                                class="sgc-bento__card"
                                data-sgc-bento-src="{{ $bItem['src'] }}"
                                data-sgc-bento-cap="{{ $bItem['caption'] }}">
                            <img src="{{ $bItem['src'] }}" alt="{{ $bItem['caption'] }}" loading="lazy"/>
                            <span class="sgc-bento__scrim" aria-hidden="true"></span>
                            <p class="sgc-bento__caption">{{ $bItem['caption'] }}</p>
                        </button>
                    @endfor
                </div>
            @endfor
        </div>
    </div>
</div>

{{-- Zoom Lightbox for Clicking an Item Inside the Modal --}}
<div class="sgc-lightbox" id="sgcLightbox" aria-hidden="true" role="dialog" aria-modal="true">
    <div class="sgc-lightbox__dialog">
        <button type="button" class="sgc-lightbox__close" id="sgcLightboxClose" aria-label="Tutup pratinjau">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"/>
                <line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>
        <img src="" alt="" class="sgc-lightbox__img" id="sgcLightboxImg"/>
        <p class="sgc-lightbox__cap" id="sgcLightboxCap"></p>
    </div>
</div>

<script>
(function () {
    /* Polaroid Arch -> 3-Row Editorial Bento Modal + Lightbox */
    var modal = document.getElementById('sgcGalleryModal');
    var modalTriggers = document.querySelectorAll('[data-sgc-open-modal]');
    var modalCloseBtn = document.getElementById('sgcCloseGalleryModal');
    var bentoCards = document.querySelectorAll('[data-sgc-bento-src]');
    var lb = document.getElementById('sgcLightbox');
    var lbImg = document.getElementById('sgcLightboxImg');
    var lbCap = document.getElementById('sgcLightboxCap');
    var lbClose = document.getElementById('sgcLightboxClose');

    function openModal() {
        if (!modal) return;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function openLb(src, cap) {
        if (!lb) return;
        if (lbImg) {
            lbImg.src = src;
            lbImg.alt = cap || '';
        }
        if (lbCap) lbCap.textContent = cap || '';
        lb.classList.add('is-open');
        lb.setAttribute('aria-hidden', 'false');
    }

    function closeLb() {
        if (!lb) return;
        lb.classList.remove('is-open');
        lb.setAttribute('aria-hidden', 'true');
    }

    modalTriggers.forEach(function (btn) {
        btn.addEventListener('click', openModal);
    });

    if (modalCloseBtn) {
        modalCloseBtn.addEventListener('click', closeModal);
    }

    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
    }

    bentoCards.forEach(function (btn) {
        btn.addEventListener('click', function () {
            openLb(
                btn.getAttribute('data-sgc-bento-src') || '',
                btn.getAttribute('data-sgc-bento-cap') || ''
            );
        });
    });

    if (lbClose) lbClose.addEventListener('click', closeLb);
    if (lb) {
        lb.addEventListener('click', function (e) {
            if (e.target === lb) closeLb();
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        if (lb && lb.classList.contains('is-open')) {
            closeLb();
        } else if (modal && modal.classList.contains('is-open')) {
            closeModal();
        }
    });
})();
</script>
@endif
@endif
