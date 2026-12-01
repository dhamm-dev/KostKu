<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoKost extends Model
{
    protected $table = 'foto_kost';
    protected $primaryKey = 'id_foto';
    public $timestamps = false;
    protected $fillable = ['id_kost', 'lokasi_berkas', 'foto_utama'];

    public function kost()
    {
        return $this->belongsTo(Kost::class, 'id_kost', 'id_kost');
    }
}
