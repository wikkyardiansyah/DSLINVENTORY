<?php

namespace Database\Seeders;

use App\Models\IncomingItem;
use App\Models\Item;
use Illuminate\Database\Seeder;

class IncomingItemSeeder extends Seeder
{
    public function run()
    {
        $beamId = Item::where('kode_barang', 'MH-BEAM-001')->value('id');
        $washId = Item::where('kode_barang', 'MH-WASH-001')->value('id');
        $parId = Item::where('kode_barang', 'LED-PAR-001')->value('id');
        $barId = Item::where('kode_barang', 'LED-BAR-001')->value('id');

        IncomingItem::create([
            'item_id' => $beamId,
            'tanggal_masuk' => now()->subDays(10)->toDateString(),
            'jumlah' => 2,
            'supplier' => 'PT. Cahaya Terang',
            'keterangan' => 'Pembelian regular',
        ]);

        IncomingItem::create([
            'item_id' => $washId,
            'tanggal_masuk' => now()->subDays(5)->toDateString(),
            'jumlah' => 3,
            'supplier' => 'CV. Lighting Solution',
            'keterangan' => 'Dari supplier utama',
        ]);

        IncomingItem::create([
            'item_id' => $parId,
            'tanggal_masuk' => now()->subDays(2)->toDateString(),
            'jumlah' => 5,
            'supplier' => 'PT. Multi Cahaya',
            'keterangan' => null,
        ]);

        IncomingItem::create([
            'item_id' => $barId,
            'tanggal_masuk' => now()->subDay()->toDateString(),
            'jumlah' => 4,
            'supplier' => 'CV. Lighting Solution',
            'keterangan' => 'Order khusus event',
        ]);
    }
}
