@if(!empty($dokItems) && count($dokItems))
@php
    $stackTitle = $galleryTitle ?? ('Galeri Program ' . ($programTitle ?? ''));
    $programLabel = trim((string) ($programTitle ?? 'Program')) ?: 'Program';
@endphp
<style>
    /* ================= Galeri 3D Cover Flow + Thumbnail Dock ================= */
    .pstack-section {
        position: relative;
        z-index: 20;
        background: white;
        padding: 88px 24px 96px;
        overflow: hidden;
        font-family: 'Manrope', sans-serif;
    }

    .pstack-head {
        max-width: 1140px;
        margin: 0 auto 42px;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
    }

    .pstack-kicker {
        display: inline-block;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #00875A;
        margin-bottom: 10px;
    }

    .pstack-title {
        margin: 0;
        font-size: clamp(26px, 3vw, 38px);
        font-weight: 800;
        line-height: 1.18;
        letter-spacing: -0.025em;
        color: #111827;
    }

    .pstack-sub {
        margin: 0;
        max-width: 390px;
        font-size: 14px;
        line-height: 1.6;
        color: #4b5563;
        text-align: right;
    }

    .pstack-wrap {
        position: relative;
        max-width: 1080px;
        margin: 0 auto;
    }

    /* Animasi B: 3D Cover Flow Perspective */
    .pstack-stage {
        position: relative;
        height: 440px;
        width: 100%;
        user-select: none;
        touch-action: pan-y;
        perspective: 1200px;
        transform-style: preserve-3d;
    }

    .pstack-card {
        position: absolute;
        top: 50%;
        left: 50%;
        width: min(700px, 82vw);
        height: 405px;
        padding: 3px;
        border-radius: 21px;
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(0, 135, 90, 0.16);
        box-shadow: 0 24px 52px -18px rgba(10, 35, 22, 0.3);
        transition: transform 0.68s cubic-bezier(0.22, 1, 0.36, 1),
                    opacity 0.58s ease,
                    filter 0.58s ease,
                    box-shadow 0.5s ease;
        cursor: pointer;
        will-change: transform, opacity;
        backface-visibility: hidden;
    }

    .pstack-card[data-pos="0"] {
        cursor: grab;
        transform: translate3d(-50%, -50%, 0) scale(1) rotateY(0deg);
        z-index: 5;
        opacity: 1;
        filter: none;
    }

    .pstack-card[data-pos="0"]:active {
        cursor: grabbing;
    }

    .pstack-card[data-pos="1"] {
        transform: translate3d(calc(-50% + 145px), -50%, -115px) scale(0.88) rotateY(-22deg);
        z-index: 4;
        opacity: 0.9;
        filter: brightness(0.84);
    }

    .pstack-card[data-pos="-1"] {
        transform: translate3d(calc(-50% - 145px), -50%, -115px) scale(0.88) rotateY(22deg);
        z-index: 4;
        opacity: 0.9;
        filter: brightness(0.84);
    }

    .pstack-card[data-pos="2"] {
        transform: translate3d(calc(-50% + 235px), -50%, -220px) scale(0.76) rotateY(-34deg);
        z-index: 3;
        opacity: 0.52;
        filter: brightness(0.72);
    }

    .pstack-card[data-pos="-2"] {
        transform: translate3d(calc(-50% - 235px), -50%, -220px) scale(0.76) rotateY(34deg);
        z-index: 3;
        opacity: 0.52;
        filter: brightness(0.72);
    }

    .pstack-card[data-pos="hidden"] {
        transform: translate3d(-50%, -50%, -320px) scale(0.65) rotateY(0deg);
        z-index: 1;
        opacity: 0;
        pointer-events: none;
    }

    .pstack-card__frame {
        position: relative;
        width: 100%;
        height: 100%;
        border-radius: 18px;
        overflow: hidden;
        background: #0f291e;
    }

    .pstack-card__frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        pointer-events: none;
    }

    .pstack-card__frame::after {
        content: "";
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse at center, rgba(4, 18, 12, 0) 38%, rgba(4, 18, 12, 0.56) 100%),
            linear-gradient(180deg, rgba(4, 18, 12, 0.1) 0%, rgba(4, 18, 12, 0) 44%, rgba(4, 18, 12, 0.84) 100%);
        pointer-events: none;
    }

    /* Informasi minimal & penomoran di sudut bawah di atas vignette */
    .pstack-corner {
        position: absolute;
        left: 24px;
        right: 24px;
        bottom: 22px;
        z-index: 3;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        transition: opacity 0.35s ease;
    }

    .pstack-card:not([data-pos="0"]) .pstack-corner {
        opacity: 0;
        pointer-events: none;
    }

    .pstack-corner__left {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
        min-width: 0;
    }

    .pstack-corner__title {
        margin: 0;
        font-size: 19px;
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -0.015em;
        color: #ffffff;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.45);
    }

    .pstack-corner__link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.86) !important;
        text-decoration: none !important;
        text-shadow: 0 1px 8px rgba(0, 0, 0, 0.4);
        transition: color 0.2s ease;
    }

    .pstack-corner__link:hover {
        color: #6ee7b7 !important;
    }

    .pstack-corner__link svg {
        width: 14px;
        height: 14px;
        transition: transform 0.2s ease;
    }

    .pstack-corner__link:hover svg {
        transform: translateX(3px);
    }

    .pstack-corner__index {
        flex-shrink: 0;
        display: inline-flex;
        align-items: baseline;
        gap: 5px;
        font-variant-numeric: tabular-nums;
        letter-spacing: 0.04em;
        color: rgba(255, 255, 255, 0.65);
        font-size: 12.5px;
        font-weight: 600;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.45);
    }

    .pstack-corner__index strong {
        color: #ffffff;
        font-size: 16px;
        font-weight: 800;
    }

    /* Navigasi 1: Thumbnail Dock Melayang */
    .pstack-controls {
        display: flex;
        justify-content: center;
        margin-top: 28px;
    }

    .pstack-dock {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 7px 9px;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid #d9e7de;
        box-shadow: 0 16px 36px -14px rgba(15, 23, 42, 0.18);
        max-width: 100%;
    }

    .pstack-dock-btn {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        border: none;
        background: #f2f7f4;
        color: #14532d;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .pstack-dock-btn:hover {
        background: #00875A;
        color: #ffffff;
        transform: translateY(-1px);
    }

    .pstack-dock-btn svg {
        width: 16px;
        height: 16px;
    }

    .pstack-thumbs {
        display: flex;
        align-items: center;
        gap: 7px;
        overflow-x: auto;
        scrollbar-width: none;
        padding: 2px;
    }

    .pstack-thumbs::-webkit-scrollbar {
        display: none;
    }

    .pstack-thumb {
        position: relative;
        width: 54px;
        height: 38px;
        padding: 0;
        border-radius: 9px;
        overflow: hidden;
        border: 2px solid transparent;
        background: #e5ece7;
        cursor: pointer;
        opacity: 0.52;
        flex-shrink: 0;
        transition: opacity 0.25s ease, transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .pstack-thumb:hover {
        opacity: 0.85;
        transform: translateY(-1px);
    }

    .pstack-thumb.is-active {
        opacity: 1;
        border-color: #00875A;
        transform: scale(1.06);
        box-shadow: 0 6px 14px -4px rgba(0, 135, 90, 0.35);
    }

    .pstack-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    @media (max-width: 991px) {
        .pstack-head {
            flex-direction: column;
            align-items: flex-start;
        }

        .pstack-sub {
            max-width: none;
            text-align: left;
        }
    }

    @media (max-width: 767px) {
        .pstack-section {
            padding: 64px 18px 72px;
        }

        .pstack-stage {
            height: 350px;
        }

        .pstack-card {
            width: min(560px, 88vw);
            height: 325px;
        }

        .pstack-card[data-pos="1"] {
            transform: translate3d(calc(-50% + 52px), -50%, -90px) scale(0.9) rotateY(-14deg);
        }

        .pstack-card[data-pos="-1"] {
            transform: translate3d(calc(-50% - 52px), -50%, -90px) scale(0.9) rotateY(14deg);
        }

        .pstack-card[data-pos="2"],
        .pstack-card[data-pos="-2"] {
            opacity: 0;
            pointer-events: none;
        }

        .pstack-corner {
            left: 18px;
            right: 18px;
            bottom: 18px;
        }

        .pstack-corner__title {
            font-size: 16px;
        }

        .pstack-corner__link {
            font-size: 12.5px;
        }

        .pstack-dock {
            gap: 6px;
            padding: 6px;
        }

        .pstack-dock-btn {
            width: 34px;
            height: 34px;
        }

        .pstack-thumb {
            width: 42px;
            height: 30px;
        }
    }
</style>

<section class="pstack-section" id="galeri-program">
    <div class="pstack-head">
        <div>
            <h2 class="pstack-title">{{ $stackTitle }}</h2>
        </div>
        <p class="pstack-sub">
            Potret nyata implementasi program kami.
        </p>
    </div>

    <div class="pstack-wrap" id="programStackCarousel">
        <div class="pstack-stage" data-pstack-stage>
            @foreach($dokItems as $gIdx => $g)
                @php
                    $gCaption = trim((string) ($g['caption'] ?? 'Dokumentasi Kegiatan'));
                    $gSubProg = trim((string) ($g['tag'] ?? $programLabel));
                    $gUrl     = trim((string) ($g['url'] ?? ''));
                @endphp
                <div class="pstack-card" data-stack-index="{{ $gIdx }}" data-pos="hidden">
                    <div class="pstack-card__frame">
                        <img src="{{ $g['src'] }}" alt="{{ $gCaption }}" loading="lazy" draggable="false"/>

                        <div class="pstack-corner">
                            <div class="pstack-corner__left">
                                <p class="pstack-corner__title">{{ $gSubProg }}</p>

                                @if($gUrl !== '')
                                    <a href="{{ $gUrl }}"
                                       class="pstack-corner__link"
                                       onclick="event.stopPropagation();">
                                        <span>Lihat lebih detail</span>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>

                            <span class="pstack-corner__index">
                                <strong>{{ str_pad($gIdx + 1, 2, '0', STR_PAD_LEFT) }}</strong>
                                <span>&mdash;</span>
                                <span>{{ str_pad(count($dokItems), 2, '0', STR_PAD_LEFT) }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if(count($dokItems) > 1)
        <div class="pstack-controls">
            <div class="pstack-dock">
                <button type="button" class="pstack-dock-btn" data-pstack-prev aria-label="Foto sebelumnya">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="15 18 9 12 15 6"/>
                    </svg>
                </button>

                <div class="pstack-thumbs" role="tablist" aria-label="Navigasi galeri program">
                    @foreach($dokItems as $gIdx => $g)
                        <button type="button"
                                class="pstack-thumb {{ $gIdx === 0 ? 'is-active' : '' }}"
                                data-pstack-dot="{{ $gIdx }}"
                                aria-label="Foto {{ $gIdx + 1 }}">
                            <img src="{{ $g['src'] }}" alt="" loading="lazy" draggable="false"/>
                        </button>
                    @endforeach
                </div>

                <button type="button" class="pstack-dock-btn" data-pstack-next aria-label="Foto berikutnya">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </button>
            </div>
        </div>
        @endif
    </div>
</section>

<script>
(function () {
    var root = document.getElementById('programStackCarousel');
    if (!root) return;

    var cards   = Array.prototype.slice.call(root.querySelectorAll('.pstack-card'));
    var thumbs  = Array.prototype.slice.call(root.querySelectorAll('[data-pstack-dot]'));
    var prevBtn = root.querySelector('[data-pstack-prev]');
    var nextBtn = root.querySelector('[data-pstack-next]');
    var stageEl = root.querySelector('[data-pstack-stage]');
    var total   = cards.length;
    if (!total) return;

    var current = 0;
    var DURATION = 4800;
    var timer = null;
    var isHovering = false;

    function getOffset(idx, cur, n) {
        var diff = idx - cur;
        if (diff > n / 2) diff -= n;
        if (diff < -n / 2) diff += n;
        return diff;
    }

    function render() {
        cards.forEach(function (card, idx) {
            var off = getOffset(idx, current, total);
            if (off === 0 || off === 1 || off === -1 || off === 2 || off === -2) {
                card.setAttribute('data-pos', String(off));
            } else {
                card.setAttribute('data-pos', 'hidden');
            }
        });

        thumbs.forEach(function (thumb, idx) {
            thumb.classList.toggle('is-active', idx === current);
        });
    }

    function startAuto() {
        stopAuto();
        if (total <= 1 || isHovering) return;
        timer = setInterval(function () {
            current = (current + 1) % total;
            render();
        }, DURATION);
    }

    function stopAuto() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    function go(delta) {
        current = (current + delta + total) % total;
        render();
        startAuto();
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { go(-1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { go(1); });

    thumbs.forEach(function (thumb) {
        thumb.addEventListener('click', function () {
            var idx = parseInt(thumb.getAttribute('data-pstack-dot'), 10);
            if (!isNaN(idx)) {
                current = idx;
                render();
                startAuto();
            }
        });
    });

    cards.forEach(function (card) {
        card.addEventListener('click', function () {
            var idx = parseInt(card.getAttribute('data-stack-index'), 10);
            if (!isNaN(idx) && idx !== current) {
                current = idx;
                render();
                startAuto();
            }
        });
    });

    root.addEventListener('mouseenter', function () {
        isHovering = true;
        stopAuto();
    });

    root.addEventListener('mouseleave', function () {
        isHovering = false;
        startAuto();
    });

    if (stageEl && total > 1) {
        var startX = 0;
        var dragging = false;
        stageEl.addEventListener('pointerdown', function (e) {
            if (e.target.closest('a')) return;
            startX = e.clientX;
            dragging = true;
        });
        window.addEventListener('pointerup', function (e) {
            if (!dragging) return;
            dragging = false;
            var dx = e.clientX - startX;
            if (Math.abs(dx) > 40) {
                go(dx < 0 ? 1 : -1);
            }
        });
    }

    render();
    startAuto();
})();
</script>
@endif
