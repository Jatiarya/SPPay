<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Siswa = 'siswa';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Siswa => 'Siswa / Wali',
        };
    }

    public function homeRoute(): string
    {
        return match ($this) {
            self::Admin => 'admin.dashboard',
            self::Siswa => 'siswa.dashboard',
        };
    }
}
