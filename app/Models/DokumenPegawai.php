<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DokumenPegawai extends Model
{
    use HasFactory;

    protected $table = 'dokumen_pegawai';

    protected $fillable = [
        'user_id',
        'tipe_dokumen',
        'file_path',
        'file_name'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
