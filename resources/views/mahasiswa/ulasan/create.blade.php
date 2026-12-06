@extends('layouts.publik')

@section('judul', 'Tulis Ulasan')

@section('isi')
    <a href="{{ route('mahasiswa.pemesanan.show', $pemesanan->id_pemesanan) }}" class="d-inline-block py-3 mb-2">Kembali ke status pemesanan</a>
    <h1 class="h3 mb-1">Tulis ulasan</h1>
    <p class="kk-muted mb-4">Untuk <strong>{{ $pemesanan->kost->nama_kost }}</strong></p>

    @if (! empty($pesanValidasi))
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">@foreach ($pesanValidasi as $pesan) @foreach ($pesan as $error)<li>{{ $error }}</li>@endforeach @endforeach</ul>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div id="pesan-bintang-kosong" class="alert alert-danger d-none" role="alert">Silakan pilih nilai bintang (1 sampai 5) terlebih dahulu.</div>

    <form id="form-ulasan" method="POST" action="{{ route('mahasiswa.ulasan.store', $pemesanan->id_pemesanan) }}" class="kk-form-kost">
        @csrf
        <fieldset class="mb-4">
            <legend class="form-label fw-bold">Nilai Kost</legend>
            <div class="kk-bintang-input">
                @foreach ([5, 4, 3, 2, 1] as $nilai)
                    <input type="radio" name="nilai" id="nilai-{{ $nilai }}" value="{{ $nilai }}" aria-label="{{ $nilai }} dari 5" @if (is_scalar($nilaiLama ?? old('nilai')) && (string) ($nilaiLama ?? old('nilai')) === (string) $nilai) checked @endif>
                    <label for="nilai-{{ $nilai }}" title="{{ $nilai }} bintang" aria-hidden="true">★</label>
                @endforeach
            </div>
            <div class="form-text" id="label-nilai-terpilih">Klik bintang (1 sampai 5) untuk memberi penilaian.</div>
        </fieldset>
        <div class="mb-4">
            <label for="komentar" class="form-label fw-bold">Komentar</label>
            <textarea id="komentar" name="komentar" class="form-control kk-field" rows="4" placeholder="Ceritakan kebersihan, kenyamanan, fasilitas, dan keramahan pemilik kost..." required>@if (is_string($komentarLama ?? old('komentar'))){{ $komentarLama ?? old('komentar') }}@endif</textarea>
        </div>
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-kk">Kirim Ulasan</button>
            <a href="{{ route('mahasiswa.pemesanan.show', $pemesanan->id_pemesanan) }}" class="btn btn-kk-ghost">Batal</a>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('form-ulasan');
            const radios = document.querySelectorAll('input[name="nilai"]');
            const labelNilai = document.getElementById('label-nilai-terpilih');
            const peringatan = document.getElementById('pesan-bintang-kosong');
            const keterangan = {
                '1': '1 dari 5 — Kurang memuaskan',
                '2': '2 dari 5 — Cukup',
                '3': '3 dari 5 — Baik',
                '4': '4 dari 5 — Sangat baik',
                '5': '5 dari 5 — Luar biasa'
            };

            function perbaruiTeksNilai() {
                const terpilih = document.querySelector('input[name="nilai"]:checked');
                if (terpilih) {
                    labelNilai.textContent = 'Nilai dipilih: ' + (keterangan[terpilih.value] || terpilih.value + ' dari 5');
                    peringatan.classList.add('d-none');
                }
            }

            radios.forEach(function (radio) {
                radio.addEventListener('change', perbaruiTeksNilai);
            });
            perbaruiTeksNilai();

            form.addEventListener('submit', function (e) {
                if (! document.querySelector('input[name="nilai"]:checked')) {
                    e.preventDefault();
                    peringatan.classList.remove('d-none');
                    peringatan.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        });
    </script>
@endsection
