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
<body class="layout-publik kk-auth">
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <a class="kk-auth-brand" href="{{ url('/') }}">KOSTKU</a>
                <div class="kk-auth-card">
                    @yield('isi')
                </div>
            </div>
        </div>
    </main>
</body>
</html>
