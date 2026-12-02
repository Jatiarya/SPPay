<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'tagihan_id', 'nomor', 'referensi', 'jumlah', 'metode', 'dibayar_pada',
        'dicatat_oleh', 'dibatalkan_pada', 'dibatalkan_oleh', 'alasan_batal',
    ];

    protected function casts(): array
    {
        return ['jumlah' => 'integer', 'dibayar_pada' => 'datetime', 'dibatalkan_pada' => 'datetime'];
    }

    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(Tagihan::class);
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public function scopeBerlaku(Builder $query): void
    {
        $query->whereNull('dibatalkan_pada');
    }

    public function dibatalkan(): bool
    {
        return $this->dibatalkan_pada !== null;
    }
}
