<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiMidtrans extends Model
{
    protected $table = 'transaksi_midtrans';

    protected $fillable = [
        'tagihan_id',
        'user_id',
        'order_id',
        'jumlah',
        'snap_token',
        'status',
        'payment_type',
        'channel',
        'kode_bayar',
        'qr_url',
        'kedaluwarsa_pada',
        'transaction_id',
        'dibayar_pada',
        'payload_webhook',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'dibayar_pada' => 'datetime',
            'kedaluwarsa_pada' => 'datetime',
            'payload_webhook' => 'array',
        ];
    }

    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(Tagihan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sudahLunas(): bool
    {
        return in_array($this->status, ['settlement', 'capture'], true);
    }

    public function labelChannel(): string
    {
        return match ($this->channel) {
            'qris' => 'QRIS (Semua E-Wallet & Mobile Banking)',
            'bca_va' => 'BCA Virtual Account',
            'bni_va' => 'BNI Virtual Account',
            'bri_va' => 'BRI Virtual Account',
            'mandiri_va' => 'Mandiri Bill Payment',
            'permata_va' => 'Permata Virtual Account',
            'gopay' => 'GoPay / QRIS GoPay',
            default => strtoupper((string) ($this->channel ?: $this->payment_type ?: 'Online')),
        };
    }
}
