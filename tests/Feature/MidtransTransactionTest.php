<?php

namespace Tests\Feature;

use App\Mail\DonationReceiptMail;
use App\Models\Campaign;
use App\Models\Donation;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MidtransTransactionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test-key',
            'services.midtrans.client_key' => 'SB-Mid-client-test-key',
            'services.midtrans.is_production' => false,
        ]);
    }

    public function test_donation_creates_midtrans_snap_token_when_configured(): void
    {
        Mail::fake();
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-12345',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-12345',
            ], 201),
        ]);

        $this->seed(DatabaseSeeder::class);
        $campaign = Campaign::firstOrFail();

        $response = $this->post('/donate', [
            'campaign_id' => $campaign->id,
            'amount' => 150000,
            'donor_name' => 'Budi Santoso',
            'donor_email' => 'budi@example.com',
            'donor_phone' => '081234567890',
            'payment_method' => 'qris',
        ]);

        $donation = Donation::where('donor_email', 'budi@example.com')->latest('id')->firstOrFail();

        $response->assertRedirect(route('donate.receipt', $donation));
        $this->assertNotNull($donation->midtrans_order_id);
        $this->assertSame('snap-token-12345', $donation->snap_token);
        $this->assertSame('pending', $donation->status);

        $this->get(route('donate.receipt', $donation))
            ->assertStatus(200)
            ->assertSee('snap-token-12345')
            ->assertSee('Bayar Sekarang');
    }

    public function test_midtrans_webhook_settlement_is_idempotent_and_increments_campaign_once(): void
    {
        Mail::fake();
        $this->seed(DatabaseSeeder::class);

        $campaign = Campaign::firstOrFail();
        $initialCollected = $campaign->collected_amount;

        $donation = Donation::create([
            'campaign_id' => $campaign->id,
            'donor_name' => 'Siti Aminah',
            'donor_email' => 'siti@example.com',
            'is_anonymous' => false,
            'amount' => 250000,
            'payment_method' => 'qris',
            'status' => 'pending',
            'midtrans_order_id' => 'DON-999-TEST',
            'snap_token' => 'snap-token-999',
        ]);

        $statusCode = '200';
        $grossAmount = '250000.00';
        $signature = hash('sha512', 'DON-999-TEST' . $statusCode . $grossAmount . 'SB-Mid-server-test-key');

        $payload = [
            'order_id' => 'DON-999-TEST',
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => $signature,
            'transaction_id' => 'trx-abc-123',
            'payment_type' => 'qris',
            'transaction_status' => 'settlement',
        ];

        $this->postJson(route('midtrans.notification'), $payload)
            ->assertStatus(200)
            ->assertJson(['status' => 'verified']);

        // Second identical webhook must not double-increment collected_amount
        $this->postJson(route('midtrans.notification'), $payload)
            ->assertStatus(200)
            ->assertJson(['status' => 'verified']);

        $donation->refresh();
        $campaign->refresh();

        $this->assertSame('verified', $donation->status);
        $this->assertSame('trx-abc-123', $donation->midtrans_transaction_id);
        $this->assertSame('qris', $donation->midtrans_payment_type);
        $this->assertNotNull($donation->paid_at);
        $this->assertSame($initialCollected + 250000, $campaign->collected_amount);

        Mail::assertSent(DonationReceiptMail::class, 1);
    }

    public function test_midtrans_webhook_rejects_invalid_signature_and_handles_expire(): void
    {
        $this->seed(DatabaseSeeder::class);
        $campaign = Campaign::firstOrFail();

        $donation = Donation::create([
            'campaign_id' => $campaign->id,
            'donor_name' => 'Andi',
            'donor_email' => 'andi@example.com',
            'is_anonymous' => false,
            'amount' => 50000,
            'payment_method' => 'bca',
            'status' => 'pending',
            'midtrans_order_id' => 'DON-888-TEST',
        ]);

        $this->postJson(route('midtrans.notification'), [
            'order_id' => 'DON-888-TEST',
            'status_code' => '202',
            'gross_amount' => '50000.00',
            'signature_key' => 'invalid-signature',
            'transaction_status' => 'expire',
        ])->assertStatus(403);

        $this->assertSame('pending', $donation->fresh()->status);

        $validSignature = hash('sha512', 'DON-888-TEST' . '202' . '50000.00' . 'SB-Mid-server-test-key');

        $this->postJson(route('midtrans.notification'), [
            'order_id' => 'DON-888-TEST',
            'status_code' => '202',
            'gross_amount' => '50000.00',
            'signature_key' => $validSignature,
            'transaction_status' => 'expire',
        ])->assertStatus(200)
          ->assertJson(['status' => 'rejected']);

        $this->assertSame('rejected', $donation->fresh()->status);
    }

    public function test_sync_status_endpoint_updates_donation_from_midtrans_api(): void
    {
        Mail::fake();
        Http::fake([
            'https://api.sandbox.midtrans.com/v2/DON-777-TEST/status' => Http::response([
                'order_id' => 'DON-777-TEST',
                'transaction_id' => 'trx-sync-777',
                'payment_type' => 'bank_transfer',
                'transaction_status' => 'settlement',
            ], 200),
        ]);

        $this->seed(DatabaseSeeder::class);
        $campaign = Campaign::firstOrFail();
        $initialCollected = $campaign->collected_amount;

        $donation = Donation::create([
            'campaign_id' => $campaign->id,
            'donor_name' => 'Rina',
            'donor_email' => 'rina@example.com',
            'is_anonymous' => false,
            'amount' => 100000,
            'payment_method' => 'bca',
            'status' => 'pending',
            'midtrans_order_id' => 'DON-777-TEST',
        ]);

        $this->postJson(route('donate.receipt.sync', $donation))
            ->assertStatus(200)
            ->assertJson(['status' => 'verified']);

        $this->assertSame('verified', $donation->fresh()->status);
        $this->assertSame($initialCollected + 100000, $campaign->fresh()->collected_amount);
    }
}
