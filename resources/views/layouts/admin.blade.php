<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') | KOSTKU</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/adminlte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kostku.css') }}">
    <script src="{{ asset('assets/bootstrap/dist/js/bootstrap.bundle.min.js') }}" defer></script>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    <nav class="app-header navbar navbar-expand bg-body" aria-label="Navigasi dasbor">
        <div class="container-fluid">
            <button class="btn btn-outline-secondary d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#menu-dasbor" aria-controls="menu-dasbor">Menu</button>
            <div class="ms-auto dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle d-inline-flex align-items-center gap-2" type="button" id="menu-profil-dasbor" data-bs-toggle="dropdown" aria-expanded="false">
                    @if (auth()->user()->foto_profil)
                        <img src="{{ asset('storage/'.auth()->user()->foto_profil) }}" alt="" class="kk-avatar-nav">
                    @else
                        <span class="kk-avatar-nav" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->nama_pengguna, 0, 1)) }}</span>
                    @endif
                    <span class="dasbor-nama">{{ auth()->user()->nama_pengguna }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end kk-dropdown-menu" aria-labelledby="menu-profil-dasbor">
                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-bold small text-truncate">{{ auth()->user()->nama_pengguna }}</div>
                        <div class="text-body-secondary small">{{ ucfirst(auth()->user()->peran) }} · {{ auth()->user()->nomor_telepon }}</div>
                    </li>
                    <li><a class="dropdown-item py-2" href="{{ route('profil.edit') }}">Profil Saya</a></li>
                    <li><a class="dropdown-item py-2" href="{{ route('panduan') }}">Cara Penggunaan</a></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 text-danger fw-semibold">Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <aside class="app-sidebar bg-body-secondary shadow offcanvas-lg offcanvas-start" tabindex="-1" id="menu-dasbor" aria-labelledby="judul-menu">
        <div class="sidebar-brand d-flex align-items-center justify-content-between px-3">
            <span class="brand-text fw-bold" id="judul-menu">KOSTKU</span>
            <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#menu-dasbor" aria-label="Tutup menu"></button>
        </div>
        <div class="sidebar-wrapper p-3">
            <p class="small text-body-secondary mb-2">Menu {{ ucfirst(auth()->user()->peran) }}</p>
            <nav aria-label="Menu berdasarkan peran">
                <ul class="nav nav-pills flex-column gap-1">
                    @if (auth()->user()->peran === 'admin')
                        <li class="nav-item"><a class="nav-link @if (request()->is('admin')) active @endif" href="{{ url('/admin') }}" @if (request()->is('admin')) aria-current="page" @endif>Dasbor</a></li>
                        <li class="nav-item"><a class="nav-link @if (request()->is('admin/fasilitas*')) active @endif" href="{{ route('admin.fasilitas.index') }}" @if (request()->is('admin/fasilitas*')) aria-current="page" @endif>Kelola fasilitas</a></li>
                        <li class="nav-item"><a class="nav-link @if (request()->is('admin/verifikasi*')) active @endif" href="{{ route('admin.verifikasi.index') }}" @if (request()->is('admin/verifikasi*')) aria-current="page" @endif>Verifikasi kost</a></li>
                        <li class="nav-item"><a class="nav-link @if (request()->is('admin/validasi-dp*')) active @endif" href="{{ route('admin.validasi.index') }}" @if (request()->is('admin/validasi-dp*')) aria-current="page" @endif>Validasi pembayaran</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link @if (request()->is('pemilik')) active @endif" href="{{ url('/pemilik') }}" @if (request()->is('pemilik')) aria-current="page" @endif>Dasbor</a></li>
                        <li class="nav-item"><a class="nav-link @if (request()->is('pemilik/kost*')) active @endif" href="{{ route('pemilik.kost.index') }}" @if (request()->is('pemilik/kost*')) aria-current="page" @endif>Kelola kost</a></li>
                        <li class="nav-item"><a class="nav-link @if (request()->is('pemilik/survei*')) active @endif" href="{{ route('pemilik.survei.index') }}" @if (request()->is('pemilik/survei*')) aria-current="page" @endif>Pengajuan survei</a></li>
                        <li class="nav-item"><a class="nav-link @if (request()->is('pemilik/pemesanan*')) active @endif" href="{{ route('pemilik.pemesanan.index') }}" @if (request()->is('pemilik/pemesanan*')) aria-current="page" @endif>Pemesanan</a></li>
                    @endif
                    <li class="nav-item mt-2 pt-2 border-top"><a class="nav-link @if (request()->routeIs('profil.*')) active @endif" href="{{ route('profil.edit') }}" @if (request()->routeIs('profil.*')) aria-current="page" @endif>Profil Saya</a></li>
                </ul>
            </nav>
        </div>
    </aside>
    <main class="app-main">
        <div class="container-fluid py-4 px-4">
            @include('components.pesan-flash')
            @yield('isi')
        </div>
    </main>
</div>
</body>
</html>
