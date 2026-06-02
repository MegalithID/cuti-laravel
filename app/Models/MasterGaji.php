<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MasterGaji extends Model
{
    protected $fillable = [
        'user_id',
        'gaji_pokok',
        'tj_jabatan',
        'tj_fungsional',
        't_makan',
        'p_kes',
        'p_tk',
        'pph21',
        'zakat'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}