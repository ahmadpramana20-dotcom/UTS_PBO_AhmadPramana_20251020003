<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    protected $table = 'laporans';

    protected $fillable = [
        'category_id', 'kode', 'nama', 'pelapor', 'lokasi',
        'jumlah_bukti', 'kondisi', 'prioritas', 'is_sensitif',
        'deskripsi', 'waktu_lapor',
    ];

    protected $casts = [
        'is_sensitif' => 'boolean',
        'waktu_lapor' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Accessor: supaya view lama tetap bisa pakai $laporan->kategori, dst.
    public function getKategoriAttribute(): string
    {
        return $this->category?->name ?? '-';
    }

    public function getJumlahAttribute(): int
    {
        return $this->jumlah_bukti;
    }

    public function getSensitifAttribute(): bool
    {
        return $this->is_sensitif;
    }

    public function getWaktuAttribute(): string
    {
        return $this->waktu_lapor?->format('d-m-Y H:i') ?? '-';
    }
}