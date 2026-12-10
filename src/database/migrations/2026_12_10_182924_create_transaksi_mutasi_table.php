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
        Schema::create('transaksi_mutasi', function (Blueprint $table) {
            $table->id('id_transaksi_mutasi');
            $table->date('tanggal');
            $table->foreignId('id_gudang_asal')->constrained('gudang', 'id_gudang');
            $table->foreignId('id_gudang_tujuan')->constrained('gudang', 'id_gudang');
            $table->foreignId('id_user')->constrained('users','id_user');
            $table->string('ket_mutasi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_mutasi');
    }
};
