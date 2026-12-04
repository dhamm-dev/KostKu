<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Kost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class KostController extends Controller
{
    public function index(Request $request)
    {
        $daftarKost = Kost::where('id_pengguna', $request->user()->id_pengguna)->orderByDesc('id_kost')->get();
        foreach ($daftarKost as $kost) {
            $kost->jarak_tampil = $this->formatJarak($kost->jarak_km);
        }

        return view('pemilik.kost.index', compact('daftarKost'));
    }

    public function create()
    {
        return view('pemilik.kost.form', [
            'kost' => new Kost,
            'fasilitas' => Fasilitas::orderBy('nama_fasilitas')->get(),
            'fasilitasTerpilih' => [],
            'jarakMeter' => null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, false);
        if (DB::connection()->transactionLevel() > 0) {
            return redirect()->back()->withInput($request->except('foto'))->with('gagal', 'Kost belum dapat disimpan karena ada transaksi database lain. Silakan coba lagi.');
        }
        $berkasBaru = [];
        $gagalSimpanFoto = false;
        $siapCommit = false;
        $transaksi = DB::connection();

        try {
            DB::transaction(function () use ($request, $data, &$berkasBaru, &$gagalSimpanFoto, &$siapCommit) {
                $this->kunciFasilitas($data['fasilitas']);
                $kost = Kost::create([
                    'id_pengguna' => $request->user()->id_pengguna,
                    'nama_kost' => $data['nama_kost'],
                    'kategori' => $data['kategori'],
                    'alamat' => $data['alamat'],
                    'jarak_km' => $data['jarak_meter'] / 1000,
                    'harga_bulanan' => $data['harga_bulanan'],
                    'jumlah_kamar' => $data['jumlah_kamar'],
                    'kamar_tersedia' => $data['jumlah_kamar'],
                    'deskripsi' => $data['deskripsi'],
                    'status_kost' => 'menunggu',
                ]);

                $kost->fasilitas()->sync($data['fasilitas']);
                foreach ($request->file('foto') as $nomor => $foto) {
                    // Catat path sebelum menulis agar file parsial ikut dibersihkan.
                    $lokasi = 'foto-kost/'.$foto->hashName();
                    $berkasBaru[] = $lokasi;
                    try {
                        $tersimpan = $foto->storeAs('foto-kost', basename($lokasi), 'public');
                    } catch (Throwable $exception) {
                        $gagalSimpanFoto = true;
                        throw $exception;
                    }
                    if ($tersimpan === false) {
                        $gagalSimpanFoto = true;
                        throw new \RuntimeException('Foto tidak dapat disimpan.');
                    }
                    $kost->foto()->create(['lokasi_berkas' => $lokasi, 'foto_utama' => $nomor === (int) $data['foto_utama_baru'] - 1]);
                }
                // Setelah titik ini, hasil commit yang gagal diterima bisa tidak pasti.
                $siapCommit = true;
            });
        } catch (Throwable $exception) {
            if ($siapCommit || $transaksi->transactionLevel() !== 0 || ! ($transaksi->getRawPdo() instanceof \PDO) || $transaksi->getRawPdo()->inTransaction()) {
                Log::error('Hasil penyimpanan kost tidak pasti; berkas baru dipertahankan.', ['exception' => $exception, 'berkas' => $berkasBaru]);
                DB::purge();
                return redirect()->route('pemilik.kost.index')->with('gagal', 'Hasil penyimpanan kost belum dapat dipastikan. Periksa daftar kost sebelum mencoba kembali.');
            }
            $bersih = $this->bersihkanBerkasBaru($berkasBaru);
            if (! $bersih) {
                Log::error('Penyimpanan kost dibatalkan dan sebagian berkas baru belum dibersihkan.', ['exception' => $exception]);
                return redirect()->back()->withInput($request->except('foto'))->with('gagal', 'Kost tidak tersimpan dan sebagian berkas baru gagal dibersihkan. Hubungi pengelola sistem.');
            }
            if ($gagalSimpanFoto) {
                Log::warning('Penyimpanan kost dibatalkan karena foto gagal disimpan.', ['exception' => $exception]);
                return redirect()->back()->withInput($request->except('foto'))->with('gagal', 'Kost tidak tersimpan karena foto gagal disimpan. Silakan coba lagi.');
            }
            throw $exception;
        }

        return redirect()->route('pemilik.kost.index')->with('sukses', 'Kost berhasil didaftarkan dan menunggu verifikasi.');
    }

    public function edit(Request $request, int $id)
    {
        $kost = $this->kostMilik($request, $id)->load(['foto', 'fasilitas']);

        return view('pemilik.kost.form', [
            'kost' => $kost,
            'fasilitas' => Fasilitas::orderBy('nama_fasilitas')->get(),
            'fasilitasTerpilih' => $kost->fasilitas->pluck('id_fasilitas')->all(),
            'jarakMeter' => (int) round((float) $kost->jarak_km * 1000),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $this->kostMilik($request, $id);
        $data = $this->validasi($request, true);
        if (DB::connection()->transactionLevel() > 0) {
            return redirect()->back()->withInput($request->except('foto'))->with('gagal', 'Perubahan kost belum dapat disimpan karena ada transaksi database lain. Silakan coba lagi.');
        }
        $berkasBaru = [];
        $gagalSimpanFoto = false;
        $siapCommit = false;
        $transaksi = DB::connection();

        try {
            DB::transaction(function () use ($request, $id, $data, &$berkasBaru, &$gagalSimpanFoto, &$siapCommit) {
                // Kunci baris agar pilihan foto utama tidak bertabrakan dengan perubahan lain.
                $kost = Kost::where('id_pengguna', $request->user()->id_pengguna)->whereKey($id)->lockForUpdate()->firstOrFail();
                // Tolak nilai formulir lama sebelum memperbarui data atau foto.
                if ((int) $data['kamar_tersedia_awal'] !== (int) $kost->kamar_tersedia) {
                    throw ValidationException::withMessages(['kamar_tersedia' => 'Kamar tersedia sudah berubah. Muat ulang dan periksa data terbaru.']);
                }
                // Kunci fasilitas lama dan baru secara terurut sebelum sync.
                $fasilitasLama = $kost->fasilitas()->pluck('fasilitas.id_fasilitas')->all();
                $this->kunciFasilitas($data['fasilitas'], $fasilitasLama);
                $fotoLama = $kost->foto()->get();
                $hapus = collect($data['hapus_foto'] ?? [])->map(fn ($nilai) => (int) $nilai)->unique();

                if ($hapus->diff($fotoLama->pluck('id_foto'))->isNotEmpty()) {
                    throw ValidationException::withMessages(['hapus_foto' => 'Foto yang dipilih tidak tersedia pada kost ini.']);
                }

                $sisa = $fotoLama->whereNotIn('id_foto', $hapus)->values();
                $fotoBaru = $request->file('foto', []);
                $utama = $data['foto_utama'];
                $utamaLama = ctype_digit($utama) ? $sisa->firstWhere('id_foto', (int) $utama) : null;
                $nomorBaru = null;
                if ($utama === 'baru' && isset($data['foto_utama_baru'])) {
                    $calon = (int) $data['foto_utama_baru'] - 1;
                    if (array_key_exists($calon, $fotoBaru)) {
                        $nomorBaru = $calon;
                    }
                }

                if ($sisa->count() + count($fotoBaru) < 1) {
                    throw ValidationException::withMessages(['foto' => 'Kost harus memiliki minimal satu foto.']);
                }
                if (! $utamaLama && $nomorBaru === null) {
                    throw ValidationException::withMessages(['foto_utama' => 'Pilih satu foto utama yang tidak dihapus atau foto baru yang diunggah.']);
                }

                $kost->update([
                    'nama_kost' => $data['nama_kost'],
                    'kategori' => $data['kategori'],
                    'alamat' => $data['alamat'],
                    'jarak_km' => $data['jarak_meter'] / 1000,
                    'harga_bulanan' => $data['harga_bulanan'],
                    'jumlah_kamar' => $data['jumlah_kamar'],
                    'kamar_tersedia' => $data['kamar_tersedia'],
                    'deskripsi' => $data['deskripsi'],
                ]);
                $kost->fasilitas()->sync($data['fasilitas']);

                foreach ($fotoLama as $foto) {
                    if ($hapus->contains($foto->id_foto)) {
                        $foto->delete();
                    } else {
                        $foto->update(['foto_utama' => $utamaLama && $foto->id_foto === $utamaLama->id_foto]);
                    }
                }

                foreach ($fotoBaru as $nomor => $foto) {
                    $lokasi = 'foto-kost/'.$foto->hashName();
                    $berkasBaru[] = $lokasi;
                    try {
                        $tersimpan = $foto->storeAs('foto-kost', basename($lokasi), 'public');
                    } catch (Throwable $exception) {
                        $gagalSimpanFoto = true;
                        throw $exception;
                    }
                    if ($tersimpan === false) {
                        $gagalSimpanFoto = true;
                        throw new \RuntimeException('Foto tidak dapat disimpan.');
                    }
                    $kost->foto()->create(['lokasi_berkas' => $lokasi, 'foto_utama' => $nomorBaru === $nomor]);
                }
                $siapCommit = true;
            });
        } catch (Throwable $exception) {
            if ($siapCommit || $transaksi->transactionLevel() !== 0 || ! ($transaksi->getRawPdo() instanceof \PDO) || $transaksi->getRawPdo()->inTransaction()) {
                Log::error('Hasil perubahan kost tidak pasti; berkas baru dipertahankan.', ['exception' => $exception, 'berkas' => $berkasBaru]);
                DB::purge();
                return redirect()->route('pemilik.kost.index')->with('gagal', 'Hasil perubahan kost belum dapat dipastikan. Periksa data kost sebelum mencoba kembali.');
            }
            $bersih = $this->bersihkanBerkasBaru($berkasBaru);
            if (! $bersih) {
                Log::error('Perubahan kost dibatalkan dan sebagian berkas baru belum dibersihkan.', ['exception' => $exception]);
                return redirect()->back()->withInput($request->except('foto'))->with('gagal', 'Perubahan tidak tersimpan dan sebagian berkas baru gagal dibersihkan. Hubungi pengelola sistem.');
            }
            if ($gagalSimpanFoto) {
                Log::warning('Perubahan kost dibatalkan karena foto gagal disimpan.', ['exception' => $exception]);
                return redirect()->back()->withInput($request->except('foto'))->with('gagal', 'Perubahan tidak tersimpan karena foto gagal disimpan. Silakan coba lagi.');
            }
            throw $exception;
        }

        // File foto lama tetap di penyimpanan sesuai keputusan pengelola.
        return redirect()->route('pemilik.kost.index')->with('sukses', 'Data kost berhasil diubah.');
    }

    public function nonaktifkan(Request $request, int $id)
    {
        $kost = $this->kostMilik($request, $id);
        $berubah = Kost::whereKey($kost->id_kost)->where('id_pengguna', $request->user()->id_pengguna)->where('status_kost', 'terverifikasi')->update(['status_kost' => 'nonaktif']);
        abort_unless($berubah, 403);

        return redirect()->route('pemilik.kost.index')->with('sukses', 'Kost dinonaktifkan.');
    }

    public function ajukanAktivasi(Request $request, int $id)
    {
        $kost = $this->kostMilik($request, $id);
        $berubah = Kost::whereKey($kost->id_kost)->where('id_pengguna', $request->user()->id_pengguna)->where('status_kost', 'nonaktif')->update(['status_kost' => 'menunggu']);
        abort_unless($berubah, 403);

        return redirect()->route('pemilik.kost.index')->with('sukses', 'Permintaan aktivasi menunggu verifikasi admin.');
    }

    private function kunciFasilitas(array $idFasilitas, array $idLama = []): void
    {
        // Kunci baris fasilitas sampai relasinya selesai disimpan.
        $semua = array_values(array_unique(array_map('intval', array_merge($idFasilitas, $idLama))));
        sort($semua);
        $tersedia = Fasilitas::whereIn('id_fasilitas', $semua)->orderBy('id_fasilitas')->lockForUpdate()->pluck('id_fasilitas')->all();
        if (array_diff(array_map('intval', $idFasilitas), $tersedia)) {
            throw ValidationException::withMessages(['fasilitas' => 'Fasilitas yang dipilih sudah tidak tersedia. Silakan pilih kembali.']);
        }
    }

    private function bersihkanBerkasBaru(array $berkas): bool
    {
        try {
            if ($berkas && ! Storage::disk('public')->delete($berkas)) {
                Log::warning('Berkas foto baru gagal dibersihkan setelah transaksi dibatalkan.', ['berkas' => $berkas]);
                return false;
            }
        } catch (Throwable $exception) {
            report($exception);
            Log::warning('Berkas foto baru gagal dibersihkan setelah transaksi dibatalkan.', ['berkas' => $berkas]);
            return false;
        }

        return true;
    }

    private function kostMilik(Request $request, int $id): Kost
    {
        return Kost::where('id_pengguna', $request->user()->id_pengguna)->whereKey($id)->firstOrFail();
    }

    private function validasi(Request $request, bool $ubah): array
    {
        $aturan = [
            'nama_kost' => ['required', 'string', 'max:100'],
            'kategori' => ['required', Rule::in(['putra', 'putri', 'campur'])],
            'alamat' => ['bail', 'required', 'string', function ($attribute, $value, $fail) {
                if (strlen($value) > 65535) {
                    $fail('Alamat maksimal 65.535 byte.');
                }
            }],
            'jarak_meter' => ['required', 'integer', 'min:0', 'max:999999'],
            'harga_bulanan' => ['required', 'numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'],
            'jumlah_kamar' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'deskripsi' => ['bail', 'required', 'string', function ($attribute, $value, $fail) {
                if (strlen($value) > 65535) {
                    $fail('Deskripsi maksimal 65.535 byte.');
                }
            }],
            'fasilitas' => ['required', 'array', 'min:1'],
            'fasilitas.*' => ['required', 'integer', 'distinct', Rule::exists('fasilitas', 'id_fasilitas')],
            'foto' => [$ubah ? 'nullable' : 'required', 'array', 'min:1', 'max:3', function ($attribute, $value, $fail) use ($request) {
                if ($request->input('foto') !== null || ! is_array($request->file('foto', []))) {
                    $fail('Foto harus dikirim sebagai daftar berkas gambar.');
                }
            }],
            'foto.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        if ($ubah) {
            $aturan['kamar_tersedia'] = ['required', 'integer', 'min:0', 'lte:jumlah_kamar'];
            $aturan['kamar_tersedia_awal'] = ['required', 'integer', 'min:0', 'max:2147483647'];
            $aturan['hapus_foto'] = ['nullable', 'array'];
            $aturan['hapus_foto.*'] = ['required', 'integer', 'distinct'];
            $aturan['foto_utama'] = ['required', 'string'];
            $aturan['foto_utama_baru'] = ['nullable', 'integer', 'min:1'];
        } else {
            $aturan['foto_utama_baru'] = ['required', 'integer', 'min:1'];
        }

        $data = $request->validate($aturan, [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'numeric' => ':attribute harus berupa angka.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'array' => ':attribute harus berupa daftar.',
            'min' => ':attribute belum memenuhi batas minimum.',
            'max' => ':attribute melebihi batas maksimum.',
            'in' => ':attribute yang dipilih tidak valid.',
            'exists' => ':attribute yang dipilih tidak tersedia.',
            'distinct' => ':attribute tidak boleh dipilih lebih dari sekali.',
            'decimal' => ':attribute maksimal dua angka di belakang koma.',
            'lte' => ':attribute tidak boleh melebihi jumlah kamar.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat jpg, jpeg, png, atau webp.',
            'foto.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
            'foto.*.uploaded' => 'Foto gagal diunggah. Pastikan ukuran setiap foto tidak melebihi 2 MB.',
            'foto.max' => 'Maksimal 3 foto dapat diunggah dalam satu pengiriman.',
        ], [
            'nama_kost' => 'Nama kost', 'kategori' => 'Kategori', 'alamat' => 'Alamat',
            'jarak_meter' => 'Jarak', 'harga_bulanan' => 'Harga bulanan',
            'jumlah_kamar' => 'Jumlah kamar', 'kamar_tersedia' => 'Kamar tersedia', 'kamar_tersedia_awal' => 'Kamar tersedia awal',
            'deskripsi' => 'Deskripsi', 'fasilitas' => 'Fasilitas', 'fasilitas.*' => 'Fasilitas',
            'foto' => 'Foto', 'foto.*' => 'Foto', 'foto_utama' => 'Foto utama',
            'foto_utama_baru' => 'Foto utama', 'hapus_foto' => 'Foto yang dihapus',
            'hapus_foto.*' => 'Foto yang dihapus',
        ]);

        if (! $ubah && ! array_key_exists((int) $data['foto_utama_baru'] - 1, $request->file('foto', []))) {
            throw ValidationException::withMessages(['foto_utama_baru' => 'Pilih satu foto utama dari foto yang diunggah.']);
        }

        return $data;
    }

    private function formatJarak($jarakKm): string
    {
        $meter = (int) round((float) $jarakKm * 1000);
        if ($meter < 1000) {
            return $meter.' m';
        }

        return rtrim(rtrim(number_format($meter / 1000, 3, ',', ''), '0'), ',').' km';
    }
}
