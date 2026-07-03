@extends('layouts.app')

@section('title', 'Detail Barang Keluar')

@section('content')
<h3 class="page-title mb-4">Detail Barang Keluar</h3>

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Barang:</strong></p>
                <p class="fs-5 fw-bold">{{ $outgoingItem->item->nama_barang }}</p>

                <p class="mt-3"><strong>Kode Barang:</strong></p>
                <p class="text-primary">{{ $outgoingItem->item->kode_barang }}</p>

                <p class="mt-3"><strong>Tanggal Keluar:</strong></p>
                <p>{{ $outgoingItem->tanggal_keluar->format('d F Y') }}</p>

                <p class="mt-3"><strong>Jumlah:</strong></p>
                <p class="fs-5 fw-bold text-danger">{{ $outgoingItem->jumlah }} Unit</p>
            </div>
            <div class="col-md-6">
                <p><strong>Event:</strong></p>
                <p>{{ $outgoingItem->event ?? '(Tidak ada)' }}</p>

                <p class="mt-3"><strong>Tujuan:</strong></p>
                <p>{{ $outgoingItem->tujuan ?? '(Tidak ada)' }}</p>

                <p class="mt-3"><strong>Keterangan:</strong></p>
                <p>{{ $outgoingItem->keterangan ?? '(Tidak ada)' }}</p>

                <p class="mt-3"><strong>Dibuat pada:</strong></p>
                <p class="text-muted">{{ $outgoingItem->created_at?->format('d F Y H:i') }}</p>

                <p class="mt-3"><strong>Stok Barang Sekarang:</strong></p>
                <p class="fs-5 fw-bold text-info">{{ $outgoingItem->item->jumlah_stok }} Unit</p>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('outgoing.edit', $outgoingItem) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('outgoing.index') }}" class="btn btn-secondary">Kembali</a>
    <form method="POST" action="{{ route('outgoing.destroy', $outgoingItem) }}" style="display:inline">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger" onclick="return confirm('Yakin hapus? Stok barang akan bertambah.')">Hapus</button>
    </form>
</div>

@endsection
