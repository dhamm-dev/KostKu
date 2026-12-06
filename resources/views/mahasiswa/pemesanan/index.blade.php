@extends('layouts.publik')

@section('judul', 'Pemesanan Saya')

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h3 mb-1">Pemesanan saya</h1><p class="mb-0">Lihat status pemesanan kamar Anda.</p></div>
        <a href="{{ url('/?hasil=1') }}" class="btn btn-kk-ghost">Cari kost</a>
    </div>
    @if ($daftarPemesanan->isEmpty())
        <div class="kk-kosong" role="status"><p class="h5">Belum ada pemesanan</p><p>Pesan kamar dari halaman detail kost.</p><a href="{{ url('/?hasil=1') }}" class="btn btn-kk-ghost">Cari kost</a></div>
    @else
        <div class="row g-3">
            @foreach ($daftarPemesanan as $pemesanan)
                <div class="col-12 col-md-6">
                    <article class="kk-card p-3 h-100">
                        <h2 class="h5 text-break">{{ $pemesanan->kost->nama_kost }}</h2>
                        @include('components.badge-status', ['status' => $pemesanan->status_pemesanan])
                        <p class="mt-3 mb-1">Tanggal mulai: {{ \Illuminate\Support\Carbon::parse($pemesanan->tanggal_mulai)->locale('id')->translatedFormat('d M Y') }}</p>
                        <p class="mb-1">Durasi: {{ $pemesanan->durasi_bulan }} bulan</p>
                        <p class="mb-1">Total biaya: Rp {{ number_format((float) $pemesanan->total_biaya, 2, ',', '.') }}</p>
                        <a href="{{ route('mahasiswa.pemesanan.show', $pemesanan->id_pemesanan) }}" class="btn btn-kk-ghost mt-2">Lihat status pemesanan</a>
                    </article>
                </div>
            @endforeach
        </div>
    @endif
@endsection
