<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ValidasiDpController extends Controller
{
    public function index()
    {
        $daftarPemesanan = Pemesanan::with(['kost', 'pengguna'])
            ->where('status_pemesanan', 'menunggu_validasi')
            ->orderBy('id_pemesanan')
            ->get();

        return view('admin.validasi.index', compact('daftarPemesanan'));
    }

    public function bukti(Request $request, int $id)
    {
        abort_unless($request->getRealMethod() === 'GET', 405);
        $data = $request->validate(['bukti' => ['required', 'string', 'max:255']], [
            'bukti.required' => 'Bukti belum dipilih. Muat ulang halaman.',
            'bukti.string' => 'Data bukti tidak valid.',
            'bukti.max' => 'Data bukti tidak valid.',
        ]);
        $pemesanan = Pemesanan::whereKey($id)->where('status_pemesanan', 'menunggu_validasi')
            ->where('bukti_pembayaran', $data['bukti'])->first();
        if (! $pemesanan) {
            return redirect()->route('admin.validasi.index')->with('gagal', 'Bukti sudah berubah. Muat ulang dan periksa bukti terbaru.');
        }
        abort_if(! $pemesanan->bukti_pembayaran || ! Storage::disk('local')->exists($pemesanan->bukti_pembayaran), 404);

        // Simpan versi yang dibuka agar keputusan terikat pada bukti ini.
        $request->session()->put('bukti_diperiksa.'.$id, $pemesanan->bukti_pembayaran);

        return Storage::disk('local')->response($pemesanan->bukti_pembayaran, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function setujui(Request $request, int $id)
    {
        $data = $request->validate(['bukti' => ['required', 'string', 'max:255']], [
            'bukti.required' => 'Bukti belum dipilih. Muat ulang halaman.',
            'bukti.string' => 'Data bukti tidak valid.',
            'bukti.max' => 'Data bukti tidak valid.',
        ]);
        if ($request->session()->get('bukti_diperiksa.'.$id) !== $data['bukti']) {
            return redirect()->route('admin.validasi.index')->with('gagal', 'Buka dan periksa bukti terbaru sebelum mengambil keputusan.');
        }
        $hasil = DB::transaction(function () use ($id, $data) {
            // Kunci pesanan dan kost agar keputusan serta kuota berubah bersama.
            $pemesanan = Pemesanan::whereKey($id)->lockForUpdate()->firstOrFail();
            if ($pemesanan->status_pemesanan !== 'menunggu_validasi' || ! $pemesanan->bukti_pembayaran || ! hash_equals($pemesanan->bukti_pembayaran, $data['bukti'])) {
                return 'sudah_ditanggapi';
            }
            if (! Storage::disk('local')->exists($pemesanan->bukti_pembayaran)) {
                return 'bukti_tidak_tersedia';
            }

            $kost = Kost::whereKey($pemesanan->id_kost)->lockForUpdate()->firstOrFail();
            if ($kost->kamar_tersedia < 1) {
                return 'penuh';
            }

            $kost->kamar_tersedia--;
            $kost->save();
            $pemesanan->status_pemesanan = 'dibayar';
            $pemesanan->save();

            return 'berhasil';
        });

        if ($hasil === 'penuh') {
            return redirect()->route('admin.validasi.index')->with('gagal', 'Kamar sudah habis. Validasi pembayaran tidak dilanjutkan.');
        }
        if ($hasil === 'sudah_ditanggapi') {
            return redirect()->route('admin.validasi.index')->with('gagal', 'Pemesanan tidak lagi menunggu validasi.');
        }
        if ($hasil === 'bukti_tidak_tersedia') {
            return redirect()->route('admin.validasi.index')->with('gagal', 'Bukti pembayaran tidak tersedia di penyimpanan privat. Hubungi pengelola.');
        }

        $request->session()->forget('bukti_diperiksa.'.$id);
        return redirect()->route('admin.validasi.index')->with('sukses', 'Pembayaran berhasil divalidasi.');
    }

    public function tolak(Request $request, int $id)
    {
        $data = $request->validate(['bukti' => ['required', 'string', 'max:255']], [
            'bukti.required' => 'Bukti belum dipilih. Muat ulang halaman.',
            'bukti.string' => 'Data bukti tidak valid.',
            'bukti.max' => 'Data bukti tidak valid.',
        ]);
        if ($request->session()->get('bukti_diperiksa.'.$id) !== $data['bukti']) {
            return redirect()->route('admin.validasi.index')->with('gagal', 'Buka dan periksa bukti terbaru sebelum mengambil keputusan.');
        }
        $pemesanan = Pemesanan::whereKey($id)->firstOrFail();
        if ($pemesanan->status_pemesanan === 'menunggu_validasi'
            && $pemesanan->bukti_pembayaran === $data['bukti']
            && ! Storage::disk('local')->exists($pemesanan->bukti_pembayaran)) {
            return redirect()->route('admin.validasi.index')->with('gagal', 'Bukti pembayaran tidak tersedia di penyimpanan privat. Hubungi pengelola.');
        }
        $berubah = Pemesanan::whereKey($pemesanan->id_pemesanan)
            ->where('status_pemesanan', 'menunggu_validasi')
            ->where('bukti_pembayaran', $data['bukti'])
            ->update(['status_pemesanan' => 'menunggu_pembayaran']);

        if (! $berubah) {
            return redirect()->route('admin.validasi.index')->with('gagal', 'Pemesanan tidak lagi menunggu validasi.');
        }

        $request->session()->forget('bukti_diperiksa.'.$id);
        return redirect()->route('admin.validasi.index')->with('sukses', 'Bukti ditolak. Mahasiswa dapat mengunggah ulang.');
    }
}
