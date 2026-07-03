@extends('layouts.app')

@section('title', 'Edit Barang Keluar')

@section('content')
<h3 class="page-title mb-4">Edit Barang Keluar</h3>

<div class="card">
    <div class="card-body">
        <form action="{{ route('outgoing.update', $outgoingItem) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Barang <span class="text-danger">*</span></label>
                        <select name="item_id" class="form-select @error('item_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" {{ old('item_id', $outgoingItem->item_id) == $item->id ? 'selected' : '' }}>
                                    {{ $item->kode_barang }} - {{ $item->nama_barang }} (Stok: {{ $item->jumlah_stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('item_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal Keluar <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_keluar" class="form-control @error('tanggal_keluar') is-invalid @enderror" value="{{ old('tanggal_keluar', $outgoingItem->tanggal_keluar?->toDateString()) }}" required>
                        @error('tanggal_keluar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" min="1" value="{{ old('jumlah', $outgoingItem->jumlah) }}" required>
                        @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Event</label>
                        <input type="text" name="event" class="form-control" value="{{ old('event', $outgoingItem->event) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tujuan</label>
                        <input type="text" name="tujuan" class="form-control" value="{{ old('tujuan', $outgoingItem->tujuan) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="4">{{ old('keterangan', $outgoingItem->keterangan) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button class="btn btn-success me-2">Perbarui</button>
                <a href="{{ route('outgoing.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>

@endsection
