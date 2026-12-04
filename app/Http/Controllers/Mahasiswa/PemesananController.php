<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $daftarPemesanan = Pemesanan::with('kost')
            ->where('id_pengguna', $request->user()->id_pengguna)
            ->orderByDesc('id_pemesanan')
            ->get();

        return view('mahasiswa.pemesanan.index', compact('daftarPemesanan'));
    }

    public function create(int $id)
    {
        $kost = Kost::whereKey($id)->firstOrFail();
        if ($kost->status_kost !== 'terverifikasi' || $kost->kamar_tersedia < 1) {
            return redirect()->route('mahasiswa.pemesanan.index')->with('gagal', 'Kost tidak menerima pemesanan atau kamar sudah penuh.');
        }

        return view('mahasiswa.pemesanan.create', compact('kost'));
    }

    public function store(Request $request, int $id)
    {
        $kost = Kost::whereKey($id)->firstOrFail();
        if ($kost->status_kost !== 'terverifikasi' || $kost->kamar_tersedia < 1) {
            return redirect()->route('mahasiswa.pemesanan.index')->with('gagal', 'Kost tidak menerima pemesanan atau kamar sudah penuh.');
        }

        try {
            $data = $request->validate([
                'tanggal_mulai' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.Carbon::now('Asia/Jakarta')->toDateString()],
                'durasi_bulan' => ['required', 'integer', 'between:1,12'],
            ], [
                'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
                'tanggal_mulai.date_format' => 'Format tanggal mulai tidak valid.',
                'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
                'durasi_bulan.required' => 'Durasi pemesanan wajib diisi.',
                'durasi_bulan.integer' => 'Durasi pemesanan harus berupa bilangan bulat.',
                'durasi_bulan.between' => 'Durasi pemesanan harus antara 1 dan 12 bulan.',
            ]);
        } catch (ValidationException $exception) {
            $exception->redirectTo(route('mahasiswa.pemesanan.create', $id));
            throw $exception;
        }

        $hasil = DB::transaction(function () use ($request, $id, $data) {
            // Kunci baris kost agar status, kamar, dan harga tidak berubah saat diperiksa.
            $kost = Kost::whereKey($id)->lockForUpdate()->firstOrFail();
            if ($kost->status_kost !== 'terverifikasi' || $kost->kamar_tersedia < 1) {
                return 'tidak_tersedia';
            }

            // Hitung dalam sen agar perkalian harga desimal tidak memakai float.
            $hargaSen = (int) str_replace('.', '', $kost->harga_bulanan);
            $totalSen = $hargaSen * (int) $data['durasi_bulan'];
            if ($totalSen > 999999999999) {
                return 'terlalu_besar';
            }

            $totalBiaya = intdiv($totalSen, 100).'.'.str_pad((string) ($totalSen % 100), 2, '0', STR_PAD_LEFT);

            Pemesanan::create([
                'id_pengguna' => $request->user()->id_pengguna,
                'id_kost' => $kost->id_kost,
                'tanggal_mulai' => $data['tanggal_mulai'],
                'durasi_bulan' => $data['durasi_bulan'],
                'total_biaya' => $totalBiaya,
                'bukti_pembayaran' => null,
                'status_pemesanan' => 'menunggu_respon',
            ]);

            return 'tersimpan';
        });

        if ($hasil === 'tidak_tersedia') {
            return redirect()->route('mahasiswa.pemesanan.index')->with('gagal', 'Kost tidak menerima pemesanan atau kamar sudah penuh.');
        }
        if ($hasil === 'terlalu_besar') {
            return redirect()->route('mahasiswa.pemesanan.create', $id)->withInput()->with('gagal', 'Total biaya terlalu besar untuk disimpan.');
        }

        return redirect()->route('mahasiswa.pemesanan.index')->with('sukses', 'Pemesanan berhasil dikirim.');
    }
}
