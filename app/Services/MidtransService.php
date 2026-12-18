<?php

namespace App\Services;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MidtransService
{
    private function baseUrl(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
    }

    private function serverKey(): string
    {
        $key = (string) config('services.midtrans.server_key');
        if ($key === '') {
            throw new \RuntimeException('MIDTRANS_SERVER_KEY belum dikonfigurasi di file .env.');
        }

        return $key;
    }

    /**
     * Buat transaksi Virtual Account (BCA, BNI, BRI) via Midtrans Core API /v2/charge.
     */
    public function chargeVa(Tagihan $tagihan, string $bank, string $orderId): array
    {
        $payload = $this->basePayload($tagihan, $orderId);
        $payload['payment_type'] = 'bank_transfer';
        $payload['bank_transfer'] = ['bank' => $bank];

        $body = $this->postCharge($payload);
        return $this->extractVaData($body, $bank);
    }

    /**
     * Buat transaksi QRIS via Midtrans Core API /v2/charge.
     */
    public function chargeQris(Tagihan $tagihan, string $orderId): array
    {
        $payload = $this->basePayload($tagihan, $orderId);
        $payload['payment_type'] = 'qris';

        $body = $this->postCharge($payload);
        return $this->extractVaData($body, 'qris');
    }

    private function basePayload(Tagihan $tagihan, string $orderId): array
    {
        $siswa = $tagihan->siswa()->with('user')->first();
        $grossAmount = (int) $tagihan->nominal;

        return [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $siswa?->nama ?? 'Siswa',
                'email'      => $siswa?->user?->email ?? 'siswa@arrahma.test',
                'phone'      => $siswa?->no_hp ?? '081234567890',
            ],
            'item_details' => [[
                'id'       => 'SPP-' . $tagihan->id,
                'price'    => $grossAmount,
                'quantity' => 1,
                'name'     => Str::limit($tagihan->judul, 50),
            ]],
        ];
    }

    private function postCharge(array $payload): array
    {
        $response = Http::withBasicAuth($this->serverKey(), '')
            ->acceptJson()
            ->timeout(20)
            ->post($this->baseUrl() . '/v2/charge', $payload);

        $body = $response->json() ?? [];

        if (! $response->successful() || (isset($body['status_code']) && ! in_array((string) $body['status_code'], ['200', '201'], true))) {
            $rawMsg = $body['status_message']
                ?? $body['error_messages'][0]
                ?? $body['error']
                ?? 'Gagal memproses pembayaran di Midtrans.';

            if ($response->status() === 403 && stripos((string) $rawMsg, 'Access denied') !== false) {
                $rawMsg = 'Akses ditolak Midtrans (403 Access denied). Pastikan MIDTRANS_SERVER_KEY sesuai mode Sandbox/Production dan Core API / Virtual Account sudah aktif di Dashboard Midtrans.';
            }

            throw new \RuntimeException($rawMsg);
        }

        return $body;
    }

    /**
     * Cek status transaksi terbaru ke Midtrans Core API /v2/{order_id}/status.
     */
    public function checkStatus(string $orderId): array
    {
        $response = Http::withBasicAuth($this->serverKey(), '')
            ->acceptJson()
            ->timeout(20)
            ->get($this->baseUrl() . "/v2/{$orderId}/status");

        $body = $response->json() ?? [];
        if (! $response->successful() && ($body['status_code'] ?? '') === '404') {
            throw new \RuntimeException('Transaksi belum ditemukan di Midtrans.');
        }

        return $body;
    }

    public function verifySignature(array $payload): bool
    {
        $orderId     = (string) ($payload['order_id'] ?? '');
        $statusCode  = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signature   = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signature === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey());
        return hash_equals($expected, $signature);
    }

    /**
     * Sinkronkan payload notifikasi/status Midtrans secara idempoten.
     */
    public function applyNotification(Pembayaran $pembayaran, array $payload): Pembayaran
    {
        return DB::transaction(function () use ($pembayaran, $payload) {
            /** @var Pembayaran $locked */
            $locked = Pembayaran::lockForUpdate()->findOrFail($pembayaran->id);
            /** @var Tagihan $tagihan */
            $tagihan = Tagihan::lockForUpdate()->findOrFail($locked->tagihan_id);

            $txStatus = strtolower((string) ($payload['transaction_status'] ?? $locked->transaction_status ?? 'pending'));
            $fraud    = strtolower((string) ($payload['fraud_status'] ?? ''));

            $vaExtracted = $this->extractVaData($payload, $locked->bank ?? 'bca');

            $locked->transaction_id     = $payload['transaction_id'] ?? $locked->transaction_id;
            $locked->payment_type       = $payload['payment_type'] ?? $locked->payment_type;
            $locked->transaction_status = $txStatus;
            $locked->va_number          = $vaExtracted['va_number'] ?: $locked->va_number;
            $locked->biller_code        = $vaExtracted['biller_code'] ?: $locked->biller_code;
            $locked->midtrans_payload   = $payload;

            if (! empty($payload['expiry_time'])) {
                $locked->kadaluarsa_pada = Carbon::parse($payload['expiry_time']);
            }

            if (in_array($txStatus, ['settlement', 'capture'], true) && $fraud !== 'challenge') {
                $locked->dibayar_pada = $locked->dibayar_pada ?? now();
                $locked->status       = 'berhasil';

                if ($tagihan->status !== Tagihan::STATUS_LUNAS) {
                    $tagihan->status = Tagihan::STATUS_LUNAS;
                    $tagihan->save();
                }
            } elseif (in_array($txStatus, ['expire', 'cancel', 'deny', 'failure'], true)) {
                if ($tagihan->status !== Tagihan::STATUS_LUNAS) {
                    $locked->status = 'ditolak';
                    $tagihan->update(['status' => Tagihan::STATUS_BELUM_DIBAYAR]);
                }
            }

            $locked->save();
            return $locked->fresh();
        });
    }

    private function extractVaData(array $body, string $bank): array
    {
        $vaNumber = $body['va_numbers'][0]['va_number']
            ?? $body['permata_va_number']
            ?? $body['bill_key']
            ?? null;

        $billerCode = $body['biller_code'] ?? null;

        return [
            'transaction_id'     => $body['transaction_id'] ?? null,
            'payment_type'       => $body['payment_type'] ?? ($bank === 'mandiri' ? 'echannel' : ($bank === 'permata' ? 'permata' : 'bank_transfer')),
            'transaction_status' => strtolower((string) ($body['transaction_status'] ?? 'pending')),
            'va_number'          => $vaNumber,
            'biller_code'        => $billerCode,
            'kadaluarsa_pada'    => ! empty($body['expiry_time']) ? Carbon::parse($body['expiry_time']) : now()->addHours(24),
            'raw'                => $body,
        ];
    }
}
