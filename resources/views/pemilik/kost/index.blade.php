@extends('layouts.admin')

@section('judul', 'Kost Saya')

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h3 mb-1">Kost saya</h1><p class="text-body-secondary mb-0">Kelola properti yang Anda daftarkan.</p></div>
        <a href="{{ route('pemilik.kost.create') }}" class="btn btn-primary py-2">Daftarkan kost</a>
    </div>

    @if ($daftarKost->isEmpty())
        <div class="alert alert-secondary">Anda belum mendaftarkan kost.</div>
    @else
        <div class="row g-3">
            @foreach ($daftarKost as $kost)
                <div class="col-12 col-lg-6">
                    <article class="card h-100">
                        <div class="card-body">
                            <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                                <h2 class="h5 mb-0">{{ $kost->nama_kost }}</h2>
                                @include('components.badge-status', ['status' => $kost->status_kost])
                            </div>
                            <p class="mb-1">{{ $kost->alamat }}</p>
                            <p class="mb-1">Jarak dari kampus: {{ $kost->jarak_tampil }}</p>
                            <p class="mb-3">Kamar tersedia: {{ $kost->kamar_tersedia }} dari {{ $kost->jumlah_kamar }}</p>
                            <div class="d-flex flex-wrap gap-2">
                                <a class="btn btn-outline-primary py-2" href="{{ route('pemilik.kost.edit', $kost->id_kost) }}">Ubah <span class="visually-hidden">{{ $kost->nama_kost }}</span></a>
                                @if ($kost->status_kost === 'terverifikasi')
                                    <form method="POST" action="{{ route('pemilik.kost.nonaktif', $kost->id_kost) }}">
                                        @csrf
                                        <button class="btn btn-outline-secondary py-2" type="submit">Nonaktifkan <span class="visually-hidden">{{ $kost->nama_kost }}</span></button>
                                    </form>
                                @endif
                                @if ($kost->status_kost === 'nonaktif')
                                    <form method="POST" action="{{ route('pemilik.kost.aktivasi', $kost->id_kost) }}">
                                        @csrf
                                        <button class="btn btn-outline-primary py-2" type="submit">Minta aktivasi <span class="visually-hidden">{{ $kost->nama_kost }}</span></button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif
@endsection
