<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('poin_loyalty', function (Blueprint $table) {
            if (!Schema::hasColumn('poin_loyalty', 'id_layanan')) {
                $table->unsignedBigInteger('id_layanan')->nullable()->after('id_reservasi');
                $table->foreign('id_layanan')->references('id_layanan')->on('layanan')->onDelete('set null');
            }
        });
    }

    public function down(): void {
        Schema::table('poin_loyalty', function (Blueprint $table) {
            $table->dropForeign(['id_layanan']);
            $table->dropColumn('id_layanan');
        });
    }
};
