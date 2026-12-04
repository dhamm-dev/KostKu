<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSurvei;
use Illuminate\Http\Request;

class SurveiController extends Controller
{
    public function index(Request $request)
    {
        $daftarSurvei = PengajuanSurvei::with(['kost', 'pengguna'])
            ->whereHas('kost', fn ($query) => $query->where('id_pengguna', $request->user()->id_pengguna))
            ->orderByDesc('id_survei')
            ->get();

        return view('pemilik.survei.index', compact('daftarSurvei'));
    }

    public function setujui(Request $request, int $id)
    {
        return $this->ubahStatus($request, $id, 'disetujui');
    }

    public function tolak(Request $request, int $id)
    {
        return $this->ubahStatus($request, $id, 'ditolak');
    }

    private function ubahStatus(Request $request, int $id, string $status)
    {
        $survei = PengajuanSurvei::whereHas('kost', fn ($query) => $query->where('id_pengguna', $request->user()->id_pengguna))
            ->whereKey($id)->firstOrFail();

        // Satu UPDATE bersyarat mencegah keputusan yang sudah diberikan ditimpa.
        $berubah = PengajuanSurvei::whereKey($survei->id_survei)
            ->where('status_pengajuan', 'menunggu')
            ->whereHas('kost', fn ($query) => $query->where('id_pengguna', $request->user()->id_pengguna))
            ->update(['status_pengajuan' => $status]);

        if (! $berubah) {
            return redirect()->route('pemilik.survei.index')->with('gagal', 'Pengajuan survei sudah ditanggapi.');
        }

        return redirect()->route('pemilik.survei.index')->with('sukses', 'Tanggapan survei berhasil disimpan.');
    }
}
