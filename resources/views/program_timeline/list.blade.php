@extends('layout.app', ['active' => $active])
@section('title', ($pageTitle ?? 'CMS'))

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#"><i class="bi-house"></i></a></li>
        <li class="breadcrumb-item"><a href="#">Program</a></li>
        <li class="breadcrumb-item active" aria-current="page">Timeline Dampak</li>
    </ol>
@endsection

@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="mb-0">Timeline Dampak Program</h5>
            <small class="text-muted">Dikelompokkan per program agar mudah dikelola dan diurutkan.</small>
        </div>
        <a href="/admin/program/timeline/add" class="btn btn-sm btn-primary">
            <i class="bi-plus-square"></i> Tambah Timeline
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
    @endif

    @foreach($programs as $slug => $label)
        @php
            $items = $groupedTimelines->get($slug, collect());
            $collapseId = 'tlCollapse_' . $slug;
            $isOpen = $programSlug === '' || $programSlug === $slug;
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
                        {{ $items->count() }} item
                    </span>
                </div>

                <a href="/admin/program/timeline/add?program={{ urlencode($slug) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi-plus-circle"></i> Tambah di {{ $label }}
                </a>
            </div>

            <div id="{{ $collapseId }}" class="collapse {{ $isOpen ? 'show' : '' }}">
                <div class="card-body p-0">
                    @if($items->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="7%" class="ps-3">Urutan</th>
                                        <th width="18%">Angka &amp; Unit</th>
                                        <th>Judul &amp; Deskripsi</th>
                                        <th width="13%">Foto</th>
                                        <th width="9%">Status</th>
                                        <th width="11%" class="text-end pe-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $row)
                                        <tr data-row-id="{{ $row->id }}">
                                            <td class="ps-3 fw-semibold text-muted">{{ $row->urutan }}</td>
                                            <td>
                                                <div class="fw-bold">{{ $row->metric }}</div>
                                                <small class="text-muted">{{ $row->unit }}</small>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $row->title }}</div>
                                                <div class="text-muted small">{{ $row->desc }}</div>
                                            </td>
                                            <td>
                                                @if($row->photo_url && file_exists(public_path($row->photo_url)))
                                                    <img src="{{ asset($row->photo_url) }}" alt="" style="width:56px;height:40px;object-fit:cover;border-radius:6px;">
                                                @else
                                                    <span class="text-muted small">Otomatis galeri</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($row->status === 'A')
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-secondary">Nonaktif</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-3 text-nowrap">
                                                <a href="/admin/program/timeline/{{ $row->id }}/edit" class="btn btn-sm btn-primary" title="Ubah">
                                                    <i class="bi-pencil-square"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger btn-del" data-id="{{ $row->id }}" title="Hapus">
                                                    <i class="bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted small">
                            Belum ada timeline dampak untuk Program {{ $label }}.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $(document).on('click', '.btn-del', function () {
                var btn = $(this);
                var id = btn.data('id');
                swal({
                    title: "Peringatan!",
                    text: "Item timeline yang dihapus akan hilang dari halaman program. Anda yakin?",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                }).then(function (willDelete) {
                    if (willDelete) {
                        $.get('/admin/program/timeline/' + id + '/delete', function () {
                            btn.closest('tr').fadeOut(200, function () {
                                $(this).remove();
                            });
                            swal('Berhasil!', 'Data telah dihapus!', 'success');
                        });
                    }
                });
            });
        });
    </script>
@endpush
