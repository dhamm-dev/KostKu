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

        Pengguna::create(['nama_pengguna' => 'Admin Demo', 'email' => 'admin@example.test', 'password' => $password, 'nomor_telepon' => '080000000001', 'peran' => 'admin']);
        $pemilik1 = Pengguna::create(['nama_pengguna' => 'Pemilik Demo 1', 'email' => 'pemilik1@example.test', 'password' => $password, 'nomor_telepon' => '080000000002', 'peran' => 'pemilik']);
        $pemilik2 = Pengguna::create(['nama_pengguna' => 'Pemilik Demo 2', 'email' => 'pemilik2@example.test', 'password' => $password, 'nomor_telepon' => '080000000003', 'peran' => 'pemilik']);
        $mahasiswa1 = Pengguna::create(['nama_pengguna' => 'Mahasiswa Demo 1', 'email' => 'mahasiswa1@example.test', 'password' => $password, 'nomor_telepon' => '080000000004', 'peran' => 'mahasiswa']);
        $mahasiswa2 = Pengguna::create(['nama_pengguna' => 'Mahasiswa Demo 2', 'email' => 'mahasiswa2@example.test', 'password' => $password, 'nomor_telepon' => '080000000005', 'peran' => 'mahasiswa']);

        $daftarFasilitas = [];
        foreach ([
            ['nama_fasilitas' => 'AC', 'ikon' => 'bootstrap/icons/snow.svg'],
            ['nama_fasilitas' => 'Wi-Fi', 'ikon' => 'bootstrap/icons/wifi.svg'],
            ['nama_fasilitas' => 'Kamar mandi dalam', 'ikon' => 'lucide/icons/bath.svg'],
            ['nama_fasilitas' => 'Kasur', 'ikon' => 'lucide/icons/bed-double.svg'],
            ['nama_fasilitas' => 'Lemari', 'ikon' => 'bootstrap/icons/door-closed.svg'],
        ] as $item) {
            $fasilitas = Fasilitas::create($item);
            $daftarFasilitas[$item['nama_fasilitas']] = $fasilitas->id_fasilitas;
        }

        $kost1 = Kost::create(['id_pengguna' => $pemilik1->id_pengguna, 'nama_kost' => 'Kost Contoh 1', 'kategori' => 'putra', 'alamat' => 'Alamat contoh 1', 'jarak_km' => '1.20', 'harga_bulanan' => '900000.00', 'jumlah_kamar' => 10, 'kamar_tersedia' => 10, 'deskripsi' => 'Data contoh kost pertama.', 'status_kost' => 'terverifikasi']);
        $kost2 = Kost::create(['id_pengguna' => $pemilik1->id_pengguna, 'nama_kost' => 'Kost Contoh 2', 'kategori' => 'putri', 'alamat' => 'Alamat contoh 2', 'jarak_km' => '2.00', 'harga_bulanan' => '1100000.00', 'jumlah_kamar' => 8, 'kamar_tersedia' => 8, 'deskripsi' => 'Data contoh kost kedua.', 'status_kost' => 'terverifikasi']);
        $kost3 = Kost::create(['id_pengguna' => $pemilik1->id_pengguna, 'nama_kost' => 'Kost Contoh 3', 'kategori' => 'campur', 'alamat' => 'Alamat contoh 3', 'jarak_km' => '2.40', 'harga_bulanan' => '1050000.00', 'jumlah_kamar' => 6, 'kamar_tersedia' => 6, 'deskripsi' => 'Data contoh kost yang menunggu verifikasi.', 'status_kost' => 'menunggu']);
        $kost4 = Kost::create(['id_pengguna' => $pemilik2->id_pengguna, 'nama_kost' => 'Kost Contoh 4', 'kategori' => 'putri', 'alamat' => 'Alamat contoh 4', 'jarak_km' => '3.50', 'harga_bulanan' => '1200000.00', 'jumlah_kamar' => 5, 'kamar_tersedia' => 4, 'deskripsi' => 'Data contoh kost dengan satu pemesanan dibayar.', 'status_kost' => 'terverifikasi']);
        $kost5 = Kost::create(['id_pengguna' => $pemilik2->id_pengguna, 'nama_kost' => 'Kost Contoh 5', 'kategori' => 'campur', 'alamat' => 'Alamat contoh 5', 'jarak_km' => '4.00', 'harga_bulanan' => '800000.00', 'jumlah_kamar' => 4, 'kamar_tersedia' => 4, 'deskripsi' => 'Data contoh kost untuk alur pembayaran.', 'status_kost' => 'terverifikasi']);
        $kost6 = Kost::create(['id_pengguna' => $pemilik2->id_pengguna, 'nama_kost' => 'Kost Contoh 6', 'kategori' => 'putra', 'alamat' => 'Alamat contoh 6', 'jarak_km' => '5.00', 'harga_bulanan' => '700000.00', 'jumlah_kamar' => 3, 'kamar_tersedia' => 3, 'deskripsi' => 'Data contoh kost yang tidak aktif.', 'status_kost' => 'nonaktif']);

        $kost1->fasilitas()->attach([$daftarFasilitas['AC'], $daftarFasilitas['Wi-Fi'], $daftarFasilitas['Kasur']]);
        $kost2->fasilitas()->attach([$daftarFasilitas['Kamar mandi dalam'], $daftarFasilitas['Kasur'], $daftarFasilitas['Lemari']]);
        $kost3->fasilitas()->attach([$daftarFasilitas['AC'], $daftarFasilitas['Wi-Fi'], $daftarFasilitas['Lemari']]);
        $kost4->fasilitas()->attach([$daftarFasilitas['Wi-Fi'], $daftarFasilitas['Kamar mandi dalam'], $daftarFasilitas['Kasur']]);
        $kost5->fasilitas()->attach([$daftarFasilitas['AC'], $daftarFasilitas['Kasur'], $daftarFasilitas['Lemari']]);
        $kost6->fasilitas()->attach([$daftarFasilitas['Kamar mandi dalam'], $daftarFasilitas['Lemari']]);

        // Setiap kost demo diberi satu foto utama agar kartu dan halaman detail tidak kosong.
        $this->buatFotoDemo($kost1, 1, '#F3E6DC', '#DDC6BA');
        $this->buatFotoDemo($kost2, 2, '#E7EFF3', '#B9D0DA');
        $this->buatFotoDemo($kost3, 3, '#EFE9D8', '#D2C39C');
        $this->buatFotoDemo($kost4, 4, '#E8F0E4', '#BFD3B7');
        $this->buatFotoDemo($kost5, 5, '#F1E6EA', '#D8BCC7');
        $this->buatFotoDemo($kost6, 6, '#ECECEC', '#C6C6C6');

        $hariIni = now('Asia/Jakarta')->toDateString();
        $besok = now('Asia/Jakarta')->addDay()->toDateString();
        $lalu = now('Asia/Jakarta')->subDays(10)->toDateString();

        PengajuanSurvei::create([
            'id_pengguna' => $mahasiswa1->id_pengguna,
            'id_kost' => $kost1->id_kost,
            'tanggal_survei' => $besok,
            'jam_survei' => '10:00:00',
            'catatan' => 'Contoh pengajuan survei.',
            'status_pengajuan' => 'menunggu',
        ]);
        PengajuanSurvei::create([
            'id_pengguna' => $mahasiswa2->id_pengguna,
            'id_kost' => $kost4->id_kost,
            'tanggal_survei' => $besok,
            'jam_survei' => '14:00:00',
            'catatan' => null,
            'status_pengajuan' => 'disetujui',
        ]);

        Pemesanan::create([
            'id_pengguna' => $mahasiswa1->id_pengguna,
            'id_kost' => $kost1->id_kost,
            'tanggal_mulai' => $besok,
            'durasi_bulan' => 3,
            'total_biaya' => '2700000.00',
            'bukti_pembayaran' => null,
            'status_pemesanan' => 'menunggu_respon',
        ]);
        Pemesanan::create([
            'id_pengguna' => $mahasiswa1->id_pengguna,
            'id_kost' => $kost5->id_kost,
            'tanggal_mulai' => $besok,
            'durasi_bulan' => 1,
            'total_biaya' => '800000.00',
            'bukti_pembayaran' => null,
            'status_pemesanan' => 'menunggu_pembayaran',
        ]);
        $pemesananSelesai = Pemesanan::create([
            'id_pengguna' => $mahasiswa2->id_pengguna,
            'id_kost' => $kost4->id_kost,
            'tanggal_mulai' => $lalu,
            'durasi_bulan' => 2,
            'total_biaya' => '2400000.00',
            'bukti_pembayaran' => null,
            'status_pemesanan' => 'dibayar',
        ]);

        Ulasan::create([
            'id_pemesanan' => $pemesananSelesai->id_pemesanan,
            'id_pengguna' => $mahasiswa2->id_pengguna,
            'id_kost' => $kost4->id_kost,
            'nilai' => 5,
            'komentar' => 'Contoh ulasan untuk kost yang sudah dibayar.',
        ]);
    }

    private function buatFotoDemo(Kost $kost, int $nomor, string $latar, string $rumah): void
    {
        $isi = file_get_contents(public_path('assets/img/placeholder-kost.svg'));
        if ($isi === false) {
            throw new \RuntimeException('Ilustrasi foto demo tidak dapat dibaca.');
        }

        // Warna ilustrasi dibedakan agar daftar kost tidak terlihat seragam.
        $isi = str_replace(['#F3E6DC', '#DDC6BA'], [$latar, $rumah], $isi);
        $lokasi = 'foto-kost/demo-kost-'.$nomor.'.svg';
        if (! Storage::disk('public')->put($lokasi, $isi)) {
            throw new \RuntimeException('Foto demo kost '.$nomor.' tidak dapat disimpan.');
        }

        FotoKost::create([
            'id_kost' => $kost->id_kost,
            'lokasi_berkas' => $lokasi,
            'foto_utama' => 1,
        ]);
    }
}
