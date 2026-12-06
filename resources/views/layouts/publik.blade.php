<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') | KOSTKU</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kostku.css') }}">
    <script src="{{ asset('assets/bootstrap/dist/js/bootstrap.bundle.min.js') }}" defer></script>
</head>
<body class="publik layout-publik">
    @php
        $sedangDiBeranda = request()->is('/') && request()->query() === [];
        $sedangCariKost = request()->routeIs('kost.cari') || (request()->is('/') && request()->query() !== []) || request()->routeIs('kost.show');
    @endphp
    <header class="publik-header">
        <nav class="kk-container publik-nav navbar navbar-expand-md" aria-label="Navigasi utama">
            <a class="publik-brand navbar-brand flex-shrink-0" href="{{ url('/') }}">KOSTKU</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu-publik" aria-controls="menu-publik" aria-expanded="false" aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon" aria-hidden="true"></span> Menu
            </button>
            <div class="collapse navbar-collapse" id="menu-publik">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        @if (auth()->check() && auth()->user()->peran === 'admin')
                            <a class="nav-link" href="{{ url('/admin') }}">Dasbor</a>
                        @elseif (auth()->check() && auth()->user()->peran === 'pemilik')
                            <a class="nav-link" href="{{ url('/pemilik') }}">Dasbor</a>
                        @else
                            <a class="nav-link @if ($sedangDiBeranda) active @endif" href="{{ url('/') }}" @if ($sedangDiBeranda) aria-current="page" @endif>Beranda</a>
                        @endif
                    </li>
                    @if (! auth()->check() || auth()->user()->peran === 'mahasiswa')
                        <li class="nav-item">
                            <a class="nav-link @if ($sedangCariKost) active @endif" href="{{ route('kost.cari') }}" @if ($sedangCariKost) aria-current="page" @endif>Cari Kost</a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link @if (request()->routeIs('panduan')) active @endif" href="{{ route('panduan') }}" @if (request()->routeIs('panduan')) aria-current="page" @endif>Cara Penggunaan</a>
                    </li>
                </ul>
                <div class="publik-nav-actions">
                    @auth
                        @if (auth()->user()->peran === 'mahasiswa')
                            <a class="publik-login" href="{{ route('mahasiswa.survei.index') }}" @if (request()->routeIs('mahasiswa.survei.*')) aria-current="page" @endif>Survei Saya</a>
                            <a class="publik-login" href="{{ route('mahasiswa.pemesanan.index') }}" @if (request()->routeIs('mahasiswa.pemesanan.*')) aria-current="page" @endif>Pesanan Saya</a>
                        @endif
                        <div class="dropdown">
                            <button class="btn kk-profil-btn dropdown-toggle d-inline-flex align-items-center gap-2" type="button" id="menu-profil-pengguna" data-bs-toggle="dropdown" aria-expanded="false">
                                @if (auth()->user()->foto_profil)
                                    <img src="{{ asset('storage/'.auth()->user()->foto_profil) }}" alt="" class="kk-avatar-nav">
                                @else
                                    <span class="kk-avatar-nav" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->nama_pengguna, 0, 1)) }}</span>
                                @endif
                                <span class="publik-nama text-truncate">{{ auth()->user()->nama_pengguna }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end kk-dropdown-menu" aria-labelledby="menu-profil-pengguna">
                                <li class="px-3 py-2 border-bottom">
                                    <div class="fw-bold small text-truncate">{{ auth()->user()->nama_pengguna }}</div>
                                    <div class="kk-muted small">{{ ucfirst(auth()->user()->peran) }} · {{ auth()->user()->nomor_telepon }}</div>
                                </li>
                                <li><a class="dropdown-item py-2" href="{{ route('profil.edit') }}">Profil Saya</a></li>
                                @if (auth()->user()->peran === 'mahasiswa')
                                    <li><a class="dropdown-item py-2" href="{{ route('mahasiswa.survei.index') }}">Survei Saya</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('mahasiswa.pemesanan.index') }}">Pesanan Saya</a></li>
                                @elseif (auth()->user()->peran === 'pemilik')
                                    <li><a class="dropdown-item py-2" href="{{ url('/pemilik') }}">Dasbor Pemilik</a></li>
                                @elseif (auth()->user()->peran === 'admin')
                                    <li><a class="dropdown-item py-2" href="{{ url('/admin') }}">Dasbor Admin</a></li>
                                @endif
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item py-2 text-danger fw-semibold" type="submit">Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a class="publik-login" href="{{ route('login') }}">Masuk</a>
                        <a class="btn btn-kk" href="{{ route('registrasi') }}">Daftar</a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>
    <main class="kk-container publik-main">
        @include('components.pesan-flash')
        @yield('isi')
    </main>
    <footer class="kk-footer publik-footer">
        <div class="kk-container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div><strong>KOSTKU</strong><span>Temukan tempat tinggal nyaman selama kuliah.</span></div>
            <div class="d-flex flex-wrap gap-3 align-items-center">
                @if (auth()->check() && auth()->user()->peran === 'admin')
                    <a href="{{ url('/admin') }}">Dasbor</a>
                @elseif (auth()->check() && auth()->user()->peran === 'pemilik')
                    <a href="{{ url('/pemilik') }}">Dasbor</a>
                @else
                    <a href="{{ url('/') }}">Beranda</a>
                @endif
                @if (! auth()->check() || auth()->user()->peran === 'mahasiswa')
                    <a href="{{ route('kost.cari') }}">Cari Kost</a>
                @endif
                <a href="{{ route('panduan') }}">Cara Penggunaan</a>
            </div>
        </div>
    </footer>
</body>
</html>
