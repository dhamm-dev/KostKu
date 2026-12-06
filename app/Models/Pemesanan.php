<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';
    protected $primaryKey = 'id_pemesanan';
    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = null;
    protected $fillable = ['id_pengguna', 'id_kost', 'tanggal_mulai', 'durasi_bulan', 'total_biaya', 'metode_pembayaran', 'bukti_pembayaran', 'status_pemesanan'];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function kost()
    {
        return $this->belongsTo(Kost::class, 'id_kost', 'id_kost');
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class, 'id_pemesanan', 'id_pemesanan');
    }
}
