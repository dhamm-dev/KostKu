@extends('layouts.publik')

@section('judul', 'Status Pemesanan')

@section('isi')
    <a href="{{ route('mahasiswa.pemesanan.index') }}" class="d-inline-block py-3 mb-2">Kembali ke pemesanan saya</a>
    <h1 class="h3 mb-1">Status pemesanan</h1>
    <p class="kk-muted mb-4">{{ $pemesanan->kost->nama_kost }} · {{ $pemesanan->kost->alamat }}</p>

    <article class="kk-form-kost mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            @include('components.badge-status', ['status' => $pemesanan->status_pemesanan])
            @if (in_array($pemesanan->status_pemesanan, ['menunggu_respon', 'menunggu_pembayaran', 'menunggu_validasi'], true))
                <form method="POST" action="{{ route('mahasiswa.pemesanan.batalkan', $pemesanan->id_pemesanan) }}" onsubmit="return confirm('Yakin ingin membatalkan pemesanan kamar ini?')">
                    @csrf
                    <button type="submit" class="btn btn-kk-danger">Batalkan Pemesanan</button>
                </form>
            @endif
        </div>
        <div class="row g-2">
            <div class="col-12 col-sm-6">
                <p class="mb-1">Tanggal mulai: <strong>{{ \Illuminate\Support\Carbon::parse($pemesanan->tanggal_mulai)->locale('id')->translatedFormat('d M Y') }}</strong></p>
                <p class="mb-1">Durasi sewa: <strong>{{ $pemesanan->durasi_bulan }} bulan</strong></p>
                <p class="mb-0">Total biaya: <strong>Rp {{ number_format((float) $pemesanan->total_biaya, 0, ',', '.') }}</strong></p>
            </div>
            <div class="col-12 col-sm-6">
                <p class="mb-1">Pemilik kost: <strong>{{ $pemesanan->kost->pengguna->nama_pengguna }}</strong></p>
                <p class="mb-1">Nomor HP pemilik: <strong>{{ $pemesanan->kost->pengguna->nomor_telepon }}</strong></p>
                @if ($pemesanan->metode_pembayaran)
                    <p class="mb-0">Metode pembayaran: <strong>{{ $pemesanan->metode_pembayaran }}</strong></p>
                @endif
            </div>
        </div>
    </article>

    <h2 class="h4 mb-3">Tahap pemesanan</h2>
    <ol class="kk-tahap mb-4">
        @foreach ($langkah as $item)
            @php($indeks = $loop->index)
            @if (in_array($pemesanan->status_pemesanan, ['ditolak', 'dibatalkan'], true))
                <li>{{ $item }}</li>
            @elseif ($indeks < $tahapAktif)
                <li class="selesai">{{ $item }}</li>
            @elseif ($indeks === $tahapAktif)
                <li class="aktif">{{ $item }}</li>
            @else
                <li>{{ $item }}</li>
            @endif
        @endforeach
    </ol>
    @if ($pemesanan->status_pemesanan === 'ditolak')
        <p class="kk-badge kk-badge-bad mb-4">Pemesanan ditolak oleh pemilik kost.</p>
    @elseif ($pemesanan->status_pemesanan === 'dibatalkan')
        <p class="kk-badge kk-badge-bad mb-4">Pemesanan telah Anda batalkan.</p>
    @endif

    @if ($pemesanan->status_pemesanan === 'dibayar' && ! $pemesanan->ulasan)
        <div class="kk-form-kost mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="h5 mb-1">Bagikan pengalamanmu</h2>
                <p class="mb-0 kk-muted">Pembayaran sudah tervalidasi. Yuk tulis ulasan untuk {{ $pemesanan->kost->nama_kost }}!</p>
            </div>
            <a href="{{ route('mahasiswa.ulasan.create', $pemesanan->id_pemesanan) }}" class="btn btn-kk">Tulis Ulasan</a>
        </div>
    @elseif ($pemesanan->ulasan)
        <div class="kk-form-kost mb-4">
            <h2 class="h5 mb-2">Ulasan Anda</h2>
            <p class="mb-1"><span class="kk-bintang" aria-hidden="true">★</span> {{ $pemesanan->ulasan->nilai }} dari 5</p>
            <p class="mb-0 text-break">{{ $pemesanan->ulasan->komentar }}</p>
        </div>
    @endif

    @if ($pemesanan->status_pemesanan === 'menunggu_pembayaran')
        <h2 class="h4 mb-2">Pembayaran via Bank atau E-Money</h2>
        <p class="kk-muted mb-3">Pilih metode pembayaran yang kamu inginkan, transfer sesuai nominal tagihan, lalu unggah bukti pembayarannya untuk divalidasi admin.</p>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('mahasiswa.pemesanan.bukti', $pemesanan->id_pemesanan) }}" enctype="multipart/form-data" class="kk-form-kost">
            @csrf
            <input type="hidden" name="bukti_sebelumnya" value="{{ is_string(old('bukti_sebelumnya', $pemesanan->bukti_pembayaran)) ? old('bukti_sebelumnya', $pemesanan->bukti_pembayaran) : '' }}">

            @php($metodeTerpilih = old('metode_pembayaran', $pemesanan->metode_pembayaran ?? 'Transfer Bank BCA'))

            <fieldset class="mb-4">
                <legend class="form-label fw-bold mb-2">1. Pilih Metode Pembayaran</legend>

                <p class="small fw-semibold kk-muted mb-2">Transfer Bank</p>
                <div class="row g-2 mb-3">
                    @foreach ($daftarMetode as $kode => $detail)
                        @if ($detail['kategori'] === 'Transfer Bank')
                            <div class="col-6 col-md-3">
                                <input class="form-check-input visually-hidden" type="radio" name="metode_pembayaran" id="metode-{{ $loop->index }}" value="{{ $kode }}" data-kategori="{{ $detail['kategori'] }}" data-nama="{{ $detail['nama'] }}" data-nomor="{{ $detail['nomor'] }}" data-an="{{ $detail['atas_nama'] }}" data-instruksi="{{ $detail['instruksi'] }}" @if ($metodeTerpilih === $kode) checked @endif required>
                                <label class="kk-metode-opsi text-center" for="metode-{{ $loop->index }}">
                                    <span class="d-block fw-bold">{{ $detail['nama'] }}</span>
                                    <span class="small kk-muted">Transfer Bank</span>
                                </label>
                            </div>
                        @endif
                    @endforeach
                </div>

                <p class="small fw-semibold kk-muted mb-2">E-Money / Dompet Digital</p>
                <div class="row g-2">
                    @foreach ($daftarMetode as $kode => $detail)
                        @if ($detail['kategori'] === 'E-Money')
                            <div class="col-6 col-md-3">
                                <input class="form-check-input visually-hidden" type="radio" name="metode_pembayaran" id="metode-{{ $loop->index }}" value="{{ $kode }}" data-kategori="{{ $detail['kategori'] }}" data-nama="{{ $detail['nama'] }}" data-nomor="{{ $detail['nomor'] }}" data-an="{{ $detail['atas_nama'] }}" data-instruksi="{{ $detail['instruksi'] }}" @if ($metodeTerpilih === $kode) checked @endif required>
                                <label class="kk-metode-opsi text-center" for="metode-{{ $loop->index }}">
                                    <span class="d-block fw-bold">{{ $detail['nama'] }}</span>
                                    <span class="small kk-muted">E-Money</span>
                                </label>
                            </div>
                        @endif
                    @endforeach
                </div>
            </fieldset>

            <div class="kk-rekening-box mb-4" aria-live="polite">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div>
                        <span class="small kk-muted d-block">Tujuan Pembayaran (<span id="info-kategori">Transfer Bank</span>)</span>
                        <strong class="fs-5" id="info-nama">Bank BCA</strong>
                    </div>
                    <div class="text-md-end">
                        <span class="small kk-muted d-block">Nominal yang Dibayar</span>
                        <strong class="fs-5">Rp {{ number_format((float) $pemesanan->total_biaya, 0, ',', '.') }}</strong>
                    </div>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2 my-2">
                    <span class="fs-5 fw-bold font-monospace" id="info-nomor">1234 5678 90</span>
                    <button type="button" class="btn btn-sm btn-kk-ghost" id="btn-salin-nomor">Salin Nomor</button>
                    <span class="small text-success fw-semibold d-none" id="status-salin">Tersalin!</span>
                </div>
                <p class="mb-1 small">Atas Nama: <strong id="info-an">KOSTKU Indonesia</strong></p>
                <p class="mb-0 small kk-muted" id="info-instruksi">Transfer ke rekening BCA di atas sesuai nominal tagihan, lalu unggah bukti transfer.</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold" for="bukti_pembayaran">2. Unggah Bukti Pembayaran</label>
                <input class="form-control kk-field" id="bukti_pembayaran" name="bukti_pembayaran" type="file" accept=".jpg,.jpeg,.png,.pdf" required>
                <div class="form-text">Format JPG, JPEG, PNG, atau PDF dengan ukuran maksimal 2 MB.</div>
            </div>
            <div class="d-grid"><button class="btn btn-kk" type="submit">Kirim Pembayaran & Bukti</button></div>
        </form>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const radios = document.querySelectorAll('input[name="metode_pembayaran"]');
                const infoKategori = document.getElementById('info-kategori');
                const infoNama = document.getElementById('info-nama');
                const infoNomor = document.getElementById('info-nomor');
                const infoAn = document.getElementById('info-an');
                const infoInstruksi = document.getElementById('info-instruksi');
                const btnSalin = document.getElementById('btn-salin-nomor');
                const statusSalin = document.getElementById('status-salin');

                function perbaruiMetode() {
                    const aktif = document.querySelector('input[name="metode_pembayaran"]:checked');
                    if (!aktif) return;
                    infoKategori.textContent = aktif.dataset.kategori;
                    infoNama.textContent = aktif.dataset.nama;
                    infoNomor.textContent = aktif.dataset.nomor;
                    infoAn.textContent = aktif.dataset.an;
                    infoInstruksi.textContent = aktif.dataset.instruksi;
                }

                radios.forEach(function (radio) {
                    radio.addEventListener('change', perbaruiMetode);
                });
                perbaruiMetode();

                if (btnSalin) {
                    btnSalin.addEventListener('click', function () {
                        const nomor = infoNomor.textContent.replace(/[\s\-]/g, '');
                        if (navigator.clipboard) {
                            navigator.clipboard.writeText(nomor).then(function () {
                                statusSalin.classList.remove('d-none');
                                setTimeout(function () { statusSalin.classList.add('d-none'); }, 2000);
                            });
                        }
                    });
                }
            });
        </script>
    @endif
@endsection
