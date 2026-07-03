@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
<h3 class="mb-4"> Detail Barang Lighting</h3>

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Kode Barang:</strong></p>
                <p class="text-primary fs-5 fw-bold">{{ $item->kode_barang }}</p>

                <p class="mt-3"><strong>Nama Barang:</strong></p>
                <p class="fs-5">{{ $item->nama_barang }}</p>

                <p class="mt-3"><strong>Kategori:</strong></p>
                <p class="badge bg-info p-2">{{ $item->kategori }}</p>

                <p class="mt-3"><strong>Merk:</strong></p>
                <p>{{ $item->merk }}</p>

                <p class="mt-3"><strong>Jumlah Stok:</strong></p>
                <p class="fs-5 fw-bold text-success">
                    {{ $item->jumlah_stok }} Unit
                </p>
            </div>
            <div class="col-md-6">
                <p><strong>Kondisi:</strong></p>
                <p>
                    @if($item->kondisi === 'Baik')
                        <span class="badge bg-success fs-6"> Baik</span>
                    @elseif($item->kondisi === 'Perlu Perbaikan')
                        <span class="badge bg-warning fs-6"> Perlu Perbaikan</span>
                    @else
                        <span class="badge bg-danger fs-6"> Rusak</span>
                    @endif
                </p>

                <p class="mt-3"><strong>Lokasi:</strong></p>
                <p>{{ $item->lokasi ?? '(Belum ditentukan)' }}</p>

                <p class="mt-3"><strong>Dibuat pada:</strong></p>
                <p class="text-muted">{{ $item->created_at?->format('d F Y H:i') }}</p>

                <p class="mt-3"><strong>Diperbarui pada:</strong></p>
                <p class="text-muted">{{ $item->updated_at?->format('d F Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('items.edit', $item) }}" class="btn btn-warning"> Edit</a>
    <a href="{{ route('items.index') }}" class="btn btn-secondary"> Kembali</a>
    <form method="POST" action="{{ route('items.destroy', $item) }}" style="display:inline">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger" onclick="return confirm('Yakin hapus barang ini?')"> Hapus</button>
    </form>
</div>

@endsection
