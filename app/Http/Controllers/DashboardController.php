<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\IncomingItem;
use App\Models\Item;
use App\Models\OutgoingItem;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'crew_aktif' => Employee::count(),
            'total_equipment' => Item::count(),
            'barang_masuk' => (int) IncomingItem::sum('jumlah'),
            'barang_keluar' => (int) OutgoingItem::sum('jumlah'),
        ];

        return view('dashboard.index', compact('stats'));
    }
}
