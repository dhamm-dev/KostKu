@extends('layouts.admin')

@section('judul', 'Tinjau Kost')

@section('isi')
    <a href="{{ route('admin.verifikasi.index') }}" class="d-inline-block py-2 mb-3">Kembali ke daftar verifikasi</a>
    <h1 class="h3 mb-3">{{ $kost->nama_kost }}</h1>
    @include('components.badge-status', ['status' => $kost->status_kost])

    <section class="mt-4" aria-labelledby="data-kost">
        <h2 id="data-kost" class="h5">Data kost</h2>
        <dl class="row">
            <dt class="col-sm-4 col-lg-3">Pemilik</dt><dd class="col-sm-8 col-lg-9">{{ $kost->pengguna->nama_pengguna }}</dd>
            <dt class="col-sm-4 col-lg-3">Nomor telepon</dt><dd class="col-sm-8 col-lg-9">{{ $kost->pengguna->nomor_telepon }}</dd>
            <dt class="col-sm-4 col-lg-3">Kategori</dt><dd class="col-sm-8 col-lg-9">{{ $kost->kategori }}</dd>
            <dt class="col-sm-4 col-lg-3">Alamat</dt><dd class="col-sm-8 col-lg-9 text-break">{{ $kost->alamat }}</dd>
            <dt class="col-sm-4 col-lg-3">Jarak dari kampus</dt><dd class="col-sm-8 col-lg-9">{{ $jarak }}</dd>
            <dt class="col-sm-4 col-lg-3">Harga bulanan</dt><dd class="col-sm-8 col-lg-9">{{ $harga }}</dd>
            <dt class="col-sm-4 col-lg-3">Jumlah kamar</dt><dd class="col-sm-8 col-lg-9">{{ $kost->jumlah_kamar }}</dd>
            <dt class="col-sm-4 col-lg-3">Kamar tersedia</dt><dd class="col-sm-8 col-lg-9">{{ $kost->kamar_tersedia }}</dd>
            <dt class="col-sm-4 col-lg-3">Deskripsi</dt><dd class="col-sm-8 col-lg-9 text-break">{{ $kost->deskripsi }}</dd>
        </dl>
    </section>

    <section class="mt-4" aria-labelledby="fasilitas-kost">
        <h2 id="fasilitas-kost" class="h5">Fasilitas</h2>
        @if ($kost->fasilitas->isEmpty())
            <p>Belum ada fasilitas yang tercatat.</p>
        @else
            <ul>
                @foreach ($kost->fasilitas as $fasilitas)
                    <li>{{ $fasilitas->nama_fasilitas }}</li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="mt-4" aria-labelledby="foto-kost">
        <h2 id="foto-kost" class="h5">Foto kost</h2>
        @if ($kost->foto->isEmpty())
            <p>Belum ada foto yang tercatat.</p>
        @else
            <div class="row g-3">
                @foreach ($kost->foto as $foto)
                    <div class="col-12 col-sm-6 col-lg-4">
                        <figure class="mb-0">
                            <img class="img-fluid rounded border" src="{{ asset('storage/'.$foto->lokasi_berkas) }}" alt="Foto {{ $kost->nama_kost }}" width="640" height="400" loading="lazy">
                            @if ($foto->foto_utama)
                                <figcaption class="mt-1">Foto utama</figcaption>
                            @endif
                        </figure>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <form method="POST" action="{{ route('admin.verifikasi.setujui', $kost->id_kost) }}">
            @csrf
            <button type="submit" class="btn btn-success py-3">Verifikasi kost</button>
        </form>
        <form method="POST" action="{{ route('admin.verifikasi.tolak', $kost->id_kost) }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger py-3">Tolak kost</button>
        </form>
    </div>
@endsection
