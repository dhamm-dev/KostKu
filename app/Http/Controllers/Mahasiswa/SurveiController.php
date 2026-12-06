<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use App\Models\PengajuanSurvei;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SurveiController extends Controller
{
    public function index(Request $request)
    {
        $daftarSurvei = PengajuanSurvei::with('kost.pengguna')
            ->where('id_pengguna', $request->user()->id_pengguna)
            ->orderByDesc('id_survei')
            ->get();

        $hariIni = Carbon::now('Asia/Jakarta')->toDateString();

        return view('mahasiswa.survei.index', compact('daftarSurvei', 'hariIni'));
    }

    public function create(int $id)
    {
        $kost = Kost::with(['foto', 'pengguna'])->whereKey($id)->firstOrFail();
        if ($kost->status_kost !== 'terverifikasi') {
            return redirect()->route('mahasiswa.survei.index')->with('gagal', 'Kost tidak menerima pengajuan survei baru.');
        }

        return view('mahasiswa.survei.create', compact('kost'));
    }

    public function store(Request $request, int $id)
    {
        $kost = Kost::whereKey($id)->firstOrFail();
        if ($kost->status_kost !== 'terverifikasi') {
            return redirect()->route('mahasiswa.survei.index')->with('gagal', 'Kost tidak menerima pengajuan survei baru.');
        }

        try {
            $data = $request->validate([
                'tanggal_survei' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.Carbon::now('Asia/Jakarta')->toDateString()],
                'jam_survei' => ['required', 'date_format:H:i'],
                'catatan' => ['nullable', 'string', function ($attribute, $value, $fail) {
                    if (is_string($value) && strlen($value) > 65535) {
                        $fail('Catatan maksimal 65.535 byte.');
                    }
                }],
            ], [
                'tanggal_survei.required' => 'Tanggal survei wajib diisi.',
                'tanggal_survei.date_format' => 'Format tanggal survei tidak valid.',
                'tanggal_survei.after_or_equal' => 'Tanggal survei tidak boleh sebelum hari ini.',
                'jam_survei.required' => 'Jam survei wajib diisi.',
                'jam_survei.date_format' => 'Format jam survei tidak valid.',
                'catatan.string' => 'Catatan harus berupa teks.',
            ]);
        } catch (ValidationException $exception) {
            if (! Kost::whereKey($id)->where('status_kost', 'terverifikasi')->exists()) {
                return redirect()->route('mahasiswa.survei.index')->with('gagal', 'Kost tidak menerima pengajuan survei baru.');
            }

            $exception->redirectTo(route('mahasiswa.survei.create', $id));
            throw $exception;
        }

        $tersimpan = DB::transaction(function () use ($request, $id, $data) {
            $kost = Kost::whereKey($id)->lockForUpdate()->firstOrFail();
            if ($kost->status_kost !== 'terverifikasi') {
                return false;
            }

            PengajuanSurvei::create([
                'id_pengguna' => $request->user()->id_pengguna,
                'id_kost' => $kost->id_kost,
                'tanggal_survei' => $data['tanggal_survei'],
                'jam_survei' => $data['jam_survei'],
                'catatan' => $data['catatan'] ?? null,
                'status_pengajuan' => 'menunggu',
            ]);

            return true;
        });

        if (! $tersimpan) {
            return redirect()->route('mahasiswa.survei.index')->with('gagal', 'Kost tidak menerima pengajuan survei baru.');
        }

        return redirect()->route('mahasiswa.survei.index')->with('sukses', 'Pengajuan survei berhasil dikirim.');
    }

    public function batalkan(Request $request, int $id)
    {
        $survei = PengajuanSurvei::where('id_pengguna', $request->user()->id_pengguna)
            ->whereKey($id)
            ->firstOrFail();

        $hariIni = Carbon::now('Asia/Jakarta')->toDateString();

        if (! in_array($survei->status_pengajuan, ['menunggu', 'disetujui'], true)) {
            return redirect()->route('mahasiswa.survei.index')->with('gagal', 'Pengajuan survei ini tidak dapat dibatalkan.');
        }

        if ($survei->status_pengajuan === 'disetujui' && $survei->tanggal_survei < $hariIni) {
            return redirect()->route('mahasiswa.survei.index')->with('gagal', 'Jadwal survei yang sudah lewat tidak dapat dibatalkan.');
        }

        $berubah = PengajuanSurvei::whereKey($survei->id_survei)
            ->where('id_pengguna', $request->user()->id_pengguna)
            ->whereIn('status_pengajuan', ['menunggu', 'disetujui'])
            ->update(['status_pengajuan' => 'dibatalkan']);

        if (! $berubah) {
            return redirect()->route('mahasiswa.survei.index')->with('gagal', 'Status survei sudah berubah.');
        }

        return redirect()->route('mahasiswa.survei.index')->with('sukses', 'Pengajuan survei berhasil dibatalkan.');
    }
}
