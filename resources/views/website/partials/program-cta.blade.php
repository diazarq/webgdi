@php
    $ctaTitleVal = $ctaTitle ?? 'Graha Dhuafa Indonesia';
    $ctaContact = App\Helper::displayContact();
    $ctaTelp = trim((string) ($ctaContact['inst_telp'] ?? ''));
    $ctaEmail = trim((string) ($ctaContact['inst_email'] ?? ''));
    $ctaAddr = trim((string) ($ctaContact['inst_addr'] ?? ''));
    $waDigits = preg_replace('/\D+/', '', $ctaTelp);
    if (strpos($waDigits, '0') === 0) {
        $waDigits = '62' . substr($waDigits, 1);
    }
    $waText = rawurlencode('Halo Tim Graha Dhuafa Indonesia, saya ingin berkolaborasi pada Program ' . $ctaTitleVal . '.');
    $ctaWaUrl = $waDigits ? ('https://wa.me/' . $waDigits . '?text=' . $waText) : '#';
    $ctaMailUrl = $ctaEmail ? ('mailto:' . $ctaEmail . '?subject=' . rawurlencode('Kolaborasi Program ' . $ctaTitleVal)) : '#';
@endphp
@once
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@1,500&display=swap" rel="stylesheet">
@endonce
<style>
    .program-cta-section {
        position: relative;
        z-index: 30;
        background: #ffffff;
        padding: 76px 24px 84px;
        border-top: 1px solid #e5ebe7;
        border-bottom: 1px solid #e5ebe7;
    }

    .program-cta-frame {
        position: relative;
        max-width: 1120px;
        margin: 0 auto;
        padding: 52px 56px;
        background: #fbfdfb;
        border: 1px solid #dce6e0;
        border-radius: 24px;
        box-shadow: 0 12px 34px -22px rgba(11, 36, 25, 0.14);
        overflow: visible;
    }

    .program-cta__visual {
        position: relative;
        width: 100%;
        max-width: 680px;
        margin: 0 auto 40px;
        overflow: hidden;
    }

    .program-cta__img {
        display: block;
        width: 100%;
        height: auto;
        mix-blend-mode: multiply;
        transition: transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
        will-change: transform;
    }

    .program-cta-frame:hover .program-cta__img {
        transform: scale(1.025);
    }

    .program-cta__bottom {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
        align-items: end;
        gap: 40px;
        padding-top: 36px;
        border-top: 1px solid #e2ebe5;
    }

    .program-cta__headline {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(28px, 3.6vw, 44px);
        font-weight: 700;
        line-height: 1.22;
        letter-spacing: -0.025em;
        color: #0b2419;
    }

    .program-cta__headline-accent {
        font-family: 'Cormorant Garamond', 'Playfair Display', Georgia, serif;
        font-style: italic;
        font-weight: 500;
        font-size: 1.18em;
        letter-spacing: -0.01em;
        color: #00875A;
    }

    .program-cta__action {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        text-align: right;
        gap: 20px;
    }

    .program-cta__subcopy {
        margin: 0;
        max-width: 340px;
        font-family: 'Manrope', sans-serif;
        font-size: 14.5px;
        line-height: 1.6;
        color: #5a6b63;
    }

    .program-cta__btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 14px 28px;
        background: #0b2419;
        color: #ffffff !important;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.01em;
        text-decoration: none !important;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        transition: background 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease;
    }

    .program-cta__btn-chev {
        width: 18px;
        height: 18px;
        transition: transform 0.25s ease;
    }

    .cta-dropdown.is-open .program-cta__btn-chev {
        transform: rotate(180deg);
    }

    .program-cta__btn:hover {
        background: #00875A;
        transform: translateY(-2px);
        box-shadow: 0 12px 24px -10px rgba(0, 135, 90, 0.45);
    }

    /* ================= Dropdown Kontak Kolaborasi ================= */
    .cta-dropdown {
        position: relative;
        display: inline-flex;
        flex-direction: column;
        align-items: flex-end;
    }

    .cta-dropdown__panel {
        position: absolute;
        top: calc(100% + 12px);
        right: 0;
        z-index: 40;
        width: 370px;
        max-width: calc(100vw - 40px);
        background: #ffffff;
        border: 1px solid #d9e5de;
        border-radius: 20px;
        padding: 20px 22px 18px;
        box-shadow: 0 22px 48px -14px rgba(11, 36, 25, 0.18);
        text-align: left;
        font-family: 'Manrope', sans-serif;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-8px) scale(0.98);
        transform-origin: top right;
        transition: opacity 0.22s ease, transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.22s ease;
    }

    .cta-dropdown.is-open .cta-dropdown__panel {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }

    .cta-dropdown__title {
        margin: 0 0 12px;
        font-size: 14.5px;
        font-weight: 700;
        color: #0b2419;
    }

    .cta-dropdown__list {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .cta-dropdown__item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 0;
    }

    .cta-dropdown__link {
        flex: 1;
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none !important;
        color: #0b2419;
        transition: color 0.2s ease;
    }

    .cta-dropdown__link:hover {
        color: #00875A;
    }

    .cta-dropdown__icon {
        width: 19px;
        height: 19px;
        color: #00875A;
        flex-shrink: 0;
    }

    .cta-dropdown__meta {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .cta-dropdown__label {
        font-size: 11.5px;
        font-weight: 600;
        color: #6a7c73;
    }

    .cta-dropdown__val {
        font-size: 14px;
        font-weight: 700;
        color: inherit;
        overflow-wrap: anywhere;
    }

    .cta-dropdown__copy {
        border: none;
        background: transparent;
        padding: 4px 6px;
        font-family: 'Manrope', sans-serif;
        font-size: 12px;
        font-weight: 700;
        color: #5a6b63;
        cursor: pointer;
        flex-shrink: 0;
        transition: color 0.2s ease;
    }

    .cta-dropdown__copy:hover,
    .cta-dropdown__copy.is-copied {
        color: #00875A;
    }

    .cta-dropdown__addr {
        margin: 8px 0 0;
        padding-top: 10px;
        border-top: 1px solid #edf3ef;
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 12.5px;
        line-height: 1.5;
        color: #5a6b63;
    }

    .cta-dropdown__addr svg {
        width: 17px;
        height: 17px;
        color: #00875A;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .cta-dropdown__footer {
        margin-top: 16px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 14px;
    }

    .cta-dropdown__cancel {
        border: none;
        background: transparent;
        padding: 8px 10px;
        font-family: 'Manrope', sans-serif;
        font-size: 13.5px;
        font-weight: 600;
        color: #4f6259;
        cursor: pointer;
        transition: color 0.2s ease;
    }

    .cta-dropdown__cancel:hover {
        color: #0b2419;
    }

    .cta-dropdown__primary {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 18px;
        border-radius: 10px;
        background: #00875A;
        color: #ffffff !important;
        font-family: 'Manrope', sans-serif;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none !important;
        transition: background 0.2s ease, transform 0.2s ease;
    }

    .cta-dropdown__primary:hover {
        background: #066d4a;
        transform: translateY(-1px);
    }

    @media (max-width: 767px) {
        .program-cta-section {
            padding: 48px 20px 72px;
        }

        .program-cta-frame {
            padding: 32px 22px;
            border-radius: 18px;
        }

        .program-cta__visual {
            margin-bottom: 28px;
        }

        .program-cta__bottom {
            grid-template-columns: 1fr;
            gap: 28px;
            padding-top: 26px;
        }

        .program-cta__action {
            align-items: flex-start;
            text-align: left;
        }

        .program-cta__subcopy {
            max-width: 100%;
        }

        .cta-dropdown {
            align-items: flex-start;
        }

        .cta-dropdown__panel {
            right: auto;
            left: 0;
            transform-origin: top left;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .program-cta__img {
            transform: none !important;
            transition: none !important;
        }
    }
</style>

<section class="program-cta-section" id="kolaborasi">
    <div class="program-cta-frame">
        <div class="program-cta__visual">
            <img class="program-cta__img"
                 src="{{ asset('website/assets/images/custom/cta-helping-halftone.png') }}"
                 alt="Ilustrasi saling membantu Graha Dhuafa Indonesia"
                 loading="lazy"/>
        </div>

        <div class="program-cta__bottom">
            <h2 class="program-cta__headline">
                <span class="program-cta__headline-accent">Kebaikan besar</span> dimulai<br/>dari satu uluran tangan.
            </h2>

            <div class="program-cta__action">
                <p class="program-cta__subcopy">
                    Mari bersinergi bersama Graha Dhuafa Indonesia menghadirkan manfaat yang berkelanjutan.
                </p>
                <div class="cta-dropdown" id="subCollabDropdown">
                    <button type="button"
                            class="program-cta__btn"
                            id="subCollabDropdownBtn"
                            aria-expanded="false"
                            aria-controls="subCollabDropdownPanel">
                        <span>Hubungi Sekarang</span>
                        <svg class="program-cta__btn-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>

                    <div class="cta-dropdown__panel" id="subCollabDropdownPanel" role="region" aria-label="Informasi kontak kemitraan">
                        <p class="cta-dropdown__title">Hubungi Tim Kemitraan GDI:</p>

                        <div class="cta-dropdown__list">
                            @if($ctaTelp)
                                <div class="cta-dropdown__item">
                                    <a href="{{ $ctaWaUrl }}" target="_blank" rel="noopener" class="cta-dropdown__link">
                                        <svg class="cta-dropdown__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                                        </svg>
                                        <span class="cta-dropdown__meta">
                                            <span class="cta-dropdown__label">WhatsApp Resmi</span>
                                            <span class="cta-dropdown__val">{{ $ctaTelp }}</span>
                                        </span>
                                    </a>
                                    <button type="button" class="cta-dropdown__copy" data-copy="{{ $ctaTelp }}">Salin</button>
                                </div>
                            @endif

                            @if($ctaEmail)
                                <div class="cta-dropdown__item">
                                    <a href="{{ $ctaMailUrl }}" class="cta-dropdown__link">
                                        <svg class="cta-dropdown__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect width="20" height="16" x="2" y="4" rx="2"/>
                                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                        </svg>
                                        <span class="cta-dropdown__meta">
                                            <span class="cta-dropdown__label">Email Kemitraan</span>
                                            <span class="cta-dropdown__val">{{ $ctaEmail }}</span>
                                        </span>
                                    </a>
                                    <button type="button" class="cta-dropdown__copy" data-copy="{{ $ctaEmail }}">Salin</button>
                                </div>
                            @endif
                        </div>

                        @if($ctaAddr)
                            <p class="cta-dropdown__addr">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                <span>{{ $ctaAddr }}</span>
                            </p>
                        @endif

                        <div class="cta-dropdown__footer">
                            <button type="button" class="cta-dropdown__cancel" id="subCollabDropdownClose">Tutup</button>
                            @if($ctaTelp)
                                <a href="{{ $ctaWaUrl }}" target="_blank" rel="noopener" class="cta-dropdown__primary">Chat WhatsApp</a>
                            @elseif($ctaEmail)
                                <a href="{{ $ctaMailUrl }}" class="cta-dropdown__primary">Kirim Email</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    var dd = document.getElementById('subCollabDropdown');
    var btn = document.getElementById('subCollabDropdownBtn');
    if (!dd || !btn) return;
    var closeBtn = document.getElementById('subCollabDropdownClose');

    function setOpen(open) {
        dd.classList.toggle('is-open', open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        setOpen(!dd.classList.contains('is-open'));
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            setOpen(false);
        });
    }

    document.addEventListener('click', function (e) {
        if (!dd.contains(e.target)) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && dd.classList.contains('is-open')) {
            setOpen(false);
        }
    });

    dd.querySelectorAll('[data-copy]').forEach(function (copyBtn) {
        copyBtn.addEventListener('click', function () {
            var val = copyBtn.getAttribute('data-copy');
            if (!val) return;
            var done = function () {
                copyBtn.textContent = 'Tersalin!';
                copyBtn.classList.add('is-copied');
                setTimeout(function () {
                    copyBtn.textContent = 'Salin';
                    copyBtn.classList.remove('is-copied');
                }, 1800);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(val).then(done).catch(done);
            } else {
                var ta = document.createElement('textarea');
                ta.value = val;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand('copy'); } catch (err) {}
                document.body.removeChild(ta);
                done();
            }
        });
    });
})();
</script>
