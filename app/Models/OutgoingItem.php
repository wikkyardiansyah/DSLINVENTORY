<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutgoingItem extends Model
{
    use HasFactory;

    protected $table = 'barang_keluar';

    protected $fillable = [
        'item_id',
        'tanggal_keluar',
        'jumlah',
        'event',
        'tujuan',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_keluar' => 'date',
    ];

    /**
     * Relasi dengan Item (Barang)
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Boot method untuk handle auto-decrement stok saat membuat dan delete
     */
    protected static function boot()
    {
        parent::boot();

        /**
         * Event created: decrement stok barang saat outgoing item dibuat
         */
        static::created(function ($model) {
            $model->item()->decrement('jumlah_stok', $model->jumlah);
        });

        /**
         * Event deleted: increment stok barang saat outgoing item dihapus
         */
        static::deleted(function ($model) {
            $model->item()->increment('jumlah_stok', $model->jumlah);
        });

        /**
         * Event updating: handle update jumlah (jika jumlah berubah)
         */
        static::updating(function ($model) {
            $originalItemId = (int) $model->getOriginal('item_id');
            $newItemId = (int) $model->item_id;
            $originalJumlah = (int) $model->getOriginal('jumlah');
            $newJumlah = (int) $model->jumlah;

            if ($originalItemId !== $newItemId) {
                Item::whereKey($originalItemId)->increment('jumlah_stok', $originalJumlah);
                Item::whereKey($newItemId)->decrement('jumlah_stok', $newJumlah);
                return;
            }

            $diff = $originalJumlah - $newJumlah;
            if ($diff !== 0) {
                Item::whereKey($newItemId)->increment('jumlah_stok', $diff);
            }
        });
    }
}
