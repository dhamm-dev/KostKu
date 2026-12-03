<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Part 5 hanya mengubah tipe kolom, bukan nilai jarak yang sudah ada.
        Schema::table('kost', function (Blueprint $table) {
            $table->decimal('jarak_km', 6, 3)->change();
        });
    }

    public function down(): void
    {
        // Tolak rollback jika format lama akan membulatkan atau menolak jarak.
        if (DB::table('kost')->where('jarak_km', '>', 99.99)->orWhere('jarak_km', '<', -99.99)->orWhereRaw('jarak_km <> ROUND(jarak_km, 2)')->exists()) {
            throw new RuntimeException('Rollback ditolak karena ada jarak yang tidak dapat disimpan tanpa kehilangan ketelitian.');
        }

        Schema::table('kost', function (Blueprint $table) {
            $table->decimal('jarak_km', 4, 2)->change();
        });
    }
};
