<?php

namespace App\Services;

use App\Mail\DonationReceiptMail;
use App\Models\Donation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'))
            && filled(config('services.midtrans.client_key'));
    }

    public function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production', false);
    }

    public function snapJsUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    protected function snapApiBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1'
            : 'https://app.sandbox.midtrans.com/snap/v1';
    }

    protected function coreApiBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    public function createSnapToken(Donation $donation): string
    {
        $serverKey = (string) config('services.midtrans.server_key');
        if ($serverKey === '') {
            throw new RuntimeException('Midtrans server key is not configured.');
        }

        $donation->loadMissing('campaign');

        if (! $donation->midtrans_order_id) {
            $donation->midtrans_order_id = 'DON-' . $donation->id . '-' . now()->format('YmdHis');
            $donation->save();
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $donation->midtrans_order_id,
                'gross_amount' => (int) $donation->amount,
            ],
            'customer_details' => [
                'first_name' => $donation->donor_name,
                'email' => $donation->donor_email,
                'phone' => $donation->donor_phone ?? '',
            ],
            'item_details' => [
                [
                    'id' => 'CAMPAIGN-' . $donation->campaign_id,
                    'price' => (int) $donation->amount,
                    'quantity' => 1,
                    'name' => Str::limit($donation->campaign->title ?? 'Donasi Program', 50, ''),
                ],
            ],
            'callbacks' => [
                'finish' => route('donate.receipt', $donation),
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->post($this->snapApiBaseUrl() . '/transactions', $payload);

        if ($response->failed()) {
            throw new RuntimeException('Midtrans Snap error: ' . $response->body());
        }

        $token = $response->json('token');
        if (! $token) {
            throw new RuntimeException('Midtrans Snap response did not include a token.');
        }

        $donation->update(['snap_token' => $token]);

        return $token;
    }

    public function getTransactionStatus(string $orderId): array
    {
        $serverKey = (string) config('services.midtrans.server_key');
        if ($serverKey === '') {
            throw new RuntimeException('Midtrans server key is not configured.');
        }

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->get($this->coreApiBaseUrl() . '/' . urlencode($orderId) . '/status');

        if ($response->failed()) {
            throw new RuntimeException('Midtrans status check failed: ' . $response->body());
        }

        return $response->json() ?? [];
    }

    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = (string) config('services.midtrans.server_key');
        if ($serverKey === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expected, $signatureKey);
    }

    public function applyTransactionStatus(Donation $donation, array $payload): Donation
    {
        $becameVerified = false;

        $updated = DB::transaction(function () use ($donation, $payload, &$becameVerified) {
            /** @var Donation $locked */
            $locked = Donation::whereKey($donation->id)->lockForUpdate()->firstOrFail();

            $transactionStatus = $payload['transaction_status'] ?? null;
            $fraudStatus = $payload['fraud_status'] ?? null;

            $newStatus = $locked->status;

            if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && ($fraudStatus === 'accept' || $fraudStatus === null))) {
                $newStatus = 'verified';
            } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'], true)) {
                if ($locked->status === 'pending') {
                    $newStatus = 'rejected';
                }
            }

            if ($newStatus === 'verified' && $locked->status !== 'verified') {
                $becameVerified = true;
                $locked->campaign()->increment('collected_amount', $locked->amount);
            }

            $locked->update([
                'status' => $newStatus,
                'midtrans_transaction_id' => $payload['transaction_id'] ?? $locked->midtrans_transaction_id,
                'midtrans_payment_type' => $payload['payment_type'] ?? $locked->midtrans_payment_type,
                'midtrans_transaction_status' => $transactionStatus ?? $locked->midtrans_transaction_status,
                'paid_at' => $newStatus === 'verified' ? ($locked->paid_at ?? now()) : $locked->paid_at,
            ]);

            return $locked->fresh('campaign');
        });

        if ($becameVerified) {
            try {
                Mail::to($updated->donor_email)->send(new DonationReceiptMail($updated));
            } catch (\Throwable $e) {
                // Mail failure should not fail transaction status sync
            }
        }

        return $updated;
    }
}
