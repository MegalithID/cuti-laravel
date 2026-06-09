<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Penilaian extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'penilaians';

    protected $fillable = [
        'user_id',
        'penilai_id',
        'periode_bulan',
        'periode_tahun',
        'total_a_kedisiplinan',
        'total_b_kerjasama',
        'total_c_integritas',
        'total_d_skill',
        'total_e_prestasi',
        'total_f_tanggung_jawab',
        'total_g_kpi_unit',
        'total_keseluruhan',
        'grade_huruf',
        'kelebihan_pegawai',
        'aspek_peningkatan',
        'rekomendasi_tindak_lanjut',
        'detail_skor',
        'status'
    ];

    /**
     * Cast detail_skor dari format JSON di database menjadi Array.
     */
    protected function casts(): array
    {
        return [
            'detail_skor' => 'array',
            'total_keseluruhan' => 'decimal:2',
        ];
    }

    // Relasi ke pegawai yang dinilai
    public function pegawai()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke atasan yang menilai
    public function penilai()
    {
        return $this->belongsTo(User::class, 'penilai_id');
    }
}
