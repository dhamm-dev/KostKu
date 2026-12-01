# KOSTKU

Sistem pencarian dan pemesanan kost mahasiswa berbasis Laravel.

## Versi lingkungan

- PHP CLI: 8.5.12
- Laravel: 13.44.1
- Database lokal: MariaDB XAMPP, menggunakan koneksi Laravel `mysql`

## Menjalankan proyek secara lokal

1. Nyalakan MariaDB XAMPP.
2. Jika belum ada `.env`, salin `.env.example` menjadi `.env`. Pastikan ekstensi PHP `pdo_mysql` aktif.
3. Periksa `APP_KEY` di `.env` secara lokal. Hanya jika kosong, jalankan `php artisan key:generate`. Jangan bagikan kuncinya.
4. Pastikan database `kostku` sudah tersedia dan pengaturan database di `.env` sesuai lingkungan lokal.
5. Dari folder proyek, jalankan `php artisan serve`.
6. Buka alamat yang ditampilkan di terminal, biasanya `http://127.0.0.1:8000`.

File `.env` berisi konfigurasi lokal dan tidak disertakan dalam Git.
Skrip `composer setup` tidak membuat kunci aplikasi, menjalankan migration, atau menjalankan NPM. Jangan menjalankan `key:generate` lagi jika `APP_KEY` sudah terisi karena kunci lama dapat diperlukan untuk membaca data terenkripsi.
