<?php

namespace Tests\Feature;

use App\Mail\DonationReceiptMail;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\Donation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertStatus(200);
        $this->get('/campaigns')->assertStatus(200);
        $this->get('/campaigns?category=medis-kesehatan')->assertStatus(200);
        $this->get('/campaigns/' . Campaign::first()->id)->assertStatus(200);
        $this->get('/donate')->assertStatus(200);
        $this->get('/donate/receipts')->assertStatus(200);
    }

    public function test_public_donation_can_be_submitted_and_generates_receipt_with_email(): void
    {
        Mail::fake();

        $this->seed(DatabaseSeeder::class);
        $campaign = Campaign::first();

        $response = $this->post('/donate', [
            'campaign_id' => $campaign->id,
            'amount' => 100000,
            'donor_name' => 'Test Donor',
            'donor_email' => 'donor@example.com',
            'donor_phone' => '081234567890',
            'is_anonymous' => '1',
            'notes' => 'Semoga lekas sembuh',
            'payment_method' => 'qris',
        ]);

        $donation = Donation::where('donor_email', 'donor@example.com')->latest('id')->firstOrFail();

        $response->assertRedirect(route('donate.receipt', $donation));
        $this->assertDatabaseHas('donations', [
            'id' => $donation->id,
            'campaign_id' => $campaign->id,
            'donor_name' => 'Test Donor',
            'amount' => 100000,
            'is_anonymous' => true,
            'status' => 'pending',
        ]);

        Mail::assertSent(DonationReceiptMail::class, function ($mail) use ($donation) {
            return $mail->hasTo('donor@example.com') && $mail->donation->id === $donation->id;
        });

        $this->get(route('donate.receipt', $donation))
            ->assertStatus(200)
            ->assertSee('#KW-' . str_pad($donation->id, 4, '0', STR_PAD_LEFT));

        $this->get(route('donate.receipts', ['email' => 'donor@example.com']))
            ->assertStatus(200)
            ->assertSee('#KW-' . str_pad($donation->id, 4, '0', STR_PAD_LEFT));

        $this->post(route('donate.receipt.email', $donation))->assertRedirect();
        Mail::assertSent(DonationReceiptMail::class, 2);
    }

    public function test_admin_routes_require_authentication_and_login_works(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/login')->assertStatus(200);

        $this->post('/admin/login', [
            'email' => 'admin@peduli.org',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertStatus(200);
        $this->get('/admin/campaigns')->assertStatus(200);
        $this->get('/admin/campaigns/create')->assertStatus(200);
        $this->get('/admin/campaigns/' . Campaign::first()->id . '/edit')->assertStatus(200);
        $this->get('/admin/donations')->assertStatus(200);
    }

    public function test_admin_can_crud_campaign_and_verify_donation(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@peduli.org')->first();
        $category = Category::first();

        $this->actingAs($admin);

        // Create campaign
        $this->post('/admin/campaigns', [
            'title' => 'Kampanye Test Baru',
            'category_id' => $category->id,
            'organizer_name' => 'Yayasan Test',
            'target_amount' => 10000000,
            'deadline' => now()->addDays(10)->toDateString(),
            'summary' => 'Ringkasan test',
            'description' => 'Deskripsi lengkap test',
        ])->assertRedirect(route('admin.campaigns.index'));

        $campaign = Campaign::where('title', 'Kampanye Test Baru')->firstOrFail();

        // Update campaign
        $this->put("/admin/campaigns/{$campaign->id}", [
            'title' => 'Kampanye Test Diubah',
            'category_id' => $category->id,
            'organizer_name' => 'Yayasan Test',
            'target_amount' => 12000000,
            'deadline' => now()->addDays(15)->toDateString(),
            'status' => 'active',
            'summary' => 'Ringkasan diubah',
            'description' => 'Deskripsi diubah',
        ])->assertRedirect(route('admin.campaigns.index'));

        $this->assertDatabaseHas('campaigns', ['id' => $campaign->id, 'title' => 'Kampanye Test Diubah']);

        // Verify pending donation increments campaign collected_amount
        $pending = Donation::where('status', 'pending')->firstOrFail();
        $beforeAmount = $pending->campaign->collected_amount;

        $this->patch("/admin/donations/{$pending->id}/verify")->assertRedirect();
        $this->assertEquals('verified', $pending->fresh()->status);
        $this->assertEquals($beforeAmount + $pending->amount, $pending->campaign->fresh()->collected_amount);

        // Delete campaign
        $this->delete("/admin/campaigns/{$campaign->id}")->assertRedirect(route('admin.campaigns.index'));
        $this->assertDatabaseMissing('campaigns', ['id' => $campaign->id]);
    }
}
