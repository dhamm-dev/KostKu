@extends('layouts.publik')

@section('judul', 'Pemesanan Saya')

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h3 mb-1">Pemesanan saya</h1><p class="kk-muted mb-0">Pantau status pemesanan, lakukan pembayaran, atau beri ulasan.</p></div>
        <a href="{{ route('kost.cari') }}" class="btn btn-kk-ghost">Cari kost</a>
    </div>
    @if ($daftarPemesanan->isEmpty())
        <div class="kk-kosong" role="status"><p class="h5">Belum ada pemesanan</p><p>Pesan kamar dari halaman detail kost.</p><a href="{{ route('kost.cari') }}" class="btn btn-kk-ghost">Cari kost</a></div>
    @else
        <div class="row g-3">
            @foreach ($daftarPemesanan as $pemesanan)
                @php($bisaDibatalkan = in_array($pemesanan->status_pemesanan, ['menunggu_respon', 'menunggu_pembayaran', 'menunggu_validasi'], true))
                <div class="col-12 col-md-6">
                    <article class="kk-card p-3 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                                <h2 class="h5 text-break mb-0">
                                    <a href="{{ route('kost.show', $pemesanan->kost->id_kost) }}" class="text-decoration-none text-reset">{{ $pemesanan->kost->nama_kost }}</a>
                                </h2>
                                @include('components.badge-status', ['status' => $pemesanan->status_pemesanan])
                            </div>
                            <p class="mt-2 mb-1">Tanggal mulai: {{ \Illuminate\Support\Carbon::parse($pemesanan->tanggal_mulai)->locale('id')->translatedFormat('d M Y') }}</p>
                            <p class="mb-1">Durasi: {{ $pemesanan->durasi_bulan }} bulan</p>
                            <p class="mb-1">Total biaya: <strong>Rp {{ number_format((float) $pemesanan->total_biaya, 0, ',', '.') }}</strong></p>
                            @if ($pemesanan->metode_pembayaran)
                                <p class="mb-1">Metode bayar: {{ $pemesanan->metode_pembayaran }}</p>
                            @endif
                            <p class="mb-0 small kk-muted">HP Pemilik: {{ $pemesanan->kost->pengguna->nomor_telepon }}</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-3 pt-2 border-top border-dark border-opacity-10">
                            <a href="{{ route('mahasiswa.pemesanan.show', $pemesanan->id_pemesanan) }}" class="btn {{ $pemesanan->status_pemesanan === 'menunggu_pembayaran' ? 'btn-kk' : 'btn-kk-ghost' }}">
                                {{ $pemesanan->status_pemesanan === 'menunggu_pembayaran' ? 'Bayar Sekarang' : 'Lihat Status' }}
                            </a>
                            @if ($pemesanan->status_pemesanan === 'dibayar' && ! $pemesanan->ulasan)
                                <a href="{{ route('mahasiswa.ulasan.create', $pemesanan->id_pemesanan) }}" class="btn btn-kk">Tulis Ulasan</a>
                            @elseif ($pemesanan->ulasan)
                                <span class="kk-badge kk-badge-ok align-self-center">Sudah diulas</span>
                            @endif
                            @if ($bisaDibatalkan)
                                <form method="POST" action="{{ route('mahasiswa.pemesanan.batalkan', $pemesanan->id_pemesanan) }}" onsubmit="return confirm('Yakin ingin membatalkan pemesanan kamar ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-kk-danger">Batalkan</button>
                                </form>
                            @endif
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif
@endsection
