@extends('layouts.publik')

@section('judul', 'Status Pemesanan')

@section('isi')
    <a href="{{ route('mahasiswa.pemesanan.index') }}" class="d-inline-block py-3 mb-2">Kembali ke pemesanan saya</a>
    <h1 class="h3">Status pemesanan</h1>
    <h2 class="h5 text-break">{{ $pemesanan->kost->nama_kost }}</h2>
    @include('components.badge-status', ['status' => $pemesanan->status_pemesanan])
    <p class="mt-3 mb-1">Tanggal mulai: {{ $pemesanan->tanggal_mulai }}</p>
    <p class="mb-1">Durasi: {{ $pemesanan->durasi_bulan }} bulan</p>
    <p>Total biaya: Rp {{ number_format((float) $pemesanan->total_biaya, 2, ',', '.') }}</p>

    <h2 class="h5 mt-4">Tahap pemesanan</h2>
    <ol>
        <li>Menunggu respons pemilik</li>
        <li>Menunggu pembayaran</li>
        <li>Menunggu validasi admin</li>
        <li>Dibayar</li>
    </ol>
    @if ($pemesanan->status_pemesanan === 'ditolak')
        <p>Pemesanan ditolak.</p>
    @endif

    @if ($pemesanan->status_pemesanan === 'dibayar' && ! $pemesanan->ulasan)
        <a href="{{ route('mahasiswa.ulasan.create', $pemesanan->id_pemesanan) }}" class="btn btn-kostku py-3">Tulis ulasan</a>
    @endif

    @if ($pemesanan->status_pemesanan === 'menunggu_pembayaran')
        <h2 class="h5 mt-4">Unggah bukti pembayaran</h2>
        <p>Pilih berkas JPG, JPEG, PNG, atau PDF dengan ukuran maksimal 2 MB.</p>
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <form method="POST" action="{{ route('mahasiswa.pemesanan.bukti', $pemesanan->id_pemesanan) }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="bukti_sebelumnya" value="{{ is_string(old('bukti_sebelumnya', $pemesanan->bukti_pembayaran)) ? old('bukti_sebelumnya', $pemesanan->bukti_pembayaran) : '' }}">
            <div class="mb-3">
                <label class="form-label" for="bukti_pembayaran">Bukti pembayaran</label>
                <input class="form-control" id="bukti_pembayaran" name="bukti_pembayaran" type="file" accept=".jpg,.jpeg,.png,.pdf" required>
            </div>
            <button class="btn btn-kostku py-3" type="submit">Kirim bukti pembayaran</button>
        </form>
    @endif
@endsection
