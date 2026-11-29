<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Medis & Kesehatan',
                'slug' => 'medis-kesehatan',
                'badge_class' => 'bg-danger',
            ],
            [
                'name' => 'Pendidikan',
                'slug' => 'pendidikan',
                'badge_class' => 'bg-warning text-dark',
            ],
            [
                'name' => 'Kemanusiaan',
                'slug' => 'kemanusiaan',
                'badge_class' => 'bg-info text-dark',
            ],
            [
                'name' => 'Infrastruktur Sosial',
                'slug' => 'infrastruktur-sosial',
                'badge_class' => 'bg-primary',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
