@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')
<h3 class="mb-4"> Edit Karyawan</h3>

<div class="card">
    <div class="card-body">
        <form action="{{ route('employees.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-bold">Nama <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $employee->nama) }}">
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Jabatan <span class="text-danger">*</span></label>
                <input type="text" name="jabatan" class="form-control @error('jabatan') is-invalid @enderror" value="{{ old('jabatan', $employee->jabatan) }}">
                @error('jabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Nomor HP <span class="text-danger">*</span></label>
                <input type="text" name="nomor_hp" class="form-control @error('nomor_hp') is-invalid @enderror" value="{{ old('nomor_hp', $employee->nomor_hp) }}">
                @error('nomor_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $employee->alamat) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Tanggal Masuk <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_masuk" class="form-control @error('tanggal_masuk') is-invalid @enderror" value="{{ old('tanggal_masuk', $employee->tanggal_masuk?->format('Y-m-d')) }}">
                @error('tanggal_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mt-4">
                <button class="btn btn-success me-2"> Perbarui</button>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary"> Batal</a>
            </div>
        </form>
    </div>
</div>

@endsection
