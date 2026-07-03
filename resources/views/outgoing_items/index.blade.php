@extends('layouts.app')

@section('title', 'Barang Keluar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title mb-0">Barang Keluar</h3>
    <a href="{{ route('outgoing.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus me-1"></i> Catat Barang Keluar
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0" id="outgoing-table">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Event</th>
                    <th>Tujuan</th>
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
    $('#outgoing-table').DataTable({
        ajax: '{!! route('outgoing.index') !!}',
        columns: [
            { data: 'id' },
            { data: 'tanggal_keluar' },
            { data: null, render: function(data){
                return data.item ? data.item.nama_barang : '(Barang dihapus)';
            }},
            { data: null, render: function(data){
                return `<span class="badge bg-danger">${data.jumlah} Unit</span>`;
            }},
            { data: 'event' },
            { data: 'tujuan' },
            { data: 'keterangan' },
            { data: null, render: function(data){
                return `
                    <a href="/outgoing/${data.id}" class="btn btn-sm btn-info me-1"><i class="fa-solid fa-eye"></i></a>
                    <a href="/outgoing/${data.id}/edit" class="btn btn-sm btn-warning me-1"><i class="fa-solid fa-pen"></i></a>
                    <form method="POST" action="/outgoing/${data.id}" style="display:inline">` +
                    `@csrf` + `@method('DELETE')` +
                    `<button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus? Stok akan bertambah.')"><i class="fa-solid fa-trash"></i></button></form>`;
            }}
        ],
        processing: true,
        serverSide: false,
        paging: true,
        pageLength: 10,
        searching: true,
        ordering: true,
        language: {
            "emptyTable": "Tidak ada data barang keluar",
            "info": "Menampilkan _START_ ke _END_ dari _TOTAL_ transaksi",
            "infoEmpty": "Tidak ada data",
            "search": "Cari:"
        }
    });
});
</script>
@endpush
