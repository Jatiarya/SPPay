<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $primaryKey = 'kunci';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['kunci', 'nilai'];

    public static function ambil(string $kunci, mixed $default = null): mixed
    {
        try {
            $semua = Cache::rememberForever('pengaturan_aplikasi', function () {
                if (! Schema::hasTable('pengaturan')) {
                    return [];
                }

                return static::query()->pluck('nilai', 'kunci')->all();
            });

            if (empty($semua) && Schema::hasTable('pengaturan')) {
                Cache::forget('pengaturan_aplikasi');
                $semua = static::query()->pluck('nilai', 'kunci')->all();
                Cache::forever('pengaturan_aplikasi', $semua);
            }

            return array_key_exists($kunci, $semua) && filled($semua[$kunci])
                ? $semua[$kunci]
                : $default;
        } catch (\Throwable) {
            return $default;
        }
    }

    public static function simpan(string $kunci, ?string $nilai): void
    {
        static::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        Cache::forget('pengaturan_aplikasi');
    }

    public static function namaSekolah(): string
    {
        return (string) static::ambil('nama_sekolah', config('spp.nama_sekolah', 'SPPay'));
    }

    public static function subjudulSekolah(): string
    {
        return (string) static::ambil('subjudul_sekolah', 'Sistem Pembayaran SPP');
    }

    public static function logoUrl(): ?string
    {
        $path = static::ambil('logo_sekolah');
        if (! $path || ! Storage::disk('public')->exists($path)) {
            return null;
        }

        return asset('storage/' . $path);
    }

    public static function faviconUrl(): string
    {
        return static::logoUrl() ?? asset('favicon.ico');
    }
}
