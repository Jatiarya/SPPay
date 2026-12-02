<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = ['nama', 'tingkat'];

    public function siswa(): HasMany
    {
        return $this->hasMany(Siswa::class);
    }

    public function tarif(): HasMany
    {
        return $this->hasMany(TarifSpp::class);
    }
}
