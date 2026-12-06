<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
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

    public function show(Request $request, int $id)
    {
        $pemesanan = Pemesanan::with('kost')
            ->where('id_pengguna', $request->user()->id_pengguna)
            ->whereKey($id)->firstOrFail();

        $langkah = [
            'menunggu_respon' => 'Menunggu respon',
            'menunggu_pembayaran' => 'Menunggu pembayaran',
            'menunggu_validasi' => 'Menunggu validasi',
            'dibayar' => 'Dibayar',
        ];
        $kunciLangkah = array_keys($langkah);
        $tahapAktif = in_array($pemesanan->status_pemesanan, $kunciLangkah, true)
            ? array_search($pemesanan->status_pemesanan, $kunciLangkah, true)
            : -1;

        return view('mahasiswa.pemesanan.show', compact('pemesanan', 'langkah', 'tahapAktif'));
    }

    public function unggahBukti(Request $request, int $id)
    {
        $pemesanan = Pemesanan::where('id_pengguna', $request->user()->id_pengguna)
            ->whereKey($id)->firstOrFail();

        if ($pemesanan->status_pemesanan !== 'menunggu_pembayaran') {
            return redirect()->route('mahasiswa.pemesanan.show', $id)->with('gagal', 'Bukti hanya dapat diunggah saat menunggu pembayaran.');
        }

        if ($request->has('bukti_sebelumnya') && $request->input('bukti_sebelumnya') !== $pemesanan->bukti_pembayaran) {
            return redirect()->route('mahasiswa.pemesanan.show', $id)->with('gagal', 'Bukti sudah berubah. Muat ulang dan periksa data terbaru.');
        }

        $data = $request->validate([
            'bukti_pembayaran' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'bukti_sebelumnya' => ['present', 'nullable', 'string', 'max:255'],
        ], [
            'bukti_pembayaran.required' => 'Bukti pembayaran wajib dipilih.',
            'bukti_pembayaran.file' => 'Bukti pembayaran harus berupa berkas.',
            'bukti_pembayaran.mimes' => 'Bukti pembayaran harus berformat JPG, JPEG, PNG, atau PDF.',
            'bukti_pembayaran.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
            'bukti_pembayaran.uploaded' => 'Bukti gagal diunggah. Pastikan ukuran berkas tidak melebihi 2 MB.',
            'bukti_sebelumnya.present' => 'Formulir sudah tidak berlaku. Muat ulang halaman.',
            'bukti_sebelumnya.string' => 'Formulir tidak valid. Muat ulang halaman.',
            'bukti_sebelumnya.max' => 'Formulir tidak valid. Muat ulang halaman.',
        ]);

        // Nama baru tidak menggantikan atau menghapus bukti yang pernah tersimpan.
        $lokasi = $data['bukti_pembayaran']->store('bukti_pembayaran', 'local');
        if ($lokasi === false) {
            return redirect()->route('mahasiswa.pemesanan.show', $id)->with('gagal', 'Bukti pembayaran tidak berhasil disimpan.');
        }

        $berubah = Pemesanan::whereKey($id)
            ->where('id_pengguna', $request->user()->id_pengguna)
            ->where('status_pemesanan', 'menunggu_pembayaran')
            ->where('bukti_pembayaran', $data['bukti_sebelumnya'])
            ->update(['bukti_pembayaran' => $lokasi, 'status_pemesanan' => 'menunggu_validasi']);

        if (! $berubah) {
            // Query selesai tanpa perubahan, jadi hanya berkas baru ini yang pasti tidak terhubung.
            if (! Storage::disk('local')->delete($lokasi)) {
                Log::warning('Berkas bukti yang gagal terhubung belum dapat dibersihkan.', ['lokasi' => $lokasi]);
                return redirect()->route('mahasiswa.pemesanan.show', $id)->with('gagal', 'Status berubah dan berkas gagal dibersihkan. Hubungi pengelola.');
            }
            return redirect()->route('mahasiswa.pemesanan.show', $id)->with('gagal', 'Status pemesanan sudah berubah. Bukti tidak dikirim.');
        }

        return redirect()->route('mahasiswa.pemesanan.show', $id)->with('sukses', 'Bukti pembayaran berhasil dikirim.');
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

            // Harga dari database bisa berupa angka tanpa desimal; bulatkan ke sen.
            $hargaSen = (int) round((float) $kost->harga_bulanan * 100);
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
