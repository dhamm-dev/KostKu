<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\ValidasiDpController;
use App\Http\Controllers\Admin\VerifikasiKostController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Mahasiswa\KostController as PencarianKostController;
use App\Http\Controllers\Mahasiswa\PemesananController as PemesananMahasiswaController;
use App\Http\Controllers\Mahasiswa\SurveiController as SurveiMahasiswaController;
use App\Http\Controllers\Mahasiswa\UlasanController;
use App\Http\Controllers\Pemilik\DashboardController as PemilikDashboardController;
use App\Http\Controllers\Pemilik\KostController;
use App\Http\Controllers\Pemilik\PemesananController as PemesananPemilikController;
use App\Http\Controllers\Pemilik\SurveiController as SurveiPemilikController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

Route::get('/', function (\Illuminate\Http\Request $request) {
    if (! auth()->check()) {
        return app(PencarianKostController::class)->index($request);
    }

    return match (auth()->user()->peran) {
        'admin' => redirect('/admin'),
        'pemilik' => redirect('/pemilik'),
        'mahasiswa' => app(PencarianKostController::class)->index($request),
        default => abort(403),
    };
})->name('beranda');

Route::get('/cari-kost', [PencarianKostController::class, 'cari'])->name('kost.cari');
Route::view('/panduan', 'panduan')->name('panduan');
Route::get('/kost/{id}', [UlasanController::class, 'detailKost'])->where('id', '[0-9]{1,10}')->name('kost.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/registrasi', [AuthController::class, 'registerForm'])->name('registrasi');
    Route::post('/registrasi', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});

Route::get('/admin', [AdminDashboardController::class, 'index'])->middleware(['auth', 'peran:admin'])->name('admin.dashboard');
Route::get('/pemilik', [PemilikDashboardController::class, 'index'])->middleware(['auth', 'peran:pemilik'])->name('pemilik.dashboard');

Route::middleware(['auth', 'peran:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('fasilitas', FasilitasController::class)->parameters(['fasilitas' => 'fasilitas'])->except(['show']);
    Route::get('/verifikasi', [VerifikasiKostController::class, 'index'])->name('verifikasi.index');
    Route::get('/verifikasi/{id}', [VerifikasiKostController::class, 'show'])->where('id', '[0-9]{1,10}')->name('verifikasi.show');
    Route::post('/verifikasi/{id}/setujui', [VerifikasiKostController::class, 'setujui'])->where('id', '[0-9]{1,10}')->name('verifikasi.setujui');
    Route::post('/verifikasi/{id}/tolak', [VerifikasiKostController::class, 'tolak'])->where('id', '[0-9]{1,10}')->name('verifikasi.tolak');
    Route::get('/validasi-dp', [ValidasiDpController::class, 'index'])->name('validasi.index');
    Route::get('/validasi-dp/{id}/bukti', [ValidasiDpController::class, 'bukti'])->where('id', '[0-9]{1,10}')->name('validasi.bukti');
    Route::post('/validasi-dp/{id}/setujui', [ValidasiDpController::class, 'setujui'])->where('id', '[0-9]{1,10}')->name('validasi.setujui');
    Route::post('/validasi-dp/{id}/tolak', [ValidasiDpController::class, 'tolak'])->where('id', '[0-9]{1,10}')->name('validasi.tolak');
});

Route::middleware(['auth', 'peran:pemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('/kost', [KostController::class, 'index'])->name('kost.index');
    Route::get('/kost/tambah', [KostController::class, 'create'])->name('kost.create');
    Route::post('/kost', [KostController::class, 'store'])->name('kost.store');
    Route::get('/kost/{id}/ubah', [KostController::class, 'edit'])->where('id', '[0-9]{1,10}')->name('kost.edit');
    Route::put('/kost/{id}', [KostController::class, 'update'])->where('id', '[0-9]{1,10}')->name('kost.update');
    Route::post('/kost/{id}/nonaktif', [KostController::class, 'nonaktifkan'])->where('id', '[0-9]{1,10}')->name('kost.nonaktif');
    Route::post('/kost/{id}/aktivasi', [KostController::class, 'ajukanAktivasi'])->where('id', '[0-9]{1,10}')->name('kost.aktivasi');
    Route::get('/survei', [SurveiPemilikController::class, 'index'])->name('survei.index');
    Route::post('/survei/{id}/setujui', [SurveiPemilikController::class, 'setujui'])->where('id', '[0-9]{1,10}')->name('survei.setujui');
    Route::post('/survei/{id}/tolak', [SurveiPemilikController::class, 'tolak'])->where('id', '[0-9]{1,10}')->name('survei.tolak');
    Route::get('/pemesanan', [PemesananPemilikController::class, 'index'])->name('pemesanan.index');
    Route::post('/pemesanan/{id}/setujui', [PemesananPemilikController::class, 'setujui'])->where('id', '[0-9]{1,10}')->name('pemesanan.setujui');
    Route::post('/pemesanan/{id}/tolak', [PemesananPemilikController::class, 'tolak'])->where('id', '[0-9]{1,10}')->name('pemesanan.tolak');
});

Route::middleware(['auth', 'peran:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/survei', [SurveiMahasiswaController::class, 'index'])->name('survei.index');
    Route::get('/kost/{id}/survei', [SurveiMahasiswaController::class, 'create'])->where('id', '[0-9]{1,10}')->name('survei.create');
    Route::post('/kost/{id}/survei', [SurveiMahasiswaController::class, 'store'])->where('id', '[0-9]{1,10}')->name('survei.store');
    Route::post('/survei/{id}/batalkan', [SurveiMahasiswaController::class, 'batalkan'])->where('id', '[0-9]{1,10}')->name('survei.batalkan');
    Route::get('/pemesanan', [PemesananMahasiswaController::class, 'index'])->name('pemesanan.index');
    Route::get('/pemesanan/{id}', [PemesananMahasiswaController::class, 'show'])->where('id', '[0-9]{1,10}')->name('pemesanan.show');
    Route::post('/pemesanan/{id}/bukti', [PemesananMahasiswaController::class, 'unggahBukti'])->where('id', '[0-9]{1,10}')->name('pemesanan.bukti');
    Route::post('/pemesanan/{id}/batalkan', [PemesananMahasiswaController::class, 'batalkan'])->where('id', '[0-9]{1,10}')->name('pemesanan.batalkan');
    Route::get('/pemesanan/{id}/ulasan', [UlasanController::class, 'create'])->where('id', '[0-9]{1,10}')->name('ulasan.create');
    Route::post('/pemesanan/{id}/ulasan', [UlasanController::class, 'store'])->where('id', '[0-9]{1,10}')->name('ulasan.store');
    Route::get('/kost/{id}/pemesanan', [PemesananMahasiswaController::class, 'create'])->where('id', '[0-9]{1,10}')->name('pemesanan.create');
    Route::post('/kost/{id}/pemesanan', [PemesananMahasiswaController::class, 'store'])->where('id', '[0-9]{1,10}')->name('pemesanan.store');
});
