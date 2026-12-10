<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_keluar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_transaksi_keluar')->constrained('transaksi_keluar','id_transaksi_keluar')->cascadeOnDelete();
            $table->foreignId('id_barang')->constrained('barang', 'id_barang');
            $table->unsignedInteger('jumlah');
            $table->timestamps();
            $table->unique(['id_transaksi_keluar', 'id_barang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_keluar');
    }
};
