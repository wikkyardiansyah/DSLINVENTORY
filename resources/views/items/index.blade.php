@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title mb-0">Data Barang</h3>
    <a href="{{ route('items.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus me-1"></i> Tambah Barang
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0" id="items-table">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Merk</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                    <th>Lokasi</th>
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
    $('#items-table').DataTable({
        ajax: '{!! route('items.index') !!}',
        columns: [
            { data: 'id' },
            { data: 'kode_barang' },
            { data: 'nama_barang' },
            { data: 'kategori' },
            { data: 'merk' },
            { data: 'jumlah_stok' },
            { data: null, render: function(data){
                let badges = {
                    'Baik': '<span class="badge bg-success">Baik</span>',
                    'Perlu Perbaikan': '<span class="badge bg-warning">Perlu Perbaikan</span>',
                    'Rusak': '<span class="badge bg-danger">Rusak</span>'
                };
                return badges[data.kondisi] || data.kondisi;
            }},
            { data: 'lokasi' },
            { data: null, render: function(data){
                return `
                    <a href="/items/${data.id}" class="btn btn-sm btn-info me-1"><i class="fa-solid fa-eye"></i></a>
                    <a href="/items/${data.id}/edit" class="btn btn-sm btn-warning me-1"><i class="fa-solid fa-pen"></i></a>
                    <form method="POST" action="/items/${data.id}" style="display:inline">` +
                    `@csrf` + `@method('DELETE')` +
                    `<button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus barang ini?')"><i class="fa-solid fa-trash"></i></button></form>`;
            }}
        ],
        processing: true,
        serverSide: false,
        paging: true,
        pageLength: 10,
        searching: true,
        ordering: true,
        language: {
            "emptyTable": "Tidak ada data barang",
            "info": "Menampilkan _START_ ke _END_ dari _TOTAL_ barang",
            "infoEmpty": "Tidak ada data",
            "search": "Cari:"
        }
    });
});
</script>
@endpush
