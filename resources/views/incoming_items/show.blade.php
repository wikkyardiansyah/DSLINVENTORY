@extends('layouts.app')

@section('title', 'Detail Barang Masuk')

@section('content')
<h3 class="mb-4"> Detail Barang Masuk</h3>

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Barang:</strong></p>
                <p class="fs-5 fw-bold">{{ $incomingItem->item->nama_barang }}</p>

                <p class="mt-3"><strong>Kode Barang:</strong></p>
                <p class="text-primary">{{ $incomingItem->item->kode_barang }}</p>

                <p class="mt-3"><strong>Tanggal Masuk:</strong></p>
                <p>{{ $incomingItem->tanggal_masuk->format('d F Y') }}</p>

                <p class="mt-3"><strong>Jumlah:</strong></p>
                <p class="fs-5 fw-bold text-success">{{ $incomingItem->jumlah }} Unit</p>
            </div>
            <div class="col-md-6">
                <p><strong>Supplier:</strong></p>
                <p>{{ $incomingItem->supplier ?? '(Tidak ada)' }}</p>

                <p class="mt-3"><strong>Keterangan:</strong></p>
                <p>{{ $incomingItem->keterangan ?? '(Tidak ada)' }}</p>

                <p class="mt-3"><strong>Dibuat pada:</strong></p>
                <p class="text-muted">{{ $incomingItem->created_at?->format('d F Y H:i') }}</p>

                <p class="mt-3"><strong>Stok Barang Sekarang:</strong></p>
                <p class="fs-5 fw-bold text-info">{{ $incomingItem->item->jumlah_stok }} Unit</p>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('incoming.edit', $incomingItem) }}" class="btn btn-warning"> Edit</a>
    <a href="{{ route('incoming.index') }}" class="btn btn-secondary"> Kembali</a>
    <form method="POST" action="{{ route('incoming.destroy', $incomingItem) }}" style="display:inline">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger" onclick="return confirm('Yakin hapus? Stok barang akan berkurang.')"> Hapus</button>
    </form>
</div>

@endsection
