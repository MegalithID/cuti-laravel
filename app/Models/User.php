<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Cuti;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable,SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'nip',
        'email',
        'foto',
        'posisi',
        'password',
        'role',
        'sisa_cuti',
        'atasan_id',
        'unit_kerja',
        'status_karyawan',
        'tanggal_mulai_kontrak',
        'tanggal_selesai_kontrak',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'tanggal_mulai_kontrak' => 'date',
            'tanggal_selesai_kontrak' =>'date',
        ];
    }

    public function cutis()
    {
        return $this->hasMany(Cuti::class);
    }

    public function atasan()
    {
        return $this->belongsTo(User::class, 'atasan_id');
    }

    // Fungsi untuk memanggil daftar anak buahnya
    public function bawahan()
    {
        return $this->hasMany(User::class, 'atasan_id');
    }

    public function documents()
    {
        return $this->hasMany(DokumenPegawai::class);
    }

    public function masterGaji()
    {
        return $this->hasOne(MasterGaji::class);
    }

    // Relasi ke riwayat Gaji (Satu user punya banyak slip gaji bulanan)
    public function gajis()
    {
        return $this->hasMany(Gaji::class);
    }

    public function cuti()
    {
        return $this->hasMany(Cuti::class, 'user_id', 'id'); 
    }
}
