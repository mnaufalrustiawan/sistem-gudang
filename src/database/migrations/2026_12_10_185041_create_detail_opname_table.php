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
        Schema::create('detail_opname', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_opname')->constrained('stok_opname','id_stok_opname')->cascadeOnDelete();
            $table->foreignId('id_barang')->constrained('barang', 'id_barang');
            $table->datetime('waktu_hitung')->nullable();
            $table->unsignedInteger('stok_sistem');
            $table->unsignedInteger('stok_fisik')->nullable();
            $table->string('alasan')->nullable();
            $table->timestamps();

            $table->unique(['id_opname', 'id_barang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_opname');
    }
};
