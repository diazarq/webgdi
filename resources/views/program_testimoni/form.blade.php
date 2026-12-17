@extends('layout.app', ['active' => $active])
@section('title', ($pageTitle ?? 'CMS'))

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#"><i class="bi-house"></i></a></li>
        <li class="breadcrumb-item"><a href="#">Program</a></li>
        <li class="breadcrumb-item"><a href="/admin/program/testimoni">Testimoni Penerima Manfaat</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $mode }}</li>
    </ol>
@endsection

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Form {{ $mode }} Testimoni Penerima Manfaat</h5>
        <a href="/admin/program/testimoni" class="btn btn-outline-secondary"><i class="bi-arrow-left"></i> Kembali</a>
    </div>
    <hr/>

    <div class="row">
        <div class="col-md-8">
            <form method="post" action="/admin/program/testimoni/add" enctype="multipart/form-data">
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
                    <label class="col-sm-3 col-form-label">Pilar Program <span class="text-danger">*</span></label>
                    <div class="col-sm-5">
                        @php $curProg = old('program', $programSlug); @endphp
                        <select name="program" id="testiProgramSelect" class="form-select" required>
                            @foreach($programs as $slug => $label)
                                <option value="{{ $slug }}" {{ $curProg === $slug ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Target Tampil (Sub-Program)</label>
                    <div class="col-sm-6">
                        @php $curSub = old('subprogram_slug', @$detail->subprogram_slug); @endphp
                        <select name="subprogram_slug" id="testiSubprogramSelect" class="form-select">
                            <option value="">-- Program Utama (Tanpa Sub-Program) --</option>
                            @foreach($subprogramMap as $pSlug => $subs)
                                @foreach($subs as $subSlug => $subLabel)
                                    <option value="{{ $subSlug }}"
                                            data-program="{{ $pSlug }}"
                                            data-label="{{ $subLabel }}"
                                            {{ $curSub === $subSlug ? 'selected' : '' }}>
                                        [{{ ucfirst($pSlug) }}] {{ $subLabel }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                        <small class="text-muted">Pilih <strong>Program Utama</strong> jika testimoni hanya tampil di halaman umum program, atau pilih sub-program tertentu.</small> 
                    </div>
                </div>

                <div class="mb-3 row" id="testiProgramNameRow">
                    <label class="col-sm-3 col-form-label">Label Program <span class="text-danger">*</span></label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" id="testiProgramName" name="program_name" value="{{ old('program_name', @$detail->program_name) }}" placeholder="eg. Wakaf &amp; Hibah"/>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Nama Penerima Manfaat <span class="text-danger">*</span></label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" required name="name" value="{{ old('name', @$detail->name) }}" placeholder="eg. Ustadz Hendra Kurniawan"/>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Peran / Keterangan</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="role" value="{{ old('role', @$detail->role) }}" placeholder="eg. Pengurus Majelis &amp; Madrasah Binaan Bandung"/>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Kutipan Testimoni <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <textarea class="form-control" required name="quote" rows="4" placeholder="Tulis kisah atau testimoni penerima manfaat...">{{ old('quote', @$detail->quote) }}</textarea>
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
                        <small class="text-muted">Format JPG/PNG/WEBP, maks 3 MB. Kosongkan jika menggunakan foto default.</small>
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
                <button type="submit" class="btn btn-success"><i class="bi-save"></i> Simpan Testimoni</button>
                <a href="/admin/program/testimoni" class="btn btn-outline-secondary ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            function syncSubprogramOptions() {
                var selectedProg = $('#testiProgramSelect').val();
                var $subSelect = $('#testiSubprogramSelect');
                var currentVal = $subSelect.val();
                var stillValid = false;

                $subSelect.find('option').each(function () {
                    var optProg = $(this).data('program');
                    if (!optProg) {
                        $(this).show();
                        return;
                    }
                    if (optProg === selectedProg) {
                        $(this).show();
                        if ($(this).val() === currentVal) {
                            stillValid = true;
                        }
                    } else {
                        $(this).hide();
                    }
                });

                if (currentVal && !stillValid) {
                    $subSelect.val('');
                }
            }

            function toggleProgramNameRow() {
                var subVal = $('#testiSubprogramSelect').val();
                if (subVal) {
                    $('#testiProgramNameRow').show();
                    $('#testiProgramName').prop('required', true);
                } else {
                    $('#testiProgramNameRow').hide();
                    $('#testiProgramName').prop('required', false);
                }
            }

            $('#testiProgramSelect').on('change', function () {
                syncSubprogramOptions();
                toggleProgramNameRow();
            });
            $('#testiSubprogramSelect').on('change', function () {
                var label = $(this).find('option:selected').data('label');
                if (label) {
                    $('#testiProgramName').val(label);
                }
                toggleProgramNameRow();
            });

            syncSubprogramOptions();
            toggleProgramNameRow();
        });
    </script>
@endpush
