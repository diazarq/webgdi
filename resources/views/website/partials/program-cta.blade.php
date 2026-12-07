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
    $waText = rawurlencode('Assalamualaikum, saya ingin berkolaborasi pada program ' . $ctaTitleVal . ' Graha Dhuafa Indonesia.');
    $ctaWaUrl = $waDigits ? ('https://wa.me/' . $waDigits . '?text=' . $waText) : '#';
    $ctaMailUrl = $ctaEmail ? ('mailto:' . $ctaEmail . '?subject=' . rawurlencode('Kolaborasi Program ' . $ctaTitleVal)) : '#';
@endphp
<style>
    .program-cta-section {
        position: relative;
        z-index: 25;
        background: #ffffff;
        padding: 40px 24px 96px;
    }

    .program-cta-frame {
        position: relative;
        max-width: 1120px;
        margin: 0 auto;
        background: #f5f5f2;
        border-radius: 26px;
        padding: 56px 56px 48px;
    }

    .program-cta__visual {
        display: flex;
        justify-content: center;
        align-items: center;
        margin: -6px auto 32px;
        max-width: 560px;
    }

    .program-cta__img {
        display: block;
        width: 100%;
        height: auto;
        object-fit: contain;
        border-radius: 16px;
        transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .program-cta-frame:hover .program-cta__img {
        transform: scale(1.02);
    }

    .program-cta__bottom {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 32px;
    }

    .program-cta__headline {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(28px, 3.2vw, 42px);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.025em;
        color: #161816;
    }

    .program-cta__headline-accent {
        color: #0d7a4e;
    }

    .program-cta__action {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        text-align: right;
        max-width: 340px;
    }

    .program-cta__subcopy {
        margin: 0 0 18px;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        line-height: 1.65;
        color: #5b625d;
    }

    .program-cta__btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 13px 26px;
        border-radius: 999px;
        border: 1.5px solid #161816;
        background: transparent;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 700;
        color: #161816;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.22s ease, color 0.22s ease, transform 0.22s ease;
    }

    .program-cta__btn:hover {
        background: #0d7a4e;
        border-color: #0d7a4e;
        color: #ffffff;
        transform: translateY(-2px);
    }

    .program-cta__btn-chev {
        width: 17px;
        height: 17px;
        transition: transform 0.25s ease;
    }

    .cta-dropdown.is-open .program-cta__btn-chev {
        transform: rotate(180deg);
    }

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
        font-size: 13px;
        font-weight: 700;
        color: #5b6b66;
    }

    .cta-dropdown__list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .cta-dropdown__item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 13px;
        border-radius: 13px;
        background: #f5f9f6;
        border: 1px solid #e2ece6;
    }

    .cta-dropdown__link {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
        flex: 1 1 auto;
        text-decoration: none;
        color: inherit;
    }

    .cta-dropdown__icon {
        flex-shrink: 0;
        width: 20px;
        height: 20px;
        color: #0d7a4e;
    }

    .cta-dropdown__meta {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .cta-dropdown__label {
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #5b6b66;
    }

    .cta-dropdown__val {
        font-size: 13.5px;
        font-weight: 700;
        color: #0b2b1e;
        word-break: break-all;
    }

    .cta-dropdown__copy {
        flex-shrink: 0;
        padding: 6px 11px;
        border-radius: 8px;
        border: 1px solid #d5e2db;
        background: #ffffff;
        font-family: 'Manrope', sans-serif;
        font-size: 11.5px;
        font-weight: 700;
        color: #0b4f26;
        cursor: pointer;
    }

    .cta-dropdown__copy:hover,
    .cta-dropdown__copy.is-copied {
        background: #0d7a4e;
        border-color: #0d7a4e;
        color: #ffffff;
    }

    .cta-dropdown__addr {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin: 12px 0 0;
        font-size: 12px;
        line-height: 1.5;
        color: #5b6b66;
    }

    .cta-dropdown__addr svg {
        flex-shrink: 0;
        width: 15px;
        height: 15px;
        margin-top: 2px;
        color: #0d7a4e;
    }

    .cta-dropdown__footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid #e6eee9;
    }

    .cta-dropdown__cancel {
        padding: 8px 14px;
        border-radius: 999px;
        border: 1px solid #d5e2db;
        background: transparent;
        font-family: 'Manrope', sans-serif;
        font-size: 12.5px;
        font-weight: 700;
        color: #46534c;
        cursor: pointer;
    }

    .cta-dropdown__primary {
        padding: 8px 16px;
        border-radius: 999px;
        background: #0d7a4e;
        font-family: 'Manrope', sans-serif;
        font-size: 12.5px;
        font-weight: 700;
        color: #ffffff !important;
        text-decoration: none;
    }

    @media (max-width: 991px) {
        .program-cta-section {
            padding: 36px 16px 72px;
        }

        .program-cta-frame {
            padding: 36px 24px 32px;
        }

        .program-cta__bottom {
            flex-direction: column;
            align-items: flex-start;
        }

        .program-cta__action {
            align-items: flex-start;
            text-align: left;
            max-width: none;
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
                 alt="Kolaborasi Kebaikan Graha Dhuafa Indonesia"
                 loading="lazy"/>
        </div>

        <div class="program-cta__bottom">
            <h2 class="program-cta__headline">
                <span class="program-cta__headline-accent">Kebaikan besar</span> dimulai<br/>dari satu uluran tangan.
            </h2>

            <div class="program-cta__action">
                <p class="program-cta__subcopy">
                    Jadilah bagian dari perubahan nyata. Dukung penyaluran amanah bersama kami.
                </p>
                <div class="cta-dropdown" id="subCollabDropdown">
                    <button type="button"
                            class="program-cta__btn"
                            id="subCollabDropdownBtn"
                            aria-expanded="false"
                            aria-controls="subCollabDropdownPanel">
                        Mulai Kolaborasi
                        <svg class="program-cta__btn-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>

                    <div class="cta-dropdown__panel" id="subCollabDropdownPanel" role="region" aria-label="Informasi kontak kemitraan">
                        <p class="cta-dropdown__title">Hubungi Kami Melalui:</p>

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
                                            <span class="cta-dropdown__label">Email Resmi</span>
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
