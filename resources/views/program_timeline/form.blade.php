@extends('layout.app', ['active' => $active])
@section('title', ($pageTitle ?? 'CMS'))

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#"><i class="bi-house"></i></a></li>
        <li class="breadcrumb-item"><a href="#">Program</a></li>
        <li class="breadcrumb-item"><a href="/admin/program/timeline">Timeline Dampak</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $mode }}</li>
    </ol>
@endsection

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Form {{ $mode }} Timeline Dampak</h5>
        <a href="/admin/program/timeline" class="btn btn-outline-secondary"><i class="bi-arrow-left"></i> Kembali</a>
    </div>
    <hr/>

    <div class="row">
        <div class="col-md-8">
            <form method="post" action="/admin/program/timeline/add" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" value="{{ @$detail->id }}"/>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong><i class="bi bi-exclamation-triangle"></i> Data gagal disimpan. Periksa kembali:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Program <span class="text-danger">*</span></label>
                    <div class="col-sm-5">
                        @php $curProg = old('program', $programSlug); @endphp
                        <select name="program" class="form-select" required>
                            @foreach($programs as $slug => $label)
                                <option value="{{ $slug }}" {{ $curProg === $slug ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Angka / Metric <span class="text-danger">*</span></label>
                    <div class="col-sm-5">
                        <input type="text" class="form-control" required name="metric" value="{{ old('metric', @$detail->metric) }}" placeholder="eg. 1.200+ atau NYATA"/>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Label Unit <span class="text-danger">*</span></label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" required name="unit" value="{{ old('unit', @$detail->unit) }}" placeholder="eg. PELAJAR &amp; SANTRI"/>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Judul Dampak <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" required name="title" value="{{ old('title', @$detail->title) }}" placeholder="eg. Beasiswa &amp; Perlengkapan Sekolah"/>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Deskripsi <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <textarea class="form-control" required name="desc" rows="4" placeholder="Penjelasan capaian dampak...">{{ old('desc', @$detail->desc) }}</textarea>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Foto (Opsional)</label>
                    <div class="col-sm-9">
                        @if(@$detail->photo_url && file_exists(public_path($detail->photo_url)))
                            <div class="mb-2">
                                <img src="{{ asset($detail->photo_url) }}" alt="" style="max-height:110px;border-radius:8px;">
                            </div>
                        @endif
                        <input type="file" class="form-control" name="photo" accept="image/png,image/jpeg,image/webp"/>
                        <small class="text-muted">Kosongkan jika ingin memakai foto dokumentasi program secara otomatis.</small>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Urutan</label>
                    <div class="col-sm-3">
                        <input type="number" class="form-control" name="urutan" min="0" value="{{ old('urutan', @$detail->urutan ?? 1) }}"/>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Status</label>
                    <div class="col-sm-4">
                        @php $curStatus = old('status', @$detail->status ?? 'A'); @endphp
                        <select name="status" class="form-select">
                            <option value="A" {{ $curStatus === 'A' ? 'selected' : '' }}>Aktif</option>
                            <option value="N" {{ $curStatus === 'N' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <hr class="mt-4"/>
                <button type="submit" class="btn btn-success"><i class="bi-save"></i> Simpan Timeline</button>
                <a href="/admin/program/timeline" class="btn btn-outline-secondary ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
