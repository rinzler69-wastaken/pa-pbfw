<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Database\Seeder;

class DonationSeeder extends Seeder
{
    public function run(): void
    {
        $alif = Campaign::where('slug', 'bantu-dek-alif-kelainan-jantung-bawaan')->first();
        $sekolah = Campaign::where('slug', 'renovasi-gedung-belajar-sd-pelosok-negeri')->first();
        $lansia = Campaign::where('slug', 'paket-pangan-sembako-500-lansia-dhuafa')->first();

        if (!$alif || Donation::count() > 0) {
            return;
        }

        $donations = [
            [
                'campaign_id' => $alif->id,
                'donor_name' => 'Ahmad Fauzi',
                'donor_email' => 'ahmad@example.com',
                'donor_phone' => '081234567890',
                'is_anonymous' => true,
                'amount' => 200000,
                'payment_method' => 'qris',
                'notes' => 'Semoga operasinya lancar ya nak, lekas sehat dan tumbuh jadi anak yang sholeh.',
                'status' => 'verified',
            ],
            [
                'campaign_id' => $alif->id,
                'donor_name' => 'Budi Santoso',
                'donor_email' => 'budi@example.com',
                'donor_phone' => '081298765432',
                'is_anonymous' => false,
                'amount' => 500000,
                'payment_method' => 'bca',
                'notes' => 'Semangat terus untuk orang tua dek Alif. Doa kami bersama kalian sekeluarga.',
                'status' => 'verified',
            ],
            [
                'campaign_id' => $alif->id,
                'donor_name' => 'Siti Rahma',
                'donor_email' => 'siti@example.com',
                'donor_phone' => '081345678901',
                'is_anonymous' => false,
                'amount' => 50000,
                'payment_method' => 'qris',
                'notes' => 'Sedikit rezeki semoga bermanfaat dan berkah untuk kesembuhan dek Alif.',
                'status' => 'verified',
            ],
            [
                'campaign_id' => $sekolah?->id ?? $alif->id,
                'donor_name' => 'Rina Kartika',
                'donor_email' => 'rina@example.com',
                'donor_phone' => '085612345678',
                'is_anonymous' => false,
                'amount' => 250000,
                'payment_method' => 'mandiri',
                'notes' => 'Semoga anak-anak bisa segera belajar di kelas yang aman dan nyaman.',
                'status' => 'verified',
            ],
            [
                'campaign_id' => $lansia?->id ?? $alif->id,
                'donor_name' => 'Dimas Pratama',
                'donor_email' => 'dimas@example.com',
                'donor_phone' => '081987654321',
                'is_anonymous' => false,
                'amount' => 150000,
                'payment_method' => 'bri',
                'notes' => 'Semoga menjadi amal jariyah dan membantu para lansia.',
                'status' => 'pending',
            ],
        ];

        foreach ($donations as $donation) {
            Donation::create($donation);
        }
    }
}
