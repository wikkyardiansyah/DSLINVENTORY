<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomingItem extends Model
{
    use HasFactory;

    protected $table = 'barang_masuk';

    protected $fillable = [
        'item_id',
        'tanggal_masuk',
        'jumlah',
        'supplier',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
    ];

    /**
     * Relasi dengan Item (Barang)
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Boot method untuk handle auto-increment stok saat membuat dan delete
     */
    protected static function boot()
    {
        parent::boot();

        /**
         * Event created: increment stok barang saat incoming item dibuat
         */
        static::created(function ($model) {
            $model->item()->increment('jumlah_stok', $model->jumlah);
        });

        /**
         * Event deleted: decrement stok barang saat incoming item dihapus
         */
        static::deleted(function ($model) {
            $model->item()->decrement('jumlah_stok', $model->jumlah);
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
                Item::whereKey($originalItemId)->decrement('jumlah_stok', $originalJumlah);
                Item::whereKey($newItemId)->increment('jumlah_stok', $newJumlah);
                return;
            }

            $diff = $newJumlah - $originalJumlah;
            if ($diff !== 0) {
                Item::whereKey($newItemId)->increment('jumlah_stok', $diff);
            }
        });
    }
}
