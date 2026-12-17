@if(!empty($testimoni))
@php
    $fullQuote = trim((string) ($testimoni['quote'] ?? ''));
    $quoteLead = $fullQuote;
    $quoteRest = '';
    if (preg_match('/^(.+?[.!?])\s+(.+)$/su', $fullQuote, $qParts)) {
        $quoteLead = trim($qParts[1]);
        $quoteRest = trim($qParts[2]);
    }
    $brandLabel = trim((string) ($testimoni['program_name'] ?? 'Graha Dhuafa Indonesia'));
@endphp
<style>
    @keyframes subTestiPhotoBreath {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.03);
        }
        100% {
            transform: scale(1);
        }
    }

    @keyframes subTestiQuoteFloat {
        0%, 100% {
            transform: translateY(0) rotate(0deg);
        }
        50% {
            transform: translateY(-8px) rotate(-3deg);
        }
    }

    @keyframes subTestiClickPulse {
        0% {
            box-shadow: 0 22px 48px -20px rgba(11, 36, 25, 0.32), 0 0 0 0 rgba(255, 255, 255, 0.45);
        }
        100% {
            box-shadow: 0 22px 48px -20px rgba(11, 36, 25, 0.32), 0 0 0 18px rgba(255, 255, 255, 0);
        }
    }

    .sub-testi-section {
        position: relative;
        z-index: 20;
        overflow: hidden;
        padding: 44px 24px 52px;
        background: linear-gradient(135deg, #164b36 0%, #1d5c43 100%);
        font-family: 'Manrope', sans-serif;
    }

    /* Foto penerima manfaat menempel full di sisi kiri section */
    .sub-testi-section__bg {
        position: absolute;
        inset: 0;
        z-index: 1;
        pointer-events: none;
        overflow: hidden;
    }

    .sub-testi-section__bg-img {
        width: 44%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
        transform-origin: center top;
        animation: subTestiPhotoBreath 14s ease-in-out infinite;
        -webkit-mask-image: linear-gradient(90deg, #000 0%, #000 45%, transparent 94%);
        mask-image: linear-gradient(90deg, #000 0%, #000 45%, transparent 94%);
    }

    .sub-testi-section__bg-overlay {
        position: absolute;
        inset: 0;
        background:
            linear-gradient(
                90deg,
                rgba(22, 75, 54, 0.08) 0%,
                rgba(22, 75, 54, 0.34) 26%,
                rgba(22, 75, 54, 0.86) 39%,
                rgba(27, 87, 63, 0.96) 46%,
                rgba(27, 87, 63, 0) 65%
            ),
            linear-gradient(
                180deg,
                rgba(16, 56, 40, 0.38) 0%,
                rgba(16, 56, 40, 0.04) 36%,
                rgba(16, 56, 40, 0.78) 100%
            );
    }

    .sub-testi-inner {
        position: relative;
        z-index: 2;
        max-width: 1120px;
        margin: 0 auto;
        min-height: 410px;
        display: grid;
        grid-template-columns: minmax(0, 0.78fr) minmax(0, 1.22fr);
        gap: 36px;
        align-items: stretch;
        perspective: 1100px;
    }

    .sub-testi-left {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 4px 8px 4px 0;
    }

    .sub-testi-right {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    /* Scroll-reveal bertahap */
    .sub-testi-brand,
    .sub-testi-author,
    .sub-testi-head,
    .sub-testi-quote-box {
        opacity: 0;
        transition:
            opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1),
            transform 0.75s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.4s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .sub-testi-brand {
        transform: translateX(-22px);
        transition-delay: 0.06s;
    }

    .sub-testi-author {
        transform: translateY(22px);
        transition-delay: 0.18s;
    }

    .sub-testi-head {
        margin: 0 0 18px;
        text-align: right;
        transform: translateX(22px);
        transition-delay: 0.12s;
    }

    .sub-testi-quote-box {
        transform: translateX(28px);
        transition-delay: 0.22s;
    }

    .sub-testi-section.is-visible .sub-testi-brand,
    .sub-testi-section.is-visible .sub-testi-author,
    .sub-testi-section.is-visible .sub-testi-head {
        opacity: 1;
        transform: translate3d(0, 0, 0);
    }

    .sub-testi-section.is-visible .sub-testi-quote-box {
        opacity: 1;
        transform: translate3d(0, 0, 0);
        transition-delay: 0s;
    }

    .sub-testi-head__title {
        margin: 0;
        font-size: clamp(24px, 2.7vw, 34px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.025em;
        color: #ffffff;
        text-shadow: 0 2px 14px rgba(0, 0, 0, 0.25);
    }

    /* Logo GDI + garis pemisah + nama sub-program tanpa capsule */
    .sub-testi-brand {
        display: inline-flex;
        align-items: center;
        gap: 12px;
    }

    .sub-testi-brand__logo {
        width: 32px;
        height: 32px;
        object-fit: contain;
        flex-shrink: 0;
        filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.35));
    }

    .sub-testi-brand__divider {
        width: 1px;
        height: 22px;
        background: rgba(255, 255, 255, 0.5);
        flex-shrink: 0;
    }

    .sub-testi-brand__name {
        font-size: 16px;
        font-weight: 700;
        letter-spacing: -0.01em;
        color: #ffffff;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.38);
    }

    .sub-testi-author {
        max-width: 360px;
    }

    .sub-testi-author__name {
        display: block;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.015em;
        color: #ffffff;
        line-height: 1.25;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.4);
    }

    .sub-testi-author__role {
        display: block;
        font-size: 14px;
        font-weight: 500;
        color: rgba(235, 247, 240, 0.9);
        margin-top: 4px;
        line-height: 1.45;
        text-shadow: 0 1px 8px rgba(0, 0, 0, 0.38);
    }

    /* Card dalam: full-height, gradient putih ke mint pastel, 3D tilt & sheen mengikuti kursor */
    .sub-testi-quote-box {
        --mx: 50%;
        --my: 50%;
        --sheen: 0;
        position: relative;
        flex: 1;
        background: linear-gradient(135deg, #ffffff 0%, #d7efe2 55%, #bde4cf 100%);
        border: 1px solid rgba(255, 255, 255, 0.78);
        border-radius: 20px;
        padding: 42px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: 0 22px 48px -20px rgba(11, 36, 25, 0.32);
        overflow: hidden;
        cursor: pointer;
        transform-style: preserve-3d;
        will-change: transform;
    }

    .sub-testi-quote-box::after {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(
            360px circle at var(--mx) var(--my),
            rgba(255, 255, 255, 0.55),
            transparent 65%
        );
        opacity: var(--sheen);
        transition: opacity 0.3s ease;
        pointer-events: none;
        z-index: 0;
    }

    .sub-testi-quote-box.is-pulsing {
        animation: subTestiClickPulse 0.65s ease-out;
    }

    .sub-testi-quote-box__silhouette {
        position: absolute;
        right: -10px;
        bottom: -14px;
        width: 165px;
        height: 165px;
        color: #00875A;
        opacity: 0.08;
        pointer-events: none;
        z-index: 0;
        animation: subTestiQuoteFloat 6s ease-in-out infinite;
    }

    .sub-testi-quote-box__text {
        position: relative;
        z-index: 1;
        margin: 0;
        font-size: clamp(16.5px, 1.55vw, 19px);
        line-height: 1.72;
        letter-spacing: -0.01em;
    }

    .sub-testi-quote-box__lead {
        font-weight: 700;
        color: #133325;
    }

    .sub-testi-quote-box__rest {
        font-weight: 500;
        color: #4f695c;
    }

    @media (max-width: 991px) {
        .sub-testi-inner {
            grid-template-columns: minmax(0, 0.85fr) minmax(0, 1.15fr);
            gap: 24px;
            min-height: 320px;
        }

        .sub-testi-quote-box {
            padding: 32px 28px;
        }
    }

    @media (max-width: 767px) {
        .sub-testi-section {
            padding: 52px 18px 60px;
        }

        .sub-testi-head {
            margin-bottom: 14px;
            text-align: left;
        }

        .sub-testi-section__bg-img {
            width: 100%;
            height: 380px;
            object-position: center top;
            -webkit-mask-image: linear-gradient(180deg, #000 0%, #000 62%, transparent 100%);
            mask-image: linear-gradient(180deg, #000 0%, #000 62%, transparent 100%);
        }

        .sub-testi-section__bg-overlay {
            background: linear-gradient(
                180deg,
                rgba(22, 75, 54, 0.44) 0%,
                rgba(22, 75, 54, 0.12) 38%,
                rgba(22, 75, 54, 0.88) 72%,
                #1b573f 100%
            );
        }

        .sub-testi-inner {
            grid-template-columns: 1fr;
            min-height: 0;
            gap: 20px;
        }

        .sub-testi-left {
            min-height: 280px;
            padding: 4px 0;
        }

        .sub-testi-quote-box {
            padding: 26px 22px;
        }

        .sub-testi-quote-box__silhouette {
            width: 120px;
            height: 120px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sub-testi-section__bg-img,
        .sub-testi-quote-box__silhouette {
            animation: none;
        }
        .sub-testi-brand,
        .sub-testi-author,
        .sub-testi-head,
        .sub-testi-quote-box {
            opacity: 1;
            transform: none;
            transition: none;
        }
    }
</style>

<section class="sub-testi-section" id="testimoni">
    <div class="sub-testi-section__bg" aria-hidden="true">
        <img class="sub-testi-section__bg-img"
             src="{{ $testimoni['photo'] }}"
             alt=""
             loading="lazy"/>
        <div class="sub-testi-section__bg-overlay"></div>
    </div>

    <div class="sub-testi-inner">
        <div class="sub-testi-left">
            <div class="sub-testi-brand">
                <img class="sub-testi-brand__logo"
                     src="{{ asset('website/assets/images/custom/logo_gdi.png') }}"
                     alt="LAZ Graha Dhuafa Indonesia"/>
                <span class="sub-testi-brand__divider" aria-hidden="true"></span>
                <span class="sub-testi-brand__name">{{ $brandLabel }}</span>
            </div>

            <div class="sub-testi-author">
                <span class="sub-testi-author__name">{{ $testimoni['name'] }}</span>
                @if(!empty($testimoni['role']))
                    <span class="sub-testi-author__role">{{ $testimoni['role'] }}</span>
                @endif
            </div>
        </div>

        <div class="sub-testi-right">
            <div class="sub-testi-head">
                <h2 class="sub-testi-head__title">Apa Kata Mereka?</h2>
            </div>

            <div class="sub-testi-quote-box" id="subTestiQuoteBox">
                <svg class="sub-testi-quote-box__silhouette" viewBox="0 0 160 160" fill="currentColor" aria-hidden="true">
                    <path d="M36 96c-13.255 0-24-10.745-24-24 0-24.301 16.417-44.763 38.765-50.903l4.235 15.424C40.82 40.415 31 52.81 30.14 67.33A23.9 23.9 0 0 1 36 66c13.255 0 24 10.745 24 24s-10.745 24-24 24zm76 0c-13.255 0-24-10.745-24-24 0-24.301 16.417-44.763 38.765-50.903l4.235 15.424C116.82 40.415 107 52.81 106.14 67.33A23.9 23.9 0 0 1 112 66c13.255 0 24 10.745 24 24s-10.745 24-24 24z"/>
                </svg>
                <blockquote class="sub-testi-quote-box__text">
                    <span class="sub-testi-quote-box__lead">&ldquo;{{ $quoteLead }}{{ $quoteRest === '' ? '”' : '' }}</span>
                    @if($quoteRest !== '')
                        <span class="sub-testi-quote-box__rest"> {{ $quoteRest }}&rdquo;</span>
                    @endif
                </blockquote>
            </div>
        </div>
    </div>
</section>

<script>
    (function () {
        var section = document.getElementById('testimoni');
        var box = document.getElementById('subTestiQuoteBox');
        if (!section || !box) return;

        // 1. Scroll-reveal berurutan
        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        section.classList.add('is-visible');
                        observer.unobserve(section);
                    }
                });
            }, { threshold: 0.18 });
            observer.observe(section);
        } else {
            section.classList.add('is-visible');
        }

        // 2. 3D tilt + kilau cahaya mengikuti pergerakan mouse di section
        var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!reduceMotion && window.innerWidth > 767) {
            section.addEventListener('mousemove', function (e) {
                var rect = box.getBoundingClientRect();
                var x = e.clientX - rect.left;
                var y = e.clientY - rect.top;
                var px = Math.max(0, Math.min(1, x / rect.width));
                var py = Math.max(0, Math.min(1, y / rect.height));

                var rx = (0.5 - py) * 5;
                var ry = (px - 0.5) * 6;

                box.style.setProperty('--mx', (px * 100).toFixed(1) + '%');
                box.style.setProperty('--my', (py * 100).toFixed(1) + '%');
                box.style.setProperty('--sheen', '1');
                box.style.transition = 'transform 0.12s ease-out, box-shadow 0.3s ease';
                box.style.transform = 'translateY(-4px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg)';
            });

            section.addEventListener('mouseleave', function () {
                box.style.setProperty('--sheen', '0');
                box.style.transition = 'transform 0.55s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.4s ease';
                box.style.transform = 'translate3d(0, 0, 0)';
            });
        }

        // 3. Feedback pulse saat card quote diklik
        box.addEventListener('click', function () {
            box.classList.remove('is-pulsing');
            void box.offsetWidth;
            box.classList.add('is-pulsing');
        });
    })();
</script>
@endif
