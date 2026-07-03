<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // If AJAX request, return JSON for DataTables
        if ($request->ajax()) {
            return response()->json([
                'data' => Item::orderBy('id', 'desc')->get(),
            ]);
        }

        return view('items.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Category::orderBy('nama')->pluck('nama');
        
        $kondisis = ['Baik', 'Perlu Perbaikan', 'Rusak'];
        
        return view('items.create', compact('kategoris', 'kondisis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_barang' => 'required|string|max:255|unique:barang,kode_barang',
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|exists:kategori,nama',
            'merk' => 'required|string|max:255',
            'jumlah_stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:Baik,Perlu Perbaikan,Rusak',
            'lokasi' => 'nullable|string|max:255',
        ]);

        Item::create($data);

        return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        $kategoris = Category::orderBy('nama')->pluck('nama');
        
        $kondisis = ['Baik', 'Perlu Perbaikan', 'Rusak'];
        
        return view('items.edit', compact('item', 'kategoris', 'kondisis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'kode_barang' => 'required|string|max:255|unique:barang,kode_barang,' . $item->id,
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|exists:kategori,nama',
            'merk' => 'required|string|max:255',
            'jumlah_stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:Baik,Perlu Perbaikan,Rusak',
            'lokasi' => 'nullable|string|max:255',
        ]);

        $item->update($data);

        return redirect()->route('items.index')->with('success', 'Barang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus.');
    }
}
