<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lapangan extends Model
{
    protected $table = 'lapangan';
    protected $primaryKey = 'id_lapangan';
    public $timestamps = false;

    protected $fillable = ['nama_lapangan', 'jenis_rumput', 'ukuran', 'status_fisik', 'harga_per_jam'];

    public function pesanan(): HasMany
    {
        return $phthis->hasMany(Pesanan::class, 'id_lapangan', 'id_lapangan');
    }
}