<?php

use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return view('auth.publik');
    }

    return match (auth()->user()->peran) {
        'admin' => redirect('/admin'),
        'pemilik' => redirect('/pemilik'),
        'mahasiswa' => view('auth.mahasiswa'),
        default => abort(403),
    };
});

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
});
