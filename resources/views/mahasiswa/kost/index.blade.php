@extends('layouts.publik')

@section('judul', 'Cari Kost')

@section('isi')
    <section class="publik-intro mb-4">
        <h1>Temukan kost untuk masa kuliahmu.</h1>
        <p>Cari kost berdasarkan nama, alamat, fasilitas, dan kebutuhanmu.</p>
    </section>

    @if ($pesanFilter->isNotEmpty())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($pesanFilter->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="GET" action="{{ url('/') }}" class="card border-0 shadow-sm mb-5">
        <div class="card-body p-3 p-md-4">
            <h2 class="h5 mb-3">Cari dan saring kost</h2>
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="cari" class="form-label">Nama atau alamat</label>
                    <input id="cari" name="cari" class="form-control" maxlength="100" value="{{ $filter['cari'] ?? '' }}">
                </div>
                <div class="col-12 col-md-6">
                    <label for="kategori" class="form-label">Kategori</label>
                    <select id="kategori" name="kategori" class="form-select">
                        <option value="">Semua kategori</option>
                        <option value="putra" @if (($filter['kategori'] ?? '') === 'putra') selected @endif>Putra</option>
                        <option value="putri" @if (($filter['kategori'] ?? '') === 'putri') selected @endif>Putri</option>
                        <option value="campur" @if (($filter['kategori'] ?? '') === 'campur') selected @endif>Campur</option>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label for="harga_min" class="form-label">Harga minimum (Rp)</label>
                    <input id="harga_min" name="harga_min" type="number" min="0" step="0.01" class="form-control" value="{{ $filter['harga_min'] ?? '' }}">
                </div>
                <div class="col-12 col-md-4">
                    <label for="harga_max" class="form-label">Harga maksimum (Rp)</label>
                    <input id="harga_max" name="harga_max" type="number" min="0" step="0.01" class="form-control" value="{{ $filter['harga_max'] ?? '' }}">
                </div>
                <div class="col-12 col-md-4">
                    <label for="jarak_meter" class="form-label">Jarak maksimal dari kampus (meter)</label>
                    <input id="jarak_meter" name="jarak_meter" type="number" min="0" max="999999" step="1" class="form-control" value="{{ $filter['jarak_meter'] ?? '' }}">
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
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="tersedia" name="tersedia" value="1" @if (! empty($filter['tersedia'])) checked @endif>
                        <label class="form-check-label" for="tersedia">Hanya kamar tersedia</label>
                    </div>
                </div>
                <div class="col-12 d-flex flex-wrap gap-2">
                    <button class="btn btn-kostku py-3" type="submit">Cari kost</button>
                    <a class="btn btn-kostku-outline py-3" href="{{ url('/') }}">Reset penyaring</a>
                </div>
            </div>
        </div>
    </form>

    <section aria-labelledby="hasil-kost">
        <h2 id="hasil-kost" class="h3 mb-3">Hasil pencarian</h2>
        @if ($daftarKost->isEmpty())
            @if ($daftarKost->total() > 0)
                <div class="alert alert-secondary" role="status">Halaman ini tidak tersedia. Kembali ke halaman hasil sebelumnya.</div>
                <a class="btn btn-kostku-outline py-3" href="{{ $daftarKost->url($daftarKost->lastPage()) }}">Ke halaman terakhir</a>
            @else
                <div class="alert alert-secondary" role="status">Tidak ada kost yang cocok dengan pencarian Anda.</div>
            @endif
        @else
            <div class="row g-3">
                @foreach ($daftarKost as $kost)
                    <div class="col-12 col-md-6 col-lg-4">
                        @include('components.kartu-kost', [
                            'fotoUrl' => $kost->foto->first() ? asset('storage/'.$kost->foto->first()->lokasi_berkas) : null,
                            'nama' => $kost->nama_kost,
                            'alamat' => $kost->alamat,
                            'harga' => 'Rp '.number_format((float) $kost->harga_bulanan, 2, ',', '.').' / bulan',
                            'status' => $kost->status_kost,
                            'url' => route('kost.show', $kost->id_kost),
                        ])
                    </div>
                @endforeach
            </div>
            <nav class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4" aria-label="Halaman hasil pencarian">
                @if ($daftarKost->previousPageUrl())
                    <a class="btn btn-kostku-outline py-3" href="{{ $daftarKost->previousPageUrl() }}">Sebelumnya</a>
                @endif
                <span>Halaman {{ $daftarKost->currentPage() }} dari {{ $daftarKost->lastPage() }}</span>
                @if ($daftarKost->nextPageUrl())
                    <a class="btn btn-kostku-outline py-3" href="{{ $daftarKost->nextPageUrl() }}">Berikutnya</a>
                @endif
            </nav>
        @endif
    </section>
@endsection
