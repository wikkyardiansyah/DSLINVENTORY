<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incoming_items', function (Blueprint $table) {
            $table->dropForeign(['item_id']);
        });

        Schema::table('outgoing_items', function (Blueprint $table) {
            $table->dropForeign(['item_id']);
        });

        Schema::rename('employees', 'pegawai');
        Schema::rename('items', 'barang');
        Schema::rename('incoming_items', 'barang_masuk');
        Schema::rename('outgoing_items', 'barang_keluar');
        Schema::rename('categories', 'kategori');

        Schema::table('barang_masuk', function (Blueprint $table) {
            $table->foreign('item_id')->references('id')->on('barang')->onDelete('cascade');
        });

        Schema::table('barang_keluar', function (Blueprint $table) {
            $table->foreign('item_id')->references('id')->on('barang')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('barang_masuk', function (Blueprint $table) {
            $table->dropForeign(['item_id']);
        });

        Schema::table('barang_keluar', function (Blueprint $table) {
            $table->dropForeign(['item_id']);
        });

        Schema::rename('pegawai', 'employees');
        Schema::rename('barang', 'items');
        Schema::rename('barang_masuk', 'incoming_items');
        Schema::rename('barang_keluar', 'outgoing_items');
        Schema::rename('kategori', 'categories');

        Schema::table('incoming_items', function (Blueprint $table) {
            $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
        });

        Schema::table('outgoing_items', function (Blueprint $table) {
            $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
        });
    }
};