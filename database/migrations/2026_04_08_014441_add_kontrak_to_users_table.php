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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('status_karyawan', ['tetap','kontrak'])->default('kontrak')->after('unit_kerja');
            $table->date('tanggal_mulai_kontrak')->nullable()->after('status_karyawan');
            $table->date('tanggal_selesai_kontrak')->nullable()->after('tanggal_mulai_kontrak');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
