@php
    $subtlTitle = $timelineTitle ?? 'Program';
    $subtlKey = \Illuminate\Support\Str::slug($subtlTitle);
    $subtlItems = $timelineItems ?? [];

    /* Ambil timeline sub-program langsung dari database (tanpa array dummy) */
    if (empty($subtlItems)) {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('program_timelines')
                && \Illuminate\Support\Facades\Schema::hasColumn('program_timelines', 'program_dokumentasi_id')
                && \Illuminate\Support\Facades\Schema::hasTable('program_dokumentasi')) {
                $tlDoc = \App\Models\ProgramDokumentasi::where('judul_kegiatan', $subtlTitle)
                    ->orWhere('link_detail', 'like', '%/' . $subtlKey)
                    ->first();

                if ($tlDoc) {
                    $subtlItems = \App\Models\ProgramTimeline::where('program_dokumentasi_id', $tlDoc->id)
                        ->where('status', 'A')
                        ->orderBy('urutan')
                        ->orderBy('id')
                        ->get()
                        ->map(function ($t) {
                            return [
                                'date'  => $t->date_label ?: trim(($t->metric ?? '') . ' ' . ($t->unit ?? '')),
                                'title' => $t->title,
                                'desc'  => $t->desc,
                            ];
                        })
                        ->all();
                }
            }
        } catch (\Throwable $e) {
            $subtlItems = [];
        }
    }
@endphp
@if(!empty($subtlItems))
<style>
    .subtl-section {
        position: relative;
        z-index: 20;
        background: #ffffff;
        padding: 80px 24px 76px;
    }

    .subtl-inner {
        max-width: 1120px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: minmax(0, 0.78fr) minmax(0, 1.22fr);
        gap: 56px;
        align-items: start;
    }

    .subtl-head {
        position: sticky;
        top: 110px;
    }

    .subtl-eyebrow {
        margin: 0 0 10px;
        font-family: 'Manrope', sans-serif;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #00875A;
    }

    .subtl-title {
        margin: 0 0 14px;
        font-family: 'Manrope', sans-serif;
        font-size: clamp(26px, 2.8vw, 36px);
        font-weight: 800;
        letter-spacing: -0.025em;
        color: #0b2419;
        line-height: 1.18;
    }

    .subtl-intro {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: 14.5px;
        line-height: 1.68;
        color: #5a6b63;
        max-width: 340px;
    }

    .subtl-list {
        position: relative;
        padding-left: 34px;
        display: flex;
        flex-direction: column;
    }

    .subtl-list::before {
        content: "";
        position: absolute;
        left: 6px;
        top: 12px;
        bottom: 28px;
        width: 2px;
        background: linear-gradient(180deg, #00875A 0%, #dce6e0 100%);
    }

    .subtl-row {
        position: relative;
        padding: 24px 0;
        border-bottom: 1px solid #edf3ef;
        transition: transform 0.25s ease;
    }

    .subtl-row:first-child {
        padding-top: 6px;
    }

    .subtl-row:last-child {
        border-bottom: none;
        padding-bottom: 6px;
    }

    .subtl-node {
        position: absolute;
        left: -34px;
        top: 28px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #ffffff;
        border: 2.5px solid #00875A;
        z-index: 2;
        transition: all 0.25s ease;
    }

    .subtl-row:first-child .subtl-node {
        top: 10px;
    }

    .subtl-row:hover .subtl-node {
        background: #00875A;
        box-shadow: 0 0 0 5px rgba(0, 135, 90, 0.14);
        transform: scale(1.15);
    }

    .subtl-date-text {
        display: block;
        margin-bottom: 6px;
        font-family: 'Manrope', sans-serif;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #00875A;
        font-variant-numeric: tabular-nums;
    }

    .subtl-act-title {
        margin: 0 0 6px;
        font-family: 'Manrope', sans-serif;
        font-size: 18px;
        font-weight: 800;
        color: #0b2419;
        line-height: 1.35;
        letter-spacing: -0.015em;
    }

    .subtl-act-desc {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        line-height: 1.68;
        color: #5a6b63;
    }

    @media (max-width: 991px) {
        .subtl-inner {
            grid-template-columns: 1fr;
            gap: 32px;
        }

        .subtl-head {
            position: static;
        }

        .subtl-intro {
            max-width: none;
        }
    }

    @media (max-width: 575px) {
        .subtl-section {
            padding: 56px 18px 52px;
        }

        .subtl-list {
            padding-left: 28px;
        }

        .subtl-list::before {
            left: 5px;
        }

        .subtl-node {
            left: -28px;
            width: 12px;
            height: 12px;
        }
    }
</style>

<section class="subtl-section" id="timeline">
    <div class="subtl-inner">
        <div class="subtl-head">
            <p class="subtl-eyebrow">Agenda Kegiatan</p>
            <h2 class="subtl-title">Rencana Aksi {{ $subtlTitle }}</h2>
            <p class="subtl-intro">
                Tahapan pelaksanaan yang tersusun rapi agar setiap amanah tersalurkan tepat waktu dan berdampak nyata.
            </p>
        </div>

        <div class="subtl-list">
            @foreach($subtlItems as $tItem)
                <div class="subtl-row">
                    <span class="subtl-node" aria-hidden="true"></span>
                    <span class="subtl-date-text">{{ $tItem['date'] }}</span>
                    <h3 class="subtl-act-title">{{ $tItem['title'] }}</h3>
                    <p class="subtl-act-desc">{{ $tItem['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
