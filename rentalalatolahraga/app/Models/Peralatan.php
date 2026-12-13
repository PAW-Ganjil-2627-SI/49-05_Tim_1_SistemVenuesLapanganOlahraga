<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peralatan extends Model
{
    protected $table = 'peralatan';

    // Tabel tidak punya kolom created_at / updated_at
    public $timestamps = false;

    protected $fillable = ['nama_alat', 'kategori', 'tarif_sewa'];

    // Daftar kategori dipakai bersama oleh validasi dan form
    const KATEGORI = ['Raket', 'Bola', 'Sepatu'];
}