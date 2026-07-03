@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title mb-0">Production Dashboard</h3>
    <span class="text-muted">DSL Inventory Control Panel</span>
</div>

<div class="row g-4">
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card stat-cyan h-100">
            <div class="card-body">
                <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                <div class="stat-label">Crew Aktif</div>
                <div class="stat-value">{{ $stats['crew_aktif'] }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card stat-blue h-100">
            <div class="card-body">
                <div class="stat-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
                <div class="stat-label">Total Equipment</div>
                <div class="stat-value">{{ $stats['total_equipment'] }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card stat-green h-100">
            <div class="card-body">
                <div class="stat-icon"><i class="fa-solid fa-arrow-trend-up"></i></div>
                <div class="stat-label">Barang Masuk</div>
                <div class="stat-value">{{ $stats['barang_masuk'] }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card stat-red h-100">
            <div class="card-body">
                <div class="stat-icon"><i class="fa-solid fa-arrow-trend-down"></i></div>
                <div class="stat-label">Barang Keluar</div>
                <div class="stat-value">{{ $stats['barang_keluar'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div>
            <h5 class="mb-1">Ready for Show Operation</h5>
            <p class="text-muted mb-0">Pantau movement equipment, performa crew, dan status stok dari satu panel terpusat.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('incoming.create') }}" class="btn btn-success">Input Barang Masuk</a>
            <a href="{{ route('outgoing.create') }}" class="btn btn-danger">Input Barang Keluar</a>
        </div>
    </div>
</div>
@endsection
