<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Employee;
use App\Models\IncomingItem;
use App\Models\Item;
use App\Models\OutgoingItem;

class ReportController extends Controller
{
    public function index()
    {
        $summary = [
            'total_karyawan' => Employee::count(),
            'total_item' => Item::count(),
            'total_stok' => (int) Item::sum('jumlah_stok'),
            'barang_stok_minim' => Item::where('jumlah_stok', '<=', 3)->count(),
        ];

        $recentIncoming = IncomingItem::with('item')
            ->latest('tanggal_masuk')
            ->take(5)
            ->get();

        $recentOutgoing = OutgoingItem::with('item')
            ->latest('tanggal_keluar')
            ->take(5)
            ->get();

        $lowStockItems = Item::where('jumlah_stok', '<=', 3)
            ->orderBy('jumlah_stok')
            ->get();

        return view('reports.index', compact('summary', 'recentIncoming', 'recentOutgoing', 'lowStockItems'));
    }

    public function incomingPdf()
    {
        $rows = IncomingItem::with('item')
            ->latest('tanggal_masuk')
            ->get();

        $pdf = Pdf::loadView('reports.pdf-transactions', [
            'title' => 'Laporan Barang Masuk',
            'dateLabel' => 'Tanggal Masuk',
            'rows' => $rows,
            'type' => 'incoming',
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-barang-masuk-' . now()->format('Ymd-His') . '.pdf');
    }

    public function outgoingPdf()
    {
        $rows = OutgoingItem::with('item')
            ->latest('tanggal_keluar')
            ->get();

        $pdf = Pdf::loadView('reports.pdf-transactions', [
            'title' => 'Laporan Barang Keluar',
            'dateLabel' => 'Tanggal Keluar',
            'rows' => $rows,
            'type' => 'outgoing',
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-barang-keluar-' . now()->format('Ymd-His') . '.pdf');
    }
}
