@extends('layouts.publik')

@section('judul', 'Pemesanan Saya')

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h3 mb-1">Pemesanan saya</h1><p class="mb-0">Lihat status pemesanan kamar Anda.</p></div>
        <a href="{{ url('/') }}" class="btn btn-kostku-outline py-3">Cari kost</a>
    </div>
    @if ($daftarPemesanan->isEmpty())
        <div class="alert alert-secondary" role="status">Anda belum memesan kamar.</div>
    @else
        <div class="row g-3">
            @foreach ($daftarPemesanan as $pemesanan)
                <div class="col-12 col-md-6">
                    <article class="card h-100"><div class="card-body">
                        <h2 class="h5 text-break">{{ $pemesanan->kost->nama_kost }}</h2>
                        @include('components.badge-status', ['status' => $pemesanan->status_pemesanan])
                        <p class="mt-3 mb-1">Tanggal mulai: {{ $pemesanan->tanggal_mulai }}</p>
                        <p class="mb-1">Durasi: {{ $pemesanan->durasi_bulan }} bulan</p>
                        <p class="mb-1">Total biaya: Rp {{ number_format((float) $pemesanan->total_biaya, 2, ',', '.') }}</p>
                        <a href="{{ route('mahasiswa.pemesanan.show', $pemesanan->id_pemesanan) }}" class="d-inline-block py-3">Lihat status pemesanan</a>
                    </div></article>
                </div>
            @endforeach
        </div>
    @endif
@endsection
