<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class FasilitasController extends Controller
{
    private const IKON = [
        'bootstrap/icons/snow.svg' => 'AC',
        'bootstrap/icons/wifi.svg' => 'Wi-Fi',
        'lucide/icons/bath.svg' => 'Kamar mandi dalam',
        'lucide/icons/bed-double.svg' => 'Kasur',
        'bootstrap/icons/door-closed.svg' => 'Lemari',
        'bootstrap/icons/lamp.svg' => 'Meja belajar',
        'bootstrap/icons/fan.svg' => 'Kipas angin',
        'lucide/icons/refrigerator.svg' => 'Kulkas',
    ];

    public function index()
    {
        $fasilitas = Fasilitas::orderBy('nama_fasilitas')->get();
        $ikonTersedia = self::IKON;

        return view('admin.fasilitas.index', compact('fasilitas', 'ikonTersedia'));
    }

    public function create()
    {
        return view('admin.fasilitas.form', ['fasilitas' => new Fasilitas, 'ikonTersedia' => self::IKON]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        try {
            Fasilitas::create($data);
        } catch (UniqueConstraintViolationException $exception) {
            $this->tanganiNamaGanda($exception);
        }

        return redirect()->route('admin.fasilitas.index')->with('sukses', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Fasilitas $fasilitas)
    {
        return view('admin.fasilitas.form', ['fasilitas' => $fasilitas, 'ikonTersedia' => self::IKON]);
    }

    public function update(Request $request, Fasilitas $fasilitas)
    {
        $data = $this->validasi($request, $fasilitas);
        try {
            $fasilitas->update($data);
        } catch (UniqueConstraintViolationException $exception) {
            $this->tanganiNamaGanda($exception);
        }

        return redirect()->route('admin.fasilitas.index')->with('sukses', 'Fasilitas berhasil diubah.');
    }

    public function destroy(Fasilitas $fasilitas)
    {
        if ($fasilitas->kost()->exists()) {
            return redirect()->route('admin.fasilitas.index')->with('gagal', 'Fasilitas tidak dapat dihapus karena masih digunakan kost.');
        }

        try {
            $fasilitas->delete();
        } catch (QueryException $exception) {
            // Foreign key tetap melindungi jika fasilitas dipakai setelah pemeriksaan.
            if (($exception->errorInfo[1] ?? null) !== 1451) {
                throw $exception;
            }

            return redirect()->route('admin.fasilitas.index')->with('gagal', 'Fasilitas tidak dapat dihapus karena masih digunakan kost.');
        }

        return redirect()->route('admin.fasilitas.index')->with('sukses', 'Fasilitas berhasil dihapus.');
    }

    private function validasi(Request $request, ?Fasilitas $fasilitas = null): array
    {
        return $request->validate([
            'nama_fasilitas' => ['required', 'string', 'max:100', Rule::unique('fasilitas', 'nama_fasilitas')->ignore($fasilitas?->id_fasilitas, 'id_fasilitas')],
            'ikon' => ['nullable', 'string', 'max:50', Rule::in(array_keys(self::IKON))],
        ], [
            'nama_fasilitas.required' => 'Nama fasilitas wajib diisi.',
            'nama_fasilitas.string' => 'Nama fasilitas harus berupa teks.',
            'nama_fasilitas.max' => 'Nama fasilitas maksimal 100 karakter.',
            'nama_fasilitas.unique' => 'Nama fasilitas sudah digunakan.',
            'ikon.string' => 'Ikon harus berupa teks.',
            'ikon.max' => 'Nama ikon maksimal 50 karakter.',
            'ikon.in' => 'Pilih ikon yang tersedia.',
        ]);
    }

    private function tanganiNamaGanda(UniqueConstraintViolationException $exception): never
    {
        if ($exception->index !== 'fasilitas_nama_fasilitas_unique') {
            throw $exception;
        }

        throw ValidationException::withMessages(['nama_fasilitas' => 'Nama fasilitas sudah digunakan.']);
    }
}
