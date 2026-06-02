<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gajis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Penanda Bulan dan Tahun Gaji (Contoh: "05" dan "2026")
            $table->string('periode_bulan', 2); 
            $table->string('periode_tahun', 4);
            
            // Copy dari Master Gaji (agar jika master berubah, riwayat slip lama tidak ikut berubah)
            $table->bigInteger('gaji_pokok')->default(0);
            $table->bigInteger('tj_jabatan')->default(0);
            $table->bigInteger('tj_fungsional')->default(0);
            $table->bigInteger('t_makan')->default(0);
            
            // --- BONUS KINERJA (DARI PENILAIAN) ---
            $table->bigInteger('bonus_kinerja')->default(0);
            
            // Potongan
            $table->bigInteger('p_kes')->default(0);
            $table->bigInteger('p_tk')->default(0);
            $table->bigInteger('pph21')->default(0);
            $table->bigInteger('zakat')->default(0);
            
            // Hasil Akhir
            $table->bigInteger('total_gaji')->default(0); // Take Home Pay
            $table->enum('status_pembayaran', ['pending', 'dibayar'])->default('pending');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gajis');
    }
};