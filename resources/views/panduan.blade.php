@extends('layouts.publik')

@section('judul', 'Cara Penggunaan')

@section('isi')
    <div class="mb-4">
        <h1 class="h2 mb-2">Cara Menggunakan Website KOSTKU</h1>
        <p class="kk-muted mb-0">Panduan lengkap untuk mahasiswa pencari kost dan pemilik properti kost.</p>
    </div>

    <section class="mb-5" aria-labelledby="panduan-mahasiswa">
        <h2 id="panduan-mahasiswa" class="h4 mb-3">Untuk Mahasiswa (Pencari Kost)</h2>
        <div class="row g-3">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="kk-panduan-step">
                    <span class="kk-panduan-num">1</span>
                    <h3 class="h5">Daftar & Lengkapi Profil</h3>
                    <p class="mb-0 kk-muted">Buat akun sebagai <strong>Mahasiswa</strong> menggunakan nama asli dan nomor HP aktif. Kamu bisa memperbarui profil kapan saja lewat menu profil di pojok kanan atas.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="kk-panduan-step">
                    <span class="kk-panduan-num">2</span>
                    <h3 class="h5">Cari & Filter Kost</h3>
                    <p class="mb-0 kk-muted">Buka halaman <a href="{{ route('kost.cari') }}">Cari Kost</a> untuk menyaring kost berdasarkan nama, alamat, kategori (Putra/Putri/Campur), rentang harga, jarak dari kampus, serta fasilitas.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="kk-panduan-step">
                    <span class="kk-panduan-num">3</span>
                    <h3 class="h5">Ajukan Jadwal Survei</h3>
                    <p class="mb-0 kk-muted">Ingin melihat kost dulu? Klik <strong>Ajukan Survei</strong> di halaman detail kost, pilih tanggal & jam kunjungan. Kamu juga dapat membatalkan survei di menu <strong>Survei Saya</strong>.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="kk-panduan-step">
                    <span class="kk-panduan-num">4</span>
                    <h3 class="h5">Pesan Kamar</h3>
                    <p class="mb-0 kk-muted">Klik <strong>Pesan Kamar</strong>, tentukan tanggal mulai sewa dan durasi (1–12 bulan). Pemilik kost akan meninjau dan menyetujui pesananmu. Pesanan bisa dibatalkan sebelum berstatus Dibayar.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="kk-panduan-step">
                    <span class="kk-panduan-num">5</span>
                    <h3 class="h5">Bayar via Bank / E-Money</h3>
                    <p class="mb-0 kk-muted">Setelah disetujui pemilik, buka <strong>Pesanan Saya</strong>, pilih metode <strong>Transfer Bank</strong> (BCA/BRI/BNI/Mandiri) atau <strong>E-Money</strong> (GoPay/OVO/DANA/ShopeePay), lalu unggah bukti bayar.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="kk-panduan-step">
                    <span class="kk-panduan-num">6</span>
                    <h3 class="h5">Validasi Admin & Tulis Ulasan</h3>
                    <p class="mb-0 kk-muted">Admin memvalidasi bukti pembayaranmu. Setelah status menjadi <strong>Dibayar</strong>, kuota kamar otomatis terpesan dan kamu dapat menulis <strong>Ulasan</strong> (bintang 1–5) di detail kost atau pesanan.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-4" aria-labelledby="panduan-pemilik">
        <h2 id="panduan-pemilik" class="h4 mb-3">Untuk Pemilik Kost</h2>
        <div class="row g-3">
            <div class="col-12 col-md-6 col-lg-3">
                <div class="kk-panduan-step">
                    <span class="kk-panduan-num">1</span>
                    <h3 class="h5">Daftar Akun Pemilik</h3>
                    <p class="mb-0 kk-muted">Pilih peran <strong>Pemilik Kost</strong> saat registrasi dengan nama asli dan nomor HP agar mahasiswa dan admin dapat menghubungimu.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="kk-panduan-step">
                    <span class="kk-panduan-num">2</span>
                    <h3 class="h5">Daftarkan Properti & Foto</h3>
                    <p class="mb-0 kk-muted">Masuk ke Dasbor Pemilik, isi data kost lengkap (alamat, jarak, harga, jumlah kamar, deskripsi, fasilitas) dan unggah foto terbaik.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="kk-panduan-step">
                    <span class="kk-panduan-num">3</span>
                    <h3 class="h5">Tunggu Verifikasi Admin</h3>
                    <p class="mb-0 kk-muted">Admin akan memeriksa kelengkapan data dan foto kost. Kost yang terverifikasi akan langsung tampil di pencarian mahasiswa.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="kk-panduan-step">
                    <span class="kk-panduan-num">4</span>
                    <h3 class="h5">Kelola Survei & Pesanan</h3>
                    <p class="mb-0 kk-muted">Setujui atau tolak jadwal survei dan pesanan kamar yang masuk, serta perbarui kuota kamar tersedia kapan saja dari dasbor.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <a href="{{ route('kost.cari') }}" class="btn btn-kk">Mulai Cari Kost</a>
        @guest
            <a href="{{ route('registrasi') }}" class="btn btn-kk-ghost">Daftar Akun Sekarang</a>
        @endguest
    </div>
@endsection
