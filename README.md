# KOSTKU

Sistem pencarian dan pemesanan kost mahasiswa berbasis Laravel, Blade, dan Bootstrap 5.

## Status proyek

Part 0 menyiapkan halaman uji, konfigurasi database lokal, serta aset Bootstrap dan AdminLTE di `public/assets`. Halaman utama saat ini hanya menampilkan **KOSTKU berjalan**. Database dan model aplikasi dijadwalkan pada Part 1; fitur pemesanan dan autentikasi belum dibuat.

Rencana dan kemajuan proyek ada di `planning.md`. File itu diperbarui oleh pemilik proyek.

## Lingkungan yang dipakai

- PHP CLI 8.5.12 dengan ekstensi `pdo_mysql` aktif.
- Laravel 13.44.1; proyek mensyaratkan PHP 8.3 atau lebih baru.
- Composer dan MariaDB XAMPP.
- Bootstrap 5 dan AdminLTE tersedia sebagai aset lokal; tidak memerlukan build Vite.

## Menyiapkan proyek untuk anggota tim

1. Clone repository dan buka folder proyek di terminal.
2. Jalankan `composer install` untuk memasang dependensi PHP sesuai `composer.lock`.
3. Jika belum ada file `.env`, salin `.env.example` menjadi `.env`:

   ```bash
   cp .env.example .env
   ```

4. Periksa `APP_KEY` di `.env` secara lokal. **Hanya jika kosong**, jalankan `php artisan key:generate`. Jangan bagikan kunci tersebut. Kunci yang sudah ada jangan diganti karena data yang terenkripsi dengan kunci lama dapat menjadi tidak terbaca.
5. Nyalakan MariaDB XAMPP di laptop masing-masing, lalu buat database lokal seperti petunjuk di bawah.
6. Dari folder proyek, jalankan `php artisan serve`, lalu buka alamat yang ditampilkan, biasanya `http://127.0.0.1:8000`.

## Database lokal setiap anggota

GitHub menyimpan kode proyek, bukan isi database di laptop anggota tim. Setiap anggota perlu memiliki MariaDB yang berjalan dan membuat database lokal `kostku` sendiri. Di Linux dengan MariaDB XAMPP pada `/opt/lampp` serta akun lokal `root` tanpa kata sandi, jalankan:

```bash
/opt/lampp/bin/mysql -u root -e "CREATE DATABASE IF NOT EXISTS kostku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Perintah tersebut tidak menghapus database yang sudah ada. Periksa bahwa `.env` sesuai dengan server lokal. Contoh `.env.example` menggunakan:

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

Jika lokasi XAMPP atau kredensial lokal berbeda, sesuaikan perintah dan `.env` di laptop masing-masing. Jangan kirim `.env`, kata sandi, atau `APP_KEY` ke GitHub atau chat. `root` tanpa kata sandi dalam contoh ini hanya untuk lingkungan lokal, bukan produksi.

Part 0 tidak membuat tabel aplikasi. Migration dan seeder KOSTKU baru disiapkan pada Part 1, jadi jangan jalankan migration bawaan untuk setup Part 0. Setelah Part 1 selesai dan disetujui, ikuti petunjuk Part 1 untuk membuat tabel dan data contoh. Perintah `migrate:fresh` menghapus seluruh tabel di database yang terhubung; jangan jalankan pada database yang berisi data penting.

`composer setup` tidak membuat kunci aplikasi, menjalankan migration, atau menjalankan NPM, tetapi tetap menjalankan `composer install`. Jangan menjalankan `composer create-project` di proyek yang sudah ada.
