<?php

namespace App\Policies;

use App\Models\Tagihan;
use App\Models\User;

class TagihanPolicy
{
    public function view(User $user, Tagihan $tagihan): bool
    {
        return $user->isAdmin() || (int) $tagihan->siswa->user_id === (int) $user->id;
    }
}
