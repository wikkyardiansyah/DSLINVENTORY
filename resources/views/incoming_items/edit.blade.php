@extends('layouts.app')

@section('title', 'Edit Barang Masuk')

@section('content')
<h3 class="mb-4"> Edit Barang Masuk</h3>

<div class="card">
    <div class="card-body">
        <form action="{{ route('incoming.update', $incomingItem) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Barang <span class="text-danger">*</span></label>
                        <select name="item_id" class="form-select @error('item_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" {{ old('item_id', $incomingItem->item_id) == $item->id ? 'selected' : '' }}>
                                    {{ $item->kode_barang }} - {{ $item->nama_barang }}
                                </option>
                            @endforeach
                        </select>
                        @error('item_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal Masuk <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_masuk" class="form-control @error('tanggal_masuk') is-invalid @enderror" value="{{ old('tanggal_masuk', $incomingItem->tanggal_masuk?->toDateString()) }}" required>
                        @error('tanggal_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" min="1" value="{{ old('jumlah', $incomingItem->jumlah) }}" required>
                        @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Supplier</label>
                        <input type="text" name="supplier" class="form-control" value="{{ old('supplier', $incomingItem->supplier) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="5">{{ old('keterangan', $incomingItem->keterangan) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button class="btn btn-success me-2"> Perbarui</button>
                <a href="{{ route('incoming.index') }}" class="btn btn-secondary"> Batal</a>
            </div>
        </form>
    </div>
</div>

@endsection
