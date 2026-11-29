<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@peduli.org'],
            [
                'name' => 'Admin Galang Dana',
                'password' => bcrypt('password'),
            ]
        );

        $this->call([
            CategorySeeder::class,
            CampaignSeeder::class,
            DonationSeeder::class,
        ]);
    }
}
