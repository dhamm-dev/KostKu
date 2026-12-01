# KOSTKU — Instruksi Proyek

Proyek: sistem pencarian dan pemesanan kost mahasiswa. Laravel + Blade + Bootstrap 5 + MySQL.

## Aturan utama

1. **Baca `planning.md` di akar proyek sebelum melakukan apa pun.** File itu adalah satu-satunya sumber aturan (use case, PDM, alur status, Do/Don't, daftar part).
2. Kerjakan **satu part per permintaan**, sesuai yang disebut pengguna. Jangan mengerjakan part lain.
3. Jika sesuatu tidak tertulis di `planning.md`, **tanyakan, jangan menebak**.
4. Jangan mengubah PDM, menambah fitur di luar 15 use case, atau memasang paket di luar daftar izin.
5. Selesai satu part: kirim laporan sesuai bagian 8 `planning.md`, lalu berhenti dan tunggu persetujuan pengguna.
6. Bahasa komunikasi dan teks antarmuka: Bahasa Indonesia. Penjelasan harus sederhana, karena pengguna masih pemula.

## Agen proyek

| Agen | Jenis | Fungsi |
|---|---|---|
| `kost-plan` | utama | Merencanakan part, tidak mengubah kode |
| `kost-build` | utama | Menulis kode untuk satu part |
| `kost-review` | subagen | Memeriksa hasil part, tidak mengubah kode |
| `kost-ajar` | utama | Menjelaskan konsep dan kode ke pengguna |

Panduan lengkap pemakaian ada di `PANDUAN_AGEN.md`.
