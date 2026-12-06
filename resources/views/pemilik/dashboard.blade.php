@extends('layouts.admin')

@section('judul', 'Dasbor Pemilik')

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Dasbor Pemilik Kost</h1>
            <p class="text-body-secondary mb-0">Pantau properti kost, jadwal survei masuk, dan pemesanan kamar Anda.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('pemilik.kost.create') }}" class="btn btn-primary">+ Daftarkan Kost</a>
            <a href="{{ route('pemilik.survei.index') }}" class="btn btn-outline-primary">Lihat Survei</a>
            <a href="{{ route('pemilik.pemesanan.index') }}" class="btn btn-outline-secondary">Lihat Pemesanan</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-body-secondary small mb-1">Properti Kost Saya</p>
                    <p class="display-6 fw-bold mb-2">{{ $totalKost }}</p>
                    <span class="small text-body-secondary">{{ $kostTerverifikasi }} terverifikasi · {{ $kostMenunggu }} menunggu</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-success h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-body-secondary small mb-1">Kamar Tersedia</p>
                    <p class="display-6 fw-bold mb-2">{{ $kamarTersedia }} <small class="fs-6 fw-normal text-body-secondary">/ {{ $totalKamar }}</small></p>
                    <a href="{{ route('pemilik.kost.index') }}" class="small text-decoration-none fw-semibold">Kelola kamar →</a>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-warning h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-body-secondary small mb-1">Survei Menunggu Respon</p>
                    <p class="display-6 fw-bold mb-2">{{ $surveiMenunggu }}</p>
                    <a href="{{ route('pemilik.survei.index') }}" class="small text-decoration-none fw-semibold">Tanggapi survei →</a>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-info h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-body-secondary small mb-1">Pemesanan Menunggu Respon</p>
                    <p class="display-6 fw-bold mb-2">{{ $pemesananMenunggu }}</p>
                    <span class="small text-body-secondary">{{ $pemesananDibayar }} lunas (Rp {{ number_format($totalPendapatan, 0, ',', '.') }})</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-6">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0">Pengajuan Survei Terbaru</h2>
                    <a href="{{ route('pemilik.survei.index') }}" class="small">Lihat semua</a>
                </div>
                <div class="card-body p-0">
                    @if ($antreanSurvei->isEmpty())
                        <p class="p-3 mb-0 text-body-secondary">Belum ada pengajuan survei yang menunggu tanggapan.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Mahasiswa & HP</th>
                                        <th>Kost & Jadwal</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($antreanSurvei as $survei)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $survei->pengguna->nama_pengguna }}</div>
                                                <div class="small text-body-secondary">{{ $survei->pengguna->nomor_telepon }}</div>
                                            </td>
                                            <td>
                                                <div>{{ $survei->kost->nama_kost }}</div>
                                                <div class="small text-body-secondary">{{ $survei->tanggal_survei }} · {{ \Illuminate\Support\Carbon::parse($survei->jam_survei)->format('H.i') }} WIB</div>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('pemilik.survei.index') }}" class="btn btn-sm btn-outline-primary">Tanggapi</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0">Pemesanan Menunggu Respon</h2>
                    <a href="{{ route('pemilik.pemesanan.index') }}" class="small">Lihat semua</a>
                </div>
                <div class="card-body p-0">
                    @if ($antreanPemesanan->isEmpty())
                        <p class="p-3 mb-0 text-body-secondary">Belum ada pemesanan kamar yang menunggu respon.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Mahasiswa & HP</th>
                                        <th>Kost & Sewa</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($antreanPemesanan as $pemesanan)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $pemesanan->pengguna->nama_pengguna }}</div>
                                                <div class="small text-body-secondary">{{ $pemesanan->pengguna->nomor_telepon }}</div>
                                            </td>
                                            <td>
                                                <div>{{ $pemesanan->kost->nama_kost }}</div>
                                                <div class="small text-body-secondary">{{ $pemesanan->durasi_bulan }} bln · Rp {{ number_format((float) $pemesanan->total_biaya, 0, ',', '.') }}</div>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('pemilik.pemesanan.index') }}" class="btn btn-sm btn-outline-primary">Proses</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">Daftar Kost Anda</h2>
            <a href="{{ route('pemilik.kost.index') }}" class="small">Kelola semua</a>
        </div>
        <div class="card-body p-0">
            @if ($daftarKost->isEmpty())
                <div class="p-3">
                    <p class="text-body-secondary mb-2">Anda belum mendaftarkan properti kost.</p>
                    <a href="{{ route('pemilik.kost.create') }}" class="btn btn-primary btn-sm">Daftarkan Kost Pertama</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nama Kost</th>
                                <th>Kategori</th>
                                <th>Harga / Bulan</th>
                                <th>Kamar Tersedia</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($daftarKost as $kost)
                                <tr>
                                    <td class="fw-semibold">{{ $kost->nama_kost }}</td>
                                    <td>{{ ucfirst($kost->kategori) }}</td>
                                    <td>Rp {{ number_format((float) $kost->harga_bulanan, 0, ',', '.') }}</td>
                                    <td>{{ $kost->kamar_tersedia }} / {{ $kost->jumlah_kamar }}</td>
                                    <td>@include('components.badge-status', ['status' => $kost->status_kost])</td>
                                    <td class="text-end">
                                        <a href="{{ route('pemilik.kost.edit', $kost->id_kost) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
