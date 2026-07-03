<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'merk',
        'jumlah_stok',
        'kondisi',
        'lokasi',
    ];

    /**
     * Relasi dengan IncomingItem (Barang Masuk)
     */
    public function incomingItems()
    {
        return $this->hasMany(IncomingItem::class);
    }

    /**
     * Relasi dengan OutgoingItem (Barang Keluar)
     */
    public function outgoingItems()
    {
        return $this->hasMany(OutgoingItem::class);
    }
}
