<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class KostFasilitas extends Pivot
{
    protected $table = 'kost_fasilitas';
    protected $primaryKey = '';
    protected $foreignKey = 'id_kost';
    protected $relatedKey = 'id_fasilitas';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['id_kost', 'id_fasilitas'];

    // Identitas koleksi memakai pasangan kolom, bukan ID tambahan di database.
    public function getKey()
    {
        return $this->getAttribute('id_kost').':'.$this->getAttribute('id_fasilitas');
    }

    // Gunakan dua kolom secara eksplisit; find() bawaan tidak mendukung kunci gabungan.
    public function scopeDenganKunci($query, int $idKost, int $idFasilitas)
    {
        return $query->where('id_kost', $idKost)->where('id_fasilitas', $idFasilitas);
    }

    public function kost()
    {
        return $this->belongsTo(Kost::class, 'id_kost', 'id_kost');
    }

    public function fasilitas()
    {
        return $this->belongsTo(Fasilitas::class, 'id_fasilitas', 'id_fasilitas');
    }
}
