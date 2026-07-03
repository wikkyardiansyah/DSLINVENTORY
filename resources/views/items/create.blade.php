@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<h3 class="mb-4"> Tambah Barang Lighting</h3>

<div class="card">
    <div class="card-body">
        <form action="{{ route('items.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kode Barang <span class="text-danger">*</span></label>
                        <input type="text" name="kode_barang" class="form-control @error('kode_barang') is-invalid @enderror" placeholder="Contoh: MH-BEAM-001" value="{{ old('kode_barang') }}">
                        @error('kode_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror" placeholder="Nama lengkap barang" value="{{ old('nama_barang') }}">
                        @error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $cat)
                                <option value="{{ $cat }}" {{ old('kategori') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Kelola kategori di menu Kategori Barang.</small>
                        @error('kategori')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Merk <span class="text-danger">*</span></label>
                        <input type="text" name="merk" class="form-control @error('merk') is-invalid @enderror" placeholder="Contoh: Chauvet, Martin, ADJ" value="{{ old('merk') }}">
                        @error('merk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah Stok <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_stok" class="form-control @error('jumlah_stok') is-invalid @enderror" placeholder="0" min="0" value="{{ old('jumlah_stok', 0) }}">
                        @error('jumlah_stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Kondisi <span class="text-danger">*</span></label>
                        <select name="kondisi" class="form-select @error('kondisi') is-invalid @enderror">
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="Baik" {{ old('kondisi') == 'Baik' ? 'selected' : '' }}> Baik</option>
                            <option value="Perlu Perbaikan" {{ old('kondisi') == 'Perlu Perbaikan' ? 'selected' : '' }}> Perlu Perbaikan</option>
                            <option value="Rusak" {{ old('kondisi') == 'Rusak' ? 'selected' : '' }}> Rusak</option>
                        </select>
                        @error('kondisi')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Gudang A, Rak 3" value="{{ old('lokasi') }}">
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button class="btn btn-success me-2"> Simpan</button>
                <a href="{{ route('items.index') }}" class="btn btn-secondary"> Batal</a>
            </div>
        </form>
    </div>
</div>

@endsection
