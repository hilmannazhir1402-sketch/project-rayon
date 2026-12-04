<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Tambahkan batasan unik untuk data identitas dan akun siswa. */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->unique('nis');
            $table->unique('user_id');
        });
    }

    /** Hapus batasan unik dari tabel siswa. */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique(['nis']);
            $table->dropUnique(['user_id']);
        });
    }
};
