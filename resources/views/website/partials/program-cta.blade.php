@php
    $ctaTitleVal = $ctaTitle ?? 'Graha Dhuafa Indonesia';
    $ctaBgUrl = $ctaBg ?? asset('website/assets/images/backgrounds/page-header-bg-3.jpeg');
    $ctaContact = App\Helper::displayContact();
    $ctaTelp = trim((string) ($ctaContact['inst_telp'] ?? ''));
    $ctaEmail = trim((string) ($ctaContact['inst_email'] ?? ''));
    $waDigits = preg_replace('/\D+/', '', $ctaTelp);
    if (strpos($waDigits, '0') === 0) {
        $waDigits = '62' . substr($waDigits, 1);
    }
    $waText = rawurlencode('Halo Tim Graha Dhuafa Indonesia, saya ingin berkolaborasi pada Program ' . $ctaTitleVal . '.');
    $ctaWaUrl = $waDigits ? ('https://wa.me/' . $waDigits . '?text=' . $waText) : '#';
    $ctaMailUrl = $ctaEmail ? ('mailto:' . $ctaEmail . '?subject=' . rawurlencode('Kolaborasi Program ' . $ctaTitleVal)) : '#';
@endphp
<style>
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
        line-height: 1.22;
        letter-spacing: -0.025em;
        color: #ffffff;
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

    .program-cta__btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 13px 28px;
        background: #00875A;
        color: #ffffff !important;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.01em;
        text-decoration: none !important;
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
        gap: 7px;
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

    .program-cta__contact-link svg {
        width: 15px;
        height: 15px;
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

        .program-cta__contacts {
            justify-content: flex-start;
        }

        .program-cta__subcopy {
            max-width: 100%;
        }
    }
</style>

<section class="program-cta-section"
         id="kolaborasi"
         style="background-image: url('{{ $ctaBgUrl }}');">
    <div class="program-cta-inner">
        <h2 class="program-cta__headline">
            Kebaikan besar dimulai<br/>dari satu uluran tangan.
        </h2>

        <div class="program-cta__action">
            <p class="program-cta__subcopy">
                Mari bersinergi bersama Graha Dhuafa Indonesia menghadirkan manfaat yang berkelanjutan.
            </p>

            <a href="{{ $ctaWaUrl }}"
               @if($ctaWaUrl !== '#') target="_blank" rel="noopener" @endif
               class="program-cta__btn">
                Hubungi Sekarang
            </a>

            @if($ctaTelp || $ctaEmail)
                <div class="program-cta__contacts">
                    @if($ctaTelp)
                        <a href="tel:{{ preg_replace('/\s+/', '', $ctaTelp) }}" class="program-cta__contact-link">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            <span>{{ $ctaTelp }}</span>
                        </a>
                    @endif
                    @if($ctaEmail)
                        <a href="{{ $ctaMailUrl }}" class="program-cta__contact-link">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $ctaEmail }}</span>
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>
