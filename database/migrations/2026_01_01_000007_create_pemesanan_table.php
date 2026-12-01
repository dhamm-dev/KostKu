<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->increments('id_pemesanan');
            $table->unsignedInteger('id_pengguna');
            $table->unsignedInteger('id_kost');
            $table->date('tanggal_mulai');
            $table->tinyInteger('durasi_bulan');
            $table->decimal('total_biaya', 12, 2);
            $table->string('bukti_pembayaran', 255)->nullable();
            $table->string('status_pemesanan', 20);
            $table->timestamp('dibuat_pada')->useCurrent();
            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->restrictOnUpdate()->restrictOnDelete();
            $table->foreign('id_kost')->references('id_kost')->on('kost')->restrictOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
