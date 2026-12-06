@extends('layouts.publik')

@section('judul', $kost->nama_kost)

@section('isi')
    <nav aria-label="Jejak halaman" class="mb-3"><a href="{{ url('/') }}">Beranda</a> / <a href="{{ url('/?hasil=1') }}">Cari Kost</a> / <span>{{ $kost->nama_kost }}</span></nav>
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <section aria-labelledby="foto-kost">
                <h2 id="foto-kost" class="visually-hidden">Foto kost</h2>
                @if ($fotoUtama)
                    <img id="foto-utama" class="kk-galeri-utama" src="{{ asset('storage/'.$fotoUtama->lokasi_berkas) }}" alt="Foto {{ $kost->nama_kost }}" width="800" height="450" fetchpriority="high">
                    <p id="foto-terpilih" class="small mt-2" aria-live="polite">Foto utama ditampilkan.</p>
                    <div class="d-flex flex-wrap gap-2 mt-2" aria-label="Pilih foto kost">
                        @foreach ($kost->foto as $foto)
                            <button class="kk-thumb" type="button" data-foto="{{ asset('storage/'.$foto->lokasi_berkas) }}" data-nomor="{{ $loop->iteration }}" aria-label="Tampilkan foto {{ $loop->iteration }} {{ $kost->nama_kost }}" @if ($foto->id_foto === $fotoUtama->id_foto) aria-pressed="true" @else aria-pressed="false" @endif>
                                <img src="{{ asset('storage/'.$foto->lokasi_berkas) }}" alt="" width="96" height="64" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @else
                    <img class="kk-galeri-utama" src="{{ asset('assets/img/placeholder-kost.svg') }}" alt="Foto kost belum tersedia" width="800" height="450">
                @endif
            </section>

            <section class="mt-4" aria-labelledby="nama-kost">
                <h1 id="nama-kost" class="h2 text-break">{{ $kost->nama_kost }}</h1>
                <span class="kk-badge kk-badge-netral">{{ ucfirst($kost->kategori) }}</span>
                @if ($kost->status_kost === 'nonaktif')
                    @include('components.badge-status', ['status' => 'nonaktif'])
                    <p class="mt-2">Kost ini belum menerima pemesanan atau survei.</p>
                @endif
                <p class="mt-3 text-break">{{ $kost->alamat }} · {{ $jarak }} dari kampus</p>
            </section>
        </div>

        <aside class="col-12 col-lg-4" aria-label="Pemesanan dan survei">
            <div class="kk-panel-aksi">
                <p class="h4">Rp {{ number_format((float) $kost->harga_bulanan, 2, ',', '.') }} <small class="fs-6 fw-normal">/ bulan</small></p>
                <p>Tersedia {{ $kost->kamar_tersedia }} kamar</p>
                <div class="d-grid gap-2">
                    @if ($kost->status_kost === 'terverifikasi' && $kost->kamar_tersedia > 0)
                        <a href="{{ route('mahasiswa.pemesanan.create', $kost->id_kost) }}" class="btn btn-kk">Pesan Kamar</a>
                    @else
                        <button type="button" class="btn btn-outline-secondary" disabled>@if ($kost->kamar_tersedia < 1) Kamar penuh @else Pemesanan tidak tersedia @endif</button>
                    @endif
                    @if ($kost->status_kost === 'terverifikasi')
                        <a href="{{ route('mahasiswa.survei.create', $kost->id_kost) }}" class="btn btn-kk-ghost">Ajukan Survei</a>
                    @else
                        <button type="button" class="btn btn-outline-secondary" disabled>Survei tidak tersedia</button>
                    @endif
                </div>
            </div>
        </aside>

        <div class="col-12 col-lg-8">
            <section aria-labelledby="deskripsi-kost">
                <h2 id="deskripsi-kost" class="h4">Deskripsi</h2>
                <p class="text-break">{{ $kost->deskripsi }}</p>
            </section>

            <section class="my-4" aria-labelledby="fasilitas-kost">
                <h2 id="fasilitas-kost" class="h4">Fasilitas</h2>
                @if ($kost->fasilitas->isEmpty())
                    <p>Fasilitas belum tersedia.</p>
                @else
                    <ul class="list-unstyled d-flex flex-wrap gap-2">
                        @foreach ($kost->fasilitas as $item)<li class="kk-badge kk-badge-netral">@if ($item->ikon_url)<img src="{{ $item->ikon_url }}" width="16" height="16" alt="" aria-hidden="true">@endif {{ $item->nama_fasilitas }}</li>@endforeach
                    </ul>
                @endif
            </section>

            <section class="my-4" aria-labelledby="ulasan-kost">
                <h2 id="ulasan-kost" class="h4">Ulasan</h2>
                @if ($kost->ulasan->isEmpty())
                    <p>Belum ada ulasan.</p>
                @else
                    <p><span class="kk-bintang" aria-hidden="true">★</span> Rata-rata nilai: {{ number_format($rataRataUlasan, 1, ',', '.') }} dari 5 ({{ $kost->ulasan->count() }} ulasan)</p>
                    @foreach ($kost->ulasan as $ulasan)
                        <article class="kk-ulasan p-3 mb-2">
                            <div class="d-flex align-items-center gap-2 mb-2"><span class="kk-avatar" aria-hidden="true">{{ $ulasan->inisial }}</span><h3 class="h6 mb-0">{{ $ulasan->pengguna->nama_pengguna }}</h3></div>
                            <p class="small mb-1">{{ $ulasan->tanggal_tampil }}</p>
                            <p class="mb-1"><span class="kk-bintang" aria-hidden="true">★</span> Nilai: {{ $ulasan->nilai }} dari 5</p>
                            <p class="mb-0 text-break">{{ $ulasan->komentar }}</p>
                        </article>
                    @endforeach
                @endif
            </section>
        </div>

    </div>
    <script>
        document.querySelectorAll('[data-foto]').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                document.getElementById('foto-utama').src = tombol.dataset.foto;
                document.querySelectorAll('[data-foto]').forEach(function (item) { item.setAttribute('aria-pressed', 'false'); });
                tombol.setAttribute('aria-pressed', 'true');
                document.getElementById('foto-terpilih').textContent = 'Foto ' + tombol.dataset.nomor + ' ditampilkan.';
            });
        });
    </script>
@endsection
