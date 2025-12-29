<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
    $table->bigIncrements('id_reservasi'); // penting! sama tipe dengan FK
    $table->unsignedBigInteger('id_pelanggan');
    $table->date('tanggal_reservasi');
    $table->time('jam_reservasi');
    $table->enum('status', ['menunggu', 'proses', 'selesai', 'batal'])->default('menunggu');
    $table->decimal('total_harga', 10, 2)->default(0);
    $table->timestamp('created_at')->useCurrent();

    $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->onDelete('cascade');
});

    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
