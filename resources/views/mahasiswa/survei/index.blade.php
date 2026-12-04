@extends('layouts.publik')

@section('judul', 'Survei Saya')

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h3 mb-1">Survei saya</h1><p class="mb-0">Lihat status pengajuan survei Anda.</p></div>
        <a href="{{ url('/') }}" class="btn btn-kostku-outline py-3">Cari kost</a>
    </div>
    @if ($daftarSurvei->isEmpty())
        <div class="alert alert-secondary" role="status">Anda belum mengajukan survei.</div>
    @else
        <div class="row g-3">
            @foreach ($daftarSurvei as $survei)
                <div class="col-12 col-md-6">
                    <article class="card h-100"><div class="card-body">
                        <h2 class="h5 text-break">{{ $survei->kost->nama_kost }}</h2>
                        @include('components.badge-status', ['status' => $survei->status_pengajuan])
                        <p class="mt-3 mb-1">Tanggal: {{ $survei->tanggal_survei }}</p>
                        <p class="mb-1">Jam: {{ $survei->jam_survei }}</p>
                        @if ($survei->catatan !== null && $survei->catatan !== '')<p class="mb-0 text-break">Catatan: {{ $survei->catatan }}</p>@endif
                    </div></article>
                </div>
            @endforeach
        </div>
    @endif
@endsection
