<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = null;

    protected $fillable = ['nama_pengguna', 'email', 'password', 'nomor_telepon', 'peran', 'foto_profil'];
    protected $hidden = ['password'];

    public function kost()
    {
        return $this->hasMany(Kost::class, 'id_pengguna', 'id_pengguna');
    }

    public function pengajuanSurvei()
    {
        return $this->hasMany(PengajuanSurvei::class, 'id_pengguna', 'id_pengguna');
    }

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'id_pengguna', 'id_pengguna');
    }

    public function ulasan()
    {
        return $this->hasMany(Ulasan::class, 'id_pengguna', 'id_pengguna');
    }
}
