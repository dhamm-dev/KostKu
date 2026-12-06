<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use App\Models\Pemesanan;
use App\Models\PengajuanSurvei;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $idPemilik = $request->user()->id_pengguna;

        $daftarKost = Kost::where('id_pengguna', $idPemilik)
            ->orderByDesc('id_kost')
            ->get();

        $totalKost = $daftarKost->count();
        $kostTerverifikasi = $daftarKost->where('status_kost', 'terverifikasi')->count();
        $kostMenunggu = $daftarKost->where('status_kost', 'menunggu')->count();
        $totalKamar = (int) $daftarKost->sum('jumlah_kamar');
        $kamarTersedia = (int) $daftarKost->sum('kamar_tersedia');

        $surveiMenunggu = PengajuanSurvei::whereHas('kost', fn ($q) => $q->where('id_pengguna', $idPemilik))
            ->where('status_pengajuan', 'menunggu')
            ->count();

        $pemesananMenunggu = Pemesanan::whereHas('kost', fn ($q) => $q->where('id_pengguna', $idPemilik))
            ->where('status_pemesanan', 'menunggu_respon')
            ->count();

        $pemesananDibayar = Pemesanan::whereHas('kost', fn ($q) => $q->where('id_pengguna', $idPemilik))
            ->where('status_pemesanan', 'dibayar')
            ->count();

        $totalPendapatan = (float) Pemesanan::whereHas('kost', fn ($q) => $q->where('id_pengguna', $idPemilik))
            ->where('status_pemesanan', 'dibayar')
            ->sum('total_biaya');

        $antreanSurvei = PengajuanSurvei::with(['kost', 'pengguna'])
            ->whereHas('kost', fn ($q) => $q->where('id_pengguna', $idPemilik))
            ->where('status_pengajuan', 'menunggu')
            ->orderBy('tanggal_survei')
            ->limit(5)
            ->get();

        $antreanPemesanan = Pemesanan::with(['kost', 'pengguna'])
            ->whereHas('kost', fn ($q) => $q->where('id_pengguna', $idPemilik))
            ->where('status_pemesanan', 'menunggu_respon')
            ->orderByDesc('id_pemesanan')
            ->limit(5)
            ->get();

        return view('pemilik.dashboard', compact(
            'daftarKost',
            'totalKost',
            'kostTerverifikasi',
            'kostMenunggu',
            'totalKamar',
            'kamarTersedia',
            'surveiMenunggu',
            'pemesananMenunggu',
            'pemesananDibayar',
            'totalPendapatan',
            'antreanSurvei',
            'antreanPemesanan'
        ));
    }
}
