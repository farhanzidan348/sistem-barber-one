<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loyalty_program', function (Blueprint $table) {
            $table->id('id_program');
            $table->string('nama_program', 100);
            $table->text('deskripsi')->nullable();
            $table->integer('syarat_poin');
            $table->string('reward', 100)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loyalty_program');
    }
};
