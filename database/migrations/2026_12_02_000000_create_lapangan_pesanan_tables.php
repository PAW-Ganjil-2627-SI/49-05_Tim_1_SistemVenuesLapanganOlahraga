<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Dibuat agar `php artisan migrate` di komputer baru juga membuat tabel modul lapangan.
    // Dilewati otomatis bila tabel sudah ada (mis. dibuat manual lewat phpMyAdmin).
    public function up(): void
    {
        if (! Schema::hasTable('lapangan')) {
            Schema::create('lapangan', function (Blueprint $table) {
                $table->id('id_lapangan');
                $table->string('nama_lapangan', 100);
                $table->string('jenis_rumput', 50)->nullable();
                $table->string('ukuran', 50)->nullable();
                $table->string('status_fisik', 50)->nullable();
            });
        }

        if (! Schema::hasTable('pesanan')) {
            Schema::create('pesanan', function (Blueprint $table) {
                $table->id('id_pesanan');
                $table->string('nama_penyewa', 100);
                $table->unsignedBigInteger('id_lapangan');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('lapangan');
    }
};
