<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('detail_reservasi', function (Blueprint $table) {
    $table->bigIncrements('id_detail');
    $table->unsignedBigInteger('id_reservasi');
    $table->unsignedBigInteger('id_layanan');
    $table->decimal('harga', 10, 2);

    $table->foreign('id_reservasi')->references('id_reservasi')->on('reservasi')->onDelete('cascade');
    $table->foreign('id_layanan')->references('id_layanan')->on('layanan')->onDelete('cascade');
});

    }

    public function down(): void
    {
        Schema::dropIfExists('detail_reservasi');
    }
};
