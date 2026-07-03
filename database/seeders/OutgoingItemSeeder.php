<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\OutgoingItem;
use Illuminate\Database\Seeder;

class OutgoingItemSeeder extends Seeder
{
    public function run()
    {
        $beamId = Item::where('kode_barang', 'MH-BEAM-001')->value('id');
        $parId = Item::where('kode_barang', 'LED-PAR-001')->value('id');
        $barId = Item::where('kode_barang', 'LED-BAR-001')->value('id');

        OutgoingItem::create([
            'item_id' => $beamId,
            'tanggal_keluar' => now()->subDays(4)->toDateString(),
            'jumlah' => 1,
            'event' => 'Konser Kampus',
            'tujuan' => 'Jakarta Selatan',
            'keterangan' => 'Dipinjam untuk produksi event',
        ]);

        OutgoingItem::create([
            'item_id' => $parId,
            'tanggal_keluar' => now()->subDays(2)->toDateString(),
            'jumlah' => 2,
            'event' => 'Corporate Gathering',
            'tujuan' => 'Bekasi',
            'keterangan' => null,
        ]);

        OutgoingItem::create([
            'item_id' => $barId,
            'tanggal_keluar' => now()->subDay()->toDateString(),
            'jumlah' => 1,
            'event' => 'Wedding Show',
            'tujuan' => 'Depok',
            'keterangan' => 'Pengiriman paket lighting mini',
        ]);
    }
}
