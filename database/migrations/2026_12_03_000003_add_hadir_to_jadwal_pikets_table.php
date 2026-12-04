<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Catat apakah siswa hadir pada jadwal piket.
     * Nilai null berarti kehadiran belum ditandai.
     */
    public function up(): void
    {
        Schema::table('jadwal_pikets', function (Blueprint $table): void {
            $table->boolean('hadir')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal_pikets', function (Blueprint $table): void {
            $table->dropColumn('hadir');
        });
    }
};
