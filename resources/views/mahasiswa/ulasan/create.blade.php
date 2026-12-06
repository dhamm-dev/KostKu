@extends('layouts.publik')

@section('judul', 'Tulis Ulasan')

@section('isi')
    <a href="{{ route('mahasiswa.pemesanan.show', $pemesanan->id_pemesanan) }}" class="d-inline-block py-3 mb-2">Kembali ke status pemesanan</a>
    <h1 class="h3 mb-1">Tulis ulasan</h1>
    <p class="kk-muted mb-4">Untuk {{ $pemesanan->kost->nama_kost }}</p>

    @if (! empty($pesanValidasi))
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">@foreach ($pesanValidasi as $pesan) @foreach ($pesan as $error)<li>{{ $error }}</li>@endforeach @endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('mahasiswa.ulasan.store', $pemesanan->id_pemesanan) }}" class="kk-form-kost">
        @csrf
        <fieldset class="mb-4">
            <legend class="form-label">Nilai</legend>
            <div class="kk-bintang-input">
                @foreach ([5, 4, 3, 2, 1] as $nilai)
                    <input type="radio" name="nilai" id="nilai-{{ $nilai }}" value="{{ $nilai }}" aria-label="{{ $nilai }} dari 5" @if (is_scalar($nilaiLama ?? null) && (string) $nilaiLama === (string) $nilai) checked @endif required>
                    <label for="nilai-{{ $nilai }}" aria-hidden="true">★</label>
                @endforeach
            </div>
            <div class="form-text">Pilih satu sampai lima bintang.</div>
        </fieldset>
        <div class="mb-4">
            <label for="komentar" class="form-label">Komentar</label>
            <textarea id="komentar" name="komentar" class="form-control kk-field" rows="4" required>@if (is_string($komentarLama ?? null)){{ $komentarLama }}@endif</textarea>
        </div>
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-kk">Kirim Ulasan</button>
            <a href="{{ route('mahasiswa.pemesanan.show', $pemesanan->id_pemesanan) }}" class="btn btn-kk-ghost">Batal</a>
        </div>
    </form>
@endsection
