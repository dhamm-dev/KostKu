<?php

namespace Tests\Feature;

use App\Models\Fasilitas;
use App\Models\Kost;
use App\Models\Pemesanan;
use App\Models\PengajuanSurvei;
use App\Models\Pengguna;
use App\Models\Ulasan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PerbaikanKostkuTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_mengisi_foto_deskripsi_dan_nomor_hp_yang_benar(): void
    {
        Storage::fake('public');
        $this->seed();

        $kost = Kost::with(['foto', 'pengguna'])->where('nama_kost', 'Kost Putra Melati')->first();
        $this->assertNotNull($kost);
        $this->assertGreaterThanOrEqual(2, $kost->foto->count());
        $this->assertStringContainsString('3x4 meter', $kost->deskripsi);
        $this->assertSame('081234567802', $kost->pengguna->nomor_telepon);

        $response = $this->get(route('kost.show', $kost->id_kost));
        $response->assertOk();
        $response->assertSee('081234567802');
        $response->assertSee('Budi Santoso');
    }

    public function test_navigasi_atas_footer_tanpa_uas_dan_panduan(): void
    {
        $beranda = $this->get('/');
        $beranda->assertOk();
        $beranda->assertDontSee('Proyek UAS Kelompok 1');
        $beranda->assertSee('Cara Menggunakan KOSTKU');
        $beranda->assertSee('href="'.route('kost.cari').'"', false);

        $cari = $this->get(route('kost.cari'));
        $cari->assertOk();
        $cari->assertSee('Filter Pencarian');
        $cari->assertSee('kk-panel-filter');

        $panduan = $this->get(route('panduan'));
        $panduan->assertOk();
        $panduan->assertSee('Cara Menggunakan Website KOSTKU');
        $panduan->assertSee('Untuk Mahasiswa');
        $panduan->assertSee('Untuk Pemilik Kost');
    }

    public function test_dropdown_profil_kanan_atas_dan_edit_profil_nama_asli_serta_nomor_hp(): void
    {
        $mahasiswa = Pengguna::create([
            'nama_pengguna' => 'Rina Kartika',
            'email' => 'rina@example.test',
            'password' => Hash::make('rahasia123'),
            'nomor_telepon' => '081234567890',
            'peran' => 'mahasiswa',
        ]);

        $home = $this->actingAs($mahasiswa)->get('/');
        $home->assertOk();
        $home->assertSee('id="menu-profil-pengguna"', false);
        $home->assertSee(route('profil.edit'));
        $home->assertSee(route('logout'));

        // Tolak nama bukan nama asli atau format nomor HP salah.
        $gagal = $this->actingAs($mahasiswa)->put(route('profil.update'), [
            'nama_pengguna' => '12345',
            'nomor_telepon' => 'abc',
        ]);
        $gagal->assertSessionHasErrors(['nama_pengguna', 'nomor_telepon']);

        // Berhasil ubah nama asli & nomor HP.
        $berhasil = $this->actingAs($mahasiswa)->put(route('profil.update'), [
            'nama_pengguna' => 'Rina Kartika Sari',
            'nomor_telepon' => '0812-9988-7766',
        ]);
        $berhasil->assertRedirect(route('profil.edit'));

        $mahasiswa->refresh();
        $this->assertSame('Rina Kartika Sari', $mahasiswa->nama_pengguna);
        $this->assertSame('081299887766', $mahasiswa->nomor_telepon);
    }

    public function test_mahasiswa_dapat_membatalkan_survei_dan_pemesanan(): void
    {
        $pemilik = Pengguna::create([
            'nama_pengguna' => 'Pemilik Kost',
            'email' => 'pemilik@example.test',
            'password' => Hash::make('rahasia123'),
            'nomor_telepon' => '081234567811',
            'peran' => 'pemilik',
        ]);
        $mahasiswa = Pengguna::create([
            'nama_pengguna' => 'Mahasiswa Uji',
            'email' => 'mhs@example.test',
            'password' => Hash::make('rahasia123'),
            'nomor_telepon' => '085612345678',
            'peran' => 'mahasiswa',
        ]);
        $kost = Kost::create([
            'id_pengguna' => $pemilik->id_pengguna,
            'nama_kost' => 'Kost Mawar',
            'kategori' => 'putri',
            'alamat' => 'Jl. Mawar No. 1',
            'jarak_km' => '1.000',
            'harga_bulanan' => '1000000.00',
            'jumlah_kamar' => 5,
            'kamar_tersedia' => 5,
            'deskripsi' => 'Kost bersih dan nyaman.',
            'status_kost' => 'terverifikasi',
        ]);

        $survei = PengajuanSurvei::create([
            'id_pengguna' => $mahasiswa->id_pengguna,
            'id_kost' => $kost->id_kost,
            'tanggal_survei' => now('Asia/Jakarta')->addDay()->toDateString(),
            'jam_survei' => '10:00:00',
            'catatan' => 'Cek kamar',
            'status_pengajuan' => 'disetujui',
        ]);

        $resSurvei = $this->actingAs($mahasiswa)->post(route('mahasiswa.survei.batalkan', $survei->id_survei));
        $resSurvei->assertRedirect(route('mahasiswa.survei.index'));
        $this->assertSame('dibatalkan', $survei->fresh()->status_pengajuan);

        $pemesanan = Pemesanan::create([
            'id_pengguna' => $mahasiswa->id_pengguna,
            'id_kost' => $kost->id_kost,
            'tanggal_mulai' => now('Asia/Jakarta')->addDay()->toDateString(),
            'durasi_bulan' => 2,
            'total_biaya' => '2000000.00',
            'status_pemesanan' => 'menunggu_pembayaran',
        ]);

        $resPesan = $this->actingAs($mahasiswa)->post(route('mahasiswa.pemesanan.batalkan', $pemesanan->id_pemesanan));
        $resPesan->assertRedirect(route('mahasiswa.pemesanan.index'));
        $this->assertSame('dibatalkan', $pemesanan->fresh()->status_pemesanan);
    }

    public function test_pembayaran_via_bank_atau_emoney_dan_ulasan_berfungsi(): void
    {
        Storage::fake('local');

        $pemilik = Pengguna::create([
            'nama_pengguna' => 'Pemilik Kost',
            'email' => 'pemilik2@example.test',
            'password' => Hash::make('rahasia123'),
            'nomor_telepon' => '081234567812',
            'peran' => 'pemilik',
        ]);
        $mahasiswa = Pengguna::create([
            'nama_pengguna' => 'Mahasiswa Bayar',
            'email' => 'mhs2@example.test',
            'password' => Hash::make('rahasia123'),
            'nomor_telepon' => '085612345679',
            'peran' => 'mahasiswa',
        ]);
        $kost = Kost::create([
            'id_pengguna' => $pemilik->id_pengguna,
            'nama_kost' => 'Kost Kenanga',
            'kategori' => 'campur',
            'alamat' => 'Jl. Kenanga No. 2',
            'jarak_km' => '1.200',
            'harga_bulanan' => '1200000.00',
            'jumlah_kamar' => 4,
            'kamar_tersedia' => 4,
            'deskripsi' => 'Kost lengkap dekat kampus.',
            'status_kost' => 'terverifikasi',
        ]);
        $pemesanan = Pemesanan::create([
            'id_pengguna' => $mahasiswa->id_pengguna,
            'id_kost' => $kost->id_kost,
            'tanggal_mulai' => now('Asia/Jakarta')->addDay()->toDateString(),
            'durasi_bulan' => 1,
            'total_biaya' => '1200000.00',
            'status_pemesanan' => 'menunggu_pembayaran',
        ]);

        $halamanBayar = $this->actingAs($mahasiswa)->get(route('mahasiswa.pemesanan.show', $pemesanan->id_pemesanan));
        $halamanBayar->assertOk();
        $halamanBayar->assertSee('Transfer Bank BCA');
        $halamanBayar->assertSee('GoPay');
        $halamanBayar->assertSee('DANA');

        $resBayar = $this->actingAs($mahasiswa)->post(route('mahasiswa.pemesanan.bukti', $pemesanan->id_pemesanan), [
            'metode_pembayaran' => 'GoPay',
            'bukti_pembayaran' => UploadedFile::fake()->create('bukti.pdf', 120, 'application/pdf'),
            'bukti_sebelumnya' => '',
        ]);
        $resBayar->assertRedirect(route('mahasiswa.pemesanan.show', $pemesanan->id_pemesanan));

        $pemesanan->refresh();
        $this->assertSame('GoPay', $pemesanan->metode_pembayaran);
        $this->assertSame('menunggu_validasi', $pemesanan->status_pemesanan);

        // Simulasikan admin telah memvalidasi pembayaran -> status dibayar.
        $pemesanan->update(['status_pemesanan' => 'dibayar']);

        // Tombol Tulis Ulasan muncul di halaman detail kost.
        $detailKost = $this->actingAs($mahasiswa)->get(route('kost.show', $kost->id_kost));
        $detailKost->assertOk();
        $detailKost->assertSee(route('mahasiswa.ulasan.create', $pemesanan->id_pemesanan));

        // Kirim ulasan berhasil.
        $resUlasan = $this->actingAs($mahasiswa)->post(route('mahasiswa.ulasan.store', $pemesanan->id_pemesanan), [
            'nilai' => 5,
            'komentar' => 'Sangat nyaman dan bersih!',
        ]);
        $resUlasan->assertRedirect(route('mahasiswa.pemesanan.show', $pemesanan->id_pemesanan));
        $this->assertSame(1, Ulasan::where('id_pemesanan', $pemesanan->id_pemesanan)->count());
    }

    public function test_dasbor_admin_dan_pemilik_menampilkan_ringkasan_data(): void
    {
        $admin = Pengguna::create([
            'nama_pengguna' => 'Admin Utama',
            'email' => 'admin@example.test',
            'password' => Hash::make('rahasia123'),
            'nomor_telepon' => '081234567801',
            'peran' => 'admin',
        ]);
        $pemilik = Pengguna::create([
            'nama_pengguna' => 'Pemilik Utama',
            'email' => 'pemilik3@example.test',
            'password' => Hash::make('rahasia123'),
            'nomor_telepon' => '081234567802',
            'peran' => 'pemilik',
        ]);
        Fasilitas::create(['nama_fasilitas' => 'Wi-Fi', 'ikon' => 'bootstrap/icons/wifi.svg']);
        Kost::create([
            'id_pengguna' => $pemilik->id_pengguna,
            'nama_kost' => 'Kost Menunggu Verif',
            'kategori' => 'putra',
            'alamat' => 'Jl. Kampus No. 10',
            'jarak_km' => '0.500',
            'harga_bulanan' => '900000.00',
            'jumlah_kamar' => 6,
            'kamar_tersedia' => 6,
            'deskripsi' => 'Kost baru menunggu verifikasi.',
            'status_kost' => 'menunggu',
        ]);

        $resAdmin = $this->actingAs($admin)->get('/admin');
        $resAdmin->assertOk();
        $resAdmin->assertSee('Antrean Verifikasi Kost');
        $resAdmin->assertSee('Kost Menunggu Verif');
        $resAdmin->assertSee('081234567802');

        $resPemilik = $this->actingAs($pemilik)->get('/pemilik');
        $resPemilik->assertOk();
        $resPemilik->assertSee('Properti Kost Saya');
        $resPemilik->assertSee('Kost Menunggu Verif');
        $resPemilik->assertSee('Kamar Tersedia');
    }
}
