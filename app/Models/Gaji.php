<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gaji extends Model
{
    protected $fillable = [
        'user_id',
        'periode_bulan',
        'periode_tahun',
        'gaji_pokok',
        'tj_jabatan',
        'tj_fungsional',
        't_makan',
        'bonus_kinerja',
        'p_kes',
        'p_tk',
        'pph21',
        'zakat',
        'total_gaji',
        'status_pembayaran'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Fungsi pembantu untuk menghitung total bersih (Take Home Pay)
    public function hitungTotalGaji()
    {
        $pendapatan = $this->gaji_pokok + $this->tj_jabatan + $this->tj_fungsional + $this->t_makan + $this->bonus_kinerja;
        $potongan = $this->p_kes + $this->p_tk + $this->pph21 + $this->zakat;
        
        return $pendapatan - $potongan;
    }
}