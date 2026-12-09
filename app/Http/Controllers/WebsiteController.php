<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Program;
use App\Models\ProgramImplementasi;
use App\Models\ProgramLanding;
use App\Models\ProgramDokumentasi;
use App\Models\ProgramStatistik;
use App\Models\ProgramFaq;
use App\Models\ProgramManfaat;
use App\Models\ProgramGaleri;
use App\Models\ProgramRealisasi;
use App\Models\Blog;
use App\Models\Message;
use App\Models\Widget;
use App\Models\Bank;
use App\Models\Payment;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File; 
use Illuminate\Support\Arr;
use Illuminate\Http\Request;


class WebsiteController extends Controller
{
    protected $bulan = [
        '01' => 'Januari',
        '02' => 'Februari',
        '03' => 'Maret',
        '04' => 'April',
        '05' => 'Mei',
        '06' => 'Juni',
        '07' => 'Juli',
        '08' => 'Agustus',
        '09' => 'September',
        '10' => 'Oktober',
        '11' => 'November',
        '12' => 'Desember'
    ];

    public function __construct(){
        
    }

    public function index($slug=null){
        $detail = [];
        if($slug){
            if($slug == 'kalkulator-zakat'){
                return $this->index_kalkulator_zakat();
            }
            if($slug == 'tentang-zakat'){
                return $this->index_about_zakat();
            }
            if($slug == 'lazgdi'){
                return $this->index_lazgdi();
            }
            if($slug == 'program'){
                return $this->index_program_hub();
            }
            if(ProgramImplementasi::where('slug', $slug)->exists()){
                return $this->index_pilar($slug);
            }
            if($slug != 'donasi'){
                $detail = Menu::where('slug', $slug)->first();
                $parentID = $detail ? ($detail->parent_id == 0 ? $detail->id : $detail->parent_id) : null;
            }
            if($detail){
                switch($detail->page_type){
                    case 'general':
                        return view('website.page-general', [
                            'pageTitle' => $detail->title,
                            'detail' => $detail,
                            'active' => ['menu'.$parentID => 'current']
                        ]);
                        break;
    
                    case 'blog_list':
                        $search = trim((string) request('search', ''));
                        $blogQuery = Blog::where('status', 'publish');
                        if ($search !== '') {
                            $blogQuery->where(function ($q) use ($search) {
                                $q->where('title', 'like', '%' . $search . '%')
                                  ->orWhere('content', 'like', '%' . $search . '%');
                            });
                        }
                        $blog = $blogQuery->orderBy('date_publish', 'desc')->paginate(9);
                        $featuredBlog = Blog::where('status', 'publish')->orderBy('date_publish', 'desc')->first();
                        if (in_array(strtolower($detail->slug), ['gdinews', 'gdijourney', 'gdisalam', 'laznews', 'lazjourney', 'lazsalam'])) {
                            return app(\App\Http\Controllers\Website\BlogFrontController::class)->index(request(), null, $detail->slug);
                        }
                        $kategori = Blog::selectRaw('DISTINCT(kategori) as kategori')->get();
                        $blog = Blog::where('status', 'publish')->orderBy('date_publish', 'desc')->paginate(9);
                        $heroBlogs = Blog::where('status', 'publish')->orderBy('date_publish', 'desc')->take(4)->get();
                        $blogLatest = Blog::where('status', 'publish')->orderBy('date_publish', 'desc')->take(5)->get();
                        $kategori = Blog::select('kategori')
                            ->selectRaw('COUNT(*) as total')
                            ->where('status', 'publish')
                            ->groupBy('kategori')
                            ->get();
                        $totalAllPosts = Blog::where('status', 'publish')->count();
                        $rubricCounts = [
                            'laznews' => Blog::where('status', 'publish')->where(function ($q) {
                                $q->whereIn('jenis', ['laznews', 'kegiatan', 'news', 'berita'])
                                  ->orWhere('kategori', 'like', '%news%')
                                  ->orWhere('kategori', 'like', '%kegiatan%');
                            })->count(),
                            'lazjourney' => Blog::where('status', 'publish')->where(function ($q) {
                                $q->whereIn('jenis', ['lazjourney', 'journey'])
                                  ->orWhere('kategori', 'like', '%journey%');
                            })->count(),
                            'lazsalam' => Blog::where('status', 'publish')->where(function ($q) {
                                $q->whereIn('jenis', ['lazsalam', 'salam', 'edukasi'])
                                  ->orWhere('kategori', 'like', '%salam%');
                            })->count(),
                        ];
                        return view('website.page-kabarlaz', [
                            'pageTitle' => $detail->title,
                            'detail' => $detail,
                            'blog' => $blog,
                            'featuredBlog' => $featuredBlog,
                            'blogLatest' => $blogLatest,
                            'category' => $kategori,
                            'totalAllPosts' => $totalAllPosts,
                            'rubricCounts' => $rubricCounts,
                            'active' => ['menu'.$parentID => 'current']
                        ]);
                        break;
                    
                    case 'program_list':
                        $program = Program::selectRaw('*, (SELECT SUM(nominal) FROM program_donasis WHERE program_id = programs.id) as donasi')->where([
                            'status' => 'publish',
                            'program_type' => 'donation'
                        ])->get();
                        return view('website.page-program', [
                            'pageTitle' => $detail->title,
                            'detail' => $detail,
                            'active' => ['menu'.$parentID => 'current'],
                            'program' => $program,
                        ]);
                        break;
    
                    case 'gallery':
                        $files = File::files(public_path('images/gallery/'));
                        return view('website.page-gallery', [
                            'pageTitle' => $detail->title,
                            'detail' => $detail,
                            'active' => ['menu'.$parentID => 'current'],
                            'files' => $files
                        ]);
                        break;
    
                    case 'contact':
                        return view('website.page-contact', [
                            'pageTitle' => $detail->title,
                            'detail' => $detail,
                            'active' => ['menu'.$parentID => 'current'],
                            'slug' => $slug
                        ]);
                        break;
                }
            }else{
                $implProgram = ProgramImplementasi::where('slug', $slug)
                    ->orWhere('url_program', '/' . $slug)
                    ->first();
                if ($implProgram) {
                    return $this->index_pilar($implProgram->slug ?: $slug);
                }
                return view('404');
                /* return 404 */
            }
            
        }else{
            $slider = Widget::where([
                'type' => 'slider',
                'status' => 'A'
            ])->get();
            $program = Program::selectRaw('*, (SELECT SUM(nominal) FROM program_donasis WHERE program_id = programs.id) as donasi')->where([
                'status' => 'publish',
                'program_type' => 'donation'
            ])->limit(3)->get();
            $blog = Blog::where('status', 'publish')->orderBy('date_publish', 'desc')->limit(3)->get();
            $blogHome = Blog::where('status', 'publish')->orderBy('date_publish', 'desc')->limit(6)->get();
            $blogHomeCategory = Blog::select('kategori')
                ->selectRaw('COUNT(*) as total')
                ->where('status', 'publish')
                ->groupBy('kategori')
                ->orderByDesc('total')
                ->get();
            $blogHomePopular = Blog::where('status', 'publish')->orderBy('date_publish', 'desc')->limit(5)->get();
            $ads = Widget::where([
                'type' => 'ads',
                'status' => 'A'
            ])->first();
            $info = Widget::where([
                'type' => 'general',
                'status' => 'A'
            ])->first();
            $about = Widget::where([
                'type' => 'about',
                'status' => 'A'
            ])->first();
            $programImplementasi = ProgramImplementasi::where(function ($q) {
                $q->where('status', 'A')->orWhereNull('status');
            })->orderBy('id')->get();
            return view('website.homepage', [
                'pageTitle' => 'Yayasan Graha Dhuafa Indonesia',
                'slider' => $slider,
                'program' => $program,
                'blog' => $blog,
                'blogHome' => $blogHome,
                'blogHomeCategory' => $blogHomeCategory,
                'blogHomePopular' => $blogHomePopular,
                'ads' => $ads,
                'info' => $info,
                'about' => $about,
                'programImplementasi' => $programImplementasi
            ]);
        }
        
    }

    public function index_program($slug, $detailSlug=null){
        $detail = Menu::where('slug', 'program')->first();
        if($slug == 'donasi'){
            if($detailSlug){
                /* detail program donasi */
                $programDetail = Program::selectRaw('*, (SELECT SUM(nominal) FROM program_donasis WHERE program_id = programs.id) as donasi, (SELECT COUNT(donatur) FROM program_donasis WHERE program_id = programs.id) as donatur')
                                    ->where('slug', $detailSlug)->first();
                $programService = Program::where([
                    'status' => 'publish',
                    'program_type' => 'non-donation'
                ])->get();
                $programService = count($programService) > 0 ? $programService->random(1) : []; 

                $programRealisasi = ProgramRealisasi::where('program_id', $programDetail->id)->get();

                $programSuggest = Program::selectRaw('*, (SELECT SUM(nominal) FROM program_donasis WHERE program_id = programs.id) as donasi, (SELECT COUNT(donatur) FROM program_donasis WHERE program_id = programs.id) as donatur')
                            ->where('id', '<>', $programDetail->id)
                            ->where('program_type', 'donation')->get();
                $programSuggest = count($programSuggest) >= 3 ? $programSuggest->random(3): $programSuggest;

                return view('website.page-program-detail', [
                    'pageTitle' => $programDetail->title,
                    'active' => ['menu'.$detail->id => 'current'],
                    'parent' => 'Program',
                    'detail' => $programDetail,
                    'programService' => $programService,
                    'programRealisasi' => $programRealisasi,
                    'programSuggest' => $programSuggest
                ]);
            }else{
                $program = Program::selectRaw('*, (SELECT SUM(nominal) FROM program_donasis WHERE program_id = programs.id) as donasi')->where([
                    'status' => 'publish',
                    'program_type' => 'donation'
                ])->get();
                return view('website.page-program', [
                    'pageTitle' => 'Program Donasi',
                    'active' => ['menu'.$detail->id => 'current'],
                    'parent' => 'Program',
                    'program' => $program
                ]);
            }
            
        }else{
            /* detail program non donasi */
            $programDetail = Program::selectRaw('*, (SELECT SUM(nominal) FROM program_donasis WHERE program_id = programs.id) as donasi, (SELECT COUNT(donatur) FROM program_donasis WHERE program_id = programs.id) as donatur')
                                    ->where('slug', $slug)->first();
            $programService = Program::where([
                'status' => 'publish',
                'program_type' => 'non-donation'
            ])->get();
            $programService = count($programService) > 0 ? $programService->random(1) : []; 

            $programSuggest = Program::selectRaw('*, (SELECT SUM(nominal) FROM program_donasis WHERE program_id = programs.id) as donasi, (SELECT COUNT(donatur) FROM program_donasis WHERE program_id = programs.id) as donatur')
                        ->where('program_type', 'donation')->get();
            $programSuggest = count($programSuggest) >= 3 ? $programSuggest->random(3): $programSuggest;
            return view('website.page-program-detail', [
                'pageTitle' => $programDetail->title,
                'active' => ['menu'.$detail->id => 'current'],
                'parent' => 'Program',
                'detail' => $programDetail,
                'programService' => $programService,
                'programSuggest' => $programSuggest
            ]);
        }
    }

    /* ===== Konfigurasi halaman pilar program: Budaya, Cinta, Senyum ===== */
    protected function pilarConfig()
    {
        return [
            'budaya' => [
                'title'         => 'Budaya',
                'badge'         => '3 Program Unggulan',
                'tagline'       => 'Bangun Peradaban, Berakhlak & Berkarya',
                'description'   => "Merupakan program yang berkonsentrasi pada pembangunan lingkungan untuk memunculkan generasi yang kreatif, penuh karya dan Qur'ani.",
                'logo'          => 'website/assets/images/custom/budaya.png',
                'background'    => 'website/assets/images/backgrounds/page-header-bg-3.jpeg',
                'accent'        => '#34d399',
                'section_title' => 'Momen Kegiatan Program Budaya',
                'galeri'        => [
                    [
                        'src'     => asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg'),
                        'alt'     => 'Penyaluran manfaat wakaf untuk masyarakat',
                        'caption' => 'Wakaf & Hibah',
                        'tag'     => 'Wakaf',
                        'url'     => url('/wakaf-hibah'),
                    ],
                    [
                        'src'     => asset('images/blog/wow.jpeg'),
                        'alt'     => 'Penyaluran daging qurban Peace Qurban',
                        'caption' => 'Peace Qurban',
                        'tag'     => 'Qurban',
                        'url'     => url('/peace-qurban'),
                    ],
                    [
                        'src'     => asset('images/blog/qiyamullail.jpg'),
                        'alt'     => 'Kajian dan dzikir bersama masyarakat Bandung',
                        'caption' => 'Bandung Berdzikir',
                        'tag'     => 'Dakwah',
                        'url'     => url('/bandung-berdzikir'),
                    ],
                    [
                        'src'     => asset('images/blog/rice-learnreliggions-com.jpg'),
                        'alt'     => 'Program apresiasi Hadiah Guru Ngaji dan Guru Honorer',
                        'caption' => 'Hadiah Guru Ngaji & Honorer',
                        'tag'     => 'Pendidikan',
                        'url'     => url('/hadiah-guru-ngaji'),
                    ],
                    [
                        'src'     => asset('images/blog/sedekah-ramadhan.jpg'),
                        'alt'     => 'Distribusi mushaf Program Sedekah Al-Qur\'an ke pelosok',
                        'caption' => "Sedekah Al-Qur'an",
                        'tag'     => "Al-Qur'an",
                        'url'     => url('/sedekah-alquran'),
                    ],
                ],
            ],
            'cinta' => [
                'title'         => 'Cinta',
                'badge'         => '4 Program Unggulan',
                'tagline'       => 'Cepat, Inisiatif, Tanggap',
                'description'   => 'Program kepedulian cepat, inisiatif, dan tanggap LAZ Graha Dhuafa Indonesia melalui layanan pemulihan kesehatan dhuafa, tanggap bencana alam, pengadaan sembako, serta pemberdayaan UMKM masyarakat dhuafa.',
                'logo'          => 'website/assets/images/custom/cinta.png',
                'background'    => 'website/assets/images/backgrounds/page-header-bg-3.jpeg',
                'accent'        => '#facc15',
                'section_title' => 'Momen Kegiatan Program Cinta',
                'galeri'        => [
                    [
                        'src'     => asset('images/blog/2e10e7a278d7e5b7b0bf939a2399f97a.jpg'),
                        'alt'     => 'Cinta Bersama — Membantu pemulihan kesehatan masyarakat dhuafa',
                        'caption' => 'Cinta Bersama',
                        'tag'     => 'Kesehatan',
                        'url'     => url('/cinta-bersama'),
                    ],
                    [
                        'src'     => asset('images/blog/wow.jpeg'),
                        'alt'     => 'Cinta Bersatu — Membantu korban terdampak bencana alam maupun pandemi',
                        'caption' => 'Cinta Bersatu',
                        'tag'     => 'Tanggap Bencana',
                        'url'     => url('/cinta-bersatu'),
                    ],
                    [
                        'src'     => asset('images/blog/rice-learnreliggions-com.jpg'),
                        'alt'     => 'Cinta Bergerak — Pengadaan sembako untuk masyarakat dhuafa',
                        'caption' => 'Cinta Bergerak',
                        'tag'     => 'Sembako',
                        'url'     => url('/cinta-bergerak'),
                    ],
                    [
                        'src'     => asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg'),
                        'alt'     => 'Insan Kreatif — Pelatihan, pembinaan, dan modal kerja dhuafa',
                        'caption' => 'Insan Kreatif',
                        'tag'     => 'Pemberdayaan',
                        'url'     => url('/insan-kreatif'),
                    ],
                ],
            ],
            'senyum' => [
                'title'         => 'Senyum',
                'badge'         => '3 Program Unggulan',
                'tagline'       => 'Sedekah Anak Yatim Dhuafa Mandiri',
                'description'   => 'Program sedekah anak yatim dhuafa mandiri LAZ Graha Dhuafa Indonesia melalui bantuan pendidikan, kesehatan, kesejahteraan yatim & tahfidz, serta kegiatan Jumat Berbagi yang penuh keceriaan.',
                'logo'          => 'website/assets/images/custom/senyum.png',
                'background'    => 'website/assets/images/backgrounds/page-header-bg-3.jpeg',
                'accent'        => '#fb923c',
                'section_title' => 'Momen Kegiatan Program Senyum',
                'galeri'        => [
                    [
                        'src'     => asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg'),
                        'alt'     => 'Senyum Bahagia — Bantuan pendidikan, kesehatan, dan kesejahteraan yatim dhuafa',
                        'caption' => 'Senyum Bahagia',
                        'tag'     => 'Yatim Dhuafa',
                        'url'     => url('/senyum-bahagia'),
                    ],
                    [
                        'src'     => asset('images/blog/qiyamullail.jpg'),
                        'alt'     => 'Senyum Taqwa — Bantuan pendidikan, kesehatan, dan kesejahteraan adik-adik tahfidz',
                        'caption' => 'Senyum Taqwa',
                        'tag'     => 'Tahfidz',
                        'url'     => url('/senyum-taqwa'),
                    ],
                    [
                        'src'     => asset('images/blog/rice-learnreliggions-com.jpg'),
                        'alt'     => 'Jumat Berbagi — Storytelling, hafalan surat, makanan, bingkisan, dan ATK untuk yatim & tahfidz',
                        'caption' => 'Jumat Berbagi',
                        'tag'     => 'Jumat Berbagi',
                        'url'     => url('/jumat-berbagi'),
                    ],
                ],
            ],
        ];
    }

    public function index_budaya()
    {
        return $this->index_pilar('budaya');
    }

    /**
     * Halaman Induk Program (/program): merangkum seluruh pilar program implementasi
     * (Budaya, Cinta, Senyum, serta program dinamis dari admin) beserta dampak & dokumentasi.
     */
    public function index_program_hub()
    {
        $menu = Menu::where('slug', 'program')->first();
        $active = $menu ? ['menu' . ($menu->parent_id ?: $menu->id) => 'current'] : [];

        $configs = $this->pilarConfig();
        $implRows = ProgramImplementasi::where(function ($q) {
            $q->where('status', 'A')->orWhereNull('status');
        })->orderBy('id')->get();

        $landings = ProgramLanding::where('status', 'A')->get()->keyBy('slug');

        $accentDefaults = [
            'budaya' => '#0d8a5b',
            'cinta'  => '#d97706',
            'senyum' => '#ea580c',
        ];

        $pilars = [];
        $allDocs = [];

        $slugList = $implRows->isNotEmpty()
            ? $implRows->map(function ($r) {
                return $r->slug ?: \Illuminate\Support\Str::slug((string) $r->nama_program);
            })->filter()->unique()->values()->all()
            : array_keys($configs);

        foreach ($slugList as $idx => $slug) {
            $impl = $implRows->first(function ($r) use ($slug) {
                $rSlug = $r->slug ?: \Illuminate\Support\Str::slug((string) $r->nama_program);
                return $rSlug === $slug;
            });
            $cfg = $configs[$slug] ?? null;
            $landing = $landings->get($slug);

            $title = ($landing && $landing->title)
                ? $landing->title
                : ($impl ? $impl->nama_program : ($cfg['title'] ?? ucfirst($slug)));

            $tagline = ($landing && $landing->tagline)
                ? $landing->tagline
                : ($cfg['tagline'] ?? 'Program Implementasi LAZ Graha Dhuafa Indonesia');

            $description = ($landing && $landing->description)
                ? $landing->description
                : ($cfg['description'] ?? 'Program pemberdayaan dan penyaluran zakat, infak, serta sedekah secara amanah dan berkelanjutan.');
            $description = preg_replace('/\s+/u', ' ', trim((string) $description));

            $logoPath = ($landing && $landing->logo_image)
                ? $landing->logo_image
                : (($impl && $impl->logo_image) ? $impl->logo_image : ($cfg['logo'] ?? 'website/assets/images/custom/logo_gdi.png'));

            $url = ($impl && $impl->url_program)
                ? url($impl->url_program)
                : url('/' . $slug);

            $accent = $accentDefaults[$slug] ?? ($cfg['accent'] ?? '#0d8a5b');

            /* Ambil dokumentasi kegiatan dari DB, fallback ke contoh bawaan pilar */
            $docsQuery = ProgramDokumentasi::where(function ($q) use ($slug) {
                $q->where('program', $slug);
                if ($slug === 'budaya') {
                    $q->orWhereNull('program');
                }
            })->orderBy('urutan')->orderBy('id')->get();

            $pilarDocs = [];
            if ($docsQuery->isNotEmpty()) {
                foreach ($docsQuery as $d) {
                    $img = $d->gambar_url && file_exists(public_path($d->gambar_url))
                        ? asset($d->gambar_url)
                        : asset($logoPath);
                    $linkPath = $d->link_detail ? (parse_url($d->link_detail, PHP_URL_PATH) ?: null) : null;
                    $docItem = [
                        'pilar_slug'  => $slug,
                        'pilar_title' => $title,
                        'src'         => $img,
                        'caption'     => $d->judul_kegiatan ?: 'Dokumentasi Kegiatan',
                        'tag'         => $d->kategori_badge ?: $title,
                        'url'         => $linkPath ? url($linkPath) : null,
                    ];
                    $pilarDocs[] = $docItem;
                    $allDocs[] = $docItem;
                }
            } elseif ($cfg && !empty($cfg['galeri'])) {
                foreach ($cfg['galeri'] as $g) {
                    $docItem = [
                        'pilar_slug'  => $slug,
                        'pilar_title' => $title,
                        'src'         => $g['src'],
                        'caption'     => $g['caption'],
                        'tag'         => $g['tag'] ?? $title,
                        'url'         => !empty($g['url']) && rtrim($g['url'], '/') !== rtrim($url, '/') ? $g['url'] : null,
                    ];
                    $pilarDocs[] = $docItem;
                    $allDocs[] = $docItem;
                }
            }

            $highlights = array_slice(array_map(function ($d) {
                return $d['caption'];
            }, $pilarDocs), 0, 3);

            $pilars[] = [
                'slug'        => $slug,
                'title'       => $title,
                'tagline'     => $tagline,
                'description' => $description,
                'logo'        => asset($logoPath),
                'url'         => $url,
                'accent'      => $accent,
                'highlights'  => $highlights,
                'doc_count'   => count($pilarDocs),
            ];
        }

        /* Ringkasan dampak lintas program (ambil dari statistik DB jika tersedia, dengan fallback akurat) */
        $dbStats = ProgramStatistik::whereNull('program_dokumentasi_id')
            ->orderBy('urutan')->orderBy('id')->take(4)->get();

        $impactStats = [];
        if ($dbStats->count() >= 4) {
            foreach ($dbStats as $s) {
                $impactStats[] = [
                    'icon'  => trim((string) ($s->icon ?? '')),
                    'value' => trim((string) $s->angka_nilai),
                    'label' => trim((string) $s->label_judul),
                ];
            }
        } else {
            $impactStats = [
                ['icon' => 'hand-heart', 'value' => '1000+', 'label' => 'Wakif & Donatur'],
                ['icon' => 'mosque',     'value' => count($pilars) . '+', 'label' => 'Pilar Program Aktif'],
                ['icon' => 'gift',       'value' => '100+',  'label' => 'Penyaluran Program'],
                ['icon' => 'sprout',     'value' => '17+',   'label' => 'Wilayah Implementasi'],
            ];
        }

        return view('website.page-program-hub', [
            'pageTitle'   => 'Program — Graha Dhuafa Indonesia',
            'active'      => $active,
            'pilars'      => $pilars,
            'impactStats' => $impactStats,
            'allDocs'     => $allDocs,
        ]);
    }

    public function index_cinta()
    {
        return $this->index_pilar('cinta');
    }

    public function index_senyum()
    {
        return $this->index_pilar('senyum');
    }

    public function index_kalkulator_zakat()
    {
        $detail = Menu::where('slug', 'kalkulator-zakat')->first();
        $parentID = $detail ? ($detail->parent_id == 0 ? $detail->id : $detail->parent_id) : 10;
        return view('website.page-kalkulator-zakat', [
            'pageTitle' => $detail ? $detail->title : 'Kalkulator Zakat',
            'detail' => $detail,
            'active' => ['menu'.$parentID => 'current']
        ]);
    }

    /**
     * Katalog testimoni / kisah penerima manfaat dari masing-masing sub-program
     * per pilar (Budaya, Cinta, Senyum) untuk halaman sub-program & gabungan di halaman pilar.
     */
    protected function subprogramTestimoniCatalog()
    {
        return [
            'budaya' => [
                'wakaf-hibah' => [
                    'slug'         => 'wakaf-hibah',
                    'program_name' => 'Wakaf & Hibah',
                    'quote'        => 'Alhamdulillah, wakaf produktif dan hibah sarana pendidikan yang disalurkan melalui LAZ Graha Dhuafa Indonesia membuat majelis taklim kami kini jauh lebih layak dan nyaman untuk belajar anak-anak sekitar.',
                    'name'         => 'Ustadz Hendra Kurniawan',
                    'role'         => 'Pengurus Majelis & Madrasah Binaan Bandung',
                    'photo'        => asset('website/assets/images/testimonial/testimonial-two-client-img-1.jpg'),
                    'url'          => url('/wakaf-hibah'),
                ],
                'peace-qurban' => [
                    'slug'         => 'peace-qurban',
                    'program_name' => 'Peace Qurban',
                    'quote'        => 'Di kampung kami jarang sekali masyarakat bisa mencicipi daging qurban. Hadirnya paket rendang dan bakso siap saji dari Peace Qurban benar-benar menghadirkan kebahagiaan sampai ke pelosok.',
                    'name'         => 'Ibu Siti Aminah',
                    'role'         => 'Warga Penerima Manfaat Daerah Pelosok',
                    'photo'        => asset('website/assets/images/testimonial/testimonial-two-client-img-2.jpg'),
                    'url'          => url('/peace-qurban'),
                ],
                'hadiah-guru-ngaji' => [
                    'slug'         => 'hadiah-guru-ngaji',
                    'program_name' => 'Hadiah Guru Ngaji & Honorer',
                    'quote'        => 'Perhatian serta paket hadiah sembako dan santunan ini sangat menguatkan langkah kami. Rasanya perjuangan mengajar anak-anak mengaji setiap sore benar-benar dihargai dan diperhatikan.',
                    'name'         => 'Ustadz Abdul Rohman',
                    'role'         => 'Guru Ngaji TPQ / Madrasah Pelosok',
                    'photo'        => asset('website/assets/images/team/team-1-1.jpg'),
                    'url'          => url('/hadiah-guru-ngaji'),
                ],
                'sedekah-alquran' => [
                    'slug'         => 'sedekah-alquran',
                    'program_name' => "Sedekah Al-Qur'an",
                    'quote'        => 'Sebelumnya banyak mushaf di musholla kami yang sudah sobek dan lapuk. Setelah menerima mushaf baru dari program Sedekah Al-Qur\'an, para santri semakin bersemangat menghafal setiap hari.',
                    'name'         => 'Ibu Nurhayati',
                    'role'         => 'Pembina Rumah Mengaji Desa Binaan',
                    'photo'        => asset('website/assets/images/testimonial/testimonial-two-client-img-3.jpg'),
                    'url'          => url('/sedekah-alquran'),
                ],
                'bandung-berdzikir' => [
                    'slug'         => 'bandung-berdzikir',
                    'program_name' => 'Bandung Berdzikir',
                    'quote'        => 'Acara Bandung Berdzikir menjadi malam pergantian tahun paling menenteramkan hati bagi keluarga kami—mengganti hiruk pikuk dengan dzikir akbar, muhasabah, dan kepedulian sosial.',
                    'name'         => 'Bapak Ridwan Fauzi',
                    'role'         => 'Jamaah Bandung Berdzikir',
                    'photo'        => asset('website/assets/images/team/team-1-2.jpg'),
                    'url'          => url('/bandung-berdzikir'),
                ],
            ],
            'cinta' => [
                'cinta-bersama' => [
                    'slug'         => 'cinta-bersama',
                    'program_name' => 'Cinta Bersama',
                    'quote'        => 'Melihat senyum mereka kembali merekah adalah pengalaman yang tidak bisa dibeli dengan apa pun. Saya sudah merasakan sendiri betapa hangatnya berbagi dan turun tangan langsung di sini. Mereka tidak membutuhkan kita yang sempurna, mereka hanya butuh kita yang peduli. Mari ulurkan tangan dan satukan langkah. Karena bersama, kita bisa jadi alasan seseorang tersenyum hari ini.',
                    'name'         => 'Sir Lewis Carl Davidson Hamilton',
                    'role'         => 'Pembalap Mobil Britania Raya',
                    'photo'        => asset('website/assets/images/testimonial/testimonial-two-client-img-2.jpg'),
                    'url'          => url('/cinta-bersama'),
                ],
                'cinta-bersatu' => [
                    'slug'         => 'cinta-bersatu',
                    'program_name' => 'Cinta Bersatu',
                    'quote'        => 'Ketika banjir melanda lingkungan kami, relawan Cinta Bersatu menjadi yang paling sigap datang membawa logistik darurat, air bersih, dan paket kebutuhan keluarga terdampak.',
                    'name'         => 'Bapak Dadan Darmawan',
                    'role'         => 'Warga Penyintas Bencana Banjir',
                    'photo'        => asset('website/assets/images/testimonial/testimonial-two-client-img-1.jpg'),
                    'url'          => url('/cinta-bersatu'),
                ],
                'cinta-bergerak' => [
                    'slug'         => 'cinta-bergerak',
                    'program_name' => 'Cinta Bergerak',
                    'quote'        => 'Paket sembako dari Cinta Bergerak selalu datang di saat yang tepat dan membantu meringankan kebutuhan dapur kami para lansia dan keluarga prasejahtera.',
                    'name'         => 'Bapak Ahmad Suryana',
                    'role'         => 'Penerima Manfaat Sembako Dhuafa',
                    'photo'        => asset('website/assets/images/team/team-1-2.jpg'),
                    'url'          => url('/cinta-bergerak'),
                ],
                'insan-kreatif' => [
                    'slug'         => 'insan-kreatif',
                    'program_name' => 'Insan Kreatif',
                    'quote'        => 'Bantuan gerobak usaha, modal kerja, dan pembinaan rutin dari Insan Kreatif mengubah penghasilan harian kami menjadi jauh lebih stabil untuk memenuhi kebutuhan anak sekolah.',
                    'name'         => 'Bapak Sutarman',
                    'role'         => 'Mitra Binaan UMKM Insan Kreatif',
                    'photo'        => asset('website/assets/images/testimonial/testimonial-two-client-img-4.jpg'),
                    'url'          => url('/insan-kreatif'),
                ],
            ],
            'senyum' => [
                'senyum-bahagia' => [
                    'slug'         => 'senyum-bahagia',
                    'program_name' => 'Senyum Bahagia',
                    'quote'        => 'Berkat bantuan pendidikan, kesehatan, dan bingkisan dari Senyum Bahagia, adik-adik yatim binaan kami bisa terus bersekolah dengan perlengkapan layak dan penuh percaya diri.',
                    'name'         => 'Ibu Rahmawati',
                    'role'         => 'Pendamping Anak Yatim Dhuafa',
                    'photo'        => asset('website/assets/images/team/team-1-3.jpg'),
                    'url'          => url('/senyum-bahagia'),
                ],
                'senyum-taqwa' => [
                    'slug'         => 'senyum-taqwa',
                    'program_name' => 'Senyum Taqwa',
                    'quote'        => 'Program Senyum Taqwa memberi perhatian besar bagi santri tahfidz—dari nutrisi sehat hingga kebutuhan belajar—sehingga anak-anak bisa fokus menjaga hafalan Al-Qur\'annya.',
                    'name'         => 'Ustadzah Halimah',
                    'role'         => 'Pengasuh Pondok Tahfidz Yatim',
                    'photo'        => asset('website/assets/images/testimonial/testimonial-two-client-img-3.jpg'),
                    'url'          => url('/senyum-taqwa'),
                ],
                'jumat-berbagi' => [
                    'slug'         => 'jumat-berbagi',
                    'program_name' => 'Jumat Berbagi',
                    'quote'        => 'Setiap hari Jumat menjadi momen yang paling ditunggu anak-anak. Sesi storytelling, murojaah hafalan surat, makanan hangat, serta paket ATK membuat mereka ceria dan termotivasi.',
                    'name'         => 'Kak Fajar Nugraha',
                    'role'         => 'Koordinator Relawan Jumat Berbagi',
                    'photo'        => asset('website/assets/images/team/team-1-1.jpg'),
                    'url'          => url('/jumat-berbagi'),
                ],
            ],
        ];
    }

    /**
     * Render halaman pilar program dengan tampilan yang sama.
     * Hero dan dokumentasi diambil dari database sesuai slug program.
     */
    protected function index_pilar($slug)
    {
        $configs = $this->pilarConfig();
        $impl = null;
        if (isset($configs[$slug])) {
            $config = $configs[$slug];
        } else {
            $impl = ProgramImplementasi::where('slug', $slug)
                ->orWhere('url_program', '/' . $slug)
                ->first();
            if (!$impl) {
                abort(404);
            }
            $config = [
                'title'         => $impl->nama_program,
                'badge'         => 'Program Implementasi',
                'tagline'       => '',
                'description'   => '',
                'logo'          => $impl->logo_image ?: 'website/assets/images/custom/logo_gdi.png',
                'background'    => 'website/assets/images/backgrounds/page-header-bg-3.jpeg',
                'accent'        => '#eab308',
                'section_title' => 'Momen Kegiatan Program ' . $impl->nama_program,
                'galeri'        => [],
            ];
        }

        /* hero landing dari database (dikelola di menu admin: Program > Program Implementasi) */
        $landing = ProgramLanding::where('slug', $slug)->first();
        if (!$landing && $impl) {
            $landing = ProgramLanding::where('program_implementasi_id', $impl->id)->first();
        }

        /* statistik, manfaat, dan FAQ khusus program ini (data level program) */
        $statistik = ProgramStatistik::where('program', $slug)
            ->whereNull('program_dokumentasi_id')
            ->orderBy('urutan')->orderBy('id')->get();

        $manfaat = ProgramManfaat::where('program', $slug)
            ->whereNull('program_dokumentasi_id')
            ->orderBy('urutan')->orderBy('id')->get()
            ->map(function ($m) {
                return ['title' => $m->judul, 'desc' => $m->deskripsi, 'icon' => $m->icon];
            })->all();

        $faq = ProgramFaq::where('program', $slug)
            ->whereNull('program_dokumentasi_id')
            ->orderBy('urutan')->orderBy('id')->get()
            ->map(function ($q) {
                return ['question' => $q->pertanyaan, 'answer' => $q->jawaban];
            })->all();

        /* dokumentasi kegiatan dari database (dikelola di menu admin: Program > Kelola Dokumentasi Program) */
        $dokumentasi = ProgramDokumentasi::where(function ($query) use ($slug) {
            $query->where('program', $slug);
            /* kompatibilitas data lama yang belum punya penanda program */
            if ($slug === 'budaya') {
                $query->orWhereNull('program');
            }
        })->orderBy('urutan')->orderBy('id')->get()
            ->map(function ($d) use ($config) {
                $img = $d->gambar_url && file_exists(public_path($d->gambar_url))
                    ? asset($d->gambar_url)
                    : asset($config['logo']);
                /* bangun URL dari path agar selalu benar (root maupun subfolder) */
                $path = $d->link_detail ? (parse_url($d->link_detail, PHP_URL_PATH) ?: null) : null;
                return [
                    'src'     => $img,
                    'alt'     => $d->judul_kegiatan ?: 'Dokumentasi Kegiatan',
                    'caption' => $d->judul_kegiatan ?: 'Dokumentasi Kegiatan',
                    'tag'     => $d->kategori_badge ?: 'PROGRAM',
                    'url'     => $path ? url($path) : null,
                ];
            })->all();

        /* fallback ke data contoh bila belum ada dokumentasi di database */
        if (empty($dokumentasi)) {
            $dokumentasi = $config['galeri'];
        }

        $config['slug'] = $slug;
        $testimoniCatalog = $this->subprogramTestimoniCatalog();

        return view('website.page-budaya', [
            'pageTitle'     => $config['title'] . ' — Graha Dhuafa Indonesia',
            'pilar'         => $config,
            'dokumentasi'   => $dokumentasi,
            'landing'       => $landing,
            'statistik'     => $statistik,
            'manfaat'       => $manfaat,
            'faq'           => $faq,
            'testimoniList' => array_values($testimoniCatalog[$slug] ?? []),
        ]);
    }

    protected function resolveSubprogramFaq($programSlug, $slug, $dokumentasiId = null)
    {
        if ($dokumentasiId) {
            $rows = ProgramFaq::where('program', $programSlug)
                ->where('program_dokumentasi_id', $dokumentasiId)
                ->orderBy('urutan')
                ->orderBy('id')
                ->get();

            if ($rows->isNotEmpty()) {
                return $rows->map(function ($row) {
                    return [
                        'question' => $row->pertanyaan,
                        'answer'   => $row->jawaban,
                    ];
                })->all();
            }
        }

        return $this->subprogramFaqCatalog($slug);
    }

    protected function subprogramFaqCatalog($slug)
    {
        $catalog = [
            'wakaf-hibah' => [
                [
                    'question' => 'Bagaimana bentuk penyaluran Wakaf & Hibah di LAZ Graha Dhuafa Indonesia?',
                    'answer'   => 'Dana dan aset Wakaf & Hibah dikelola secara amanah untuk menopang fasilitas dakwah, sarana pendidikan Al-Qur\'an, dan program pemberdayaan sosial yang manfaatnya terus mengalir bagi masyarakat dhuafa.',
                ],
                [
                    'question' => 'Apakah wakaf bisa ditunaikan secara tunai atau patungan bersama keluarga?',
                    'answer'   => 'Ya, Anda dapat berwakaf melalui wakaf tunai/uang dengan nominal yang fleksibel maupun berpatungan atas nama pribadi dan keluarga.',
                ],
                [
                    'question' => 'Apakah tersedia laporan perkembangan dan dokumentasi pemanfaatan wakaf?',
                    'answer'   => 'Setiap pewakaf dan donatur memperoleh informasi penyaluran serta dokumentasi kegiatan melalui layanan resmi Graha Dhuafa Indonesia secara transparan.',
                ],
                [
                    'question' => 'Siapa saja penerima manfaat utama dari program Wakaf & Hibah ini?',
                    'answer'   => 'Penerima manfaat meliputi masyarakat dhuafa, anak yatim, santri penghafal Al-Qur\'an, madrasah binaan, serta kelompok asnaf fisabilillah yang membutuhkan dukungan fasilitas.',
                ],
                [
                    'question' => 'Bagaimana cara berdiskusi atau menyerahkan hibah barang/properti?',
                    'answer'   => 'Anda dapat menghubungi tim LAZ Graha Dhuafa Indonesia melalui tombol Hubungi Kami atau menu ZIS & Wakaf untuk pendampingan akad serta survei lokasi.',
                ],
            ],
            'peace-qurban' => [
                [
                    'question' => 'Ke mana saja daging dan olahan Peace Qurban disalurkan?',
                    'answer'   => 'Penyaluran difokuskan ke wilayah pelosok nusantara, daerah 3T, serta kantong-kantong masyarakat dhuafa agar keberkahan Idul Adha dirasakan merata.',
                ],
                [
                    'question' => 'Mengapa sebagian daging qurban diolah menjadi rendang atau bakso?',
                    'answer'   => 'Pengolahan pangan bernutrisi seperti rendang dan bakso qurban menjaga ketahanan pangan lebih lama sehingga aman dikirim ke daerah terjauh dan langsung siap disantap.',
                ],
                [
                    'question' => 'Bagaimana jaminan syarat sah penyembelihan hewan qurban?',
                    'answer'   => 'Seluruh hewan dipilih sesuai kriteria kesehatan dan syariat (cukup umur dan bebas cacat) serta disembelih langsung sesuai ketentuan syariat pada hari Tasyrik.',
                ],
                [
                    'question' => 'Apakah mudhohi (pequrban) akan mendapatkan dokumentasi atau laporan?',
                    'answer'   => 'Ya, setelah proses pemotongan dan distribusi selesai, laporan beserta dokumentasi penyaluran dikirimkan kepada masing-masing mudhohi.',
                ],
                [
                    'question' => 'Kapan pendaftaran Peace Qurban dibuka dan bagaimana cara daftarnya?',
                    'answer'   => 'Pendaftaran dibuka sepanjang menjelang Idul Adha dengan pilihan paket hewan maupun qurban kolektif yang bisa dikonsultasikan langsung dengan tim kami.',
                ],
            ],
            'hadiah-guru-ngaji' => [
                [
                    'question' => 'Siapa saja kriteria penerima manfaat Hadiah Guru Ngaji & Honorer?',
                    'answer'   => 'Penerima manfaat adalah ustadz/ustadzah pengajar Al-Qur\'an di TPQ/TPA, majelis taklim, serta guru honorer prasejahtera di wilayah binaan maupun pelosok.',
                ],
                [
                    'question' => 'Apa saja isi paket apresiasi yang diberikan kepada para pendidik?',
                    'answer'   => 'Bantuan berupa paket sembako keluarga, bingkisan kebutuhan rumah tangga, perlengkapan ibadah, serta santunan kafalah untuk menunjang kesejahteraan guru.',
                ],
                [
                    'question' => 'Bagaimana proses verifikasi guru ngaji yang berhak menerima?',
                    'answer'   => 'Tim lapangan LAZ Graha Dhuafa Indonesia melakukan pendataan dan survei langsung ke lingkungan tempat mengajar untuk memastikan bantuan tepat sasaran.',
                ],
                [
                    'question' => 'Bisakah saya mengusulkan guru ngaji di lingkungan sekitar saya?',
                    'answer'   => 'Tentu, Anda dapat menghubungi tim kami dengan menyertakan profil singkat serta lokasi pengabdian guru tersebut untuk ditindaklanjuti verifikasinya.',
                ],
                [
                    'question' => 'Apakah program ini berjalan rutin atau hanya pada momen tertentu?',
                    'answer'   => 'Program berjalan berkelanjutan sepanjang tahun sebagai bentuk penghormatan rutin terhadap jasa para penjaga nilai Qur\'ani dan pendidikan anak bangsa.',
                ],
            ],
            'sedekah-alquran' => [
                [
                    'question' => 'Jenis mushaf Al-Qur\'an apa yang disalurkan dalam program ini?',
                    'answer'   => 'Kami menyalurkan mushaf Al-Qur\'an standar Kemenag dengan cetakan jelas dan kertas berkualitas, termasuk edisi tajwid dan Iqra untuk santri pemula.',
                ],
                [
                    'question' => 'Ke lembaga apa saja Al-Qur\'an ini didistribusikan?',
                    'answer'   => 'Mushaf disalurkan ke TPQ, rumah tahfidz, musholla, pesantren pelosok, serta komunitas pengajian yang masih kekurangan Al-Qur\'an layak pakai.',
                ],
                [
                    'question' => 'Bisakah donasi Sedekah Al-Qur\'an diniatkan atas nama orang tua yang sudah wafat?',
                    'answer'   => 'Ya, sedekah jariyah mushaf Al-Qur\'an sangat dianjurkan untuk diniatkan pahalanya bagi orang tua maupun keluarga tercinta.',
                ],
                [
                    'question' => 'Bagaimana jika saya hanya mampu bersedekah tidak sebesar harga satu mushaf penuh?',
                    'answer'   => 'Donasi dengan nominal berapa pun akan dihimpun dan digabungkan bersama donatur lain sehingga tetap berkontribusi mencetak dan menyalurkan mushaf.',
                ],
                [
                    'question' => 'Apakah lembaga atau majelis saya bisa mengajukan permohonan Al-Qur\'an?',
                    'answer'   => 'Lembaga pendidikan Al-Qur\'an maupun pengurus masjid yang membutuhkan dapat menghubungi tim kami untuk pendataan kebutuhan mushaf.',
                ],
            ],
            'bandung-berdzikir' => [
                [
                    'question' => 'Apa fokus utama kegiatan dari program Bandung Berdzikir?',
                    'answer'   => 'Bandung Berdzikir menghadirkan majelis dzikir, muhasabah, kajian keislaman, dan doa bersama yang dipadukan dengan aksi kepedulian sosial bagi masyarakat dhuafa.',
                ],
                [
                    'question' => 'Apakah majelis ini terbuka untuk masyarakat umum di luar Bandung?',
                    'answer'   => 'Sangat terbuka. Jamaah dari berbagai daerah dapat hadir langsung maupun ikut menyimak rangkaian syiar serta berpartisipasi dalam gerakan infaqnya.',
                ],
                [
                    'question' => 'Bagaimana bentuk dampak sosial dari setiap agenda Bandung Berdzikir?',
                    'answer'   => 'Setiap rangkaian acara disinergikan dengan santunan yatim, pembagian paket kebaikan, dan penghimpunan infaq bagi penerima manfaat di sekitar lokasi majelis.',
                ],
                [
                    'question' => 'Di mana informasi jadwal dan lokasi agenda Bandung Berdzikir diumumkan?',
                    'answer'   => 'Jadwal terbaru diinformasikan melalui halaman Program Budaya, KabarGDI, serta kanal komunikasi resmi LAZ Graha Dhuafa Indonesia.',
                ],
                [
                    'question' => 'Bisakah komunitas atau masjid menjadi mitra penyelenggara Bandung Berdzikir?',
                    'answer'   => 'Ya, DKM masjid, komunitas, maupun instansi dapat berkolaborasi menjadi tuan rumah atau sponsor kebaikan melalui tim program kami.',
                ],
            ],
            'cinta-bersama' => [
                [
                    'question' => 'Bantuan apa saja yang difokuskan pada program Cinta Bersama?',
                    'answer'   => 'Cinta Bersama memfokuskan bantuan kemanusiaan darurat, dukungan warga terdampak bencana, penyaluran logistik darurat, serta santunan warga prasejahtera yang sedang kesulitan.',
                ],
                [
                    'question' => 'Seberapa cepat tim merespons kondisi darurat atau bencana?',
                    'answer'   => 'Tim siaga kami berkoordinasi dengan relawan lapangan dan otoritas setempat untuk segera menyalurkan bantuan logistik dasar sesuai kebutuhan mendesak.',
                ],
                [
                    'question' => 'Selain donasi dana, apakah bisa berkontribusi sebagai relawan?',
                    'answer'   => 'Tentu. Kami membuka ruang partisipasi relawan kemanusiaan maupun kolaborasi komunitas untuk bersama-sama turun melayani warga terdampak.',
                ],
                [
                    'question' => 'Bagaimana penyaluran bantuan dipastikan tepat kepada keluarga yang berhak?',
                    'answer'   => 'Setiap penerima manfaat dicatat melalui asesmen lapangan agar distribusi kebutuhan pokok, perlengkapan keluarga, dan santunan tidak tumpang tindih.',
                ],
                [
                    'question' => 'Apakah perusahaan atau komunitas dapat menyalurkan CSR lewat Cinta Bersama?',
                    'answer'   => 'Ya, kami memfasilitasi program kolaborasi kemanusiaan bagi mitra korporasi dan komunitas lengkap dengan dokumentasi penyaluran.',
                ],
            ],
            'cinta-bersatu' => [
                [
                    'question' => 'Apa tujuan utama pemberdayaan melalui program Cinta Bersatu?',
                    'answer'   => 'Cinta Bersatu mendorong penguatan ukhuwah dan kemandirian warga lewat aksi bakti sosial kolaboratif, santunan keluarga, serta penguatan komunitas binaan.',
                ],
                [
                    'question' => 'Siapa saja yang bisa terlibat dalam kegiatan Cinta Bersatu?',
                    'answer'   => 'Komunitas lokal, organisasi pemuda, jamaah masjid, relawan, dan para donatur dapat bergandengan tangan dalam satu agenda kebaikan bersama.',
                ],
                [
                    'question' => 'Kegiatan apa yang biasa dijalankan dalam aksi Cinta Bersatu?',
                    'answer'   => 'Mulai dari layanan sosial warga, pembagian sembako terpadu, gotong royong fasilitas umum, hingga pendampingan warga rentan secara berkala.',
                ],
                [
                    'question' => 'Apakah kegiatan ini menjangkau wilayah pinggiran kota maupun pedesaan?',
                    'answer'   => 'Ya, kami memetakan kampung dan wilayah binaan yang minim akses bantuan agar sentuhan solidaritas sosial tersebar lebih adil.',
                ],
                [
                    'question' => 'Bagaimana mekanisme pengajuan kolaborasi komunitas?',
                    'answer'   => 'Cukup hubungi tim Graha Dhuafa Indonesia melalui tombol Hubungi Kami untuk mendiskusikan rencana aksi, kebutuhan lapangan, dan jadwal pelaksanaan.',
                ],
            ],
            'cinta-bergerak' => [
                [
                    'question' => 'Program pemberdayaan apa saja yang tercakup dalam Cinta Bergerak?',
                    'answer'   => 'Cinta Bergerak berfokus pada aksi gerak cepat kemanusiaan, layanan ambulans/kesehatan dhuafa, serta respon tanggap darurat di wilayah membutuhkan.',
                ],
                [
                    'question' => 'Bagaimana kriteria masyarakat yang berhak mengakses layanan kesehatan dhuafa?',
                    'answer'   => 'Masyarakat prasejahtera atau asnaf fakir dan miskin yang kesulitan mengakses layanan berobat atau mobilitas pasien ke fasilitas kesehatan.',
                ],
                [
                    'question' => 'Apakah ada syarat administratif untuk pengajuan bantuan darurat?',
                    'answer'   => 'Tim akan melakukan verifikasi ringkas data keluarga dan surat keterangan medis/darurat agar bantuan segera diproses tanpa birokrasi berbelit.',
                ],
                [
                    'question' => 'Bagaimana donatur memantau aliran kebaikan dari program Cinta Bergerak?',
                    'answer'   => 'Setiap aksi respon cepat dan penyaluran didokumentasikan serta dipublikasikan melalui laporan berkala dan KabarGDI.',
                ],
                [
                    'question' => 'Bisakah donatur mendukung operasional armada dan logistik Cinta Bergerak?',
                    'answer'   => 'Sangat bisa. Dukungan dana operasional kesehatan, obat-obatan, dan logistik darurat sangat membantu menjaga kesiapsiagaan tim setiap saat.',
                ],
            ],
            'insan-kreatif' => [
                [
                    'question' => 'Siapa sasaran utama dari program pemberdayaan Insan Kreatif?',
                    'answer'   => 'Pemuda dhuafa, keluarga prasejahtera, dan pelaku usaha mikro rintisan yang memiliki kemauan belajar dan potensi keterampilan untuk hidup lebih mandiri.',
                ],
                [
                    'question' => 'Bentuk dukungan apa yang diberikan dalam program Insan Kreatif?',
                    'answer'   => 'Peserta mendapatkan pelatihan keterampilan praktis, pendampingan usaha mikro, penguatan manajemen, serta dukungan modal/alat kerja produktif.',
                ],
                [
                    'question' => 'Apakah peserta masih didampingi setelah pelatihan selesai?',
                    'answer'   => 'Ya, tim melakukan pendampingan lanjutan dan pemantauan perkembangan usaha agar penerima manfaat benar-benar bertumbuh menuju kemandirian.',
                ],
                [
                    'question' => 'Bagaimana proses seleksi peserta binaan Insan Kreatif?',
                    'answer'   => 'Calon penerima manfaat melalui tahapan asesmen ekonomi keluarga dan wawancara minat usaha untuk memetakan bantuan yang paling tepat.',
                ],
                [
                    'question' => 'Apakah mitra usaha atau praktisi bisa menjadi mentor dalam program ini?',
                    'answer'   => 'Kami sangat menyambut praktisi, UMKM mitra, maupun mentor bisnis untuk berbagi ilmu dan membimbing para penerima manfaat Insan Kreatif.',
                ],
            ],
            'senyum-bahagia' => [
                [
                    'question' => 'Apa fokus utama dari program Senyum Bahagia?',
                    'answer'   => 'Senyum Bahagia menghadirkan kebahagiaan bagi anak yatim dan dhuafa melalui santunan berkala, belanja kebutuhan sekolah/sandang, serta eduwisata ceria.',
                ],
                [
                    'question' => 'Kapan saja santunan dan kegiatan Senyum Bahagia dilaksanakan?',
                    'answer'   => 'Dilaksanakan rutin pada momen-momen tematik kebaikan maupun agenda pembinaan anak yatim binaan LAZ Graha Dhuafa Indonesia.',
                ],
                [
                    'question' => 'Siapa saja kategori anak yang menjadi penerima manfaat?',
                    'answer'   => 'Anak yatim, piatu, serta anak dari keluarga dhuafa yang membutuhkan perhatian pemenuhan kebutuhan pendidikan, gizi, dan pendampingan psikososial.',
                ],
                [
                    'question' => 'Bisakah donatur menjadi orang tua asuh atau sponsor penuh satu anak?',
                    'answer'   => 'Ya, Anda dapat berpartisipasi lewat donasi berkala ataupun mengambil peran sponsor penuh untuk mendukung biaya kebutuhan anak binaan.',
                ],
                [
                    'question' => 'Bagaimana cara berkolaborasi menggelar acara santunan bersama kantor atau komunitas?',
                    'answer'   => 'Hubungi tim kami untuk menyusun konsep acara santunan anak yatim yang terstruktur, edukatif, dan penuh kehangatan.',
                ],
            ],
            'senyum-taqwa' => [
                [
                    'question' => 'Kegiatan pembinaan apa yang dijalankan dalam program Senyum Taqwa?',
                    'answer'   => 'Senyum Taqwa memfasilitasi beasiswa pendidikan karakter Qur\'ani, halaqah tahfidz, pembinaan akhlak, serta dukungan sarana belajar anak yatim dan dhuafa.',
                ],
                [
                    'question' => 'Apakah program ini mencakup pendampingan sekolah formal?',
                    'answer'   => 'Selain penguatan nilai agama dan Al-Qur\'an, penerima manfaat juga mendapat dukungan penunjang pendidikan agar tetap berprestasi di sekolahnya.',
                ],
                [
                    'question' => 'Siapa tenaga pengajar atau pembina di Senyum Taqwa?',
                    'answer'   => 'Anak-anak dibimbing oleh ustadz, mentor muda, dan pembina pendidikan berdedikasi yang memahami pendekatan ramah anak.',
                ],
                [
                    'question' => 'Bagaimana transparansi penyaluran dana beasiswa bagi para donatur?',
                    'answer'   => 'Perkembangan hafalan, kehadiran pembinaan, serta penyaluran fasilitas belajar dilaporkan secara berkala kepada para donatur pendukung.',
                ],
                [
                    'question' => 'Bagaimana cara menyalurkan dukungan rutin untuk santri Senyum Taqwa?',
                    'answer'   => 'Anda dapat memulai kontribusi rutin bulanan atau sekali salur dengan menghubungi layanan resmi Graha Dhuafa Indonesia.',
                ],
            ],
            'jumat-berbagi' => [
                [
                    'question' => 'Apa saja rangkaian kegiatan pada program Jumat Berbagi?',
                    'answer'   => 'Setiap hari Jumat, relawan menyambangi pondok yatim atau wilayah binaan untuk sesi storytelling akhlak, murojaah hafalan surat pendek, dan berbagi makanan serta bingkisan.',
                ],
                [
                    'question' => 'Siapa penerima manfaat dari penyaluran Jumat Berbagi?',
                    'answer'   => 'Anak yatim dhuafa, santri penghafal Al-Qur\'an, pekerja sektor informal harian, serta keluarga prasejahtera di titik penyaluran rutin.',
                ],
                [
                    'question' => 'Apakah donatur bisa menitipkan makanan siap saji atau paket alat tulis?',
                    'answer'   => 'Bisa sekali. Selain sedekah dana, donatur dapat berkoordinasi dengan tim kami untuk menyalurkan paket makanan bergizi, susu, maupun ATK anak.',
                ],
                [
                    'question' => 'Di mana saja titik pelaksanaan Jumat Berbagi berlangsung?',
                    'answer'   => 'Kegiatan bergilir di berbagai pondok yatim, rumah tahfidz, dan kantong pemukiman dhuafa di Bandung dan wilayah binaan lainnya.',
                ],
                [
                    'question' => 'Bagaimana cara ikut menjadi relawan pada agenda Jumat Berbagi?',
                    'answer'   => 'Anda dapat mendaftarkan diri lewat tombol Hubungi Kami untuk bergabung dalam jadwal aksi berbagi setiap pekannya.',
                ],
            ],
        ];

        if (isset($catalog[$slug])) {
            return $catalog[$slug];
        }

        return [
            [
                'question' => 'Bagaimana cara berpartisipasi atau berdonasi pada program ini?',
                'answer'   => 'Anda dapat menunaikan zakat, infaq, sedekah, maupun kolaborasi program melalui kanal resmi LAZ Graha Dhuafa Indonesia atau menghubungi tim kami langsung.',
            ],
            [
                'question' => 'Siapa saja penerima manfaat utama program ini?',
                'answer'   => 'Program ini diprioritaskan bagi asnaf yang berhak seperti fakir, miskin, yatim dhuafa, serta masyarakat terdampak yang membutuhkan dukungan berkelanjutan.',
            ],
            [
                'question' => 'Bagaimana laporan penyaluran dana program disampaikan?',
                'answer'   => 'Setiap penyaluran dicatat dan dipublikasikan secara berkala melalui laporan program dan informasi resmi kepada para donatur.',
            ],
            [
                'question' => 'Bisakah perusahaan atau komunitas berkolaborasi dalam program ini?',
                'answer'   => 'Tentu, kami membuka kemitraan bersama instansi, komunitas, dan perusahaan untuk memperluas jangkauan manfaat.',
            ],
            [
                'question' => 'Ke mana saya dapat menghubungi jika membutuhkan konsultasi lebih lanjut?',
                'answer'   => 'Silakan klik tombol Hubungi Kami untuk terhubung langsung dengan tim layanan donatur Graha Dhuafa Indonesia.',
            ],
        ];
    }

    public function index_wakaf_hibah()
    {
        $programSlug = 'budaya';

        /* Kegiatan Wakaf & Hibah dikelola di admin: Program > Dokumentasi Program */
        $dokumentasi = ProgramDokumentasi::where('program', $programSlug)
            ->where(function ($query) {
                $query->where('link_detail', 'like', '%wakaf-hibah%')
                    ->orWhere('judul_kegiatan', 'like', '%Wakaf%');
            })
            ->orderBy('urutan')->orderBy('id')->first();

        $dokumentasiId = $dokumentasi ? $dokumentasi->id : null;

        /* statistik & FAQ: data kegiatan dulu, lalu data level program */
        $statistik = $this->wakafProgramData(ProgramStatistik::class, $programSlug, $dokumentasiId);

        $faq = $this->resolveSubprogramFaq($programSlug, 'wakaf-hibah', $dokumentasiId);

        /* manfaat: data kegiatan, level program, lalu teks bawaan halaman */
        $manfaat = $this->wakafProgramData(ProgramManfaat::class, $programSlug, $dokumentasiId)
            ->map(function ($row) {
                return ['title' => $row->judul, 'desc' => $row->deskripsi];
            })->all();
        if (empty($manfaat)) {
            $manfaat = $this->wakafManfaatDefault();
        }

        /* galeri: data kegiatan, level program, lalu foto bawaan halaman */
        $galeri = $this->wakafProgramData(ProgramGaleri::class, $programSlug, $dokumentasiId)
            ->map(function ($row) {
                /* kolom `keterangan` = judul foto, kolom `alt_text` = keterangan foto */
                return $this->wakafGaleriItem($row->gambar_url, $row->keterangan, $row->alt_text);
            })->all();
        if (empty($galeri)) {
            $galeri = $this->wakafGaleriDefault();
        }

        /* video kegiatan: dokumentasi program yang punya Link YouTube di admin */
        $videoSlides = $this->wakafVideoSlides($programSlug);

        /* hero landing dari database (dikelola di menu admin: Program > Hero Landing) */
        $landing = ProgramLanding::where('slug', 'wakaf-hibah')->where('status', 'A')->first();

        $testimoniCatalog = $this->subprogramTestimoniCatalog();

        return view('website.page-wakaf-hibah', [
            'pageTitle'    => 'Wakaf & Hibah — Graha Dhuafa Indonesia',
            'manfaat'      => $manfaat,
            'galeri'       => $galeri,
            'videoSlides'  => $videoSlides,
            'landing'      => $landing,
            'statistik'    => $statistik,
            'faq'          => $faq,
            'dokumentasi'  => $dokumentasi,
            'testimoni'    => $testimoniCatalog['budaya']['wakaf-hibah'] ?? null,
        ]);
    }

    public function index_peace_qurban()
    {
        $programSlug = 'budaya';

        $dokumentasi = ProgramDokumentasi::where('program', $programSlug)
            ->where(function ($query) {
                $query->where('link_detail', 'like', '%peace-qurban%')
                    ->orWhere('judul_kegiatan', 'like', '%Qurban%')
                    ->orWhere('judul_kegiatan', 'like', '%Peace%');
            })
            ->orderBy('urutan')->orderBy('id')->first();

        $dokumentasiId = $dokumentasi ? $dokumentasi->id : null;

        $galeri = collect();
        if ($dokumentasiId) {
            $galeri = ProgramGaleri::where('program', $programSlug)
                ->where('program_dokumentasi_id', $dokumentasiId)
                ->orderBy('urutan')->orderBy('id')->get()
                ->map(function ($row) {
                    $src = $row->gambar_url && file_exists(public_path($row->gambar_url))
                        ? asset($row->gambar_url)
                        : asset('images/blog/wow.jpeg');
                    return [
                        'src'     => $src,
                        'alt'     => $row->keterangan ?: ($row->alt_text ?: 'Dokumentasi Peace Qurban'),
                        'judul'   => $row->keterangan ?: '',
                        'caption' => $row->alt_text ?: $row->keterangan,
                    ];
                });
        }

        if ($galeri->isEmpty()) {
            $galeri = collect([
                [
                    'src'     => asset('images/blog/wow.jpeg'),
                    'alt'     => 'Penghimpunan hewan qurban dan penyembelihan sesuai syariat',
                    'judul'   => 'Penghimpunan & Penyembelihan Hewan Qurban',
                    'caption' => 'Penghimpunan & Penyembelihan Hewan Qurban',
                ],
                [
                    'src'     => asset('images/blog/rice-learnreliggions-com.jpg'),
                    'alt'     => 'Aksi berbagi Rendang dan Bakso untuk masyarakat dhuafa di Kota Bandung',
                    'judul'   => 'Aksi Berbagi Rendang & Bakso di Kota Bandung',
                    'caption' => 'Aksi Berbagi Rendang & Bakso di Kota Bandung',
                ],
                [
                    'src'     => asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg'),
                    'alt'     => 'Distribusi Rendang dan Bakso Qurban ke NTT, NTB & Merauke',
                    'judul'   => 'Distribusi Pelosok Nusantara (NTT, NTB & Merauke)',
                    'caption' => 'Distribusi Pelosok Nusantara (NTT, NTB & Merauke)',
                ],
            ]);
        }

        $landing = ProgramLanding::where('slug', 'peace-qurban')->where('status', 'A')->first();
        $testimoniCatalog = $this->subprogramTestimoniCatalog();
        $faq = $this->resolveSubprogramFaq($programSlug, 'peace-qurban', $dokumentasiId);

        return view('website.page-peace-qurban', [
            'pageTitle'   => 'Peace Qurban — Graha Dhuafa Indonesia',
            'galeri'      => $galeri->all(),
            'landing'     => $landing,
            'dokumentasi' => $dokumentasi,
            'testimoni'   => $testimoniCatalog['budaya']['peace-qurban'] ?? null,
            'faq'         => $faq,
        ]);
    }

    public function index_hadiah_guru_ngaji()
    {
        return $this->renderKegiatanBudaya('hadiah-guru-ngaji');
    }

    public function index_sedekah_alquran()
    {
        return $this->renderKegiatanBudaya('sedekah-alquran');
    }

    public function index_bandung_berdzikir()
    {
        return $this->renderKegiatanBudaya('bandung-berdzikir');
    }

    public function index_cinta_bersama()
    {
        return $this->renderKegiatanBudaya('cinta-bersama', 'cinta');
    }

    public function index_cinta_bersatu()
    {
        return $this->renderKegiatanBudaya('cinta-bersatu', 'cinta');
    }

    public function index_cinta_bergerak()
    {
        return $this->renderKegiatanBudaya('cinta-bergerak', 'cinta');
    }

    public function index_insan_kreatif()
    {
        return $this->renderKegiatanBudaya('insan-kreatif', 'cinta');
    }

    public function index_senyum_bahagia()
    {
        return $this->renderKegiatanBudaya('senyum-bahagia', 'senyum');
    }

    public function index_senyum_taqwa()
    {
        return $this->renderKegiatanBudaya('senyum-taqwa', 'senyum');
    }

    public function index_jumat_berbagi()
    {
        return $this->renderKegiatanBudaya('jumat-berbagi', 'senyum');
    }

    /**
     * Render halaman detail sub-program Budaya & Cinta
     * menggunakan satu template reusable dengan konten resmi Profil LAZ GDI.
     */
    protected function renderKegiatanBudaya($slug, $programSlug = 'budaya')
    {
        $catalog = [
            'hadiah-guru-ngaji' => [
                'page_title'   => 'Hadiah Guru Ngaji & Honorer — Graha Dhuafa Indonesia',
                'brand'        => 'Hadiah Guru Ngaji & Honorer',
                'brand_bg'     => '#ea580c',
                'hero_scene'   => 'guru-ngaji',
                'tagline'      => 'Apresiasi untuk Para Pendidik Generasi Bangsa',
                'tagline_icon' => 'award',
                'title_main'   => 'Program Apresiasi',
                'title_accent' => 'Guru Ngaji & Honorer',
                'description'  => 'Program apresiasi kepada para pendidik anak bangsa yang dengan segala keterbatasannya mereka tetap semangat menebar ilmu dan nilai Qur\'ani untuk generasi penerus bangsa.',
                'chips'        => [
                    ['icon' => 'gift',       'label' => 'Paket Sembako & Kebutuhan'],
                    ['icon' => 'hand-heart', 'label' => 'Santunan Apresiasi'],
                    ['icon' => 'book',       'label' => 'Guru Ngaji & Madrasah'],
                    ['icon' => 'users',      'label' => 'Guru Honorer Pelosok'],
                ],
                'hero_photo'   => asset('images/blog/rice-learnreliggions-com.jpg'),
                'hero_pill'    => 'Bandung • Jawa Barat • Pelosok',
                'hero_caption' => 'Penyaluran paket apresiasi & santunan bagi guru ngaji dan guru honorer',
                'cta_label'    => 'Lihat Bentuk Apresiasi',
                'about_title'  => 'Apa itu Hadiah Guru Ngaji & Honorer?',
                'about_desc'   => '<strong>Hadiah Guru Ngaji dan Guru Honorer</strong> adalah wujud penghormatan LAZ Graha Dhuafa Indonesia kepada para pejuang pendidikan yang dengan segala keterbatasannya tetap istiqamah mengajar membaca Al-Qur\'an dan mencerdaskan anak-anak bangsa.',
                'stats'        => [
                    ['icon' => 'users',      'num' => 300, 'suffix' => '+', 'label' => 'Guru Terapresiasi'],
                    ['icon' => 'gift',       'num' => 500, 'suffix' => '+', 'label' => 'Paket Hadiah Disalurkan'],
                    ['icon' => 'map-pin',    'num' => 12,  'suffix' => '+', 'label' => 'Wilayah Penyaluran'],
                    ['icon' => 'shield',     'num' => 100, 'suffix' => '%', 'label' => 'Amanah & Tepat Sasaran'],
                ],
                'tujuan'       => 'Memberikan apresiasi nyata serta meringankan beban ekonomi para guru ngaji dan guru honorer agar terus bersemangat mendidik generasi bangsa.',
                'sasaran'      => 'Guru ngaji di masjid, musholla, TPQ/TPA, serta guru honorer prasejahtera di wilayah perkotaan maupun pedesaan.',
                'ashnaf'       => 'Fisabilillah, fakir, dan miskin yang mendedikasikan waktu serta tenaganya untuk syiar ilmu dan pendidikan umat.',
                'steps_tag'    => 'Bentuk Apresiasi',
                'steps_title'  => 'Wujud Kepedulian untuk Para Pendidik',
                'steps'        => [
                    [
                        'icon'  => 'users',
                        'title' => 'Pendataan & Verifikasi Guru',
                        'desc'  => 'Pemetaan guru ngaji dan guru honorer yang mengabdi dengan keterbatasan ekonomi agar bantuan tersalurkan secara akurat dan adil.',
                    ],
                    [
                        'icon'  => 'gift',
                        'title' => 'Penyaluran Paket Sembako & Hadiah',
                        'desc'  => 'Pemberian paket sembako bergizi, kebutuhan pokok rumah tangga, serta bingkisan apresiasi langsung ke kediaman atau tempat mengajar guru.',
                    ],
                    [
                        'icon'  => 'hand-heart',
                        'title' => 'Santunan Kafalah & Dukungan Moril',
                        'desc'  => 'Penyaluran santunan tunai rutin dan silaturahmi sebagai bentuk penghormatan atas jasa mereka menjaga akhlak dan ilmu generasi muda.',
                    ],
                ],
                'gallery_title' => 'Galeri Penyaluran Hadiah Guru Ngaji & Honorer',
                'galeri'        => [
                    ['src' => asset('images/blog/rice-learnreliggions-com.jpg'), 'judul' => 'Penyerahan Paket Sembako untuk Guru Ngaji'],
                    ['src' => asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg'), 'judul' => 'Santunan Apresiasi Pendidik Anak Bangsa'],
                    ['src' => asset('images/blog/sedekah-ramadhan.jpg'), 'judul' => 'Bingkisan Kebutuhan Pokok Guru Honorer'],
                ],
                'search_kw'    => ['Guru Ngaji', 'Honorer'],
            ],
            'sedekah-alquran' => [
                'page_title'   => "Sedekah Al-Qur'an — Graha Dhuafa Indonesia",
                'brand'        => "Program Sedekah Al-Qur'an",
                'brand_bg'     => '#ea580c',
                'hero_scene'   => 'sedekah-alquran',
                'tagline'      => "Menghadirkan Mushaf Layak Baca hingga Daerah Terpencil",
                'tagline_icon' => 'book',
                'title_main'   => "Pengadaan & Distribusi",
                'title_accent' => "Al-Qur'an Pelosok",
                'description'  => "Program pengadaan Al-Qur'an yang didistribusikan ke berbagai daerah terpencil di Indonesia, terutama masjid, musholla, dan pesantren yang Al-Qur'annya sudah lapuk dan rusak.",
                'chips'        => [
                    ['icon' => 'book',    'label' => "Mushaf Al-Qur'an & Iqro"],
                    ['icon' => 'mosque',  'label' => 'Masjid & Musholla'],
                    ['icon' => 'users',   'label' => 'Pesantren & Santri'],
                    ['icon' => 'map-pin', 'label' => 'Daerah Terpencil'],
                ],
                'hero_photo'   => asset('images/blog/sedekah-ramadhan.jpg'),
                'hero_pill'    => 'Masjid • Musholla • Pesantren',
                'hero_caption' => "Distribusi mushaf Al-Qur'an baru menggantikan mushaf yang lapuk dan rusak",
                'cta_label'    => 'Lihat Alur Distribusi',
                'about_title'  => "Apa itu Program Sedekah Al-Qur'an?",
                'about_desc'   => "<strong>Program Sedekah Al-Qur'an LAZ Graha Dhuafa Indonesia</strong> berfokus pada pengadaan dan penyaluran mushaf Al-Qur'an layak baca ke berbagai daerah terpencil di Indonesia—menggantikan Al-Qur'an yang sudah lapuk, robek, dan rusak di masjid, musholla, serta pondok pesantren.",
                'stats'        => [
                    ['icon' => 'book',       'num' => 2500, 'suffix' => '+', 'label' => 'Mushaf Tersalurkan'],
                    ['icon' => 'mosque',     'num' => 85,   'suffix' => '+', 'label' => 'Masjid & Pesantren'],
                    ['icon' => 'map-pin',    'num' => 15,   'suffix' => '+', 'label' => 'Daerah Terpencil'],
                    ['icon' => 'hand-heart', 'num' => 100,  'suffix' => '%', 'label' => 'Pahala Jariyah Mengalir'],
                ],
                'tujuan'       => "Menyediakan mushaf Al-Qur'an yang layak baca bagi santri dan jamaah di pelosok negeri agar semangat tilawah dan hafalan terus hidup.",
                'sasaran'      => "Masjid, musholla, pondok pesantren, dan majelis tahfidz di daerah terpencil yang mushaf Al-Qur'annya sudah lapuk dan rusak.",
                'ashnaf'       => 'Fisabilillah serta santri dan masyarakat dhuafa yang membutuhkan sarana ibadah dan pembelajaran Al-Qur\'an.',
                'steps_tag'    => 'Alur Program',
                'steps_title'  => "Tahapan Sedekah Al-Qur'an",
                'steps'        => [
                    [
                        'icon'  => 'map-pin',
                        'title' => 'Pemetaan Masjid & Pesantren Pelosok',
                        'desc'  => 'Survei langsung lokasi masjid, musholla, dan pesantren di daerah terpencil yang kekurangan mushaf layak atau mushafnya telah lapuk dan rusak.',
                    ],
                    [
                        'icon'  => 'book',
                        'title' => "Pengadaan Mushaf Al-Qur'an Berkualitas",
                        'desc'  => "Pengadaan mushaf Al-Qur'an dan buku Iqro dengan cetakan jelas, kertas awet, serta nyaman digunakan oleh santri maupun jamaah.",
                    ],
                    [
                        'icon'  => 'truck',
                        'title' => 'Ekspedisi & Penyerahan Langsung',
                        'desc'  => 'Tim relawan mengantarkan dan menyerahkan langsung mushaf ke pengurus masjid, ustadz, serta adik-adik santri di berbagai pelosok Indonesia.',
                    ],
                ],
                'gallery_title' => "Galeri Distribusi Sedekah Al-Qur'an",
                'galeri'        => [
                    ['src' => asset('images/blog/sedekah-ramadhan.jpg'), 'judul' => "Penyerahan Mushaf Al-Qur'an untuk Masjid & Musholla"],
                    ['src' => asset('images/blog/qiyamullail.jpg'), 'judul' => "Distribusi Al-Qur'an bagi Santri Pesantren Pelosok"],
                    ['src' => asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg'), 'judul' => "Ekspedisi Tebar Al-Qur'an ke Daerah Terpencil"],
                ],
                'search_kw'    => ['Sedekah Al-Qur', 'Al-Quran'],
            ],
            'bandung-berdzikir' => [
                'page_title'   => 'Bandung Berdzikir — Graha Dhuafa Indonesia',
                'brand'        => 'Bandung Berdzikir',
                'brand_bg'     => '#0b4f26',
                'hero_scene'   => 'bandung-berdzikir',
                'tagline'      => 'Muhasabah & Dzikir Bersama Menyambut Tahun Baru Penuh Berkah',
                'tagline_icon' => 'mosque',
                'title_main'   => 'Syiar Dzikir &',
                'title_accent' => 'Muhasabah Akbar',
                'description'  => 'Alternatif positif bagi masyarakat dalam merayakan pergantian tahun baru—mengganti pesta kembang api dengan dzikir bersama dan muhasabah agar semakin mendekatkan diri kepada Allah SWT.',
                'chips'        => [
                    ['icon' => 'mosque',     'label' => 'Dzikir & Doa Bersama'],
                    ['icon' => 'book',       'label' => 'Tausiyah & Muhasabah'],
                    ['icon' => 'users',      'label' => 'Ribuan Jamaah Bandung'],
                    ['icon' => 'hand-heart', 'label' => 'Syiar Positif Tahun Baru'],
                ],
                'hero_photo'   => asset('images/blog/qiyamullail.jpg'),
                'hero_pill'    => 'Kota Bandung • Syiar Akhir Tahun',
                'hero_caption' => 'Jamaah Bandung berkumpul dalam dzikir bersama dan muhasabah penuh keberkahan',
                'cta_label'    => 'Lihat Rangkaian Acara',
                'about_title'  => 'Apa itu Bandung Berdzikir?',
                'about_desc'   => 'Masyarakat di seluruh dunia kerap merayakan momen tahun baru dengan pesta kembang api yang kurang memberi manfaat positif. <strong>Bandung Berdzikir</strong> hadir sebagai solusi alternatif yang berfaedah: mengajak masyarakat untuk <strong>berdzikir dan bermuhasabah bersama</strong> agar semakin dekat kepada Allah SWT serta menyambut tahun mendatang dengan keberkahan dan kebahagiaan.',
                'stats'        => [
                    ['icon' => 'users',      'num' => 3000, 'suffix' => '+', 'label' => 'Jamaah Hadir'],
                    ['icon' => 'mosque',     'num' => 10,   'suffix' => '+', 'label' => 'Masjid & Komunitas'],
                    ['icon' => 'book',       'num' => 15,   'suffix' => '+', 'label' => 'Asatidz & Narasumber'],
                    ['icon' => 'hand-heart', 'num' => 100,  'suffix' => '%', 'label' => 'Terbuka untuk Umum'],
                ],
                'tujuan'       => 'Menghadirkan alternatif perayaan tahun baru yang positif, bernilai ibadah, dan menumbuhkan kebiasaan dzikir serta muhasabah di tengah masyarakat.',
                'sasaran'      => 'Generasi muda, keluarga muslim, komunitas dakwah, dan masyarakat umum di Kota Bandung serta sekitarnya.',
                'ashnaf'       => 'Fisabilillah dan masyarakat luas melalui penguatan syiar dakwah, ukhuwah Islamiyah, serta kepedulian sosial.',
                'steps_tag'    => 'Rangkaian Kegiatan',
                'steps_title'  => 'Nuansa Keberkahan Bandung Berdzikir',
                'steps'        => [
                    [
                        'icon'  => 'book',
                        'title' => 'Tausiyah & Penguatan Spiritual',
                        'desc'  => 'Kajian inspiratif bersama para asatidz untuk menata niat, memperkuat iman, dan merefleksikan perjalanan hidup sepanjang tahun.',
                    ],
                    [
                        'icon'  => 'mosque',
                        'title' => 'Dzikir Akbar & Muhasabah Bersama',
                        'desc'  => 'Lantunan dzikir dan doa bersama ribuan jamaah memohon ampunan, keberkahan, serta kebahagiaan untuk tahun yang akan datang.',
                    ],
                    [
                        'icon'  => 'hand-heart',
                        'title' => 'Ukhuwah & Aksi Peduli Sesama',
                        'desc'  => 'Mempererat silaturahmi antarjamaah sekaligus mengajak masyarakat berbagi kebaikan untuk anak yatim dan kaum dhuafa.',
                    ],
                ],
                'gallery_title' => 'Galeri Momen Bandung Berdzikir',
                'galeri'        => [
                    ['src' => asset('images/blog/qiyamullail.jpg'), 'judul' => 'Dzikir & Muhasabah Akbar Jamaah Kota Bandung'],
                    ['src' => asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg'), 'judul' => 'Kebersamaan Tausiyah & Silaturahmi Umat'],
                    ['src' => asset('images/blog/sedekah-ramadhan.jpg'), 'judul' => 'Syiar Positif Menyambut Tahun Baru Penuh Berkah'],
                ],
                'search_kw'    => ['Bandung Berdzikir', 'Bandung Berzikir'],
            ],
            'cinta-bersama' => [
                'page_title'   => 'Cinta Bersama — Graha Dhuafa Indonesia',
                'brand'        => 'Cinta Bersama',
                'brand_bg'     => '#0b4f26',
                'hero_scene'   => 'cinta-bersama',
                'tagline'      => 'CINTA • Cepat, Inisiatif, Tanggap Kesehatan',
                'tagline_icon' => 'hand-heart',
                'title_main'   => 'Pemulihan Kesehatan',
                'title_accent' => 'Masyarakat Dhuafa',
                'description'  => 'Program layanan dan pendampingan kesehatan yang hadir cepat membantu pemulihan medis, pengobatan, serta akses fasilitas kesehatan bagi masyarakat dhuafa.',
                'chips'        => [
                    ['icon' => 'hand-heart', 'label' => 'Bantuan Biaya Medis'],
                    ['icon' => 'shield',     'label' => 'Pendampingan Pasien'],
                    ['icon' => 'users',      'label' => 'Balita & Keluarga Dhuafa'],
                    ['icon' => 'award',      'label' => 'Layanan Cepat & Tanggap'],
                ],
                'hero_photo'   => asset('images/blog/2e10e7a278d7e5b7b0bf939a2399f97a.jpg'),
                'hero_pill'    => 'Program CINTA • Kesehatan',
                'hero_caption' => 'Pendampingan pemulihan kesehatan untuk pasien dan keluarga dhuafa',
                'cta_label'    => 'Lihat Alur Layanan',
                'about_title'  => 'Apa itu Cinta Bersama?',
                'about_desc'   => '<strong>Cinta Bersama</strong> merupakan bagian dari pilar <strong>CINTA (Cepat, Inisiatif, Tanggap)</strong> LAZ Graha Dhuafa Indonesia yang berfokus membantu pemulihan kesehatan masyarakat dhuafa melalui dukungan pengobatan, layanan medis, dan pendampingan pasien prasejahtera.',
                'stats'        => [
                    ['icon' => 'hand-heart', 'num' => 450, 'suffix' => '+', 'label' => 'Pasien Terbantu'],
                    ['icon' => 'shield',     'num' => 25,  'suffix' => '+', 'label' => 'Mitra Medis & RS'],
                    ['icon' => 'map-pin',    'num' => 10,  'suffix' => '+', 'label' => 'Wilayah Layanan'],
                    ['icon' => 'award',      'num' => 100, 'suffix' => '%', 'label' => 'Tepat Sasaran'],
                ],
                'tujuan'       => 'Membantu pemulihan kesehatan masyarakat dhuafa agar memperoleh penanganan medis yang layak tanpa terkendala keterbatasan biaya.',
                'sasaran'      => 'Pasien dhuafa, balita dengan kebutuhan medis khusus, lansia, dan keluarga prasejahtera yang membutuhkan bantuan kesehatan.',
                'ashnaf'       => 'Fakir dan miskin yang sedang mengalami ujian sakit serta membutuhkan dukungan pemulihan kesehatan.',
                'steps_tag'    => 'Alur Layanan',
                'steps_title'  => 'Aksi Cepat Cinta Bersama',
                'steps'        => [
                    [
                        'icon'  => 'shield',
                        'title' => 'Asesmen & Verifikasi Medis',
                        'desc'  => 'Tim melakukan asesmen cepat kondisi pasien dhuafa serta kebutuhan penanganan medis yang paling mendesak.',
                    ],
                    [
                        'icon'  => 'hand-heart',
                        'title' => 'Dukungan Biaya & Pendampingan',
                        'desc'  => 'Penyaluran bantuan pengobatan, obat-obatan, tindakan medis, hingga pendampingan keluarga pasien selama perawatan.',
                    ],
                    [
                        'icon'  => 'users',
                        'title' => 'Pemantauan Pemulihan',
                        'desc'  => 'Pendampingan lanjutan dan pemenuhan nutrisi pendukung hingga pasien kembali pulih dan dapat beraktivitas.',
                    ],
                ],
                'gallery_title' => 'Galeri Pemulihan Kesehatan Cinta Bersama',
                'galeri'        => [
                    ['src' => asset('images/blog/2e10e7a278d7e5b7b0bf939a2399f97a.jpg'), 'judul' => 'Pendampingan Pemulihan Kesehatan Masyarakat Dhuafa'],
                    ['src' => asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg'), 'judul' => 'Penyaluran Bantuan Medis & Nutrisi Pasien'],
                    ['src' => asset('images/blog/rice-learnreliggions-com.jpg'), 'judul' => 'Dukungan Kesehatan Keluarga Prasejahtera'],
                ],
                'search_kw'    => ['Cinta Bersama'],
            ],
            'cinta-bersatu' => [
                'page_title'   => 'Cinta Bersatu — Graha Dhuafa Indonesia',
                'brand'        => 'Cinta Bersatu',
                'brand_bg'     => '#0b4f26',
                'hero_scene'   => 'cinta-bersatu',
                'tagline'      => 'CINTA • Tanggap Darurat Bencana & Kemanusiaan',
                'tagline_icon' => 'shield',
                'title_main'   => 'Aksi Tanggap',
                'title_accent' => 'Bencana & Pandemi',
                'description'  => 'Program respon cepat kemanusiaan untuk membantu korban dan masyarakat yang terdampak bencana alam maupun pandemi melalui logistik, posko relawan, dan pemulihan.',
                'chips'        => [
                    ['icon' => 'truck',      'label' => 'Distribusi Logistik Cepat'],
                    ['icon' => 'shield',     'label' => 'Posko Relawan Tanggap'],
                    ['icon' => 'users',      'label' => 'Dukungan Penyintas'],
                    ['icon' => 'map-pin',    'label' => 'Jangkauan Nusantara'],
                ],
                'hero_photo'   => asset('images/blog/wow.jpeg'),
                'hero_pill'    => 'Program CINTA • Kemanusiaan',
                'hero_caption' => 'Relawan LAZ GDI menyalurkan bantuan darurat bagi penyintas bencana',
                'cta_label'    => 'Lihat Aksi Tanggap',
                'about_title'  => 'Apa itu Cinta Bersatu?',
                'about_desc'   => '<strong>Cinta Bersatu</strong> adalah garda terdepan respon kemanusiaan LAZ Graha Dhuafa Indonesia untuk membantu korban dan masyarakat terdampak <strong>bencana alam maupun pandemi</strong>—mulai dari evakuasi, posko hangat, distribusi logistik darurat, hingga pendampingan psikososial anak-anak penyintas.',
                'stats'        => [
                    ['icon' => 'users',   'num' => 2000, 'suffix' => '+', 'label' => 'Penyintas Terbantu'],
                    ['icon' => 'truck',   'num' => 40,   'suffix' => '+', 'label' => 'Misi Tanggap Bencana'],
                    ['icon' => 'map-pin', 'num' => 15,   'suffix' => '+', 'label' => 'Daerah Terdampak'],
                    ['icon' => 'shield',  'num' => 24,   'suffix' => ' Jam', 'label' => 'Siaga Kemanusiaan'],
                ],
                'tujuan'       => 'Meringankan beban dan mempercepat pemulihan korban bencana alam maupun pandemi melalui bantuan logistik, layanan darurat, dan dukungan moril.',
                'sasaran'      => 'Masyarakat, anak-anak, dan keluarga penyintas bencana banjir, gempa, longsor, maupun kondisi darurat kemanusiaan di Indonesia.',
                'ashnaf'       => 'Fakir, miskin, ibnu sabil, serta masyarakat terdampak musibah yang membutuhkan uluran tangan segera.',
                'steps_tag'    => 'Tahapan Aksi',
                'steps_title'  => 'Respon Cepat Cinta Bersatu',
                'steps'        => [
                    [
                        'icon'  => 'shield',
                        'title' => 'Aktivasi Posko & Tim Relawan',
                        'desc'  => 'Pengerahan cepat relawan Sahabat Baik ke titik lokasi terdampak untuk pemetaan kebutuhan darurat penyintas.',
                    ],
                    [
                        'icon'  => 'truck',
                        'title' => 'Penyaluran Logistik & Kebutuhan Dasar',
                        'desc'  => 'Distribusi pangan siap saji, air bersih, selimut, perlengkapan bayi, dan paket kebersihan langsung ke pengungsian.',
                    ],
                    [
                        'icon'  => 'hand-heart',
                        'title' => 'Pendampingan & Pemulihan Pascabencana',
                        'desc'  => 'Layanan trauma healing untuk anak-anak serta dukungan pemulihan fasilitas ibadah dan hunian warga.',
                    ],
                ],
                'gallery_title' => 'Galeri Aksi Tanggap Cinta Bersatu',
                'galeri'        => [
                    ['src' => asset('images/blog/wow.jpeg'), 'judul' => 'Penyaluran Bantuan Darurat bagi Penyintas Bencana'],
                    ['src' => asset('images/blog/2e10e7a278d7e5b7b0bf939a2399f97a.jpg'), 'judul' => 'Pendampingan & Keceriaan Anak di Posko Pengungsian'],
                    ['src' => asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg'), 'judul' => 'Distribusi Logistik Cepat Relawan Sahabat Baik'],
                ],
                'search_kw'    => ['Cinta Bersatu'],
            ],
            'cinta-bergerak' => [
                'page_title'   => 'Cinta Bergerak — Graha Dhuafa Indonesia',
                'brand'        => 'Cinta Bergerak',
                'brand_bg'     => '#0b4f26',
                'hero_scene'   => 'cinta-bergerak',
                'tagline'      => 'CINTA • Pengadaan Sembako untuk Masyarakat Dhuafa',
                'tagline_icon' => 'gift',
                'title_main'   => 'Pengadaan Sembako',
                'title_accent' => 'Masyarakat Dhuafa',
                'description'  => 'Program pengadaan dan distribusi paket sembako bergizi bagi keluarga prasejahtera, lansia dhuafa, dan masyarakat yang membutuhkan pemenuhan pangan harian.',
                'chips'        => [
                    ['icon' => 'gift',       'label' => 'Paket Sembako Lengkap'],
                    ['icon' => 'truck',      'label' => 'Diantar Langsung'],
                    ['icon' => 'users',      'label' => 'Lansia & Keluarga Dhuafa'],
                    ['icon' => 'shield',     'label' => 'Penyaluran Rutin'],
                ],
                'hero_photo'   => asset('images/blog/rice-learnreliggions-com.jpg'),
                'hero_pill'    => 'Program CINTA • Pangan Dhuafa',
                'hero_caption' => 'Pengantaran paket sembako LAZ GDI langsung ke rumah masyarakat dhuafa',
                'cta_label'    => 'Lihat Alur Penyaluran',
                'about_title'  => 'Apa itu Cinta Bergerak?',
                'about_desc'   => '<strong>Cinta Bergerak</strong> adalah program pengadaan dan penyaluran <strong>paket sembako untuk masyarakat dhuafa</strong> yang digerakkan langsung oleh tim dan relawan LAZ Graha Dhuafa Indonesia—memastikan dapur keluarga prasejahtera dan lansia tetap mengepul dengan pangan yang layak.',
                'stats'        => [
                    ['icon' => 'gift',    'num' => 1500, 'suffix' => '+', 'label' => 'Paket Sembako'],
                    ['icon' => 'users',   'num' => 800,  'suffix' => '+', 'label' => 'Keluarga Dhuafa'],
                    ['icon' => 'map-pin', 'num' => 14,   'suffix' => '+', 'label' => 'Wilayah Distribusi'],
                    ['icon' => 'shield',  'num' => 100,  'suffix' => '%', 'label' => 'Langsung ke Penerima'],
                ],
                'tujuan'       => 'Membantu memenuhi kebutuhan pangan pokok masyarakat dhuafa secara rutin agar meringankan beban biaya hidup sehari-hari.',
                'sasaran'      => 'Keluarga prasejahtera, janda dhuafa, lansia sebatang kara, serta pekerja harian berpenghasilan tidak tetap.',
                'ashnaf'       => 'Fakir dan miskin yang membutuhkan dukungan pemenuhan kebutuhan pokok sehari-hari.',
                'steps_tag'    => 'Alur Penyaluran',
                'steps_title'  => 'Gerakan Berbagi Cinta Bergerak',
                'steps'        => [
                    [
                        'icon'  => 'users',
                        'title' => 'Verifikasi Keluarga Penerima',
                        'desc'  => 'Pendataan langsung dari rumah ke rumah untuk memastikan bantuan sembako diterima keluarga dhuafa yang paling membutuhkan.',
                    ],
                    [
                        'icon'  => 'gift',
                        'title' => 'Pengemasan Sembako Berkualitas',
                        'desc'  => 'Pengadaan beras, minyak goreng, gula, telur, dan bahan pokok segar yang dikemas rapi dan higienis.',
                    ],
                    [
                        'icon'  => 'truck',
                        'title' => 'Antar Langsung ke Pintu Rumah',
                        'desc'  => 'Relawan mengantarkan paket sembako langsung ke rumah lansia dan keluarga dhuafa dengan penuh kehangatan.',
                    ],
                ],
                'gallery_title' => 'Galeri Penyaluran Sembako Cinta Bergerak',
                'galeri'        => [
                    ['src' => asset('images/blog/rice-learnreliggions-com.jpg'), 'judul' => 'Pengadaan & Penyaluran Paket Sembako Dhuafa'],
                    ['src' => asset('images/blog/sedekah-ramadhan.jpg'), 'judul' => 'Pengantaran Sembako Langsung ke Rumah Lansia'],
                    ['src' => asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg'), 'judul' => 'Aksi Berbagi Pangan Keluarga Prasejahtera'],
                ],
                'search_kw'    => ['Cinta Bergerak'],
            ],
            'insan-kreatif' => [
                'page_title'   => 'Insan Kreatif — Graha Dhuafa Indonesia',
                'brand'        => 'Insan Kreatif',
                'brand_bg'     => '#0b4f26',
                'hero_scene'   => 'insan-kreatif',
                'tagline'      => 'CINTA • Pemberdayaan & Kemandirian Ekonomi Dhuafa',
                'tagline_icon' => 'award',
                'title_main'   => 'Pelatihan, Pembinaan &',
                'title_accent' => 'Modal Kerja Dhuafa',
                'description'  => 'Program pemberdayaan yang memberikan pelatihan keterampilan, pembinaan usaha, serta modal kerja bagi masyarakat dhuafa terpilih agar mampu mandiri dan meningkatkan kesejahteraan.',
                'chips'        => [
                    ['icon' => 'book',       'label' => 'Pelatihan Keterampilan'],
                    ['icon' => 'users',      'label' => 'Pembinaan Usaha'],
                    ['icon' => 'gift',       'label' => 'Modal & Sarana Kerja'],
                    ['icon' => 'award',      'label' => 'Kemandirian Ekonomi'],
                ],
                'hero_photo'   => asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg'),
                'hero_pill'    => 'Program CINTA • Ekonomi Mandiri',
                'hero_caption' => 'Dukungan gerobak usaha, pembinaan, dan modal kerja untuk mustahik',
                'cta_label'    => 'Lihat Tahap Pemberdayaan',
                'about_title'  => 'Apa itu Insan Kreatif?',
                'about_desc'   => '<strong>Insan Kreatif</strong> adalah program pemberdayaan ekonomi produktif LAZ Graha Dhuafa Indonesia yang memberikan <strong>pelatihan, pembinaan, serta modal kerja</strong> (termasuk sarana gerobak usaha) untuk masyarakat dhuafa terpilih agar dapat meningkatkan kesejahteraan dan bertransformasi menjadi mandiri.',
                'stats'        => [
                    ['icon' => 'users',  'num' => 120, 'suffix' => '+', 'label' => 'Pelaku UMKM Binaan'],
                    ['icon' => 'gift',   'num' => 85,  'suffix' => '+', 'label' => 'Bantuan Modal & Gerobak'],
                    ['icon' => 'book',   'num' => 30,  'suffix' => '+', 'label' => 'Sesi Pelatihan Usaha'],
                    ['icon' => 'award',  'num' => 100, 'suffix' => '%', 'label' => 'Pendampingan Berkelanjutan'],
                ],
                'tujuan'       => 'Meningkatkan taraf hidup dan kemandirian ekonomi mustahik melalui pembekalan keterampilan usaha, modal kerja, dan pendampingan berkelanjutan.',
                'sasaran'      => 'Kepala keluarga dhuafa, pelaku usaha mikro prasejahtera, dan generasi muda dhuafa yang memiliki semangat berwirausaha.',
                'ashnaf'       => 'Fakir dan miskin produktif yang dibina agar mampu berdaya secara ekonomi dan kelak menjadi muzakki.',
                'steps_tag'    => 'Tahapan Pemberdayaan',
                'steps_title'  => 'Langkah Kemandirian Insan Kreatif',
                'steps'        => [
                    [
                        'icon'  => 'book',
                        'title' => 'Seleksi & Pelatihan Keterampilan',
                        'desc'  => 'Seleksi calon penerima manfaat terpilih dilanjutkan pelatihan pengelolaan usaha, keuangan sederhana, dan pemasaran.',
                    ],
                    [
                        'icon'  => 'gift',
                        'title' => 'Dukungan Modal & Sarana Usaha',
                        'desc'  => 'Pemberian modal kerja serta fasilitas pendukung seperti gerobak dagang dan peralatan produksi usaha mikro.',
                    ],
                    [
                        'icon'  => 'award',
                        'title' => 'Pembinaan & Evaluasi Berkala',
                        'desc'  => 'Pendampingan rutin oleh tim pemberdayaan untuk memastikan usaha berkembang stabil dan meningkatkan kesejahteraan keluarga.',
                    ],
                ],
                'gallery_title' => 'Galeri Pemberdayaan Insan Kreatif',
                'galeri'        => [
                    ['src' => asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg'), 'judul' => 'Bantuan Gerobak & Modal Kerja UMKM Dhuafa'],
                    ['src' => asset('images/blog/rice-learnreliggions-com.jpg'), 'judul' => 'Pelatihan & Pembinaan Kemandirian Usaha'],
                    ['src' => asset('images/blog/sedekah-ramadhan.jpg'), 'judul' => 'Pendampingan Peningkatan Kesejahteraan Mustahik'],
                ],
                'search_kw'    => ['Insan Kreatif'],
            ],
            'senyum-bahagia' => [
                'page_title'   => 'Senyum Bahagia — Program Senyum Graha Dhuafa Indonesia',
                'brand'        => 'Senyum Bahagia',
                'brand_bg'     => '#0b4f26',
                'hero_scene'   => 'senyum-bahagia',
                'tagline'      => 'Sedekah Anak Yatim Dhuafa Mandiri',
                'tagline_icon' => 'hand-heart',
                'title_main'   => 'Bantuan Pendidikan &',
                'title_accent' => 'Kesejahteraan Yatim',
                'description'  => 'Memberikan bantuan untuk adik-adik yatim dhuafa untuk keperluan pendidikan, kesehatan, dan kesejahteraan agar mereka tumbuh bahagia, sehat, serta mandiri.',
                'chips'        => [
                    ['icon' => 'book',       'label' => 'Bantuan Pendidikan'],
                    ['icon' => 'hand-heart', 'label' => 'Layanan Kesehatan'],
                    ['icon' => 'gift',       'label' => 'Bingkisan & Santunan'],
                    ['icon' => 'users',      'label' => 'Adik-Adik Yatim Dhuafa'],
                ],
                'hero_photo'   => asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg'),
                'hero_pill'    => 'Program SENYUM LAZ GDI',
                'hero_caption' => 'Santunan dan bingkisan kebahagiaan bagi adik-adik yatim dhuafa',
                'cta_label'    => 'Lihat Bentuk Bantuan',
                'about_title'  => 'Apa itu Senyum Bahagia?',
                'about_desc'   => '<strong>Senyum Bahagia</strong> adalah program unggulan pilar <strong>SENYUM (Sedekah Anak Yatim Dhuafa Mandiri)</strong> LAZ Graha Dhuafa Indonesia yang memberikan bantuan menyeluruh bagi adik-adik yatim dhuafa untuk kebutuhan <strong>pendidikan, kesehatan, dan kesejahteraan</strong> sehari-hari.',
                'stats'        => [
                    ['icon' => 'users',      'num' => 600,  'suffix' => '+', 'label' => 'Yatim Dhuafa Terbantu'],
                    ['icon' => 'book',       'num' => 400,  'suffix' => '+', 'label' => 'Paket Pendidikan & ATK'],
                    ['icon' => 'gift',       'num' => 1000, 'suffix' => '+', 'label' => 'Bingkisan Kesejahteraan'],
                    ['icon' => 'shield',     'num' => 100,  'suffix' => '%', 'label' => 'Amanah & Tepat Sasaran'],
                ],
                'tujuan'       => 'Memastikan adik-adik yatim dhuafa memperoleh akses pendidikan yang layak, perhatian kesehatan, serta kesejahteraan hidup yang menumbuhkan kemandirian.',
                'sasaran'      => 'Anak-anak yatim, piatu, dan yatim piatu dari keluarga dhuafa di kota Bandung, Jawa Barat, dan wilayah binaan LAZ GDI.',
                'ashnaf'       => 'Fakir dan miskin (anak yatim dhuafa) yang membutuhkan dukungan pendidikan, kesehatan, dan pemenuhan kebutuhan dasar.',
                'steps_tag'    => 'Bentuk Dukungan',
                'steps_title'  => 'Tiga Pilar Aksi Senyum Bahagia',
                'steps'        => [
                    [
                        'icon'  => 'book',
                        'title' => 'Dukungan Pendidikan & Perlengkapan Sekolah',
                        'desc'  => 'Penyaluran bantuan biaya pendidikan, tas, buku, dan perlengkapan sekolah agar adik-adik yatim tetap bersemangat belajar.',
                    ],
                    [
                        'icon'  => 'hand-heart',
                        'title' => 'Perhatian Kesehatan & Gizi',
                        'desc'  => 'Dukungan pemeriksaan kesehatan, vitamin, dan asupan gizi seimbang untuk menjaga tumbuh kembang anak yatim dhuafa.',
                    ],
                    [
                        'icon'  => 'gift',
                        'title' => 'Santunan & Bingkisan Kesejahteraan',
                        'desc'  => 'Pemberian santunan rutin serta bingkisan kebutuhan sehari-hari yang menghadirkan kebahagiaan bagi adik-adik yatim dan keluarganya.',
                    ],
                ],
                'gallery_title' => 'Galeri Kebahagiaan Senyum Bahagia',
                'galeri'        => [
                    ['src' => asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg'), 'judul' => 'Penyaluran Bingkisan & Santunan Adik-Adik Yatim Dhuafa'],
                    ['src' => asset('images/blog/rice-learnreliggions-com.jpg'), 'judul' => 'Dukungan Pendidikan & Perlengkapan Sekolah Yatim'],
                    ['src' => asset('images/blog/sedekah-ramadhan.jpg'), 'judul' => 'Momen Kebersamaan & Kesejahteraan Yatim Dhuafa'],
                ],
                'search_kw'    => ['Senyum Bahagia'],
            ],
            'senyum-taqwa' => [
                'page_title'   => 'Senyum Taqwa — Program Senyum Graha Dhuafa Indonesia',
                'brand'        => 'Senyum Taqwa',
                'brand_bg'     => '#0b4f26',
                'hero_scene'   => 'senyum-taqwa',
                'tagline'      => 'Dukungan Khusus bagi Adik-Adik Penghafal Al-Qur\'an',
                'tagline_icon' => 'book',
                'title_main'   => 'Beasiswa & Kesejahteraan',
                'title_accent' => 'Adik-Adik Tahfidz',
                'description'  => 'Memberikan bantuan pendidikan, kesehatan, dan kesejahteraan yang dikhususkan untuk adik-adik tahfidz agar mereka fokus menghafal dan mengamalkan Al-Qur\'an.',
                'chips'        => [
                    ['icon' => 'book',       'label' => 'Pendidikan Tahfidz'],
                    ['icon' => 'hand-heart', 'label' => 'Kesehatan Santri'],
                    ['icon' => 'gift',       'label' => 'Kesejahteraan & Bingkisan'],
                    ['icon' => 'award',      'label' => 'Generasi Penghafal Qur\'an'],
                ],
                'hero_photo'   => asset('images/blog/qiyamullail.jpg'),
                'hero_pill'    => 'Santri Tahfidz Yatim & Dhuafa',
                'hero_caption' => 'Dukungan pendidikan, kesehatan, dan kesejahteraan khusus bagi adik-adik tahfidz',
                'cta_label'    => 'Lihat Dukungan Tahfidz',
                'about_title'  => 'Apa itu Senyum Taqwa?',
                'about_desc'   => '<strong>Senyum Taqwa</strong> adalah program pilar <strong>SENYUM</strong> LAZ Graha Dhuafa Indonesia yang memberikan bantuan <strong>pendidikan, kesehatan, dan kesejahteraan</strong> yang dikhususkan bagi <strong>adik-adik tahfidz</strong> yatim dan dhuafa agar mereka dapat belajar serta menghafal Al-Qur\'an dengan tenang dan penuh semangat.',
                'stats'        => [
                    ['icon' => 'users',  'num' => 350, 'suffix' => '+', 'label' => 'Santri Tahfidz Terbantu'],
                    ['icon' => 'mosque', 'num' => 25,  'suffix' => '+', 'label' => 'Rumah & Pondok Tahfidz'],
                    ['icon' => 'gift',   'num' => 800, 'suffix' => '+', 'label' => 'Paket Nutrisi & Bingkisan'],
                    ['icon' => 'shield', 'num' => 100, 'suffix' => '%', 'label' => 'Tersalurkan Amanah'],
                ],
                'tujuan'       => 'Mendukung lahirnya generasi penghafal Al-Qur\'an yang sehat, cerdas, dan sejahtera melalui bantuan pendidikan, kesehatan, serta kebutuhan harian santri tahfidz.',
                'sasaran'      => 'Adik-adik santri tahfidz yatim dan dhuafa di pondok tahfidz, rumah Qur\'an, serta madrasah binaan LAZ GDI.',
                'ashnaf'       => 'Fakir, miskin, dan fisabilillah (para santri penghafal Al-Qur\'an yang menuntut ilmu agama dengan keterbatasan ekonomi).',
                'steps_tag'    => 'Bentuk Pembinaan',
                'steps_title'  => 'Dukungan Nyata untuk Adik-Adik Tahfidz',
                'steps'        => [
                    [
                        'icon'  => 'book',
                        'title' => 'Bantuan Pendidikan & Sarana Mengaji',
                        'desc'  => 'Penyediaan mushaf Al-Qur\'an, buku hafalan, alat tulis, dan dukungan biaya pendidikan bagi santri tahfidz yatim dhuafa.',
                    ],
                    [
                        'icon'  => 'hand-heart',
                        'title' => 'Dukungan Kesehatan & Gizi Santri',
                        'desc'  => 'Pemenuhan kebutuhan nutrisi, snack sehat, dan layanan kesehatan agar para penghafal Al-Qur\'an senantiasa bugar.',
                    ],
                    [
                        'icon'  => 'award',
                        'title' => 'Apresiasi & Kesejahteraan Tahfidz',
                        'desc'  => 'Pemberian bingkisan apresiasi capaian hafalan serta bantuan kesejahteraan untuk memotivasi santri terus istiqamah.',
                    ],
                ],
                'gallery_title' => 'Galeri Penyaluran Senyum Taqwa',
                'galeri'        => [
                    ['src' => asset('images/blog/qiyamullail.jpg'), 'judul' => 'Bingkisan & Dukungan untuk Adik-Adik Tahfidz'],
                    ['src' => asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg'), 'judul' => 'Bantuan Pendidikan & Sarana Belajar Penghafal Al-Qur\'an'],
                    ['src' => asset('images/blog/sedekah-ramadhan.jpg'), 'judul' => 'Kebersamaan Santri Tahfidz Penerima Manfaat Senyum Taqwa'],
                ],
                'search_kw'    => ['Senyum Taqwa'],
            ],
            'jumat-berbagi' => [
                'page_title'   => 'Jumat Berbagi — Program Senyum Graha Dhuafa Indonesia',
                'brand'        => 'Jumat Berbagi',
                'brand_bg'     => '#0b4f26',
                'hero_scene'   => 'jumat-berbagi',
                'tagline'      => 'Berbagi Kebaikan & Keceriaan di Hari Jumat Penuh Berkah',
                'tagline_icon' => 'gift',
                'title_main'   => 'Aksi Jumat Berbagi',
                'title_accent' => 'Yatim & Tahfidz',
                'description'  => 'Program berbagi kebaikan di hari Jumat dengan mengisi kegiatan storytelling, hafalan surat, serta berbagi makanan, bingkisan, dan ATK untuk anak-anak yatim dhuafa dan tahfidz.',
                'chips'        => [
                    ['icon' => 'book',       'label' => 'Storytelling & Hafalan Surat'],
                    ['icon' => 'gift',       'label' => 'Makanan & Bingkisan'],
                    ['icon' => 'award',      'label' => 'Paket ATK Sekolah'],
                    ['icon' => 'users',      'label' => 'Yatim Dhuafa & Tahfidz'],
                ],
                'hero_photo'   => asset('images/blog/rice-learnreliggions-com.jpg'),
                'hero_pill'    => 'Rutin Setiap Hari Jumat',
                'hero_caption' => 'Kegiatan Jumat Berbagi bersama anak-anak yatim dhuafa dan santri tahfidz',
                'cta_label'    => 'Lihat Rangkaian Kegiatan',
                'about_title'  => 'Apa itu Jumat Berbagi?',
                'about_desc'   => '<strong>Jumat Berbagi</strong> adalah program berbagi kebaikan setiap hari Jumat dari LAZ Graha Dhuafa Indonesia yang menghadirkan kegiatan edukatif dan menyenangkan—mulai dari <strong>storytelling, hafalan surat pendek</strong>, hingga berbagi <strong>makanan lezat, bingkisan, dan alat tulis kantor (ATK)</strong> untuk anak-anak yatim dhuafa dan tahfidz.',
                'stats'        => [
                    ['icon' => 'gift',   'num' => 1500, 'suffix' => '+', 'label' => 'Paket Makanan & Bingkisan'],
                    ['icon' => 'users',  'num' => 800,  'suffix' => '+', 'label' => 'Anak Yatim & Tahfidz'],
                    ['icon' => 'book',   'num' => 52,   'suffix' => '+', 'label' => 'Pekan Berbagi per Tahun'],
                    ['icon' => 'shield', 'num' => 100,  'suffix' => '%', 'label' => 'Penuh Keceriaan & Berkah'],
                ],
                'tujuan'       => 'Memuliakan hari Jumat dengan menghadirkan kebahagiaan, motivasi belajar Al-Qur\'an, dan berbagi makanan, bingkisan, serta ATK bagi anak-anak yatim dhuafa dan tahfidz.',
                'sasaran'      => 'Anak-anak yatim dhuafa, pondok yatim, panti asuhan, serta santri tahfidz di wilayah Bandung dan sekitarnya.',
                'ashnaf'       => 'Fakir, miskin, dan anak yatim dhuafa yang disantuni melalui sedekah Jumat para donatur.',
                'steps_tag'    => 'Rangkaian Aksi Jumat',
                'steps_title'  => 'Keseruan Kegiatan Jumat Berbagi',
                'steps'        => [
                    [
                        'icon'  => 'book',
                        'title' => 'Storytelling & Edukasi Akhlak',
                        'desc'  => 'Sesi berkisah inspiratif bersama relawan yang menanamkan nilai kebaikan, adab, dan semangat meraih cita-cita.',
                    ],
                    [
                        'icon'  => 'award',
                        'title' => 'Hafalan Surat & Apresiasi Ceria',
                        'desc'  => 'Murojaah dan setoran hafalan surat pendek Al-Qur\'an secara interaktif disertai apresiasi bagi adik-adik yang berani tampil.',
                    ],
                    [
                        'icon'  => 'gift',
                        'title' => 'Berbagi Makanan, Bingkisan & ATK',
                        'desc'  => 'Pembagian makanan siap santap, paket bingkisan bergizi, serta perlengkapan alat tulis (ATK) untuk menunjang kegiatan belajar.',
                    ],
                ],
                'gallery_title' => 'Galeri Keceriaan Jumat Berbagi',
                'galeri'        => [
                    ['src' => asset('images/blog/rice-learnreliggions-com.jpg'), 'judul' => 'Berbagi Makanan & Bingkisan di Pondok Yatim'],
                    ['src' => asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg'), 'judul' => 'Sesi Storytelling, Hafalan Surat & Paket ATK'],
                    ['src' => asset('images/blog/qiyamullail.jpg'), 'judul' => 'Senyum Ceria Anak Yatim Dhuafa & Tahfidz di Hari Jumat'],
                ],
                'search_kw'    => ['Jumat Berbagi'],
            ],
        ];

        if (!isset($catalog[$slug])) {
            abort(404);
        }

        $item = $catalog[$slug];
        $dokumentasi = ProgramDokumentasi::where('program', $programSlug)
            ->where(function ($q) use ($slug, $item) {
                $q->where('link_detail', 'like', '%' . $slug . '%');
                foreach ($item['search_kw'] as $kw) {
                    $q->orWhere('judul_kegiatan', 'like', '%' . $kw . '%');
                }
            })
            ->orderBy('urutan')->orderBy('id')->first();

        $galeri = collect();
        if ($dokumentasi) {
            $galeri = ProgramGaleri::where('program', $programSlug)
                ->where('program_dokumentasi_id', $dokumentasi->id)
                ->orderBy('urutan')->orderBy('id')->get()
                ->map(function ($row) use ($item) {
                    $src = $row->gambar_url && file_exists(public_path($row->gambar_url))
                        ? asset($row->gambar_url)
                        : $item['hero_photo'];
                    return [
                        'src'   => $src,
                        'judul' => $row->keterangan ?: ($row->alt_text ?: $item['brand']),
                    ];
                });
        }

        if ($galeri->isEmpty()) {
            $galeri = collect($item['galeri']);
        }

        $testimoniCatalog = $this->subprogramTestimoniCatalog();
        $faq = $this->resolveSubprogramFaq($programSlug, $slug, $dokumentasi ? $dokumentasi->id : null);

        return view('website.page-kegiatan-budaya', [
            'pageTitle'   => $item['page_title'],
            'item'        => $item,
            'galeri'      => $galeri->all(),
            'dokumentasi' => $dokumentasi,
            'testimoni'   => $testimoniCatalog[$programSlug][$slug] ?? null,
            'faq'         => $faq,
        ]);
    }

    /* Ambil data program: khusus kegiatan (dokumentasi) dulu, lalu level program. */
    protected function wakafProgramData($model, $programSlug, $dokumentasiId)
    {
        if ($dokumentasiId) {
            $rows = $model::where('program', $programSlug)
                ->where('program_dokumentasi_id', $dokumentasiId)
                ->orderBy('urutan')->orderBy('id')->get();

            if ($rows->isNotEmpty()) {
                return $rows;
            }
        }

        return $model::where('program', $programSlug)
            ->whereNull('program_dokumentasi_id')
            ->orderBy('urutan')->orderBy('id')->get();
    }

    /* Satu item galeri untuk halaman Wakaf & Hibah. */
    protected function wakafGaleriItem($gambarUrl, $judul, $keterangan)
    {
        $src = $gambarUrl && file_exists(public_path($gambarUrl))
            ? asset($gambarUrl)
            : asset('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg');

        return [
            'src'     => $src,
            'alt'     => $keterangan ?: ($judul ?: 'Foto galeri Wakaf & Hibah'),
            'judul'   => $judul ?: '',
            'caption' => $keterangan ?: $judul,
        ];
    }

    /* Teks manfaat bawaan halaman bila belum ada data di admin. */
    protected function wakafManfaatDefault()
    {
        return [
            [
                'title' => 'Pahala Jariyah Berkelanjutan',
                'desc'  => 'Manfaat wakaf terus mengalir selama fasilitasnya digunakan masyarakat, pahalanya pun terus berjalan meski pemberi wakaf telah tiada.',
            ],
            [
                'title' => 'Menopang Dakwah & Sosial',
                'desc'  => 'Wakaf dan hibah Anda menopang operasional serta pengembangan program dakwah dan sosial Graha Dhuafa Indonesia.',
            ],
            [
                'title' => 'Tepat Sasaran & Amanah',
                'desc'  => 'Pengelolaan dilakukan secara profesional dan transparan, diprioritaskan untuk masyarakat dhuafa yang paling membutuhkan.',
            ],
        ];
    }

    /* Foto galeri bawaan halaman bila belum ada data di admin. */
    protected function wakafGaleriDefault()
    {
        return [
            $this->wakafGaleriItem('images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg', 'Penyaluran manfaat wakaf', 'Penyaluran manfaat wakaf untuk masyarakat'),
            $this->wakafGaleriItem('images/blog/sedekah-ramadhan.jpg', 'Santunan & sedekah Ramadhan', 'Penyaluran sedekah dan wakaf di bulan Ramadhan'),
            $this->wakafGaleriItem('images/blog/rice-learnreliggions-com.jpg', 'Bantuan bahan pokok dhuafa', 'Penyaluran bahan pokok untuk masyarakat dhuafa'),
        ];
    }

    /* Slide video kegiatan dari field Link YouTube + Deskripsi Video di admin. */
    protected function wakafVideoSlides($programSlug)
    {
        $rows = ProgramDokumentasi::where('program', $programSlug)
            ->whereNotNull('youtube_url')
            ->where('youtube_url', '<>', '')
            ->orderBy('urutan')->orderBy('id')->get();

        $slides = $rows->map(function ($row) {
            $points = preg_split('/\r\n|\r|\n/', (string) $row->deskripsi_video);
            $points = array_values(array_filter(array_map('trim', $points), function ($line) {
                return $line !== '';
            }));

            if (empty($points)) {
                $points = ['Dokumentasi kegiatan ' . ($row->judul_kegiatan ?: 'Wakaf & Hibah') . '.'];
            }

            return [
                'title'     => $row->judul_kegiatan ?: 'Kegiatan Wakaf & Hibah',
                'points'    => $points,
                'embed_url' => $this->youtubeEmbedUrl($row->youtube_url),
            ];
        })->all();

        if (empty($slides)) {
            $slides = $this->wakafVideoDefault();
        }

        return $slides;
    }

    /* Video bawaan halaman bila belum ada Link YouTube di admin. */
    protected function wakafVideoDefault()
    {
        return [
            [
                'title'     => 'Zoorney With Anak Yatim & Dhuafa',
                'points'    => [
                    'Rekreasi dan edukasi seru bersama adik-adik yatim & dhuafa di Kebun Binatang Bandung.',
                    'Momen kebersamaan yang membangun rasa percaya diri dan kebahagiaan adik-adik.',
                    'Wujud nyata kepedulian wakif & donatur yang menyalurkan kebahagiaan.',
                ],
                'embed_url' => 'https://www.youtube.com/embed/sLf7wPMENnc',
            ],
            [
                'title'     => 'Penyaluran Wakaf & Hibah',
                'points'    => [
                    'Wakaf dan hibah wakif disalurkan secara amanah dan transparan.',
                    'Diprioritaskan untuk masyarakat dhuafa yang paling membutuhkan.',
                    'Laporan penyaluran terbuka untuk seluruh wakif dan donatur.',
                ],
                'embed_url' => 'https://www.youtube.com/embed/sLf7wPMENnc',
            ],
            [
                'title'     => 'Bandung Berzikir',
                'points'    => [
                    'Event zikir & kajian massal bagi generasi muda Bandung.',
                    'Wahana silaturahmi, pengajian, dan pembinaan spiritual.',
                    'Didukung penuh oleh dana wakaf & hibah para dermawan.',
                ],
                'embed_url' => 'https://www.youtube.com/embed/sLf7wPMENnc',
            ],
        ];
    }

    /* Ubah link YouTube biasa menjadi URL embed (aman untuk iframe). */
    protected function youtubeEmbedUrl($url)
    {
        if (!$url) {
            return '';
        }

        if (strpos($url, 'youtube.com/embed/') !== false) {
            return $url;
        }

        if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|shorts/|embed/))([A-Za-z0-9_-]{6,})~i', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        return $url;
    }

    public function index_blog($slug){
        $menu = Menu::where([
            'page_type' => 'blog_list',
        ])->first();
        $parentID = $menu->parent_id ? $menu->parent_id : $menu->id;

        $detail = Blog::where('slug', $slug)->first();
        $blog = Blog::where('id', '<>', $detail->id)->where('status', 'publish')->orderBy('date_publish', 'desc')->get();
        $kategori = Blog::selectRaw('DISTINCT(kategori) as kategori')->get();
        return view('website.page-blog-detail', [
            'pageTitle' => $detail->title,
            'parent' => $menu->title,
            'detail' => $detail,
            'category' => $kategori,
            'active' => ['menu'.$parentID => 'current'],
            'blog' => $blog
        ]);
    }

    public function index_blog_category($category){
        $menu = Menu::where([
            'page_type' => 'blog_list',
        ])->first();
        $parentID = $menu->parent_id ? $menu->parent_id : $menu->id;

        $blog = Blog::where([
            'status' => 'publish',
            'kategori' => $category
        ])->get();
        $blogLatest = Blog::where('status', 'publish')->orderBy('date_publish', 'desc')->get();
        $heroBlogs = Blog::where('status', 'publish')->orderBy('date_publish', 'desc')->take(4)->get();
        $kategori = Blog::selectRaw('DISTINCT(kategori) as kategori')->get();
        return view('website.page-blog', [
            'pageTitle' => $menu->title,
            'category' => $kategori,
            'active' => ['menu'.$parentID => 'current'],
            'blog' => $blog,
            'heroBlogs' => $heroBlogs,
            'blogLatest' => $blogLatest,
            'categoryKey' => $category
        ]);
    }

    public function store_message(Request $req){
        $dataInput = [
            'sender' => $req->name,
            'email' => $req->email,
            'phone' => $req->phone,
            'subject' => $req->subject,
            'content' => $req->message,
            'date_send' => date('Y-m-d H:i:s'),
            'status' => 'new'
        ];

        Message::create($dataInput);
        return redirect('/'.$req->slug)->with('success', true);
    }

    public function index_form_zakat(Request $request){
        $nominal = $request->nominal;
        $jenis = $request->jenis;
        
        $bank = Bank::where([
            'status' => 'A'
        ])->get();
        return view('website.page-form-zakat', [
            'bank' => $bank,
            'jenis' => $jenis,
            'nominal' => $nominal
        ]);
    }
    public function index_inv_zakat($code){
        $detail = Payment::where('transcode', $code)->first();
        $bank = Bank::find($detail->bank_id);
        $exp_date = date('d', strtotime($detail->exp_at)).' '.Arr::get($this->bulan, date('m', strtotime($detail->exp_at))).' '.date('Y', strtotime($detail->exp_at)).' Pukul '.date('H:i', strtotime($detail->exp_at));
        $created_date = date('d', strtotime($detail->created_at)).' '.Arr::get($this->bulan, date('m', strtotime($detail->created_at))).' '.date('Y', strtotime($detail->created_at)).' Pukul '.date('H:i', strtotime($detail->created_at));
        return view('website.page-invoice-zakat', [
            'detail' => $detail,
            'bank' => $bank,
            'expire' => $exp_date,
            'created' => $created_date
        ]);
    }
    public function index_status_zakat($code){
        $check = Payment::where('transcode', $code)->first();
        if($check->status == 'pending'){
            $dataInput = [
                'status' => 'on_confirm'
            ];
            Payment::where('transcode', $code)->update($dataInput);
        }
        
        $detail = Payment::where('transcode', $code)->first();
        $bank = Bank::find($detail->bank_id);
        $exp_date = date('d', strtotime($detail->exp_at)).' '.Arr::get($this->bulan, date('m', strtotime($detail->exp_at))).' '.date('Y', strtotime($detail->exp_at)).' Pukul '.date('H:i', strtotime($detail->exp_at));
        $created_date = date('d', strtotime($detail->created_at)).' '.Arr::get($this->bulan, date('m', strtotime($detail->created_at))).' '.date('Y', strtotime($detail->created_at)).' Pukul '.date('H:i', strtotime($detail->created_at));
        return view('website.page-status-zakat', [
            'detail' => $detail,
            'bank' => $bank,
            'expire' => $exp_date,
            'created' => $created_date
        ]);
    }
    public function index_about_zakat(){
        return view('website.page-about-zakat');
    }
    public function index_lazgdi(){
        $menu = Menu::where('slug', 'lazgdi')->first();
        $active = $menu ? ['menu' . ($menu->parent_id ?: $menu->id) => 'current'] : [];
        return view('website.page-lazgdi', [
            'active' => $active,
        ]);
    }
    public function index_calc_zakat(){
        return view('website.page-calc-zakat');
    }
}
