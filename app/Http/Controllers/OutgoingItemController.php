<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\OutgoingItem;
use Illuminate\Http\Request;

class OutgoingItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $outgoing = OutgoingItem::with('item')->orderBy('id', 'desc')->get();
            return response()->json([
                'data' => $outgoing,
            ]);
        }

        return view('outgoing_items.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $items = Item::orderBy('nama_barang')->get();
        return view('outgoing_items.create', compact('items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:barang,id',
            'tanggal_keluar' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'event' => 'nullable|string|max:255',
            'tujuan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $item = Item::findOrFail($data['item_id']);
        if ($data['jumlah'] > $item->jumlah_stok) {
            return back()
                ->withInput()
                ->withErrors([
                    'jumlah' => 'Jumlah keluar melebihi stok tersedia (' . $item->jumlah_stok . ' unit).',
                ]);
        }

        OutgoingItem::create($data);

        return redirect()->route('outgoing.index')->with('success', 'Barang keluar berhasil dicatat dan stok otomatis berkurang.');
    }

    /**
     * Display the specified resource.
     */
    public function show(OutgoingItem $outgoingItem)
    {
        $outgoingItem->load('item');
        return view('outgoing_items.show', compact('outgoingItem'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OutgoingItem $outgoingItem)
    {
        $items = Item::orderBy('nama_barang')->get();
        return view('outgoing_items.edit', compact('outgoingItem', 'items'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, OutgoingItem $outgoingItem)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:barang,id',
            'tanggal_keluar' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'event' => 'nullable|string|max:255',
            'tujuan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $item = Item::findOrFail($data['item_id']);
        $availableStock = (int) $item->jumlah_stok;

        if ((int) $outgoingItem->item_id === (int) $data['item_id']) {
            // Add current record quantity back for same-item edits.
            $availableStock += (int) $outgoingItem->jumlah;
        }

        if ((int) $data['jumlah'] > $availableStock) {
            return back()
                ->withInput()
                ->withErrors([
                    'jumlah' => 'Jumlah keluar melebihi stok tersedia (' . $availableStock . ' unit).',
                ]);
        }

        $outgoingItem->update($data);

        return redirect()->route('outgoing.index')->with('success', 'Barang keluar berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OutgoingItem $outgoingItem)
    {
        $outgoingItem->delete();
        return redirect()->route('outgoing.index')->with('success', 'Barang keluar berhasil dihapus dan stok otomatis bertambah.');
    }
}
