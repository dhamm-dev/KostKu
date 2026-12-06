@extends('layouts.admin')

@section('judul', 'Pemesanan')

@section('isi')
    <h1 class="h3 mb-1">Pemesanan</h1>
    <p class="text-body-secondary mb-4">Tanggapi pemesanan untuk kost milik Anda.</p>

    @if ($daftarPemesanan->isEmpty())
        <div class="alert alert-secondary" role="status">Belum ada pemesanan untuk kost Anda.</div>
    @else
        <div class="row g-3">
            @foreach ($daftarPemesanan as $pemesanan)
                <div class="col-12 col-lg-6">
                    <article class="card h-100"><div class="card-body">
                        <h2 class="h5 text-break">{{ $pemesanan->kost->nama_kost }}</h2>
                        @include('components.badge-status', ['status' => $pemesanan->status_pemesanan])
                        <p class="mt-3 mb-1 text-break">Mahasiswa: {{ $pemesanan->pengguna->nama_pengguna }}</p>
                        <p class="mb-1">Nomor HP: <strong>{{ $pemesanan->pengguna->nomor_telepon }}</strong></p>
                        <p class="mb-1">Tanggal mulai: {{ $pemesanan->tanggal_mulai }}</p>
                        <p class="mb-1">Durasi: {{ $pemesanan->durasi_bulan }} bulan</p>
                        <p class="mb-1">Total biaya: Rp {{ number_format((float) $pemesanan->total_biaya, 0, ',', '.') }}</p>
                        @if ($pemesanan->metode_pembayaran)
                            <p class="mb-1">Metode bayar: {{ $pemesanan->metode_pembayaran }}</p>
                        @endif
                        @if ($pemesanan->status_pemesanan === 'menunggu_respon')
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <form method="POST" action="{{ route('pemilik.pemesanan.setujui', $pemesanan->id_pemesanan) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-success py-3">Setujui <span class="visually-hidden">pemesanan {{ $pemesanan->kost->nama_kost }}</span></button>
                                </form>
                                <form method="POST" action="{{ route('pemilik.pemesanan.tolak', $pemesanan->id_pemesanan) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger py-3">Tolak <span class="visually-hidden">pemesanan {{ $pemesanan->kost->nama_kost }}</span></button>
                                </form>
                            </div>
                        @endif
                    </div></article>
                </div>
            @endforeach
        </div>
    @endif
@endsection
