<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        if (Schema::hasTable('peralatan')) {
        return;
        }
        
        Schema::create('peralatan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_alat', 100);
            $table->string('kategori', 20);
            $table->unsignedInteger('tarif_sewa');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peralatan');
    }
};