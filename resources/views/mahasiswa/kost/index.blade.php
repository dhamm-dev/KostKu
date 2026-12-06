@extends('layouts.publik')

@section('judul', $hasilPencarian ? 'Cari Kost' : 'Beranda')

@section('isi')
    @if (! $hasilPencarian)
        <section class="kk-hero row align-items-center g-4" aria-labelledby="judul-hero">
            <div class="col-12 col-lg-5">
                <h1 id="judul-hero" class="kk-h1">Temukan Kost Impianmu</h1>
                <p class="kk-hero-teks mt-3">Cari kost terverifikasi di sekitar kampus, ajukan jadwal survei, dan pesan kamar dengan aman.</p>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="{{ route('kost.cari') }}" class="btn btn-kk">Cari Kost</a>
                    <a href="#cara-penggunaan" class="btn btn-kk-ghost">Cara Penggunaan</a>
                </div>
            </div>
            <div class="col-12 col-lg-7">
                <img class="kk-hero-gambar" src="{{ asset('assets/img/hero-kost.svg') }}" alt="Ilustrasi bangunan kost" width="720" height="480" fetchpriority="high">
            </div>
        </section>
    @else
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h1 class="h2 mb-0">Cari Kost</h1>
            <a href="{{ url('/') }}" class="btn btn-kk-ghost btn-sm">Kembali ke Beranda</a>
        </div>
    @endif

    @if ($pesanFilter->isNotEmpty())
        <div class="alert alert-danger mt-3" role="alert">
            <ul class="mb-0">@foreach ($pesanFilter->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if (! $hasilPencarian)
    <form id="cari-kost" method="GET" action="{{ route('kost.cari') }}" class="kk-search kk-pencarian mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-6 col-lg-4">
                <label for="cari" class="form-label">Nama atau alamat</label>
                <input id="cari" name="cari" class="form-control kk-field" maxlength="100" value="{{ $filter['cari'] ?? '' }}" placeholder="Nama atau alamat kost">
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select id="kategori" name="kategori" class="form-select kk-field">
                    <option value="">Semua kategori</option>
                    <option value="putra" @if (($filter['kategori'] ?? '') === 'putra') selected @endif>Putra</option>
                    <option value="putri" @if (($filter['kategori'] ?? '') === 'putri') selected @endif>Putri</option>
                    <option value="campur" @if (($filter['kategori'] ?? '') === 'campur') selected @endif>Campur</option>
                </select>
            </div>
            <div class="col-12 col-md-6 col-lg-2">
                <label for="harga_min" class="form-label">Harga min (Rp)</label>
                <input id="harga_min" name="harga_min" type="number" min="0" step="10000" class="form-control kk-field" placeholder="500000" value="{{ $filter['harga_min'] ?? '' }}">
            </div>
            <div class="col-12 col-md-6 col-lg-2">
                <label for="harga_max" class="form-label">Harga maks (Rp)</label>
                <input id="harga_max" name="harga_max" type="number" min="0" step="10000" class="form-control kk-field" placeholder="2000000" value="{{ $filter['harga_max'] ?? '' }}">
            </div>
            <div class="col-12 col-lg-1 d-grid"><button class="btn btn-kk" type="submit">Cari</button></div>
        </div>
        <div class="mt-3">
            <button class="btn btn-kk-ghost" type="button" data-bs-toggle="collapse" data-bs-target="#filter-lanjutan" aria-expanded="false" aria-controls="filter-lanjutan">Filter lanjutan</button>
            <div class="collapse" id="filter-lanjutan">
                <div class="row g-3 pt-3">
                    <div class="col-12 col-md-6">
                        <label for="jarak_meter" class="form-label">Jarak maksimal dari kampus (meter)</label>
                        <input id="jarak_meter" name="jarak_meter" type="number" min="0" max="999999" step="100" class="form-control kk-field" placeholder="Contoh: 2000" value="{{ $filter['jarak_meter'] ?? '' }}">
                    </div>
                    <fieldset class="col-12">
                        <legend class="fs-6">Fasilitas</legend>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ($fasilitas as $item)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" id="fasilitas-{{ $item->id_fasilitas }}" value="{{ $item->id_fasilitas }}" @if (in_array($item->id_fasilitas, $filter['fasilitas'] ?? [])) checked @endif>
                                    <label class="form-check-label" for="fasilitas-{{ $item->id_fasilitas }}">{{ $item->nama_fasilitas }}</label>
                                </div>
                            @endforeach
                        </div>
                    </fieldset>
                    <div class="col-12"><div class="form-check">
                        <input class="form-check-input" type="checkbox" id="tersedia" name="tersedia" value="1" @if (! empty($filter['tersedia'])) checked @endif>
                        <label class="form-check-label" for="tersedia">Hanya kamar tersedia</label>
                    </div></div>
                    <div class="col-12"><a href="{{ route('kost.cari') }}" class="btn btn-kk-ghost">Hapus filter</a></div>
                </div>
            </div>
        </div>
    </form>
    @endif

    @if ($hasilPencarian)
        <button class="btn btn-kk-ghost d-lg-none mb-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#panel-filter" aria-controls="panel-filter">Filter Pencarian</button>
        <div class="row g-4">
            <aside class="col-12 col-lg-3">
                <div class="offcanvas-lg offcanvas-start kk-panel-filter" tabindex="-1" id="panel-filter" aria-labelledby="judul-filter">
                    <div class="offcanvas-header"><h2 id="judul-filter" class="h5 mb-0">Filter Pencarian</h2><button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#panel-filter" aria-label="Tutup filter"></button></div>
                    <div class="offcanvas-body d-block">
                        <form method="GET" action="{{ route('kost.cari') }}">
                            <div class="mb-3"><label for="hasil-cari" class="form-label">Nama atau alamat</label><input id="hasil-cari" name="cari" class="form-control kk-field" maxlength="100" placeholder="Ketik nama / alamat..." value="{{ $filter['cari'] ?? '' }}"></div>
                            <div class="mb-3"><label for="hasil-kategori" class="form-label">Kategori</label><select id="hasil-kategori" name="kategori" class="form-select kk-field">
                                <option value="">Semua kategori</option><option value="putra" @if (($filter['kategori'] ?? '') === 'putra') selected @endif>Putra</option><option value="putri" @if (($filter['kategori'] ?? '') === 'putri') selected @endif>Putri</option><option value="campur" @if (($filter['kategori'] ?? '') === 'campur') selected @endif>Campur</option>
                            </select></div>
                            <div class="mb-3"><label for="hasil-min" class="form-label">Harga minimum (Rp)</label><input id="hasil-min" name="harga_min" type="number" min="0" step="10000" class="form-control kk-field" placeholder="Contoh: 500000" value="{{ $filter['harga_min'] ?? '' }}"></div>
                            <div class="mb-3"><label for="hasil-max" class="form-label">Harga maksimum (Rp)</label><input id="hasil-max" name="harga_max" type="number" min="0" step="10000" class="form-control kk-field" placeholder="Contoh: 2000000" value="{{ $filter['harga_max'] ?? '' }}"></div>
                            <div class="mb-3"><label for="hasil-jarak" class="form-label">Jarak maksimal (meter)</label><input id="hasil-jarak" name="jarak_meter" type="number" min="0" max="999999" step="100" class="form-control kk-field" placeholder="Contoh: 3000" value="{{ $filter['jarak_meter'] ?? '' }}"></div>
                            <fieldset class="mb-3"><legend class="fs-6">Fasilitas</legend>@foreach ($fasilitas as $item)<div class="form-check"><input class="form-check-input" type="checkbox" name="fasilitas[]" id="hasil-fasilitas-{{ $item->id_fasilitas }}" value="{{ $item->id_fasilitas }}" @if (in_array($item->id_fasilitas, $filter['fasilitas'] ?? [])) checked @endif><label class="form-check-label" for="hasil-fasilitas-{{ $item->id_fasilitas }}">{{ $item->nama_fasilitas }}</label></div>@endforeach</fieldset>
                            <div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="hasil-tersedia" name="tersedia" value="1" @if (! empty($filter['tersedia'])) checked @endif><label class="form-check-label" for="hasil-tersedia">Hanya kamar tersedia</label></div>
                            <div class="d-grid gap-2"><button class="btn btn-kk" type="submit">Terapkan Filter</button><a href="{{ route('kost.cari') }}" class="btn btn-kk-ghost">Hapus filter</a></div>
                        </form>
                    </div>
                </div>
            </aside>
            <div class="col-12 col-lg-9">
    @endif

    <section class="kk-section" aria-labelledby="hasil-kost">
        <div class="d-flex flex-wrap align-items-baseline justify-content-between gap-2 mb-4">
            <h2 id="hasil-kost" class="h3 mb-0">@if ($hasilPencarian) Hasil pencarian @else Kost Pilihan @endif</h2>
            @if ($hasilPencarian)<p class="kk-muted mb-0">{{ $daftarKost->total() }} kost ditemukan</p>@endif
        </div>
        @if (! $hasilPencarian && $kostPilihan->isEmpty())
            <div class="kk-kosong" role="status"><p class="h5">Belum ada kost pilihan</p><p>Kost terverifikasi akan tampil di sini.</p></div>
        @elseif ($hasilPencarian && $daftarKost->isEmpty())
            @if ($daftarKost->total() > 0)
                <div class="alert alert-secondary" role="status">Halaman ini tidak tersedia.</div>
                <a class="btn btn-kk-ghost" href="{{ $daftarKost->url($daftarKost->lastPage()) }}">Ke halaman terakhir</a>
            @else
                <div class="kk-kosong" role="status"><img src="{{ asset('assets/img/placeholder-kost.svg') }}" alt="" width="96" height="72" aria-hidden="true"><p class="h5 mt-2">Belum ada kost yang cocok</p><p>Coba ubah kata kunci atau filter.</p><a href="{{ route('kost.cari') }}" class="btn btn-kk-ghost">Hapus filter</a></div>
            @endif
        @else
            <div class="row g-3">
                @foreach ($hasilPencarian ? $daftarKost : $kostPilihan as $kost)
                    <div class="col-12 col-md-6 col-lg-4">
                        @include('components.kartu-kost', ['kost' => $kost, 'url' => route('kost.show', $kost->id_kost)])
                    </div>
                @endforeach
            </div>
            @if ($hasilPencarian)
            <nav class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4" aria-label="Halaman hasil pencarian">
                @if ($daftarKost->previousPageUrl())<a class="btn btn-kk-ghost" href="{{ $daftarKost->previousPageUrl() }}">Sebelumnya</a>@endif
                <span>Halaman {{ $daftarKost->currentPage() }} dari {{ $daftarKost->lastPage() }}</span>
                @if ($daftarKost->nextPageUrl())<a class="btn btn-kk-ghost" href="{{ $daftarKost->nextPageUrl() }}">Berikutnya</a>@endif
            </nav>
            @else
                <a class="btn btn-kk-ghost mt-4" href="{{ route('kost.cari') }}">Lihat semua kost</a>
            @endif
        @endif
    </section>
    @if ($hasilPencarian)</div></div>@endif

    @if (! $hasilPencarian)
        <section class="kk-mengapa kk-section mb-5" aria-labelledby="mengapa-kostku">
            <h2 id="mengapa-kostku" class="h3 mb-4">Mengapa KOSTKU</h2>
            <div class="row g-3">
                <div class="col-12 col-md-4"><div class="kk-tile h-100"><h3 class="h5">Terverifikasi admin</h3><p class="mb-0">Properti diperiksa admin sebelum terverifikasi dan tampil di pencarian.</p></div></div>
                <div class="col-12 col-md-4"><div class="kk-tile h-100"><h3 class="h5">Survei dulu, baru sewa</h3><p class="mb-0">Ajukan jadwal kunjungan untuk melihat kondisi kost secara langsung.</p></div></div>
                <div class="col-12 col-md-4"><div class="kk-tile h-100"><h3 class="h5">Pembayaran aman</h3><p class="mb-0">Bayar via Transfer Bank atau E-Money, lalu bukti pembayaran divalidasi admin.</p></div></div>
            </div>
        </section>

        <section id="cara-penggunaan" class="kk-section pt-2" aria-labelledby="judul-panduan-beranda">
            <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-4">
                <div>
                    <h2 id="judul-panduan-beranda" class="h3 mb-1">Cara Menggunakan KOSTKU</h2>
                    <p class="kk-muted mb-0">Panduan singkat mencari hingga memesan kamar kost.</p>
                </div>
                <a href="{{ route('panduan') }}" class="btn btn-kk-ghost">Panduan Lengkap</a>
            </div>
            <div class="row g-3">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="kk-panduan-step">
                        <span class="kk-panduan-num">1</span>
                        <h3 class="h5">Cari & Saring Kost</h3>
                        <p class="mb-0 kk-muted">Gunakan kolom pencarian dan filter kategori, harga, jarak, serta fasilitas sesuai kebutuhanmu.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="kk-panduan-step">
                        <span class="kk-panduan-num">2</span>
                        <h3 class="h5">Ajukan Survei / Pesan</h3>
                        <p class="mb-0 kk-muted">Masuk dengan akun mahasiswa (nama asli & nomor HP), lalu ajukan jadwal survei atau langsung pesan kamar.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="kk-panduan-step">
                        <span class="kk-panduan-num">3</span>
                        <h3 class="h5">Bayar Bank / E-Money</h3>
                        <p class="mb-0 kk-muted">Setelah disetujui pemilik, pilih Bank (BCA/BRI/BNI/Mandiri) atau E-Money (GoPay/OVO/DANA/ShopeePay) dan unggah bukti.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="kk-panduan-step">
                        <span class="kk-panduan-num">4</span>
                        <h3 class="h5">Validasi & Ulasan</h3>
                        <p class="mb-0 kk-muted">Admin memvalidasi pembayaranmu. Setelah berstatus Dibayar, kamu bisa menulis ulasan kost.</p>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
