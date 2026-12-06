@extends('layouts.publik')

@section('judul', $kost->nama_kost)

@section('isi')
    <nav aria-label="Jejak halaman" class="mb-3"><a href="{{ url('/') }}">Beranda</a> / <a href="{{ route('kost.cari') }}">Cari Kost</a> / <span>{{ $kost->nama_kost }}</span></nav>
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <section aria-labelledby="foto-kost">
                <h2 id="foto-kost" class="visually-hidden">Foto kost</h2>
                @if ($fotoUtama)
                    <img id="foto-utama" class="kk-galeri-utama" src="{{ asset('storage/'.$fotoUtama->lokasi_berkas) }}" alt="Foto {{ $kost->nama_kost }}" width="800" height="450" fetchpriority="high">
                    <p id="foto-terpilih" class="small kk-muted mt-2" aria-live="polite">Foto utama ditampilkan.</p>
                    @if ($kost->foto->count() > 1)
                        <div class="d-flex flex-wrap gap-2 mt-2" aria-label="Pilih foto kost">
                            @foreach ($kost->foto as $foto)
                                <button class="kk-thumb" type="button" data-foto="{{ asset('storage/'.$foto->lokasi_berkas) }}" data-nomor="{{ $loop->iteration }}" aria-label="Tampilkan foto {{ $loop->iteration }} {{ $kost->nama_kost }}" @if ($foto->id_foto === $fotoUtama->id_foto) aria-pressed="true" @else aria-pressed="false" @endif>
                                    <img src="{{ asset('storage/'.$foto->lokasi_berkas) }}" alt="" width="96" height="64" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    @endif
                @else
                    <img class="kk-galeri-utama" src="{{ asset('assets/img/placeholder-kost.svg') }}" alt="Foto kost belum tersedia" width="800" height="450">
                @endif
            </section>

            <section class="mt-4" aria-labelledby="nama-kost">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <h1 id="nama-kost" class="h2 text-break mb-0">{{ $kost->nama_kost }}</h1>
                    <span class="kk-badge kk-badge-netral">{{ ucfirst($kost->kategori) }}</span>
                    @if ($kost->status_kost === 'nonaktif')
                        @include('components.badge-status', ['status' => 'nonaktif'])
                    @endif
                </div>
                @if ($kost->status_kost === 'nonaktif')
                    <p class="mt-2 kk-muted">Kost ini sementara dinonaktifkan dan belum menerima pemesanan atau survei baru.</p>
                @endif
                <p class="mt-2 mb-1 text-break">{{ $kost->alamat }} · <strong>{{ $jarak }} dari kampus</strong></p>
                <p class="mb-0 small kk-muted">Pemilik: <strong>{{ $kost->pengguna->nama_pengguna }}</strong> · Nomor HP: <strong>{{ $kost->pengguna->nomor_telepon }}</strong></p>
            </section>
        </div>

        <aside class="col-12 col-lg-4" aria-label="Pemesanan dan survei">
            <div class="kk-panel-aksi">
                <p class="h4 mb-1">Rp {{ number_format((float) $kost->harga_bulanan, 0, ',', '.') }} <small class="fs-6 fw-normal">/ bulan</small></p>
                <p class="mb-2">Tersedia <strong>{{ $kost->kamar_tersedia }}</strong> dari {{ $kost->jumlah_kamar }} kamar</p>
                <p class="small kk-muted mb-3">Kontak pemilik: <strong>{{ $kost->pengguna->nomor_telepon }}</strong></p>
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
                <h2 id="deskripsi-kost" class="h4">Deskripsi Kost</h2>
                <p class="text-break" style="white-space: pre-line;">{{ $kost->deskripsi }}</p>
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
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h2 id="ulasan-kost" class="h4 mb-0">Ulasan Penghuni</h2>
                    @if ($pemesananBisaDiulas)
                        <a href="{{ route('mahasiswa.ulasan.create', $pemesananBisaDiulas->id_pemesanan) }}" class="btn btn-kk">Tulis Ulasan</a>
                    @endif
                </div>

                @if ($pemesananBisaDiulas)
                    <div class="alert kk-flash kk-badge-info d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <span>Pemesanan kamu sudah lunas. Bagikan pengalamanmu tinggal di kost ini!</span>
                        <a href="{{ route('mahasiswa.ulasan.create', $pemesananBisaDiulas->id_pemesanan) }}" class="btn btn-sm btn-kk">Tulis Ulasan</a>
                    </div>
                @elseif ($sudahMengulas)
                    <p class="small kk-badge kk-badge-ok mb-3">Terima kasih, kamu sudah memberikan ulasan untuk kost ini.</p>
                @elseif (auth()->check() && auth()->user()->peran === 'mahasiswa')
                    <p class="small kk-muted mb-3">Ulasan dapat ditulis setelah pemesanan kamar di kost ini berstatus <strong>Dibayar</strong>.</p>
                @elseif (! auth()->check())
                    <p class="small kk-muted mb-3"><a href="{{ route('login') }}">Masuk</a> sebagai mahasiswa untuk menulis ulasan setelah pemesanan dibayar.</p>
                @endif

                @if ($kost->ulasan->isEmpty())
                    <p class="kk-muted">Belum ada ulasan untuk kost ini.</p>
                @else
                    <p class="mb-3"><span class="kk-bintang" aria-hidden="true">★</span> Rata-rata nilai: <strong>{{ number_format($rataRataUlasan, 1, ',', '.') }} dari 5</strong> ({{ $kost->ulasan->count() }} ulasan)</p>
                    @foreach ($kost->ulasan as $ulasan)
                        <article class="kk-ulasan p-3 mb-2">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="kk-avatar" aria-hidden="true">{{ $ulasan->inisial }}</span>
                                <div>
                                    <h3 class="h6 mb-0">{{ $ulasan->pengguna->nama_pengguna }}</h3>
                                    <p class="small kk-muted mb-0">{{ $ulasan->tanggal_tampil }}</p>
                                </div>
                            </div>
                            <p class="mb-1"><span class="kk-bintang" aria-hidden="true">★</span> Nilai: <strong>{{ $ulasan->nilai }} dari 5</strong></p>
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
