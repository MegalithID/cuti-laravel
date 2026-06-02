<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE cutis MODIFY COLUMN status ENUM('menunggu_atasan', 'menunggu_kanit', 'menunggu_kasi', 'menunggu_kabag', 'menunggu_sdm', 'menunggu_direktur', 'disetujui', 'ditolak') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE cutis MODIFY COLUMN status ENUM('menunggu_kanit', 'menunggu_kasi', 'menunggu_sdm', 'menunggu_direktur', 'disetujui', 'ditolak') NOT NULL");
    }
};
