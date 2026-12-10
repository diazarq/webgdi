@if(!empty($faq))
@php
    $faqLabel = trim((string) ($faqTitle ?? 'Program')) ?: 'Program';
    $faqTotal = count($faq);
    $faqHalf = (int) ceil($faqTotal / 2);
    $faqCols = [
        array_slice($faq, 0, $faqHalf, true),
        array_slice($faq, $faqHalf, null, true),
    ];
@endphp
<style>
    .sub-faq-section {
        position: relative;
        z-index: 20;
        background: #ffffff;
        padding: 88px 24px 96px;
        font-family: 'Manrope', sans-serif;
        color: #00875A;
    }

    .sub-faq__container {
        max-width: 1120px;
        margin: 0 auto;
    }

    .sub-faq__head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 32px;
        margin-bottom: 44px;
        padding-bottom: 24px;
    }

    .sub-faq__eyebrow {
        display: block;
        margin: 0 0 8px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: black;
    }

    .sub-faq__title {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(28px, 3.2vw, 38px);
        font-weight: 800;
        line-height: 1.18;
        letter-spacing: -0.025em;
        color: black;
    }

    .sub-faq__grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px 28px;
        align-items: start;
    }

    .sub-faq__col {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .sub-faq__item {
        background: transparent;
    }

    .sub-faq__trigger {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 18px 22px;
        border-radius: 14px;
        border: 1.5px solid rgba(0, 135, 90, 0.24);
        background: #ffffff;
        text-align: left;
        cursor: pointer;
        font-family: 'Manrope', sans-serif;
        font-size: 15.5px;
        font-weight: 700;
        line-height: 1.42;
        color: black;
        transition:
            border-color 0.25s ease,
            background 0.28s ease,
            color 0.25s ease,
            transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.28s ease;
    }

    .sub-faq__trigger:hover,
    .sub-faq__trigger:focus-visible {
        border-color: #00875A;
        transform: translateY(-2px);
        box-shadow: 0 12px 24px -14px rgba(0, 135, 90, 0.28);
        outline: none;
    }

    .sub-faq__item.is-open .sub-faq__trigger {
        background: #00875A;
        border-color: #00875A;
        color: #ffffff;
        box-shadow: 0 16px 32px -14px rgba(0, 135, 90, 0.42);
    }

    .sub-faq__chev {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        transition: transform 0.38s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .sub-faq__item.is-open .sub-faq__chev {
        transform: rotate(180deg);
    }

    .sub-faq__panel {
        display: grid;
        grid-template-rows: 0fr;
        transition: grid-template-rows 0.38s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .sub-faq__item.is-open .sub-faq__panel {
        grid-template-rows: 1fr;
    }

    .sub-faq__answer {
        overflow: hidden;
    }

    .sub-faq__answer p {
        margin: 0;
        padding: 22px 24px 12px;
        font-size: 14.5px;
        line-height: 1.68;
        font-weight: 500;
        color: rgba(0, 135, 90, 0.85);
        opacity: 0;
        transform: translateY(-6px);
        transition: opacity 0.28s ease, transform 0.34s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .sub-faq__item.is-open .sub-faq__answer p {
        opacity: 1;
        transform: translateY(0);
        transition-delay: 0.08s;
    }

    @media (max-width: 991px) {
        .sub-faq__head {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .sub-faq__sub {
            max-width: none;
            text-align: left;
        }
    }

    @media (max-width: 767px) {
        .sub-faq-section {
            padding: 64px 18px 72px;
        }

        .sub-faq__head {
            margin-bottom: 32px;
        }

        .sub-faq__grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .sub-faq__trigger {
            padding: 16px 18px;
            font-size: 15px;
        }

        .sub-faq__answer p {
            padding: 18px 18px 8px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sub-faq__trigger,
        .sub-faq__chev,
        .sub-faq__panel,
        .sub-faq__answer p {
            transition: none !important;
        }
    }
</style>

<section class="sub-faq-section" id="faq">
    <div class="sub-faq__container" id="subprogramFaq">
        <div class="sub-faq__head">
            <div>
                <span class="sub-faq__eyebrow">Pusat Informasi</span>
                <h2 class="sub-faq__title">Pertanyaan Seputar {{ $faqLabel }}</h2>
            </div>
        </div>

        <div class="sub-faq__grid">
            @foreach($faqCols as $colItems)
                <div class="sub-faq__col">
                    @foreach($colItems as $fIdx => $fItem)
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
                                <svg class="sub-faq__chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"/>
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
