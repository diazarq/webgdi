@if(!empty($faq))
@php
    $faqContact = App\Helper::displayContact();
    $faqTelp = trim((string) ($faqContact['inst_telp'] ?? ''));
    $faqWaDigits = preg_replace('/\D+/', '', $faqTelp);
    if (substr($faqWaDigits, 0, 1) === '0') {
        $faqWaDigits = '62' . substr($faqWaDigits, 1);
    }
    $faqLabel = trim((string) ($faqTitle ?? 'Program')) ?: 'Program';
    $faqWaText = rawurlencode('Halo Tim LAZ Graha Dhuafa Indonesia, saya ingin bertanya mengenai program ' . $faqLabel . '.');
    $faqWaUrl = $faqWaDigits ? ('https://wa.me/' . $faqWaDigits . '?text=' . $faqWaText) : '#kolaborasi';
@endphp
<style>
    .sub-faq-section {
        position: relative;
        z-index: 20;
        background: #f6f7f6;
        border-top: 1px solid #e5ebe7;
        padding: 88px 24px 96px;
        font-family: 'Manrope', sans-serif;
    }

    .sub-faq__container {
        max-width: 1160px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: minmax(0, 0.85fr) minmax(0, 1.15fr);
        gap: 56px;
        align-items: stretch;
    }

    .sub-faq__left {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 36px;
        padding: 6px 0;
    }

    .sub-faq__title {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(32px, 3.6vw, 48px);
        font-weight: 700;
        line-height: 1.12;
        letter-spacing: -0.03em;
        color: #0c0e10;
    }

    .sub-faq__support {
        margin-top: auto;
    }

    .sub-faq__support-text {
        margin: 0 0 20px;
        max-width: 340px;
        font-size: 14.5px;
        line-height: 1.65;
        color: #374151;
    }

    .sub-faq__cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 13px 26px;
        border-radius: 999px;
        background: #0d0f10;
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 12px 26px -12px rgba(0, 0, 0, 0.45);
        transition: transform 0.25s ease, background 0.25s ease, box-shadow 0.25s ease;
    }

    .sub-faq__cta:hover,
    .sub-faq__cta:focus-visible {
        background: #0b5d3b;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 16px 32px -12px rgba(11, 93, 59, 0.38);
        outline: none;
    }

    .sub-faq__list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .sub-faq__item {
        background: #ffffff;
        border: 1px solid #e5ebe7;
        border-radius: 14px;
        box-shadow: 0 2px 14px rgba(15, 23, 42, 0.04);
        transition: box-shadow 0.25s ease;
    }

    .sub-faq__item.is-open {
        box-shadow: 0 10px 28px -12px rgba(15, 23, 42, 0.09);
    }

    .sub-faq__trigger {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 24px 26px;
        border: 0;
        background: transparent;
        text-align: left;
        cursor: pointer;
        font-family: 'Manrope', sans-serif;
        font-size: 16.5px;
        font-weight: 600;
        line-height: 1.42;
        color: #0f172a;
        transition: padding-bottom 0.22s ease;
    }

    .sub-faq__item.is-open .sub-faq__trigger {
        padding-bottom: 14px;
    }

    .sub-faq__icon {
        width: 26px;
        height: 26px;
        flex-shrink: 0;
        color: #111827;
    }

    .sub-faq__icon-v {
        transform-origin: center;
        transition: transform 0.28s ease, opacity 0.22s ease;
    }

    .sub-faq__item.is-open .sub-faq__icon-v {
        transform: scaleY(0);
        opacity: 0;
    }

    .sub-faq__panel {
        display: grid;
        grid-template-rows: 0fr;
        transition: grid-template-rows 0.34s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .sub-faq__item.is-open .sub-faq__panel {
        grid-template-rows: 1fr;
    }

    .sub-faq__answer {
        overflow: hidden;
    }

    .sub-faq__answer p {
        margin: 0;
        padding: 0 64px 24px 26px;
        font-size: 14.5px;
        line-height: 1.68;
        color: #4b5563;
    }

    @media (max-width: 991px) {
        .sub-faq-section {
            padding: 68px 20px 76px;
        }

        .sub-faq__container {
            grid-template-columns: 1fr;
            gap: 36px;
        }
    }

    @media (max-width: 575px) {
        .sub-faq__trigger {
            padding: 20px 18px;
        }

        .sub-faq__answer p {
            padding: 0 18px 20px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sub-faq__cta,
        .sub-faq__item,
        .sub-faq__trigger,
        .sub-faq__icon-v,
        .sub-faq__panel {
            transition: none !important;
        }
    }
</style>

<section class="sub-faq-section" id="faq">
    <div class="sub-faq__container" id="subprogramFaq">
        <div class="sub-faq__left">
            <h2 class="sub-faq__title">
                Pertanyaan Umum<br/>seputar {{ $faqLabel }}.
            </h2>

            <div class="sub-faq__support">
                <p class="sub-faq__support-text">
                    Tim kami selalu siap membantu Anda dengan jawaban yang cepat, jelas, dan amanah kapan pun dibutuhkan.
                </p>
                <a href="{{ $faqWaUrl }}"
                   @if($faqWaDigits) target="_blank" rel="noopener noreferrer" @endif
                   class="sub-faq__cta">
                    Hubungi Kami
                </a>
            </div>
        </div>

        <div class="sub-faq__list">
            @foreach($faq as $fIdx => $fItem)
                @php
                    $isFirstFaq = $fIdx === 0;
                    $panelId = 'subFaqPanel' . $fIdx;
                @endphp
                <div class="sub-faq__item {{ $isFirstFaq ? 'is-open' : '' }}" data-faq-item>
                    <button type="button"
                            class="sub-faq__trigger"
                            aria-expanded="{{ $isFirstFaq ? 'true' : 'false' }}"
                            aria-controls="{{ $panelId }}">
                        <span>{{ $fItem['question'] }}</span>
                        <svg class="sub-faq__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <circle cx="12" cy="12" r="10.25" stroke-width="1.35"/>
                            <line x1="7.5" y1="12" x2="16.5" y2="12" stroke-width="1.5" stroke-linecap="round"/>
                            <line class="sub-faq__icon-v" x1="12" y1="7.5" x2="12" y2="16.5" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </button>
                    <div class="sub-faq__panel" id="{{ $panelId }}">
                        <div class="sub-faq__answer">
                            <p>{{ $fItem['answer'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<script>
(function () {
    var root = document.getElementById('subprogramFaq');
    if (!root) return;

    var items = root.querySelectorAll('[data-faq-item]');
    items.forEach(function (item) {
        var trigger = item.querySelector('.sub-faq__trigger');
        if (!trigger) return;

        trigger.addEventListener('click', function () {
            var willOpen = !item.classList.contains('is-open');

            items.forEach(function (other) {
                other.classList.remove('is-open');
                var otherBtn = other.querySelector('.sub-faq__trigger');
                if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
            });

            if (willOpen) {
                item.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });
    });
})();
</script>
@endif
