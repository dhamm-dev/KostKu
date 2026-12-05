<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UlasanController extends Controller
{
    public function detailKost(int $id)
    {
        $halaman = app(KostController::class)->show($id);
        $kost = $halaman->getData()['kost'];

        return $halaman->with('rataRataUlasan', $kost->ulasan->avg('nilai'));
    }

    public function create(Request $request, int $id)
    {
        $pemesanan = Pemesanan::with(['kost', 'ulasan'])
            ->where('id_pengguna', $request->user()->id_pengguna)
            ->whereKey($id)->firstOrFail();

        if ($pemesanan->status_pemesanan !== 'dibayar') {
            return redirect()->route('mahasiswa.pemesanan.show', $id)->with('gagal', 'Ulasan hanya dapat ditulis untuk pemesanan yang sudah dibayar.');
        }
        if ($pemesanan->ulasan) {
            return redirect()->route('mahasiswa.pemesanan.show', $id)->with('gagal', 'Pemesanan ini sudah memiliki ulasan.');
        }

        return view('mahasiswa.ulasan.create', compact('pemesanan'));
    }

    public function store(Request $request, int $id)
    {
        $pemesanan = Pemesanan::where('id_pengguna', $request->user()->id_pengguna)->whereKey($id)->firstOrFail();
        if ($pemesanan->status_pemesanan !== 'dibayar') {
            return redirect()->route('mahasiswa.pemesanan.show', $id)->with('gagal', 'Ulasan hanya dapat ditulis untuk pemesanan yang sudah dibayar.');
        }
        try {
            $data = $request->validate([
                'nilai' => ['required', 'integer', 'between:1,5'],
                'komentar' => ['required', 'string', function ($attribute, $value, $fail) {
                    if (is_string($value) && strlen($value) > 65535) {
                        $fail('Komentar maksimal 65.535 byte.');
                    }
                }],
            ], [
                'nilai.required' => 'Nilai wajib dipilih.',
                'nilai.integer' => 'Nilai harus berupa bilangan bulat.',
                'nilai.between' => 'Nilai harus antara 1 dan 5.',
                'komentar.required' => 'Komentar wajib diisi.',
                'komentar.string' => 'Komentar harus berupa teks.',
            ]);
        } catch (ValidationException $exception) {
            if ($request->expectsJson()) {
                throw $exception;
            }
            return response()->view('mahasiswa.ulasan.create', [
                'pemesanan' => $pemesanan->load('kost'),
                'nilaiLama' => $request->input('nilai'),
                'komentarLama' => $request->input('komentar'),
                'pesanValidasi' => $exception->errors(),
            ], 422);
        }

        $hasil = DB::transaction(function () use ($request, $id, $data) {
            // Kunci pemesanan agar pengiriman bersamaan tidak membuat ulasan kedua.
            $pemesanan = Pemesanan::where('id_pengguna', $request->user()->id_pengguna)
                ->whereKey($id)->lockForUpdate()->firstOrFail();
            if ($pemesanan->status_pemesanan !== 'dibayar') {
                return 'belum_dibayar';
            }
            if (Ulasan::where('id_pemesanan', $id)->exists()) {
                return 'sudah_ada';
            }

            Ulasan::create([
                'id_pemesanan' => $pemesanan->id_pemesanan,
                'id_pengguna' => $pemesanan->id_pengguna,
                'id_kost' => $pemesanan->id_kost,
                'nilai' => $data['nilai'],
                'komentar' => $data['komentar'],
            ]);

            return 'tersimpan';
        });

        if ($hasil === 'belum_dibayar') {
            return redirect()->route('mahasiswa.pemesanan.show', $id)->with('gagal', 'Ulasan hanya dapat ditulis untuk pemesanan yang sudah dibayar.');
        }
        if ($hasil === 'sudah_ada') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Pemesanan ini sudah memiliki ulasan.'], 409);
            }
            return response()->view('mahasiswa.ulasan.sudah-ada', [
                'pemesanan' => $pemesanan,
                'komentarLama' => $data['komentar'],
            ], 409);
        }

        return redirect()->route('mahasiswa.pemesanan.show', $id)->with('sukses', 'Ulasan berhasil dikirim.');
    }
}
