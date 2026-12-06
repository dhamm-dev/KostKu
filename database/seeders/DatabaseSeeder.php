<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use App\Models\FotoKost;
use App\Models\Kost;
use App\Models\Pemesanan;
use App\Models\PengajuanSurvei;
use App\Models\Pengguna;
use App\Models\Ulasan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Kata sandi contoh hanya untuk lingkungan pengembangan lokal.
        $password = Hash::make('kostku-demo-123');

        Pengguna::create([
            'nama_pengguna' => 'Admin KOSTKU',
            'email' => 'admin@example.test',
            'password' => $password,
            'nomor_telepon' => '081234567801',
            'peran' => 'admin',
        ]);
        $pemilik1 = Pengguna::create([
            'nama_pengguna' => 'Budi Santoso',
            'email' => 'pemilik1@example.test',
            'password' => $password,
            'nomor_telepon' => '081234567802',
            'peran' => 'pemilik',
        ]);
        $pemilik2 = Pengguna::create([
            'nama_pengguna' => 'Siti Rahmawati',
            'email' => 'pemilik2@example.test',
            'password' => $password,
            'nomor_telepon' => '081345678903',
            'peran' => 'pemilik',
        ]);
        $mahasiswa1 = Pengguna::create([
            'nama_pengguna' => 'Andi Pratama',
            'email' => 'mahasiswa1@example.test',
            'password' => $password,
            'nomor_telepon' => '085678901204',
            'peran' => 'mahasiswa',
        ]);
        $mahasiswa2 = Pengguna::create([
            'nama_pengguna' => 'Dewi Lestari',
            'email' => 'mahasiswa2@example.test',
            'password' => $password,
            'nomor_telepon' => '085789012305',
            'peran' => 'mahasiswa',
        ]);

        $daftarFasilitas = [];
        foreach ([
            ['nama_fasilitas' => 'AC', 'ikon' => 'bootstrap/icons/snow.svg'],
            ['nama_fasilitas' => 'Wi-Fi', 'ikon' => 'bootstrap/icons/wifi.svg'],
            ['nama_fasilitas' => 'Kamar mandi dalam', 'ikon' => 'lucide/icons/bath.svg'],
            ['nama_fasilitas' => 'Kasur', 'ikon' => 'lucide/icons/bed-double.svg'],
            ['nama_fasilitas' => 'Lemari', 'ikon' => 'bootstrap/icons/door-closed.svg'],
            ['nama_fasilitas' => 'Kulkas Bersama', 'ikon' => 'lucide/icons/refrigerator.svg'],
        ] as $item) {
            $fasilitas = Fasilitas::create($item);
            $daftarFasilitas[$item['nama_fasilitas']] = $fasilitas->id_fasilitas;
        }

        $kost1 = Kost::create([
            'id_pengguna' => $pemilik1->id_pengguna,
            'nama_kost' => 'Kost Putra Melati',
            'kategori' => 'putra',
            'alamat' => 'Jl. Melati Raya No. 14, Dekat Gerbang Utara Kampus',
            'jarak_km' => '0.85',
            'harga_bulanan' => '950000.00',
            'jumlah_kamar' => 10,
            'kamar_tersedia' => 6,
            'deskripsi' => "Kost putra bersih dan tenang dengan bangunan satu lantai yang terawat serta area parkir motor beratap.\n\nSetiap kamar berukuran 3x4 meter, dilengkapi kasur springbed, meja belajar, lemari pakaian, akses Wi-Fi kencang 24 jam, dan sirkulasi udara yang baik. Lingkungan aman dengan CCTV di area depan dan dekat warung makan serta minimarket.",
            'status_kost' => 'terverifikasi',
        ]);
        $kost2 = Kost::create([
            'id_pengguna' => $pemilik1->id_pengguna,
            'nama_kost' => 'Kost Putri Anggrek',
            'kategori' => 'putri',
            'alamat' => 'Jl. Anggrek No. 8, Pogung Baru, Sleman',
            'jarak_km' => '1.20',
            'harga_bulanan' => '1250000.00',
            'jumlah_kamar' => 8,
            'kamar_tersedia' => 4,
            'deskripsi' => "Hunian khusus mahasiswi yang nyaman, rapi, dan terang dengan pencahayaan alami di setiap kamar.\n\nFasilitas sudah termasuk AC, kamar mandi dalam dengan shower, kasur, lemari kayu dua pintu, dan dapur bersama di lantai dasar. Akses gerbang menggunakan kunci masing-masing penghuni dengan jam bertamu hingga pukul 21.00 WIB.",
            'status_kost' => 'terverifikasi',
        ]);
        $kost3 = Kost::create([
            'id_pengguna' => $pemilik1->id_pengguna,
            'nama_kost' => 'Kost Harmoni Residence',
            'kategori' => 'campur',
            'alamat' => 'Jl. Kaliurang KM 5, Gg. Harmoni No. 22',
            'jarak_km' => '2.10',
            'harga_bulanan' => '1350000.00',
            'jumlah_kamar' => 12,
            'kamar_tersedia' => 12,
            'deskripsi' => "Kost dua lantai berdesain modern minimalis dengan area balkon santai, dapur bersama, dan ruang komunal untuk belajar.\n\nCocok untuk mahasiswa yang membutuhkan suasana tenang dengan jaringan Wi-Fi stabil dan akses mudah ke halte bus serta pusat kuliner.",
            'status_kost' => 'menunggu',
        ]);
        $kost4 = Kost::create([
            'id_pengguna' => $pemilik2->id_pengguna,
            'nama_kost' => 'Kost Putri Cendana',
            'kategori' => 'putri',
            'alamat' => 'Jl. Cendana No. 5, Karanggayam',
            'jarak_km' => '1.50',
            'harga_bulanan' => '1150000.00',
            'jumlah_kamar' => 6,
            'kamar_tersedia' => 3,
            'deskripsi' => "Kost putri berkonsep homey dan asri dengan taman kecil di teras depan serta area jemuran tertutup.\n\nSetiap kamar memiliki kamar mandi dalam, kasur, lemari, meja belajar, dan Wi-Fi cepat. Lokasi strategis, hanya 5 menit berkendara menuju area fakultas dan perpustakaan pusat.",
            'status_kost' => 'terverifikasi',
        ]);
        $kost5 = Kost::create([
            'id_pengguna' => $pemilik2->id_pengguna,
            'nama_kost' => 'Kost Nusantara Executive',
            'kategori' => 'campur',
            'alamat' => 'Jl. Nusantara No. 19, Sekitar Kampus Timur',
            'jarak_km' => '1.80',
            'harga_bulanan' => '1450000.00',
            'jumlah_kamar' => 8,
            'kamar_tersedia' => 5,
            'deskripsi' => "Kost eksklusif dengan fasilitas lengkap termasuk AC, kamar mandi dalam, kulkas bersama, dapur bersih, dan area ruang makan.\n\nKebersihan area bersama dijaga rutin setiap minggu. Tersedia parkir motor dan mobil terbatas serta keamanan 24 jam.",
            'status_kost' => 'terverifikasi',
        ]);
        $kost6 = Kost::create([
            'id_pengguna' => $pemilik2->id_pengguna,
            'nama_kost' => 'Kost Putra Sejahtera',
            'kategori' => 'putra',
            'alamat' => 'Jl. Sejahtera Gg. Kenanga No. 3',
            'jarak_km' => '2.60',
            'harga_bulanan' => '750000.00',
            'jumlah_kamar' => 5,
            'kamar_tersedia' => 2,
            'deskripsi' => "Kost putra ekonomis dan bersahabat untuk mahasiswa, dengan kamar yang bersih, lemari pakaian, kasur busa tebal, dan kamar mandi dalam.\n\nSaat ini sedang dilakukan peremajaan cat dinding sehingga sementara dinonaktifkan dari penerimaan penghuni baru.",
            'status_kost' => 'nonaktif',
        ]);

        $kost1->fasilitas()->attach([$daftarFasilitas['Wi-Fi'], $daftarFasilitas['Kasur'], $daftarFasilitas['Lemari']]);
        $kost2->fasilitas()->attach([$daftarFasilitas['AC'], $daftarFasilitas['Wi-Fi'], $daftarFasilitas['Kamar mandi dalam'], $daftarFasilitas['Kasur'], $daftarFasilitas['Lemari']]);
        $kost3->fasilitas()->attach([$daftarFasilitas['AC'], $daftarFasilitas['Wi-Fi'], $daftarFasilitas['Lemari'], $daftarFasilitas['Kulkas Bersama']]);
        $kost4->fasilitas()->attach([$daftarFasilitas['Wi-Fi'], $daftarFasilitas['Kamar mandi dalam'], $daftarFasilitas['Kasur'], $daftarFasilitas['Lemari']]);
        $kost5->fasilitas()->attach([$daftarFasilitas['AC'], $daftarFasilitas['Wi-Fi'], $daftarFasilitas['Kamar mandi dalam'], $daftarFasilitas['Kasur'], $daftarFasilitas['Kulkas Bersama']]);
        $kost6->fasilitas()->attach([$daftarFasilitas['Kamar mandi dalam'], $daftarFasilitas['Kasur'], $daftarFasilitas['Lemari']]);

        // Salin foto nyata & ilustrasi interior/fasad kost ke storage publik.
        $this->salinFotoDemo($kost1, 'demo/kost-melati.jpg', 'kost-melati-1.jpg', true);
        $this->salinFotoDemo($kost1, 'demo/kamar-sejahtera.svg', 'kost-melati-2.svg', false);

        $this->salinFotoDemo($kost2, 'demo/kamar-anggrek.svg', 'kost-anggrek-1.svg', true);
        $this->salinFotoDemo($kost2, 'demo/fasad-harmoni.svg', 'kost-anggrek-2.svg', false);

        $this->salinFotoDemo($kost3, 'demo/fasad-harmoni.svg', 'kost-harmoni-1.svg', true);
        $this->salinFotoDemo($kost3, 'demo/ruang-nusantara.svg', 'kost-harmoni-2.svg', false);

        $this->salinFotoDemo($kost4, 'demo/kamar-cendana.svg', 'kost-cendana-1.svg', true);
        $this->salinFotoDemo($kost4, 'demo/kost-melati.jpg', 'kost-cendana-2.jpg', false);

        $this->salinFotoDemo($kost5, 'demo/ruang-nusantara.svg', 'kost-nusantara-1.svg', true);
        $this->salinFotoDemo($kost5, 'demo/kamar-anggrek.svg', 'kost-nusantara-2.svg', false);

        $this->salinFotoDemo($kost6, 'demo/kamar-sejahtera.svg', 'kost-sejahtera-1.svg', true);

        $besok = now('Asia/Jakarta')->addDay()->toDateString();
        $lalu = now('Asia/Jakarta')->subDays(10)->toDateString();

        PengajuanSurvei::create([
            'id_pengguna' => $mahasiswa1->id_pengguna,
            'id_kost' => $kost1->id_kost,
            'tanggal_survei' => $besok,
            'jam_survei' => '10:00:00',
            'catatan' => 'Ingin melihat kamar lantai 1 yang menghadap taman.',
            'status_pengajuan' => 'menunggu',
        ]);
        PengajuanSurvei::create([
            'id_pengguna' => $mahasiswa2->id_pengguna,
            'id_kost' => $kost4->id_kost,
            'tanggal_survei' => $besok,
            'jam_survei' => '14:00:00',
            'catatan' => 'Mohon info lokasi parkir motornya.',
            'status_pengajuan' => 'disetujui',
        ]);

        Pemesanan::create([
            'id_pengguna' => $mahasiswa1->id_pengguna,
            'id_kost' => $kost1->id_kost,
            'tanggal_mulai' => $besok,
            'durasi_bulan' => 3,
            'total_biaya' => '2850000.00',
            'bukti_pembayaran' => null,
            'status_pemesanan' => 'menunggu_respon',
        ]);
        Pemesanan::create([
            'id_pengguna' => $mahasiswa1->id_pengguna,
            'id_kost' => $kost5->id_kost,
            'tanggal_mulai' => $besok,
            'durasi_bulan' => 1,
            'total_biaya' => '1450000.00',
            'bukti_pembayaran' => null,
            'status_pemesanan' => 'menunggu_pembayaran',
        ]);
        Pemesanan::create([
            'id_pengguna' => $mahasiswa1->id_pengguna,
            'id_kost' => $kost2->id_kost,
            'tanggal_mulai' => $lalu,
            'durasi_bulan' => 1,
            'total_biaya' => '1250000.00',
            'metode_pembayaran' => 'Transfer Bank BCA',
            'bukti_pembayaran' => null,
            'status_pemesanan' => 'dibayar',
        ]);
        $pemesananSelesai = Pemesanan::create([
            'id_pengguna' => $mahasiswa2->id_pengguna,
            'id_kost' => $kost4->id_kost,
            'tanggal_mulai' => $lalu,
            'durasi_bulan' => 2,
            'total_biaya' => '2300000.00',
            'metode_pembayaran' => 'GoPay',
            'bukti_pembayaran' => null,
            'status_pemesanan' => 'dibayar',
        ]);

        Ulasan::create([
            'id_pemesanan' => $pemesananSelesai->id_pemesanan,
            'id_pengguna' => $mahasiswa2->id_pengguna,
            'id_kost' => $kost4->id_kost,
            'nilai' => 5,
            'komentar' => 'Kamarnya bersih, tenang untuk belajar, dan ibu kost sangat ramah serta responsif.',
        ]);
    }

    private function salinFotoDemo(Kost $kost, string $sumberAsset, string $namaTarget, bool $utama): void
    {
        $pathSumber = public_path('assets/img/'.$sumberAsset);
        $isi = @file_get_contents($pathSumber);
        if ($isi === false) {
            throw new \RuntimeException('Berkas foto demo tidak ditemukan: '.$pathSumber);
        }

        $lokasi = 'foto-kost/'.$namaTarget;
        if (! Storage::disk('public')->put($lokasi, $isi)) {
            throw new \RuntimeException('Foto demo '.$namaTarget.' tidak dapat disimpan.');
        }

        FotoKost::create([
            'id_kost' => $kost->id_kost,
            'lokasi_berkas' => $lokasi,
            'foto_utama' => $utama ? 1 : 0,
        ]);
    }
}
