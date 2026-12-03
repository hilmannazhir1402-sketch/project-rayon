<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Track whether a student attended the piket duty for a schedule row.
     * A null value means the attendance has not been marked yet.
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
