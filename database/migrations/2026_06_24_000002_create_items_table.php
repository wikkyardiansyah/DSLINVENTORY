<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang')->unique();
            $table->string('nama_barang');
            $table->enum('kategori', [
                'Moving Head Beam',
                'Moving Head Wash',
                'LED PAR',
                'LED BAR',
                'Follow Spot',
                'Smoke Machine',
                'Hazer',
                'Console',
                'Rigging',
                'Power Distribution'
            ]);
            $table->string('merk');
            $table->integer('jumlah_stok')->default(0);
            $table->enum('kondisi', ['Baik', 'Perlu Perbaikan', 'Rusak'])->default('Baik');
            $table->string('lokasi')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('items');
    }
};
