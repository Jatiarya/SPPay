<?php

namespace App\Enums;

enum StatusTagihan: string
{
    case Belum = 'belum';
    case Sebagian = 'sebagian';
    case Lunas = 'lunas';

    public function label(): string
    {
        return match ($this) {
            self::Belum => 'Belum dibayar',
            self::Sebagian => 'Dibayar sebagian',
            self::Lunas => 'Lunas',
        };
    }

    public static function dari(int $total, int $terbayar): self
    {
        return match (true) {
            $terbayar >= $total => self::Lunas,
            $terbayar > 0 => self::Sebagian,
            default => self::Belum,
        };
    }
}
