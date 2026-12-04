<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') | KOSTKU</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kostku.css') }}">
</head>
<body class="publik">
    <header class="publik-header">
        <nav class="container publik-nav" aria-label="Navigasi utama">
            <a class="publik-brand flex-shrink-0" href="{{ url('/') }}">KOSTKU</a>
            <div class="publik-nav-actions">
                @auth
                    @if (auth()->user()->peran === 'mahasiswa')
                        <a class="publik-login" href="{{ route('mahasiswa.survei.index') }}">Survei saya</a>
                        <a class="publik-login" href="{{ route('mahasiswa.pemesanan.index') }}">Pemesanan saya</a>
                    @endif
                    <span class="publik-nama">{{ auth()->user()->nama_pengguna }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-kostku-outline" type="submit">Keluar</button>
                    </form>
                @else
                    <a class="publik-login" href="{{ route('login') }}">Masuk</a>
                    <a class="btn btn-kostku" href="{{ route('registrasi') }}">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>
    <main class="container publik-main">
        @include('components.pesan-flash')
        @yield('isi')
    </main>
    <footer class="publik-footer">
        <div class="container">KOSTKU <span>Temukan tempat tinggal selama kuliah.</span></div>
    </footer>
</body>
</html>
