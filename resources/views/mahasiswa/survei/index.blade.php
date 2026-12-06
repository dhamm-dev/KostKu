@extends('layouts.publik')

@section('judul', 'Survei Saya')

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h3 mb-1">Survei saya</h1><p class="mb-0">Lihat status pengajuan survei Anda.</p></div>
        <a href="{{ url('/?hasil=1') }}" class="btn btn-kk-ghost">Cari kost</a>
    </div>
    @if ($daftarSurvei->isEmpty())
        <div class="kk-kosong" role="status"><p class="h5">Belum ada survei</p><p>Ajukan survei dari halaman detail kost.</p><a href="{{ url('/?hasil=1') }}" class="btn btn-kk-ghost">Cari kost</a></div>
    @else
        <div class="row g-3">
            @foreach ($daftarSurvei as $survei)
                <div class="col-12 col-md-6">
                    <article class="kk-card p-3 h-100">
                        <h2 class="h5 text-break">{{ $survei->kost->nama_kost }}</h2>
                        @include('components.badge-status', ['status' => $survei->status_pengajuan])
                        <p class="mt-3 mb-1">Tanggal: {{ \Illuminate\Support\Carbon::parse($survei->tanggal_survei)->locale('id')->translatedFormat('d M Y') }}</p>
                        <p class="mb-1">Jam: {{ \Illuminate\Support\Carbon::parse($survei->jam_survei)->format('H.i') }}</p>
                        @if ($survei->catatan !== null && $survei->catatan !== '')<p class="mb-0 text-break">Catatan: {{ $survei->catatan }}</p>@endif
                    </article>
                </div>
            @endforeach
        </div>
    @endif
@endsection
