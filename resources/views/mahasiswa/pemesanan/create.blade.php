@extends('layouts.publik')

@section('judul', 'Pesan Kamar')

@section('isi')
    <a href="{{ route('kost.show', $kost->id_kost) }}" class="d-inline-block py-3 mb-2">Kembali ke detail kost</a>
    <h1 class="h3 mb-1">Pesan kamar</h1>
    <p class="kk-muted mb-4">Isi jadwal sewa. Total dihitung otomatis saat pesanan dikirim.</p>

    <div class="kk-rangkum-kost d-flex flex-wrap align-items-center gap-3 mb-4">
        @if ($kost->foto->isNotEmpty())
            <img src="{{ asset('storage/'.$kost->foto->first()->lokasi_berkas) }}" alt="Foto {{ $kost->nama_kost }}" width="96" height="72">
        @else
            <img src="{{ asset('assets/img/placeholder-kost.svg') }}" alt="Foto kost belum tersedia" width="96" height="72">
        @endif
        <div><h2 class="h5 mb-1 text-break">{{ $kost->nama_kost }}</h2><p class="mb-0">{{ $kost->alamat }}</p><p class="mb-0">Harga bulanan: Rp {{ number_format((float) $kost->harga_bulanan, 2, ',', '.') }}</p></div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('mahasiswa.pemesanan.store', $kost->id_kost) }}" class="kk-form-kost row g-3">
        @csrf
        <div class="col-12 col-md-6">
            <label for="tanggal_mulai" class="form-label">Tanggal mulai</label>
            <input id="tanggal_mulai" name="tanggal_mulai" type="date" class="form-control kk-field" value="{{ is_string(old('tanggal_mulai')) ? old('tanggal_mulai') : '' }}" required>
        </div>
        <div class="col-12 col-md-6">
            <label for="durasi_bulan" class="form-label">Durasi (bulan)</label>
            <input id="durasi_bulan" name="durasi_bulan" type="number" class="form-control kk-field" min="1" max="12" step="1" value="{{ is_string(old('durasi_bulan')) ? old('durasi_bulan') : '' }}" required>
            <div class="form-text">Pilih antara 1 dan 12 bulan.</div>
        </div>
        <div class="col-12 d-grid gap-2">
            <button type="submit" class="btn btn-kk">Pesan Kamar</button>
            <a href="{{ route('mahasiswa.pemesanan.index') }}" class="btn btn-kk-ghost">Lihat pemesanan saya</a>
        </div>
    </form>
@endsection
