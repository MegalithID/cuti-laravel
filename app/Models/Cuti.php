<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class cuti extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'alamat_selama_cuti',
        'jenis_cuti',
        'lama_cuti',
        'satuan_waktu',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'approver_id',
        'keterangan_pengganti',
        'catatan_penolakan'
    ];

    protected $cast = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function logs()
    {
        return $this->hasMany(CutiLog::class)->orderBy('created_at', 'asc');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
