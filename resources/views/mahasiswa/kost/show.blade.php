@extends('layouts.publik')

@section('judul', $kost->nama_kost)

@section('isi')
    <a href="{{ url('/') }}" class="d-inline-block py-3 mb-3">Kembali ke pencarian</a>
    <h1 class="h2">{{ $kost->nama_kost }}</h1>
    @if ($kost->status_kost === 'nonaktif')
        <p><span class="badge text-bg-secondary">Nonaktif</span> Kost ini belum menerima pemesanan.</p>
    @endif
    <p class="text-break">{{ $kost->alamat }}</p>

    <section class="my-4" aria-labelledby="foto-kost">
        <h2 id="foto-kost" class="h4">Foto kost</h2>
        @if ($kost->foto->isEmpty())
            <p>Foto belum tersedia.</p>
        @else
            <div class="row g-3">
                @foreach ($kost->foto as $foto)
                    <div class="col-12 col-md-6 col-lg-4">
                        <figure>
                            <img src="{{ asset('storage/'.$foto->lokasi_berkas) }}" alt="Foto {{ $kost->nama_kost }}" class="img-fluid rounded" width="640" height="400" loading="lazy">
                            @if ($foto->foto_utama)<figcaption>Foto utama</figcaption>@endif
                        </figure>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="my-4" aria-labelledby="rincian-kost">
        <h2 id="rincian-kost" class="h4">Rincian kost</h2>
        <dl class="row">
            <dt class="col-sm-4">Harga bulanan</dt><dd class="col-sm-8">Rp {{ number_format((float) $kost->harga_bulanan, 2, ',', '.') }}</dd>
            <dt class="col-sm-4">Kategori</dt><dd class="col-sm-8">{{ $kost->kategori }}</dd>
            <dt class="col-sm-4">Jarak dari kampus</dt><dd class="col-sm-8">{{ $jarak }}</dd>
            <dt class="col-sm-4">Kamar tersedia</dt><dd class="col-sm-8">{{ $kost->kamar_tersedia }}</dd>
            <dt class="col-sm-4">Deskripsi</dt><dd class="col-sm-8 text-break">{{ $kost->deskripsi }}</dd>
        </dl>
    </section>

    <section class="my-4" aria-labelledby="fasilitas-kost">
        <h2 id="fasilitas-kost" class="h4">Fasilitas</h2>
        @if ($kost->fasilitas->isEmpty())
            <p>Fasilitas belum tersedia.</p>
        @else
            <ul>@foreach ($kost->fasilitas as $item)<li>{{ $item->nama_fasilitas }}</li>@endforeach</ul>
        @endif
    </section>

    <section class="my-4" aria-labelledby="ulasan-kost">
        <h2 id="ulasan-kost" class="h4">Ulasan</h2>
        @if ($kost->ulasan->isEmpty())
            <p>Belum ada ulasan.</p>
        @else
            <p>Rata-rata nilai: {{ number_format($rataRataUlasan, 1, ',', '.') }} dari 5</p>
            @foreach ($kost->ulasan as $ulasan)
                <article class="border rounded p-3 mb-2">
                    <h3 class="h6">{{ $ulasan->pengguna->nama_pengguna }}</h3>
                    <p class="mb-1">Nilai: {{ $ulasan->nilai }} dari 5</p>
                    <p class="mb-0 text-break">{{ $ulasan->komentar }}</p>
                </article>
            @endforeach
        @endif
    </section>
    <div class="d-flex flex-wrap gap-2" aria-label="Survei dan pemesanan">
        @if ($kost->status_kost === 'terverifikasi')
            <a href="{{ route('mahasiswa.survei.create', $kost->id_kost) }}" class="btn btn-kostku py-3">Ajukan survei</a>
        @else
            <button type="button" class="btn btn-outline-secondary py-3" disabled>Survei tidak tersedia</button>
        @endif
        @if ($kost->status_kost === 'terverifikasi' && $kost->kamar_tersedia > 0)
            <a href="{{ route('mahasiswa.pemesanan.create', $kost->id_kost) }}" class="btn btn-kostku-outline py-3">Pesan kamar</a>
        @else
            <button type="button" class="btn btn-outline-secondary py-3" disabled>Pemesanan tidak tersedia</button>
        @endif
    </div>
@endsection
