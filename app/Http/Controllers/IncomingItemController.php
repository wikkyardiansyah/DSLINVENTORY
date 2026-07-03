<?php

namespace App\Http\Controllers;

use App\Models\IncomingItem;
use App\Models\Item;
use Illuminate\Http\Request;

class IncomingItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $incoming = IncomingItem::with('item')->orderBy('id', 'desc')->get();
            return response()->json([
                'data' => $incoming,
            ]);
        }

        return view('incoming_items.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $items = Item::orderBy('nama_barang')->get();
        return view('incoming_items.create', compact('items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:barang,id',
            'tanggal_masuk' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'supplier' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        IncomingItem::create($data);

        return redirect()->route('incoming.index')->with('success', 'Barang masuk berhasil dicatat dan stok otomatis bertambah.');
    }

    /**
     * Display the specified resource.
     */
    public function show(IncomingItem $incomingItem)
    {
        $incomingItem->load('item');
        return view('incoming_items.show', compact('incomingItem'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(IncomingItem $incomingItem)
    {
        $items = Item::orderBy('nama_barang')->get();
        return view('incoming_items.edit', compact('incomingItem', 'items'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, IncomingItem $incomingItem)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:barang,id',
            'tanggal_masuk' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'supplier' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $incomingItem->update($data);

        return redirect()->route('incoming.index')->with('success', 'Barang masuk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IncomingItem $incomingItem)
    {
        $incomingItem->delete();
        return redirect()->route('incoming.index')->with('success', 'Barang masuk berhasil dihapus dan stok otomatis berkurang.');
    }
}
