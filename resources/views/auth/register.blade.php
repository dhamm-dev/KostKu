@extends('auth.layout')

@section('judul', 'Daftar')

@section('isi')
    <h1 class="h3 mb-4">Daftar akun KOSTKU</h1>
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ url('/registrasi') }}">
        @csrf
        <div class="mb-3">
            <label for="nama_pengguna" class="form-label">Nama</label>
            <input id="nama_pengguna" name="nama_pengguna" type="text" class="form-control" value="{{ old('nama_pengguna') }}" maxlength="100" autocomplete="name" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" class="form-control" value="{{ old('email') }}" maxlength="100" autocomplete="email" required>
        </div>
        <div class="mb-3">
            <label for="nomor_telepon" class="form-label">Nomor telepon</label>
            <input id="nomor_telepon" name="nomor_telepon" type="tel" class="form-control" value="{{ old('nomor_telepon') }}" maxlength="20" autocomplete="tel" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Kata sandi</label>
            <input id="password" name="password" type="password" class="form-control" minlength="5" autocomplete="new-password" required>
            <div class="form-text">Minimal 5 karakter.</div>
        </div>
        <div class="mb-3">
            <label for="peran" class="form-label">Daftar sebagai</label>
            <select id="peran" name="peran" class="form-select" required>
                <option value="">Pilih peran</option>
                <option value="mahasiswa" @if (old('peran') === 'mahasiswa') selected @endif>Mahasiswa</option>
                <option value="pemilik" @if (old('peran') === 'pemilik') selected @endif>Pemilik kost</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Daftar</button>
    </form>
    <p class="mt-4">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
