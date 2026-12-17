@extends('layout.app', ['active' => $active])
@section('title', ($pageTitle ?? 'CMS'))

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#"><i class="bi-house"></i></a></li>
        <li class="breadcrumb-item"><a href="#">Program</a></li>
        <li class="breadcrumb-item"><a href="/admin/program/sponsor">Sponsor Program</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $mode }}</li>
    </ol>
@endsection

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Form {{ $mode }} Sponsor Program</h5>
        <a href="/admin/program/sponsor" class="btn btn-outline-secondary"><i class="bi-arrow-left"></i> Kembali</a>
    </div>
    <hr/>

    <div class="row">
        <div class="col-md-8">
            <form method="post" action="/admin/program/sponsor/add" enctype="multipart/form-data">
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
                    <label class="col-sm-3 col-form-label">Tampil di Program <span class="text-danger">*</span></label>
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
                    <label class="col-sm-3 col-form-label">Nama Sponsor <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" required name="name" value="{{ old('name', @$detail->name) }}" placeholder="eg. Bank Syariah Indonesia"/>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Badge</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="badge" value="{{ old('badge', @$detail->badge) }}" placeholder="eg. MITRA SYARIAH"/>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Keterangan Singkat</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="sub" value="{{ old('sub', @$detail->sub) }}" placeholder="eg. Dukungan Perbankan Syariah"/>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Logo Sponsor</label>
                    <div class="col-sm-9">
                        @if(@$detail->logo_url && file_exists(public_path($detail->logo_url)))
                            <div class="mb-2 p-2 border rounded bg-light d-inline-block">
                                <img src="{{ asset($detail->logo_url) }}" alt="" style="max-height:56px;max-width:180px;object-fit:contain;">
                            </div>
                        @endif
                        <input type="file" class="form-control" name="logo" accept="image/png,image/jpeg,image/webp,image/svg+xml"/>
                        <small class="text-muted">Format PNG, JPG, WEBP, atau SVG (maks 2 MB).</small>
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
                <button type="submit" class="btn btn-success"><i class="bi-save"></i> Simpan Sponsor</button>
                <a href="/admin/program/sponsor" class="btn btn-outline-secondary ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
