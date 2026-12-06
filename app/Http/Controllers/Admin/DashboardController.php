<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Kost;
use App\Models\Pemesanan;
use App\Models\Pengguna;

class DashboardController extends Controller
{
    public function index()
    {
        $kostMenunggu = Kost::where('status_kost', 'menunggu')->count();
        $kostTerverifikasi = Kost::where('status_kost', 'terverifikasi')->count();
        $kostTotal = Kost::count();

        $pembayaranMenunggu = Pemesanan::where('status_pemesanan', 'menunggu_validasi')->count();
        $pemesananDibayar = Pemesanan::where('status_pemesanan', 'dibayar')->count();
        $totalTransaksiDibayar = (float) Pemesanan::where('status_pemesanan', 'dibayar')->sum('total_biaya');

        $jumlahMahasiswa = Pengguna::where('peran', 'mahasiswa')->count();
        $jumlahPemilik = Pengguna::where('peran', 'pemilik')->count();
        $jumlahFasilitas = Fasilitas::count();

        $antreanVerifikasi = Kost::with('pengguna')
            ->where('status_kost', 'menunggu')
            ->orderBy('dibuat_pada')
            ->orderBy('id_kost')
            ->limit(5)
            ->get();

        $antreanValidasi = Pemesanan::with(['kost', 'pengguna'])
            ->where('status_pemesanan', 'menunggu_validasi')
            ->orderBy('id_pemesanan')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'kostMenunggu',
            'kostTerverifikasi',
            'kostTotal',
            'pembayaranMenunggu',
            'pemesananDibayar',
            'totalTransaksiDibayar',
            'jumlahMahasiswa',
            'jumlahPemilik',
            'jumlahFasilitas',
            'antreanVerifikasi',
            'antreanValidasi'
        ));
    }
}
