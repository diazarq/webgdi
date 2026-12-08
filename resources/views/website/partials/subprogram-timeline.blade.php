@php
    $subtlTitle = $timelineTitle ?? 'Program';
    $subtlKey = \Illuminate\Support\Str::slug($subtlTitle);
    $subtlMap = [
        'wakaf-hibah' => [
            ['date' => '05 MAR 2026', 'title' => 'Survei & Verifikasi Kebutuhan Aset Wakaf', 'desc' => 'Peninjauan lokasi madrasah, masjid, dan sarana sosial yang membutuhkan dukungan wakaf & hibah produktif.'],
            ['date' => '20 APR 2026', 'title' => 'Akad Wakaf & Penghimpunan Dana Mitra', 'desc' => 'Pembukaan partisipasi wakaf tunai maupun aset bersama para wakif dan mitra lembaga secara transparan.'],
            ['date' => '15 MEI 2026', 'title' => 'Pembangunan & Pengadaan Sarana Manfaat', 'desc' => 'Realisasi fisik renovasi fasilitas, pengadaan sarana belajar, dan penunjang operasional program dakwah.'],
            ['date' => '10 JUN 2026', 'title' => 'Serah Terima & Laporan Pemanfaatan Wakif', 'desc' => 'Peresmian aset wakaf kepada pengelola setempat disertai laporan dokumentasi berkala untuk para wakif.'],
        ],
        'peace-qurban' => [
            ['date' => '18 MEI 2026', 'title' => 'Seleksi Hewan Qurban & Kesiapan Mitra Daerah', 'desc' => 'Pemeriksaan kesehatan, bobot, dan kelayakan syariat hewan qurban di peternak binaan wilayah prioritas.'],
            ['date' => '06 JUN 2026', 'title' => 'Penyembelihan Sesuai Syariat & Higienis', 'desc' => 'Proses penyembelihan hewan qurban pada hari Tasyrik oleh tim jagal tersertifikasi dengan pengawasan langsung.'],
            ['date' => '08 JUN 2026', 'title' => 'Pengolahan & Pengemasan Daging Siap Saji', 'desc' => 'Pengolahan sebagian daging menjadi paket rendang dan bakso tahan lama agar menjangkau wilayah terjauh.'],
            ['date' => '12 JUN 2026', 'title' => 'Distribusi ke Pelosok & Laporan Pekurban', 'desc' => 'Penyaluran merata kepada keluarga dhuafa di daerah 3T lengkap dengan dokumentasi bukti distribusi untuk pekurban.'],
        ],
        'hadiah-guru-ngaji-honorer' => [
            ['date' => '10 MAR 2026', 'title' => 'Pendataan Guru Ngaji & Honorer Pelosok', 'desc' => 'Verifikasi profil pengajar TPQ, madrasah, dan guru honorer yang mengabdi di daerah minim akses.'],
            ['date' => '24 APR 2026', 'title' => 'Penyiapan Paket Hadiah & Santunan Apresiasi', 'desc' => 'Pengadaan paket sembako berkualitas, perlengkapan ibadah, dan insentif pengabdian bagi para guru.'],
            ['date' => '16 MEI 2026', 'title' => 'Penyaluran & Silaturahmi ke Lokasi Mengajar', 'desc' => 'Kunjungan tim relawan menyerahkan hadiah langsung ke titik pengabdian guru ngaji dan madrasah mitra.'],
            ['date' => '05 JUN 2026', 'title' => 'Evaluasi Kebutuhan & Pembinaan Lanjutan', 'desc' => 'Pemetaan dukungan sarana ajar untuk menjaga semangat para pendidik generasi Qurani tetap menyala.'],
        ],
        'sedekah-al-quran' => [
            ['date' => '08 MAR 2026', 'title' => 'Pemetaan Musholla & Rumah Mengaji Prioritas', 'desc' => 'Inventarisasi lokasi pesantren, TPQ, dan musholla pelosok yang kekurangan mushaf layak baca.'],
            ['date' => '19 APR 2026', 'title' => 'Pengadaan Mushaf Standar Kemenag & Tajwid', 'desc' => 'Penyiapan ribuan eksemplar Al-Qur\'an berkualitas cetak jelas dan nyaman digunakan para santri.'],
            ['date' => '14 MEI 2026', 'title' => 'Ekspedisi & Penyaluran Mushaf ke Daerah', 'desc' => 'Pengiriman dan penyerahan langsung mushaf baru kepada santri serta pembina rumah mengaji binaan.'],
            ['date' => '04 JUN 2026', 'title' => 'Monitoring Pemanfaatan & Program Tahfidz', 'desc' => 'Pendampingan kelas tahsin dan hafalan Al-Qur\'an agar setiap mushaf terus dibaca dan diamalkan.'],
        ],
    ];
    $subtlItems = $timelineItems ?? ($subtlMap[$subtlKey] ?? [
        [
            'date'  => '12 MAR 2026',
            'title' => 'Survei & Pendataan Penerima Manfaat',
            'desc'  => 'Pemetaan lapangan serta verifikasi kebutuhan agar pelaksanaan ' . $subtlTitle . ' tepat sasaran.',
        ],
        [
            'date'  => '25 APR 2026',
            'title' => 'Pelaksanaan & Penyaluran Kegiatan Utama',
            'desc'  => 'Implementasi program ' . $subtlTitle . ' di lapangan bersama relawan dan mitra lokal.',
        ],
        [
            'date'  => '18 MEI 2026',
            'title' => 'Pendampingan & Pemantauan Berkala',
            'desc'  => 'Monitoring rutin untuk memastikan seluruh penerima manfaat merasakan dampak optimal.',
        ],
        [
            'date'  => '09 JUN 2026',
            'title' => 'Evaluasi & Laporan Transparansi',
            'desc'  => 'Penyusunan dokumentasi dan laporan capaian ' . $subtlTitle . ' untuk para donatur serta mitra.',
        ],
    ]);
@endphp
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
