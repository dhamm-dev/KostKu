<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $table = 'ulasan';
    protected $primaryKey = 'id_ulasan';
    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = null;
    protected $fillable = ['id_pemesanan', 'id_pengguna', 'id_kost', 'nilai', 'komentar'];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function kost()
    {
        return $this->belongsTo(Kost::class, 'id_kost', 'id_kost');
    }
}
