<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class AuditLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'aksi', 'subjek_tipe', 'subjek_id', 'deskripsi', 'data'];

    protected function casts(): array
    {
        return ['data' => 'array', 'created_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        // Jejak audit hanya boleh ditambah.
        static::updating(fn () => throw new LogicException('Jejak audit tidak boleh diubah.'));
        static::deleting(fn () => throw new LogicException('Jejak audit tidak boleh dihapus.'));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
