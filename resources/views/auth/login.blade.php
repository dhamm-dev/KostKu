@extends('auth.layout')

@section('judul', 'Masuk')

@section('isi')
    <h1 class="h3 mb-1">Masuk</h1>
    <p class="kk-muted mb-4">Masuk untuk mengelola survei dan pemesananmu.</p>
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" class="form-control kk-field" value="{{ old('email') }}" autocomplete="email" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Kata sandi</label>
            <input id="password" name="password" type="password" class="form-control kk-field" autocomplete="current-password" required>
        </div>
        <div class="d-grid"><button type="submit" class="btn btn-kk">Masuk</button></div>
    </form>
    <p class="mt-4 text-center">Belum punya akun? <a href="{{ route('registrasi') }}">Daftar</a></p>
@endsection
