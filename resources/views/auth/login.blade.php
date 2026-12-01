@extends('auth.layout')

@section('judul', 'Masuk')

@section('isi')
    <h1 class="h3 mb-4">Masuk ke KOSTKU</h1>
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" class="form-control" value="{{ old('email') }}" autocomplete="email" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Kata sandi</label>
            <input id="password" name="password" type="password" class="form-control" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn btn-primary">Masuk</button>
    </form>
    <p class="mt-4">Belum punya akun? <a href="{{ route('registrasi') }}">Daftar</a></p>
@endsection
