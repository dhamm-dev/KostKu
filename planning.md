# PLANNING.md — KOSTKU

Sistem pencarian dan pemesanan kost mahasiswa berbasis web.
Dokumen ini adalah **satu-satunya sumber aturan** untuk AI yang membantu membangun KOSTKU. Baca seluruhnya sebelum menulis kode, dan baca ulang bagian "Aturan Wajib" setiap kali memulai part baru.

---

## 0. Cara Memakai Dokumen Ini (untuk AI)

1. Kerjakan **hanya satu part** dalam satu waktu, yaitu part yang diminta pengguna secara eksplisit ("kerjakan Part 3").
2. Jangan mengerjakan part berikutnya, walaupun terlihat mudah atau "sekalian".
3. Jika sesuatu tidak tertulis di dokumen ini, **jangan menebak**. Berhenti dan tanyakan.
4. Setelah part selesai, berikan laporan (format di bagian 8), lalu **berhenti dan tunggu persetujuan** pengguna.
5. Jika dokumen ini bertentangan dengan permintaan di chat, ikuti dokumen ini dan beri tahu pengguna adanya konflik. Dokumen hanya berubah jika pengguna menyetujui perubahannya.

### Papan kemajuan (diperbarui pengguna, bukan AI)

| Part | Nama | Status |
|---|---|---|
| 0 | Setup proyek | [ ] |
| 1 | Database dan model | [ ] |
| 2 | Autentikasi dan peran | [ ] |
| 3 | Layout dan template | [ ] |
| 4 | Admin: kelola fasilitas | [ ] |
| 5 | Pemilik: daftarkan properti dan kelola kost | [ ] |
| 6 | Admin: verifikasi properti | [ ] |
| 7 | Mahasiswa: cari, saring, dan detail kost | [ ] |
| 8 | Survei: pengajuan dan tanggapan | [ ] |
| 9 | Pemesanan: pesan kamar dan tanggapan | [ ] |
| 10 | Bukti DP, validasi admin, status pemesanan | [ ] |
| 11 | Ulasan | [ ] |
| 12 | Finishing dan pengujian alur | [ ] |

---

## 1. Ringkasan Proyek

| Hal | Keputusan |
|---|---|
| Aktor | Mahasiswa, Pemilik Kost, Admin |
| Bahasa | PHP 8.2+ |
| Kerangka kerja | Laravel (versi dikunci di Part 0 dan dicatat di README) |
| Tampilan | **Blade** + **Bootstrap 5** |
| Template dasbor (admin dan pemilik) | AdminLTE versi berbasis Bootstrap 5 |
| Template halaman publik/mahasiswa | **Sementara:** acuan visual dari desain Figma "Find Your Dream Home" atau "Real Estate Template by Flowbase". Dikunci di Part 3 setelah pengguna mengirim screenshot. |
| Basis data | MySQL |
| Lingkungan lokal | Linux, PHP CLI sistem, Composer, MariaDB XAMPP (`/opt/lampp`, user `root` tanpa kata sandi) |
| Versi kode | Git/GitHub, satu commit per part |

Bahasa antarmuka: **Bahasa Indonesia**. Nama tabel, kolom, rute, dan variabel mengikuti penamaan Indonesia pada PDM (lihat bagian 3).

---

## 2. Use Case yang Boleh Dibangun (15 use case)

Hanya fungsi di bawah ini yang boleh dibuat. Tidak ada fungsi lain.

| Aktor | Use case | Part |
|---|---|---|
| Semua | Login | 2 |
| Mahasiswa, Pemilik | Registrasi akun | 2 |
| Mahasiswa | Cari dan saring kost | 7 |
| Mahasiswa | Lihat detail kost | 7 |
| Mahasiswa | Ajukan jadwal survei | 8 |
| Mahasiswa | Pesan kamar | 9 |
| Mahasiswa | Unggah bukti DP (bagian dari Pesan kamar, `include`) | 10 |
| Mahasiswa | Lihat status pemesanan | 10 |
| Mahasiswa | Tulis ulasan | 11 |
| Pemilik | Daftarkan properti dan foto | 5 |
| Pemilik | Kelola data kost dan kuota kamar | 5 |
| Pemilik | Tanggapi pengajuan survei | 8 |
| Pemilik | Tanggapi pemesanan | 9 |
| Admin | Verifikasi properti baru | 6 |
| Admin | Validasi bukti pembayaran DP | 10 |
| Admin | Kelola data fasilitas | 4 |

Relasi antarfungsi: Pesan kamar `include` Unggah bukti DP. Tulis ulasan `extend` Pesan kamar. Validasi bukti DP `extend` Unggah bukti DP.

Akun admin **tidak bisa didaftarkan lewat web**. Akun admin dibuat lewat seeder.

---

## 3. Model Data (PDM) — Sumber Kebenaran Basis Data

Delapan tabel. Nama tabel dan kolom **tidak boleh diubah, ditambah, atau dihapus** tanpa persetujuan pengguna.

**pengguna**: `id_pengguna` PK INT; `nama_pengguna` VARCHAR(100); `email` VARCHAR(100); `password` VARCHAR(255); `nomor_telepon` VARCHAR(20); `peran` VARCHAR(20); `foto_profil` VARCHAR(255); `dibuat_pada` TIMESTAMP

**kost**: `id_kost` PK; `id_pengguna` FK→pengguna (pemilik); `nama_kost` VARCHAR(100); `kategori` VARCHAR(20); `alamat` TEXT; `jarak_km` DECIMAL(6,3); `harga_bulanan` DECIMAL(12,2); `jumlah_kamar` INT; `kamar_tersedia` INT; `deskripsi` TEXT; `status_kost` VARCHAR(20); `dibuat_pada` TIMESTAMP

**foto_kost**: `id_foto` PK; `id_kost` FK→kost; `lokasi_berkas` VARCHAR(255); `foto_utama` TINYINT

**fasilitas**: `id_fasilitas` PK; `nama_fasilitas` VARCHAR(100); `ikon` VARCHAR(50)

**kost_fasilitas**: `id_kost` FK→kost dan `id_fasilitas` FK→fasilitas (PK gabungan keduanya)

**pengajuan_survei**: `id_survei` PK; `id_pengguna` FK→pengguna; `id_kost` FK→kost; `tanggal_survei` DATE; `jam_survei` TIME; `catatan` TEXT; `status_pengajuan` VARCHAR(20)

**pemesanan**: `id_pemesanan` PK; `id_pengguna` FK→pengguna; `id_kost` FK→kost; `tanggal_mulai` DATE; `durasi_bulan` TINYINT; `total_biaya` DECIMAL(12,2); `bukti_pembayaran` VARCHAR(255); `status_pemesanan` VARCHAR(20); `dibuat_pada` TIMESTAMP

**ulasan**: `id_ulasan` PK; `id_pemesanan` FK→pemesanan (unik, satu pemesanan satu ulasan); `id_pengguna` FK→pengguna; `id_kost` FK→kost; `nilai` TINYINT; `komentar` TEXT; `dibuat_pada` TIMESTAMP

### Ketentuan migration

- Semua primary key berupa satu kolom ID menggunakan INT UNSIGNED dan auto increment.
- Setiap foreign key menggunakan tipe yang cocok dengan ID yang dirujuk.
- `kost_fasilitas` tetap memakai primary key gabungan `id_kost` dan `id_fasilitas`, tanpa ID baru.
- Penghapusan data induk dan perubahan ID ditolak jika masih dirujuk oleh data lain.
- Kolom yang boleh NULL: `pengguna.foto_profil`, `pengajuan_survei.catatan`, `pemesanan.bukti_pembayaran`, dan `fasilitas.ikon`.
- `kost.deskripsi`, `pengguna.nomor_telepon`, dan `ulasan.komentar` wajib diisi.
- Kolom status dan `foto_utama` tidak memiliki nilai bawaan database; aplikasi atau seeder wajib mengisi nilainya.
- Kolom `dibuat_pada` memakai CURRENT_TIMESTAMP sebagai nilai bawaan database.
- `pengguna.email` harus unik di database.
- Sebelum unique index ditambahkan pada database yang sudah ada, periksa email ganda secara baca-saja.
- Jika ada email ganda, hentikan proses dan laporkan email, ID akun, peran, serta jumlah data terkait tanpa menampilkan kata sandi. Tunggu keputusan pengguna sebelum mengubah atau menghapus data.

### Relasi

pengguna 1:N kost, pengajuan_survei, pemesanan, ulasan · kost 1:N foto_kost, pengajuan_survei, pemesanan, ulasan · kost N:M fasilitas (lewat kost_fasilitas) · pemesanan 1:1 ulasan.

### Nilai kolom status (tetap, tidak boleh ditambah sendiri)

| Kolom | Nilai |
|---|---|
| `pengguna.peran` | `admin`, `mahasiswa`, `pemilik` |
| `kost.kategori` | `putra`, `putri`, `campur` |
| `kost.status_kost` | `menunggu`, `terverifikasi`, `ditolak`, `nonaktif` |
| `pengajuan_survei.status_pengajuan` | `menunggu`, `disetujui`, `ditolak` |
| `pemesanan.status_pemesanan` | `menunggu_respon`, `menunggu_pembayaran`, `menunggu_validasi`, `dibayar`, `ditolak` |

### Alur status

```
Kost:       menunggu ──(admin verifikasi)──► terverifikasi
                     └─(admin tolak)───────► ditolak
            terverifikasi ──(pemilik nonaktifkan)──► nonaktif
            nonaktif ──(pemilik minta aktivasi)────► menunggu
Survei:     menunggu ──(pemilik)──► disetujui | ditolak

Pemesanan:  menunggu_respon ──(pemilik setuju)──► menunggu_pembayaran
                            └─(pemilik tolak)───► ditolak
            menunggu_pembayaran ──(mahasiswa unggah bukti DP)──► menunggu_validasi
            menunggu_validasi ──(admin validasi)──► dibayar
            menunggu_validasi ──(admin tolak bukti)──► menunggu_pembayaran
```

### Aturan penyesuaian Eloquent (wajib, karena PDM tidak memakai konvensi bawaan Laravel)

- Model `Pengguna` meng-extend `Authenticatable`, dengan `$table = 'pengguna'`, `$primaryKey = 'id_pengguna'`.
- Kolom waktu hanya `dibuat_pada`: `const CREATED_AT = 'dibuat_pada'; const UPDATED_AT = null;` (tabel tanpa kolom `updated_at`).
- Semua model memakai `$table` dan `$primaryKey` eksplisit.
- Fitur "ingat saya" **tidak dipakai** karena tidak ada kolom `remember_token`.
- Konfigurasi `config/auth.php` diarahkan ke model `Pengguna`.

---

## 4. Aturan Wajib

### DO

- Kerjakan satu part per permintaan dan berhenti setelah laporan.
- Ikuti nama tabel, kolom, nilai status, dan alur status persis seperti bagian 3.
- Gunakan **Blade** untuk semua tampilan, dengan layout induk (`@extends` dan `@section`) dan komponen ulang-pakai.
- Gunakan **Bootstrap 5** dan komponen AdminLTE yang sudah ada. Tulis CSS tambahan sesedikit mungkin, dan hanya di `public/css/kostku.css`.
- Gunakan migration untuk semua perubahan skema dan seeder untuk data awal.
- Validasi semua input di server memakai `$request->validate()`, dengan pesan error berbahasa Indonesia.
- Batasi akses dengan middleware peran. Setiap rute harus dilindungi sesuai aktornya.
- Pastikan pemilik hanya bisa mengelola kost miliknya, dan mahasiswa hanya melihat pesanan, survei, dan ulasan miliknya.
- Hitung `total_biaya` di server (`harga_bulanan × durasi_bulan`), jangan menerima nilainya dari form.
- Simpan foto kost di `storage/app/public` dan tampilkan melalui storage link.
  Simpan bukti DP di `storage/app/private`, di luar akses URL publik.
  Bukti DP dibuka melalui rute yang memeriksa autentikasi dan peran admin.
  Batas: foto jpg/jpeg/png/webp maksimal 2 MB; bukti DP jpg/jpeg/png/pdf maksimal 2 MB.
- Tulis kode sederhana dan mudah dibaca pemula. Beri komentar singkat berbahasa Indonesia pada logika penting.
- Buat satu commit Git per part dengan pesan `part-N: ringkasan singkat`.
- Beri tahu pengguna langkah untuk mencoba hasilnya di browser.
- Pengecualian Part 0: karena commit awal sudah diunggah sebelum review, perbaikan hasil review boleh dicatat dalam satu commit susulan tanpa mengubah riwayat commit awal. Part berikutnya tetap memakai satu commit per part.

### DON'T

- **Jangan** mengerjakan part lain, fitur tambahan, atau "perbaikan" di luar part yang diminta.
- **Jangan** mengubah, menambah, atau menghapus tabel dan kolom PDM tanpa persetujuan pengguna.
- **Jangan** menambah nilai status, peran, atau kategori baru.
- **Jangan** memakai Tailwind, Livewire, Inertia, Vue, React, Alpine, atau starter kit (Breeze, Jetstream, Fortify). Semuanya tidak sesuai dengan keputusan Blade + Bootstrap.
- **Jangan** menginstal paket Composer atau NPM selain yang tercantum di bagian 5 tanpa izin.
- **Jangan** membuat fitur yang tidak ada di daftar use case, termasuk: pembayaran online/payment gateway, chat, notifikasi email atau WhatsApp, peta interaktif, favorit/wishlist, laporan atau grafik, API REST, multi-bahasa, mode gelap, ekspor data, dan pemulihan kata sandi.
- **Jangan** mendaftarkan admin lewat form registrasi.
- **Jangan** jangan membuat atau mengubah user maupun kata sandi database.
- **Jangan** menyimpan kata sandi tanpa hash, dan jangan menaruh rahasia (`.env`, kunci) ke Git.
- **Jangan** menulis query mentah dengan input pengguna. Gunakan Eloquent atau query builder.
- **Jangan** menaruh logika bisnis di file Blade. Letakkan di controller atau model.
- **Jangan** menulis ulang atau memformat ulang file yang tidak terkait dengan part aktif.
- **Jangan** menghapus data, file, atau migration yang sudah ada tanpa izin.
- **Jangan** menyalin kode demo atau halaman bawaan template yang tidak dipakai. Hapus yang tidak relevan hanya jika diminta part terkait.
- **Jangan** melanjutkan ke part berikutnya sebelum pengguna menulis "setuju, lanjut Part N".

---

## 5. Paket dan Alat yang Diizinkan

| Keperluan | Boleh dipakai |
|---|---|
| Kerangka kerja | `laravel/laravel` |
| Basis data | MariaDB XAMPP (kompatibel MySQL), user `root` tanpa kata sandi |
| CSS/JS | Bootstrap 5 dan AdminLTE (aset lokal di `public/assets`, tanpa proses build Vite) |
| Ikon | Bootstrap Icons dan Lucide SVG sebagai aset lokal, dengan lisensi masing-masing |

Paket lain harus diminta izin lebih dulu, dengan alasan dan alternatif tanpa paket.

---

## 6. Panduan Singkat Blade (untuk pengguna)

Blade adalah HTML biasa dengan beberapa tanda tambahan. File-nya berakhiran `.blade.php` dan ada di `resources/views`.

| Tanda | Arti |
|---|---|
| `{{ $kost->nama_kost }}` | Tampilkan data |
| `@if ... @else ... @endif` | Kondisi |
| `@foreach ... @endforeach` | Ulang untuk setiap data |
| `@extends('layouts.app')` | Pakai layout induk |
| `@section('isi') ... @endsection` | Isi bagian layout |
| `@yield('isi')` | Tempat menampilkan isi dari `@section('isi')` pada layout induk |

Aturan untuk AI: gunakan hanya tanda di atas ditambah `@csrf`, `@auth`, `@include`, `@yield`, dan komponen Blade sederhana. Jangan membuat Blade yang rumit.`@yield`,

---

## 7. Struktur Folder yang Diizinkan

```
planning.md  AGENTS.md  PANDUAN_AGEN.md   (akar proyek, hanya diubah pengguna)
.opencode/agents/              (kost-plan, kost-build, kost-review, kost-ajar)
referensi/                     (screenshot desain dari pengguna, hanya dibaca)
app/
  Models/                      (8 model sesuai PDM)
  Http/
    Controllers/
      Auth/                    (login, registrasi, logout)
      Admin/                   (fasilitas, verifikasi kost, validasi DP)
      Pemilik/                 (kost, survei, pemesanan)
      Mahasiswa/               (pencarian, survei, pemesanan, ulasan)
    Middleware/                (PeranMiddleware)
database/
  migrations/                  (satu migration per tabel)
  seeders/                     (admin, fasilitas, data contoh)
resources/views/
  layouts/                     (admin.blade.php untuk dasbor, publik.blade.php untuk mahasiswa)
  components/                  (kartu-kost, badge-status, dll.)
  auth/  admin/  pemilik/  mahasiswa/
routes/web.php                 (dikelompokkan per peran: /admin, /pemilik, /mahasiswa)
public/css/kostku.css          (CSS tambahan, seminimal mungkin)
public/assets/                 (Bootstrap dan AdminLTE)
```

Membuat folder atau file di luar struktur ini perlu izin pengguna.

---

## 8. Format Laporan AI di Akhir Setiap Part

AI wajib menutup part dengan laporan berikut, lalu berhenti:

```
PART N SELESAI
Yang dikerjakan: (daftar singkat)
File dibuat/diubah: (daftar path)
Cara mencoba: (langkah di browser/terminal)
Checklist part: (centang satu per satu dari bagian part)
Hal yang belum dikerjakan sesuai rencana: (jika ada)
Pertanyaan/keputusan yang perlu pengguna: (jika ada)
Menunggu persetujuan untuk Part N+1.
```

---

## 9. Keputusan Terbuka (AI wajib bertanya, tidak boleh memilih sendiri)

Nilai bawaan hanya dipakai jika pengguna menjawab "pakai bawaan".

| No | Pertanyaan | Bawaan yang diusulkan |
|---|---|---|
| K1 | Jika admin menolak bukti DP, status pemesanan menjadi apa? | Kembali ke `menunggu_pembayaran` agar mahasiswa unggah ulang |
| K2 | Kapan `kamar_tersedia` berkurang? | Berkurang 1 saat status menjadi `dibayar` |
| K3 | Nominal DP tidak ada di PDM. Apakah perlu kolom `jumlah_dp`? | Tidak ada kolom. Mahasiswa hanya mengunggah bukti, nominal tidak dicatat sistem |
| K4 | Setelah kost terverifikasi, apakah perubahan data oleh pemilik perlu verifikasi ulang? | Tidak perlu |
| K5 | Apakah kost boleh dihapus? | Kost tidak dihapus. Pemilik dapat menonaktifkan kost yang terverifikasi. Untuk mengaktifkannya kembali, pemilik mengajukan aktivasi dan status kembali menjadi `menunggu` untuk diperiksa admin. |

---

## 10. Part-Part Pembangunan

Format tiap part: tujuan, use case, file yang boleh disentuh, checklist selesai, larangan khusus.

### Part 0 — Setup Proyek

**Tujuan:** proyek Laravel berjalan di XAMPP dengan Bootstrap 5 dan AdminLTE siap dipakai.

**Dikerjakan**
- Sesuaikan `.env.example` dengan konfigurasi lokal Part 0 tanpa memasukkan rahasia. Pastikan setup tidak mengganti `APP_KEY` yang sudah terisi, tidak menjalankan migration, dan tidak memerlukan NPM atau Vite.
- Proyek Laravel **sudah dibuat oleh pengguna** di folder kerja ini (`composer create-project laravel/laravel .`). AI tidak membuat proyek baru dan tidak membuat subfolder. Periksa bahwa `artisan` dan `composer.json` ada di akar folder.
- Database memakai **MariaDB XAMPP yang sudah dinyalakan pengguna** (`sudo /opt/lampp/lampp start`). AI tidak menyalakannya. Jika koneksi ditolak, berhenti dan minta pengguna menyalakannya.
- Buat database `kostku` sendiri dengan user bawaan `root` (tanpa kata sandi), memakai jalur lengkap karena `mysql` di terminal pengguna hanya alias:
  `/opt/lampp/bin/mysql -u root -e "CREATE DATABASE IF NOT EXISTS kostku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"`
- Atur `.env`: `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=kostku`, `DB_USERNAME=root`, `DB_PASSWORD=` (kosong). Jangan membuat user database baru. Jalankan `php artisan key:generate` jika `APP_KEY` kosong.
- Di `.env` set `SESSION_DRIVER=file`, `CACHE_STORE=file` (atau `CACHE_DRIVER=file` pada Laravel lama), dan `QUEUE_CONNECTION=sync`, supaya Laravel tidak membuat tabel tambahan di luar PDM.
- Taruh aset Bootstrap 5 dan AdminLTE di `public/assets`.
- Buat halaman uji sederhana "KOSTKU berjalan" di rute `/`.
- Inisialisasi Git, buat `.gitignore`, `README.md` berisi versi PHP/Laravel dan langkah menjalankan.

**Boleh disentuh:** `.env`, `.gitignore`, `README.md`, `routes/web.php`, `public/assets`, `resources/views/welcome.blade.php` (atau halaman uji), `package.json`, `resources/css/app.css`, `vite.config.js`, `composer.json`, '.env.example'.
**Checklist**
- [x] Akar folder berisi `artisan`, `composer.json`, `planning.md`, `AGENTS.md`, dan `.opencode`
- [x] `php artisan serve` atau XAMPP membuka halaman uji tanpa error
- [x] Database `kostku` ada dan koneksi Laravel berhasil melalui query `SELECT DATABASE()`
- [x] `.env` memakai `DB_USERNAME=root` dengan kata sandi kosong, tanpa user database baru
- [x] Aset Bootstrap dan AdminLTE termuat
- [x] Versi PHP dan Laravel tercatat di README
- [x] Commit `part-0`

**Larangan khusus:** jangan menjalankan `composer create-project`, jangan menginstal starter kit autentikasi, jangan membuat tabel, jangan memakai `sudo`, dan jangan membuat atau mengubah user atau kata sandi database.

---

### Part 1 — Database dan Model

**Tujuan:** delapan tabel sesuai PDM dan model Eloquent dengan relasinya.

**Dikerjakan**
- Hapus migration bawaan Laravel (`users`, `cache`, `jobs`), model `User`, dan `UserFactory` bawaan, karena akun memakai tabel `pengguna`. Satu-satunya tabel di luar PDM yang diizinkan adalah tabel `migrations` milik Laravel.
- Satu migration per tabel (urutan: pengguna, fasilitas, kost, foto_kost, kost_fasilitas, pengajuan_survei, pemesanan, ulasan), lengkap dengan foreign key dan `unique` pada `ulasan.id_pemesanan`.
- Delapan model dengan `$table`, `$primaryKey`, `$fillable`, dan relasi (`belongsTo`, `hasMany`, `belongsToMany` untuk fasilitas).
- Seeder: 1 akun admin, daftar fasilitas awal (misalnya AC, Wi-Fi, kamar mandi dalam, kasur, lemari), dan data contoh secukupnya (2 pemilik, 2 mahasiswa, 3 kost).

**Boleh disentuh:** `database/migrations`, `database/seeders`, `database/factories` (hanya untuk menghapus bawaan), `app/Models`, `config/auth.php`.

**Checklist**
- [x] `php artisan migrate:fresh --seed` berhasil tanpa error
- [x] `SHOW TABLES` hanya menampilkan 8 tabel PDM dan `migrations`
- [x] Laporan memuat email dan kata sandi akun admin serta akun contoh
- [x] Struktur tabel cocok dengan bagian 3 (nama, tipe, FK)
- [x] Relasi antar model bisa dites lewat `php artisan tinker`
- [x] Kata sandi seeder tersimpan dalam bentuk hash
- [x] Commit `part-1`

**Larangan khusus:** jangan menambah kolom di luar PDM (termasuk `updated_at`, `remember_token`, `deleted_at`); jangan membuat controller atau tampilan.

---

### Part 2 — Autentikasi dan Peran

**Tujuan:** Login, Registrasi, Logout, dan pembatasan akses per peran.

**Use case:** Login, Registrasi akun.

**Dikerjakan**
- Form login (semua aktor) dan registrasi (hanya pilihan `mahasiswa` atau `pemilik`) dengan validasi.
- Logout.
- `PeranMiddleware` dan pengalihan setelah login: admin ke `/admin`, pemilik ke `/pemilik`, mahasiswa ke `/`.
- Tiga halaman dasbor kosong sebagai tempat penampung (tulisan "Dasbor Admin/Pemilik") untuk menguji akses.
- Registrasi mewajibkan nama, email, nomor telepon, kata sandi, dan peran. Email harus unik dan kata sandi minimal 5 karakter.
- Tambahkan unique index pada `pengguna.email` melalui migration baru setelah pemeriksaan data. Validasi registrasi tetap dilakukan di server; kegagalan akibat email duplikat ditampilkan dengan pesan berbahasa Indonesia.
- Halaman dasbor sementara untuk pengujian peran ditempatkan di `resources/views/auth`; tujuan mahasiswa menggunakan rute `/`.
- Rute `/` menampilkan halaman publik sementara dengan tautan masuk dan daftar untuk tamu. Mahasiswa yang sudah login melihat dasbor mahasiswa sementara di `/`; admin dan pemilik yang membuka `/` diarahkan ke dasbor perannya.

**Boleh disentuh:** `app/Http/Controllers/Auth`, `app/Http/Middleware`, `config/auth.php`, `bootstrap/app.php`, `routes/web.php`, `resources/views/auth`, 'database/migrations'.

**Checklist**
- [x] Mahasiswa dan pemilik bisa registrasi, admin tidak
- [x] Peran yang salah mengakses rute peran lain mendapat penolakan (403 atau pengalihan)
- [x] Tamu yang membuka rute terlindungi dialihkan ke login
- [x] Pesan error validasi berbahasa Indonesia
- [x] Commit `part-2`

**Larangan khusus:** jangan memakai Breeze/Jetstream/Fortify, jangan membuat reset kata sandi, jangan menambah peran baru.

---

### Part 3 — Layout dan Template

**Tujuan:** kerangka tampilan: layout dasbor (admin dan pemilik) dan layout publik (mahasiswa).

**Gerbang persetujuan:** sebelum mulai, pengguna harus mengirim screenshot template publik yang dipilih dan menyatakan "template publik: [nama]". AI tidak boleh memilih template sendiri. Screenshot ditaruh pengguna di folder `referensi/` (hanya dibaca, tidak boleh diubah).

**Dikerjakan**
- `layouts/admin.blade.php` (AdminLTE): sidebar menu berbeda untuk admin dan pemilik, navbar, tombol logout.
- `layouts/publik.blade.php` (acuan template publik): navbar, footer, tautan login/registrasi atau nama pengguna.
- Komponen: `kartu-kost`, `badge-status` (warna per status), `pesan-flash`.
- Pasang layout pada dasbor kosong dari Part 2.

**Boleh disentuh:** `resources/views/layouts`, `resources/views/components`, `public/css/kostku.css`, dasbor kosong Part 2.

**Checklist**
- [x] Menu sidebar hanya berisi use case milik peran tersebut (menu boleh belum aktif)
- [x] Layout responsif di layar ponsel dan desktop
- [x] Tidak ada sisa halaman demo template yang tidak dipakai di `resources/views`
- [x] Commit `part-3`

**Larangan khusus:** jangan membuat halaman fitur (kost, survei, pesanan) di part ini; jangan menyalin seluruh template demo ke proyek.

---

### Part 4 — Admin: Kelola Fasilitas

**Use case:** Kelola data fasilitas.

**Dikerjakan:**
- daftar, tambah, ubah, hapus fasilitas (`nama_fasilitas`, `ikon`). Fasilitas yang sedang dipakai kost tidak boleh dihapus, tampilkan pesan penolakan.
- Admin dapat memilih ikon SVG bawaan dari Bootstrap Icons atau Lucide, atau membiarkan ikon kosong. Nama fasilitas tetap ditampilkan bersama ikon.
- Sediakan pilihan ikon untuk AC, Wi-Fi, kamar mandi dalam, kasur, lemari, meja belajar, kipas angin, dan kulkas. Gunakan `lamp` sebagai pendekatan meja belajar dan `door-closed` sebagai pendekatan lemari.
- Simpan hanya nama atau penanda ikon pada kolom `ikon`, bukan isi SVG. Aset SVG disimpan secara lokal beserta informasi lisensinya.
- Aktifkan tautan Kelola fasilitas pada sidebar admin menuju halaman daftar fasilitas.
- `fasilitas.nama_fasilitas` harus unik di database. Tambahkan unique index melalui migration baru setelah pemeriksaan nama ganda secara baca-saja.
- Jika ada nama fasilitas ganda, hentikan proses dan laporkan datanya; tunggu keputusan pengguna sebelum mengubah atau menghapus data.
- Tangani pelanggaran unique index nama fasilitas dengan pesan berbahasa Indonesia tanpa menyamarkan kesalahan database lainnya.

**Boleh disentuh:** `Admin/FasilitasController`, `resources/views/admin/fasilitas`, `routes/web.php`, `public/assets/ikon`, `resources/views/layouts/admin.blade.php`, `database/migrations`.

**Checklist**
- [x] CRUD berfungsi dan hanya bisa diakses admin
- [x] Validasi nama fasilitas (wajib, unik)
- [x] Penghapusan fasilitas yang dipakai ditolak dengan pesan jelas
- [x] Commit `part-4`

---

### Part 5 — Pemilik: Daftarkan Properti dan Kelola Kost

**Use case:** Daftarkan properti dan foto; Kelola data kost dan kuota kamar.

**Dikerjakan**
- Form tambah kost: semua kolom kost, pilihan fasilitas (checkbox), unggah satu atau beberapa foto, penanda foto utama.
- Kost baru otomatis `status_kost = menunggu`, `kamar_tersedia = jumlah_kamar`.
- Daftar kost milik pemilik beserta badge status.
- Ubah data kost, ubah `kamar_tersedia`, tambah dan hapus foto. `kamar_tersedia` tidak boleh melebihi `jumlah_kamar` atau kurang dari 0.
- Keputusan K4 dan K5 mengikuti jawaban pengguna.
- Setiap kost wajib memiliki minimal satu fasilitas. Jika semua pilihan fasilitas kosong, penyimpanan ditolak dengan pesan validasi berbahasa Indonesia. Aturan ini diperiksa di server.
- Kost wajib memiliki minimal satu foto dan tepat satu foto utama.
- Saat menambah kost, pemilik wajib mengunggah minimal satu foto dan memilih satu foto utama.
- Saat mengubah kost, minimal satu foto harus tetap ada. Jika foto utama akan dihapus, pemilik harus memilih foto pengganti terlebih dahulu.
- Kost tidak dapat dihapus. Pemilik hanya dapat menonaktifkan kost miliknya yang berstatus `terverifikasi`; status berubah menjadi `nonaktif`.
- Pemilik dapat meminta aktivasi kembali kost miliknya yang `nonaktif`; status berubah menjadi `menunggu` untuk diperiksa admin.
- Jarak adalah perkiraan jarak kost ke kampus. Pemilik memasukkan angka dalam meter; aplikasi mengonversinya ke kilometer untuk disimpan pada `jarak_km`.
- Tampilkan jarak kurang dari 1.000 meter dalam meter; mulai 1.000 meter tampilkan dalam kilometer.
- Saat pemilik menghapus foto, hapus record foto dari kost tetapi jangan hapus file fisiknya secara otomatis. File lama tetap di penyimpanan untuk diperiksa dan dibersihkan kemudian oleh pengelola.
- Maksimal 3 foto dapat diunggah dalam satu pengiriman, dengan ukuran maksimal 2 MB per foto. Pemilik dapat menambahkan foto lagi melalui halaman ubah kost.
- Ubah tipe `kost.jarak_km` menjadi DECIMAL(6,3) melalui migration baru tanpa menghapus data yang sudah ada.

**Boleh disentuh:** `Pemilik/KostController`, `resources/views/pemilik/kost`, `routes/web.php`, `resources/views/layouts/admin.blade.php`, `database/migrations`.

**Checklist**
- [x] Pemilik hanya melihat dan mengubah kost miliknya (coba akses id kost pemilik lain, harus ditolak)
- [x] Foto tersimpan di `storage/app/public` dan tampil
- [x] Validasi tipe dan ukuran foto
- [x] Kost baru berstatus `menunggu`
- [x] Pemilik hanya dapat menonaktifkan dan meminta aktivasi kembali untuk kost miliknya.
- [x] Perubahan status hanya mengikuti `terverifikasi` → `nonaktif` → `menunggu`.
- [x] Penyimpanan kost tanpa fasilitas ditolak dengan pesan yang jelas.
- [x] Kost tanpa foto atau tanpa tepat satu foto utama ditolak.
- [x] Foto utama tidak dapat dihapus tanpa memilih pengganti, dan minimal satu foto tetap tersisa.
- [x] Commit `part-5`

---

### Part 6 — Admin: Verifikasi Properti

**Use case:** Verifikasi properti baru.

**Dikerjakan:**
- daftar kost berstatus `menunggu`, halaman tinjau (data, foto, fasilitas), tombol verifikasi (`terverifikasi`) dan tolak (`ditolak`).
- Permintaan aktivasi kembali berstatus `menunggu` diperiksa melalui proses verifikasi yang sama dengan properti baru.
- Admin bertanggung jawab memeriksa data terbaru sebelum mengambil keputusan. Selama status kost masih `menunggu`, admin dapat memverifikasi atau menolak meskipun data berubah setelah halaman tinjau dibuka; sistem tidak memeriksa versi data yang ditampilkan.

**Boleh disentuh:** `Admin/VerifikasiKostController`, `resources/views/admin/verifikasi`, `routes/web.php`, `resources/views/layouts/admin.blade.php`.

**Checklist**
- [x] Hanya admin yang bisa mengakses
- [x] Status berubah sesuai alur dan terlihat di daftar kost pemilik
- [x] Aktivasi kembali baru berlaku setelah admin memverifikasi kost yang berstatus `menunggu`.
- [x] Commit `part-6`

---

### Part 7 — Mahasiswa: Cari, Saring, dan Detail Kost

**Use case:** Cari dan saring kost; Lihat detail kost.

**Dikerjakan**
- Halaman beranda publik dengan pencarian (nama atau alamat) dan penyaring: kategori, rentang harga, `jarak_km`, fasilitas, hanya yang kamarnya tersedia.
- Hasil berupa `kartu-kost` dengan pagination.
- Halaman detail: foto, deskripsi, harga, kategori, fasilitas, kamar tersedia, ulasan, dan tombol menuju survei dan pesan (tombol boleh belum aktif).
- Kost `terverifikasi` dan `nonaktif` dapat tampil pada pencarian dan detail publik. Pencarian dan detail boleh dilihat tanpa login. Tampilkan penanda yang jelas untuk kost `nonaktif`.
- Kost `menunggu` dan `ditolak` tidak tampil pada pencarian maupun detail publik.
- Jika beberapa fasilitas dipilih, hasil pencarian harus memiliki semua fasilitas yang dipilih.
- Penyaring “hanya kamar tersedia” menggunakan checkbox. Jika dicentang, tampilkan kost dengan `kamar_tersedia > 0`; jika tidak dicentang, kost penuh tetap dapat muncul.
- Kost `nonaktif` tetap dapat muncul pada hasil pencarian dan detail. Checkbox “hanya kamar tersedia” memeriksa jumlah kamar, bukan status operasional kost.
- Saat membuka `/`, admin dan pemilik yang sudah login tetap diarahkan ke dasbor masing-masing. Tamu dan mahasiswa dapat melihat beranda pencarian publik.


**Boleh disentuh:** `Mahasiswa/KostController`, `resources/views/mahasiswa/kost`, `routes/web.php`, komponen `kartu-kost`.

**Checklist**
- [x] Kost `menunggu` dan `ditolak` tidak bisa muncul, termasuk lewat URL langsung
- [x] Setiap penyaring berfungsi sendiri dan saat digabung
- [x] Tampilan nyaman di ponsel
- [x] Kost `nonaktif` dapat dicari dan dilihat, dengan penanda status yang jelas.
- [x] Commit `part-7`

---

### Part 8 — Survei: Pengajuan dan Tanggapan

**Use case:** Ajukan jadwal survei; Tanggapi pengajuan survei.

**Dikerjakan**
- Mahasiswa (harus login): form tanggal, jam, catatan dari halaman detail kost. Status awal `menunggu`. Tanggal tidak boleh sebelum hari ini.
- Mahasiswa melihat daftar pengajuannya beserta status.
- Pemilik melihat pengajuan untuk kost miliknya dan menyetujui atau menolak.
- Kost `nonaktif` tidak menerima pengajuan survei baru. Penolakan tetap berlaku jika permintaan dikirim langsung tanpa melalui halaman.
**Survei: Pengajuan dan Tanggapan**
- Penentuan “hari ini” untuk validasi tanggal survei menggunakan zona waktu WIB (`Asia/Jakarta`).
**Boleh disentuh:** `Mahasiswa/SurveiController`, `Pemilik/SurveiController`, `resources/views/mahasiswa/survei`, `resources/views/pemilik/survei`, `routes/web.php`, `resources/views/mahasiswa/kost/show.blade.php`, `resources/views/layouts/admin.blade.php`, `resources/views/layouts/publik.blade.php`.

**Checklist**
- [x] Mahasiswa hanya melihat pengajuannya sendiri
- [x] Pemilik hanya menanggapi pengajuan untuk kost miliknya
- [x] Status berubah sesuai alur
- [x] Commit `part-8`

**Larangan khusus:** jangan menambah notifikasi atau kalender.

---

### Part 9 — Pemesanan: Pesan Kamar dan Tanggapan

**Use case:** Pesan kamar; Tanggapi pemesanan.

**Dikerjakan**
- Mahasiswa: form `tanggal_mulai` dan `durasi_bulan`. `total_biaya` dihitung server. Status awal `menunggu_respon`. Pesan ditolak jika `kamar_tersedia` = 0.
- Pemilik melihat pemesanan untuk kost miliknya, menyetujui (`menunggu_pembayaran`) atau menolak (`ditolak`).
- Kost `nonaktif` tidak menerima pemesanan baru. Penolakan harus tetap berlaku jika permintaan dikirim langsung tanpa melalui halaman.
- Tanggal mulai pemesanan tidak boleh sebelum hari ini. Penentuan “hari ini” menggunakan zona waktu WIB (Asia/Jakarta).
- Durasi pemesanan minimal 1 bulan dan maksimal 12 bulan.
- Jika total biaya melebihi kapasitas kolom total_biaya, pemesanan ditolak dengan pesan yang jelas.
- Aktifkan tombol Pesan kamar pada halaman detail kost, menu Pemesanan pada dasbor pemilik, dan tautan Pemesanan saya untuk mahasiswa.
- Tampilkan daftar pemesanan mahasiswa dengan badge status (halaman detail status disempurnakan di Part 10).

**Boleh disentuh:** `Mahasiswa/PemesananController`, `Pemilik/PemesananController`, `resources/views/mahasiswa/pemesanan`, `resources/views/pemilik/pemesanan`, `routes/web.php`, `resources/views/mahasiswa/kost/show.blade.php`, `resources/views/layouts/admin.blade.php`, `resources/views/layouts/publik.blade.php`.

**Checklist**
- [x] `total_biaya` benar dan tidak bisa dimanipulasi dari form
- [x] Kost penuh tidak bisa dipesan
- [x] Pemilik hanya menanggapi pemesanan untuk kost miliknya
- [x] Pemesanan baru untuk kost `nonaktif` ditolak.
- [x] Commit `part-9`

---

### Part 10 — Bukti DP, Validasi Admin, dan Status Pemesanan

**Use case:** Unggah bukti DP; Validasi bukti pembayaran DP; Lihat status pemesanan.

**Dikerjakan**
- Mahasiswa: untuk pemesanan `menunggu_pembayaran`, unggah `bukti_pembayaran`, status menjadi `menunggu_validasi`.
- Admin: daftar pemesanan `menunggu_validasi`, lihat bukti, validasi (`dibayar`) atau tolak sesuai K1.
- Saat `dibayar`, kurangi `kamar_tersedia` sesuai K2.
- Mahasiswa: halaman status pemesanan yang menampilkan tahap saat ini (`menunggu_respon` → `menunggu_pembayaran` → `menunggu_validasi` → `dibayar`) dan Mahasiswa melihat tahap status pemesanan dan status ditolak, tanpa alasan penolakan spesifik.
- Jika kamar tersedia sudah 0 saat admin memvalidasi pembayaran, validasi tidak dilanjutkan, status tetap `menunggu_validasi`, dan admin melihat pesan bahwa kamar sudah habis.
- Jika admin menolak bukti DP, status kembali ke `menunggu_pembayaran` agar mahasiswa dapat mengunggah ulang.
- Nominal DP tidak dicatat dalam sistem dan tidak ada kolom `jumlah_dp`.
- Berkas bukti DP baru yang dipastikan gagal terhubung ke pemesanan boleh
  dihapus. Jika hasil penyimpanan database belum dapat dipastikan, pertahankan
  berkas untuk diperiksa. Bukti yang pernah berhasil terhubung tidak dihapus
  otomatis, termasuk setelah unggah ulang.p
- Keputusan admin harus memakai bukti yang diperiksa. Jika bukti sudah
  berganti, tindakan dari halaman lama ditolak dan admin diminta memeriksa
  bukti terbaru.
- Saat pemilik menyimpan perubahan kost, jika nilai `kamar_tersedia` sudah
  berubah sejak formulir dibuka, penyimpanan ditolak dengan pesan agar pemilik
  memuat dan memeriksa data terbaru. Pemeriksaan dilakukan di server dalam
  transaksi yang mengunci baris kost, tanpa menambah kolom PDM.

**Boleh disentuh:** `Mahasiswa/PemesananController`, `Admin/ValidasiDpController`, `resources/views/mahasiswa/pemesanan`, `resources/views/admin/validasi`, `routes/web.php`, `resources/views/layouts/admin.blade.php`, `Pemilik/KostController`, `resources/views/pemilik/kost/form.blade.php`.

**Checklist**
- [x] Bukti hanya bisa diunggah pada status `menunggu_pembayaran` dan oleh pemilik pesanan itu
- [x] Transisi status hanya mengikuti alur di bagian 3 (coba lompat status lewat URL, harus ditolak)
- [x] `kamar_tersedia` berkurang sekali saja dan tidak negatif
- [x] Commit `part-10`

---

### Part 11 — Ulasan

**Use case:** Tulis ulasan.

**Dikerjakan:**
- mahasiswa dapat menulis ulasan (`nilai` 1 sampai 5, `komentar`) hanya untuk pemesanan berstatus `dibayar`, satu ulasan per pemesanan. Ulasan tampil di halaman detail kost beserta rata-rata nilai.
- Tampilkan tautan Tulis ulasan pada halaman status pemesanan yang sudah
  dibayar. Rata-rata nilai ditampilkan dengan satu angka di belakang koma;
  jika belum ada ulasan, tampilkan pesan “Belum ada ulasan”.

**Boleh disentuh:** `Mahasiswa/UlasanController`, `resources/views/mahasiswa/ulasan`,`resources/views/mahasiswa/pemesanan/show.blade.php`, halaman detail kost, `routes/web.php`.

**Checklist**
- [ ] Ulasan kedua untuk pemesanan yang sama ditolak
- [ ] Pemesanan yang belum `dibayar` tidak bisa diulas
- [ ] Rata-rata nilai tampil benar
- [ ] Commit `part-11`

**Larangan khusus:** jangan menambah balasan ulasan, laporan ulasan, atau unggah foto ulasan.

---

### Part 12 — Finishing dan Pengujian Alur

**Tujuan:** memastikan seluruh alur berjalan dari awal sampai akhir dan siap didemokan.

**Dikerjakan**
- Uji manual alur lengkap dan catat hasilnya di README: pemilik daftar kost → admin verifikasi → mahasiswa cari → survei → pesan → pemilik setuju → unggah DP → admin validasi → status `dibayar` → ulasan.
- Rapikan pesan error, halaman 403/404 sederhana, dan teks antarmuka.
- Seeder tidak membuat kost demo, foto kost demo, survei demo, pemesanan demo,
  atau ulasan demo. Akun dan fasilitas awal tetap tersedia.
- Perbarui README: cara instalasi, akun demo, daftar fitur.
- Lakukan pembersihan satu kali terhadap data kost uji yang disetujui pengguna,
  termasuk data foto, hubungan fasilitas, survei, pemesanan, dan ulasan terkait.
- Pertahankan akun, fasilitas, serta data kost asli.
- Penghapusan dilakukan berdasarkan daftar ID dan nama yang telah ditampilkan
  kepada pengguna dan disetujui sebelum pelaksanaan.
- Berkas fisik foto dan bukti pembayaran uji boleh dihapus setelah dipastikan
  tidak digunakan oleh data lain.
- Pembersihan ini tidak menambahkan fitur hapus kost di aplikasi. Aturan bahwa
  pemilik tidak dapat menghapus kost tetap berlaku.
- Pengguna menyetujui pembersihan tanpa membuat cadangan.
- Periksa MariaDB `kostku` dan SQLite sementara. Jika SQLite sementara tidak
  ditemukan, laporkan dan lanjutkan hanya pada database yang tersedia.
- Impor satu kali 10 data kost dari folder
  `Downloads/data_kos_telang_indah_10_lengkap`, beserta masing-masing fotonya,
  ke database MariaDB `kostku`.
- Setiap kost dihubungkan dengan akun pemilik yang berbeda. Dua akun pemilik
  yang sudah ada boleh diubah email dan kata sandinya; buat delapan akun
  pemilik tambahan. Gunakan email `@email.com` dan kata sandi sesuai pola
  yang disetujui pengguna. Simpan kata sandi dalam bentuk hash.
- Nama dan nomor telepon pemilik boleh dibuat sebagai data sementara.
  Nomor telepon diawali dengan `08`.
- Jumlah kamar boleh diisi secara acak antara 10 sampai 25. Semua kamar
  dicatat tersedia dan tidak dibuat pemesanan atau data penghuni.
- Kategori dan fasilitas boleh diisi secara acak sebagai data sementara.
  Harga kost dengan AC antara Rp1.000.000 dan Rp1.300.000 per bulan;
  harga kost tanpa AC antara Rp400.000 dan Rp900.000 per bulan.
- Cantumkan dalam deskripsi bahwa nama dan kontak pemilik, harga, kategori,
  fasilitas, jumlah kamar, dan ketersediaan merupakan data sementara yang
  perlu dikonfirmasi.
- Foto yang lebih dari 2 MB boleh dikompres. Simpan foto sesuai format
  sebenarnya di `storage/app/public` dan pastikan tiap kost memiliki satu
  foto utama.
- Kost yang baru diimpor berstatus `menunggu` dan mengikuti proses
  verifikasi admin yang sudah ada. Jangan menambah fitur atau mengubah PDM.

**Boleh disentuh:** `README.md`, seeder, pesan validasi, `resources/views/errors`, perbaikan bug kecil pada file part sebelumnya (wajib dilaporkan satu per satu).

**Checklist**
- [ ] Seluruh alur lulus uji manual
- [ ] Tidak ada fitur di luar 15 use case
- [ ] Seeder pada database uji yang terpisah menghasilkan akun dan fasilitas
      awal tanpa membuat data kost demo.
- [ ] README lengkap
- [ ] Sepuluh kost terhubung ke sepuluh akun pemilik berbeda.
- [ ] Setiap kost memiliki foto utama dan seluruh kamar tercatat tersedia.
- [ ] Data acak diberi keterangan sebagai data sementara.
- [ ] Tidak ada pemesanan atau data penghuni yang dibuat oleh impor.
- [ ] Commit `part-12`

---

## 11. Agen OpenCode dan Alur Kerja (untuk pengguna)

Proyek ini memakai empat agen di `.opencode/agents`. Panduan lengkap ada di `PANDUAN_AGEN.md`.

| Agen | Tugas |
|---|---|
| `kost-plan` | Merencanakan satu part (tidak mengubah kode) |
| `kost-build` | Menulis kode untuk satu part |
| `kost-review` | Memeriksa hasil part terhadap dokumen ini (subagen) |
| `kost-ajar` | Menjelaskan konsep dan kode untuk pemula |

Alur tiap part: `kost-plan` → `kost-build` → tes di browser → `kost-review` → pengguna mencentang papan kemajuan dan commit → sesi baru untuk part berikutnya.
Perubahan `planning.md` yang dibuat pengguna boleh disertakan dalam commit setelah diperiksa. Reviewer melaporkan perubahan tersebut, tetapi tidak otomatis menandainya sebagai pelanggaran agen.
Prompt yang disarankan:

> **kost-plan:** Rencanakan Part N.
> **kost-build:** Kerjakan Part N saja sesuai rencana tadi. Ikuti Aturan Wajib. Jika ada hal yang tidak tertulis, tanyakan. Setelah selesai kirim laporan bagian 8 lalu berhenti.
> **kost-review:** @kost-review periksa Part N.

Untuk meminta perubahan di luar rencana:

> Saya ingin mengubah rencana: [isi perubahan]. Jangan ubah kode dulu. Bahas di kost-plan, lalu saya sendiri yang memperbarui `planning.md` setelah setuju.

### Tahap A — Penyesuaian layout bersama

**Tujuan:** menyesuaikan layout publik dan komponen bersama dengan
`referensi/DESIGN.md`, tanpa mengubah fungsi atau menambah use case.

**Dikerjakan**
- Sesuaikan navbar dan footer publik serta token CSS dengan desain yang dipilih.
- Sesuaikan tampilan komponen `kartu-kost`, `badge-status`, dan `pesan-flash`
  tanpa mengubah aturan status atau fungsi yang ada.
- Jaga agar komponen bersama tetap dapat digunakan pada halaman publik,
  mahasiswa, serta dasbor admin dan pemilik.
- Pakai font sistem tanpa unduhan (D1) dan wordmark teks KOSTKU (D3).
- Uji navigasi dan tampilan pada ponsel serta desktop, termasuk keyboard.

**Boleh disentuh:** `resources/views/layouts/publik.blade.php`,
`resources/views/components/kartu-kost.blade.php`,
`resources/views/components/badge-status.blade.php`,
`resources/views/components/pesan-flash.blade.php`,
`public/css/kostku.css`.

**Checklist**
- [ ] Navbar dan footer publik dapat digunakan sesuai peran.
- [ ] Komponen tetap tampil benar di halaman publik dan dasbor.
- [ ] Tampilan ponsel, desktop, dan navigasi keyboard diperiksa.
- [ ] Perubahan fungsi, status, PDM, dan fitur di luar rencana tidak ada.
- [ ] Review dan commit dengan pesan `design: layout bersama`.

**Larangan khusus:** jangan mengubah controller, rute, migration, data,
struktur dasbor AdminLTE, atau halaman fitur pada tahap ini.

### Tahap B — Beranda, pencarian, dan detail kost

**Tujuan:** menyesuaikan tampilan beranda, pencarian, kartu kost, dan detail
kost dengan `referensi/DESIGN.md`.

**Dikerjakan**
- Gunakan ilustrasi SVG sederhana buatan sendiri untuk hero (D2); jangan
  tampilkan baris statistik (D4).
- Sesuaikan tampilan beranda, pencarian, dan detail kost dengan desain.
- Lengkapi kartu dengan kategori, jarak, dan ketersediaan kamar dari data kost.
- Pertahankan penyaring, paginasi, akses tamu, serta penanda kost nonaktif
  sesuai aturan Part 7.
- Uji tampilan ponsel dan desktop, keyboard, pencarian, dan detail kost.

**Boleh disentuh:** `app/Http/Controllers/Mahasiswa/KostController.php`,
`resources/views/mahasiswa/kost`, `resources/views/components/kartu-kost.blade.php`,
`public/css/kostku.css`, `public/assets/img/hero-kost.svg`,
`public/assets/img/placeholder-kost.svg`.

**Checklist**
- [ ] Beranda, pencarian, kartu, dan detail sesuai cakupan desain.
- [ ] Penyaring dan paginasi tetap berfungsi.
- [ ] Kost nonaktif tetap terlihat dan diberi penanda.
- [ ] Tampilan ponsel, desktop, dan keyboard diperiksa.
- [ ] Review dan commit dengan pesan `design: beranda dan detail kost`.

**Larangan khusus:** jangan mengubah PDM, status, use case, data yang ada,
atau memasang paket baru.

### Tahap C — Autentikasi, survei, pemesanan, dan ulasan

**Tujuan:** menyesuaikan tampilan halaman masuk, registrasi, survei,
pemesanan, status pemesanan, dan ulasan dengan `referensi/DESIGN.md`,
tanpa mengubah fungsi atau alur status.

**Dikerjakan**
- Sesuaikan kartu login dan registrasi, kolom, tombol, serta pilihan peran.
- Sesuaikan formulir dan daftar survei dengan kartu dan `badge-status`.
- Sesuaikan formulir dan daftar pemesanan, garis langkah status, serta
  formulir bukti DP.
- Ubah input nilai ulasan menjadi lima radio berbentuk bintang yang dapat
  dipakai dengan keyboard.
- Pertahankan validasi server, kepemilikan data, dan alur status yang sudah ada.
- Uji tampilan ponsel dan desktop serta navigasi keyboard.

**Boleh disentuh:** `resources/views/auth/layout.blade.php`,
`resources/views/auth/login.blade.php`, `resources/views/auth/register.blade.php`,
`resources/views/mahasiswa/survei`,
`resources/views/mahasiswa/pemesanan`,
`resources/views/mahasiswa/ulasan/create.blade.php`,
`resources/views/layouts/publik.blade.php`,
`app/Http/Controllers/Auth/AuthController.php`,
`app/Http/Controllers/Mahasiswa/PemesananController.php`,
`app/Http/Controllers/Mahasiswa/UlasanController.php`,
`public/css/kostku.css`.

**Checklist**
- [ ] Login dan registrasi sesuai desain tanpa pilihan admin.
- [ ] Survei, pemesanan, status, dan ulasan sesuai cakupan desain.
- [ ] Garis langkah status dan input bintang dapat dipakai dengan keyboard.
- [ ] Fungsi, validasi, status, PDM, dan data yang ada tidak berubah.
- [ ] Review dan commit dengan pesan `design: autentikasi dan alur mahasiswa`.

**Larangan khusus:** jangan menambah use case, status, notifikasi, paket baru,
atau mengubah aturan bisnis yang sudah ditetapkan.
