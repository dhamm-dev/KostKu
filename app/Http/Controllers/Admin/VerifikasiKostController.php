<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kost;

class VerifikasiKostController extends Controller
{
    public function index()
    {
        $daftarKost = Kost::with('pengguna')
            ->where('status_kost', 'menunggu')
            ->orderBy('dibuat_pada')
            ->orderBy('id_kost')
            ->get();

        return view('admin.verifikasi.index', compact('daftarKost'));
    }

    public function show(int $id)
    {
        $kost = Kost::with(['pengguna', 'foto', 'fasilitas'])
            ->where('status_kost', 'menunggu')
            ->whereKey($id)
            ->firstOrFail();

        $meter = (int) round((float) $kost->jarak_km * 1000);
        $jarak = $meter < 1000
            ? $meter.' m'
            : rtrim(rtrim(number_format($meter / 1000, 3, ',', ''), '0'), ',').' km';
        $harga = 'Rp '.number_format((float) $kost->harga_bulanan, 2, ',', '.');

        return view('admin.verifikasi.show', compact('kost', 'jarak', 'harga'));
    }

    public function setujui(int $id)
    {
        return $this->ubahStatus($id, 'terverifikasi', 'Kost berhasil diverifikasi.');
    }

    public function tolak(int $id)
    {
        return $this->ubahStatus($id, 'ditolak', 'Kost berhasil ditolak.');
    }

    private function ubahStatus(int $id, string $status, string $pesan)
    {
        // Kondisi status di query mencegah dua admin menimpa keputusan satu sama lain.
        $berubah = Kost::whereKey($id)->where('status_kost', 'menunggu')->update(['status_kost' => $status]);

        if (! $berubah) {
            return redirect()->route('admin.verifikasi.index')->with('gagal', 'Kost tidak ditemukan atau sudah tidak menunggu verifikasi.');
        }

        return redirect()->route('admin.verifikasi.index')->with('sukses', $pesan);
    }
}
