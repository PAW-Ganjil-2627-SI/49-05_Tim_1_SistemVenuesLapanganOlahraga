<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Modul pelanggan. Dilewati bila tabel sudah ada (mis. dibuat manual lewat phpMyAdmin).
    public function up(): void
    {
        if (Schema::hasTable('pelanggan')) {
            return;
        }

        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('email', 255);
            $table->string('nomor', 20);
            $table->string('levelmember', 10)->default('Basic');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
