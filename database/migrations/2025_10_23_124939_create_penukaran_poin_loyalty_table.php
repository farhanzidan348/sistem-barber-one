<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penukaran_poin_loyalty', function (Blueprint $table) {
            $table->id('id_penukaran');
            $table->unsignedBigInteger('id_pelanggan');
            $table->unsignedBigInteger('id_program');
            $table->date('tanggal_penukaran')->useCurrent();
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');

            $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->onDelete('cascade');
            $table->foreign('id_program')->references('id_program')->on('loyalty_program')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penukaran_poin_loyalty');
    }
};
