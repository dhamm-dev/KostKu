<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengajuan_survei', function (Blueprint $table) {
            $table->increments('id_survei');
            $table->unsignedInteger('id_pengguna');
            $table->unsignedInteger('id_kost');
            $table->date('tanggal_survei');
            $table->time('jam_survei');
            $table->text('catatan')->nullable();
            $table->string('status_pengajuan', 20);
            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->restrictOnUpdate()->restrictOnDelete();
            $table->foreign('id_kost')->references('id_kost')->on('kost')->restrictOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_survei');
    }
};
