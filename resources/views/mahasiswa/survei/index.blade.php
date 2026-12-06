@extends('layouts.publik')

@section('judul', 'Survei Saya')

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h3 mb-1">Survei saya</h1><p class="kk-muted mb-0">Lihat dan kelola pengajuan jadwal survei kost Anda.</p></div>
        <a href="{{ route('kost.cari') }}" class="btn btn-kk-ghost">Cari kost</a>
    </div>
    @if ($daftarSurvei->isEmpty())
        <div class="kk-kosong" role="status"><p class="h5">Belum ada survei</p><p>Ajukan survei dari halaman detail kost.</p><a href="{{ route('kost.cari') }}" class="btn btn-kk-ghost">Cari kost</a></div>
    @else
        <div class="row g-3">
            @foreach ($daftarSurvei as $survei)
                @php($bisaDibatalkan = $survei->status_pengajuan === 'menunggu' || ($survei->status_pengajuan === 'disetujui' && $survei->tanggal_survei >= $hariIni))
                <div class="col-12 col-md-6">
                    <article class="kk-card p-3 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                                <h2 class="h5 text-break mb-0">
                                    <a href="{{ route('kost.show', $survei->kost->id_kost) }}" class="text-decoration-none text-reset">{{ $survei->kost->nama_kost }}</a>
                                </h2>
                                @include('components.badge-status', ['status' => $survei->status_pengajuan])
                            </div>
                            <p class="kk-muted small mb-2 text-break">{{ $survei->kost->alamat }}</p>
                            <p class="mb-1">Tanggal: {{ \Illuminate\Support\Carbon::parse($survei->tanggal_survei)->locale('id')->translatedFormat('d M Y') }}</p>
                            <p class="mb-1">Jam: {{ \Illuminate\Support\Carbon::parse($survei->jam_survei)->format('H.i') }} WIB</p>
                            <p class="mb-1">HP Pemilik: <strong>{{ $survei->kost->pengguna->nomor_telepon }}</strong></p>
                            @if ($survei->catatan !== null && $survei->catatan !== '')
                                <p class="mb-0 text-break">Catatan: {{ $survei->catatan }}</p>
                            @endif
                        </div>
                        @if ($bisaDibatalkan)
                            <div class="mt-3 pt-2 border-top border-dark border-opacity-10">
                                <form method="POST" action="{{ route('mahasiswa.survei.batalkan', $survei->id_survei) }}" onsubmit="return confirm('Yakin ingin membatalkan pengajuan survei ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-kk-danger">Batalkan Survei</button>
                                </form>
                            </div>
                        @endif
                    </article>
                </div>
            @endforeach
        </div>
    @endif
@endsection
