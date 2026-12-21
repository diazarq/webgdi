@if(!empty($galeri) && count($galeri))
@php
    $galleryLabel = trim((string) ($galleryTitle ?? 'Program')) ?: 'Program';
    $normGaleri = [];
    foreach ($galeri as $item) {
        if (empty($item['src'])) {
            continue;
        }
        $caption = !empty($item['judul'])
            ? $item['judul']
            : (!empty($item['caption'])
                ? $item['caption']
                : (!empty($item['alt']) ? $item['alt'] : 'Dokumentasi ' . $galleryLabel));
        $sub = !empty($item['sub']) ? $item['sub'] : $galleryLabel . ' • LAZ Graha Dhuafa Indonesia';
        $normGaleri[] = [
            'src'     => $item['src'],
            'caption' => $caption,
            'sub'     => $sub,
        ];
    }

    $archRows = array_chunk($normGaleri, 3);
    $archPresets = [
        1 => [['rot' => 0,   'ty' => 0]],
        2 => [['rot' => -4,  'ty' => 8],  ['rot' => 4,  'ty' => 8]],
        3 => [['rot' => -7,  'ty' => 22], ['rot' => 0,  'ty' => 0],  ['rot' => 7,  'ty' => 22]],
        4 => [['rot' => -9,  'ty' => 28], ['rot' => -3, 'ty' => 0],  ['rot' => 3,  'ty' => 0],  ['rot' => 9,  'ty' => 28]],
        5 => [['rot' => -11, 'ty' => 44], ['rot' => -5, 'ty' => 14], ['rot' => 0,  'ty' => 0],  ['rot' => 5,  'ty' => 14], ['rot' => 11, 'ty' => 44]],
    ];
@endphp

@if(count($normGaleri) > 0)
<style>
    /* ================= Galeri Polaroid Arch Exhibition (Semua Gambar, Tanpa Button) ================= */
    .sgc-exhibition-section {
        position: relative;
        z-index: 20;
        background: #ffffff;
        padding: 86px 16px 110px;
        overflow: hidden;
        font-family: 'Manrope', sans-serif;
    }

    .sgc-exhibition__wrap {
        max-width: 1420px;
        width: 100%;
        margin: 0 auto;
        padding: 0 24px;
    }

    .sgc-arch-head {
        max-width: 580px;
        margin: 0 auto 56px;
        text-align: center;
    }

    .sgc-arch-title {
        margin: 0 0 14px;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(28px, 3.3vw, 42px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.03em;
        color: #0e1111;
    }

    .sgc-arch-sub {
        margin: 0 auto;
        max-width: 480px;
        font-size: 14.5px;
        line-height: 1.7;
        color: #4b5563;
    }

    .sgc-arch-rows {
        display: flex;
        flex-direction: column;
        gap: 64px;
    }

    .sgc-arch-row {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        gap: clamp(18px, 2.2vw, 30px);
        padding-top: 8px;
    }

    .sgc-polaroid {
        display: block;
        flex: 0 1 295px;
        min-width: 0;
        margin: 0;
        background: #ffffff;
        border: 1px solid #d4ddd7;
        border-radius: 5px;
        padding: 14px 14px 26px;
        box-shadow: 0 20px 38px -14px rgba(11, 36, 25, 0.26), 0 6px 14px -4px rgba(11, 36, 25, 0.12);
        text-align: left;
        transform: translateY(var(--ty, 0px)) rotate(var(--rot, 0deg));
        transition: transform 0.42s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.42s ease;
        position: relative;
        z-index: var(--z, 1);
    }

    .sgc-polaroid:hover {
        transform: translateY(calc(var(--ty, 0px) - 10px)) rotate(0deg) scale(1.04);
        box-shadow: 0 28px 50px -16px rgba(11, 36, 25, 0.36), 0 8px 16px -6px rgba(11, 36, 25, 0.16);
        z-index: 6;
    }

    .sgc-polaroid__img-wrap {
        display: block;
        width: 100%;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        background: #e9ecea;
        margin-bottom: 15px;
    }

    .sgc-polaroid__img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .sgc-polaroid:hover .sgc-polaroid__img-wrap img {
        transform: scale(1.04);
    }

    .sgc-polaroid__caption {
        margin: 0;
    }

    .sgc-polaroid__title {
        display: block;
        font-family: 'Manrope', sans-serif;
        font-size: 13.5px;
        font-weight: 700;
        line-height: 1.38;
        color: #111827;
        margin-bottom: 4px;
    }

    .sgc-polaroid__sub {
        display: block;
        font-family: 'Manrope', sans-serif;
        font-size: 11.5px;
        font-weight: 500;
        line-height: 1.35;
        color: #6b7280;
    }

    @media (max-width: 1199px) {
        .sgc-polaroid {
            flex: 0 1 220px;
        }
    }

    @media (max-width: 991px) {
        .sgc-exhibition__wrap {
            padding: 0 12px;
        }

        .sgc-arch-rows {
            gap: 44px;
        }

        .sgc-arch-row {
            flex-wrap: wrap;
            gap: 22px;
        }

        .sgc-polaroid {
            flex: 0 1 calc(33.333% - 16px);
            min-width: 210px;
            transform: translateY(0) rotate(calc(var(--rot, 0deg) * 0.4));
        }

        .sgc-polaroid:hover {
            transform: translateY(-6px) rotate(0deg) scale(1.03);
        }
    }

    @media (max-width: 575px) {
        .sgc-exhibition-section {
            padding: 60px 16px 72px;
        }

        .sgc-exhibition__wrap {
            padding: 0;
        }

        .sgc-arch-head {
            margin-bottom: 32px;
        }

        .sgc-arch-rows {
            gap: 16px;
        }

        .sgc-arch-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            padding-top: 0;
        }

        .sgc-polaroid,
        .sgc-polaroid:hover {
            flex: none;
            min-width: 0;
            transform: none !important;
            padding: 10px 10px 14px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sgc-polaroid,
        .sgc-polaroid__img-wrap img {
            transition: none !important;
        }
    }
</style>

<section class="sgc-exhibition-section" id="galeri-exhibition" aria-label="Galeri {{ $galleryLabel }}">
    <div class="sgc-exhibition__wrap">
        <div class="sgc-arch-head">
            <h2 class="sgc-arch-title">Jejak Kebaikan<br/>Program {{ $galleryLabel }}</h2>
            <p class="sgc-arch-sub">
                Dokumentasi nyata penyaluran amanah bersama LAZ Graha Dhuafa Indonesia.
            </p>
        </div>

        <div class="sgc-arch-rows">
            @foreach($archRows as $rowItems)
                @php
                    $rowCount = count($rowItems);
                    $preset = $archPresets[$rowCount] ?? $archPresets[5];
                @endphp
                <div class="sgc-arch-row">
                    @foreach($rowItems as $rIdx => $aItem)
                        @php
                            $cfg = $preset[$rIdx] ?? ['rot' => 0, 'ty' => 0];
                            $zIdx = ($cfg['ty'] === 0) ? 2 : 1;
                        @endphp
                        <figure class="sgc-polaroid"
                                style="--rot: {{ $cfg['rot'] }}deg; --ty: {{ $cfg['ty'] }}px; --z: {{ $zIdx }};">
                            <div class="sgc-polaroid__img-wrap">
                                <img src="{{ $aItem['src'] }}" alt="{{ $aItem['caption'] }}" loading="lazy"/>
                            </div>
                            <figcaption class="sgc-polaroid__caption">
                                <span class="sgc-polaroid__title">{{ $aItem['caption'] }}</span>
                                <span class="sgc-polaroid__sub">{{ $aItem['sub'] }}</span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endif
