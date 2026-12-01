<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';
    protected $primaryKey = 'id_fasilitas';
    public $timestamps = false;
    protected $fillable = ['nama_fasilitas', 'ikon'];

    public function kost()
    {
        return $this->belongsToMany(Kost::class, 'kost_fasilitas', 'id_fasilitas', 'id_kost', 'id_fasilitas', 'id_kost')->using(KostFasilitas::class);
    }
}
