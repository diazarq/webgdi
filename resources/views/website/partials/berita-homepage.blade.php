{{-- ============================================================ --}}
{{-- Section Berita / Blog Homepage                                --}}
{{-- Grid kartu berita (kiri) + sidebar Popular posts (kanan, sticky) --}}
{{-- Pagination (Prev / nomor halaman / Next) di bawah grid --}}
{{-- ============================================================ --}}

@php
    /* ---- Format tanggal Indonesia singkat, contoh: 25 Apr 2026 ---- */
    $bulanPendek = [
        '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
        '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
        '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
    ];
    $formatTanggal = function ($tanggal) use ($bulanPendek) {
        if (empty($tanggal)) {
            return '';
        }
        return date('d', strtotime($tanggal)) . ' '
            . ($bulanPendek[date('m', strtotime($tanggal))] ?? '') . ' '
            . date('Y', strtotime($tanggal));
    };

    /* ---- Ringkasan (excerpt) singkat dari konten berita ---- */
    $potongExcerpt = function ($teks, $panjang = 130) {
        $bersih = trim(preg_replace('/\s+/', ' ', strip_tags($teks ?? '')));
        if ($bersih === '') {
            return '';
        }
        return mb_strlen($bersih) > $panjang ? mb_substr($bersih, 0, $panjang) . '...' : $bersih;
    };

    /* ---- Encoder URL gambar (aman untuk spasi/karakter khusus seperti "download (4).jpeg") ---- */
    $encodeImgUrl = function ($rawPath) {
        if (empty($rawPath)) {
            return asset('images/blog/sedekah-ramadhan.jpg');
        }
        $clean = ltrim(str_replace('\\', '/', $rawPath), '/');
        if (preg_match('#^https?://#i', $clean)) {
            return $clean;
        }
        return asset(implode('/', array_map('rawurlencode', explode('/', $clean))));
    };

    /* ---- Resolver rubrik KabarGDI (gdinews / gdijourney / gdisalam) ---- */
    $resolveRubric = function ($item) {
        $j = strtolower(trim((string) ($item->jenis ?? '')));
        $k = strtolower(trim((string) ($item->kategori ?? '')));
        if (in_array($j, ['gdijourney', 'lazjourney', 'journey']) || strpos($k, 'journey') !== false) {
            return ['slug' => 'gdijourney', 'label' => 'GDIJourney'];
        }
        if (in_array($j, ['gdisalam', 'lazsalam', 'salam', 'edukasi']) || strpos($k, 'salam') !== false) {
            return ['slug' => 'gdisalam', 'label' => 'GDISalam'];
        }
        return ['slug' => 'gdinews', 'label' => 'GDINews'];
    };

    /* ---- Data demo bertema Islami/donasi (fallback bila DB kosong) ---- */
    $beritaDemo = collect([
        (object) [
            'title'        => 'Program Pemberdayaan Desa Binaan',
            'slug'         => null,
            'featured_img' => 'images/blog/sedekah-ramadhan.jpg',
            'jenis'        => 'gdinews',
            'kategori'     => 'GDINews',
            'date_publish' => '2026-04-25',
            'content'      => 'Pelatihan keterampilan dan pemberian modal usaha mikro bagi keluarga dhuafa di desa binaan agar mampu berdiri sendiri secara ekonomi.',
        ],
        (object) [
            'title'        => 'Laporan Penyaluran Zakat',
            'slug'         => null,
            'featured_img' => 'images/blog/panas.jpg',
            'jenis'        => 'gdinews',
            'kategori'     => 'GDINews',
            'date_publish' => '2026-04-18',
            'content'      => 'Transparansi penyaluran zakat, infak, dan sedekah para donatur kepada delapan asnaf di berbagai wilayah sepanjang triwulan ini.',
        ],
        (object) [
            'title'        => 'Santunan Anak Yatim & Dhuafa',
            'slug'         => null,
            'featured_img' => 'images/blog/2e10e7a278d7e5b7b0bf939a2399f97a.jpg',
            'jenis'        => 'gdijourney',
            'kategori'     => 'GDIJourney',
            'date_publish' => '2026-04-10',
            'content'      => 'Program santunan rutin untuk anak yatim dan dhuafa sebagai wujud kepedulian bersama dalam merangkul serta meringankan beban saudara kita.',
        ],
        (object) [
            'title'        => 'Kajian: Zakat Penghapus Dosa',
            'slug'         => null,
            'featured_img' => 'images/blog/qiyamullail.jpg',
            'jenis'        => 'gdisalam',
            'kategori'     => 'GDISalam',
            'date_publish' => '2026-04-05',
            'content'      => 'Membahas hikmah zakat dan kedudukannya sebagai pembersih harta sekaligus penghapus dosa dalam menumbuhkan ketenangan jiwa.',
        ],
        (object) [
            'title'        => 'Ekspedisi Tebar Al-Quran untuk Pedalaman',
            'slug'         => null,
            'featured_img' => 'images/blog/rice-learnreliggions-com.jpg',
            'jenis'        => 'gdijourney',
            'kategori'     => 'GDIJourney',
            'date_publish' => '2026-03-30',
            'content'      => 'Menyalurkan ratusan mushaf Al-Quran ke wilayah pedalaman sebagai langkah menumbuhkan generasi Quran yang tinggi ilmu dan akhlaknya.',
        ],
        (object) [
            'title'        => 'Wakaf Sumur Bersih untuk Desa Terisolasi',
            'slug'         => null,
            'featured_img' => 'images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg',
            'jenis'        => 'gdijourney',
            'kategori'     => 'GDIJourney',
            'date_publish' => '2026-03-21',
            'content'      => 'Wakaf sumur bor memberikan akses air bersih bagi warga desa terpencil, memudahkan ibadah sekaligus memenuhi kebutuhan harian.',
        ],
        (object) [
            'title'        => 'Jumat Berkah: Berbagi 500 Nasi Kotak',
            'slug'         => null,
            'featured_img' => 'images/blog/cat.jpg',
            'jenis'        => 'gdijourney',
            'kategori'     => 'GDIJourney',
            'date_publish' => '2026-03-14',
            'content'      => 'Setiap Jumat, relawan membagikan nasi kotak gratis kepada pekerja harian dan dhuafa di sekitar kota sebagai amal jariyah yang berkesinambungan.',
        ],
        (object) [
            'title'        => 'Beasiswa Pendidikan Anak Yatim',
            'slug'         => null,
            'featured_img' => 'images/blog/download (4).jpeg',
            'jenis'        => 'gdisalam',
            'kategori'     => 'GDISalam',
            'date_publish' => '2026-03-07',
            'content'      => 'Program beasiswa pendidikan dari jenjang SD hingga SMA bagi anak yatim berprestasi agar tetap semangat meraih cita-cita tinggi.',
        ],
        (object) [
            'title'        => 'Qurban Tahunan: Daging Sampai ke Pelosok',
            'slug'         => null,
            'featured_img' => 'images/blog/wow.jpeg',
            'jenis'        => 'gdinews',
            'kategori'     => 'GDINews',
            'date_publish' => '2026-02-28',
            'content'      => 'Penyaluran daging qurban ke desa-desa terpencil yang jarang mendapat jatah qurban, dibagikan tepat pada hari raya Idul Adha.',
        ],
        (object) [
            'title'        => 'Pembangunan Mushaf Al-Quran Desa',
            'slug'         => null,
            'featured_img' => 'images/blog/qiyamullail.jpg',
            'jenis'        => 'gdisalam',
            'kategori'     => 'GDISalam',
            'date_publish' => '2026-02-20',
            'content'      => 'Pembangunan mushala dan TPA untuk menghidupkan kembali semangat belajar Al-Quran di lingkungan desa binaan yayasan.',
        ],
        (object) [
            'title'        => 'Pelatihan Menjahit untuk Ibu Rumah Tangga',
            'slug'         => null,
            'featured_img' => 'images/blog/sedekah-ramadhan.jpg',
            'jenis'        => 'gdijourney',
            'kategori'     => 'GDIJourney',
            'date_publish' => '2026-02-12',
            'content'      => 'Pelatihan keterampilan menjahit bagi ibu-ibu dhuafa agar mampu menghasilkan pemasukan tambahan bagi keluarga di rumah.',
        ],
        (object) [
            'title'        => 'Donasi Alat Tulis ke Sekolah Dhuafa',
            'slug'         => null,
            'featured_img' => 'images/blog/rice-learnreliggions-com.jpg',
            'jenis'        => 'gdinews',
            'kategori'     => 'GDINews',
            'date_publish' => '2026-02-05',
            'content'      => 'Pengadaan buku, alat tulis, dan tas sekolah bagi siswa-siswi dhuafa agar semangat belajar mereka tidak pernah padam.',
        ],
        (object) [
            'title'        => 'Kajian Bulanan: Sabar dan Syukur',
            'slug'         => null,
            'featured_img' => 'images/blog/qiyamullail.jpg',
            'jenis'        => 'gdisalam',
            'kategori'     => 'GDISalam',
            'date_publish' => '2026-01-28',
            'content'      => 'Kajian rutin bulanan membedah makna sabar dan syukur sebagai kunci ketenangan hati dalam menghadapi lika-liku kehidupan.',
        ],
        (object) [
            'title'        => 'Buka Puasa Bersama Anak Yatim',
            'slug'         => null,
            'featured_img' => 'images/blog/cat.jpg',
            'jenis'        => 'gdisalam',
            'kategori'     => 'GDISalam',
            'date_publish' => '2026-01-20',
            'content'      => 'Menghadirkan kebersamaan berbuka puasa dan tausiyah hangat bersama anak-anak yatim binaan di bulan penuh berkah.',
        ],
        (object) [
            'title'        => 'Lomba Tahfiz Anak Berprestasi',
            'slug'         => null,
            'featured_img' => 'images/blog/download (4).jpeg',
            'jenis'        => 'gdisalam',
            'kategori'     => 'GDISalam',
            'date_publish' => '2026-01-13',
            'content'      => 'Ajang kompetisi hafalan Al-Quran juz 30 bagi anak-anak dalam rangka memotivasi generasi cinta Al-Quran.',
        ],
        (object) [
            'title'        => 'Hidroponik untuk Ketahanan Pangan',
            'slug'         => null,
            'featured_img' => 'images/blog/wow.jpeg',
            'jenis'        => 'gdijourney',
            'kategori'     => 'GDIJourney',
            'date_publish' => '2026-01-06',
            'content'      => 'Pembuatan kebun hidroponik sederhana untuk keluarga dhuafa sebagai sumber sayur sehat dan nilai ekonomi baru.',
        ],
        (object) [
            'title'        => 'Bantuan Korban Bencana Alam',
            'slug'         => null,
            'featured_img' => 'images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg',
            'jenis'        => 'gdinews',
            'kategori'     => 'GDINews',
            'date_publish' => '2025-12-29',
            'content'      => 'Respon cepat penyaluran bantuan logistik, sandang, dan layanan dapur umum bagi warga terdampak bencana.',
        ],
        (object) [
            'title'        => 'Ambulance Gratis 24 Jam',
            'slug'         => null,
            'featured_img' => 'images/blog/panas.jpg',
            'jenis'        => 'gdinews',
            'kategori'     => 'GDINews',
            'date_publish' => '2025-12-21',
            'content'      => 'Layanan ambulance gratis siap sedia 24 jam untuk memudahkan akses kesehatan bagi masyarakat yang membutuhkan.',
        ],
    ]);

    /* ---- Semua berita: seluruh artikel terbit dari DB (fallback ke demo jika DB kosong) ---- */
    $semuaBerita = collect(@$blogHome ?? [])->values();
    if ($semuaBerita->isEmpty()) {
        $semuaBerita = $beritaDemo;
    }
    $rubricTotals = [
        'all'        => $semuaBerita->count(),
        'gdinews'    => 0,
        'gdijourney' => 0,
        'gdisalam'   => 0,
    ];
    foreach ($semuaBerita as $sbItem) {
        $rSlug = $resolveRubric($sbItem)['slug'];
        if (isset($rubricTotals[$rSlug])) {
            $rubricTotals[$rSlug]++;
        }
    }
    $perHalaman = 6;  /* jumlah kartu per halaman */
    $totalBerita = $semuaBerita->count();
    $totalHalaman = max(1, (int) ceil($totalBerita / $perHalaman));
    $halamanAktif = (int) (@$_GET['halaman'] ?? 1);
    $halamanAktif = min(max(1, $halamanAktif), $totalHalaman);
    /* Rentang indeks kartu pada halaman aktif (untuk slicing tampilan) */
    $mulaiData = ($halamanAktif - 1) * $perHalaman;
    $akhirData = min($mulaiData + $perHalaman, $totalBerita);
    /* Teks informasi halaman: "Menampilkan X - Y dari Z berita" */
    $dariTampil = $totalBerita > 0 ? $mulaiData + 1 : 0;
    $sampaiTampil = $totalBerita > 0 ? $akhirData : 0;

    /* ---- Sidebar: Popular posts (fallback ke data demo bila DB kosong) ---- */
    $beritaPopuler = collect(@$blogHomePopular ?? (@$blogHome ?? []));
    if ($beritaPopuler->isEmpty()) {
        $beritaPopuler = $beritaDemo;
    }
    $beritaPopuler = $beritaPopuler->take(5);
@endphp

<section class="blog-section" id="berita-blog-homepage">
    <div class="container">

        <!-- Heading Section -->
        <div class="blog-section__heading">
            <span class="blog-section__tagline">Berita</span>
            <h2 class="blog-section__title">Kabar Kebaikan dan Inspirasi</h2>
            <p class="blog-section__desc">
                Ikuti perkembangan informasi zakat, infak, sedekah, wakaf, kajian, serta program sosial
                Yayasan Graha Dhuafa Indonesia.
            </p>
        </div>

        <!-- Layout: Kiri (grid berita) + Kanan (sidebar Popular posts) -->
        <div class="blog-layout">
            <!-- ======= Bagian Kiri: Filter rubrik + Grid kartu berita besar (2 kolom per baris) ======= -->
            <div class="blog-layout__main">
                <div class="blog-layout__main-sticky">
                    <div class="blog-rubric-tabs" id="blogRubricTabs" role="tablist" aria-label="Filter rubrik KabarGDI">
                        <button type="button" class="blog-rubric-tab is-active" data-rubric-filter="all" role="tab" aria-selected="true">
                            Semua <span class="blog-rubric-tab__count">{{ $rubricTotals['all'] }}</span>
                        </button>
                        <button type="button" class="blog-rubric-tab" data-rubric-filter="gdinews" role="tab" aria-selected="false">
                            GDINews <span class="blog-rubric-tab__count">{{ $rubricTotals['gdinews'] }}</span>
                        </button>
                        <button type="button" class="blog-rubric-tab" data-rubric-filter="gdijourney" role="tab" aria-selected="false">
                            GDIJourney <span class="blog-rubric-tab__count">{{ $rubricTotals['gdijourney'] }}</span>
                        </button>
                        <button type="button" class="blog-rubric-tab" data-rubric-filter="gdisalam" role="tab" aria-selected="false">
                            GDISalam <span class="blog-rubric-tab__count">{{ $rubricTotals['gdisalam'] }}</span>
                        </button>
                    </div>

                    <div class="news-grid" id="news-grid">
                    @foreach($semuaBerita as $dt)
                        @php
                            $rubric = $resolveRubric($dt);
                            $urlDetail = !empty($dt->slug) ? '/blog/' . $dt->slug : '/blog/jenis/' . $rubric['slug'];
                            $excerpt = $potongExcerpt($dt->content ?? '');
                            $idxBerita = $loop->index;
                            $diLuarHalaman = $idxBerita < $mulaiData || $idxBerita >= $akhirData;
                        @endphp
                        <article class="news-card{{ $diLuarHalaman ? ' news-card--hidden' : '' }}" data-news-index="{{ $idxBerita }}" data-rubric="{{ $rubric['slug'] }}">
                            <a href="{{ $urlDetail }}" class="news-card__image">
                                <img src="{{ $encodeImgUrl($dt->featured_img ?? '') }}" alt="{{ $dt->title }}" loading="lazy">
                            </a>
                            <div class="news-card__body">
                                <h3 class="news-card__title">
                                    <a href="{{ $urlDetail }}">{{ $dt->title }}</a>
                                </h3>
                                <div class="news-card__meta">
                                    <span>{{ $formatTanggal($dt->date_publish) }}</span>
                                    <span class="news-card__dot"></span>
                                    <a href="{{ url('/blog/jenis/' . $rubric['slug']) }}" class="news-card__rubric-link">{{ $rubric['label'] }}</a>
                                </div>
                                <p class="news-card__excerpt">
                                    {{ $excerpt !== '' ? $excerpt : 'Baca selengkapnya kabar kebaikan program zakat, infak, sedekah, dan wakaf bersama Yayasan Graha Dhuafa Indonesia.' }}
                                </p>
                                <a href="{{ $urlDetail }}" class="news-card__btn">
                                    View Detail <span class="news-card__btn-icon">&#10142;</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                    </div>

                    <!-- Penghitung jumlah berita tampil (berubah tiap filter / Next / Prev) -->
                    <p class="news-counter" id="news-counter">Menampilkan <strong>{{ $dariTampil }} - {{ $sampaiTampil }}</strong> dari {{ $totalBerita }} berita</p>

                    <!-- Pagination: Prev / nomor halaman / Next -->
                    <nav class="blog-pagination" id="blog-pagination" aria-label="Navigasi halaman berita"{{ $totalHalaman <= 1 ? ' hidden' : '' }}>
                        <ul class="blog-pagination__list" id="blog-pagination-list"></ul>
                    </nav>
                </div>
            </div>

            <!-- ======= Bagian Kanan: Sidebar (sticky + area scroll sendiri) ======= -->
            <aside class="blog-layout__sidebar">
                <!-- Popular posts -->
                <div class="sidebar-box">
                    <h3 class="sidebar-box__title">Popular posts</h3>
                    <div class="popular-posts">
                        @foreach($beritaPopuler as $dt)
                            @php
                                $urlDetailPopuler = !empty($dt->slug) ? '/blog/' . $dt->slug : '/blog';
                            @endphp
                            <div class="popular-post">
                                <a href="{{ $urlDetailPopuler }}" class="popular-post__image">
                                    <img src="{{ $encodeImgUrl($dt->featured_img ?? '') }}" alt="{{ $dt->title }}" loading="lazy">
                                </a>
                                <div class="popular-post__content">
                                    <h4><a href="{{ $urlDetailPopuler }}">{{ $dt->title }}</a></h4>
                                    <div class="popular-post__meta">
                                        <span>{{ $formatTanggal($dt->date_publish) }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<script>
/* ===== Filter rubrik + Pagination tanpa reload ===== */
(function () {
    var grid = document.getElementById('news-grid');
    var nav = document.getElementById('blog-pagination');
    var navList = document.getElementById('blog-pagination-list');
    var counter = document.getElementById('news-counter');
    var tabsWrap = document.getElementById('blogRubricTabs');
    if (!grid || !nav || !navList || !counter) return;

    var perHalaman = {{ $perHalaman }};
    var allCards = Array.from(grid.querySelectorAll('.news-card'));
    var currentRubric = 'all';
    var currentPage = parseInt((window.location.search.match(/halaman=(\d+)/) || [])[1], 10) || 1;

    function clamp(no, min, max) {
        return Math.min(Math.max(no, min), max);
    }

    function getFilteredCards() {
        if (currentRubric === 'all') return allCards;
        return allCards.filter(function (card) {
            return card.getAttribute('data-rubric') === currentRubric;
        });
    }

    function buildPagination(totalHalaman) {
        if (totalHalaman <= 1) {
            nav.hidden = true;
            navList.innerHTML = '';
            return;
        }
        nav.hidden = false;
        var mulai = Math.max(1, currentPage - 2);
        var akhir = Math.min(totalHalaman, mulai + 4);
        mulai = Math.max(1, akhir - 4);

        var html = '';
        html += '<li class="blog-pagination__item' + (currentPage <= 1 ? ' blog-pagination__item--disabled' : '') + '">'
             + '<a class="blog-pagination__link" data-page="prev" href="#berita-blog-homepage" aria-label="Halaman sebelumnya"'
             + (currentPage <= 1 ? ' tabindex="-1"' : '') + '>&#10094; Prev</a></li>';

        if (mulai > 1) {
            html += '<li class="blog-pagination__item"><a class="blog-pagination__link" data-page="1" href="#berita-blog-homepage">1</a></li>';
            html += '<li class="blog-pagination__item blog-pagination__item--gap"><span>...</span></li>';
        }
        for (var no = mulai; no <= akhir; no++) {
            html += '<li class="blog-pagination__item' + (no === currentPage ? ' blog-pagination__item--active' : '') + '">'
                 + '<a class="blog-pagination__link" data-page="' + no + '" href="#berita-blog-homepage"'
                 + (no === currentPage ? ' aria-current="page"' : '') + '>' + no + '</a></li>';
        }
        if (akhir < totalHalaman) {
            html += '<li class="blog-pagination__item blog-pagination__item--gap"><span>...</span></li>';
            html += '<li class="blog-pagination__item"><a class="blog-pagination__link" data-page="' + totalHalaman + '" href="#berita-blog-homepage">' + totalHalaman + '</a></li>';
        }
        html += '<li class="blog-pagination__item' + (currentPage >= totalHalaman ? ' blog-pagination__item--disabled' : '') + '">'
             + '<a class="blog-pagination__link" data-page="next" href="#berita-blog-homepage" aria-label="Halaman berikutnya"'
             + (currentPage >= totalHalaman ? ' tabindex="-1"' : '') + '>Next &#10095;</a></li>';

        navList.innerHTML = html;
    }

    function render(no, updateUrl) {
        var filtered = getFilteredCards();
        var total = filtered.length;
        var totalHalaman = Math.max(1, Math.ceil(total / perHalaman));
        currentPage = clamp(no, 1, totalHalaman);

        var mulai = (currentPage - 1) * perHalaman;
        var akhir = Math.min(mulai + perHalaman, total);

        allCards.forEach(function (card) {
            card.classList.add('news-card--hidden');
            card.classList.remove('news-card--show');
        });

        filtered.forEach(function (card, idx) {
            if (idx >= mulai && idx < akhir) {
                card.classList.remove('news-card--hidden');
                void card.offsetWidth;
                card.classList.add('news-card--show');
            }
        });

        var dariN = total > 0 ? mulai + 1 : 0;
        var sampaiN = total > 0 ? akhir : 0;
        counter.innerHTML = 'Menampilkan <strong>' + dariN + ' - ' + sampaiN + '</strong> dari ' + total + ' berita';
        buildPagination(totalHalaman);

        if (updateUrl && window.history && history.pushState) {
            var url = new URL(window.location.href);
            url.searchParams.set('halaman', currentPage);
            history.pushState({}, '', url);
        }
    }

    if (tabsWrap) {
        tabsWrap.addEventListener('click', function (e) {
            var tab = e.target.closest('[data-rubric-filter]');
            if (!tab) return;
            currentRubric = tab.getAttribute('data-rubric-filter') || 'all';
            tabsWrap.querySelectorAll('[data-rubric-filter]').forEach(function (b) {
                var isAct = b === tab;
                b.classList.toggle('is-active', isAct);
                b.setAttribute('aria-selected', isAct ? 'true' : 'false');
            });
            render(1, true);
        });
    }

    nav.addEventListener('click', function (e) {
        var a = e.target.closest('a.blog-pagination__link');
        if (!a) return;
        var li = a.closest('.blog-pagination__item');
        if (li && li.classList.contains('blog-pagination__item--disabled')) return;

        e.preventDefault();
        var page = a.getAttribute('data-page');
        if (page === 'prev') render(currentPage - 1, true);
        else if (page === 'next') render(currentPage + 1, true);
        else render(parseInt(page, 10), true);
    });

    window.addEventListener('popstate', function () {
        var m = window.location.search.match(/halaman=(\d+)/);
        render(m ? parseInt(m[1], 10) : 1, false);
    });

    render(currentPage, false);
})();
</script>

<style>
/* ===== Section ===== */
.blog-section {
    padding: 70px 0 90px;
    background-color: #f7f7f7;
    /* Offset saat lompat anchor (#berita-blog-homepage) agar tidak tertutup header */
    scroll-margin-top: 90px;
}

.blog-section__heading {
    text-align: center;
    margin-bottom: 50px;
}

.blog-section__tagline {
    display: inline-block;
    color: #FF6B35;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.blog-section__title {
    color: #00C89D;
    font-size: 2.2rem;
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 12px;
}

.blog-section__desc {
    color: #6b7280;
    font-size: 0.95rem;
    max-width: 640px;
    margin: 0 auto;
}

/* ===== Layout utama: kiri (grid) + kanan (sidebar) ===== */
.blog-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 330px;
    gap: 40px;
    align-items: start;
}

/* Kolom kiri: mengalir NORMAL mengikuti scroll halaman (tanpa sticky,
   tanpa scroll internal) supaya scroll terasa natural seperti section lain. */
.blog-layout__main {
    min-width: 0;
}

/* Wrapper isi kolom kiri: tanpa perilaku khusus — hanya penanda struktur.
   (Dulu sticky + scroll internal, kini normal agar scroll halaman mengalir.) */
.blog-layout__main-sticky {
    /* natural flow */
}

/* Sidebar: menempel (sticky) DIAM di tempat saat halaman di-scroll.
   top: 120px = jarak aman di bawah navbar; berganti ke 90px saat scroll
   (navbar homepage mengecil). Angka harus lebih kecil dari tinggi viewport
   dikurangi tinggi sidebar agar sticky punya ruang bergerak. */
.blog-layout__sidebar {
    position: sticky;
    top: 120px;
}

/* ===== Grid berita 2 kolom ===== */
.news-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 30px;
}

/* Kartu di luar halaman pagination aktif disembunyikan (ditampilkan via JS).
   !important WAJIB: rule .news-card (display:flex) ditulis setelah rule ini,
   tanpa !important dia akan menimpa display:none-nya (specificity sama). */
.news-card--hidden {
    display: none !important;
}

/* Penghitung jumlah berita tampil */
.news-counter {
    text-align: center;
    color: #6b7280;
    font-size: 0.9rem;
    margin-top: 28px;
    margin-bottom: 4px;
}

.news-counter strong {
    color: #00C89D;
}

/* Animasi halus saat kartu muncul ketika berpindah halaman pagination */
.news-card--show {
    animation: newsCardFadeIn 0.45s ease both;
}

@keyframes newsCardFadeIn {
    from {
        opacity: 0;
        transform: translateY(16px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ===== Kartu berita ===== */
.news-card {
    background: #fff;
    border: 1px solid #eef1f5;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 14px rgba(0, 0, 0, 0.07);
    transition: box-shadow 0.3s ease, transform 0.3s ease, opacity 0.4s ease;
    display: flex;
    flex-direction: column;
    opacity: 1;
}

.news-card:hover {
    box-shadow: 0 14px 34px rgba(0, 0, 0, 0.14);
    transform: translateY(-4px);
}

/* Gambar utama di atas dengan sudut tumpul (border-radius: 8px) */
.news-card__image {
    display: block;
    overflow: hidden;
    aspect-ratio: 16 / 10;
    border-radius: 8px 8px 0 0;
}

.news-card__image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.news-card:hover .news-card__image img {
    transform: scale(1.06);
}

.news-card__body {
    padding: 22px 24px 26px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.news-card__title {
    font-size: 1.15rem;
    font-weight: 700;
    color: #1e2a3a;
    margin-bottom: 10px;
    line-height: 1.4;
}

.news-card__title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.3s ease;
}

.news-card__title a:hover {
    color: #00C89D;
}

/* Tanggal & kategori di bawah judul */
.news-card__meta {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.78rem;
    color: #8a94a6;
    margin-bottom: 14px;
}

.news-card__dot {
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: #00C89D;
    display: inline-block;
}

.news-card__excerpt {
    font-size: 0.9rem;
    color: #6b7280;
    line-height: 1.7;
    margin-bottom: 20px;
    flex: 1;
}

/* Tombol "View Detail" outlined (garis tepi tipis) */
.news-card__btn {
    align-self: flex-start;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 22px;
    border: 1px solid #1e2a3a;
    border-radius: 5px;
    color: #1e2a3a;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.news-card__btn-icon {
    font-size: 0.8rem;
    line-height: 1;
}

.news-card__btn:hover {
    background: #00C89D;
    border-color: #00C89D;
    color: #fff;
}

/* ===== Pagination (Prev / nomor halaman / Next) ===== */
.blog-pagination {
    margin-top: 44px;
}

.blog-pagination__list {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    list-style: none;
    margin: 0;
    padding: 0;
}

.blog-pagination__link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    padding: 0 14px;
    background: #fff;
    border: 1px solid #1e2a3a;
    border-radius: 30px;
    color: #1e2a3a;
    font-size: 0.9rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s ease;
}

.blog-pagination__link:hover {
    background: #00C89D;
    border-color: #00C89D;
    color: #fff;
    box-shadow: 0 10px 24px rgba(0, 200, 157, 0.35);
}

.blog-pagination__item--active .blog-pagination__link {
    background: #00C89D;
    border-color: #00C89D;
    color: #fff;
}

.blog-pagination__item--disabled .blog-pagination__link {
    opacity: 0.45;
    pointer-events: none;
}

.blog-pagination__item--gap span {
    display: inline-block;
    padding: 0 4px;
    color: #8a94a6;
    font-weight: 700;
}

/* ===== Sidebar box (Popular posts) ===== */
.sidebar-box {
    background: #fff;
    border: 1px solid #eef1f5;
    border-radius: 12px;
    padding: 24px 26px;
    box-shadow: 0 2px 14px rgba(0, 0, 0, 0.07);
    margin-bottom: 30px;
}

.sidebar-box:last-child {
    margin-bottom: 0;
}

.sidebar-box__title {
    font-size: 1.15rem;
    font-weight: 800;
    color: #1e2a3a;
    margin-bottom: 16px;
    padding-bottom: 14px;
    border-bottom: 2px solid #eef1f5;
    position: relative;
}

.sidebar-box__title::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -2px;
    width: 46px;
    height: 2px;
    background: #00C89D;
}

/* ===== Popular posts: thumbnail kecil kiri + judul & tanggal kanan ===== */
.popular-post {
    display: flex;
    align-items: center;
    gap: 16px;
}

.popular-post + .popular-post {
    margin-top: 20px;
}

.popular-post__image {
    flex: 0 0 78px;
    width: 78px;
    height: 62px;
    border-radius: 8px;
    overflow: hidden;
}

.popular-post__image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.popular-post__content h4 {
    font-size: 0.92rem;
    font-weight: 700;
    margin-bottom: 6px;
    line-height: 1.4;
}

.popular-post__content h4 a {
    color: #1e2a3a;
    text-decoration: none;
    transition: color 0.3s ease;
}

.popular-post__content h4 a:hover {
    color: #00C89D;
}

.popular-post__meta {
    font-size: 0.76rem;
    color: #8a94a6;
}

/* ===== Filter Rubrik Tabs ===== */
.blog-rubric-tabs {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    margin-bottom: 26px;
}

.blog-rubric-tab {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 18px;
    border-radius: 999px;
    border: 1px solid #d5e2db;
    background: #ffffff;
    color: #1e2a3a;
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.22s ease;
}

.blog-rubric-tab:hover {
    border-color: #00875A;
    color: #00875A;
}

.blog-rubric-tab.is-active {
    background: #00875A;
    border-color: #00875A;
    color: #ffffff;
    box-shadow: 0 8px 18px -8px rgba(0, 135, 90, 0.45);
}

.blog-rubric-tab__count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 22px;
    height: 20px;
    padding: 0 6px;
    border-radius: 999px;
    background: rgba(15, 23, 42, 0.08);
    font-size: 0.74rem;
    font-weight: 700;
}

.blog-rubric-tab.is-active .blog-rubric-tab__count {
    background: rgba(255, 255, 255, 0.24);
    color: #ffffff;
}

.news-card__rubric-link {
    color: #00875A;
    font-weight: 700;
    text-decoration: none;
    transition: color 0.2s ease;
}

.news-card__rubric-link:hover {
    color: #FF6B35;
}

/* ===== Responsive ===== */
@media (max-width: 1199px) {
    .blog-layout {
        grid-template-columns: minmax(0, 1fr) 300px;
        gap: 30px;
    }
}

@media (max-width: 991px) {
    .blog-layout {
        grid-template-columns: 1fr;
        gap: 36px;
    }

    /* Sidebar tidak menempel di layar kecil (menumpuk normal) */
    .blog-layout__sidebar {
        position: static;
    }

    .news-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 22px;
    }
}

@media (max-width: 575px) {
    .news-grid {
        grid-template-columns: 1fr;
    }

    .blog-section__title {
        font-size: 1.7rem;
    }
}
</style>
