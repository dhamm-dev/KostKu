@extends('layouts.admin')

@section('judul', 'Dasbor Admin')

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Dasbor Admin</h1>
            <p class="text-body-secondary mb-0">Ringkasan verifikasi kost, validasi pembayaran, dan data platform KOSTKU.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-primary">Verifikasi Kost</a>
            <a href="{{ route('admin.validasi.index') }}" class="btn btn-outline-primary">Validasi Pembayaran</a>
            <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-outline-secondary">Kelola Fasilitas</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-warning h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-body-secondary small mb-1">Kost Menunggu Verifikasi</p>
                    <p class="display-6 fw-bold mb-2">{{ $kostMenunggu }}</p>
                    <a href="{{ route('admin.verifikasi.index') }}" class="small text-decoration-none fw-semibold">Tinjau sekarang →</a>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-info h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-body-secondary small mb-1">Pembayaran Menunggu Validasi</p>
                    <p class="display-6 fw-bold mb-2">{{ $pembayaranMenunggu }}</p>
                    <a href="{{ route('admin.validasi.index') }}" class="small text-decoration-none fw-semibold">Periksa bukti bayar →</a>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-success h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-body-secondary small mb-1">Kost Terverifikasi</p>
                    <p class="display-6 fw-bold mb-2">{{ $kostTerverifikasi }} <small class="fs-6 fw-normal text-body-secondary">/ {{ $kostTotal }} total</small></p>
                    <span class="small text-body-secondary">Aktif tampil di pencarian</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="text-body-secondary small mb-1">Pemesanan Dibayar</p>
                    <p class="display-6 fw-bold mb-2">{{ $pemesananDibayar }}</p>
                    <span class="small text-body-secondary">Total Rp {{ number_format($totalTransaksiDibayar, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-body-secondary small mb-1">Mahasiswa Terdaftar</p>
                        <p class="h4 fw-bold mb-0">{{ $jumlahMahasiswa }}</p>
                    </div>
                    <span class="badge text-bg-light border">Mahasiswa</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-body-secondary small mb-1">Pemilik Kost Terdaftar</p>
                        <p class="h4 fw-bold mb-0">{{ $jumlahPemilik }}</p>
                    </div>
                    <span class="badge text-bg-light border">Pemilik</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-body-secondary small mb-1">Master Fasilitas</p>
                        <p class="h4 fw-bold mb-0">{{ $jumlahFasilitas }}</p>
                    </div>
                    <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-sm btn-outline-primary">Kelola</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-6">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0">Antrean Verifikasi Kost</h2>
                    <a href="{{ route('admin.verifikasi.index') }}" class="small">Lihat semua</a>
                </div>
                <div class="card-body p-0">
                    @if ($antreanVerifikasi->isEmpty())
                        <p class="p-3 mb-0 text-body-secondary">Tidak ada kost yang menunggu verifikasi.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Kost</th>
                                        <th>Pemilik & HP</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($antreanVerifikasi as $kost)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $kost->nama_kost }}</div>
                                                <div class="small text-body-secondary">{{ ucfirst($kost->kategori) }} · Rp {{ number_format((float) $kost->harga_bulanan, 0, ',', '.') }}/bln</div>
                                            </td>
                                            <td>
                                                <div>{{ $kost->pengguna->nama_pengguna }}</div>
                                                <div class="small text-body-secondary">{{ $kost->pengguna->nomor_telepon }}</div>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.verifikasi.show', $kost->id_kost) }}" class="btn btn-sm btn-outline-primary">Tinjau</a>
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
                    <h2 class="h5 mb-0">Antrean Validasi Pembayaran</h2>
                    <a href="{{ route('admin.validasi.index') }}" class="small">Lihat semua</a>
                </div>
                <div class="card-body p-0">
                    @if ($antreanValidasi->isEmpty())
                        <p class="p-3 mb-0 text-body-secondary">Belum ada bukti pembayaran menunggu validasi.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Kost & Pemesan</th>
                                        <th>Total & Metode</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($antreanValidasi as $pemesanan)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $pemesanan->kost->nama_kost }}</div>
                                                <div class="small text-body-secondary">{{ $pemesanan->pengguna->nama_pengguna }} ({{ $pemesanan->pengguna->nomor_telepon }})</div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">Rp {{ number_format((float) $pemesanan->total_biaya, 0, ',', '.') }}</div>
                                                <div class="small text-body-secondary">{{ $pemesanan->metode_pembayaran ?? 'Bukti DP' }}</div>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.validasi.index') }}" class="btn btn-sm btn-outline-primary">Periksa</a>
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
@endsection
