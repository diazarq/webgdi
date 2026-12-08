@if(!empty($testimoni))
@php
    $isPhotoRight = random_int(0, 1) === 1;
    $fullQuote = trim((string) ($testimoni['quote'] ?? ''));
    $quoteLead = $fullQuote;
    $quoteRest = '';
    if (preg_match('/^(.+?[.!?])\s+(.+)$/su', $fullQuote, $qParts)) {
        $quoteLead = trim($qParts[1]);
        $quoteRest = trim($qParts[2]);
    }
@endphp
<style>
    .sub-testi-section {
        position: relative;
        z-index: 20;
        background: #ffffff;
        padding: 80px 24px 88px;
        font-family: 'Manrope', sans-serif;
    }

    .sub-testi-head {
        max-width: 1120px;
        margin: 0 auto 40px;
        text-align: center;
    }

    .sub-testi-head__title {
        margin: 0;
        font-size: clamp(26px, 3vw, 36px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.025em;
        color: #0b2419;
    }

    .sub-testi-card {
        position: relative;
        max-width: 1120px;
        margin: 0 auto;
        background: linear-gradient(145deg, #ffffff 0%, #f6fbf8 100%);
        border: 1px solid #e1ede6;
        border-radius: 24px;
        padding: 22px;
        box-shadow: 0 24px 56px -22px rgba(11, 36, 25, 0.14);
        display: grid;
        grid-template-columns: 340px minmax(0, 1fr);
        gap: 16px;
        align-items: stretch;
        overflow: hidden;
        transition:
            transform 0.45s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.45s cubic-bezier(0.22, 1, 0.36, 1),
            border-color 0.35s ease;
    }

    .sub-testi-card:hover {
        transform: translateY(-6px);
        border-color: rgba(0, 135, 90, 0.30);
        box-shadow: 0 36px 74px -24px rgba(0, 135, 90, 0.22);
    }

    .sub-testi-card--reverse {
        grid-template-columns: minmax(0, 1fr) 340px;
    }

    .sub-testi-card__media {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        background: #0b2419;
        min-height: 360px;
        box-shadow: 0 18px 36px -18px rgba(11, 36, 25, 0.28);
    }

    .sub-testi-card__media::before {
        content: "";
        position: absolute;
        top: 0;
        left: -120%;
        width: 70%;
        height: 100%;
        z-index: 3;
        background: linear-gradient(105deg, transparent 20%, rgba(255, 255, 255, 0.28) 50%, transparent 80%);
        transform: skewX(-18deg);
        transition: left 0.85s cubic-bezier(0.22, 1, 0.36, 1);
        pointer-events: none;
    }

    .sub-testi-card:hover .sub-testi-card__media::before {
        left: 140%;
    }

    .sub-testi-card__media::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 2;
        background: linear-gradient(180deg, rgba(11, 36, 25, 0) 52%, rgba(11, 36, 25, 0.36) 100%);
        pointer-events: none;
        transition: opacity 0.4s ease;
    }

    .sub-testi-card--reverse .sub-testi-card__media {
        order: 2;
    }

    .sub-testi-card__photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
        transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1), filter 0.45s ease;
    }

    .sub-testi-card:hover .sub-testi-card__photo {
        transform: scale(1.06);
        filter: saturate(1.06) contrast(1.03);
    }

    .sub-testi-card__body {
        position: relative;
        padding: 32px 40px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        text-align: left;
    }

    .sub-testi-card__body::after {
        content: "\201D";
        position: absolute;
        right: 26px;
        bottom: 6px;
        font-family: Georgia, serif;
        font-size: 132px;
        line-height: 1;
        color: rgba(0, 135, 90, 0.08);
        pointer-events: none;
        user-select: none;
    }

    .sub-testi-card__lead {
        margin: 0 0 14px;
        font-size: clamp(20px, 2.1vw, 25px);
        font-weight: 800;
        line-height: 1.38;
        letter-spacing: -0.02em;
        color: #0b2419;
    }

    .sub-testi-card__quote {
        margin: 0;
        font-size: 16px;
        line-height: 1.72;
        font-weight: 500;
        color: #4f6058;
    }

    .sub-testi-card__author {
        margin-top: 28px;
    }

    .sub-testi-card__name {
        display: block;
        font-size: 17px;
        font-weight: 800;
        color: #0b2419;
        line-height: 1.3;
    }

    .sub-testi-card__role {
        display: block;
        font-size: 13.5px;
        font-weight: 500;
        color: #6a7c73;
        margin-top: 3px;
    }

    @media (max-width: 991px) {
        .sub-testi-card {
            grid-template-columns: 280px minmax(0, 1fr);
        }

        .sub-testi-card--reverse {
            grid-template-columns: minmax(0, 1fr) 280px;
        }

        .sub-testi-card__body {
            padding: 24px 26px;
        }
    }

    @media (max-width: 767px) {
        .sub-testi-section {
            padding: 56px 18px 64px;
        }

        .sub-testi-head {
            margin-bottom: 28px;
        }

        .sub-testi-card,
        .sub-testi-card--reverse {
            grid-template-columns: 1fr;
            padding: 16px;
            gap: 10px;
        }

        .sub-testi-card__media,
        .sub-testi-card--reverse .sub-testi-card__media {
            order: -1;
            height: 280px;
            min-height: 0;
        }

        .sub-testi-card__body {
            padding: 18px 12px 14px;
        }
    }
</style>

<section class="sub-testi-section" id="testimoni">
    <div class="sub-testi-head">
        <h2 class="sub-testi-head__title">Apa Kata Mereka?</h2>
    </div>

    <div class="sub-testi-card {{ $isPhotoRight ? 'sub-testi-card--reverse' : '' }}">
        <div class="sub-testi-card__media">
            <img class="sub-testi-card__photo"
                 src="{{ $testimoni['photo'] }}"
                 alt="{{ $testimoni['name'] }} — {{ $testimoni['program_name'] }}"
                 loading="lazy"/>
        </div>

        <div class="sub-testi-card__body">
            <div>
                <blockquote class="sub-testi-card__lead">&ldquo;{{ $quoteLead }}{{ $quoteRest === '' ? '”' : '' }}</blockquote>
                @if($quoteRest !== '')
                    <p class="sub-testi-card__quote">{{ $quoteRest }}&rdquo;</p>
                @endif
            </div>

            <div class="sub-testi-card__author">
                <span class="sub-testi-card__name">{{ $testimoni['name'] }}</span>
                <span class="sub-testi-card__role">{{ $testimoni['role'] }}</span>
            </div>
        </div>
    </div>
</section>
@endif
