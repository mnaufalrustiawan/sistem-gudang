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
        Schema::create('stok_opname', function (Blueprint $table) {
            $table->id('id_stok_opname');
            $table->date('tanggal');
            $table->foreignId('id_gudang')->constrained('gudang', 'id_gudang');
            $table->foreignId('id_petugas')->constrained('users', 'id_user');
            $table->foreignId('id_penyetuju')->nullable()->constrained('users', 'id_user')->nullOnDelete();
            $table->enum('status', ['draft', 'diajukan', 'disetujui', 'ditolak'])->default('draft');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_opname');
    }
};
