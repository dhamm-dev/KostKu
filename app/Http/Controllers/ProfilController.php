<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        $pengguna = $request->user();
        $layout = $pengguna->peran === 'mahasiswa' ? 'layouts.publik' : 'layouts.admin';

        return view('profil.edit', compact('pengguna', 'layout'));
    }

    public function update(Request $request)
    {
        $pengguna = $request->user();

        $nomorBersih = preg_replace('/[\s\-]+/', '', (string) $request->input('nomor_telepon', ''));
        $request->merge(['nomor_telepon' => $nomorBersih]);

        $data = $request->validate([
            'nama_pengguna' => ['required', 'string', 'min:3', 'max:100', 'regex:/^[\p{L}\s.\'-]+$/u'],
            'nomor_telepon' => ['required', 'string', 'max:20', 'regex:/^(?:\+62|62|0)8[1-9][0-9]{7,11}$/'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password' => ['nullable', 'string', 'min:5', 'confirmed', function ($attribute, $value, $fail) {
                if (is_string($value) && strlen($value) > 72) {
                    $fail('Kata sandi maksimal 72 byte.');
                }
            }],
        ], [
            'nama_pengguna.required' => 'Nama asli wajib diisi.',
            'nama_pengguna.min' => 'Nama asli minimal 3 karakter.',
            'nama_pengguna.max' => 'Nama asli maksimal 100 karakter.',
            'nama_pengguna.regex' => 'Nama asli hanya boleh berisi huruf, spasi, titik, apostrof, atau tanda hubung.',
            'nomor_telepon.required' => 'Nomor HP wajib diisi.',
            'nomor_telepon.max' => 'Nomor HP maksimal 20 karakter.',
            'nomor_telepon.regex' => 'Format nomor HP tidak valid. Gunakan awalan 08 atau +628 (10–15 digit).',
            'foto_profil.image' => 'Foto profil harus berupa gambar.',
            'foto_profil.mimes' => 'Foto profil harus berformat JPG, JPEG, PNG, atau WebP.',
            'foto_profil.max' => 'Ukuran foto profil maksimal 2 MB.',
            'password.min' => 'Kata sandi baru minimal 5 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $perubahan = [
            'nama_pengguna' => trim($data['nama_pengguna']),
            'nomor_telepon' => $data['nomor_telepon'],
        ];

        if ($request->hasFile('foto_profil')) {
            $lokasiBaru = $request->file('foto_profil')->store('foto-profil', 'public');
            if ($lokasiBaru !== false) {
                if ($pengguna->foto_profil && Storage::disk('public')->exists($pengguna->foto_profil)) {
                    Storage::disk('public')->delete($pengguna->foto_profil);
                }
                $perubahan['foto_profil'] = $lokasiBaru;
            }
        }

        if (! empty($data['password'])) {
            $perubahan['password'] = Hash::make($data['password']);
        }

        $pengguna->update($perubahan);

        return redirect()->route('profil.edit')->with('sukses', 'Profil berhasil diperbarui.');
    }
}
