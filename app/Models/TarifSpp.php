<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TarifSpp extends Model
{
    protected $table = 'tarif_spp';

    protected $fillable = ['tahun_ajaran_id', 'kelas_id', 'nominal'];

    protected function casts(): array
    {
        return ['nominal' => 'integer'];
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }
}
