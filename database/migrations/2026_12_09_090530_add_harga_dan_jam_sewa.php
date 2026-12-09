<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Harga sewa per jam pada tabel lapangan
        Schema::table('lapangan', function (Blueprint $table) {
            $table->unsignedInteger('harga_per_jam')->default(0);
        });

        // Tanggal dan jam sewa pada tabel pesanan
        Schema::table('pesanan', function (Blueprint $table) {
            $table->date('tanggal_sewa')->nullable();
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropColumn(['tanggal_sewa', 'jam_mulai', 'jam_selesai']);
        });

        Schema::table('lapangan', function (Blueprint $table) {
            $table->dropColumn('harga_per_jam');
        });
    }
};