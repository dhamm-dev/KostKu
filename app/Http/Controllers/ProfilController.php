<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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
            'password.min' => 'Kata sandi baru minimal 5 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $perubahan = [
            'nama_pengguna' => trim($data['nama_pengguna']),
            'nomor_telepon' => $data['nomor_telepon'],
        ];

        if (! empty($data['password'])) {
            $perubahan['password'] = Hash::make($data['password']);
        }

        $pengguna->update($perubahan);

        return redirect()->route('profil.edit')->with('sukses', 'Profil berhasil diperbarui.');
    }
}
