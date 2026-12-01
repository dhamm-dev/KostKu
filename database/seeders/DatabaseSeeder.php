<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use App\Models\Kost;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Kata sandi contoh hanya untuk lingkungan pengembangan lokal.
        $password = Hash::make('kostku-demo-123');

        Pengguna::create(['nama_pengguna' => 'Admin Demo', 'email' => 'admin@example.test', 'password' => $password, 'nomor_telepon' => '080000000001', 'peran' => 'admin']);
        $pemilik1 = Pengguna::create(['nama_pengguna' => 'Pemilik Demo 1', 'email' => 'pemilik1@example.test', 'password' => $password, 'nomor_telepon' => '080000000002', 'peran' => 'pemilik']);
        $pemilik2 = Pengguna::create(['nama_pengguna' => 'Pemilik Demo 2', 'email' => 'pemilik2@example.test', 'password' => $password, 'nomor_telepon' => '080000000003', 'peran' => 'pemilik']);
        Pengguna::create(['nama_pengguna' => 'Mahasiswa Demo 1', 'email' => 'mahasiswa1@example.test', 'password' => $password, 'nomor_telepon' => '080000000004', 'peran' => 'mahasiswa']);
        Pengguna::create(['nama_pengguna' => 'Mahasiswa Demo 2', 'email' => 'mahasiswa2@example.test', 'password' => $password, 'nomor_telepon' => '080000000005', 'peran' => 'mahasiswa']);

        foreach (['AC', 'Wi-Fi', 'Kamar mandi dalam', 'Kasur', 'Lemari'] as $nama) {
            Fasilitas::create(['nama_fasilitas' => $nama]);
        }

        $kost1 = Kost::create(['id_pengguna' => $pemilik1->id_pengguna, 'nama_kost' => 'Kost Contoh 1', 'kategori' => 'putra', 'alamat' => 'Alamat contoh 1', 'jarak_km' => '1.20', 'harga_bulanan' => '900000.00', 'jumlah_kamar' => 10, 'kamar_tersedia' => 10, 'deskripsi' => 'Data contoh kost pertama.', 'status_kost' => 'terverifikasi']);
        $kost2 = Kost::create(['id_pengguna' => $pemilik1->id_pengguna, 'nama_kost' => 'Kost Contoh 2', 'kategori' => 'putri', 'alamat' => 'Alamat contoh 2', 'jarak_km' => '2.00', 'harga_bulanan' => '1100000.00', 'jumlah_kamar' => 8, 'kamar_tersedia' => 8, 'deskripsi' => 'Data contoh kost kedua.', 'status_kost' => 'menunggu']);
        $kost3 = Kost::create(['id_pengguna' => $pemilik2->id_pengguna, 'nama_kost' => 'Kost Contoh 3', 'kategori' => 'campur', 'alamat' => 'Alamat contoh 3', 'jarak_km' => '3.50', 'harga_bulanan' => '1200000.00', 'jumlah_kamar' => 6, 'kamar_tersedia' => 6, 'deskripsi' => 'Data contoh kost ketiga.', 'status_kost' => 'terverifikasi']);

        $kost1->fasilitas()->attach([1, 2, 4]);
        $kost2->fasilitas()->attach([3, 4, 5]);
        $kost3->fasilitas()->attach([2, 4, 5]);
    }
}
