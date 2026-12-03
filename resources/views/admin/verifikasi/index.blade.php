@extends('layouts.admin')

@section('judul', 'Verifikasi Kost')

@section('isi')
    <h1 class="h3 mb-1">Verifikasi kost</h1>
    <p class="text-body-secondary mb-4">Tinjau kost yang menunggu keputusan admin.</p>

    @if ($daftarKost->isEmpty())
        <div class="alert alert-secondary" role="status">Tidak ada kost yang menunggu verifikasi.</div>
    @else
        <div class="row g-3">
            @foreach ($daftarKost as $kost)
                <div class="col-12 col-lg-6">
                    <article class="card h-100">
                        <div class="card-body">
                            <h2 class="h5">{{ $kost->nama_kost }}</h2>
                            <p class="mb-1">Pemilik: {{ $kost->pengguna->nama_pengguna }}</p>
                            <p class="mb-3">{{ $kost->alamat }}</p>
                            <a class="btn btn-outline-primary py-3" href="{{ route('admin.verifikasi.show', $kost->id_kost) }}">Tinjau <span class="visually-hidden">{{ $kost->nama_kost }}</span></a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif
@endsection
