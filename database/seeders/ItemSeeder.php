<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run()
    {
        Item::create([
            'kode_barang' => 'MH-BEAM-001',
            'nama_barang' => 'Moving Head Beam 330W',
            'kategori' => 'Moving Head Beam',
            'merk' => 'Chauvet',
            'jumlah_stok' => 5,
            'kondisi' => 'Baik',
            'lokasi' => 'Gudang A - Rak 1',
        ]);

        Item::create([
            'kode_barang' => 'MH-WASH-001',
            'nama_barang' => 'Moving Head Wash LED 150W',
            'kategori' => 'Moving Head Wash',
            'merk' => 'Martin',
            'jumlah_stok' => 8,
            'kondisi' => 'Baik',
            'lokasi' => 'Gudang A - Rak 2',
        ]);

        Item::create([
            'kode_barang' => 'LED-PAR-001',
            'nama_barang' => 'LED PAR 64 RGBW',
            'kategori' => 'LED PAR',
            'merk' => 'ADJ',
            'jumlah_stok' => 12,
            'kondisi' => 'Baik',
            'lokasi' => 'Gudang A - Rak 3',
        ]);

        Item::create([
            'kode_barang' => 'LED-BAR-001',
            'nama_barang' => 'LED Bar 48 RGB',
            'kategori' => 'LED BAR',
            'merk' => 'Elation',
            'jumlah_stok' => 10,
            'kondisi' => 'Baik',
            'lokasi' => 'Gudang B - Rak 1',
        ]);

        Item::create([
            'kode_barang' => 'SPOT-001',
            'nama_barang' => 'Follow Spot 1200W',
            'kategori' => 'Follow Spot',
            'merk' => 'Robert Juliat',
            'jumlah_stok' => 3,
            'kondisi' => 'Baik',
            'lokasi' => 'Gudang B - Rak 2',
        ]);

        Item::create([
            'kode_barang' => 'SMOKE-001',
            'nama_barang' => 'Smoke Machine 3000W',
            'kategori' => 'Smoke Machine',
            'merk' => 'Chauvet',
            'jumlah_stok' => 2,
            'kondisi' => 'Perlu Perbaikan',
            'lokasi' => 'Gudang B - Rak 3',
        ]);

        Item::create([
            'kode_barang' => 'HAZER-001',
            'nama_barang' => 'Hazer Compact',
            'kategori' => 'Hazer',
            'merk' => 'Martin',
            'jumlah_stok' => 1,
            'kondisi' => 'Rusak',
            'lokasi' => 'Gudang C - Rak 1',
        ]);

        Item::create([
            'kode_barang' => 'CONSOLE-001',
            'nama_barang' => 'Lighting Console 2048 Channel',
            'kategori' => 'Console',
            'merk' => 'ETC',
            'jumlah_stok' => 1,
            'kondisi' => 'Baik',
            'lokasi' => 'Gudang C - Rak 2',
        ]);

        Item::create([
            'kode_barang' => 'RIGGING-001',
            'nama_barang' => 'Truss Aluminum 400cm',
            'kategori' => 'Rigging',
            'merk' => 'Duratruss',
            'jumlah_stok' => 15,
            'kondisi' => 'Baik',
            'lokasi' => 'Gudang C - Rak 3',
        ]);

        Item::create([
            'kode_barang' => 'POWER-001',
            'nama_barang' => 'Power Distribution Box 63A',
            'kategori' => 'Power Distribution',
            'merk' => 'Messe',
            'jumlah_stok' => 4,
            'kondisi' => 'Baik',
            'lokasi' => 'Gudang D - Rak 1',
        ]);
    }
}
