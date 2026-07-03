@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title mb-0">Data Karyawan</h3>
    <a href="{{ route('employees.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus me-1"></i> Tambah Karyawan
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0" id="employees-table">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Nomor HP</th>
                    <th>Tanggal Masuk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(function(){
    $('#employees-table').DataTable({
        ajax: '{!! route('employees.index') !!}',
        columns: [
            {
                data: null,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                },
                orderable: false,
                searchable: false
            },
            { data: 'nama' },
            { data: 'jabatan' },
            { data: 'nomor_hp' },
            { data: 'tanggal_masuk' },
            { data: null, render: function(data){
                return `
                    <a href="/employees/${data.id}" class="btn btn-sm btn-info me-1"><i class="fa-solid fa-eye"></i></a>
                    <a href="/employees/${data.id}/edit" class="btn btn-sm btn-warning me-1"><i class="fa-solid fa-pen"></i></a>
                    <form method="POST" action="/employees/${data.id}" style="display:inline">` +
                    `@csrf` + `@method('DELETE')` +
                    `<button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus karyawan ini?')"><i class="fa-solid fa-trash"></i></button></form>`;
            }}
        ],
        processing: true,
        serverSide: false,
        paging: true,
        pageLength: 10,
        searching: true,
        ordering: true,
        language: {
            "emptyTable": "Tidak ada data karyawan",
            "info": "Menampilkan _START_ ke _END_ dari _TOTAL_ karyawan",
            "infoEmpty": "Tidak ada data",
            "search": "Cari:"
        }
    });
});
</script>
@endpush
