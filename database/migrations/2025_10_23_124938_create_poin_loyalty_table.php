<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poin_loyalty', function (Blueprint $table) {
            $table->id('id_poin');
            $table->unsignedBigInteger('id_pelanggan');
            $table->unsignedBigInteger('id_reservasi')->nullable();
            $table->integer('jumlah_poin');
            $table->string('keterangan', 255)->nullable();
            $table->date('tanggal')->useCurrent();

            $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->onDelete('cascade');
            $table->foreign('id_reservasi')->references('id_reservasi')->on('reservasi')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poin_loyalty');
    }
};
