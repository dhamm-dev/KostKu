<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $daftarPemesanan = Pemesanan::with(['kost', 'pengguna'])
            ->whereHas('kost', fn ($query) => $query->where('id_pengguna', $request->user()->id_pengguna))
            ->orderByDesc('id_pemesanan')
            ->get();

        return view('pemilik.pemesanan.index', compact('daftarPemesanan'));
    }

    public function setujui(Request $request, int $id)
    {
        return $this->ubahStatus($request, $id, 'menunggu_pembayaran');
    }

    public function tolak(Request $request, int $id)
    {
        return $this->ubahStatus($request, $id, 'ditolak');
    }

    private function ubahStatus(Request $request, int $id, string $status)
    {
        $pemesanan = Pemesanan::whereHas('kost', fn ($query) => $query->where('id_pengguna', $request->user()->id_pengguna))
            ->whereKey($id)->firstOrFail();

        // Kondisi status mencegah keputusan yang sudah diberikan ditimpa.
        $berubah = Pemesanan::whereKey($pemesanan->id_pemesanan)
            ->where('status_pemesanan', 'menunggu_respon')
            ->whereHas('kost', fn ($query) => $query->where('id_pengguna', $request->user()->id_pengguna))
            ->update(['status_pemesanan' => $status]);

        if (! $berubah) {
            return redirect()->route('pemilik.pemesanan.index')->with('gagal', 'Pemesanan sudah ditanggapi.');
        }

        return redirect()->route('pemilik.pemesanan.index')->with('sukses', 'Tanggapan pemesanan berhasil disimpan.');
    }
}
