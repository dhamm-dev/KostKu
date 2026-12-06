@extends('layouts.admin')

@section('judul', 'Pengajuan Survei')

@section('isi')
    <h1 class="h3 mb-1">Pengajuan survei</h1>
    <p class="text-body-secondary mb-4">Tanggapi survei untuk kost milik Anda.</p>

    @if ($daftarSurvei->isEmpty())
        <div class="alert alert-secondary" role="status">Belum ada pengajuan survei untuk kost Anda.</div>
    @else
        <div class="row g-3">
            @foreach ($daftarSurvei as $survei)
                <div class="col-12 col-lg-6">
                    <article class="card h-100"><div class="card-body">
                        <h2 class="h5 text-break">{{ $survei->kost->nama_kost }}</h2>
                        @include('components.badge-status', ['status' => $survei->status_pengajuan])
                        <p class="mt-3 mb-1">Mahasiswa: {{ $survei->pengguna->nama_pengguna }}</p>
                        <p class="mb-1">Nomor HP: <strong>{{ $survei->pengguna->nomor_telepon }}</strong></p>
                        <p class="mb-1">Tanggal: {{ $survei->tanggal_survei }}</p>
                        <p class="mb-1">Jam: {{ $survei->jam_survei }}</p>
                        @if ($survei->catatan !== null && $survei->catatan !== '')<p class="mb-2 text-break">Catatan: {{ $survei->catatan }}</p>@endif
                        @if ($survei->status_pengajuan === 'menunggu')
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <form method="POST" action="{{ route('pemilik.survei.setujui', $survei->id_survei) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-success py-3">Setujui <span class="visually-hidden">survei {{ $survei->kost->nama_kost }}</span></button>
                                </form>
                                <form method="POST" action="{{ route('pemilik.survei.tolak', $survei->id_survei) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger py-3">Tolak <span class="visually-hidden">survei {{ $survei->kost->nama_kost }}</span></button>
                                </form>
                            </div>
                        @endif
                    </div></article>
                </div>
            @endforeach
        </div>
    @endif
@endsection
