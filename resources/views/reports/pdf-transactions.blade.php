<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1f2937;
        }
        .header {
            margin-bottom: 16px;
        }
        .title {
            font-size: 20px;
            font-weight: 700;
            margin: 0;
            color: #0b2a3b;
        }
        .meta {
            margin-top: 4px;
            color: #4b5563;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #f3f4f6;
            font-weight: 700;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 12px;
            color: #6b7280;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">{{ $title }}</h1>
        <div class="meta">Tanggal cetak: {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 14%;">{{ $dateLabel }}</th>
                <th style="width: 17%;">Kode Barang</th>
                <th style="width: 24%;">Nama Barang</th>
                <th style="width: 10%;">Jumlah</th>
                <th style="width: 15%;">Supplier/Event</th>
                <th style="width: 12%;">Tujuan</th>
                <th style="width: 8%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td>
                        {{ $type === 'incoming'
                            ? \Illuminate\Support\Carbon::parse($row->tanggal_masuk)->format('d/m/Y')
                            : \Illuminate\Support\Carbon::parse($row->tanggal_keluar)->format('d/m/Y') }}
                    </td>
                    <td>{{ $row->item?->kode_barang ?? '-' }}</td>
                    <td>{{ $row->item?->nama_barang ?? '(Barang dihapus)' }}</td>
                    <td class="text-right">{{ $row->jumlah }}</td>
                    <td>{{ $type === 'incoming' ? ($row->supplier ?? '-') : ($row->event ?? '-') }}</td>
                    <td>{{ $type === 'incoming' ? '-' : ($row->tujuan ?? '-') }}</td>
                    <td>{{ $row->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total transaksi: {{ $rows->count() }}
    </div>
</body>
</html>
