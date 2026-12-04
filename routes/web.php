<?php

use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\VerifikasiKostController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Mahasiswa\KostController as PencarianKostController;
use App\Http\Controllers\Pemilik\KostController;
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
});

Route::get('/kost/{id}', [PencarianKostController::class, 'show'])->where('id', '[0-9]{1,10}')->name('kost.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/registrasi', [AuthController::class, 'registerForm'])->name('registrasi');
    Route::post('/registrasi', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::view('/admin', 'auth.admin')->middleware(['auth', 'peran:admin']);
Route::view('/pemilik', 'auth.pemilik')->middleware(['auth', 'peran:pemilik']);

Route::middleware(['auth', 'peran:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('fasilitas', FasilitasController::class)->parameters(['fasilitas' => 'fasilitas'])->except(['show']);
    Route::get('/verifikasi', [VerifikasiKostController::class, 'index'])->name('verifikasi.index');
    Route::get('/verifikasi/{id}', [VerifikasiKostController::class, 'show'])->where('id', '[0-9]{1,10}')->name('verifikasi.show');
    Route::post('/verifikasi/{id}/setujui', [VerifikasiKostController::class, 'setujui'])->where('id', '[0-9]{1,10}')->name('verifikasi.setujui');
    Route::post('/verifikasi/{id}/tolak', [VerifikasiKostController::class, 'tolak'])->where('id', '[0-9]{1,10}')->name('verifikasi.tolak');
});

Route::middleware(['auth', 'peran:pemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('/kost', [KostController::class, 'index'])->name('kost.index');
    Route::get('/kost/tambah', [KostController::class, 'create'])->name('kost.create');
    Route::post('/kost', [KostController::class, 'store'])->name('kost.store');
    Route::get('/kost/{id}/ubah', [KostController::class, 'edit'])->where('id', '[0-9]{1,10}')->name('kost.edit');
    Route::put('/kost/{id}', [KostController::class, 'update'])->where('id', '[0-9]{1,10}')->name('kost.update');
    Route::post('/kost/{id}/nonaktif', [KostController::class, 'nonaktifkan'])->where('id', '[0-9]{1,10}')->name('kost.nonaktif');
    Route::post('/kost/{id}/aktivasi', [KostController::class, 'ajukanAktivasi'])->where('id', '[0-9]{1,10}')->name('kost.aktivasi');
});
