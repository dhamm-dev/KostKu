@extends('auth.layout')

@section('judul', 'Daftar')

@section('isi')
    <h1 class="h3 mb-1">Daftar</h1>
    <p class="kk-muted mb-4">Buat akun mahasiswa atau pemilik kost.</p>
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <form method="POST" action="{{ url('/registrasi') }}">
        @csrf
        <div class="mb-3">
            <label for="nama_pengguna" class="form-label">Nama Lengkap (Nama Asli)</label>
            <input id="nama_pengguna" name="nama_pengguna" type="text" class="form-control kk-field" value="{{ old('nama_pengguna') }}" minlength="3" maxlength="100" autocomplete="name" required>
            <div class="form-text">Gunakan nama asli sesuai identitas.</div>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" class="form-control kk-field" value="{{ old('email') }}" maxlength="100" autocomplete="email" required>
        </div>
        <div class="mb-3">
            <label for="nomor_telepon" class="form-label">Nomor HP / Telepon</label>
            <input id="nomor_telepon" name="nomor_telepon" type="tel" class="form-control kk-field" value="{{ old('nomor_telepon') }}" maxlength="20" placeholder="081234567890" autocomplete="tel" required>
            <div class="form-text">Contoh: 081234567890 atau +6281234567890.</div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Kata sandi</label>
            <input id="password" name="password" type="password" class="form-control kk-field" minlength="5" autocomplete="new-password" required>
            <div class="form-text">Minimal 5 karakter.</div>
        </div>
        <fieldset class="mb-4">
            <legend class="form-label">Daftar sebagai</legend>
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <input class="form-check-input visually-hidden" type="radio" name="peran" id="peran-mahasiswa" value="mahasiswa" @if (old('peran') === 'mahasiswa') checked @endif required>
                    <label class="kk-pilihan-peran h-100 d-block text-center p-3" for="peran-mahasiswa"><span class="d-block fw-bold">Mahasiswa</span><span class="small">Cari kost dan ajukan survei.</span></label>
                </div>
                <div class="col-12 col-md-6">
                    <input class="form-check-input visually-hidden" type="radio" name="peran" id="peran-pemilik" value="pemilik" @if (old('peran') === 'pemilik') checked @endif>
                    <label class="kk-pilihan-peran h-100 d-block text-center p-3" for="peran-pemilik"><span class="d-block fw-bold">Pemilik kost</span><span class="small">Daftarkan dan kelola kost.</span></label>
                </div>
            </div>
        </fieldset>
        <div class="d-grid"><button type="submit" class="btn btn-kk">Daftar</button></div>
    </form>
    <p class="mt-4 text-center">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
