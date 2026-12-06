<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Kost;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class KostController extends Controller
{
    public function cari(Request $request)
    {
        return $this->index($request, true);
    }

    public function index(Request $request, bool $paksaHasil = false)
    {
        $aturan = [
            'cari' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', Rule::in(['putra', 'putri', 'campur'])],
            'harga_min' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'harga_max' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'jarak_meter' => ['nullable', 'integer', 'min:0', 'max:999999'],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['required', 'integer', 'distinct', Rule::exists('fasilitas', 'id_fasilitas')],
            'tersedia' => ['nullable', 'boolean'],
        ];
        $pesan = [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'array' => ':attribute harus berupa daftar.',
            'numeric' => ':attribute harus berupa angka.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'min' => ':attribute tidak boleh kurang dari batas minimum.',
            'max' => ':attribute melebihi batas maksimum.',
            'in' => ':attribute yang dipilih tidak valid.',
            'exists' => ':attribute yang dipilih tidak tersedia.',
            'distinct' => ':attribute tidak boleh dipilih lebih dari sekali.',
            'boolean' => ':attribute tidak valid.',
            'gte' => ':attribute tidak boleh kurang dari harga minimum.',
        ];
        $atribut = [
            'cari' => 'Pencarian', 'kategori' => 'Kategori', 'harga_min' => 'Harga minimum',
            'harga_max' => 'Harga maksimum', 'jarak_meter' => 'Jarak',
            'fasilitas' => 'Fasilitas', 'fasilitas.*' => 'Fasilitas', 'tersedia' => 'Kamar tersedia',
        ];

        $validator = Validator::make($request->all(), $aturan, $pesan, $atribut);

        $filter = $validator->fails() ? [] : $request->validate($aturan, $pesan, $atribut);
        if (isset($filter['harga_min'], $filter['harga_max']) && (float) $filter['harga_max'] < (float) $filter['harga_min']) {
            $validator->errors()->add('harga_max', 'Harga maksimum tidak boleh kurang dari harga minimum.');
        }
        if ($validator->errors()->isNotEmpty()) {
            $filter = [];
        }

        $hasilPencarian = $paksaHasil || $request->query() !== [];
        $query = Kost::query()
            ->whereIn('status_kost', ['terverifikasi', 'nonaktif'])
            ->with(['foto' => fn ($q) => $q->orderByDesc('foto_utama')->orderBy('id_foto')]);

        if (isset($filter['cari']) && $filter['cari'] !== '') {
            $cari = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filter['cari']);
            $query->where(function ($q) use ($cari) {
                $q->where('nama_kost', 'like', '%'.$cari.'%')
                    ->orWhere('alamat', 'like', '%'.$cari.'%');
            });
        }
        if (! empty($filter['kategori'])) {
            $query->where('kategori', $filter['kategori']);
        }
        if (isset($filter['harga_min'])) {
            $query->where('harga_bulanan', '>=', $filter['harga_min']);
        }
        if (isset($filter['harga_max'])) {
            $query->where('harga_bulanan', '<=', $filter['harga_max']);
        }
        if (isset($filter['jarak_meter'])) {
            $query->where('jarak_km', '<=', $filter['jarak_meter'] / 1000);
        }
        foreach ($filter['fasilitas'] ?? [] as $idFasilitas) {
            $query->whereHas('fasilitas', fn ($q) => $q->where('fasilitas.id_fasilitas', $idFasilitas));
        }
        if (! empty($filter['tersedia'])) {
            $query->where('kamar_tersedia', '>', 0);
        }

        $kostPilihan = $hasilPencarian ? collect() : (clone $query)->where('status_kost', 'terverifikasi')
            ->orderByDesc('dibuat_pada')->orderByDesc('id_kost')->limit(6)->get();
        $daftarKost = $query->orderByDesc('dibuat_pada')->orderByDesc('id_kost')->paginate(9)->withQueryString();

        foreach ($daftarKost->getCollection()->concat($kostPilihan) as $kost) {
            $foto = $kost->foto->first();
            $kost->foto_kartu = $foto ? asset('storage/'.$foto->lokasi_berkas) : asset('assets/img/placeholder-kost.svg');
            $meter = (int) round((float) $kost->jarak_km * 1000);
            $kost->jarak_kartu = $meter < 1000 ? $meter.' m' : rtrim(rtrim(number_format($meter / 1000, 3, ',', ''), '0'), ',').' km';
        }
        $fasilitas = Fasilitas::orderBy('nama_fasilitas')->get();

        $pesanFilter = $validator->errors();

        return view('mahasiswa.kost.index', compact('daftarKost', 'kostPilihan', 'fasilitas', 'filter', 'pesanFilter', 'hasilPencarian'));
    }

    public function show(int $id)
    {
        $kost = Kost::with([
            'pengguna',
            'foto' => fn ($q) => $q->orderByDesc('foto_utama')->orderBy('id_foto'),
            'fasilitas',
            'ulasan' => fn ($q) => $q->with('pengguna')->orderByDesc('id_ulasan'),
        ])
            ->whereIn('status_kost', ['terverifikasi', 'nonaktif'])
            ->whereKey($id)
            ->firstOrFail();

        $meter = (int) round((float) $kost->jarak_km * 1000);
        $jarak = $meter < 1000 ? $meter.' m' : rtrim(rtrim(number_format($meter / 1000, 3, ',', ''), '0'), ',').' km';
        $fotoUtama = $kost->foto->sortByDesc('foto_utama')->first();
        $ikonTersedia = ['bootstrap/icons/snow.svg', 'bootstrap/icons/wifi.svg', 'lucide/icons/bath.svg', 'lucide/icons/bed-double.svg', 'bootstrap/icons/door-closed.svg', 'bootstrap/icons/lamp.svg', 'bootstrap/icons/fan.svg', 'lucide/icons/refrigerator.svg'];
        foreach ($kost->fasilitas as $fasilitas) {
            $fasilitas->ikon_url = in_array($fasilitas->ikon, $ikonTersedia, true) ? asset('assets/ikon/'.$fasilitas->ikon) : null;
        }
        foreach ($kost->ulasan as $ulasan) {
            $ulasan->inisial = mb_strtoupper(mb_substr($ulasan->pengguna->nama_pengguna, 0, 1));
            $ulasan->tanggal_tampil = $ulasan->dibuat_pada->locale('id')->translatedFormat('d M Y');
        }

        $pemesananBisaDiulas = null;
        $sudahMengulas = false;
        if (auth()->check() && auth()->user()->peran === 'mahasiswa') {
            $idUser = auth()->user()->id_pengguna;
            $pemesananBisaDiulas = Pemesanan::where('id_pengguna', $idUser)
                ->where('id_kost', $kost->id_kost)
                ->where('status_pemesanan', 'dibayar')
                ->whereDoesntHave('ulasan')
                ->orderByDesc('id_pemesanan')
                ->first();

            if (! $pemesananBisaDiulas) {
                $sudahMengulas = Pemesanan::where('id_pengguna', $idUser)
                    ->where('id_kost', $kost->id_kost)
                    ->where('status_pemesanan', 'dibayar')
                    ->whereHas('ulasan')
                    ->exists();
            }
        }

        return view('mahasiswa.kost.show', compact('kost', 'jarak', 'fotoUtama', 'pemesananBisaDiulas', 'sudahMengulas'));
    }
}
