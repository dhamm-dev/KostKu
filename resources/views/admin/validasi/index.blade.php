@extends('layouts.admin')

@section('judul', 'Validasi Bukti DP')

@section('isi')
    <h1 class="h3 mb-1">Validasi bukti DP</h1>
    <p class="text-body-secondary mb-4">Buka dan periksa bukti pembayaran sebelum mengambil keputusan.</p>
    @if ($daftarPemesanan->isEmpty())
        <div class="alert alert-secondary" role="status">Belum ada bukti yang menunggu validasi.</div>
    @else
        <div class="row g-3">
            @foreach ($daftarPemesanan as $pemesanan)
                <div class="col-12 col-lg-6">
                    <article class="card h-100"><div class="card-body">
                        <h2 class="h5 text-break">{{ $pemesanan->kost->nama_kost }}</h2>
                        <p class="mb-1 text-break">Mahasiswa: {{ $pemesanan->pengguna->nama_pengguna }} ({{ $pemesanan->pengguna->nomor_telepon }})</p>
                        <p class="mb-1">Tanggal mulai: {{ $pemesanan->tanggal_mulai }}</p>
                        <p class="mb-1">Durasi: {{ $pemesanan->durasi_bulan }} bulan</p>
                        <p class="mb-1">Total biaya: Rp {{ number_format((float) $pemesanan->total_biaya, 0, ',', '.') }}</p>
                        @if ($pemesanan->metode_pembayaran)
                            <p class="mb-1">Metode bayar: <strong>{{ $pemesanan->metode_pembayaran }}</strong></p>
                        @endif
                        <p class="mb-1">Kamar tersedia: {{ $pemesanan->kost->kamar_tersedia }}</p>
                        <a class="d-inline-block py-3" href="{{ route('admin.validasi.bukti', ['id' => $pemesanan->id_pemesanan, 'bukti' => $pemesanan->bukti_pembayaran]) }}" target="_blank" rel="noopener noreferrer">Lihat bukti pembayaran</a>
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <form method="POST" action="{{ route('admin.validasi.setujui', $pemesanan->id_pemesanan) }}">
                                @csrf
                                <input type="hidden" name="bukti" value="{{ $pemesanan->bukti_pembayaran }}">
                                <button class="btn btn-success py-3" type="submit">Validasi <span class="visually-hidden">pembayaran {{ $pemesanan->kost->nama_kost }}</span></button>
                            </form>
                            <form method="POST" action="{{ route('admin.validasi.tolak', $pemesanan->id_pemesanan) }}">
                                @csrf
                                <input type="hidden" name="bukti" value="{{ $pemesanan->bukti_pembayaran }}">
                                <button class="btn btn-outline-danger py-3" type="submit">Tolak bukti <span class="visually-hidden">{{ $pemesanan->kost->nama_kost }}</span></button>
                            </form>
                        </div>
                    </div></article>
                </div>
            @endforeach
        </div>
    @endif
@endsection
