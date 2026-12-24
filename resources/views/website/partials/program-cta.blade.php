@php
    $ctaTitleVal = $ctaTitle ?? 'Graha Dhuafa Indonesia';
    $ctaBgUrl = $ctaBg ?? asset('website/assets/images/backgrounds/page-header-bg-3.jpeg');
    $ctaContact = App\Helper::displayContact();
    $ctaTelp = trim((string) ($ctaContact['inst_telp'] ?? ''));
    $ctaEmail = trim((string) ($ctaContact['inst_email'] ?? ''));
    $ctaTelHref = $ctaTelp ? ('tel:' . preg_replace('/\s+/', '', $ctaTelp)) : '#';

    /* Ambil handle Instagram default dari tabel Social Media (DB) */
    $ctaIgHandle = '';
    $ctaIgUrl = '#';
    $ctaSocials = App\Helper::displaySocialMedia();
    if ($ctaSocials) {
        foreach ($ctaSocials as $sm) {
            if (stripos((string) ($sm->classname ?? ''), 'instagram') !== false || stripos((string) ($sm->url ?? ''), 'instagram.com') !== false) {
                $ctaIgUrl = trim((string) $sm->url) ?: '#';
                $igPath = trim((string) parse_url($ctaIgUrl, PHP_URL_PATH), '/');
                $ctaIgHandle = $igPath !== '' ? ('@' . explode('/', $igPath)[0]) : '';
                break;
            }
        }
    }

    /* Ambil kontak PJ & override IG dari DB (program_dokumentasi -> program_implementasi) */
    $ctaSlug = \Illuminate\Support\Str::slug($ctaTitleVal);
    $dbDoc = null;
    $dbImpl = null;
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('program_dokumentasi')) {
            $dbDoc = \App\Models\ProgramDokumentasi::where('judul_kegiatan', $ctaTitleVal)
                ->orWhere('link_detail', 'like', '%/' . $ctaSlug)
                ->first();
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('program_implementasi')) {
            $implId = $dbDoc ? $dbDoc->program_implementasi_id : null;
            $dbImpl = $implId
                ? \App\Models\ProgramImplementasi::find($implId)
                : \App\Models\ProgramImplementasi::where('slug', $ctaSlug)
                    ->orWhere('nama_program', $ctaTitleVal)
                    ->first();
        }
    } catch (\Throwable $e) {
        // Biarkan fallback ke kontak utama bila migrasi belum dijalankan
    }

    if ($dbImpl && !empty($dbImpl->instagram_handle)) {
        $rawIg = ltrim(trim((string) $dbImpl->instagram_handle), '@');
        $ctaIgHandle = '@' . $rawIg;
        $ctaIgUrl = 'https://instagram.com/' . $rawIg;
    }

    $dbPicName = ($dbDoc && !empty($dbDoc->pic_name)) ? $dbDoc->pic_name : ($dbImpl->pic_name ?? '');
    $dbPicPhone = ($dbDoc && !empty($dbDoc->pic_phone)) ? $dbDoc->pic_phone : ($dbImpl->pic_phone ?? '');

    $ctaShowPic = isset($showPic) ? (bool) $showPic : !request()->is('/');
    $rawPicName = trim((string) ($picName ?? $dbPicName));
    if ($rawPicName === '') {
        $ctaPicName = 'PJ ' . $ctaTitleVal;
    } elseif (preg_match('/^pj\b/i', $rawPicName)) {
        $ctaPicName = $rawPicName;
    } else {
        $ctaPicName = 'PJ ' . $ctaTitleVal . ' · ' . $rawPicName;
    }
    $ctaPicPhone = $picPhone ?? $dbPicPhone;
    $picWaDigits = preg_replace('/\D+/', '', (string) $ctaPicPhone);
    if (strpos($picWaDigits, '0') === 0) {
        $picWaDigits = '62' . substr($picWaDigits, 1);
    }
    $hasPicButton = $ctaShowPic && trim((string) $ctaPicPhone) !== '' && $picWaDigits !== '';
    $picWaText = rawurlencode('Halo ' . $ctaPicName . ', saya ingin bertanya terkait Program ' . $ctaTitleVal . ' Graha Dhuafa Indonesia.');
    $ctaPicWaUrl = $hasPicButton ? ('https://wa.me/' . $picWaDigits . '?text=' . $picWaText) : '#';
    $ctaMailUrl = $ctaEmail ? ('mailto:' . $ctaEmail . '?subject=' . rawurlencode('Kolaborasi Program ' . $ctaTitleVal)) : '#';
@endphp
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,600;1,700&display=swap">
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
</style>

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

                @if($hasPicButton)
                <a href="{{ $ctaPicWaUrl }}"
                   target="_blank" rel="noopener"
                   class="program-cta__btn program-cta__btn--secondary">
                    <iconify-icon icon="ic:baseline-whatsapp" class="program-cta__btn-icon" aria-hidden="true"></iconify-icon>
                    <span class="program-cta__btn-meta">
                        <span class="program-cta__btn-kicker">{{ $ctaPicName }}</span>
                        <span class="program-cta__btn-label">{{ $ctaPicPhone }}</span>
                    </span>
                </a>
                @endif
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

<script>
    (function () {
        var headlines = document.querySelectorAll('[data-cta-reveal]');
        if (!headlines.length) return;

        if (!('IntersectionObserver' in window)) {
            headlines.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }

        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.25 });

        headlines.forEach(function (el) { io.observe(el); });
    })();
</script>
