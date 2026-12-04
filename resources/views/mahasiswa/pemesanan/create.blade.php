@extends('layouts.publik')

@section('judul', 'Pesan Kamar')

@section('isi')
    <a href="{{ route('kost.show', $kost->id_kost) }}" class="d-inline-block py-3 mb-2">Kembali ke detail kost</a>
    <h1 class="h3">Pesan kamar</h1>
    <p>Untuk {{ $kost->nama_kost }}</p>
    <p>Harga bulanan: Rp {{ number_format((float) $kost->harga_bulanan, 2, ',', '.') }}</p>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('mahasiswa.pemesanan.store', $kost->id_kost) }}" class="row g-3">
        @csrf
        <div class="col-12 col-md-6">
            <label for="tanggal_mulai" class="form-label">Tanggal mulai</label>
            <input id="tanggal_mulai" name="tanggal_mulai" type="date" class="form-control" value="{{ is_string(old('tanggal_mulai')) ? old('tanggal_mulai') : '' }}" required>
        </div>
        <div class="col-12 col-md-6">
            <label for="durasi_bulan" class="form-label">Durasi (bulan)</label>
            <input id="durasi_bulan" name="durasi_bulan" type="number" class="form-control" min="1" max="12" step="1" value="{{ is_string(old('durasi_bulan')) ? old('durasi_bulan') : '' }}" required>
            <div class="form-text">Pilih antara 1 dan 12 bulan.</div>
        </div>
        <div class="col-12 d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-kostku py-3">Kirim pemesanan</button>
            <a href="{{ route('mahasiswa.pemesanan.index') }}" class="btn btn-kostku-outline py-3">Lihat pemesanan saya</a>
        </div>
    </form>
@endsection
