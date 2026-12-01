<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kost', function (Blueprint $table) {
            $table->increments('id_kost');
            $table->unsignedInteger('id_pengguna');
            $table->string('nama_kost', 100);
            $table->string('kategori', 20);
            $table->text('alamat');
            $table->decimal('jarak_km', 4, 2);
            $table->decimal('harga_bulanan', 12, 2);
            $table->integer('jumlah_kamar');
            $table->integer('kamar_tersedia');
            $table->text('deskripsi');
            $table->string('status_kost', 20);
            $table->timestamp('dibuat_pada')->useCurrent();
            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->restrictOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kost');
    }
};
