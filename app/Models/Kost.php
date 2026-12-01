<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kost extends Model
{
    protected $table = 'kost';
    protected $primaryKey = 'id_kost';
    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = null;

    protected $fillable = ['id_pengguna', 'nama_kost', 'kategori', 'alamat', 'jarak_km', 'harga_bulanan', 'jumlah_kamar', 'kamar_tersedia', 'deskripsi', 'status_kost'];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function foto()
    {
        return $this->hasMany(FotoKost::class, 'id_kost', 'id_kost');
    }

    public function fasilitas()
    {
        return $this->belongsToMany(Fasilitas::class, 'kost_fasilitas', 'id_kost', 'id_fasilitas', 'id_kost', 'id_fasilitas')->using(KostFasilitas::class);
    }

    public function pengajuanSurvei()
    {
        return $this->hasMany(PengajuanSurvei::class, 'id_kost', 'id_kost');
    }

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'id_kost', 'id_kost');
    }

    public function ulasan()
    {
        return $this->hasMany(Ulasan::class, 'id_kost', 'id_kost');
    }
}
