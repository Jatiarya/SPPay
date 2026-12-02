<?php

namespace App\Models;

use App\Enums\StatusTagihan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tagihan extends Model
{
    protected $table = 'tagihan';

    protected $fillable = [
        'siswa_id',
        'tahun_ajaran_id',
        'periode',
        'nama_kelas',
        'nominal',
        'potongan',
        'keterangan_dispensasi',
        'total',
        'terbayar',
        'jatuh_tempo',
        'rencana_cicilan',
        'catatan_cicilan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'periode' => 'date',
            'jatuh_tempo' => 'date',
            'nominal' => 'integer',
            'potongan' => 'integer',
            'total' => 'integer',
            'terbayar' => 'integer',
            'rencana_cicilan' => 'integer',
            'status' => StatusTagihan::class,
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function sisa(): int
    {
        return max($this->total - $this->terbayar, 0);
    }

    public function nominalPerCicilan(): ?int
    {
        if (! $this->rencana_cicilan || $this->rencana_cicilan < 2) {
            return null;
        }

        return (int) ceil($this->total / $this->rencana_cicilan);
    }

    public function cicilanKeBerapa(): int
    {
        return $this->pembayaran()->berlaku()->count() + 1;
    }

    public function sudahTerlambat(): bool
    {
        return $this->sisa() > 0 && $this->jatuh_tempo->lt(today());
    }

    public function scopeBelumLunas(Builder $query): void
    {
        $query->where('status', '!=', StatusTagihan::Lunas->value);
    }

    public function scopeTerlambat(Builder $query): void
    {
        $query->belumLunas()->whereDate('jatuh_tempo', '<', today());
    }
}
