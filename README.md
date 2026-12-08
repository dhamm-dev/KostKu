# KOSTKU

Sistem pencarian dan pemesanan kost mahasiswa berbasis Laravel, Blade, dan Bootstrap 5.

## Status proyek

Aplikasi sudah mencakup alur lengkap: registrasi dan masuk, pencarian kost, pengajuan survei, pemesanan kamar, unggah bukti DP, validasi admin, status pemesanan, dan ulasan. Rencana dan papan kemajuan ada di `planning.md`. File itu diperbarui oleh pemilik proyek, bukan oleh agen.

Versi yang dipakai saat pengujian terakhir:

- PHP CLI 8.5.12 dengan ekstensi `pdo_mysql`.
- Laravel 13.44.1. Proyek mensyaratkan PHP 8.3 atau lebih baru.
- MariaDB XAMPP dengan database lokal `kostku`.
- Bootstrap 5 dan AdminLTE sebagai aset lokal. Tidak perlu Vite atau NPM.

## Menyiapkan proyek untuk anggota tim

1. Clone repository, lalu buka folder proyek di terminal.
2. Jalankan `composer install`.
3. Jika belum ada `.env`, salin `.env.example` menjadi `.env`.
4. Periksa `APP_KEY`. Hanya jalankan `php artisan key:generate` jika nilainya kosong. Jangan bagikan `.env` atau `APP_KEY`.
5. Nyalakan MariaDB XAMPP, lalu buat database lokal:

   ```bash
   /opt/lampp/bin/mysql -u root -e "CREATE DATABASE IF NOT EXISTS kostku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

6. Sesuaikan `.env` dengan database lokal. Contoh yang dipakai proyek ini:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kostku
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```

7. Untuk database baru yang masih kosong, buat tabel dan data awal:

   ```bash
   php artisan migrate --seed
   ```

   Seeder ini ditujukan untuk database baru. Jangan menjalankannya ulang pada database yang sudah berisi akun atau fasilitas, karena data tersebut dapat berbenturan. Perintah `php artisan migrate:fresh --seed` menghapus seluruh isi database yang terhubung; jangan jalankan pada database yang berisi data penting.

8. Tautkan folder penyimpanan publik agar foto kost dapat ditampilkan:

   ```bash
   php artisan storage:link
   ```

   Jika `public/storage` sudah ada, langkah ini boleh dilewati.

9. Jalankan server:

   ```bash
   php artisan serve
   ```

   Buka alamat yang ditampilkan, biasanya `http://127.0.0.1:8000`.

`composer setup` tidak membuat kunci aplikasi, menjalankan migration, atau menjalankan NPM. Perintah itu hanya menjalankan `composer install`.

## Akun demo

Semua akun contoh memakai kata sandi `kostku-demo-123`.

| Peran | Email |
|---|---|
| Admin | `admin@example.test` |
| Pemilik kost 1 | `pemilik1@example.test` |
| Pemilik kost 2 | `pemilik2@example.test` |
| Mahasiswa 1 | `mahasiswa1@example.test` |
| Mahasiswa 2 | `mahasiswa2@example.test` |

## Fitur yang tersedia

- Mahasiswa dapat mencari dan menyaring kost, melihat detail kost, mengajukan survei, memesan kamar, mengunggah bukti DP, melihat status pemesanan, dan menulis ulasan.
- Pemilik dapat mendaftarkan kost, mengelola data kost dan kuota, menanggapi survei, serta menyetujui atau menolak pemesanan.
- Admin dapat memverifikasi kost, memvalidasi bukti DP, dan mengelola fasilitas.
- Halaman 403 dan 404 memakai tampilan sederhana dengan gaya KOSTKU.

## Data awal dari seeder

Seeder membuat lima akun contoh dan enam fasilitas awal. Seeder tidak membuat kost, foto kost, survei, pemesanan, atau ulasan contoh. Akun dan fasilitas yang sudah ada tidak berubah saat data kost uji dibersihkan.

## Hasil uji alur lengkap

Pengujian dilakukan setelah menjalankan `migrate:fresh --seed`, dengan server Laravel di `http://127.0.0.1:8014`.

1. Masuk sebagai `pemilik1@example.test`, lalu daftarkan kost bernama **Kost Uji Alur Part 12**. Kost berhasil tersimpan berstatus `menunggu`.
2. Masuk sebagai `admin@example.test`, buka **Verifikasi kost**, tinjau kost tersebut, lalu verifikasi. Status berubah menjadi `terverifikasi`.
3. Masuk sebagai `mahasiswa1@example.test`, cari kost tersebut dari beranda, buka detailnya, lalu ajukan survei untuk 7 Des 2026 pukul 10.00. Pengajuan tampil di **Survei saya** dengan status `menunggu`.
4. Dari detail kost yang sama, pesan kamar selama 2 bulan. Total `Rp 1.500.000,00` dihitung server dan tampil dengan status `menunggu_respon`.
5. Masuk kembali sebagai pemilik, buka **Pemesanan**, lalu setujui pesanan tersebut. Status berubah menjadi `menunggu_pembayaran`.
6. Masuk sebagai mahasiswa, buka status pemesanan, lalu unggah bukti DP contoh berupa PNG. Status berubah menjadi `menunggu_validasi`.
7. Masuk sebagai admin, buka bukti pembayaran, lalu validasi. Status berubah menjadi `dibayar`. Kamar kost berkurang dari 3 menjadi 2 dan tidak menjadi negatif.
8. Masuk sebagai mahasiswa, buka pesanan yang sudah dibayar, lalu tulis ulasan bernilai 5. Ulasan berhasil tersimpan dan tautan **Tulis ulasan** tidak lagi tampil.

Halaman 403 diperiksa dengan membuka `/admin` sebagai mahasiswa. Halaman 404 diperiksa dengan membuka `/kost/999999`. Keduanya menampilkan pesan bahasa Indonesia dan tidak memiliki luapan horizontal pada layar ponsel.

## Catatan

- KOSTKU memakai tiga peran tetap: `admin`, `mahasiswa`, dan `pemilik`. Pendaftaran web hanya menyediakan `mahasiswa` dan `pemilik`.
- Status tidak boleh ditambah di luar daftar pada `planning.md`.
- Folder `referensi/` berisi acuan desain milik pengguna dan tidak dipakai sebagai aset aplikasi.
- Kode disimpan per part. GitHub tidak menyimpan isi database lokal anggota.
