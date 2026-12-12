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
        Schema::create('stok_gudang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_barang')->constrained('barang', 'id_barang');
            $table->foreignId('id_gudang')->constrained('gudang', 'id_gudang');
            $table->unsignedInteger('stok')->default(0);
            $table->timestamps();
            $table->unique(['id_barang', 'id_gudang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void3
    {
        Schema::dropIfExists('stok_gudang');
    }
};
