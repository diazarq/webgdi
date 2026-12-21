@extends('layout.app', ['active' => $active])
@section('title', ($pageTitle ?? 'CMS'))

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#"><i class="bi-house"></i></a></li>
        <li class="breadcrumb-item"><a href="#">Program</a></li>
        <li class="breadcrumb-item active" aria-current="page">Sub-Program</li>
    </ol>
@endsection

@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="mb-0">Workspace Sub-Program</h5>
            <small class="text-muted">Pilih sub-program untuk mengelola info, galeri foto, testimoni, FAQ, dan statistik dalam satu tempat.</small>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
    @endif

    @foreach($programs as $slug => $label)
        @php
            $items = $grouped->get($slug, collect());
            $collapseId = 'subProgCollapse_' . $slug;
            $isOpen = $filterProgram === '' || $filterProgram === $slug;
        @endphp
        <div class="card mb-3 shadow-sm border-0">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <div class="d-flex align-items-center gap-2">
                    <button type="button"
                            class="btn btn-sm btn-light border"
                            data-bs-toggle="collapse"
                            data-bs-target="#{{ $collapseId }}"
                            aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                            aria-controls="{{ $collapseId }}">
                        <i class="bi-chevron-down"></i>
                    </button>
                    <h6 class="mb-0 fw-bold">Program {{ $label }}</h6>
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                        {{ $items->count() }} sub-program
                    </span>
                </div>
            </div>

            <div id="{{ $collapseId }}" class="collapse {{ $isOpen ? 'show' : '' }}">
                <div class="card-body p-0">
                    @if($items->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="7%" class="ps-3">Cover</th>
                                        <th width="25%">Sub-Program</th>
                                        <th>Ringkasan Konten</th>
                                        <th width="18%" class="text-end pe-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $row)
                                        @php
                                            $fallback = in_array($slug, ['budaya', 'cinta', 'senyum']) ? $slug : 'budaya';
                                            $thumb = ($row->gambar_url && file_exists(public_path($row->gambar_url)))
                                                ? asset($row->gambar_url)
                                                : asset('website/assets/images/custom/' . $fallback . '.png');
                                        @endphp
                                        <tr>
                                            <td class="ps-3">
                                                <img src="{{ $thumb }}" alt="" style="width:52px;height:40px;object-fit:cover;border-radius:6px;">
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $row->judul_kegiatan }}</div>
                                                <div class="small text-muted">/{{ $row->sub_slug }}</div>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-2 small">
                                                    <a href="/admin/program/subprogram/{{ $row->id }}/workspace?tab=galeri" class="badge bg-light text-dark border text-decoration-none">
                                                        <i class="bi-images text-success"></i> Galeri: {{ $row->galeri_count }}
                                                    </a>
                                                    <a href="/admin/program/subprogram/{{ $row->id }}/workspace?tab=testimoni" class="badge bg-light text-dark border text-decoration-none">
                                                        <i class="bi-chat-quote text-primary"></i> Testimoni: {{ $row->testi_count }}
                                                    </a>
                                                    <a href="/admin/program/subprogram/{{ $row->id }}/workspace?tab=lainnya" class="badge bg-light text-dark border text-decoration-none">
                                                        <i class="bi-question-circle text-info"></i> FAQ: {{ $row->faq_count }}
                                                    </a>
                                                    <a href="/admin/program/subprogram/{{ $row->id }}/workspace?tab=lainnya" class="badge bg-light text-dark border text-decoration-none">
                                                        <i class="bi-bar-chart text-warning"></i> Statistik: {{ $row->stat_count }}
                                                    </a>
                                                </div>
                                            </td>
                                            <td class="text-end pe-3 text-nowrap">
                                                <a href="/admin/program/subprogram/{{ $row->id }}/workspace" class="btn btn-sm btn-primary">
                                                    <i class="bi-grid-1x2"></i> Buka Workspace
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted small">
                            Belum ada sub-program untuk Program {{ $label }}.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
