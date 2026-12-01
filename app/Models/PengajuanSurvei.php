<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanSurvei extends Model
{
    protected $table = 'pengajuan_survei';
    protected $primaryKey = 'id_survei';
    public $timestamps = false;
    protected $fillable = ['id_pengguna', 'id_kost', 'tanggal_survei', 'jam_survei', 'catatan', 'status_pengajuan'];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function kost()
    {
        return $this->belongsTo(Kost::class, 'id_kost', 'id_kost');
    }
}
