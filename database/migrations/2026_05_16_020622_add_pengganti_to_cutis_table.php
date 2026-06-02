<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cutis', function (Blueprint $table) {
            // Menambah kolom keterangan_pengganti setelah kolom catatan_penolakan
            $table->string('keterangan_pengganti')->nullable()->after('catatan_penolakan');
        });
    }

    public function down(): void
    {
        Schema::table('cutis', function (Blueprint $table) {
            $table->dropColumn('keterangan_pengganti');
        });
    }
};