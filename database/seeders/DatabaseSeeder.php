<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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
        Pengguna::create([
            'nama_pengguna' => 'Budi Santoso',
            'email' => 'pemilik1@example.test',
            'password' => $password,
            'nomor_telepon' => '081234567802',
            'peran' => 'pemilik',
        ]);
        Pengguna::create([
            'nama_pengguna' => 'Siti Rahmawati',
            'email' => 'pemilik2@example.test',
            'password' => $password,
            'nomor_telepon' => '081345678903',
            'peran' => 'pemilik',
        ]);
        Pengguna::create([
            'nama_pengguna' => 'Andi Pratama',
            'email' => 'mahasiswa1@example.test',
            'password' => $password,
            'nomor_telepon' => '085678901204',
            'peran' => 'mahasiswa',
        ]);
        Pengguna::create([
            'nama_pengguna' => 'Dewi Lestari',
            'email' => 'mahasiswa2@example.test',
            'password' => $password,
            'nomor_telepon' => '085789012305',
            'peran' => 'mahasiswa',
        ]);

        foreach ([
            ['nama_fasilitas' => 'AC', 'ikon' => 'bootstrap/icons/snow.svg'],
            ['nama_fasilitas' => 'Wi-Fi', 'ikon' => 'bootstrap/icons/wifi.svg'],
            ['nama_fasilitas' => 'Kamar mandi dalam', 'ikon' => 'lucide/icons/bath.svg'],
            ['nama_fasilitas' => 'Kasur', 'ikon' => 'lucide/icons/bed-double.svg'],
            ['nama_fasilitas' => 'Lemari', 'ikon' => 'bootstrap/icons/door-closed.svg'],
            ['nama_fasilitas' => 'Kulkas Bersama', 'ikon' => 'lucide/icons/refrigerator.svg'],
        ] as $item) {
            Fasilitas::create($item);
        }
    }
}
