<?php

namespace App\Support;

class Rupiah
{
    public static function format(int $nilai): string
    {
        return 'Rp '.number_format($nilai, 0, ',', '.');
    }
}
