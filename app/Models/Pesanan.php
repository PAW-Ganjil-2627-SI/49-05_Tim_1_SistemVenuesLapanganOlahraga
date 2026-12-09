<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    public $timestamps = false;

    protected $fillable = ['nama_penyewa', 'id_lapangan', 'tanggal_sewa', 'jam_mulai', 'jam_selesai'];

    protected $casts = [
        'tanggal_sewa' => 'date',
    ];

    // Teks jam, mis. "08:00 - 10:00" (pesanan lama tanpa jam -> "-")
    public function getRentangJamAttribute(): string
    {
        if (! $this->jam_mulai || ! $this->jam_selesai) {
            return '-';
        }
        return substr($this->jam_mulai, 0, 5).' - '.substr($this->jam_selesai, 0, 5);
    }

    // Apakah rentang jam ini bentrok dengan pesanan lain pada lapangan & tanggal yang sama?
    public static function bentrok(int $idLapangan, string $tanggal, string $mulai, string $selesai, ?int $kecualiId = null): bool
    {
        return static::where('id_lapangan', $idLapangan)
            ->whereDate('tanggal_sewa', $tanggal)
            ->whereNotNull('jam_mulai')
            ->whereNotNull('jam_selesai')
            ->when($kecualiId, fn ($q) => $q->where('id_pesanan', '!=', $kecualiId))
            ->where('jam_mulai', '<', $selesai)
            ->where('jam_selesai', '>', $mulai)
            ->exists();
    }

    public function lapangan(): BelongsTo
    {
        return $this->belongsTo(Lapangan::class, 'id_lapangan', 'id_lapangan');
    }
}