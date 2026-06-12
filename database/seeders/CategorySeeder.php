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
                'name' => 'Fitness',
                'slug' => 'fitness',
                'icon' => 'fas fa-dumbbell',
            ],
            [
                'name' => 'Nutrition',
                'slug' => 'nutrition',
                'icon' => 'fas fa-apple-alt',
            ],
            [
                'name' => 'Bodybuilding',
                'slug' => 'bodybuilding',
                'icon' => 'fas fa-person-dots-from-line',
            ],
            [
                'name' => 'Weight Loss',
                'slug' => 'weight-loss',
                'icon' => 'fas fa-weight-scale',
            ],
            [
                'name' => 'Healthy Lifestyle',
                'slug' => 'healthy-lifestyle',
                'icon' => 'fas fa-heart-pulse',
            ],
            [
                'name' => 'Supplements',
                'slug' => 'supplements',
                'icon' => 'fas fa-capsules',
            ],
        ];

        foreach ($categories as $data) {
            Category::firstOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
