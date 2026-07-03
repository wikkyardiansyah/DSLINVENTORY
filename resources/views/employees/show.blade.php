@extends('layouts.app')

@section('title', 'Detail Karyawan')

@section('content')
<h3 class="mb-4"> Detail Karyawan</h3>

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Nama:</strong></p>
                <p class="text-primary fs-5 fw-bold">{{ $employee->nama }}</p>

                <p class="mt-3"><strong>Jabatan:</strong></p>
                <p class="text-info fs-5">{{ $employee->jabatan }}</p>

                <p class="mt-3"><strong>Nomor HP:</strong></p>
                <p>{{ $employee->nomor_hp }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Alamat:</strong></p>
                <p>{{ $employee->alamat ?? '(Tidak ada)' }}</p>

                <p class="mt-3"><strong>Tanggal Masuk:</strong></p>
                <p>{{ $employee->tanggal_masuk?->format('d F Y') ?? '(Tidak ada)' }}</p>

                <p class="mt-3"><strong>Dibuat pada:</strong></p>
                <p class="text-muted">{{ $employee->created_at?->format('d F Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning"> Edit</a>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary"> Kembali</a>
    <form method="POST" action="{{ route('employees.destroy', $employee) }}" style="display:inline">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger" onclick="return confirm('Yakin hapus karyawan ini?')"> Hapus</button>
    </form>
</div>

@endsection
