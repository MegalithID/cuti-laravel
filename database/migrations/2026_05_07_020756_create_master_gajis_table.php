<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_gajis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // --- PENDAPATAN (+) ---
            $table->bigInteger('gaji_pokok')->default(0);
            $table->bigInteger('tj_jabatan')->default(0);
            $table->bigInteger('tj_fungsional')->default(0);
            $table->bigInteger('t_makan')->default(0);
            
            // --- POTONGAN (-) ---
            $table->bigInteger('p_kes')->default(0);    // BPJS Kesehatan
            $table->bigInteger('p_tk')->default(0);     // BPJS Ketenagakerjaan
            $table->bigInteger('pph21')->default(0);    // Pajak
            $table->bigInteger('zakat')->default(0);    // Zakat
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_gajis');
    }
};