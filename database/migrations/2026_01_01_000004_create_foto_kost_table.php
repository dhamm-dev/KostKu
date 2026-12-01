<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('foto_kost', function (Blueprint $table) {
            $table->increments('id_foto');
            $table->unsignedInteger('id_kost');
            $table->string('lokasi_berkas', 255);
            $table->tinyInteger('foto_utama');
            $table->foreign('id_kost')->references('id_kost')->on('kost')->restrictOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_kost');
    }
};
