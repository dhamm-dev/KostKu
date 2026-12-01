<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ulasan', function (Blueprint $table) {
            $table->increments('id_ulasan');
            $table->unsignedInteger('id_pemesanan')->unique();
            $table->unsignedInteger('id_pengguna');
            $table->unsignedInteger('id_kost');
            $table->tinyInteger('nilai');
            $table->text('komentar');
            $table->timestamp('dibuat_pada')->useCurrent();
            $table->foreign('id_pemesanan')->references('id_pemesanan')->on('pemesanan')->restrictOnUpdate()->restrictOnDelete();
            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->restrictOnUpdate()->restrictOnDelete();
            $table->foreign('id_kost')->references('id_kost')->on('kost')->restrictOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan');
    }
};
