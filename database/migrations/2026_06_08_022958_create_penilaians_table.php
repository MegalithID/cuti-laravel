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
        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Karyawan yang dinilai
            $table->foreignId('penilai_id')->constrained('users')->onDelete('cascade'); // Atasan yang menilai
            
            $table->string('periode_bulan'); // cth: 'Januari'
            $table->year('periode_tahun');   // cth: 2026
        
            // Sub-total Kategori (A sampai G)
            $table->decimal('total_a_kedisiplinan', 5, 2)->default(0);
            $table->decimal('total_b_kerjasama', 5, 2)->default(0);
            $table->decimal('total_c_integritas', 5, 2)->default(0);
            $table->decimal('total_d_skill', 5, 2)->default(0);
            $table->decimal('total_e_prestasi', 5, 2)->default(0);
            $table->decimal('total_f_tanggung_jawab', 5, 2)->default(0);
            $table->decimal('total_g_kpi_unit', 5, 2)->default(0);
            
            // Nilai Akhir & Konversi
            $table->decimal('total_keseluruhan', 5, 2)->default(0);
            $table->string('grade_huruf'); // Sangat Baik, Baik, Sedang, Kurang, Sangat Kurang
        
            // Catatan Kualitatif
            $table->text('kelebihan_pegawai')->nullable();
            $table->text('aspek_peningkatan')->nullable();
            $table->text('rekomendasi_tindak_lanjut')->nullable();
        
            // Rincian Jawaban (Skor 1-5 untuk ke-70 indikator disimpan dalam format JSON agar rapi)
            $table->json('detail_skor'); 
        
            $table->enum('status', ['draft', 'final'])->default('draft');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaians');
    }
};
