@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title mb-0">Laporan Inventaris</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.incoming.pdf') }}" class="btn btn-success">
            Cetak PDF Barang Masuk
        </a>
        <a href="{{ route('reports.outgoing.pdf') }}" class="btn btn-danger">
            Cetak PDF Barang Keluar
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Total Karyawan</div>
                <div class="fs-3 fw-bold">{{ $summary['total_karyawan'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Total Barang</div>
                <div class="fs-3 fw-bold">{{ $summary['total_item'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Total Stok</div>
                <div class="fs-3 fw-bold">{{ $summary['total_stok'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-warning">
            <div class="card-body">
                <div class="text-muted small">Stok Minim (<= 3)</div>
                <div class="fs-3 fw-bold text-warning">{{ $summary['barang_stok_minim'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-light fw-bold">Transaksi Barang Masuk Terbaru</div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentIncoming as $row)
                            <tr>
                                <td>{{ \Illuminate\Support\Carbon::parse($row->tanggal_masuk)->format('d/m/Y') }}</td>
                                <td>{{ $row->item?->nama_barang ?? '(Barang dihapus)' }}</td>
                                <td><span class="badge bg-success">+{{ $row->jumlah }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-light fw-bold">Transaksi Barang Keluar Terbaru</div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOutgoing as $row)
                            <tr>
                                <td>{{ \Illuminate\Support\Carbon::parse($row->tanggal_keluar)->format('d/m/Y') }}</td>
                                <td>{{ $row->item?->nama_barang ?? '(Barang dihapus)' }}</td>
                                <td><span class="badge bg-danger">-{{ $row->jumlah }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header bg-light fw-bold">Daftar Barang Stok Minim</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Lokasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lowStockItems as $item)
                    <tr>
                        <td>{{ $item->kode_barang }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td><span class="badge bg-warning text-dark">{{ $item->jumlah_stok }}</span></td>
                        <td>{{ $item->lokasi ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Tidak ada stok minim</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
