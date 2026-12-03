<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add the student record date (dd/mm/yyyy) so it can be shown and exported.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table): void {
            $table->date('tanggal')->nullable()->after('nomor_hp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table): void {
            $table->dropColumn('tanggal');
        });
    }
};
