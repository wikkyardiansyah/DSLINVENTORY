@extends('layouts.app')

@section('title', 'Barang Masuk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title mb-0">Barang Masuk</h3>
    <a href="{{ route('incoming.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus me-1"></i> Catat Barang Masuk
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0" id="incoming-table">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Supplier</th>
                    <th>Keterangan</th>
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
    $('#incoming-table').DataTable({
        ajax: '{!! route('incoming.index') !!}',
        columns: [
            { data: 'id' },
            { data: 'tanggal_masuk' },
            { data: null, render: function(data){
                return data.item ? data.item.nama_barang : '(Barang dihapus)';
            }},
            { data: null, render: function(data){
                return `<span class="badge bg-success">${data.jumlah} Unit</span>`;
            }},
            { data: 'supplier' },
            { data: 'keterangan' },
            { data: null, render: function(data){
                return `
                    <a href="/incoming/${data.id}" class="btn btn-sm btn-info me-1"><i class="fa-solid fa-eye"></i></a>
                    <a href="/incoming/${data.id}/edit" class="btn btn-sm btn-warning me-1"><i class="fa-solid fa-pen"></i></a>
                    <form method="POST" action="/incoming/${data.id}" style="display:inline">` +
                    `@csrf` + `@method('DELETE')` +
                    `<button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus? Stok akan berkurang.')"><i class="fa-solid fa-trash"></i></button></form>`;
            }}
        ],
        processing: true,
        serverSide: false,
        paging: true,
        pageLength: 10,
        searching: true,
        ordering: true,
        language: {
            "emptyTable": "Tidak ada data barang masuk",
            "info": "Menampilkan _START_ ke _END_ dari _TOTAL_ transaksi",
            "infoEmpty": "Tidak ada data",
            "search": "Cari:"
        }
    });
});
</script>
@endpush
