<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Kost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class KostController extends Controller
{
    public function index(Request $request)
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

        // Request GET tidak diarahkan kembali agar parameter salah tidak menyebabkan loop.
        $filter = $validator->fails() ? [] : $request->validate($aturan, $pesan, $atribut);
        if (isset($filter['harga_min'], $filter['harga_max']) && (float) $filter['harga_max'] < (float) $filter['harga_min']) {
            $validator->errors()->add('harga_max', 'Harga maksimum tidak boleh kurang dari harga minimum.');
        }
        if ($validator->errors()->isNotEmpty()) {
            $filter = [];
        }

        $query = Kost::query()
            ->whereIn('status_kost', ['terverifikasi', 'nonaktif'])
            ->with(['foto' => fn ($q) => $q->where('foto_utama', 1)]);

        if (isset($filter['cari']) && $filter['cari'] !== '') {
            // Escape wildcard LIKE agar teks yang dicari tetap literal.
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

        $daftarKost = $query->orderByDesc('dibuat_pada')->orderByDesc('id_kost')->paginate(9)->withQueryString();
        $fasilitas = Fasilitas::orderBy('nama_fasilitas')->get();

        $pesanFilter = $validator->errors();

        return view('mahasiswa.kost.index', compact('daftarKost', 'fasilitas', 'filter', 'pesanFilter'));
    }

    public function show(int $id)
    {
        $kost = Kost::with(['foto', 'fasilitas', 'ulasan.pengguna'])
            ->whereIn('status_kost', ['terverifikasi', 'nonaktif'])
            ->whereKey($id)
            ->firstOrFail();

        $meter = (int) round((float) $kost->jarak_km * 1000);
        $jarak = $meter < 1000 ? $meter.' m' : rtrim(rtrim(number_format($meter / 1000, 3, ',', ''), '0'), ',').' km';

        return view('mahasiswa.kost.show', compact('kost', 'jarak'));
    }
}
