@extends('layouts.publik')

@section('judul', 'Ajukan Survei')

@section('isi')
    <a href="{{ route('kost.show', $kost->id_kost) }}" class="d-inline-block py-3 mb-2">Kembali ke detail kost</a>
    <h1 class="h3 mb-1">Ajukan survei</h1>
    <p class="kk-muted mb-4">Pilih jadwal kunjungan ke kost ini.</p>

    <div class="kk-rangkum-kost d-flex flex-wrap align-items-center gap-3 mb-4">
        @if ($kost->foto->isNotEmpty())
            <img src="{{ asset('storage/'.$kost->foto->first()->lokasi_berkas) }}" alt="Foto {{ $kost->nama_kost }}" width="96" height="72">
        @else
            <img src="{{ asset('assets/img/placeholder-kost.svg') }}" alt="Foto kost belum tersedia" width="96" height="72">
        @endif
        <div><h2 class="h5 mb-1 text-break">{{ $kost->nama_kost }}</h2><p class="mb-0">{{ $kost->alamat }}</p></div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('mahasiswa.survei.store', $kost->id_kost) }}" class="kk-form-kost row g-3">
        @csrf
        <div class="col-12 col-md-6">
            <label for="tanggal_survei" class="form-label">Tanggal survei</label>
            <input id="tanggal_survei" name="tanggal_survei" type="date" class="form-control kk-field" value="{{ is_string(old('tanggal_survei')) ? old('tanggal_survei') : '' }}" required>
        </div>
        <div class="col-12 col-md-6">
            <label for="jam_survei" class="form-label">Jam survei</label>
            <input id="jam_survei" name="jam_survei" type="time" class="form-control kk-field" value="{{ is_string(old('jam_survei')) ? old('jam_survei') : '' }}" required>
        </div>
        <div class="col-12">
            <label for="catatan" class="form-label">Catatan (opsional)</label>
            <textarea id="catatan" name="catatan" class="form-control kk-field" rows="3">@if (is_string(old('catatan'))){{ old('catatan') }}@endif</textarea>
        </div>
        <div class="col-12 d-grid gap-2">
            <button type="submit" class="btn btn-kk">Ajukan Survei</button>
            <a href="{{ route('mahasiswa.survei.index') }}" class="btn btn-kk-ghost">Lihat survei saya</a>
        </div>
    </form>
@endsection
