@extends('layout.app', ['active' => $active])
@section('title', ($pageTitle ?? 'CMS'))

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#"><i class="bi-house"></i></a></li>
        <li class="breadcrumb-item"><a href="#">Program</a></li>
        <li class="breadcrumb-item active" aria-current="page">Sponsor Program</li>
    </ol>
@endsection

@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h5 class="mb-0">Sponsor Program</h5>
        <div class="d-flex align-items-center gap-2">
            <select id="filterProgram" class="form-select form-select-sm" style="width: 180px;">
                <option value="">Semua Filter</option>
                @foreach($programs as $slug => $label)
                    <option value="{{ $slug }}" {{ $programSlug === $slug ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <a href="/admin/program/sponsor/add" class="btn btn-sm btn-primary">
                <i class="bi-plus-square"></i> Tambah Sponsor
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table id="datatable" class="table" style="width:100%">
            <thead>
                <tr>
                    <th width="5%">No.</th>
                    <th width="14%">Logo</th>
                    <th>Nama Sponsor</th>
                    <th width="16%">Badge</th>
                    <th width="14%">Program</th>
                    <th width="8%">Urutan</th>
                    <th width="8%">Status</th>
                    <th width="10%">&nbsp;</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function(){
            var table = $('#datatable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '/admin/program/sponsor/table',
                    data: function (d) {
                        d.program = $('#filterProgram').val();
                    }
                },
                order: [[5, 'asc']],
                columns: [
                    { data: 'DT_RowIndex', name: 'id', orderable: false, searchable: false },
                    { data: 'logo', name: 'logo_url', orderable: false, searchable: false },
                    {
                        data: 'name',
                        name: 'name',
                        render: function (data, type, row) {
                            var sub = row.sub ? '<div class="text-muted small">' + $('<div>').text(row.sub).html() + '</div>' : '';
                            return '<strong>' + $('<div>').text(data).html() + '</strong>' + sub;
                        }
                    },
                    { data: 'badge', name: 'badge' },
                    { data: 'program_label', name: 'program' },
                    { data: 'urutan', name: 'urutan' },
                    { data: 'status_badge', name: 'status', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
                columnDefs: [{ className: 'align-middle', targets: '_all' }]
            });

            $('#filterProgram').on('change', function () {
                table.ajax.reload();
            });

            $(document).on('click', '.btn-del', function(){
                const id = $(this).data('id');
                swal({
                    title: "Peringatan!",
                    text: "Sponsor yang dihapus akan hilang dari halaman program. Anda yakin?",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        $.get('/admin/program/sponsor/' + id + '/delete', function(){
                            table.ajax.reload(null, false);
                            swal('Berhasil!', 'Data telah dihapus!', 'success');
                        });
                    }
                });
            });
        });
    </script>
@endpush
