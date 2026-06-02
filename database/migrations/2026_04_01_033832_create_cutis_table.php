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
        Schema::create('cutis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('alamat_selama_cuti')->nullable();
            $table->string('jenis_cuti');
            $table->integer('lama_cuti');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');

            $table->enum('status',[
                'menunggu_kanit',
                'menunggu_kasi',
                'menunggu_sdm',
                'disetujui',
                'ditolak' 
            ])->default('menunggu_kanit');

            $table->text('catatan_penolakan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cutis');
    }
};
