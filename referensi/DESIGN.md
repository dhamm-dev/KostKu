# DESIGN.md — KOSTKU

Panduan tampilan untuk halaman **publik, autentikasi, dan mahasiswa** KOSTKU.
Acuan visual: template Figma **"Find Your Dream Home"** (nama merek di desain: Dwello), screenshot di `referensi/find-your-dream-home.png`.

Dokumen ini mengatur **tampilan saja**. Fungsi, data, alur, dan larangan fitur tetap diatur `planning.md`.

---

## 0. Cara Memakai Dokumen Ini (untuk AI)

1. Baca dokumen ini setiap kali mengerjakan part yang menyentuh tampilan: **Part 2** (halaman login dan registrasi), **Part 3** (layout dan komponen), dan **Part 7 sampai 11** (halaman mahasiswa dan publik).
2. Jika `planning.md` dan dokumen ini bertentangan, **`planning.md` menang untuk fungsi, dokumen ini menang untuk tampilan**. Beri tahu pengguna jika ada konflik.
3. Warna, ukuran, dan komponen di bawah ini adalah **token tetap**. Jangan menambah warna, font, atau komponen baru tanpa izin pengguna.
4. Desain acuan adalah **inspirasi gaya**, bukan daftar halaman. Jangan membuat halaman atau fitur hanya karena ada di desain (lihat bagian 2).
5. Jika sesuatu tidak tertulis di sini, tanyakan. Jangan menebak.
6. Dasbor admin dan pemilik memakai AdminLTE (lihat bagian 11), bukan gaya dokumen ini.
7. **Prioritas atas skill atau gaya lain.** Jika ada skill atau instruksi gaya lain (misalnya "anti-slop", minimalis, atau frontend-design) yang bertentangan, dokumen ini menang soal **apa yang harus ada**: hero, search bar melayang, kartu, ubin, footer, palet, sudut membulat, dan bayangan lembut. Skill semacam itu hanya boleh dipakai untuk mutu eksekusi (spasi, kontras, konsistensi, tidak ada dekorasi tanpa fungsi). Dilarang memakai skill sebagai alasan menghapus atau menyederhanakan komponen yang tertulis di sini.

---

## 1. Karakter Visual

Hangat, bersih, dan lapang. Latar krem muda, panel dan kartu berwarna pasir kemerahan, teks dan tombol cokelat tua hampir hitam. Judul sangat tebal dan besar, banyak ruang kosong, sudut membulat besar, bayangan lembut. Foto kost adalah bintang halaman; elemen lain tenang.

Tiga kata kunci: **hangat, rapi, percaya**.

---

## 2. Yang Diambil dan Tidak Diambil dari Desain Acuan

| Elemen di desain acuan | Keputusan | Pemakaian di KOSTKU |
|---|---|---|
| Palet krem, pasir, cokelat tua | **Diambil** | Token warna bagian 3 |
| Hero dua kolom, judul tebal, subteks, tombol aksi | **Diambil** | Beranda (Part 7) |
| Search bar melayang dalam wadah pasir, 3 kolom + tombol gelap | **Diambil** | Beranda dan hasil pencarian |
| Kartu properti: foto, lokasi, spesifikasi, harga, tombol | **Diambil** | Komponen `kartu-kost` |
| Tiga ubin "Why Choose Us" | **Diambil (teks diganti)** | "Mengapa KOSTKU", bagian 6.1 |
| Pita ulasan dengan avatar, nama, bintang | **Diambil (hanya data nyata)** | Ulasan di detail kost, Part 11 |
| Navbar: logo, tautan tengah, ikon, tombol gelap | **Diambil (isi diganti)** | Navbar publik, bagian 5.1 |
| Baris statistik "8K+ / 6K+ / 2K+" | **Tidak diambil** | Angka di desain adalah contoh. Dilarang angka karangan |
| Menu Service, Agents, Contact | **Tidak diambil** | Bukan use case |
| Tombol "Buy Home" / "Buy Now" | **Tidak diambil** | Diganti "Cari Kost", "Lihat Detail", "Pesan Kamar" |
| Foto rumah, logo Dwello, ikon, ilustrasi Figma | **Tidak diambil** | Dilarang menyalin aset desain |
| Teks bahasa Inggris | **Tidak diambil** | Semua teks Bahasa Indonesia |

---

## 3. Token Desain

### 3.1 Warna

Nilai hex dengan keterangan "diambil" diukur langsung dari screenshot. Sisanya dipilih untuk kebutuhan KOSTKU.

| Token | Hex | Asal | Dipakai untuk |
|---|---|---|---|
| `--kk-bg` | `#FFF7F1` | diambil | Latar halaman, hero |
| `--kk-surface` | `#FFFFFF` | diambil | Panel putih, kartu isian |
| `--kk-field` | `#FAF4F0` | diambil | Latar input |
| `--kk-tan` | `#DDC6BA` | diambil | Wadah pencarian, kartu kost, ubin fitur |
| `--kk-ink` | `#2C1B13` | diambil | Judul, teks utama, tombol utama, footer |
| `--kk-sand` | `#F3E6DC` | dipilih | Latar bagian selang-seling |
| `--kk-muted` | `#5A4A42` | dipilih | Teks sekunder |
| `--kk-line` | `#E9D8CE` | dipilih | Garis dan border |
| `--kk-star` | `#F2A900` | dipilih | Bintang rating (bukan untuk teks) |
| `--kk-ok` / `--kk-ok-bg` | `#1E6A48` / `#E4F3EC` | dipilih | Status berhasil |
| `--kk-warn` / `--kk-warn-bg` | `#8A5200` / `#FFF1D6` | dipilih | Status menunggu |
| `--kk-bad` / `--kk-bad-bg` | `#B3261E` / `#FDE7E5` | dipilih | Status ditolak |
| `--kk-info` / `--kk-info-bg` | `#1F5F99` / `#E3EEF9` | dipilih | Status informasi |

### 3.2 Kontras (sudah dihitung, WCAG)

| Pasangan | Rasio | Boleh untuk |
|---|---|---|
| `--kk-ink` di atas `--kk-bg` | 15,6 : 1 | Semua teks |
| `--kk-bg` di atas `--kk-ink` (tombol, footer) | 15,6 : 1 | Semua teks |
| `--kk-ink` di atas `--kk-tan` | 10,1 : 1 | Semua teks |
| `--kk-muted` di atas `--kk-bg` | 7,95 : 1 | Teks sekunder |
| `--kk-muted` di atas `--kk-tan` | 5,2 : 1 | Teks sekunder pada kartu |
| `--kk-ok` di atas `--kk-ok-bg` | 5,7 : 1 | Badge |
| `--kk-warn` di atas `--kk-warn-bg` | 5,7 : 1 | Badge |
| `--kk-bad` di atas `--kk-bad-bg` | 5,5 : 1 | Badge |
| `--kk-info` di atas `--kk-info-bg` | 5,7 : 1 | Badge |

Jangan memakai kombinasi lain untuk teks tanpa mengecek rasio minimal 4,5 : 1. Contoh yang **dilarang**: teks `#6F5E55` di atas `--kk-tan` (3,8 : 1).

### 3.3 Tipografi

| Hal | Aturan |
|---|---|
| Font | `"Plus Jakarta Sans", "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif`. Font desain tidak bisa dipastikan dari screenshot, jadi ini perkiraan sans geometris tebal. **Tidak ada unduhan font dan tidak ada CDN**; jika font tidak terpasang, sistem memakai font cadangan. |
| H1 hero | `clamp(2.25rem, 4.5vw + .5rem, 4.25rem)`, bobot 800, tinggi baris 1,08 |
| H2 judul bagian | 1,875rem, bobot 800 |
| H3 judul kartu | 1,0625rem, bobot 700 |
| Teks isi | 1rem, bobot 500, tinggi baris 1,6 |
| Teks kecil / label | 0,8125 sampai 0,875rem, bobot 600 |
| Tombol dan menu | 0,9375rem, bobot 600 |
| Harga | bobot 800, format `Rp 1.200.000` + `/ bulan` kecil |

### 3.4 Jarak, sudut, bayangan, lebar

| Token | Nilai |
|---|---|
| Skala jarak | 0,25 / 0,5 / 0,75 / 1 / 1,5 / 2 / 3 / 4,5 / 6 rem |
| Jarak antar bagian | 3rem (ponsel), 5rem (desktop) |
| `--kk-r-sm` | 0,5rem: tombol |
| `--kk-r-md` | 0,75rem: input |
| `--kk-r-lg` | 1rem: kartu, foto |
| `--kk-r-xl` | 1,5rem: wadah pencarian, panel hero |
| Badge | pil penuh (999px) |
| `--kk-shadow-sm` | `0 2px 8px rgba(44,27,19,.08)` |
| `--kk-shadow` | `0 10px 30px rgba(44,27,19,.10)` |
| Lebar kontainer | maksimal 1200px, rata tengah |

---

## 4. CSS Dasar (taruh di `public/css/kostku.css`)

Ini satu-satunya berkas CSS tambahan. Boleh disesuaikan seminimal mungkin dengan tetap memakai token di atas. Gunakan kelas Bootstrap (grid, flex, spacing) untuk tata letak.

```css
:root{
  --kk-bg:#FFF7F1; --kk-surface:#FFFFFF; --kk-field:#FAF4F0; --kk-tan:#DDC6BA; --kk-sand:#F3E6DC;
  --kk-ink:#2C1B13; --kk-muted:#5A4A42; --kk-line:#E9D8CE; --kk-star:#F2A900;
  --kk-ok:#1E6A48;   --kk-ok-bg:#E4F3EC;   --kk-warn:#8A5200; --kk-warn-bg:#FFF1D6;
  --kk-bad:#B3261E;  --kk-bad-bg:#FDE7E5;  --kk-info:#1F5F99; --kk-info-bg:#E3EEF9;
  --kk-r-sm:.5rem; --kk-r-md:.75rem; --kk-r-lg:1rem; --kk-r-xl:1.5rem;
  --kk-shadow-sm:0 2px 8px rgba(44,27,19,.08); --kk-shadow:0 10px 30px rgba(44,27,19,.10);
  --kk-font:"Plus Jakarta Sans","Poppins",system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;
}
.layout-publik{background:var(--kk-bg);color:var(--kk-ink);font-family:var(--kk-font);font-weight:500;line-height:1.6}
.layout-publik h1,.layout-publik h2,.layout-publik h3{font-weight:800;line-height:1.1;letter-spacing:-.01em}
.layout-publik :focus-visible{outline:3px solid var(--kk-ink);outline-offset:2px}
.kk-container{max-width:1200px;margin-inline:auto;padding-inline:1rem}
.kk-h1{font-size:clamp(2.25rem,4.5vw + .5rem,4.25rem);line-height:1.08}
.kk-section{padding:3rem 0}
.kk-section-alt{background:var(--kk-sand)}
@media(min-width:992px){.kk-section{padding:5rem 0}}
.kk-muted{color:var(--kk-muted)}

.btn-kk{background:var(--kk-ink);color:var(--kk-bg);border:0;border-radius:var(--kk-r-sm);padding:.7rem 1.4rem;font-weight:600}
.btn-kk:hover,.btn-kk:focus{background:#43291D;color:#fff}
.btn-kk-ghost{background:transparent;color:var(--kk-ink);border:1.5px solid var(--kk-ink);border-radius:var(--kk-r-sm);padding:.65rem 1.35rem;font-weight:600}
.btn-kk-ghost:hover,.btn-kk-ghost:focus{background:var(--kk-ink);color:var(--kk-bg)}

.kk-search{background:var(--kk-tan);border-radius:var(--kk-r-xl);padding:1.25rem;box-shadow:var(--kk-shadow)}
.kk-field{background:var(--kk-field);border:1px solid transparent;border-radius:var(--kk-r-md);padding:.75rem 1rem;font-weight:600;color:var(--kk-ink)}
.kk-field::placeholder{color:var(--kk-muted)}
.kk-field:focus{border-color:var(--kk-ink);box-shadow:none}

.kk-card{background:var(--kk-tan);border-radius:var(--kk-r-lg);overflow:hidden;box-shadow:var(--kk-shadow-sm);height:100%}
.kk-card img{display:block;width:100%;aspect-ratio:4/3;object-fit:cover}
.kk-tile{background:var(--kk-tan);border-radius:var(--kk-r-lg);padding:1.5rem}
.kk-icon{display:inline-flex;align-items:center;justify-content:center;width:2.75rem;height:2.75rem;border-radius:var(--kk-r-sm);background:var(--kk-ink);color:var(--kk-bg)}

.kk-badge{display:inline-flex;align-items:center;gap:.35rem;border-radius:999px;padding:.2rem .7rem;font-size:.8125rem;font-weight:600}
.kk-badge-ok{color:var(--kk-ok);background:var(--kk-ok-bg)}
.kk-badge-warn{color:var(--kk-warn);background:var(--kk-warn-bg)}
.kk-badge-bad{color:var(--kk-bad);background:var(--kk-bad-bg)}
.kk-badge-info{color:var(--kk-info);background:var(--kk-info-bg)}
.kk-badge-netral{color:var(--kk-ink);background:var(--kk-sand)}

.kk-footer{background:var(--kk-ink);color:#E9D8CE}
.kk-footer a{color:#E9D8CE}
```

---

## 5. Komponen

### 5.1 Navbar publik (`layouts/publik.blade.php`)
- Kiri: wordmark teks **KOSTKU** (tebal, tanpa gambar logo).
- Tengah (desktop): **Beranda**, **Cari Kost**.
- Kanan, tamu: tautan **Masuk** dan tombol gelap **Daftar**.
- Kanan, sudah login: nama pengguna dengan menu: **Survei Saya**, **Pesanan Saya**, **Keluar**. Pemilik dan admin melihat tautan **Dasbor** menuju areanya.
- Latar sama dengan halaman (`--kk-bg`), tanpa garis bawah tebal, tinggi sekitar 4,5rem.
- Ponsel: menu lipat Bootstrap (collapse), tautan tersusun vertikal.
- Tautan aktif ditandai `aria-current="page"` dan garis bawah tebal.

### 5.2 Tombol
- **Utama** `btn-kk`: latar `--kk-ink`, teks krem. Maksimal satu tombol utama per area.
- **Sekunder** `btn-kk-ghost`: garis ink, latar transparan.
- Tinggi minimum 44px. Tombol berbahaya (hapus, tolak) memakai `--kk-bad` dengan teks putih, hanya di area dasbor.

### 5.3 Search bar melayang (beranda)
- Wadah `kk-search` (pasir, sudut 1,5rem) tampil menempel di tepi bawah hero.
- Desktop: empat kolom sejajar:
  1. **Lokasi**: teks, placeholder "Nama atau alamat kost", ikon pin di kanan.
  2. **Kategori**: pilihan Semua, Putra, Putri, Campur.
  3. **Rentang harga**: pilihan rentang (misalnya di bawah Rp 500.000, Rp 500.000 sampai Rp 1.000.000, Rp 1.000.000 sampai Rp 2.000.000, di atas Rp 2.000.000).
  4. Tombol gelap **Cari**.
- Ponsel: keempat elemen bertumpuk, lebar penuh.
- Filter lanjutan (jarak, fasilitas, hanya yang tersedia) ada di halaman hasil, bukan di sini.

### 5.4 Kartu kost (`components/kartu-kost`)
Satu komponen dipakai di beranda dan hasil pencarian.

```
┌───────────────────────────────┐
│ [foto utama, rasio 4:3]       │  sudut atas 1rem
│                               │
├───────────────────────────────┤
│ Nama Kost              [Putri]│  H3 + badge kategori
│ 📍 Alamat singkat · 1,2 km    │  teks kecil, muted
│ 🛏 Tersedia 3 kamar           │  atau "Penuh" (badge bad)
│                               │
│ Rp 1.200.000 / bulan [Lihat Detail] │  harga tebal + tombol gelap kecil
└───────────────────────────────┘
```

Data: `nama_kost`, `kategori`, `alamat` (dipotong satu baris), `jarak_km`, `kamar_tersedia`, `harga_bulanan`, foto dengan `foto_utama = 1` (jika tidak ada, foto pertama, jika tidak ada, gambar pengganti). Seluruh kartu bisa diklik menuju detail. Latar `--kk-tan`, bayangan `--kk-shadow-sm`.

### 5.5 Badge status (`components/badge-status`)
Selalu berisi **teks dan ikon kecil**, bukan hanya warna.

| Data | Label | Warna |
|---|---|---|
| kost.status_kost = menunggu | Menunggu verifikasi | warn |
| kost.status_kost = terverifikasi | Terverifikasi | ok |
| kost.status_kost = ditolak | Ditolak | bad |
| survei.status_pengajuan = menunggu | Menunggu | warn |
| survei.status_pengajuan = disetujui | Disetujui | ok |
| survei.status_pengajuan = ditolak | Ditolak | bad |
| pemesanan = menunggu_respon | Menunggu respon pemilik | warn |
| pemesanan = menunggu_pembayaran | Menunggu pembayaran | info |
| pemesanan = menunggu_validasi | Menunggu validasi admin | warn |
| pemesanan = dibayar | Dibayar | ok |
| pemesanan = ditolak | Ditolak | bad |
| kost.kategori | Putra / Putri / Campur | netral |

Komponen ini juga dipakai di dasbor admin dan pemilik.

### 5.6 Formulir
- Label tampil di atas kolom (bukan hanya placeholder), bobot 600.
- Kolom `kk-field` di atas latar putih atau pasir. Pesan error di bawah kolom, warna `--kk-bad`, bahasa Indonesia.
- Satu tombol utama per formulir, lebar penuh di ponsel.
- Unggah foto dan bukti: kolom file Bootstrap, dengan teks batas "JPG, PNG, atau WEBP, maksimal 2 MB" (bukti DP: JPG, PNG, atau PDF).

### 5.7 Rating
- Bintang terisi `--kk-star`, kosong `--kk-line`. Selalu ada teks, misalnya "4,5 dari 5 (12 ulasan)".
- Input rating: lima pilihan radio berbentuk bintang, tetap memakai radio sungguhan agar bisa diakses keyboard.

### 5.8 Galeri foto (detail kost)
- Foto utama besar (rasio 16:9, sudut 1rem) dengan deretan thumbnail kecil di bawahnya. Klik thumbnail mengganti foto utama dengan JavaScript sederhana tanpa pustaka.
- Tanpa carousel otomatis. Atribut `alt` berisi nama kost.

### 5.9 Panel aksi (detail kost)
- Kartu `--kk-surface` di kolom kanan (desktop), menempel saat digulir. Isi: harga per bulan, kamar tersedia, tombol **Pesan Kamar** (utama) dan **Ajukan Survei** (sekunder).
- Ponsel: panel tampil di bawah ringkasan kost, tombol lebar penuh.
- Tamu yang menekan tombol diarahkan ke login, lalu kembali ke halaman ini.
- Jika `kamar_tersedia = 0`: tombol Pesan Kamar nonaktif dengan teks "Kamar penuh".

### 5.10 Footer
- Latar `--kk-ink`, teks `#E9D8CE`. Isi: wordmark KOSTKU, satu kalimat deskripsi, tautan Beranda dan Cari Kost, serta teks "Proyek UAS Kelompok 1". Tanpa kolom sosial media dan tanpa formulir langganan.

### 5.11 Pesan sistem (`components/pesan-flash`)
- Berhasil: `kk-badge-ok` style kotak lebar. Gagal: bad. Informasi: info. Bisa ditutup, memakai alert Bootstrap yang diberi warna token.

### 5.12 Kondisi kosong
- Ikon besar redup, judul pendek, satu kalimat, dan satu tombol. Contoh hasil pencarian kosong: **"Belum ada kost yang cocok"** / "Coba ubah kata kunci atau filter." / tombol **Hapus filter**.

---

## 6. Halaman dan Tata Letaknya

### 6.0 Elemen wajib per halaman (batas minimum)

Halaman yang kurang dari daftar ini dianggap **belum selesai**.

| Halaman | Elemen yang wajib ada |
|---|---|
| Beranda | Navbar penuh, hero dua kolom (judul, subteks, tombol, gambar), search bar melayang di wadah pasir, bagian "Kost Pilihan" berisi `kartu-kost`, bagian "Mengapa KOSTKU" dengan tiga ubin pasir, footer gelap |
| Hasil pencarian | Judul, jumlah hasil, filter (panel di desktop, offcanvas di ponsel) di dalam wadah berlatar pasir atau putih bersudut 1rem, grid `kartu-kost` dengan foto (bukan tabel atau daftar teks), paginasi, kondisi kosong bergambar ikon |
| Detail kost | Galeri foto, badge kategori dan status ketersediaan, chip fasilitas, panel aksi bersudut 1rem dengan bayangan |
| Login dan registrasi | Kartu putih bersudut 1,5rem berbayangan di tengah halaman |
| Daftar survei, pesanan, ulasan | Kartu atau baris berlatar pasir dengan `badge-status`, bukan tabel HTML polos |

Tanda halaman masih **terlalu polos**, perbaiki sebelum melapor selesai:
- Formulir langsung di atas latar krem tanpa wadah berlatar pasir atau putih bersudut.
- Hasil pencarian tanpa foto kost.
- Tombol dan kolom tanpa sudut membulat atau tanpa token `kk-field`.
- Tidak ada bayangan lembut pada kartu dan wadah.
- Judul besar tanpa elemen visual pendamping (gambar atau ilustrasi hero).

### 6.1 Beranda (Part 7)

```
[Navbar]
┌─────────────────────────────────────────────────────────┐
│ Temukan Kost            │                                │
│ Impianmu       (H1)     │      [gambar hero]             │
│ subteks 2–3 baris       │                                │
│ [Cari Kost]             │                                │
└──────────┬──────────────┴────────────────────────┬───────┘
           │ [Lokasi] [Kategori] [Harga]   [Cari]  │  <- search bar melayang
           └───────────────────────────────────────┘
Kost Pilihan (H2)      [kartu][kartu][kartu]   (maks 6, kost terverifikasi terbaru)
                       tautan "Lihat semua kost"
Mengapa KOSTKU (H2, latar sand)  [ubin][ubin][ubin]
(Ulasan terbaru: hanya jika ada data ulasan)
[Footer]
```

- Hero: kolom kiri 5/12 (judul, subteks, tombol), kolom kanan 7/12 (gambar). Ponsel: tumpuk, gambar di bawah teks.
- Tiga ubin "Mengapa KOSTKU" (teks tetap, bagian 9):
  1. Terverifikasi admin
  2. Survei dulu, baru sewa
  3. DP diperiksa admin

### 6.2 Hasil pencarian (Part 7)
- Atas: judul "Cari Kost", search bar versi ringkas (satu baris) dengan nilai terisi.
- Desktop: panel filter di kiri (3/12), grid kartu di kanan (9/12, 2 sampai 3 kolom).
- Panel filter: kategori, harga minimum dan maksimum, jarak maksimum (km), fasilitas (kotak centang), saklar "Hanya yang tersedia", tombol **Terapkan** dan tautan **Hapus filter**.
- Ponsel: filter masuk ke panel samping (offcanvas) yang dibuka tombol "Filter".
- Paginasi gaya Bootstrap, tombol aktif memakai warna `--kk-ink`.
- Tampilkan jumlah hasil: "12 kost ditemukan".

### 6.3 Detail kost (Part 7, dilengkapi Part 8 sampai 11)
```
[Navbar]
Beranda / Cari Kost / Nama Kost                         (breadcrumb)
┌───────────── galeri ─────────────┐ ┌── panel aksi ──┐
│ foto utama                       │ │ Rp 1.200.000   │
│ [thumb][thumb][thumb]            │ │ / bulan        │
└──────────────────────────────────┘ │ Tersedia 3     │
Nama Kost  [Putri]  ★ 4,5 (12)       │ [Pesan Kamar]  │
📍 Alamat lengkap · 1,2 km dari kampus│ [Ajukan Survei]│
Deskripsi                            └────────────────┘
Fasilitas (chip dengan ikon)
Ulasan (Part 11): rata-rata nilai + daftar
```
- Fasilitas ditampilkan sebagai chip (`kk-badge-netral` dengan ikon dari kolom `ikon`).
- Ulasan: avatar huruf awal (lingkaran `--kk-tan`), `nama_pengguna`, tanggal, bintang, komentar. Tanpa foto dan tanpa balasan.

### 6.4 Login dan Registrasi (Part 2, tampilan di Part 3)
- Latar `--kk-bg`, satu kartu putih di tengah (lebar maksimal 440px, sudut 1,5rem, bayangan `--kk-shadow`).
- Judul H2, kolom, tombol utama lebar penuh, tautan ke halaman satunya di bawah.
- Registrasi: pilihan peran berupa dua kartu radio "Mahasiswa" dan "Pemilik Kost". **Tidak ada pilihan admin.**
- Tidak ada kolom "ingat saya" dan tidak ada tautan lupa kata sandi.

### 6.5 Survei (Part 8)
- **Form:** kartu di tengah dengan ringkasan kost (foto kecil, nama, alamat) di atas, lalu kolom tanggal, jam, catatan, tombol **Ajukan Survei**.
- **Daftar "Survei Saya":** tabel atau kartu per baris berisi kost, tanggal, jam, `badge-status`.

### 6.6 Pemesanan (Part 9 dan 10)
- **Form pesan:** ringkasan kost, kolom tanggal mulai dan durasi (bulan), teks "Total dihitung otomatis saat pesanan dikirim", tombol **Pesan Kamar**. Ringkasan total boleh ditampilkan dengan JavaScript sederhana hanya sebagai pratinjau; hasil resmi tetap dihitung server.
- **"Pesanan Saya":** satu kartu per pesanan: kost, tanggal mulai, durasi, total, `badge-status`.
- **Status pemesanan:** garis langkah horizontal (vertikal di ponsel) berisi empat tahap: **Menunggu respon, Menunggu pembayaran, Menunggu validasi, Dibayar**. Tahap yang sudah lewat berwarna `--kk-ink`, tahap berjalan diberi tanda tebal, tahap belum tercapai redup. Status **ditolak** menampilkan badge bad dan tanpa langkah selanjutnya.
- Pada tahap **Menunggu pembayaran**, kartu menampilkan formulir unggah bukti DP dengan tombol **Unggah Bukti DP**.

### 6.7 Ulasan (Part 11)
- Kartu form: nilai bintang (radio), komentar, tombol **Kirim Ulasan**. Tampil hanya pada pesanan berstatus dibayar yang belum diulas.

---

## 7. Responsif

| Lebar | Aturan |
|---|---|
| < 576px | Satu kolom. Navbar lipat. Search bar bertumpuk. Tombol aksi lebar penuh. |
| 576 sampai 991px | Kartu kost 2 kolom. Filter di panel samping. |
| ≥ 992px | Kartu kost 3 kolom. Filter di kiri. Panel aksi detail menempel di kanan. |
| ≥ 1200px | Kontainer terkunci 1200px. |

Gunakan grid dan utilitas Bootstrap. Jangan menulis media query baru jika kelas Bootstrap sudah cukup.

---

## 8. Aksesibilitas

- Semua teks memenuhi kontras di bagian 3.2.
- Fokus keyboard selalu terlihat (`:focus-visible`, garis 3px).
- Area sentuh minimal 44 x 44px.
- Semua gambar punya `alt` bermakna (foto kost: nama kost). Gambar hias memakai `alt=""`.
- Setiap kolom formulir punya `<label>` yang terhubung. Pesan error terhubung lewat `aria-describedby`.
- Status tidak hanya dibedakan warna: selalu ada teks dan ikon.
- Gunakan elemen semantik: `header`, `nav`, `main`, `footer`, satu `h1` per halaman, urutan heading berurutan.
- Bahasa dokumen: `lang="id"`.

---

## 9. Teks Antarmuka (Bahasa Indonesia)

| Tempat | Teks |
|---|---|
| H1 hero | Temukan Kost Impianmu |
| Subteks hero | Cari kost terverifikasi di sekitar kampus, ajukan survei, dan pesan kamar dengan mudah. |
| Tombol hero | Cari Kost |
| Search bar | "Nama atau alamat kost" / Kategori / Rentang harga / Cari |
| Bagian kartu | Kost Pilihan, tautan "Lihat semua kost" |
| Bagian ubin | Mengapa KOSTKU |
| Ubin 1 | **Terverifikasi admin** — Setiap properti diperiksa admin sebelum tampil di pencarian. |
| Ubin 2 | **Survei dulu, baru sewa** — Ajukan jadwal kunjungan untuk melihat kost langsung. |
| Ubin 3 | **DP diperiksa admin** — Bukti pembayaran DP divalidasi admin dan statusnya bisa kamu pantau. |
| Kartu | Lihat Detail · Tersedia 3 kamar · Penuh · Rp 1.200.000 / bulan |
| Detail | Pesan Kamar · Ajukan Survei · Kamar penuh · Fasilitas · Ulasan |
| Kosong | Belum ada kost yang cocok / Coba ubah kata kunci atau filter. / Hapus filter |
| Navbar | Beranda · Cari Kost · Masuk · Daftar · Survei Saya · Pesanan Saya · Keluar |
| Footer | Proyek UAS Kelompok 1 |

Format harga: `number_format($harga, 0, ',', '.')` dengan awalan "Rp". Format tanggal: `d M Y` berbahasa Indonesia (misalnya 12 Des 2026). Nada bahasa: ramah, singkat, memakai "kamu".

---

## 10. Gambar dan Ikon

- **Foto kost:** dari `foto_kost`, ditampilkan lewat `asset('storage/...')`. Urutan: foto dengan `foto_utama = 1`, lalu foto pertama, lalu gambar pengganti.
- **Gambar pengganti:** berkas SVG sederhana `public/assets/img/placeholder-kost.svg` berlatar `--kk-sand` dengan ikon rumah `--kk-muted`. Dibuat sendiri oleh AI, bukan salinan aset Figma.
- **Gambar hero:** `public/assets/img/hero-kost.svg`, ilustrasi datar sederhana buatan sendiri (rumah atau bangunan kost) dengan palet token. Pengguna boleh menggantinya dengan foto sendiri nanti.
- **Ikon:** Bootstrap Icons dari berkas lokal di `public/assets`. Jika belum ada, tanyakan ke pengguna sebelum menambahkannya.
- Foto selalu `object-fit: cover`, `loading="lazy"` (kecuali foto di atas lipatan), dan rasio tetap agar tata letak tidak melompat.

---

## 11. Dasbor Admin dan Pemilik

- Memakai **AdminLTE apa adanya** (sidebar, kartu, tabel, form bawaan).
- Boleh dilakukan di `public/css/kostku.css`: menimpa warna utama (`--bs-primary` dan `--bs-primary-rgb`) agar tombol dan tautan utama mengikuti `--kk-ink`, memakai komponen `badge-status`, serta memakai font yang sama.
- Dilarang: mengubah struktur HTML AdminLTE, menulis ulang gaya sidebar atau tabel, atau menerapkan gaya publik (hero, kartu pasir) di dasbor.
- Foto kost di tabel dasbor berukuran kecil (sekitar 64px) dengan sudut 0,5rem.

---

## 12. Aturan Desain

### DO
- Pakai token, kelas Bootstrap, dan CSS dasar di bagian 4.
- Pakai komponen Blade `kartu-kost`, `badge-status`, `pesan-flash` di semua tempat yang relevan, jangan menulis ulang markup kartu.
- Jaga hierarki: satu H1, judul bagian H2, satu tombol utama per area.
- Beri ruang kosong yang lega. Kurangi elemen, bukan menambahkannya.
- Cek tampilan di lebar ponsel dan desktop setiap selesai part.
- Semua teks Bahasa Indonesia, semua gambar punya `alt`.

### DON'T
- **Jangan** menyalin aset desain: foto rumah, logo Dwello, ikon, atau ilustrasi dari Figma.
- **Jangan** menulis "Dwello", "Buy Home", atau teks Inggris dari desain.
- **Jangan** membuat halaman Service, Agents, Contact, About, Blog, atau halaman lain di luar use case.
- **Jangan** menambah warna, gradien, font, atau ukuran di luar token.
- **Jangan** memakai Tailwind, pustaka animasi, carousel otomatis, parallax, mode gelap, atau plugin JavaScript selain Bootstrap bundle.
- **Jangan** memuat font atau CSS dari CDN. Semua aset lokal.
- **Jangan** menulis gaya inline panjang atau CSS di luar `public/css/kostku.css`.
- **Jangan** mengubah berkas inti Bootstrap atau AdminLTE.
- **Jangan** memajang angka statistik karangan atau ulasan palsu. Data tampil hanya jika ada di database.
- **Jangan** mengandalkan warna saja untuk menyampaikan status.
- **Jangan** memakai skill atau gaya "minimalis" atau "anti-slop" sebagai alasan menghapus komponen yang ditetapkan dokumen ini (lihat bagian 0 butir 7).

---

## 13. Keputusan Terbuka Desain (AI wajib bertanya)

| No | Pertanyaan | Bawaan yang diusulkan |
|---|---|---|
| D1 | Font: pakai font sistem atau unduh Plus Jakarta Sans ke `public/assets/fonts`? | Font sistem (tanpa unduhan) |
| D2 | Gambar hero: ilustrasi SVG sederhana buatan AI atau foto dari pengguna? | Ilustrasi SVG sederhana |
| D3 | Logo: wordmark teks "KOSTKU" atau pengguna menyiapkan logo? | Wordmark teks tebal |
| D4 | Tampilkan baris statistik di beranda (dari data nyata)? | Tidak dipakai |

---

## 14. Checklist Visual Per Part

**Part 2 (login dan registrasi):** kartu tengah 440px, tanpa pilihan admin, error berbahasa Indonesia, fokus terlihat.

**Part 3 (layout dan komponen):** navbar sesuai 5.1, footer sesuai 5.10, `kartu-kost`, `badge-status`, `pesan-flash` tersedia, `kostku.css` berisi token, tampilan rapi di lebar ponsel, tidak ada aset Figma di proyek.

**Part 7 (pencarian dan detail):** hero + search bar melayang, kartu kost lengkap 6 data, filter bekerja dan tampil di ponsel, detail dengan galeri dan panel aksi, kondisi kosong, harga berformat Rupiah.

**Part 8 sampai 11:** formulir mengikuti 5.6, badge status sesuai tabel 5.5, garis langkah pemesanan sesuai 6.6, ulasan sesuai 5.7, semua teks sesuai bagian 9.

**Cara membandingkan:** buka `referensi/find-your-dream-home.png` di samping hasil. Yang dibandingkan: palet, sudut, hierarki judul, dan kelegaan. Tata letak tidak harus identik karena isinya berbeda (kost, bukan rumah dijual).
