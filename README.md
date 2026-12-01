# KOSTKU

Sistem pencarian dan pemesanan kost mahasiswa berbasis Laravel.

## Versi lingkungan

- PHP CLI: 8.5.12
- Laravel: 13.44.1
- Database lokal: MariaDB XAMPP, menggunakan koneksi Laravel `mysql`

## Menjalankan proyek secara lokal

1. Nyalakan MariaDB XAMPP.
2. Siapkan `.env` sesuai lingkungan lokal dan pastikan ekstensi PHP `pdo_mysql` aktif.
3. Dari folder proyek, jalankan `php artisan serve`.
4. Buka alamat yang ditampilkan di terminal, biasanya `http://127.0.0.1:8000`.

File `.env` berisi konfigurasi lokal dan tidak disertakan dalam Git.
