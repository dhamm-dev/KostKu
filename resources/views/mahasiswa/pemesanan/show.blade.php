@extends('layouts.publik')

@section('judul', 'Status Pemesanan')

@section('isi')
    <a href="{{ route('mahasiswa.pemesanan.index') }}" class="d-inline-block py-3 mb-2">Kembali ke pemesanan saya</a>
    <h1 class="h3 mb-1">Status pemesanan</h1>
    <p class="kk-muted mb-4">{{ $pemesanan->kost->nama_kost }}</p>

    <article class="kk-form-kost mb-4">
        @include('components.badge-status', ['status' => $pemesanan->status_pemesanan])
        <p class="mt-3 mb-1">Tanggal mulai: {{ \Illuminate\Support\Carbon::parse($pemesanan->tanggal_mulai)->locale('id')->translatedFormat('d M Y') }}</p>
        <p class="mb-1">Durasi: {{ $pemesanan->durasi_bulan }} bulan</p>
        <p class="mb-0">Total biaya: Rp {{ number_format((float) $pemesanan->total_biaya, 2, ',', '.') }}</p>
    </article>

    <h2 class="h4 mb-3">Tahap pemesanan</h2>
    <ol class="kk-tahap mb-4">
        @foreach ($langkah as $item)
            @php($indeks = $loop->index)
            @if ($pemesanan->status_pemesanan === 'ditolak')
                <li>{{ $item }}</li>
            @elseif ($indeks < $tahapAktif)
                <li class="selesai">{{ $item }}</li>
            @elseif ($indeks === $tahapAktif)
                <li class="aktif">{{ $item }}</li>
            @else
                <li>{{ $item }}</li>
            @endif
        @endforeach
    </ol>
    @if ($pemesanan->status_pemesanan === 'ditolak')
        <p class="kk-badge kk-badge-bad mb-4">Pemesanan ditolak.</p>
    @endif

    @if ($pemesanan->status_pemesanan === 'dibayar' && ! $pemesanan->ulasan)
        <a href="{{ route('mahasiswa.ulasan.create', $pemesanan->id_pemesanan) }}" class="btn btn-kk mb-4">Tulis ulasan</a>
    @endif

    @if ($pemesanan->status_pemesanan === 'menunggu_pembayaran')
        <h2 class="h4 mb-3">Unggah bukti pembayaran</h2>
        <p>Pilih berkas JPG, JPEG, PNG, atau PDF dengan ukuran maksimal 2 MB.</p>
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <form method="POST" action="{{ route('mahasiswa.pemesanan.bukti', $pemesanan->id_pemesanan) }}" enctype="multipart/form-data" class="kk-form-kost">
            @csrf
            <input type="hidden" name="bukti_sebelumnya" value="{{ is_string(old('bukti_sebelumnya', $pemesanan->bukti_pembayaran)) ? old('bukti_sebelumnya', $pemesanan->bukti_pembayaran) : '' }}">
            <div class="mb-3">
                <label class="form-label" for="bukti_pembayaran">Bukti pembayaran</label>
                <input class="form-control kk-field" id="bukti_pembayaran" name="bukti_pembayaran" type="file" accept=".jpg,.jpeg,.png,.pdf" required>
            </div>
            <div class="d-grid"><button class="btn btn-kk" type="submit">Unggah Bukti DP</button></div>
        </form>
    @endif
@endsection
