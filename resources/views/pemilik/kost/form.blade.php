@extends('layouts.admin')

@section('judul', $kost->exists ? 'Ubah Kost' : 'Daftarkan Kost')

@section('isi')
    <div class="row">
        <div class="col-12 col-xl-9">
            @if ($kost->exists)
                <h1 class="h3 mb-4">Ubah kost</h1>
            @else
                <h1 class="h3 mb-4">Daftarkan kost</h1>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($kost->exists)
                <form method="POST" action="{{ route('pemilik.kost.update', $kost->id_kost) }}" enctype="multipart/form-data">
                @method('PUT')
            @else
                <form method="POST" action="{{ route('pemilik.kost.store') }}" enctype="multipart/form-data">
            @endif
                @csrf
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="nama_kost" class="form-label">Nama kost</label>
                        <input id="nama_kost" name="nama_kost" class="form-control" maxlength="100" value="{{ is_string(old('nama_kost', $kost->nama_kost)) ? old('nama_kost', $kost->nama_kost) : '' }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select id="kategori" name="kategori" class="form-select" required>
                            <option value="">Pilih kategori</option>
                            <option value="putra" @if (old('kategori', $kost->kategori) === 'putra') selected @endif>Putra</option>
                            <option value="putri" @if (old('kategori', $kost->kategori) === 'putri') selected @endif>Putri</option>
                            <option value="campur" @if (old('kategori', $kost->kategori) === 'campur') selected @endif>Campur</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea id="alamat" name="alamat" class="form-control" rows="3" required>@if (is_string(old('alamat', $kost->alamat))){{ old('alamat', $kost->alamat) }}@endif</textarea>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="jarak_meter" class="form-label">Jarak dari kampus (meter)</label>
                        <input id="jarak_meter" name="jarak_meter" class="form-control" type="number" min="0" max="999999" step="1" value="{{ is_scalar(old('jarak_meter', $jarakMeter)) ? old('jarak_meter', $jarakMeter) : '' }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="harga_bulanan" class="form-label">Harga bulanan (Rp)</label>
                        <input id="harga_bulanan" name="harga_bulanan" class="form-control" type="number" min="0" max="9999999999.99" step="0.01" value="{{ is_scalar(old('harga_bulanan', $kost->harga_bulanan)) ? old('harga_bulanan', $kost->harga_bulanan) : '' }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="jumlah_kamar" class="form-label">Jumlah kamar</label>
                        <input id="jumlah_kamar" name="jumlah_kamar" class="form-control" type="number" min="1" max="2147483647" value="{{ is_scalar(old('jumlah_kamar', $kost->jumlah_kamar)) ? old('jumlah_kamar', $kost->jumlah_kamar) : '' }}" required>
                    </div>
                    @if ($kost->exists)
                        <input type="hidden" name="kamar_tersedia_awal" value="{{ is_scalar(old('kamar_tersedia_awal', $kost->kamar_tersedia)) ? old('kamar_tersedia_awal', $kost->kamar_tersedia) : '' }}">
                        <div class="col-12 col-md-6">
                            <label for="kamar_tersedia" class="form-label">Kamar tersedia</label>
                            <input id="kamar_tersedia" name="kamar_tersedia" class="form-control" type="number" min="0" value="{{ is_scalar(old('kamar_tersedia', $kost->kamar_tersedia)) ? old('kamar_tersedia', $kost->kamar_tersedia) : '' }}" required>
                        </div>
                    @endif
                    <div class="col-12">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4" required>@if (is_string(old('deskripsi', $kost->deskripsi))){{ old('deskripsi', $kost->deskripsi) }}@endif</textarea>
                    </div>
                    <fieldset class="col-12">
                        <legend class="fs-6">Fasilitas <span class="text-body-secondary">(pilih minimal satu)</span></legend>
                        @foreach ($fasilitas as $item)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="fasilitas[]" id="fasilitas-{{ $item->id_fasilitas }}" value="{{ $item->id_fasilitas }}" @if (in_array($item->id_fasilitas, is_array(old('fasilitas', $fasilitasTerpilih)) ? old('fasilitas', $fasilitasTerpilih) : [])) checked @endif>
                                <label class="form-check-label" for="fasilitas-{{ $item->id_fasilitas }}">{{ $item->nama_fasilitas }}</label>
                            </div>
                        @endforeach
                    </fieldset>
                    @if ($kost->exists)
                        <fieldset class="col-12">
                            <legend class="fs-6">Foto tersimpan</legend>
                            <p class="text-body-secondary">Pilih satu foto utama. Jika foto utama dihapus, pilih foto pengganti.</p>
                            <div class="row g-3">
                                @foreach ($kost->foto as $foto)
                                    <div class="col-12 col-sm-6 col-lg-4">
                                        <div class="border rounded p-2 h-100">
                                            <img src="{{ asset('storage/'.$foto->lokasi_berkas) }}" alt="Foto {{ $kost->nama_kost }}" class="img-fluid rounded mb-2" width="300" height="200">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="foto_utama" id="utama-{{ $foto->id_foto }}" value="{{ $foto->id_foto }}" @if (is_scalar(old('foto_utama', $foto->foto_utama ? (string) $foto->id_foto : '')) && old('foto_utama', $foto->foto_utama ? (string) $foto->id_foto : '') == $foto->id_foto) checked @endif>
                                                <label class="form-check-label" for="utama-{{ $foto->id_foto }}">Foto utama</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="hapus_foto[]" id="hapus-{{ $foto->id_foto }}" value="{{ $foto->id_foto }}" @if (in_array($foto->id_foto, is_array(old('hapus_foto', [])) ? old('hapus_foto', []) : [])) checked @endif>
                                                <label class="form-check-label" for="hapus-{{ $foto->id_foto }}">Hapus foto ini</label>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif
                    <div class="col-12">
                        <label for="foto" class="form-label">@if ($kost->exists) Tambah foto @else Foto kost @endif</label>
                        <input id="foto" name="foto[]" class="form-control" type="file" accept=".jpg,.jpeg,.png,.webp" multiple @if (! $kost->exists) required @endif>
                        <p class="form-text">JPG, JPEG, PNG, atau WebP; maksimal 2 MB per foto dan 3 foto per pengiriman.</p>
                        <div id="pratinjau-foto" class="row g-3" aria-live="polite"></div>
                        <p id="pesan-pratinjau" class="form-text"></p>
                    </div>
                    @if ($kost->exists)
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="foto_utama" id="utama-baru" value="baru" @if (old('foto_utama') === 'baru') checked @endif>
                                <label class="form-check-label" for="utama-baru">Gunakan foto baru sebagai foto utama</label>
                            </div>
                            <label for="foto_utama_baru" class="form-label mt-2">Nomor urutan foto baru</label>
                            <input id="foto_utama_baru" name="foto_utama_baru" class="form-control" type="number" min="1" value="{{ is_scalar(old('foto_utama_baru')) ? old('foto_utama_baru') : '' }}">
                            <p class="form-text">Jika memilih foto baru sebagai foto utama, masukkan nomor urutnya dalam unggahan.</p>
                            <p class="form-text">Jika penyimpanan gagal, pilih kembali foto baru sebelum mencoba lagi.</p>
                        </div>
                    @else
                        <div class="col-12">
                            <label for="foto_utama_baru" class="form-label">Nomor urutan foto utama</label>
                            <input id="foto_utama_baru" name="foto_utama_baru" class="form-control" type="number" min="1" value="{{ is_scalar(old('foto_utama_baru')) ? old('foto_utama_baru') : '' }}" required>
                            <p class="form-text">Masukkan nomor urutan foto yang dipilih, misalnya 1 untuk foto pertama atau 2 untuk foto kedua.</p>
                            <p class="form-text">Jika penyimpanan gagal, pilih kembali foto sebelum mencoba lagi.</p>
                        </div>
                    @endif
                    <div class="col-12 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary py-2">Simpan</button>
                        <a href="{{ route('pemilik.kost.index') }}" class="btn btn-outline-secondary py-2">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputFoto = document.getElementById('foto');
        const wadah = document.getElementById('pratinjau-foto');
        const pesan = document.getElementById('pesan-pratinjau');
        const inputUtama = document.getElementById('foto_utama_baru');
        const pilihBaru = document.getElementById('utama-baru');
        let urlSementara = [];

        function perbaruiPesanUtama() {
            const urutan = inputUtama.value;
            if (pilihBaru && ! pilihBaru.checked) {
                pesan.textContent = '';
            } else if (urutan && Number(urutan) >= 1 && Number(urutan) <= inputFoto.files.length) {
                pesan.textContent = 'Foto nomor ' + urutan + ' dipilih sebagai foto utama.';
            } else if (urutan) {
                pesan.textContent = 'Nomor foto utama tidak sesuai dengan foto yang dipilih.';
            } else {
                pesan.textContent = '';
            }
        }

        inputUtama.addEventListener('input', perbaruiPesanUtama);
        document.querySelectorAll('input[name="foto_utama"]').forEach(function (radio) {
            radio.addEventListener('change', perbaruiPesanUtama);
        });

        inputFoto.addEventListener('change', function () {
            // URL sementara dilepas saat pilihan berkas diganti.
            urlSementara.forEach(function (url) { URL.revokeObjectURL(url); });
            urlSementara = [];
            wadah.replaceChildren();
            inputUtama.value = '';
            pesan.textContent = '';

            Array.from(inputFoto.files).forEach(function (file, indeks) {
                const kolom = document.createElement('div');
                kolom.className = 'col-12 col-sm-6 col-lg-4';
                const kartu = document.createElement('div');
                kartu.className = 'border rounded p-2 h-100';
                const gambar = document.createElement('img');
                const url = URL.createObjectURL(file);
                urlSementara.push(url);
                gambar.src = url;
                gambar.alt = 'Pratinjau foto ' + (indeks + 1);
                gambar.className = 'img-fluid rounded mb-2';
                gambar.width = 300;
                gambar.height = 200;
                const nama = document.createElement('p');
                nama.className = 'small mb-2 text-break';
                nama.textContent = (indeks + 1) + '. ' + file.name;
                const tombol = document.createElement('button');
                tombol.type = 'button';
                tombol.className = 'btn btn-outline-primary py-2';
                tombol.textContent = 'Pilih sebagai foto utama';
                tombol.addEventListener('click', function () {
                    inputUtama.value = indeks + 1;
                    if (pilihBaru) pilihBaru.checked = true;
                    perbaruiPesanUtama();
                });
                kartu.append(gambar, nama, tombol);
                kolom.append(kartu);
                wadah.append(kolom);
            });
        });
    });
</script>
@endsection
