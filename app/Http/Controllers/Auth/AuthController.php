<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:100'],
            'password' => ['bail', 'required', 'string', function ($attribute, $value, $fail) {
                if (strlen($value) > 72) {
                    $fail('Kata sandi maksimal 72 byte.');
                }
            }],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 100 karakter.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Kata sandi harus berupa teks.',
        ]);

        if (! Auth::attempt($data)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        $request->session()->regenerate();

        // Kembali ke halaman tujuan sebelum login, misalnya detail kost.
        $tujuan = $this->tujuan(Auth::user()->peran)->getTargetUrl();

        return redirect()->intended($tujuan);
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama_pengguna' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:pengguna,email'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'password' => ['bail', 'required', 'string', 'min:5', function ($attribute, $value, $fail) {
                if (strlen($value) > 72) {
                    $fail('Kata sandi maksimal 72 byte.');
                }
            }],
            'peran' => ['required', Rule::in(['mahasiswa', 'pemilik'])],
        ], [
            'nama_pengguna.required' => 'Nama wajib diisi.',
            'nama_pengguna.string' => 'Nama harus berupa teks.',
            'nama_pengguna.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 100 karakter.',
            'email.unique' => 'Email sudah digunakan.',
            'nomor_telepon.required' => 'Nomor telepon wajib diisi.',
            'nomor_telepon.string' => 'Nomor telepon harus berupa teks.',
            'nomor_telepon.max' => 'Nomor telepon maksimal 20 karakter.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Kata sandi harus berupa teks.',
            'password.min' => 'Kata sandi minimal 5 karakter.',
            'peran.required' => 'Peran wajib dipilih.',
            'peran.in' => 'Peran yang dipilih tidak valid.',
        ]);

        $data['password'] = Hash::make($data['password']);

        try {
            $pengguna = Pengguna::create($data);
        } catch (UniqueConstraintViolationException $exception) {
            if ($exception->index !== 'pengguna_email_unique') {
                throw $exception;
            }

            // Index unik menangani pendaftaran bersamaan setelah validasi.
            throw ValidationException::withMessages(['email' => 'Email sudah digunakan.']);
        }

        Auth::login($pengguna);
        $request->session()->regenerate();

        $tujuan = $this->tujuan($pengguna->peran)->getTargetUrl();

        return redirect()->intended($tujuan);
    }

    public function logout(Request $request)
    {
        // SessionGuard::logout() mencoba memperbarui remember_token yang tidak ada di PDM.
        Auth::guard()->logoutCurrentDevice();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function tujuan(string $peran)
    {
        return match ($peran) {
            'admin' => redirect('/admin'),
            'pemilik' => redirect('/pemilik'),
            'mahasiswa' => redirect('/'),
            default => abort(403),
        };
    }
}
