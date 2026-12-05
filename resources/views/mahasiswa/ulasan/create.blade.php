@extends('layouts.publik')

@section('judul', 'Tulis Ulasan')

@section('isi')
    <a href="{{ route('mahasiswa.pemesanan.show', $pemesanan->id_pemesanan) }}" class="d-inline-block py-3 mb-2">Kembali ke status pemesanan</a>
    <h1 class="h3">Tulis ulasan</h1>
    <p>Untuk {{ $pemesanan->kost->nama_kost }}</p>

    @if (! empty($pesanValidasi))
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">@foreach ($pesanValidasi as $pesan) @foreach ($pesan as $error)<li>{{ $error }}</li>@endforeach @endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('mahasiswa.ulasan.store', $pemesanan->id_pemesanan) }}" class="row g-3">
        @csrf
        <div class="col-12 col-md-6">
            <label for="nilai" class="form-label">Nilai</label>
            <select id="nilai" name="nilai" class="form-select" required>
                <option value="">Pilih nilai</option>
                @foreach ([1, 2, 3, 4, 5] as $nilai)
                    <option value="{{ $nilai }}" @if (is_scalar($nilaiLama ?? null) && (string) $nilaiLama === (string) $nilai) selected @endif>{{ $nilai }} dari 5</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label for="komentar" class="form-label">Komentar</label>
            <textarea id="komentar" name="komentar" class="form-control" rows="4" required>@if (is_string($komentarLama ?? null)){{ $komentarLama }}@endif</textarea>
        </div>
        <div class="col-12 d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-kostku py-3">Kirim ulasan</button>
            <a href="{{ route('mahasiswa.pemesanan.show', $pemesanan->id_pemesanan) }}" class="btn btn-kostku-outline py-3">Batal</a>
        </div>
    </form>
@endsection
