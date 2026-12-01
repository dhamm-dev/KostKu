# PANDUAN_AGEN.md — Cara Memakai Agen KOSTKU di OpenCode

Ada 4 agen. Anggap seperti 4 "orang" dengan tugas berbeda, supaya AI tidak bekerja di luar rencana.

| Agen | Tugasnya | Bisa ubah kode? |
|---|---|---|
| `kost-plan` | Merencanakan part: langkah kerja, file yang disentuh, pertanyaan yang harus lu jawab | Tidak |
| `kost-build` | Menulis kode untuk satu part | Ya |
| `kost-review` | Memeriksa hasil part terhadap `planning.md` (LULUS/GAGAL) | Tidak |
| `kost-ajar` | Menjelaskan konsep dan kode dengan bahasa sederhana | Tidak |

`kost-plan`, `kost-build`, dan `kost-ajar` adalah agen utama (lu pilih sendiri sebagai lawan bicara, ganti dengan tombol `Tab`). `kost-review` adalah subagen: lu panggil dengan mengetik `@kost-review` di pesan.

---

## 1. Pemasangan (sekali saja)

Struktur di akar proyek (folder yang sama dengan `artisan`):

```
kostku/
├── AGENTS.md
├── PANDUAN_AGEN.md
├── planning.md
└── .opencode/
    └── agents/
        ├── kost-plan.md
        ├── kost-build.md
        ├── kost-review.md
        └── kost-ajar.md
```

1. Buat folder proyek dan proyek Laravel (lihat langkah di bawah dan Part 0 di `planning.md`).
2. Ekstrak zip kit ini ke akar proyek. Pastikan folder `.opencode` ikut (folder berawalan titik biasanya tersembunyi di File Explorer).
3. Jalankan `opencode` dari folder akar proyek.
4. Cek agen muncul: tekan `Tab` untuk berganti antar agen utama (`kost-plan`, `kost-build`, `kost-ajar`), dan ketik `@` untuk melihat subagen `kost-review`.

File agen di kit ini ditulis untuk **opencode versi 1.x** (format izin `permission:` per alat). Kalau opencode error saat dibuka atau agennya tidak muncul, kirim pesan errornya dan hasil `opencode --version` ke gue.

---

## 2. Alur Kerja Setiap Part (ulangi untuk Part 0 sampai 12)

```
kost-plan  →  kost-build  →  lu tes di browser  →  kost-review  →  lu centang & commit
   (rencana)     (kode)                               (periksa)        → part berikutnya
```

**Langkah 1 — Rencanakan (agen `kost-plan`)**
Pindah ke `kost-plan`, lalu ketik:
> Rencanakan Part 5.

Baca rencananya, jawab pertanyaan keputusan (K1–K5) yang muncul. Kalau ada yang aneh, tanya atau minta revisi di sini, belum ada kode yang berubah.

**Langkah 2 — Bangun (agen `kost-build`)**
Pindah ke `kost-build`, lalu ketik:
> Kerjakan Part 5 sesuai rencana tadi. Keputusan saya: K4 pakai bawaan, K5 pakai bawaan.

AI menulis kode, lalu berhenti dan mengirim laporan. Kalau dia meminta izin menjalankan perintah (misalnya `composer`), baca dulu perintahnya sebelum setuju.

**Langkah 3 — Tes sendiri di browser**
Ikuti bagian "Cara mencoba" di laporan. Jangan dilewati: ini cara paling cepat tahu ada yang rusak.

**Langkah 4 — Periksa (subagen `kost-review`)**
Di agen utama mana pun (misalnya `kost-build`), ketik:
> @kost-review periksa Part 5.

Hasilnya daftar LULUS/GAGAL. Kalau ada GAGAL, kembali ke `kost-build`:
> Perbaiki hanya temuan review ini di Part 5: [tempel temuan]. Jangan ubah yang lain.

Ulangi review sampai kesimpulannya SIAP LANJUT.

**Langkah 5 — Tutup part**
Centang part itu di "Papan kemajuan" `planning.md` (lu sendiri yang centang, bukan AI), pastikan commit `part-N` ada (`git log`), lalu mulai part berikutnya dengan **sesi baru** (`/new`), supaya AI tidak membawa konteks lama yang bikin melenceng.

---

## 3. Kapan Pakai Agen Apa

| Situasi | Pakai |
|---|---|
| Mau mulai part baru dan belum paham isinya | `kost-plan` |
| Bingung keputusan K1–K5 atau ragu urutan part | `kost-plan` |
| Rencana sudah oke, saatnya bikin kode | `kost-build` |
| Muncul error di browser atau terminal saat part masih berjalan | `kost-build` (tempel pesan error dan sebut part-nya) |
| Part baru selesai, mau pastikan tidak melenceng | `kost-review` (ketik `@kost-review`) |
| Nggak ngerti kode yang baru dibuat, atau istilah seperti Blade, migration, middleware | `kost-ajar` |
| Mau tahu "file ini buat apa" atau "cara ubah teks/warna di halaman ini" | `kost-ajar` |
| Mau ubah rencana, tambah fitur, atau ubah PDM | **Jangan lewat `kost-build`.** Diskusikan dengan `kost-plan` atau gue, lalu perbarui `planning.md` dulu |

### Contoh ucapan yang bisa lu tempel

- Ke `kost-plan`: *"Rencanakan Part 7. Tunjukkan file yang akan disentuh dan apa yang bisa salah."*
- Ke `kost-build`: *"Kerjakan Part 7 saja. Berhenti setelah laporan."*
- Ke `kost-build` saat error: *"Masih Part 7. Muncul error ini saat buka halaman pencarian: [tempel error]. Perbaiki seminimal mungkin."*
- Ke `kost-ajar`: *"Jelaskan file KostController yang baru dibuat. Gue pemula, jelasin per bagian."*
- Ke agen utama, memanggil review: *"@kost-review periksa Part 7."*

---

## 4. Kebiasaan yang Bikin Aman

- **Satu part, satu sesi.** Mulai sesi baru tiap part.
- **Selalu sebut nomor part.** "Kerjakan Part 6", bukan "lanjutin aja".
- **Jangan minta fitur tambahan di tengah part.** Catat dulu, bahas di `kost-plan` setelah part selesai.
- **Commit tiap part lulus review.** Kalau part berikutnya rusak, lu bisa kembali ke commit sebelumnya.
- **`planning.md`, `AGENTS.md`, dan `.opencode` hanya lu yang boleh ubah.** `kost-build` dilarang lewat instruksinya, `kost-plan` dan `kost-ajar` tidak bisa mengedit file sama sekali, dan `kost-review` akan menandai GAGAL kalau file-file itu ikut berubah. Cek sendiri dengan `git diff planning.md AGENTS.md`.
- **Baca izin perintah terminal.** Perintah `php artisan` dan `git` yang aman jalan otomatis, lainnya minta persetujuan lu. `git push` diblokir.
- **Kalau AI mulai bikin hal yang tidak ada di rencana**, hentikan dan ketik: *"Itu di luar planning.md. Kembali ke Part N saja."*

---

## 5. Masalah Umum

| Masalah | Penyebab dan solusi |
|---|---|
| Agen tidak muncul | `.opencode/agents` tidak di akar proyek, atau opencode dibuka dari folder lain. Tutup, `cd` ke akar proyek, jalankan ulang |
| AI seperti tidak tahu `planning.md` | File belum ada di akar proyek, atau sesi lama. Mulai sesi baru dan minta: "Baca planning.md dulu" |
| `kost-build` menolak mengubah file | Wajar untuk `planning.md`, `AGENTS.md`, `.opencode`. Untuk file lain, cek apakah file itu boleh disentuh di part aktif |
| `kost-review` bilang "perlu dites manual" | Tampilan tidak bisa dipastikan dari kode. Tes sendiri di browser sesuai langkah yang diberikan |
| AI mengerjakan beberapa part sekaligus | Mulai sesi baru dan tegaskan: "Hanya Part N. Berhenti setelah laporan." |
