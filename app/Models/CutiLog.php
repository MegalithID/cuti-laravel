<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CutiLog extends Model
{
    protected $fillable = ['cuti_id', 'user_id', 'status_sesudah', 'catatan'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function logs() {
        return $this->hasMany(CutiLog::class)->orderBy('created_at', 'asc')->withTrashed();
    }
}
