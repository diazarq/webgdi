@extends('layout.app', ['active' => $active])
@section('title', ($pageTitle ?? 'Kelola Program'))

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#"><i class="bi-house"></i></a></li>
        <li class="breadcrumb-item"><a href="#">Program</a></li>
        <li class="breadcrumb-item"><a href="/admin/program/implementasi">Program Implementasi</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $detail->nama_program }}</li>
    </ol>
@endsection

@section('content')
    @php
        $publicUrl = url($detail->url_program ?: ('/' . $slug));
        $manageUrl = '/admin/program/implementasi/' . $detail->id . '/kelola';
    @endphp

    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h5 class="mb-1">Kelola Program: {{ $detail->nama_program }}</h5>
                <small class="text-muted">Halaman publik: <code>{{ $detail->url_program ?: ('/' . $slug) }}</code></small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="/admin/program/implementasi" class="btn btn-secondary">
                    <i class="bi-arrow-left-square"></i> Kembali
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <ul class="nav nav-tabs mb-4" id="programManageTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'info' ? 'active' : '' }}" data-tab-key="info"
                    data-bs-toggle="tab" data-bs-target="#tab-info" type="button" role="tab">
                    <i class="bi-info-circle me-1"></i> Info &amp; Hero
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'dokumentasi' ? 'active' : '' }}" data-tab-key="dokumentasi"
                    data-bs-toggle="tab" data-bs-target="#tab-dokumentasi" type="button" role="tab">
                    <i class="bi-images me-1"></i> Dokumentasi <span
                        class="badge bg-secondary ms-1">{{ $dokumentasi->count() }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'statistik' ? 'active' : '' }}" data-tab-key="statistik"
                    data-bs-toggle="tab" data-bs-target="#tab-statistik" type="button" role="tab">
                    <i class="bi-bar-chart me-1"></i> Statistik <span
                        class="badge bg-secondary ms-1">{{ $statistik->count() }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'manfaat' ? 'active' : '' }}" data-tab-key="manfaat"
                    data-bs-toggle="tab" data-bs-target="#tab-manfaat" type="button" role="tab">
                    <i class="bi-stars me-1"></i> Manfaat <span
                        class="badge bg-secondary ms-1">{{ $manfaat->count() }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'faq' ? 'active' : '' }}" data-tab-key="faq" data-bs-toggle="tab"
                    data-bs-target="#tab-faq" type="button" role="tab">
                    <i class="bi-question-circle me-1"></i> FAQ <span
                        class="badge bg-secondary ms-1">{{ $faq->count() }}</span>
                </button>
            </li>
        </ul>

        <div class="tab-content" id="programManageTabsContent">
            {{-- TAB 1: INFO & HERO --}}
            <div class="tab-pane fade {{ $activeTab === 'info' ? 'show active' : '' }}" id="tab-info" role="tabpanel">
                <form method="post" action="/admin/program/implementasi/add" enctype="multipart/form-data" class="col-md-9">
                    @csrf
                    <input type="hidden" name="id" value="{{ $detail->id }}" />
                    <input type="hidden" name="return_to" value="{{ $manageUrl }}?tab=info" />

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama Program *</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" required name="nama_program"
                                value="{{ old('nama_program', $detail->nama_program) }}">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">URL Program</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="url_program"
                                value="{{ old('url_program', $detail->url_program) }}" placeholder="/{{ $slug }}">
                            <small class="text-muted">Kosongkan untuk memakai URL otomatis
                                <code>/{{ $slug }}</code>.</small>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Tampil di Homepage</label>
                        <div class="col-sm-5">
                            @php $curStatus = old('status', $detail->status ?? 'A'); @endphp
                            <select class="form-select" name="status">
                                <option value="A" {{ $curStatus === 'A' ? 'selected' : '' }}>Tampil di Homepage (Aktif)
                                </option>
                                <option value="N" {{ $curStatus === 'N' ? 'selected' : '' }}>Sembunyikan (Nonaktif)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Logo Image</label>
                        <div class="col-sm-9">
                            <div class="logo-preview-box">
                                @php
                                    $imgUrl = $detail->logo_image ? asset($detail->logo_image) : asset('admin/assets/img/setting/_img.jpg');
                                @endphp
                                <img id="logo_image" src="{{ $imgUrl }}" alt="Preview Logo" />
                            </div>
                            <div class="mt-2">
                                <input type="file" name="logo_image" style="display:none" id="logoImg"
                                    accept="image/png,image/jpeg,image/jpg,image/gif,image/svg+xml,image/webp" />
                                <label class="btn btn-sm btn-primary" for="logoImg"><i class="bi-upload"></i> Ganti
                                    Logo</label>
                                <small class="text-muted ms-2">Disarankan 280 x 280 px (PNG transparan atau JPG).</small>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4" />
                    <h6 class="text-muted mb-3">Pengaturan Banner Hero</h6>

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Teks Kecil (Badge)</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="badge_text"
                                value="{{ old('badge_text', @$landing->badge_text) }}" placeholder="eg. Program Unggulan">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Sub Judul (Tagline)</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="tagline"
                                value="{{ old('tagline', @$landing->tagline) }}"
                                placeholder="eg. Bangun Peradaban, Berakhlak &amp; Berkarya">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Deskripsi Hero</label>
                        <div class="col-sm-9">
                            <textarea class="form-control" name="description"
                                rows="3">{{ old('description', @$landing->description) }}</textarea>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Background Hero</label>
                        <div class="col-sm-9">
                            <input type="file" class="form-control" name="background_image"
                                accept="image/png,image/jpeg,image/jpg,image/webp" />
                            @if(@$landing->background_image)
                                <small class="text-success d-block mt-1"><i class="bi-check-circle"></i> Background saat ini
                                    sudah terpasang.</small>
                            @else
                                <small class="text-muted d-block mt-1">Opsional (1920x1080 px). Kosongkan untuk memakai gradien
                                    hijau bawaan.</small>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Cover Slider Homepage</label>
                        <div class="col-sm-9">
                            <input type="file" class="form-control" name="cover_image"
                                accept="image/png,image/jpeg,image/jpg,image/webp" />
                            @if(@$detail->cover_image)
                                <small class="text-success d-block mt-1"><i class="bi-check-circle"></i> Cover slider saat ini:
                                    <code>{{ $detail->cover_image }}</code></small>
                            @else
                                <small class="text-muted d-block mt-1">Opsional. Dipakai di slider pilar homepage jika
                                    tersedia.</small>
                            @endif
                        </div>
                    </div>

                    <hr class="my-4" />
                    <h6 class="text-muted mb-3">Kontak PJ &amp; Media Sosial Program (CTA)</h6>

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama PJ Program</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="pic_name"
                                value="{{ old('pic_name', @$detail->pic_name) }}"
                                placeholder="eg. Ustadz Ahmad / PJ Program Budaya">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">No. WhatsApp PJ</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="pic_phone"
                                value="{{ old('pic_phone', @$detail->pic_phone) }}" placeholder="eg. 0812-xxxx-xxxx">
                            <small class="text-muted">Jika dikosongkan, tombol WhatsApp PJ di CTA halaman program ini akan
                                disembunyikan.</small>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Instagram Program</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="instagram_handle"
                                value="{{ old('instagram_handle', @$detail->instagram_handle) }}"
                                placeholder="Silahkan isi dengan username pada instagram, contoh: @gdi_indonesia">
                        </div>
                    </div>

                    <button type=" submit" class="btn btn-success"><i class="bi-save"></i> Simpan Info &amp;
                        Hero</button>
                </form>
            </div>

            {{-- TAB 2: DOKUMENTASI --}}
            <div class="tab-pane fade {{ $activeTab === 'dokumentasi' ? 'show active' : '' }}" id="tab-dokumentasi"
                role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <p class="text-muted mb-0">Foto kegiatan yang tampil di carousel halaman
                        <strong>{{ $detail->nama_program }}</strong>.
                    </p>
                    <button type="button" class="btn btn-primary" id="btnAddDok">
                        <i class="bi-plus-square"></i> Tambah Dokumentasi
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="6%">No.</th>
                                <th width="14%">Foto</th>
                                <th>Judul Kegiatan &amp; Kategori</th>
                                <th width="10%" class="text-center">Urutan</th>
                                <th width="24%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dokumentasi as $idx => $d)
                                @php
                                    $dokSrc = ($d->gambar_url && file_exists(public_path($d->gambar_url)))
                                        ? asset($d->gambar_url)
                                        : asset($detail->logo_image ?: 'admin/assets/img/setting/_img.jpg');
                                @endphp
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td><img src="{{ $dokSrc }}" alt="{{ $d->judul_kegiatan }}"
                                            style="width:90px;height:60px;object-fit:cover;border-radius:6px;" /></td>
                                    <td>
                                        <div class="fw-semibold">{{ $d->judul_kegiatan }}</div>
                                        @if($d->kategori_badge)
                                            <span class="badge bg-light text-dark border">{{ $d->kategori_badge }}</span>
                                        @endif
                                        @if($d->link_detail)
                                            <small class="d-block text-muted mt-1">Sub-halaman:
                                                <code>{{ $d->link_detail }}</code></small>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $d->urutan }}</td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1 flex-wrap justify-content-center">
                                            @if($d->link_detail)
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                        data-bs-toggle="dropdown">
                                                        Sub-Halaman
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item"
                                                                href="/admin/program/statistik?program={{ urlencode($slug) }}&dokumentasi={{ $d->id }}">Statistik
                                                                Kegiatan</a></li>
                                                        <li><a class="dropdown-item"
                                                                href="/admin/program/manfaat?program={{ urlencode($slug) }}&dokumentasi={{ $d->id }}">Manfaat
                                                                Kegiatan</a></li>
                                                        <li><a class="dropdown-item"
                                                                href="/admin/program/faq?program={{ urlencode($slug) }}&dokumentasi={{ $d->id }}">FAQ
                                                                Kegiatan</a></li>
                                                        <li><a class="dropdown-item"
                                                                href="/admin/program/galeri?program={{ urlencode($slug) }}&dokumentasi={{ $d->id }}">Galeri
                                                                Kegiatan</a></li>
                                                    </ul>
                                                </div>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-primary btn-edit-dok"
                                                data-id="{{ $d->id }}" data-judul="{{ $d->judul_kegiatan }}"
                                                data-kategori="{{ $d->kategori_badge }}" data-link="{{ $d->link_detail }}"
                                                data-youtube="{{ $d->youtube_url }}" data-urutan="{{ $d->urutan }}"
                                                data-src="{{ $dokSrc }}">
                                                <i class="bi-pencil-square"></i> Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger btn-del-item"
                                                data-url="/admin/program/dokumentasi/{{ $d->id }}/delete">
                                                <i class="bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada dokumentasi kegiatan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- TAB 3: STATISTIK --}}
            <div class="tab-pane fade {{ $activeTab === 'statistik' ? 'show active' : '' }}" id="tab-statistik"
                role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <p class="text-muted mb-0">Angka dampak &amp; capaian yang tampil di section <strong>Statistik</strong>
                        halaman program.</p>
                    <button type="button" class="btn btn-primary" id="btnAddStat">
                        <i class="bi-plus-square"></i> Tambah Statistik
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="6%">No.</th>
                                <th width="12%" class="text-center">Icon</th>
                                <th width="20%">Angka / Nilai</th>
                                <th>Label</th>
                                <th width="10%" class="text-center">Urutan</th>
                                <th width="18%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($statistik as $idx => $s)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td class="text-center">
                                        @if($s->icon && strpos($s->icon, '/') !== false && file_exists(public_path($s->icon)))
                                            <img src="{{ asset($s->icon) }}" alt="{{ $s->label_judul }}"
                                                style="height:32px;width:auto;" />
                                        @elseif($s->icon && strpos($s->icon, ':') !== false)
                                            <iconify-icon icon="{{ $s->icon }}"
                                                style="font-size:26px;color:#00875A;"></iconify-icon>
                                        @else
                                            <span style="font-size:24px;line-height:1;">{{ $s->icon ?: '⭐' }}</span>
                                        @endif
                                    </td>
                                    <td class="fw-bold">{{ $s->angka_nilai }}</td>
                                    <td>{{ $s->label_judul }}</td>
                                    <td class="text-center">{{ $s->urutan }}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-primary btn-edit-stat"
                                            data-id="{{ $s->id }}" data-icon="{{ $s->icon }}" data-angka="{{ $s->angka_nilai }}"
                                            data-label="{{ $s->label_judul }}" data-urutan="{{ $s->urutan }}">
                                            <i class="bi-pencil-square"></i> Edit
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger btn-del-item"
                                            data-url="/admin/program/statistik/{{ $s->id }}/delete">
                                            <i class="bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada data statistik.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- TAB 4: MANFAAT --}}
            <div class="tab-pane fade {{ $activeTab === 'manfaat' ? 'show active' : '' }}" id="tab-manfaat" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <p class="text-muted mb-0">Poin manfaat yang tampil di halaman
                        <strong>{{ $detail->nama_program }}</strong>.
                    </p>
                    <button type="button" class="btn btn-primary" id="btnAddManfaat">
                        <i class="bi-plus-square"></i> Tambah Manfaat
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="6%">No.</th>
                                <th width="10%" class="text-center">Icon</th>
                                <th width="24%">Judul</th>
                                <th>Deskripsi</th>
                                <th width="10%" class="text-center">Urutan</th>
                                <th width="18%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($manfaat as $idx => $m)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td class="text-center">
                                        @if($m->icon)
                                            <iconify-icon icon="{{ $m->icon }}"
                                                style="font-size:24px;color:#00875A;"></iconify-icon>
                                        @else
                                            <span class="badge bg-light text-muted border">Auto</span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ $m->judul }}</td>
                                    <td>{{ $m->deskripsi }}</td>
                                    <td class="text-center">{{ $m->urutan }}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-primary btn-edit-manfaat"
                                            data-id="{{ $m->id }}" data-judul="{{ $m->judul }}" data-icon="{{ $m->icon }}"
                                            data-deskripsi="{{ $m->deskripsi }}" data-urutan="{{ $m->urutan }}">
                                            <i class="bi-pencil-square"></i> Edit
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger btn-del-item"
                                            data-url="/admin/program/manfaat/{{ $m->id }}/delete">
                                            <i class="bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada data manfaat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- TAB 5: FAQ --}}
            <div class="tab-pane fade {{ $activeTab === 'faq' ? 'show active' : '' }}" id="tab-faq" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <p class="text-muted mb-0">Pertanyaan &amp; jawaban yang tampil di bagian <strong>FAQ</strong> halaman
                        program.</p>
                    <button type="button" class="btn btn-primary" id="btnAddFaq">
                        <i class="bi-plus-square"></i> Tambah FAQ
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="6%">No.</th>
                                <th width="32%">Pertanyaan</th>
                                <th>Jawaban</th>
                                <th width="10%" class="text-center">Urutan</th>
                                <th width="18%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($faq as $idx => $q)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td class="fw-semibold">{{ $q->pertanyaan }}</td>
                                    <td>{{ $q->jawaban }}</td>
                                    <td class="text-center">{{ $q->urutan }}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-primary btn-edit-faq" data-id="{{ $q->id }}"
                                            data-pertanyaan="{{ $q->pertanyaan }}" data-jawaban="{{ $q->jawaban }}"
                                            data-urutan="{{ $q->urutan }}">
                                            <i class="bi-pencil-square"></i> Edit
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger btn-del-item"
                                            data-url="/admin/program/faq/{{ $q->id }}/delete">
                                            <i class="bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada data FAQ.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DOKUMENTASI --}}
    <div class="modal fade" id="modalDok" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="post" action="/admin/program/dokumentasi/add" enctype="multipart/form-data" class="modal-content">
                @csrf
                <input type="hidden" name="id" id="dok_id" />
                <input type="hidden" name="program" value="{{ $slug }}" />
                <input type="hidden" name="return_to" value="{{ $manageUrl }}?tab=dokumentasi" />
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDokTitle">Tambah Dokumentasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul Kegiatan *</label>
                        <input type="text" class="form-control" name="judul_kegiatan" id="dok_judul" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori / Badge</label>
                        <input type="text" class="form-control" name="kategori_badge" id="dok_kategori"
                            placeholder="eg. Sosial / Pendidikan">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto Kegiatan <span id="dok_foto_req">*</span></label>
                        <input type="file" class="form-control" name="gambar_url" id="dok_foto"
                            accept="image/png,image/jpeg,image/jpg,image/webp">
                        <small class="text-muted" id="dok_foto_hint">Kosongkan saat edit jika tidak ingin mengganti
                            foto.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Urutan</label>
                        <input type="number" class="form-control" name="urutan" id="dok_urutan" value="1" min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Link Halaman Khusus (Opsional)</label>
                        <input type="text" class="form-control" name="link_detail" id="dok_link"
                            placeholder="Kosongkan jika hanya foto carousel">
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Link YouTube (Opsional)</label>
                        <input type="text" class="form-control" name="youtube_url" id="dok_youtube"
                            placeholder="https://youtube.com/...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success"><i class="bi-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL STATISTIK --}}
    <div class="modal fade" id="modalStat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="post" action="/admin/program/statistik/add" enctype="multipart/form-data" class="modal-content">
                @csrf
                <input type="hidden" name="id" id="stat_id" />
                <input type="hidden" name="program" value="{{ $slug }}" />
                <input type="hidden" name="return_to" value="{{ $manageUrl }}?tab=statistik" />
                <div class="modal-header">
                    <h5 class="modal-title" id="modalStatTitle">Tambah Statistik</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Angka / Nilai *</label>
                        <input type="text" class="form-control" name="angka_nilai" id="stat_angka" required
                            placeholder="eg. 1.250+">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Label Judul *</label>
                        <input type="text" class="form-control" name="label_judul" id="stat_label" required
                            placeholder="eg. Penerima Manfaat">
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label mb-0">Pilih Icon</label>

                        </div>
                        <input type="hidden" name="icon" id="stat_icon" value="lucide:users" />
                        <input type="text" class="form-control form-control-sm mb-2" id="statIconSearch"
                            placeholder="Cari icon (Gunakan Pencarian Dalam Bahasa Inggris Untuk Mempermudah Pencarian)" />
                        <div class="small text-muted mb-1" id="statIconStatus">Gunakan Bahasa Inggris Untuk Mempermudah
                            Pencarian.</div>
                        @php
                            $statIconChoices = [
                                'lucide:users' => 'Penerima / Jamaah',
                                'lucide:heart-handshake' => 'Kepedulian / Wakif',
                                'mdi:mosque' => 'Masjid / Dakwah',
                                'lucide:hand-coins' => 'Donasi / Zakat',
                                'lucide:gift' => 'Paket / Bantuan',
                                'lucide:sprout' => 'Keberlanjutan',
                                'lucide:heart' => 'Sosial / Kasih',
                                'lucide:book-open' => 'Pendidikan / Qur\'an',
                                'lucide:graduation-cap' => 'Beasiswa',
                                'lucide:map-pin' => 'Wilayah / Daerah',
                                'lucide:building-2' => 'Lembaga / Cabang',
                                'lucide:calendar-check' => 'Kegiatan / Event',
                                'lucide:award' => 'Prestasi / Amanah',
                                'lucide:smile' => 'Senyum / Bahagia',
                                'lucide:shield-check' => 'Transparan',
                                'lucide:trending-up' => 'Pertumbuhan',
                            ];
                        @endphp
                        <div class="stat-icon-picker" id="statIconPicker">
                            @foreach($statIconChoices as $iconKey => $iconTitle)
                                <button type="button" class="stat-icon-option" data-icon-val="{{ $iconKey }}"
                                    title="{{ $iconTitle }}">
                                    <iconify-icon icon="{{ $iconKey }}"></iconify-icon>
                                </button>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Atau Upload Gambar Icon</label>
                        <input type="file" class="form-control" name="icon_file"
                            accept="image/png,image/jpeg,image/jpg,image/svg+xml,image/webp">
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Urutan</label>
                        <input type="number" class="form-control" name="urutan" id="stat_urutan" value="1" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success"><i class="bi-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL MANFAAT --}}
    <div class="modal fade" id="modalManfaat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="post" action="/admin/program/manfaat/add" class="modal-content">
                @csrf
                <input type="hidden" name="id" id="manfaat_id" />
                <input type="hidden" name="program" value="{{ $slug }}" />
                <input type="hidden" name="return_to" value="{{ $manageUrl }}?tab=manfaat" />
                <div class="modal-header">
                    <h5 class="modal-title" id="modalManfaatTitle">Tambah Manfaat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul Manfaat *</label>
                        <input type="text" class="form-control" name="judul" id="manfaat_judul" required>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div class="d-inline-flex align-items-center gap-1">
                            </div>
                        </div>
                        <input type="hidden" name="icon" id="manfaat_icon" value="" />
                        <input type="text" class="form-control form-control-sm mb-2" id="manfaatIconSearch"
                            placeholder="Cari icon (Gunakan Pencarian Dalam Bahasa Inggris Untuk Mempermudah Pencarian)" />
                        <div class="small text-muted mb-1" id="manfaatIconStatus">Pilihan cepat (kosongkan jika ingin
                            otomatis):</div>
                        <div class="stat-icon-picker" id="manfaatIconPicker">
                            @foreach($statIconChoices as $iconKey => $iconTitle)
                                <button type="button" class="stat-icon-option" data-icon-val="{{ $iconKey }}"
                                    title="{{ $iconTitle }}">
                                    <iconify-icon icon="{{ $iconKey }}"></iconify-icon>
                                </button>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi *</label>
                        <textarea class="form-control" name="deskripsi" id="manfaat_deskripsi" rows="3" required></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Urutan</label>
                        <input type="number" class="form-control" name="urutan" id="manfaat_urutan" value="1" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success"><i class="bi-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL FAQ --}}
    <div class="modal fade" id="modalFaq" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="post" action="/admin/program/faq/add" class="modal-content">
                @csrf
                <input type="hidden" name="id" id="faq_id" />
                <input type="hidden" name="program" value="{{ $slug }}" />
                <input type="hidden" name="return_to" value="{{ $manageUrl }}?tab=faq" />
                <div class="modal-header">
                    <h5 class="modal-title" id="modalFaqTitle">Tambah FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Pertanyaan *</label>
                        <input type="text" class="form-control" name="pertanyaan" id="faq_pertanyaan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jawaban *</label>
                        <textarea class="form-control" name="jawaban" id="faq_jawaban" rows="3" required></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Urutan</label>
                        <input type="number" class="form-control" name="urutan" id="faq_urutan" value="1" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success"><i class="bi-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .logo-preview-box {
            width: 100%;
            max-width: 180px;
            aspect-ratio: 1 / 1;
            padding: 12px;
            background: #ffffff;
            border: 1px solid #e6ebe8;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .logo-preview-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .stat-icon-picker {
            display: grid;
            grid-template-columns: repeat(8, minmax(0, 1fr));
            gap: 8px;
            max-height: 156px;
            overflow-y: auto;
            padding: 2px;
        }

        .stat-icon-option {
            height: 42px;
            border: 1px solid #dce5e0;
            border-radius: 10px;
            background: #ffffff;
            color: #3a4f45;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .stat-icon-option:hover {
            border-color: #00875A;
            color: #00875A;
            background: #f0fdf7;
        }

        .stat-icon-option.is-selected {
            border-color: #00875A;
            background: #00875A;
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(0, 135, 90, 0.22);
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#logoImg').on('change', function () {
                const file = this.files[0];
                if (file) {
                    $('#logo_image').attr('src', URL.createObjectURL(file));
                }
            });

            /* sinkronkan ?tab= pada URL saat berpindah tab */
            $('#programManageTabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
                const tabKey = $(e.target).data('tab-key');
                if (tabKey && window.history.replaceState) {
                    const url = new URL(window.location.href);
                    url.searchParams.set('tab', tabKey);
                    window.history.replaceState({}, '', url.toString());
                }
            });

            /* Modal Dokumentasi */
            const modalDok = new bootstrap.Modal(document.getElementById('modalDok'));
            $('#btnAddDok').on('click', function () {
                $('#modalDokTitle').text('Tambah Dokumentasi');
                $('#dok_id').val('');
                $('#dok_judul').val('');
                $('#dok_kategori').val('');
                $('#dok_urutan').val({{ $dokumentasi->count() + 1 }});
                $('#dok_link').val('');
                $('#dok_youtube').val('');
                $('#dok_foto').val('').prop('required', true);
                $('#dok_foto_req').show();
                $('#dok_foto_hint').hide();
                modalDok.show();
            });
            $('.btn-edit-dok').on('click', function () {
                $('#modalDokTitle').text('Ubah Dokumentasi');
                $('#dok_id').val($(this).data('id'));
                $('#dok_judul').val($(this).data('judul'));
                $('#dok_kategori').val($(this).data('kategori'));
                $('#dok_urutan').val($(this).data('urutan'));
                $('#dok_link').val($(this).data('link'));
                $('#dok_youtube').val($(this).data('youtube'));
                $('#dok_foto').val('').prop('required', false);
                $('#dok_foto_req').hide();
                $('#dok_foto_hint').show();
                modalDok.show();
            });

            /* Modal Statistik + Live Search Iconify */
            const modalStat = new bootstrap.Modal(document.getElementById('modalStat'));
            const defaultStatIconsHtml = $('#statIconPicker').html();
            const idToEnIconMap = {
                masjid: 'mosque', air: 'water', makanan: 'food', sembako: 'food',
                sekolah: 'school', pendidikan: 'school', beasiswa: 'graduation',
                uang: 'coins', donasi: 'coins', zakat: 'coins', tabung: 'piggy-bank',
                kesehatan: 'medical', medis: 'medical', ambulans: 'ambulance',
                pohon: 'tree', lingkungan: 'leaf', rumah: 'home', wakaf: 'building',
                anak: 'child', yatim: 'child', buku: 'book', quran: 'book-open',
                hadiah: 'gift', paket: 'package', orang: 'users', jamaah: 'users',
                relawan: 'users', hati: 'heart', sosial: 'heart', lokasi: 'map-pin',
                daerah: 'map-pin', bencana: 'shield-alert', qurban: 'sheep',
                hewan: 'paw', senyum: 'smile'
            };

            function selectStatIcon(val) {
                const chosen = val || 'lucide:users';
                $('#stat_icon').val(chosen);
                $('#statIconPicker .stat-icon-option').removeClass('is-selected');
                $('#statIconPicker .stat-icon-option[data-icon-val="' + chosen + '"]').addClass('is-selected');
                $('#statIconSelectedPreview').html(
                    '<iconify-icon icon="' + chosen + '" style="font-size:15px;color:#00875A;"></iconify-icon><span>' + chosen + '</span>'
                );
            }

            function resetIconSearch() {
                $('#statIconSearch').val('');
                $('#statIconPicker').html(defaultStatIconsHtml);
                $('#statIconStatus').text('Pilihan cepat (ketik di atas untuk mencari ribuan icon lain):');
            }

            let iconSearchTimer = null;
            $('#statIconSearch').on('input', function () {
                const raw = $(this).val().trim().toLowerCase();
                clearTimeout(iconSearchTimer);

                if (!raw) {
                    $('#statIconPicker').html(defaultStatIconsHtml);
                    $('#statIconStatus').text('Pilihan cepat (ketik di atas untuk mencari ribuan icon lain):');
                    selectStatIcon($('#stat_icon').val());
                    return;
                }

                const query = idToEnIconMap[raw] || raw;
                $('#statIconStatus').text('Mencari icon "' + raw + '"...');

                iconSearchTimer = setTimeout(function () {
                    fetch('https://api.iconify.design/search?query=' + encodeURIComponent(query) + '&limit=24')
                        .then(function (r) { return r.json(); })
                        .then(function (data) {
                            const icons = (data && data.icons) ? data.icons : [];
                            if (!icons.length) {
                                $('#statIconStatus').text('Tidak ditemukan icon untuk "' + raw + '". Coba kata lain (mis. water, food, book).');
                                return;
                            }
                            let html = '';
                            icons.forEach(function (ic) {
                                html += '<button type="button" class="stat-icon-option" data-icon-val="' + ic + '" title="' + ic + '">'
                                    + '<iconify-icon icon="' + ic + '"></iconify-icon></button>';
                            });
                            $('#statIconPicker').html(html);
                            $('#statIconStatus').text('Menampilkan ' + icons.length + ' hasil untuk "' + raw + '":');
                            selectStatIcon($('#stat_icon').val());
                        })
                        .catch(function () {
                            $('#statIconStatus').text('Gagal memuat pencarian online. Gunakan pilihan cepat atau upload gambar.');
                        });
                }, 350);
            });

            $('#statIconPicker').on('click', '.stat-icon-option', function () {
                selectStatIcon($(this).data('icon-val'));
            });
            $('#btnAddStat').on('click', function () {
                $('#modalStatTitle').text('Tambah Statistik');
                $('#stat_id').val('');
                $('#stat_angka').val('');
                $('#stat_label').val('');
                resetIconSearch();
                selectStatIcon('lucide:users');
                $('#stat_urutan').val({{ $statistik->count() + 1 }});
                modalStat.show();
            });
            $('.btn-edit-stat').on('click', function () {
                $('#modalStatTitle').text('Ubah Statistik');
                $('#stat_id').val($(this).data('id'));
                $('#stat_angka').val($(this).data('angka'));
                $('#stat_label').val($(this).data('label'));
                resetIconSearch();
                selectStatIcon($(this).data('icon'));
                $('#stat_urutan').val($(this).data('urutan'));
                modalStat.show();
            });

            /* Modal Manfaat + Live Search Iconify */
            const modalManfaat = new bootstrap.Modal(document.getElementById('modalManfaat'));
            function selectManfaatIcon(val) {
                const chosen = val || '';
                $('#manfaat_icon').val(chosen);
                $('#manfaatIconPicker .stat-icon-option').removeClass('is-selected');
                if (chosen) {
                    $('#manfaatIconPicker .stat-icon-option[data-icon-val="' + chosen + '"]').addClass('is-selected');
                    $('#manfaatIconSelectedPreview').html(
                        '<iconify-icon icon="' + chosen + '" style="font-size:15px;color:#00875A;"></iconify-icon><span>' + chosen + '</span>'
                    );
                } else {
                    $('#manfaatIconSelectedPreview').html('<span class="text-muted">Otomatis</span>');
                }
            }

            function resetManfaatIconSearch() {
                $('#manfaatIconSearch').val('');
                $('#manfaatIconPicker').html(defaultStatIconsHtml);
                $('#manfaatIconStatus').text('Pilihan cepat (kosongkan jika ingin otomatis sesuai urutan):');
            }

            let manfaatSearchTimer = null;
            $('#manfaatIconSearch').on('input', function () {
                const raw = $(this).val().trim().toLowerCase();
                clearTimeout(manfaatSearchTimer);
                if (!raw) {
                    resetManfaatIconSearch();
                    selectManfaatIcon($('#manfaat_icon').val());
                    return;
                }
                const query = idToEnIconMap[raw] || raw;
                $('#manfaatIconStatus').text('Mencari icon "' + raw + '"...');
                manfaatSearchTimer = setTimeout(function () {
                    fetch('https://api.iconify.design/search?query=' + encodeURIComponent(query) + '&limit=24')
                        .then(function (r) { return r.json(); })
                        .then(function (data) {
                            const icons = (data && data.icons) ? data.icons : [];
                            if (!icons.length) {
                                $('#manfaatIconStatus').text('Tidak ditemukan icon untuk "' + raw + '".');
                                return;
                            }
                            let html = '';
                            icons.forEach(function (ic) {
                                html += '<button type="button" class="stat-icon-option" data-icon-val="' + ic + '" title="' + ic + '">'
                                    + '<iconify-icon icon="' + ic + '"></iconify-icon></button>';
                            });
                            $('#manfaatIconPicker').html(html);
                            $('#manfaatIconStatus').text('Menampilkan ' + icons.length + ' hasil untuk "' + raw + '":');
                            selectManfaatIcon($('#manfaat_icon').val());
                        })
                        .catch(function () {
                            $('#manfaatIconStatus').text('Gagal memuat pencarian online.');
                        });
                }, 350);
            });

            $('#manfaatIconPicker').on('click', '.stat-icon-option', function () {
                selectManfaatIcon($(this).data('icon-val'));
            });
            $('#btnResetManfaatIcon').on('click', function () {
                selectManfaatIcon('');
            });

            $('#btnAddManfaat').on('click', function () {
                $('#modalManfaatTitle').text('Tambah Manfaat');
                $('#manfaat_id').val('');
                $('#manfaat_judul').val('');
                $('#manfaat_deskripsi').val('');
                resetManfaatIconSearch();
                selectManfaatIcon('');
                $('#manfaat_urutan').val({{ $manfaat->count() + 1 }});
                modalManfaat.show();
            });
            $('.btn-edit-manfaat').on('click', function () {
                $('#modalManfaatTitle').text('Ubah Manfaat');
                $('#manfaat_id').val($(this).data('id'));
                $('#manfaat_judul').val($(this).data('judul'));
                $('#manfaat_deskripsi').val($(this).data('deskripsi'));
                resetManfaatIconSearch();
                selectManfaatIcon($(this).data('icon') || '');
                $('#manfaat_urutan').val($(this).data('urutan'));
                modalManfaat.show();
            });

            /* Modal FAQ */
            const modalFaq = new bootstrap.Modal(document.getElementById('modalFaq'));
            $('#btnAddFaq').on('click', function () {
                $('#modalFaqTitle').text('Tambah FAQ');
                $('#faq_id').val('');
                $('#faq_pertanyaan').val('');
                $('#faq_jawaban').val('');
                $('#faq_urutan').val({{ $faq->count() + 1 }});
                modalFaq.show();
            });
            $('.btn-edit-faq').on('click', function () {
                $('#modalFaqTitle').text('Ubah FAQ');
                $('#faq_id').val($(this).data('id'));
                $('#faq_pertanyaan').val($(this).data('pertanyaan'));
                $('#faq_jawaban').val($(this).data('jawaban'));
                $('#faq_urutan').val($(this).data('urutan'));
                modalFaq.show();
            });

            /* Hapus item pada tab */
            $('.btn-del-item').on('click', function () {
                const url = $(this).data('url');
                if (confirm('Yakin ingin menghapus data ini?')) {
                    $.get(url, function () {
                        window.location.reload();
                    });
                }
            });
        });
    </script>
@endpush