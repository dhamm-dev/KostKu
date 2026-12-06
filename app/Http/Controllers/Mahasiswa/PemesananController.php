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
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PemesananController extends Controller
{
    public const METODE_PEMBAYARAN = [
        'Transfer Bank BCA' => [
            'kategori' => 'Transfer Bank',
            'nama' => 'Bank BCA',
            'nomor' => '1234 5678 90',
            'atas_nama' => 'KOSTKU Indonesia',
            'instruksi' => 'Transfer ke rekening BCA di atas sesuai nominal tagihan, lalu unggah bukti transfer.',
        ],
        'Transfer Bank BRI' => [
            'kategori' => 'Transfer Bank',
            'nama' => 'Bank BRI',
            'nomor' => '0098 0100 2345 501',
            'atas_nama' => 'KOSTKU Indonesia',
            'instruksi' => 'Transfer ke rekening BRI di atas sesuai nominal tagihan, lalu unggah bukti transfer.',
        ],
        'Transfer Bank BNI' => [
            'kategori' => 'Transfer Bank',
            'nama' => 'Bank BNI',
            'nomor' => '0876 5432 10',
            'atas_nama' => 'KOSTKU Indonesia',
            'instruksi' => 'Transfer ke rekening BNI di atas sesuai nominal tagihan, lalu unggah bukti transfer.',
        ],
        'Transfer Bank Mandiri' => [
            'kategori' => 'Transfer Bank',
            'nama' => 'Bank Mandiri',
            'nomor' => '1370 0123 4567 8',
            'atas_nama' => 'KOSTKU Indonesia',
            'instruksi' => 'Transfer ke rekening Mandiri di atas sesuai nominal tagihan, lalu unggah bukti transfer.',
        ],
        'GoPay' => [
            'kategori' => 'E-Money',
            'nama' => 'GoPay',
            'nomor' => '0812-3456-7890',
            'atas_nama' => 'KOSTKU Pay',
            'instruksi' => 'Buka aplikasi Gojek, pilih Bayar/Transfer ke nomor GoPay di atas, lalu unggah tangkapan layar bukti berhasil.',
        ],
        'OVO' => [
            'kategori' => 'E-Money',
            'nama' => 'OVO',
            'nomor' => '0812-3456-7890',
            'atas_nama' => 'KOSTKU Pay',
            'instruksi' => 'Buka aplikasi OVO, pilih Transfer ke sesama OVO dengan nomor di atas, lalu unggah bukti transaksi.',
        ],
        'DANA' => [
            'kategori' => 'E-Money',
            'nama' => 'DANA',
            'nomor' => '0812-3456-7890',
            'atas_nama' => 'KOSTKU Pay',
            'instruksi' => 'Buka aplikasi DANA, pilih Kirim ke nomor di atas, lalu unggah bukti pembayaran berhasil.',
        ],
        'ShopeePay' => [
            'kategori' => 'E-Money',
            'nama' => 'ShopeePay',
            'nomor' => '0812-3456-7890',
            'atas_nama' => 'KOSTKU Pay',
            'instruksi' => 'Buka aplikasi Shopee, pilih ShopeePay Transfer ke nomor di atas, lalu unggah bukti pembayaran.',
        ],
    ];

    public function index(Request $request)
    {
        $daftarPemesanan = Pemesanan::with(['kost.pengguna', 'ulasan'])
            ->where('id_pengguna', $request->user()->id_pengguna)
            ->orderByDesc('id_pemesanan')
            ->get();

        return view('mahasiswa.pemesanan.index', compact('daftarPemesanan'));
    }

    public function show(Request $request, int $id)
    {
        $pemesanan = Pemesanan::with(['kost.pengguna', 'ulasan'])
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

        $daftarMetode = self::METODE_PEMBAYARAN;

        return view('mahasiswa.pemesanan.show', compact('pemesanan', 'langkah', 'tahapAktif', 'daftarMetode'));
    }

    public function unggahBukti(Request $request, int $id)
    {
        $pemesanan = Pemesanan::where('id_pengguna', $request->user()->id_pengguna)
            ->whereKey($id)->firstOrFail();

        if ($pemesanan->status_pemesanan !== 'menunggu_pembayaran') {
            return redirect()->route('mahasiswa.pemesanan.show', $id)->with('gagal', 'Pembayaran hanya dapat dikirim saat menunggu pembayaran.');
        }

        if ($request->has('bukti_sebelumnya') && $request->input('bukti_sebelumnya') !== $pemesanan->bukti_pembayaran) {
            return redirect()->route('mahasiswa.pemesanan.show', $id)->with('gagal', 'Bukti sudah berubah. Muat ulang dan periksa data terbaru.');
        }

        $data = $request->validate([
            'metode_pembayaran' => ['required', 'string', Rule::in(array_keys(self::METODE_PEMBAYARAN))],
            'bukti_pembayaran' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'bukti_sebelumnya' => ['present', 'nullable', 'string', 'max:255'],
        ], [
            'metode_pembayaran.required' => 'Pilih metode pembayaran (Bank atau E-Money) terlebih dahulu.',
            'metode_pembayaran.in' => 'Metode pembayaran yang dipilih tidak valid.',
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
            ->update([
                'metode_pembayaran' => $data['metode_pembayaran'],
                'bukti_pembayaran' => $lokasi,
                'status_pemesanan' => 'menunggu_validasi',
            ]);

        if (! $berubah) {
            if (! Storage::disk('local')->delete($lokasi)) {
                Log::warning('Berkas bukti yang gagal terhubung belum dapat dibersihkan.', ['lokasi' => $lokasi]);
                return redirect()->route('mahasiswa.pemesanan.show', $id)->with('gagal', 'Status berubah dan berkas gagal dibersihkan. Hubungi pengelola.');
            }
            return redirect()->route('mahasiswa.pemesanan.show', $id)->with('gagal', 'Status pemesanan sudah berubah. Bukti tidak dikirim.');
        }

        return redirect()->route('mahasiswa.pemesanan.show', $id)->with('sukses', 'Pembayaran via '.$data['metode_pembayaran'].' dan bukti berhasil dikirim. Menunggu validasi admin.');
    }

    public function batalkan(Request $request, int $id)
    {
        $pemesanan = Pemesanan::where('id_pengguna', $request->user()->id_pengguna)
            ->whereKey($id)->firstOrFail();

        if (! in_array($pemesanan->status_pemesanan, ['menunggu_respon', 'menunggu_pembayaran', 'menunggu_validasi'], true)) {
            return redirect()->route('mahasiswa.pemesanan.show', $id)->with('gagal', 'Pemesanan yang sudah dibayar, ditolak, atau dibatalkan tidak dapat dibatalkan.');
        }

        $berubah = Pemesanan::whereKey($pemesanan->id_pemesanan)
            ->where('id_pengguna', $request->user()->id_pengguna)
            ->whereIn('status_pemesanan', ['menunggu_respon', 'menunggu_pembayaran', 'menunggu_validasi'])
            ->update(['status_pemesanan' => 'dibatalkan']);

        if (! $berubah) {
            return redirect()->route('mahasiswa.pemesanan.show', $id)->with('gagal', 'Status pemesanan sudah berubah.');
        }

        return redirect()->route('mahasiswa.pemesanan.index')->with('sukses', 'Pemesanan kamar berhasil dibatalkan.');
    }

    public function create(int $id)
    {
        $kost = Kost::with(['foto', 'pengguna'])->whereKey($id)->firstOrFail();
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
            $kost = Kost::whereKey($id)->lockForUpdate()->firstOrFail();
            if ($kost->status_kost !== 'terverifikasi' || $kost->kamar_tersedia < 1) {
                return 'tidak_tersedia';
            }

            $hargaSen = (int) round((float) $kost->harga_bulanan * 100);
            $totalSen = $hargaSen * (int) $data['durasi_bulan'];
            if ($totalSen > 999999999999) {
                return 'terlalu_besar';
            }

            $totalBiaya = intdiv($totalSen, 100).'.'.str_pad((string) ($totalSen % 100), 2, '0', STR_PAD_LEFT);

            $pemesanan = Pemesanan::create([
                'id_pengguna' => $request->user()->id_pengguna,
                'id_kost' => $kost->id_kost,
                'tanggal_mulai' => $data['tanggal_mulai'],
                'durasi_bulan' => $data['durasi_bulan'],
                'total_biaya' => $totalBiaya,
                'bukti_pembayaran' => null,
                'status_pemesanan' => 'menunggu_respon',
            ]);

            return $pemesanan;
        });

        if ($hasil === 'tidak_tersedia') {
            return redirect()->route('mahasiswa.pemesanan.index')->with('gagal', 'Kost tidak menerima pemesanan atau kamar sudah penuh.');
        }
        if ($hasil === 'terlalu_besar') {
            return redirect()->route('mahasiswa.pemesanan.create', $id)->withInput()->with('gagal', 'Total biaya terlalu besar untuk disimpan.');
        }

        return redirect()->route('mahasiswa.pemesanan.show', $hasil->id_pemesanan)->with('sukses', 'Pemesanan berhasil dikirim. Menunggu persetujuan pemilik kost.');
    }
}
