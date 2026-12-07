@if(!empty($testimoni))
<style>
    @font-face {
        font-family: 'Handflair';
        src: url('{{ asset("website/assets/fonts/Handflair.ttf") }}') format('truetype');
        font-weight: normal;
        font-style: normal;
        font-display: swap;
    }

    .sub-testi-section {
        position: relative;
        z-index: 20;
        background: #ffffff;
        padding: 88px 24px;
        overflow: hidden;
        font-family: 'Manrope', sans-serif;
    }

    .sub-testi__inner {
        max-width: 1100px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: minmax(0, 1.25fr) minmax(0, 0.75fr);
        gap: 56px;
        align-items: center;
    }

    .sub-testi__copy {
        text-align: left;
    }

    .sub-testi__heading {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(26px, 3vw, 38px);
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -0.025em;
        color: #0b2b1e;
    }

    .sub-testi__heading-accent {
        font-family: 'Handflair', Georgia, serif;
        font-style: italic;
        font-weight: 500;
        font-size: clamp(56px, 6vw, 76px);
        line-height: 0.9;
        margin-left: -14px;
        color: #fd7f4b;
        display: inline-block;
    }

    .sub-testi__quote {
        font-size: clamp(20px, 2.3vw, 29px);
        line-height: 1.54;
        font-weight: 500;
        color: #143a2c;
        margin: 22px 0 32px;
        letter-spacing: -0.015em;
    }

    .sub-testi__footer {
        display: flex;
        align-items: flex-end;
        justify-content: flex-start;
        gap: 20px;
        flex-wrap: wrap;
    }

    .sub-testi__name {
        display: block;
        font-size: 14px;
        font-weight: 800;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: #0b2b1e;
    }

    .sub-testi__role {
        display: block;
        font-size: 13.5px;
        font-weight: 500;
        color: #5b6b66;
        margin-top: 3px;
    }

    .sub-testi__visual {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sub-testi__circle-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .sub-testi__glow {
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.20) 0%, rgba(251, 191, 36, 0.10) 52%, transparent 74%);
        pointer-events: none;
    }

    .sub-testi__photo {
        position: relative;
        z-index: 2;
        width: clamp(220px, 24vw, 310px);
        height: clamp(220px, 24vw, 310px);
        border-radius: 50%;
        object-fit: cover;
        object-position: center top;
        border: 6px solid #ffffff;
        box-shadow: 0 26px 56px -18px rgba(10, 58, 38, 0.26);
        animation: subTestiFloat 4.4s ease-in-out infinite alternate;
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .sub-testi__circle-wrap:hover .sub-testi__photo {
        transform: scale(1.04);
    }

    @keyframes subTestiFloat {
        from { transform: translate3d(0, 0, 0); }
        to   { transform: translate3d(0, -10px, 0); }
    }

    @media (max-width: 991px) {
        .sub-testi-section {
            padding: 68px 20px;
        }

        .sub-testi__inner {
            grid-template-columns: 1fr;
            gap: 36px;
        }

        .sub-testi__visual {
            order: -1;
        }

        .sub-testi__copy {
            text-align: center;
        }

        .sub-testi__footer {
            justify-content: center;
            text-align: center;
        }

        .sub-testi__heading-accent {
            margin-left: -8px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sub-testi__photo {
            animation: none !important;
        }
    }
</style>

<section class="sub-testi-section" id="testimoni">
    <div class="sub-testi__inner">
        <div class="sub-testi__copy">
            <h2 class="sub-testi__heading">Kisah Penerima <span class="sub-testi__heading-accent">Manfaat</span></h2>
            <blockquote class="sub-testi__quote">“{{ $testimoni['quote'] }}”</blockquote>
            <div class="sub-testi__footer">
                <div>
                    <span class="sub-testi__name">{{ $testimoni['name'] }}</span>
                    <span class="sub-testi__role">{{ $testimoni['role'] }}</span>
                </div>
            </div>
        </div>

        <div class="sub-testi__visual">
            <div class="sub-testi__circle-wrap">
                <span class="sub-testi__glow" aria-hidden="true"></span>
                <img class="sub-testi__photo"
                     src="{{ $testimoni['photo'] }}"
                     alt="{{ $testimoni['name'] }} — {{ $testimoni['program_name'] }}"
                     loading="lazy"/>
            </div>
        </div>
    </div>
</section>
@endif
