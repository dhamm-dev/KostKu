<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kost_fasilitas', function (Blueprint $table) {
            $table->unsignedInteger('id_kost');
            $table->unsignedInteger('id_fasilitas');
            $table->primary(['id_kost', 'id_fasilitas']);
            $table->foreign('id_kost')->references('id_kost')->on('kost')->restrictOnUpdate()->restrictOnDelete();
            $table->foreign('id_fasilitas')->references('id_fasilitas')->on('fasilitas')->restrictOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kost_fasilitas');
    }
};
