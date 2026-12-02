<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditLogger
{
    /** @param array<string, mixed> $data Jangan pernah memasukkan password. */
    public function catat(string $aksi, string $deskripsi, ?Model $subjek = null, array $data = []): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'aksi' => $aksi,
            'subjek_tipe' => $subjek ? $subjek::class : null,
            'subjek_id' => $subjek?->getKey(),
            'deskripsi' => $deskripsi,
            'data' => $data ?: null,
        ]);
    }
}
