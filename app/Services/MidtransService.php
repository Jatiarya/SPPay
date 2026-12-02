<?php

namespace App\Services;

use App\Models\Tagihan;
use App\Models\TransaksiMidtrans;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    public const CHANNEL_TERSEDIA = [
        'qris' => ['nama' => 'QRIS', 'grup' => 'Instan', 'keterangan' => 'Scan dari semua m-Banking & E-Wallet'],
        'bca_va' => ['nama' => 'BCA Virtual Account', 'grup' => 'Transfer VA', 'keterangan' => 'Otomatis terverifikasi'],
        'bni_va' => ['nama' => 'BNI Virtual Account', 'grup' => 'Transfer VA', 'keterangan' => 'Otomatis terverifikasi'],
        'bri_va' => ['nama' => 'BRI Virtual Account', 'grup' => 'Transfer VA', 'keterangan' => 'Otomatis terverifikasi'],
        'mandiri_va' => ['nama' => 'Mandiri Bill', 'grup' => 'Transfer VA', 'keterangan' => 'Kode Perusahaan 70012 + Kode Bayar'],
        'permata_va' => ['nama' => 'Permata Virtual Account', 'grup' => 'Transfer VA', 'keterangan' => 'Otomatis terverifikasi'],
        'gopay' => ['nama' => 'GoPay', 'grup' => 'E-Wallet', 'keterangan' => 'QR / Aplikasi Gojek'],
    ];

    public function __construct(private PembayaranService $pembayaran) {}

    public function aktif(): bool
    {
        return filled(config('services.midtrans.server_key'));
    }

    private function coreApiBaseUrl(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    public function buatTransaksiLangsung(Tagihan $tagihan, int $jumlah, string $channel, User $user): TransaksiMidtrans
    {
        if (! $this->aktif()) {
            throw new RuntimeException('Konfigurasi Midtrans Server Key belum diatur.');
        }

        if (! array_key_exists($channel, self::CHANNEL_TERSEDIA)) {
            throw new RuntimeException('Metode pembayaran tidak valid.');
        }

        if ($jumlah < 1000 || $jumlah > $tagihan->sisa()) {
            throw new RuntimeException('Nominal pembayaran minimal Rp 1.000 dan tidak melebihi sisa tagihan.');
        }

        // Gunakan kembali transaksi pending dengan nominal & channel sama yang belum kedaluwarsa
        $pending = TransaksiMidtrans::where('tagihan_id', $tagihan->id)
            ->where('status', 'pending')
            ->where('jumlah', $jumlah)
            ->where('channel', $channel)
            ->where(fn($q) => $q->whereNull('kedaluwarsa_pada')->orWhere('kedaluwarsa_pada', '>', now()->addMinutes(5)))
            ->latest('id')
            ->first();

        if ($pending) {
            return $pending;
        }

        $tagihan->loadMissing('siswa');
        $orderId = 'SPP-' . $tagihan->id . '-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));

        $payload = array_merge([
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $jumlah,
            ],
            'item_details' => [
                [
                    'id' => 'SPP-' . $tagihan->periode->format('Ym'),
                    'price' => $jumlah,
                    'quantity' => 1,
                    'name' => 'SPP ' . $tagihan->periode->translatedFormat('F Y') . ' (' . $tagihan->siswa->nis . ')',
                ],
            ],
            'customer_details' => [
                'first_name' => $tagihan->siswa->nama,
                'email' => $user->email ?: $tagihan->siswa->nis . '@siswa.sppay.local',
                'phone' => $tagihan->siswa->telepon_wali ?: '08000000000',
            ],
        ], $this->payloadChannel($channel, $tagihan));

        $response = Http::withBasicAuth((string) config('services.midtrans.server_key'), '')
            ->acceptJson()
            ->post($this->coreApiBaseUrl() . '/charge', $payload);

        $body = $response->json() ?? [];
        $statusCode = (string) ($body['status_code'] ?? '');

        if (! $response->successful() || ! in_array($statusCode, ['200', '201'], true)) {
            $pesan = $body['status_message'] ?? 'Gagal membuat kode pembayaran dari Midtrans.';
            throw new RuntimeException($pesan);
        }

        [$kodeBayar, $qrUrl] = $this->ekstrakInstruksi($channel, $body);
        $kedaluwarsa = isset($body['expiry_time'])
            ? Carbon::parse($body['expiry_time'])
            : now()->addHours(24);

        return TransaksiMidtrans::create([
            'tagihan_id' => $tagihan->id,
            'user_id' => $user->id,
            'order_id' => $orderId,
            'jumlah' => $jumlah,
            'status' => 'pending',
            'payment_type' => (string) ($body['payment_type'] ?? $channel),
            'channel' => $channel,
            'kode_bayar' => $kodeBayar,
            'qr_url' => $qrUrl,
            'kedaluwarsa_pada' => $kedaluwarsa,
            'transaction_id' => $body['transaction_id'] ?? null,
            'payload_webhook' => $body,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payloadChannel(string $channel, Tagihan $tagihan): array
    {
        return match ($channel) {
            'qris' => [
                'payment_type' => 'qris',
                'qris' => ['acquirer' => 'gopay'],
            ],
            'bca_va' => [
                'payment_type' => 'bank_transfer',
                'bank_transfer' => ['bank' => 'bca'],
            ],
            'bni_va' => [
                'payment_type' => 'bank_transfer',
                'bank_transfer' => ['bank' => 'bni'],
            ],
            'bri_va' => [
                'payment_type' => 'bank_transfer',
                'bank_transfer' => ['bank' => 'bri'],
            ],
            'permata_va' => [
                'payment_type' => 'permata',
            ],
            'mandiri_va' => [
                'payment_type' => 'echannel',
                'echannel' => [
                    'bill_info1' => 'Pembayaran SPP',
                    'bill_info2' => $tagihan->periode->translatedFormat('F Y'),
                ],
            ],
            'gopay' => [
                'payment_type' => 'gopay',
                'gopay' => [
                    'enable_callback' => true,
                    'callback_url' => route('siswa.tagihan.show', $tagihan),
                ],
            ],
            default => throw new RuntimeException('Channel pembayaran tidak dikenali.'),
        };
    }

    /**
     * @param  array<string, mixed>  $body
     * @return array{0: ?string, 1: ?string}
     */
    private function ekstrakInstruksi(string $channel, array $body): array
    {
        if (in_array($channel, ['bca_va', 'bni_va', 'bri_va'], true)) {
            $va = $body['va_numbers'][0]['va_number'] ?? null;

            return [$va, null];
        }

        if ($channel === 'permata_va') {
            return [$body['permata_va_number'] ?? null, null];
        }

        if ($channel === 'mandiri_va') {
            $biller = $body['biller_code'] ?? '70012';
            $billKey = $body['bill_key'] ?? '';

            return [$billKey !== '' ? "{$biller} - {$billKey}" : null, null];
        }

        // QRIS / GoPay
        $qrUrl = null;
        foreach ($body['actions'] ?? [] as $action) {
            if (($action['name'] ?? '') === 'generate-qr-code') {
                $qrUrl = $action['url'] ?? null;
                break;
            }
        }

        $qrString = $body['qr_string'] ?? null;

        return [$qrString, $qrUrl];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function prosesWebhook(array $payload): void
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $serverKey = (string) config('services.midtrans.server_key');

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if (! hash_equals($expectedSignature, $signatureKey)) {
            throw new RuntimeException('Signature key Midtrans tidak valid.');
        }

        $transaksi = TransaksiMidtrans::where('order_id', $orderId)->firstOrFail();

        $this->terapkanStatus($transaksi, $payload);
    }

    public function sinkronkanStatus(TransaksiMidtrans $transaksi): TransaksiMidtrans
    {
        if (! $this->aktif() || $transaksi->sudahLunas()) {
            return $transaksi;
        }

        $response = Http::withBasicAuth((string) config('services.midtrans.server_key'), '')
            ->acceptJson()
            ->get($this->coreApiBaseUrl() . "/{$transaksi->order_id}/status");

        if ($response->successful() && $response->json('transaction_status')) {
            $this->terapkanStatus($transaksi, $response->json());
        }

        return $transaksi->fresh();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function terapkanStatus(TransaksiMidtrans $transaksi, array $data): void
    {
        $txStatus = (string) ($data['transaction_status'] ?? 'pending');
        $fraudStatus = (string) ($data['fraud_status'] ?? 'accept');
        $paymentType = (string) ($data['payment_type'] ?? '');
        $transactionId = (string) ($data['transaction_id'] ?? '');

        $statusNormal = match ($txStatus) {
            'capture' => $fraudStatus === 'accept' ? 'settlement' : 'deny',
            'settlement' => 'settlement',
            'pending' => 'pending',
            'deny' => 'deny',
            'expire' => 'expire',
            'cancel' => 'cancel',
            default => $txStatus,
        };

        $transaksi->update([
            'status' => $statusNormal,
            'payment_type' => $paymentType ?: $transaksi->payment_type,
            'transaction_id' => $transactionId ?: $transaksi->transaction_id,
            'dibayar_pada' => $statusNormal === 'settlement' ? ($transaksi->dibayar_pada ?? now()) : $transaksi->dibayar_pada,
            'payload_webhook' => $data,
        ]);

        if ($statusNormal === 'settlement') {
            $this->pembayaran->catatMidtrans(
                $transaksi->tagihan,
                $transaksi->jumlah,
                $transaksi->order_id,
                $transaksi->channel ?: ($paymentType ?: null)
            );
        }
    }
}
