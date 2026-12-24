@extends('layout.app', ['active' => $active])
@section('title', ($pageTitle ?? 'CMS'))

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#"><i class="bi-house"></i></a></li>
        <li class="breadcrumb-item"><a href="#">Program</a></li>
        <li class="breadcrumb-item"><a href="/admin/program/subprogram">Sub-Program</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $doc->judul_kegiatan }}</li>
    </ol>
@endsection

@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <div class="small text-muted mb-1">Program {{ $programLabel }} &rsaquo; Sub-Program</div>
            <h5 class="mb-0 fw-bold">{{ $doc->judul_kegiatan }}</h5>
        </div>
        <div class="d-flex gap-2">
            <a href="/admin/program/subprogram" class="btn btn-sm btn-outline-secondary">
                <i class="bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger py-2">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Navigasi Tab Workspace --}}
    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $activeTab === 'info' ? 'active fw-semibold' : '' }}"
               href="/admin/program/subprogram/{{ $doc->id }}/workspace?tab=info">
                <i class="bi-info-circle me-1"></i> Info &amp; Konten
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $activeTab === 'galeri' ? 'active fw-semibold' : '' }}"
               href="/admin/program/subprogram/{{ $doc->id }}/workspace?tab=galeri">
                <i class="bi-images me-1"></i> Galeri Foto
                <span class="badge bg-success bg-opacity-10 text-success ms-1">{{ $galeri->count() }}</span>
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $activeTab === 'testimoni' ? 'active fw-semibold' : '' }}"
               href="/admin/program/subprogram/{{ $doc->id }}/workspace?tab=testimoni">
                <i class="bi-chat-quote me-1"></i> Testimoni
                <span class="badge bg-primary bg-opacity-10 text-primary ms-1">{{ $testimonis->count() }}</span>
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $activeTab === 'timeline' ? 'active fw-semibold' : '' }}"
               href="/admin/program/subprogram/{{ $doc->id }}/workspace?tab=timeline">
                <i class="bi-clock-history me-1"></i> Timeline
                <span class="badge bg-warning bg-opacity-10 text-dark ms-1">{{ $timelines->count() }}</span>
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $activeTab === 'lainnya' ? 'active fw-semibold' : '' }}"
               href="/admin/program/subprogram/{{ $doc->id }}/workspace?tab=lainnya">
                <i class="bi-layers me-1"></i> FAQ, Statistik &amp; Manfaat
            </a>
        </li>
    </ul>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            {{-- TAB 1: INFO & KONTEN --}}
            @if($activeTab === 'info')
                <form method="post" action="/admin/program/subprogram/{{ $doc->id }}/info" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-4">
                        {{-- Kolom Kiri: Konten Utama --}}
                        <div class="col-lg-8 d-flex flex-column gap-4">
                            {{-- 1. Informasi Dasar --}}
                            <div class="border rounded-3 p-3 p-md-4 bg-white">
                                <h6 class="fw-bold mb-1">Informasi Dasar</h6>
                                <p class="text-muted small mb-3">Judul, kategori, dan tautan halaman detail sub-program.</p>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Judul Sub-Program <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="judul_kegiatan" required value="{{ old('judul_kegiatan', $doc->judul_kegiatan) }}">
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label small fw-semibold">Badge Kategori</label>
                                        <input type="text" class="form-control" name="kategori_badge" value="{{ old('kategori_badge', $doc->kategori_badge) }}" placeholder="eg. Wakaf">
                                    </div>
                                    <div class="col-md-7">
                                        <label class="form-label small fw-semibold">Link Detail (URL)</label>
                                        <input type="text" class="form-control" name="link_detail" value="{{ old('link_detail', $doc->link_detail) }}" placeholder="/wakaf-hibah">
                                    </div>
                                </div>
                            </div>

                            {{-- 2. Tujuan, Sasaran & Ashnaf --}}
                            <div class="border rounded-3 p-3 p-md-4 bg-white">
                                <h6 class="fw-bold mb-1">Tujuan, Sasaran &amp; Ashnaf</h6>
                                <p class="text-muted small mb-3">Ringkasan inti pelaksanaan dan penerima manfaat sub-program.</p>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Tujuan</label>
                                        <textarea class="form-control" name="tujuan" rows="3" placeholder="Tuliskan tujuan sub-program...">{{ old('tujuan', $doc->tujuan) }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Sasaran</label>
                                        <textarea class="form-control" name="sasaran" rows="3" placeholder="Siapa sasaran penerima manfaat...">{{ old('sasaran', $doc->sasaran) }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Ashnaf</label>
                                        <textarea class="form-control" name="ashnaf" rows="3" placeholder="eg. Fakir, Miskin, Fisabilillah">{{ old('ashnaf', $doc->ashnaf) }}</textarea>
                                    </div>
                                </div>
                            </div>

                            {{-- 3. Video YouTube --}}
                            <div class="border rounded-3 p-3 p-md-4 bg-white">
                                <h6 class="fw-bold mb-1">Video YouTube <span class="text-muted fw-normal small">(Opsional)</span></h6>
                                <p class="text-muted small mb-3">Tambahkan video dokumentasi bila tersedia.</p>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">URL Video YouTube</label>
                                        <input type="text" class="form-control" name="youtube_url" value="{{ old('youtube_url', $doc->youtube_url) }}" placeholder="https://youtube.com/watch?v=...">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Deskripsi Video</label>
                                        <textarea class="form-control" name="deskripsi_video" rows="2" placeholder="Keterangan singkat tentang video...">{{ old('deskripsi_video', $doc->deskripsi_video) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Kolom Kanan: Sidebar Media, Urutan & PJ --}}
                        <div class="col-lg-4 d-flex flex-column gap-4">
                            {{-- 4. Gambar Cover --}}
                            <div class="border rounded-3 p-3 p-md-4 bg-light bg-opacity-50">
                                <h6 class="fw-bold mb-2">Gambar Cover</h6>
                                <div class="rounded-2 overflow-hidden border bg-white mb-3 text-center" style="min-height: 140px; display: flex; align-items: center; justify-content: center;">
                                    @if($doc->gambar_url && file_exists(public_path($doc->gambar_url)))
                                        <img src="{{ asset($doc->gambar_url) }}" alt="{{ $doc->judul_kegiatan }}" style="width: 100%; max-height: 200px; object-fit: cover;">
                                    @else
                                        <span class="text-muted small py-4"><i class="bi-image d-block fs-3 mb-1"></i>Belum ada gambar</span>
                                    @endif
                                </div>
                                <input type="file" class="form-control form-control-sm" name="gambar" accept="image/png,image/jpeg,image/webp,image/gif">
                                <div class="form-text">Rasio 3:2 disarankan, maks 4MB.</div>
                            </div>

                            {{-- 5. Pengaturan Tampil --}}
                            <div class="border rounded-3 p-3 p-md-4 bg-light bg-opacity-50">
                                <h6 class="fw-bold mb-2">Pengaturan Tampil</h6>
                                <label class="form-label small fw-semibold">Urutan</label>
                                <input type="number" class="form-control" name="urutan" min="0" value="{{ old('urutan', $doc->urutan ?? 0) }}">
                                <div class="form-text">Angka lebih kecil tampil lebih dulu.</div>
                            </div>

                            {{-- 6. Penanggung Jawab (CTA) --}}
                            <div class="border rounded-3 p-3 p-md-4 bg-light bg-opacity-50">
                                <h6 class="fw-bold mb-1">Penanggung Jawab (CTA)</h6>
                                <p class="text-muted small mb-3">Kosongkan untuk ikut PJ pilar induk.</p>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Nama PJ</label>
                                    <input type="text" class="form-control" name="pic_name" value="{{ old('pic_name', $doc->pic_name) }}" placeholder="eg. Ustadz Ahmad">
                                </div>
                                <div>
                                    <label class="form-label small fw-semibold">No. WhatsApp PJ</label>
                                    <input type="text" class="form-control" name="pic_phone" value="{{ old('pic_phone', $doc->pic_phone) }}" placeholder="eg. 0812-xxxx-xxxx">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="/admin/program/subprogram" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-success px-4"><i class="bi-save me-1"></i> Simpan Info Sub-Program</button>
                    </div>
                </form>
            @endif

            {{-- TAB 2: GALERI FOTO --}}
            @if($activeTab === 'galeri')
                <div class="mb-4 p-3 bg-light rounded border">
                    <h6 class="fw-bold mb-2"><i class="bi-cloud-upload me-1"></i> Tambah Foto Galeri {{ $doc->judul_kegiatan }}</h6>
                    <form method="post" action="/admin/program/subprogram/{{ $doc->id }}/galeri" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-2 align-items-end">
                            <div class="col-md-5">
                                <label class="form-label small mb-1">Pilih Foto (bisa lebih dari 1 sekaligus)</label>
                                <input type="file" class="form-control" name="files[]" multiple accept="image/png,image/jpeg,image/webp,image/gif" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small mb-1">Judul / Keterangan Foto (opsional)</label>
                                <input type="text" class="form-control" name="keterangan" placeholder="Default: {{ $doc->judul_kegiatan }}">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi-upload"></i> Upload
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 fw-bold">Daftar Foto ({{ $galeri->count() }})</h6>
                    <a href="/admin/program/galeri?program={{ urlencode($programSlug) }}&dokumentasi={{ $doc->id }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi-sliders"></i> Kelola Urutan &amp; Detail Lengkap
                    </a>
                </div>

                @if($galeri->count())
                    <div class="row g-3">
                        @foreach($galeri as $g)
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="card h-100 border">
                                    <img src="{{ asset($g->gambar_url) }}" class="card-img-top" alt="{{ $g->keterangan }}" style="height:150px;object-fit:cover;">
                                    <div class="card-body p-2 d-flex flex-column justify-content-between">
                                        <div class="small fw-semibold mb-2 text-truncate" title="{{ $g->keterangan }}">
                                            {{ $g->keterangan ?: $doc->judul_kegiatan }}
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="badge bg-light text-muted border">#{{ $g->urutan }}</span>
                                            <a href="/admin/program/subprogram/{{ $doc->id }}/galeri/{{ $g->id }}/delete"
                                               class="btn btn-sm btn-outline-danger py-0 px-2"
                                               onclick="return confirm('Hapus foto ini dari galeri?')">
                                                <i class="bi-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi-images fs-2 d-block mb-2"></i>
                        Belum ada foto galeri khusus untuk <strong>{{ $doc->judul_kegiatan }}</strong>.<br>
                        <small>Upload foto di form atas agar tampil di halaman sub-program ini.</small>
                    </div>
                @endif
            @endif

            {{-- TAB 3: TESTIMONI --}}
            @if($activeTab === 'testimoni')
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 fw-bold">Testimoni {{ $doc->judul_kegiatan }} ({{ $testimonis->count() }})</h6>
                    <a href="/admin/program/testimoni/add?program={{ urlencode($programSlug) }}" class="btn btn-sm btn-primary">
                        <i class="bi-plus-circle"></i> Tambah Testimoni
                    </a>
                </div>

                @if($testimonis->count())
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="8%">Foto</th>
                                    <th width="22%">Nama &amp; Peran</th>
                                    <th>Kutipan</th>
                                    <th width="10%">Status</th>
                                    <th width="12%" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($testimonis as $t)
                                    <tr>
                                        <td>
                                            @if($t->photo_url && file_exists(public_path($t->photo_url)))
                                                <img src="{{ asset($t->photo_url) }}" alt="" style="width:42px;height:42px;object-fit:cover;border-radius:50%;">
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $t->name }}</div>
                                            <small class="text-muted">{{ $t->role }}</small>
                                        </td>
                                        <td class="small text-muted">{{ \Illuminate\Support\Str::limit($t->quote, 150) }}</td>
                                        <td>
                                            @if($t->status === 'A')
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <a href="/admin/program/testimoni/{{ $t->id }}/edit" class="btn btn-sm btn-primary">
                                                <i class="bi-pencil-square"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi-chat-quote fs-2 d-block mb-2"></i>
                        Belum ada testimoni untuk <strong>{{ $doc->judul_kegiatan }}</strong>.
                    </div>
                @endif
            @endif

            {{-- TAB 4: TIMELINE SUB-PROGRAM --}}
            @if($activeTab === 'timeline')
                <form method="post" action="/admin/program/subprogram/{{ $doc->id }}/timeline" class="border rounded p-3 mb-4 bg-light">
                    @csrf
                    <h6 class="fw-bold mb-3">Tambah Item Timeline</h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Tanggal / Label Waktu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="date_label" required placeholder="eg. 05 MAR 2026">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Judul Tahapan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="title" required placeholder="eg. Survei &amp; Verifikasi Lokasi">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Urutan</label>
                            <input type="number" class="form-control form-control-sm" name="urutan" min="0" value="{{ $timelines->count() + 1 }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Status</label>
                            <select class="form-select form-select-sm" name="status">
                                <option value="A">Aktif</option>
                                <option value="N">Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-md-10">
                            <label class="form-label small fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                            <textarea class="form-control form-control-sm" name="desc" rows="2" required placeholder="Penjelasan singkat tahapan kegiatan..."></textarea>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-sm btn-success w-100"><i class="bi-plus-lg"></i> Tambah</button>
                        </div>
                    </div>
                </form>

                @if($timelines->count())
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">Urut</th>
                                    <th style="width: 150px;">Tanggal</th>
                                    <th>Judul &amp; Deskripsi</th>
                                    <th style="width: 90px;">Status</th>
                                    <th class="text-end" style="width: 80px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($timelines as $tl)
                                    <tr>
                                        <td>{{ $tl->urutan }}</td>
                                        <td><span class="badge bg-success bg-opacity-10 text-success">{{ $tl->date_label ?: $tl->metric }}</span></td>
                                        <td>
                                            <div class="fw-semibold">{{ $tl->title }}</div>
                                            <small class="text-muted">{{ $tl->desc }}</small>
                                        </td>
                                        <td>
                                            @if($tl->status === 'A')
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="/admin/program/subprogram/{{ $doc->id }}/timeline/{{ $tl->id }}/delete"
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Hapus item timeline ini?')">
                                                <i class="bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi-clock-history fs-2 d-block mb-2"></i>
                        Belum ada timeline untuk <strong>{{ $doc->judul_kegiatan }}</strong>.
                    </div>
                @endif
            @endif

            {{-- TAB 5: FAQ, STATISTIK & MANFAAT --}}
            @if($activeTab === 'lainnya')
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="card h-100 border">
                            <div class="card-body">
                                <h6 class="fw-bold"><i class="bi-question-circle text-primary me-1"></i> FAQ Sub-Program</h6>
                                <p class="text-muted small mb-3">Terdapat <strong>{{ $faqs->count() }}</strong> pertanyaan khusus untuk {{ $doc->judul_kegiatan }}.</p>
                                <a href="/admin/program/faq?program={{ urlencode($programSlug) }}&dokumentasi={{ $doc->id }}" class="btn btn-sm btn-outline-primary">
                                    Kelola FAQ <i class="bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border">
                            <div class="card-body">
                                <h6 class="fw-bold"><i class="bi-bar-chart text-warning me-1"></i> Statistik Sub-Program</h6>
                                <p class="text-muted small mb-3">Terdapat <strong>{{ $statistiks->count() }}</strong> kotak statistik khusus untuk {{ $doc->judul_kegiatan }}.</p>
                                <a href="/admin/program/statistik?program={{ urlencode($programSlug) }}&dokumentasi={{ $doc->id }}" class="btn btn-sm btn-outline-warning text-dark">
                                    Kelola Statistik <i class="bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border">
                            <div class="card-body">
                                <h6 class="fw-bold"><i class="bi-stars text-info me-1"></i> Manfaat Sub-Program</h6>
                                <p class="text-muted small mb-3">Terdapat <strong>{{ $manfaats->count() }}</strong> poin manfaat khusus untuk {{ $doc->judul_kegiatan }}.</p>
                                <a href="/admin/program/manfaat?program={{ urlencode($programSlug) }}&dokumentasi={{ $doc->id }}" class="btn btn-sm btn-outline-info text-dark">
                                    Kelola Manfaat <i class="bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
